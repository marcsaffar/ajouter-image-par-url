<?php
/**
 * Plugin Name:       Ajouter Image par URL
 * Plugin URI:        https://www.marcsaffar.com
 * Description:       Permet d'ajouter des images dans la médiathèque WordPress en collant une URL.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Marc Saffar
 * Author URI:        https://www.marcsaffar.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ajouter-image-par-url
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajoute la page admin sous Média.
 *
 * @return void
 */
function aipurl_ajouter_page_options() {
	add_media_page(
		__( 'Ajouter Image par URL', 'ajouter-image-par-url' ),
		__( 'Ajouter Image par URL', 'ajouter-image-par-url' ),
		'upload_files',
		'ajouter-image-par-url',
		'aipurl_formulaire_ajouter_image_par_url'
	);
}
add_action( 'admin_menu', 'aipurl_ajouter_page_options' );

/**
 * Affiche la page admin et traite le formulaire.
 *
 * @return void
 */
function aipurl_formulaire_ajouter_image_par_url() {
	$notice_type    = '';
	$notice_message = '';
	$preview_html   = '';

	if ( isset( $_POST['aipurl_ajouter_image'] ) ) {
		if ( ! isset( $_POST['aipurl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aipurl_nonce'] ) ), 'aipurl_ajouter_image_action' ) ) {
			$notice_type    = 'error';
			$notice_message = __( 'Échec de vérification de sécurité. Merci de réessayer.', 'ajouter-image-par-url' );
		} elseif ( ! current_user_can( 'upload_files' ) ) {
			$notice_type    = 'error';
			$notice_message = __( 'Vous n’avez pas l’autorisation d’ajouter des fichiers.', 'ajouter-image-par-url' );
		} else {
			$url_image = isset( $_POST['url_image'] ) ? esc_url_raw( wp_unslash( $_POST['url_image'] ) ) : '';

			if ( empty( $url_image ) ) {
				$notice_type    = 'error';
				$notice_message = __( 'Merci de saisir une URL valide.', 'ajouter-image-par-url' );
			} else {
				$result = aipurl_ajouter_image_par_url( $url_image );

				if ( is_wp_error( $result ) ) {
					$notice_type    = 'error';
					$notice_message = sprintf(
						/* translators: %s: error message. */
						__( 'Erreur lors de l’importation de l’image : %s', 'ajouter-image-par-url' ),
						esc_html( $result->get_error_message() )
					);
				} else {
					$notice_type    = 'success';
					$notice_message = __( 'Image ajoutée avec succès dans la médiathèque.', 'ajouter-image-par-url' );
					$preview_html   = aipurl_get_preview_html( $result );
				}
			}
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ajouter une image par URL', 'ajouter-image-par-url' ); ?></h1>

		<?php if ( ! empty( $notice_message ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice_type ); ?> is-dismissible">
				<p><?php echo esc_html( $notice_message ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'aipurl_ajouter_image_action', 'aipurl_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="url_image"><?php esc_html_e( 'URL de l’image', 'ajouter-image-par-url' ); ?></label>
					</th>
					<td>
						<input type="url" id="url_image" name="url_image" class="regular-text" placeholder="https://exemple.com/image.jpg" required />
						<p class="description"><?php esc_html_e( 'Colle ici l’URL directe de l’image à importer.', 'ajouter-image-par-url' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Ajouter l’image', 'ajouter-image-par-url' ), 'primary', 'aipurl_ajouter_image' ); ?>
		</form>

		<?php echo $preview_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<?php
}

/**
 * Ajoute l'image dans la médiathèque à partir de l'URL.
 *
 * @param string $url_image URL de l'image distante.
 * @return int|WP_Error
 */
function aipurl_ajouter_image_par_url( $url_image ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$id_image = media_sideload_image( $url_image, 0, null, 'id' );

	if ( is_wp_error( $id_image ) ) {
		return $id_image;
	}

	return (int) $id_image;
}

/**
 * Retourne le HTML de prévisualisation après import.
 *
 * @param int $attachment_id ID de la pièce jointe.
 * @return string
 */
function aipurl_get_preview_html( $attachment_id ) {
	$thumbnail = wp_get_attachment_image( $attachment_id, 'medium', false, array( 'style' => 'max-width:220px;height:auto;border:1px solid #ccd0d4;padding:4px;background:#fff;' ) );
	$edit_link = get_edit_post_link( $attachment_id );

	if ( empty( $thumbnail ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="card" style="margin-top:20px;max-width:260px;">
		<h2 style="margin-top:0;"><?php esc_html_e( 'Aperçu de l’image importée', 'ajouter-image-par-url' ); ?></h2>
		<p><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<?php if ( $edit_link ) : ?>
			<p><a class="button" href="<?php echo esc_url( $edit_link ); ?>"><?php esc_html_e( 'Modifier dans la médiathèque', 'ajouter-image-par-url' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}
