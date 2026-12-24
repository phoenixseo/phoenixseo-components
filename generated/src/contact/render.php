<?php
/**
 * Contact view: address, phone, email, opening hours and an optional route link.
 *
 * Each detail is its own card, printed only when it has a value. The address
 * uses the `<address>` element; phone and email become click-to-call and
 * mailto links. The route link is a plain link — no map embed and no request
 * to a third party, which is why the card needs no consent banner.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

$sdcpb_phone = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'phone' ) );
$sdcpb_tel   = (string) preg_replace( '/[^0-9+]/', '', $sdcpb_phone );
$sdcpb_email = sanitize_email( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'email' ) ) );

if ( ! sdcpb_has( 'address' ) && '' === $sdcpb_phone && '' === $sdcpb_email && ! sdcpb_has( 'hours' ) ) {
	return;
}
?>
<section class="sdc-contact">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-contact__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-contact__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<div class="sdc-contact__grid">
		<?php if ( sdcpb_has( 'address' ) ) : ?>
			<div class="sdc-contact__block">
				<h3 class="sdc-contact__label"><?php esc_html_e( 'Address', 'phoenixseo-page-builder' ); ?></h3>
				<address class="sdc-contact__value">
					<?php echo nl2br( esc_html( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'address' ) ) ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above; nl2br adds only line breaks. ?>
				</address>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $sdcpb_phone ) : ?>
			<div class="sdc-contact__block">
				<h3 class="sdc-contact__label"><?php esc_html_e( 'Phone', 'phoenixseo-page-builder' ); ?></h3>
				<p class="sdc-contact__value">
					<?php if ( '' !== $sdcpb_tel ) : ?>
						<a href="<?php echo esc_attr( 'tel:' . $sdcpb_tel ); ?>"><?php echo esc_html( $sdcpb_phone ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $sdcpb_phone ); ?>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $sdcpb_email ) : ?>
			<div class="sdc-contact__block">
				<h3 class="sdc-contact__label"><?php esc_html_e( 'Email', 'phoenixseo-page-builder' ); ?></h3>
				<p class="sdc-contact__value">
					<a href="<?php echo esc_attr( 'mailto:' . $sdcpb_email ); ?>"><?php echo esc_html( antispambot( $sdcpb_email ) ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( sdcpb_has( 'hours' ) ) : ?>
			<div class="sdc-contact__block">
				<h3 class="sdc-contact__label"><?php esc_html_e( 'Opening hours', 'phoenixseo-page-builder' ); ?></h3>
				<p class="sdc-contact__value">
					<?php echo nl2br( esc_html( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'hours' ) ) ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above; nl2br adds only line breaks. ?>
				</p>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( sdcpb_has( 'route' ) ) : ?>
		<p class="sdc-contact__route">
			<?php sdcpb_link( 'route', 'sdc-contact__button' ); ?>
		</p>
	<?php endif; ?>
</section>
