<?php
/** One blog post in a list. */
defined( 'ABSPATH' ) || exit;
$replex_cats = get_the_category();
?>
<article <?php post_class( 'card' ); ?>>
	<div class="card__cover tone--<?php echo esc_attr( replex_post_look()[1] ); ?>"><?php replex_post_cover( 'large' ); ?></div>
	<div class="card__text">
		<?php if ( $replex_cats ) : ?>
			<p class="card__cat"><?php echo esc_html( $replex_cats[0]->name ); ?></p>
		<?php endif; ?>
		<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		<?php replex_post_meta(); ?>
	</div>
</article>
