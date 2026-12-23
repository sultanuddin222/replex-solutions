<?php defined( 'ABSPATH' ) || exit; ?>
<section class="app" id="app">
	<div class="wrap app__in">
		<img class="app__icon" src="<?php echo esc_url( replex_option( 'app_icon' ) ); ?>" alt="<?php esc_attr_e( 'Real PDF Reader app icon', 'replex' ); ?>" width="480" height="480" loading="lazy" data-hide-on-error>
		<h2><?php esc_html_e( 'Real PDF Reader', 'replex' ); ?></h2>
		<div class="app__text">
			<p class="lead"><?php esc_html_e( 'Read, mark up, sign, merge and lock PDFs on your phone. The AI works offline, so your documents are never uploaded for it.', 'replex' ); ?></p>
			<?php if ( ! is_page( 'pdf-reader' ) ) : ?>
				<a class="btn btn--line" href="<?php echo esc_url( replex_page_url( 'pdf-reader', '#features' ) ); ?>"><?php esc_html_e( 'Explore the app', 'replex' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
