<?php
/**
 * Events view: a list of dates with title, place, text and link.
 *
 * The date is stored as YYYY-MM-DD so it can be read by a machine: it goes
 * into `<time datetime="...">` and is printed in the site's own date format.
 * A value that is not a valid date is printed as written instead of guessed
 * at. Rows without a title and without a date are skipped.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'events' ) ) {
	return;
}

$sdcpb_any = false;

foreach ( (array) Sdcpb_View::resolve( 'events' ) as $sdcpb_row ) {
	if ( is_array( $sdcpb_row ) && ( sdcpb_has( 'title', $sdcpb_row ) || sdcpb_has( 'date', $sdcpb_row ) ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}
?>
<section class="sdc-events">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-events__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-events__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ul class="sdc-events__list">
		<?php
		sdcpb_each(
			'events',
			static function ( $row ) {
				if ( ! sdcpb_has( 'title', $row ) && ! sdcpb_has( 'date', $row ) ) {
					return;
				}

				$sdcpb_date  = trim( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'date', $row ) ) );
				$sdcpb_iso   = '';
				$sdcpb_label = $sdcpb_date;

				if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $sdcpb_date, $sdcpb_m ) && checkdate( (int) $sdcpb_m[2], (int) $sdcpb_m[3], (int) $sdcpb_m[1] ) ) {
					$sdcpb_iso   = $sdcpb_date;
					$sdcpb_when  = new DateTimeImmutable( $sdcpb_date . ' 00:00:00', wp_timezone() );
					$sdcpb_label = (string) wp_date( (string) get_option( 'date_format', 'Y-m-d' ), $sdcpb_when->getTimestamp() );
				}

				echo '<li class="sdc-events__item">';

				if ( '' !== $sdcpb_date || sdcpb_has( 'time', $row ) ) {
					echo '<p class="sdc-events__when">';

					if ( '' !== $sdcpb_iso ) {
						printf( '<time class="sdc-events__date" datetime="%1$s">%2$s</time>', esc_attr( $sdcpb_iso ), esc_html( $sdcpb_label ) );
					} elseif ( '' !== $sdcpb_date ) {
						printf( '<span class="sdc-events__date">%s</span>', esc_html( $sdcpb_date ) );
					}

					if ( sdcpb_has( 'time', $row ) ) {
						echo '<span class="sdc-events__time">';
						sdcpb_text( 'time', $row );
						echo '</span>';
					}

					echo '</p>';
				}

				echo '<div class="sdc-events__body">';

				if ( sdcpb_has( 'title', $row ) ) {
					echo '<h3 class="sdc-events__title">';
					sdcpb_text( 'title', $row );
					echo '</h3>';
				}

				if ( sdcpb_has( 'location', $row ) ) {
					echo '<p class="sdc-events__place">';
					sdcpb_text( 'location', $row );
					echo '</p>';
				}

				if ( sdcpb_has( 'description', $row ) ) {
					echo '<p class="sdc-events__text">';
					sdcpb_text( 'description', $row );
					echo '</p>';
				}

				if ( sdcpb_has( 'link', $row ) ) {
					echo '<p class="sdc-events__actions">';
					sdcpb_link( 'link', 'sdc-events__link', '', $row );
					echo '</p>';
				}

				echo '</div>';
				echo '</li>';
			}
		);
		?>
	</ul>
</section>
