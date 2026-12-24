<?php
/**
 * Table view: a data table with column headings, a caption and a scroll area.
 *
 * The wrapper around the table is the accessible part: it is focusable and
 * named, so a keyboard user can scroll the columns that would otherwise be
 * cut off on a narrow screen. Column headings are `<th scope="col">`.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'rows' ) ) {
	return;
}

$sdcpb_caption = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'caption' ) );
$sdcpb_label   = $sdcpb_caption;

if ( '' === $sdcpb_label ) {
	$sdcpb_label = (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'heading' ) );
}

if ( '' === $sdcpb_label ) {
	$sdcpb_label = __( 'Table', 'phoenixseo-page-builder' );
}
?>
<section class="sdc-table">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-table__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<?php if ( sdcpb_has( 'intro' ) ) : ?>
		<p class="sdc-table__intro"><?php sdcpb_text( 'intro' ); ?></p>
	<?php endif; ?>

	<div class="sdc-table__scroll" role="region" tabindex="0" aria-label="<?php echo esc_attr( $sdcpb_label ); ?>">
		<table class="sdc-table__table">
			<?php if ( '' !== $sdcpb_caption ) : ?>
				<caption class="sdc-table__caption"><?php echo esc_html( $sdcpb_caption ); ?></caption>
			<?php endif; ?>

			<?php if ( sdcpb_has( 'headers' ) ) : ?>
				<thead>
					<tr>
						<?php
						sdcpb_each(
							'headers',
							static function ( $row ) {
								if ( ! sdcpb_has( 'label', $row ) ) {
									return;
								}

								echo '<th scope="col">';
								sdcpb_text( 'label', $row );
								echo '</th>';
							}
						);
						?>
					</tr>
				</thead>
			<?php endif; ?>

			<tbody>
				<?php
				sdcpb_each(
					'rows',
					static function ( $row ) {
						if ( ! sdcpb_has( 'cells', $row ) ) {
							return;
						}

						echo '<tr>';

						sdcpb_each(
							'cells',
							static function ( $cell ) {
								echo '<td>';
								sdcpb_text( 'text', $cell );
								echo '</td>';
							},
							$row
						);

						echo '</tr>';
					}
				);
				?>
			</tbody>
		</table>
	</div>
</section>
