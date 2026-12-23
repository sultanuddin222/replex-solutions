<?php
/** Press kit: text edited in WordPress, then the pictures to download. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/banner',
	null,
	array(
		'title' => replex_copy( 'press' ),
		'text'  => replex_copy( 'press_in' ),
		'art'   => 'open-file-folder',
		'tone'  => 'red',
	)
);
$replex_facts = array(
	__( 'Company', 'replex' )   => 'Replex Solutions',
	__( 'App', 'replex' )       => 'Real PDF Reader',
	__( 'Runs on', 'replex' )   => 'Android',
	__( 'Languages', 'replex' ) => '24',
);
$replex_files = array(
	array( 'logo.png', __( 'Logo', 'replex' ), 'wide' ),
	array( 'logo-stacked.png', __( 'Logo, stacked', 'replex' ), 'wide' ),
	array( 'app/icon.png', __( 'App icon', 'replex' ), 'icon' ),
	array( 'app/share.jpg', __( 'App banner', 'replex' ), 'wide' ),
);
$replex_shots = array( '01-offline-ai', '02-summarize', '03-ask', '04-edit-with-ai', '05-rewrite-translate', '06-sign', '07-choose-ai-model', '08-all-pdf-tools' );
$replex_alts  = replex_screenshots();
?>
<section class="facts">
	<dl class="wrap facts__list">
		<?php foreach ( $replex_facts as $replex_label => $replex_fact ) : ?>
			<div><dt><?php echo esc_html( $replex_label ); ?></dt><dd><?php echo esc_html( $replex_fact ); ?></dd></div>
		<?php endforeach; ?>
	</dl>
</section>
<?php get_template_part( 'template-parts/content' ); ?>
<section class="files">
	<div class="wrap">
		<h2><?php esc_html_e( 'Downloads', 'replex' ); ?></h2>
		<ul class="files__list">
			<?php foreach ( $replex_files as $replex_file ) : ?>
				<li class="file file--<?php echo esc_attr( $replex_file[2] ); ?>">
					<a href="<?php echo esc_url( replex_asset( $replex_file[0] ) ); ?>" download>
						<span class="file__pic"><img src="<?php echo esc_url( replex_asset( $replex_file[0] ) ); ?>" alt="" loading="lazy"></span>
						<?php echo esc_html( $replex_file[1] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<h3><?php esc_html_e( 'Screenshots', 'replex' ); ?></h3>
		<ul class="files__shots">
			<?php foreach ( $replex_shots as $replex_shot ) : ?>
				<?php $replex_url = replex_asset( 'app/' . $replex_shot . '.webp' ); ?>
				<li><a href="<?php echo esc_url( $replex_url ); ?>" download><img src="<?php echo esc_url( $replex_url ); ?>" alt="<?php echo esc_attr( /* translators: %s: what a screenshot shows */ sprintf( __( 'Download screenshot: %s', 'replex' ), isset( $replex_alts[ $replex_url ] ) ? $replex_alts[ $replex_url ] : $replex_shot ) ); ?>" width="1080" height="1920" loading="lazy"></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_footer();
