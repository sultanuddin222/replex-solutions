<?php
/**
 * The Replex theme's search titles and descriptions call the apps playful and
 * cheerful. Swap those few for wording that fits this look. Anything edited in
 * Yoast no longer matches the original text, so it is left alone.
 *
 * @package replex-cyber
 */

defined( 'ABSPATH' ) || exit;

function replex_cyber_seo( $text ) {
	static $swap = null;
	if ( null === $swap ) {
		$old  = replex_seo_texts();
		$swap = array(
			$old['home'][0]  => __( 'Replex Solutions | Android Apps with On-Device AI', 'replex' ),
			$old['home'][1]  => __( 'Replex Solutions builds Android apps. Meet Real PDF Reader: read, edit, sign and summarize PDFs with AI that runs on your phone.', 'replex' ),
			$old['about'][1] => __( 'Replex Solutions is an app company that makes everyday phone jobs quicker and clearer. See what we make and who it is for.', 'replex' ),
		);
	}
	return is_string( $text ) && isset( $swap[ $text ] ) ? $swap[ $text ] : $text;
}
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title', 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description', 'pre_get_document_title' ) as $replex_hook ) {
	add_filter( $replex_hook, 'replex_cyber_seo', 20 );
}
unset( $replex_hook );
