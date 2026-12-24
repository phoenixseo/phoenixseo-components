<?php
/**
 * Hero view: a page header band with background image, overlay and up to two buttons.
 *
 * The band reads in three steps: the background colour first, the image with
 * its overlay on top of it, and the text in the one colour that stays legible
 * on that overlay. Every colour is a custom property on the section, so a
 * theme can restyle the component without editing this file.
 *
 * The text colour is derived, not a field: the overlay colour decides whether
 * the band gets light or dark text. That way an author can pick any overlay
 * and still gets readable text — and the default (dark slate, 60 % opacity)
 * works on most photos without touching a setting.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'heading' ) ) {
	return;
}

$sdcpb_hero_color = trim( (string) Sdcpb_View::resolve( 'overlay_color' ) );

if ( '' !== $sdcpb_hero_color && '#' !== $sdcpb_hero_color[0] ) {
	$sdcpb_hero_color = '#' . $sdcpb_hero_color;
}

$sdcpb_hero_color = sanitize_hex_color( $sdcpb_hero_color );

if ( ! $sdcpb_hero_color ) {
	$sdcpb_hero_color = '#0f172a';
}

if ( 4 === strlen( $sdcpb_hero_color ) ) {
	$sdcpb_hero_color = '#' . $sdcpb_hero_color[1] . $sdcpb_hero_color[1]
		. $sdcpb_hero_color[2] . $sdcpb_hero_color[2]
		. $sdcpb_hero_color[3] . $sdcpb_hero_color[3];
}

$sdcpb_hero_rgb = array(
	hexdec( substr( $sdcpb_hero_color, 1, 2 ) ),
	hexdec( substr( $sdcpb_hero_color, 3, 2 ) ),
	hexdec( substr( $sdcpb_hero_color, 5, 2 ) ),
);

$sdcpb_hero_alpha = Sdcpb_View::resolve( 'overlay_alpha' );

if ( ! is_numeric( $sdcpb_hero_alpha ) ) {
	$sdcpb_hero_alpha = 60;
}

$sdcpb_hero_alpha = max( 0, min( 100, (float) $sdcpb_hero_alpha ) ) / 100;
$sdcpb_hero_alpha = rtrim( rtrim( number_format( $sdcpb_hero_alpha, 2, '.', '' ), '0' ), '.' );

if ( '' === $sdcpb_hero_alpha ) {
	$sdcpb_hero_alpha = '0';
}

/*
 * Relative luminance (WCAG 2.x) of the overlay colour: the text takes
 * whichever of the two theme colours has more contrast against it. The
 * threshold is measured, not guessed — no eye-dropping on a photo.
 */
$sdcpb_hero_luminance = static function ( array $rgb ) {
	$linear = array();

	foreach ( $rgb as $channel ) {
		$value    = $channel / 255;
		$linear[] = $value <= 0.03928 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
	}

	return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
};

$sdcpb_hero_overlay_lum = $sdcpb_hero_luminance( $sdcpb_hero_rgb );
$sdcpb_hero_white_lum   = 1.0;
$sdcpb_hero_dark_lum    = $sdcpb_hero_luminance( array( 17, 24, 39 ) );

$sdcpb_hero_white_contrast = ( $sdcpb_hero_white_lum + 0.05 ) / ( $sdcpb_hero_overlay_lum + 0.05 );
$sdcpb_hero_dark_contrast  = ( $sdcpb_hero_overlay_lum + 0.05 ) / ( $sdcpb_hero_dark_lum + 0.05 );
$sdcpb_hero_fg             = $sdcpb_hero_white_contrast >= $sdcpb_hero_dark_contrast ? '#ffffff' : '#111827';

$sdcpb_hero_parts = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'image' ), 'full' );
$sdcpb_hero_image = is_array( $sdcpb_hero_parts ) && ! empty( $sdcpb_hero_parts['url'] ) ? (string) $sdcpb_hero_parts['url'] : '';

$sdcpb_hero_style = '--sdc-hero-bg:' . $sdcpb_hero_color
	. ';--sdc-hero-overlay:rgba(' . implode( ',', $sdcpb_hero_rgb ) . ',' . $sdcpb_hero_alpha . ')'
	. ';--sdc-hero-fg:' . $sdcpb_hero_fg;

if ( '' !== $sdcpb_hero_image ) {
	$sdcpb_hero_style .= ';--sdc-hero-image:url(\'' . esc_url( $sdcpb_hero_image ) . '\')';
}

$sdcpb_hero_classes = 'sdc-hero' . ( '' !== $sdcpb_hero_image ? ' sdc-hero--image' : '' );
?>
<section class="<?php echo esc_attr( $sdcpb_hero_classes ); ?>" style="<?php echo esc_attr( $sdcpb_hero_style ); ?>">
	<div class="sdc-hero__inner">
		<?php if ( sdcpb_has( 'eyebrow' ) ) : ?>
			<p class="sdc-hero__eyebrow"><?php sdcpb_text( 'eyebrow' ); ?></p>
		<?php endif; ?>

		<h2 class="sdc-hero__heading"><?php sdcpb_text( 'heading' ); ?></h2>

		<?php if ( sdcpb_has( 'subline' ) ) : ?>
			<p class="sdc-hero__text"><?php sdcpb_text( 'subline' ); ?></p>
		<?php endif; ?>

		<?php if ( sdcpb_has( 'cta' ) || sdcpb_has( 'secondary' ) ) : ?>
			<p class="sdc-hero__actions">
				<?php
				if ( sdcpb_has( 'cta' ) ) {
					sdcpb_link( 'cta', 'sdc-hero__button sdc-hero__button--primary' );
				}

				if ( sdcpb_has( 'secondary' ) ) {
					sdcpb_link( 'secondary', 'sdc-hero__button sdc-hero__button--secondary' );
				}
				?>
			</p>
		<?php endif; ?>
	</div>
</section>
