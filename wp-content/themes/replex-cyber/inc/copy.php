<?php
/**
 * Headings and intros of the shared sections, reworded for this look.
 *
 * @package replex-cyber
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'replex_copy',
	function ( $text, $key ) {
		$copy = array(
			'toolbox'     => __( 'The full toolset', 'replex' ),
			'promises'    => __( 'Your files stay on your phone', 'replex' ),
			'promises_in' => __( 'Your PDFs are opened, edited and saved there, and leave it only when you share them.', 'replex' ),
			'faq'         => __( 'Common questions', 'replex' ),
			'latest'      => __( 'Latest from the blog', 'replex' ),
			'values'      => __( 'How we build', 'replex' ),
			'help'        => __( 'Help', 'replex' ),
			'help_in'     => __( 'Answers about Real PDF Reader, from first launch to troubleshooting.', 'replex' ),
			'ai'          => __( 'AI that works off the grid', 'replex' ),
			'ai_in'       => __( 'The AI in Real PDF Reader runs on your phone. It reads your documents there, with no connection.', 'replex' ),
			'press_in'    => __( 'Logos, screenshots and a short description of the company, free to use in coverage.', 'replex' ),
		);
		return isset( $copy[ $key ] ) ? $copy[ $key ] : $text;
	},
	10,
	2
);
