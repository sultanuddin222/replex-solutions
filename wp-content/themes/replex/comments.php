<?php
/** Comments on a blog post. Turn them off under Settings > Discussion. */
defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section class="wrap comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			/* translators: %s: number of comments */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'replex' ), number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'avatar_size' => 56,
				)
			);
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'class_form'    => 'form',
			'class_submit'  => 'btn btn--red',
			'title_reply'   => __( 'Leave a comment', 'replex' ),
			'label_submit'  => __( 'Post comment', 'replex' ),
		)
	);
	?>
</section>
