<?php
/**
 * Logo wall view: a grid of logos, greyscale until hovered.
 *
 * A logo image normally has no alt text of its own; the company name from the
 * same row fills that gap, so the name is read aloud once and a wall of
 * unlabelled images never appears. The name is printed visibly only when
 * there is no logo image. Each logo can carry a link to a case or a page.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'logos' ) ) {
	return;
}

$sdcpb_any = false;

foreach ( (array) Sdcpb_View::resolve( 'logos' ) as $sdcpb_row ) {
	if ( ! is_array( $sdcpb_row ) ) {
		continue;
	}

	if ( is_array( Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'logo', $sdcpb_row ), 'medium' ) ) || sdcpb_has( 'name', $sdcpb_row ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}
?>
<section class="sdc-logos">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-logos__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-logos__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ul class="sdc-logos__grid">
		<?php
		sdcpb_each(
			'logos',
			static function ( $row ) {
				$sdcpb_logo = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'logo', $row ), 'medium' );
				$sdcpb_name = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'name', $row ) );
				$sdcpb_link = Sdcpb_View::link_parts( Sdcpb_View::resolve( 'link', $row ) );

				if ( ! is_array( $sdcpb_logo ) && '' === $sdcpb_name ) {
					return;
				}

				$sdcpb_alt = is_array( $sdcpb_logo ) && '' !== (string) $sdcpb_logo['alt'] ? (string) $sdcpb_logo['alt'] : $sdcpb_name;

				echo '<li class="sdc-logos__item">';

				if ( null !== $sdcpb_link ) {
					printf(
						'<a class="sdc-logos__link" href="%1$s"%2$s>',
						esc_url( $sdcpb_link['url'] ),
						'_blank' === $sdcpb_link['target'] ? ' target="_blank" rel="noopener noreferrer"' : ''
					);
				}

				if ( is_array( $sdcpb_logo ) ) {
					printf(
						'<img class="sdc-logos__image" src="%1$s" alt="%2$s"%3$s%4$s loading="lazy" decoding="async" />',
						esc_url( $sdcpb_logo['url'] ),
						esc_attr( $sdcpb_alt ),
						(int) $sdcpb_logo['width'] > 0 ? ' width="' . (int) $sdcpb_logo['width'] . '"' : '',
						(int) $sdcpb_logo['height'] > 0 ? ' height="' . (int) $sdcpb_logo['height'] . '"' : ''
					);
				} else {
					echo '<span class="sdc-logos__name">' . esc_html( $sdcpb_name ) . '</span>';
				}

				if ( null !== $sdcpb_link ) {
					echo '</a>';
				}

				echo '</li>';
			}
		);
		?>
	</ul>
</section>
