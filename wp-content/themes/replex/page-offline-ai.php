<?php
/** Offline AI page: a tour in pictures, then the text edited in WordPress. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/banner',
	null,
	array(
		'title' => replex_copy( 'ai' ),
		'text'  => replex_copy( 'ai_in' ),
		'art'   => 'robot',
		'tone'  => 'blue',
		'scene' => 'lights-out',
		'play'  => true,
	)
);
$replex_alts = replex_screenshots();
?>
<section class="tour">
	<div class="wrap">
		<?php foreach ( replex_ai_tour() as $replex_stop ) : ?>
			<?php $replex_url = replex_asset( 'app/' . $replex_stop[0] . '.webp' ); ?>
			<div class="tour__stop">
				<img src="<?php echo esc_url( $replex_url ); ?>" alt="<?php echo esc_attr( isset( $replex_alts[ $replex_url ] ) ? $replex_alts[ $replex_url ] : '' ); ?>" width="1080" height="1920" loading="lazy">
				<div>
					<h2><?php echo esc_html( $replex_stop[1] ); ?></h2>
					<p class="lead"><?php echo esc_html( $replex_stop[2] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/content' );
get_template_part( 'template-parts/faq' );
get_footer();
