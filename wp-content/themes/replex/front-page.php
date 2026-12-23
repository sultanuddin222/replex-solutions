<?php
/** Home page. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/app' );
get_template_part( 'template-parts/features' );
get_template_part( 'template-parts/people' );
get_template_part( 'template-parts/contact' );
get_footer();
