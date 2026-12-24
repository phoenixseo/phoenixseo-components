<?php
/**
 * FAQ view: questions and answers as a native accordion.
 *
 * `<details>` and `<summary>` are the accordion: no JavaScript, keyboard and
 * screen-reader accessible, and the browser's own find-in-page opens a closed
 * answer when it matches. A row without a question is skipped, and line breaks
 * inside an answer are kept.
 *
 * @package SdcPageBuilder
 */

defined( 'ABSPATH' ) || exit;

if ( ! sdcpb_has( 'items' ) ) {
	return;
}

$sdcpb_any = false;

foreach ( (array) Sdcpb_View::resolve( 'items' ) as $sdcpb_row ) {
	if ( is_array( $sdcpb_row ) && sdcpb_has( 'q', $sdcpb_row ) ) {
		$sdcpb_any = true;
		break;
	}
}

if ( ! $sdcpb_any ) {
	return;
}
?>
<section class="sdc-faq">
	<?php if ( sdcpb_has( 'heading' ) ) : ?>
		<h2 class="sdc-faq__heading"><?php sdcpb_text( 'heading' ); ?></h2>
	<?php endif; ?>

	<div class="sdc-faq__list">
		<?php
		sdcpb_each(
			'items',
			static function ( $row ) {
				if ( ! sdcpb_has( 'q', $row ) ) {
					return;
				}

				echo '<details class="sdc-faq__item">';
				echo '<summary class="sdc-faq__question">';
				sdcpb_text( 'q', $row );
				echo '</summary>';

				if ( sdcpb_has( 'a', $row ) ) {
					echo '<div class="sdc-faq__answer">';
					echo nl2br( esc_html( (string) Sdcpb_View::to_text( Sdcpb_View::resolve( 'a', $row ) ) ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above; nl2br adds only line breaks.
					echo '</div>';
				}

				echo '</details>';
			}
		);
		?>
	</div>
</section>
