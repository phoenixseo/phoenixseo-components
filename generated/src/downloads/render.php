<?php
/**
 * Downloads view: a list of files with title, description and file details.
 *
 * Type and size are read from the attachment, not typed: the label is the
 * row's title, then the media library title, then the file name. A file that
 * was selected but no longer resolves prints nothing instead of a dead link.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'files' ) ) {
	return;
}
?>
<section class="sdc-downloads">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-downloads__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-downloads__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<ul class="sdc-downloads__list">
		<?php
		sdcpb_each(
			'files',
			static function ( $row ) {
				$sdcpb_file = Sdcpb_View::attachment_parts( Sdcpb_View::resolve( 'file', $row ), 'full', true );

				if ( null === $sdcpb_file ) {
					return;
				}

				$sdcpb_label = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'title', $row ) );

				if ( '' === $sdcpb_label ) {
					$sdcpb_label = '' !== $sdcpb_file['title'] ? $sdcpb_file['title'] : basename( $sdcpb_file['url'] );
				}

				$sdcpb_meta = array();
				$sdcpb_path = (string) wp_parse_url( $sdcpb_file['url'], PHP_URL_PATH );
				$sdcpb_ext  = strtoupper( (string) pathinfo( $sdcpb_path, PATHINFO_EXTENSION ) );

				if ( '' !== $sdcpb_ext ) {
					$sdcpb_meta[] = $sdcpb_ext;
				}

				if ( $sdcpb_file['id'] > 0 ) {
					$sdcpb_attached = get_attached_file( $sdcpb_file['id'] );

					if ( is_string( $sdcpb_attached ) && is_readable( $sdcpb_attached ) ) {
						$sdcpb_meta[] = size_format( (int) filesize( $sdcpb_attached ) );
					}
				}

				echo '<li class="sdc-downloads__item">';
				printf(
					'<a class="sdc-downloads__link" href="%1$s">%2$s</a>',
					esc_url( $sdcpb_file['url'] ),
					esc_html( $sdcpb_label )
				);

				if ( $sdcpb_meta ) {
					echo '<p class="sdc-downloads__meta">' . esc_html( implode( ' · ', $sdcpb_meta ) ) . '</p>';
				}

				if ( sdcpb_has( 'description', $row ) ) {
					echo '<p class="sdc-downloads__description">';
					sdcpb_text( 'description', $row );
					echo '</p>';
				}

				echo '</li>';
			}
		);
		?>
	</ul>
</section>
