<?php
/**
 * Team view: people cards with a photo or initials, name, role and contact.
 *
 * A member without a photo is not forced onto a grey placeholder: the card
 * shows the initials of the name instead. Phone numbers become click-to-call
 * links; the display text stays exactly as it was written.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

$sdcpb_members = (array) Sdcpb_View::resolve( 'members' );
$sdcpb_any     = false;

foreach ( $sdcpb_members as $sdcpb_member ) {
	if ( is_array( $sdcpb_member ) && sdcpb_has( 'name', $sdcpb_member ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}

$sdcpb_initials = static function ( $name ) {
	$name = trim( Sdcpb_View::to_text( $name ) );

	if ( '' === $name ) {
		return '';
	}

	$words = preg_split( '/\s+/u', $name );

	if ( ! is_array( $words ) || ! $words ) {
		return '';
	}

	$letter = static function ( $word ) {
		$first = function_exists( 'mb_substr' ) ? mb_substr( (string) $word, 0, 1, 'UTF-8' ) : substr( (string) $word, 0, 1 );

		return $first;
	};

	$out = (string) $letter( $words[0] );

	if ( count( $words ) > 1 ) {
		$out .= (string) $letter( $words[ count( $words ) - 1 ] );
	}

	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $out, 'UTF-8' ) : strtoupper( $out );
};
?>
<section class="sdc-team">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-team__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-team__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ul class="sdc-team__grid">
		<?php
		sdcpb_each(
			'members',
			static function ( $row ) use ( $sdcpb_initials ) {
				if ( ! sdcpb_has( 'name', $row ) ) {
					return;
				}

				$sdcpb_photo = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'photo', $row ), 'medium' );

				echo '<li class="sdc-team__card">';

				echo '<figure class="sdc-team__portrait">';
				if ( is_array( $sdcpb_photo ) ) {
					sdcpb_image( 'photo', 'medium', array( 'class' => 'sdc-team__image' ), $row );
				} else {
					echo '<span class="sdc-team__initials" aria-hidden="true">' . esc_html( $sdcpb_initials( Sdcpb_View::resolve( 'name', $row ) ) ) . '</span>';
				}
				echo '</figure>';

				echo '<h3 class="sdc-team__name">';
				sdcpb_text( 'name', $row );
				echo '</h3>';

				if ( sdcpb_has( 'role', $row ) ) {
					echo '<p class="sdc-team__role">';
					sdcpb_text( 'role', $row );
					echo '</p>';
				}

				$sdcpb_phone = Sdcpb_View::to_text( Sdcpb_View::resolve( 'phone', $row ) );
				$sdcpb_tel   = (string) preg_replace( '/[^0-9+]/', '', $sdcpb_phone );
				$sdcpb_email = sanitize_email( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'email', $row ) ) );

				if ( '' !== $sdcpb_phone || '' !== $sdcpb_email ) {
					echo '<p class="sdc-team__contact">';

					if ( '' !== $sdcpb_tel ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_attr( 'tel:' . $sdcpb_tel ),
							esc_html( $sdcpb_phone )
						);
					} elseif ( '' !== $sdcpb_phone ) {
						echo esc_html( $sdcpb_phone );
					}

					if ( '' !== $sdcpb_email ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_attr( 'mailto:' . $sdcpb_email ),
							esc_html( antispambot( $sdcpb_email ) )
						);
					}

					echo '</p>';
				}

				echo '</li>';
			}
		);
		?>
	</ul>
</section>
