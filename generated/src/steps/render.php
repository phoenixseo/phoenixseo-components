<?php
/**
 * Steps view: an ordered list rendered as numbered cards.
 *
 * The numbers come from the list — a CSS counter on the `<ol>` — and never
 * from the field text. Insert a step in the middle and everything after it
 * renumbers itself; the markup stays a plain ordered list, which is also how
 * a screen reader announces it.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

$sdcpb_items = (array) Sdcpb_View::resolve( 'items' );
$sdcpb_any   = false;

foreach ( $sdcpb_items as $sdcpb_step ) {
	if ( is_array( $sdcpb_step ) && ( sdcpb_has( 'title', $sdcpb_step ) || sdcpb_has( 'text', $sdcpb_step ) ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}
?>
<section class="sdc-steps">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-steps__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-steps__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ol class="sdc-steps__list">
		<?php
		sdcpb_each(
			'items',
			static function ( $row ) {
				if ( ! sdcpb_has( 'title', $row ) && ! sdcpb_has( 'text', $row ) ) {
					return;
				}

				echo '<li class="sdc-steps__item">';

				if ( sdcpb_has( 'title', $row ) ) {
					echo '<h3 class="sdc-steps__title">';
					sdcpb_text( 'title', $row );
					echo '</h3>';
				}

				if ( sdcpb_has( 'text', $row ) ) {
					echo '<p class="sdc-steps__text">';
					sdcpb_text( 'text', $row );
					echo '</p>';
				}

				echo '</li>';
			}
		);
		?>
	</ol>
</section>
