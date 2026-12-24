<?php
/**
 * Callout view: a highlighted note inside the text flow.
 *
 * An `<aside>` with `role="note"` keeps it apart from the main text for
 * assistive technology without interrupting it. The `tone` select becomes a
 * modifier class; the stylesheet decides what info, tip and warning mean, and
 * a site can change the three colours in one rule.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'text' ) && ! sdcpb_has( 'heading' ) ) {
	return;
}

$sdcpb_tone = sanitize_html_class( (string) Sdcpb_View::resolve( 'tone' ) );

if ( ! in_array( $sdcpb_tone, array( 'info', 'tip', 'warning' ), true ) ) {
	$sdcpb_tone = 'info';
}
?>
<aside class="sdc-callout sdc-callout--<?php echo esc_attr( $sdcpb_tone ); ?>" role="note">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h3 class="sdc-callout__title"><?php sdcpb_text( 'heading' ); ?></h3>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'text' ) ) : ?>
		<p class="sdc-callout__text"><?php sdcpb_text( 'text' ); ?></p>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'link' ) ) : ?>
		<p class="sdc-callout__actions">
			<?php sdcpb_link( 'link', 'sdc-callout__link' ); ?>
		</p>
	<?php endif; ?>
</aside>
