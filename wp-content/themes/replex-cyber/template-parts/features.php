<?php
/** Features. On wide screens, pointing at or choosing one shows its picture beside the list. */
defined( 'ABSPATH' ) || exit;
$replex_features = array(
	array( '02-summarize', __( 'Summarize', 'replex' ), __( 'Turn a long report into clear key points with one tap.', 'replex' ) ),
	array( '03-ask', __( 'Ask', 'replex' ), __( 'Put a question to your document and get the answer from its own pages.', 'replex' ) ),
	array( '04-edit-with-ai', __( 'Highlight', 'replex' ), __( 'AI marks what matters. You approve every change before it is applied.', 'replex' ) ),
	array( '05-rewrite-translate', __( 'Translate', 'replex' ), __( 'Select any sentence, then rewrite, shorten or translate it.', 'replex' ) ),
	array( '07-choose-ai-model', __( 'Pick your AI', 'replex' ), __( 'Choose the model that fits your phone. Download it once, then use it offline.', 'replex' ) ),
	array( '06-sign', __( 'Sign', 'replex' ), __( 'Draw your signature once and place it anywhere. No printer.', 'replex' ) ),
	array( '08-all-pdf-tools', __( 'Merge, split, lock', 'replex' ), __( 'Join files, pull pages apart, turn photos into a PDF, or add a password.', 'replex' ) ),
);
$replex_alts     = replex_screenshots();
?>
<section class="features" id="features">
	<div class="wrap">
		<h2 class="screen-reader-text"><?php esc_html_e( 'Features', 'replex' ); ?></h2>
		<ul class="feats" data-feats>
			<?php foreach ( $replex_features as $replex_i => $replex_f ) : ?>
				<?php $replex_url = replex_asset( 'app/' . $replex_f[0] . '.webp' ); ?>
				<li class="feat<?php echo 0 === $replex_i ? ' is-on' : ''; ?>">
					<div class="feat__text">
						<h3><button type="button"<?php echo 0 === $replex_i ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $replex_f[1] ); ?></button></h3>
						<p><?php echo esc_html( $replex_f[2] ); ?></p>
					</div>
					<img src="<?php echo esc_url( $replex_url ); ?>" alt="<?php echo esc_attr( isset( $replex_alts[ $replex_url ] ) ? $replex_alts[ $replex_url ] : '' ); ?>" width="1080" height="1920" loading="lazy">
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="feats__more"><?php esc_html_e( 'Text search, bookmarks and dark mode are built in too.', 'replex' ); ?></p>
	</div>
</section>
