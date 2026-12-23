<?php
/**
 * SEO titles and descriptions.
 *
 * With Yoast SEO active, the texts below are written into Yoast's own fields once,
 * and only where a field is empty, so they can be edited there. Blog posts and
 * categories without a description get one from their content, always up to date.
 * Without Yoast, the theme prints the same tags itself.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

/** Page path => array( title, description ). */
function replex_seo_texts() {
	return array(
		'home'                      => array(
			__( 'Replex Solutions | Playful Android Apps for Everyday Jobs', 'replex' ),
			__( 'Replex Solutions makes cheerful Android apps for everyday jobs. Meet Real PDF Reader: read, edit, sign and summarize PDFs on your phone.', 'replex' ),
		),
		'pdf-reader'                => array(
			__( 'Real PDF Reader: Read, Edit and Sign PDFs on Android', 'replex' ),
			__( 'Open, edit, sign, merge and lock PDFs on your Android phone. Offline AI sums up long documents, and your files stay on your device.', 'replex' ),
		),
		'blogs'                     => array(
			__( 'Blogs: PDF Tips and App News | Replex Solutions', 'replex' ),
			__( 'Tips for working with PDFs on your phone, plus news about Real PDF Reader and other apps from Replex Solutions.', 'replex' ),
		),
		'about'                     => array(
			__( 'About Us | Replex Solutions', 'replex' ),
			__( 'Replex Solutions is an app company that makes everyday phone jobs quicker, clearer and more cheerful. See what we make and who it is for.', 'replex' ),
		),
		'contact'                   => array(
			__( 'Contact Us | Replex Solutions', 'replex' ),
			__( 'Found a bug, got an idea or want to work together? Send Replex Solutions a message or email info@replexsolutions.com.', 'replex' ),
		),
		'pdf-reader/privacy-policy' => array(
			__( 'Real PDF Reader Privacy Policy | Replex Solutions', 'replex' ),
			__( 'How Real PDF Reader handles your files, AI features, usage data and crash reports, and how to turn data sharing off or delete your data.', 'replex' ),
		),
		'help'                      => array(
			__( 'Real PDF Reader Help and FAQ | Replex Solutions', 'replex' ),
			__( 'Answers about signing, saving, merging, passwords, offline AI and privacy in Real PDF Reader for Android, and how to report a problem.', 'replex' ),
		),
		'pdf-reader/offline-ai'     => array(
			__( 'Offline AI for PDFs on Android | Real PDF Reader', 'replex' ),
			__( 'Summarize, question, translate and edit PDFs with AI that runs on your phone. Download a model once and your documents are never uploaded for it.', 'replex' ),
		),
		'pdf-reader/terms'          => array(
			__( 'Real PDF Reader Terms of Service | Replex Solutions', 'replex' ),
			__( 'The terms for using the Real PDF Reader app: your files, AI features, signatures, fair use and how to reach Replex Solutions.', 'replex' ),
		),
		'press-kit'                 => array(
			__( 'Press Kit: Logos and Screenshots | Replex Solutions', 'replex' ),
			__( 'Download the Replex Solutions logo, the Real PDF Reader icon and screenshots, with short descriptions to use in articles and reviews.', 'replex' ),
		),
	);
}

/** Title and description written for the page being viewed, or null. */
function replex_seo_current_page() {
	$page  = is_home() && ! is_front_page() ? get_post( get_option( 'page_for_posts' ) ) : ( is_page() ? get_queried_object() : null );
	$texts = replex_seo_texts();
	$path  = $page instanceof WP_Post ? get_page_uri( $page ) : '';
	return isset( $texts[ $path ] ) ? $texts[ $path ] : null;
}

/** Shorten to a length search engines show, ending on a whole word. */
function replex_seo_trim( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( strip_shortcodes( $text ), true ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( mb_strlen( $text ) <= 155 ) {
		return $text;
	}
	$cut   = mb_substr( $text, 0, 154 );
	$space = mb_strrpos( $cut, ' ' );
	return rtrim( $space ? mb_substr( $cut, 0, $space ) : $cut, " \t,.;:-" ) . '…';
}

/** A description for whatever is being viewed. */
function replex_seo_description() {
	$page = replex_seo_current_page();
	if ( $page ) {
		return $page[1];
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( post_password_required( $post ) ) {
			return '';
		}
		return replex_seo_trim( $post->post_excerpt ? $post->post_excerpt : excerpt_remove_blocks( $post->post_content ) );
	}
	if ( is_category() || is_tag() ) {
		$text = replex_seo_trim( term_description() );
		/* translators: %s: category or tag name */
		return $text ? $text : sprintf( __( 'Posts about %s from Replex Solutions.', 'replex' ), single_term_title( '', false ) );
	}
	return '';
}

/** Fill Yoast's empty descriptions as the page is built. Text typed in Yoast always wins. */
function replex_seo_fill_empty( $description ) {
	return is_string( $description ) && '' !== trim( $description ) ? $description : replex_seo_description();
}
add_filter( 'wpseo_metadesc', 'replex_seo_fill_empty' );
add_filter( 'wpseo_opengraph_desc', 'replex_seo_fill_empty' );

/** Share image for pages that have none set in Yoast or as a featured image. */
add_filter(
	'wpseo_add_opengraph_additional_images',
	function ( $images ) {
		if ( is_object( $images ) && method_exists( $images, 'has_images' ) && ! $images->has_images() ) {
			$images->add_image(
				array(
					'url'    => replex_asset( 'app/share.jpg' ),
					'width'  => 1024,
					'height' => 500,
					'type'   => 'image/jpeg',
				)
			);
		}
		return $images;
	}
);

/** Write the page texts into Yoast's fields, once per page. */
add_action(
	'init',
	function () {
		if ( ! defined( 'WPSEO_VERSION' ) ) {
			return;
		}
		$texts = replex_seo_texts();
		$done  = (array) get_option( 'replex_seo_filled', array() );
		$todo  = array_diff( array_keys( $texts ), $done );
		if ( ! $todo ) {
			return;
		}
		update_option( 'replex_seo_filled', array_merge( $done, $todo ) );
		foreach ( $todo as $path ) {
			$page = get_page_by_path( $path );
			if ( ! $page ) {
				continue;
			}
			foreach ( array( '_yoast_wpseo_title', '_yoast_wpseo_metadesc' ) as $i => $key ) {
				if ( '' === (string) get_post_meta( $page->ID, $key, true ) ) {
					update_post_meta( $page->ID, $key, $texts[ $path ][ $i ] );
				}
			}
		}
	},
	30
);

/** Replace WordPress's placeholder site name, which would end every page title. */
add_action(
	'init',
	function () {
		if ( get_option( 'replex_named' ) ) {
			return;
		}
		update_option( 'replex_named', 1 );
		if ( 'My Blog' === get_option( 'blogname' ) ) {
			update_option( 'blogname', 'Replex Solutions' );
		}
		if ( 'My WordPress Blog' === get_option( 'blogdescription' ) ) {
			update_option( 'blogdescription', __( 'Apps you’ll love to tap', 'replex' ) );
		}
	}
);

/** Clear saved copies of pages after the theme is updated. */
add_action(
	'init',
	function () {
		$version = wp_get_theme( get_template() )->get( 'Version' );
		if ( get_option( 'replex_version' ) !== $version ) {
			update_option( 'replex_version', $version );
			do_action( 'litespeed_purge_all' );
		}
	},
	40
);

function replex_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' );
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$page = replex_has_seo_plugin() ? null : replex_seo_current_page();
		return $page && ! is_paged() ? $page[0] : $title;
	}
);

add_action(
	'wp_head',
	function () {
		if ( replex_has_seo_plugin() ) {
			return;
		}
		$description = replex_seo_description();
		if ( $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		}
		$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : replex_asset( 'app/share.jpg' );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
);
