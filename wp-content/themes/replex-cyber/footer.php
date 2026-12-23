<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="foot">
	<div class="wrap foot__in">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="foot__logo" src="<?php echo esc_url( replex_cyber_asset( 'logo-stacked.webp' ) ); ?>" alt="Replex Solutions" width="1000" height="280" loading="lazy"></a>
		<?php get_template_part( 'template-parts/foot-links' ); ?>
		<p class="foot__mail"><a href="mailto:<?php echo esc_attr( replex_option( 'email' ) ); ?>"><?php echo esc_html( replex_option( 'email' ) ); ?></a></p>
		<p class="foot__small">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Replex Solutions</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
