<?php
/** Footer link columns. */
defined( 'ABSPATH' ) || exit;
$replex_columns = array(
	__( 'App', 'replex' )     => array(
		__( 'PDF Reader', 'replex' )  => replex_page_url( 'pdf-reader', '#app' ),
		__( 'Offline AI', 'replex' )  => replex_page_url( 'pdf-reader/offline-ai', '#features' ),
		__( 'Google Play', 'replex' ) => replex_option( 'play_url' ),
	),
	__( 'Support', 'replex' ) => array(
		__( 'Help', 'replex' )           => replex_page_url( 'help', '#contact' ),
		__( 'Contact', 'replex' )        => replex_page_url( 'contact', '#contact' ),
		__( 'Privacy policy', 'replex' ) => replex_page_url( 'pdf-reader/privacy-policy', '#app' ),
		__( 'Terms', 'replex' )          => replex_page_url( 'pdf-reader/terms', '#app' ),
	),
	__( 'Company', 'replex' ) => array(
		__( 'About', 'replex' )     => replex_page_url( 'about', '#about' ),
		__( 'Blogs', 'replex' )     => replex_blog_url(),
		__( 'Press kit', 'replex' ) => replex_page_url( 'press-kit', '' ),
	),
);
?>
<nav class="foot__cols" aria-label="<?php esc_attr_e( 'Footer', 'replex' ); ?>">
	<?php foreach ( $replex_columns as $replex_title => $replex_links ) : ?>
		<div>
			<h2><?php echo esc_html( $replex_title ); ?></h2>
			<ul class="foot__links">
				<?php foreach ( $replex_links as $replex_label => $replex_url ) : ?>
					<li><a href="<?php echo esc_url( $replex_url ); ?>"><?php echo esc_html( $replex_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</nav>
