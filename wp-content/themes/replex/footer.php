<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="foot">
	<div class="wrap foot__in">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="foot__logo" src="<?php echo esc_url( replex_asset( 'logo-stacked.png' ) ); ?>" alt="Replex Solutions" width="1000" height="280" loading="lazy"></a>
		<ul class="foot__links">
			<li><a href="<?php echo esc_url( replex_option( 'play_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Google Play', 'replex' ); ?></a></li>
			<li><a href="<?php echo esc_url( replex_option( 'policy_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'App privacy policy', 'replex' ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( replex_option( 'email' ) ); ?>"><?php echo esc_html( replex_option( 'email' ) ); ?></a></li>
		</ul>
		<p class="foot__small">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Replex Solutions</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
