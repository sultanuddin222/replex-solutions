<?php defined( 'ABSPATH' ) || exit; ?>
<section class="people" id="about">
	<div class="wrap people__in">
		<h2><?php esc_html_e( 'For students, teams and anyone buried in files', 'replex' ); ?></h2>
		<div class="people__photos">
			<?php
			$replex_photos = array(
				'photo_1' => __( 'Smiling woman using her phone', 'replex' ),
				'photo_2' => __( 'Three people laughing together at a table', 'replex' ),
				'photo_3' => __( 'Smiling man using his phone', 'replex' ),
			);
			foreach ( $replex_photos as $replex_key => $replex_alt ) :
				?>
				<div class="snap"><img src="<?php echo esc_url( replex_option( $replex_key ) ); ?>" alt="<?php echo esc_attr( $replex_alt ); ?>" width="1200" height="1200" loading="lazy" data-hide-on-error></div>
			<?php endforeach; ?>
		</div>
		<?php get_template_part( 'template-parts/uses' ); ?>
	</div>
</section>
