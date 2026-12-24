<?php
/**
 * Gallery view: a grid of images with optional captions.
 *
 * The column count is a `select` field that becomes a modifier class; the
 * stylesheet decides how the grid collapses on narrow screens. Each image is a
 * link to its full-size file, so no lightbox script is needed. A row without
 * an image is skipped instead of printing an empty tile.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'images' ) ) {
	return;
}

$sdcpb_columns = (int) Sdcpb_View::resolve( 'columns' );

if ( ! in_array( $sdcpb_columns, array( 2, 3, 4 ), true ) ) {
	$sdcpb_columns = 3;
}

$sdcpb_any = false;

foreach ( (array) Sdcpb_View::resolve( 'images' ) as $sdcpb_row ) {
	if ( is_array( $sdcpb_row ) && is_array( Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'image', $sdcpb_row ), 'full' ) ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}
?>
<section class="sdc-gallery sdc-gallery--cols-<?php echo esc_attr( (string) $sdcpb_columns ); ?>">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-gallery__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-gallery__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ul class="sdc-gallery__grid">
		<?php
		sdcpb_each(
			'images',
			static function ( $row ) {
				$sdcpb_full = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'image', $row ), 'full' );

				if ( ! is_array( $sdcpb_full ) ) {
					return;
				}

				$sdcpb_alt = (string) $sdcpb_full['alt'];
				$sdcpb_cap = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'caption', $row ) );

				echo '<li class="sdc-gallery__item">';
				echo '<figure class="sdc-gallery__figure">';
				printf(
					'<a class="sdc-gallery__link" href="%1$s"%2$s>',
					esc_url( $sdcpb_full['url'] ),
					'' === $sdcpb_alt && '' !== $sdcpb_cap ? ' aria-label="' . esc_attr( $sdcpb_cap ) . '"' : ''
				);
				sdcpb_image( 'image', 'medium_large', array( 'class' => 'sdc-gallery__image' ), $row );
				echo '</a>';

				if ( '' !== $sdcpb_cap ) {
					echo '<figcaption class="sdc-gallery__caption">';
					sdcpb_text( 'caption', $row );
					echo '</figcaption>';
				}

				echo '</figure>';
				echo '</li>';
			}
		);
		?>
	</ul>
</section>
