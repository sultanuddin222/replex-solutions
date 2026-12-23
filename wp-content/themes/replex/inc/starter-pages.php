<?php
/**
 * Creates the site's pages. Each page is only ever created once, so pages that
 * are edited, renamed or deleted in WordPress stay that way.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'replex_create_pages', 20 );

function replex_create_pages() {
	$pages = array(
		'home'                      => __( 'Home', 'replex' ),
		'blogs'                     => __( 'Blogs', 'replex' ),
		'pdf-reader'                => __( 'PDF Reader', 'replex' ),
		'about'                     => __( 'About', 'replex' ),
		'contact'                   => __( 'Contact', 'replex' ),
		'pdf-reader/privacy-policy' => __( 'Privacy Policy', 'replex' ),
		'help'                      => __( 'Help', 'replex' ),
		'pdf-reader/offline-ai'     => __( 'Offline AI', 'replex' ),
		'press-kit'                 => __( 'Press Kit', 'replex' ),
		'pdf-reader/terms'          => __( 'Terms of Service', 'replex' ),
	);
	$done  = (array) get_option( 'replex_pages_created', array() );
	$todo  = array_diff( array_keys( $pages ), $done );
	if ( ! $todo ) {
		return;
	}
	update_option( 'replex_pages_created', array_merge( $done, $todo ) );

	foreach ( $todo as $path ) {
		if ( get_page_by_path( $path ) ) {
			continue;
		}
		$parent  = strpos( $path, '/' ) ? get_page_by_path( dirname( $path ) ) : null;
		$file    = get_template_directory() . '/inc/content/' . basename( $path ) . '.html';
		$content = is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => basename( $path ),
				'post_title'   => $pages[ $path ],
				'post_parent'  => $parent ? $parent->ID : 0,
				'post_content' => wp_slash( $content ),
			)
		);
	}

	// Point WordPress at the Home and Blogs pages, unless a home page was already chosen.
	$home = get_page_by_path( 'home' );
	$blog = get_page_by_path( 'blogs' );
	if ( in_array( 'blogs', $todo, true ) && $home && $blog && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'page_on_front', $home->ID );
		update_option( 'page_for_posts', $blog->ID );
		update_option( 'show_on_front', 'page' );
	}
}

add_action( 'init', 'replex_create_posts', 25 );

/** The first blog posts. Like the pages, each is created once and then edited in WordPress. */
function replex_create_posts() {
	$guides  = __( 'Guides', 'replex' );
	$privacy = __( 'Privacy', 'replex' );
	// Oldest first: slug => title, category, excerpt.
	$posts = array(
		'open-pdfs-with-the-app-you-like' => array(
			__( 'Make Android open PDFs with the app you like', 'replex' ),
			$guides,
			__( 'Tap a PDF and the wrong app opens? Clear the old default, pick a new one and never think about it again.', 'replex' ),
		),
		'turn-receipts-into-one-pdf' => array(
			__( 'Turn a pile of receipts into one tidy PDF', 'replex' ),
			$guides,
			__( 'Photograph the receipts, make a PDF, merge it with the rest and send a single file. Your accountant will notice.', 'replex' ),
		),
		'lock-a-pdf-with-a-password' => array(
			__( 'How to lock a PDF, and choose a password you’ll remember', 'replex' ),
			$privacy,
			__( 'Adding a password takes a moment. Picking a good one and sharing it safely is the part people get wrong.', 'replex' ),
		),
		'sign-a-pdf-on-android' => array(
			__( 'How to sign a PDF on Android without a printer', 'replex' ),
			$guides,
			__( 'Draw your signature once, drop it on the line and send the file back. Plus what to check before you sign.', 'replex' ),
		),
		'what-offline-ai-means' => array(
			__( 'What “offline AI” really means for your documents', 'replex' ),
			$privacy,
			__( 'Most AI tools read your file on someone else’s computer. Here is what changes when the model lives on your phone.', 'replex' ),
		),
		'read-a-long-report-faster' => array(
			__( 'Read a 60 page report without reading 60 pages', 'replex' ),
			$guides,
			__( 'Summarize, ask, then check. A simple routine for long PDFs that doesn’t leave you trusting a robot blindly.', 'replex' ),
		),
	);
	$done  = (array) get_option( 'replex_posts_created', array() );
	$todo  = array_diff( array_keys( $posts ), $done );
	if ( ! $todo ) {
		return;
	}
	update_option( 'replex_posts_created', array_merge( $done, $todo ) );
	require_once ABSPATH . 'wp-admin/includes/taxonomy.php';

	// Post pictures are chosen by ID. A first revision would use up every second one.
	$revision = remove_action( 'wp_after_insert_post', 'wp_save_post_revision_on_insert', 9 );
	$time     = time() - 60 * count( $todo );
	foreach ( $todo as $slug ) {
		$file = get_template_directory() . '/inc/content/posts/' . $slug . '.html';
		if ( ! is_readable( $file ) || get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		$time += 60;
		wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_name'     => $slug,
					'post_title'    => $posts[ $slug ][0],
					'post_category' => array( wp_create_category( $posts[ $slug ][1] ) ),
					'post_excerpt'  => $posts[ $slug ][2],
					'post_content'  => file_get_contents( $file ), // phpcs:ignore WordPress.WP.AlternativeFunctions
					'post_date'     => wp_date( 'Y-m-d H:i:s', $time ),
				)
			)
		);
	}
	if ( $revision ) {
		add_action( 'wp_after_insert_post', 'wp_save_post_revision_on_insert', 9, 3 );
	}
}

/** Readable page addresses, unless the site already uses them. */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			flush_rewrite_rules();
		}
	}
);
