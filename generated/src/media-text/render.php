<?php
/**
 * Media & text view: a picture beside a block of text.
 *
 * The image side is a `select` field that becomes a modifier class; the
 * stylesheet flips the grid order. Without an image the figure is not printed
 * and the text takes the whole width — the stylesheet asks `:has()`.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'heading' ) ) {
	return;
}

$sdcpb_side      = 'left' === Sdcpb_View::resolve( 'image_side' ) ? 'left' : 'right';
$sdcpb_media     = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'image' ), 'large' );
$sdcpb_has_media = is_array( $sdcpb_media );
$sdcpb_classes   = 'sdc-media-text';

if ( $sdcpb_has_media && 'left' === $sdcpb_side ) {
	$sdcpb_classes .= ' sdc-media-text--image-left';
}
?>
<section class="<?php echo esc_attr( $sdcpb_classes ); ?>">
	<div class="sdc-media-text__body">
		<?php if ( sdcpb_has( 'eyebrow' ) ) : ?>
			<p class="sdc-media-text__eyebrow"><?php sdcpb_text( 'eyebrow' ); ?></p>
		<?php endif; ?>

		<h2 class="sdc-media-text__heading"><?php sdcpb_text( 'heading' ); ?></h2>

		<?php if ( sdcpb_has( 'text' ) ) : ?>
			<p class="sdc-media-text__text"><?php sdcpb_text( 'text' ); ?></p>
		<?php endif; ?>

		<?php if ( sdcpb_has( 'link' ) ) : ?>
			<p class="sdc-media-text__actions">
				<?php sdcpb_link( 'link', 'sdc-media-text__button' ); ?>
			</p>
		<?php endif; ?>
	</div>

	<?php if ( $sdcpb_has_media ) : ?>
		<figure class="sdc-media-text__media">
			<?php sdcpb_image( 'image', 'large', array( 'class' => 'sdc-media-text__image' ) ); ?>
		</figure>
	<?php endif; ?>
</section>
