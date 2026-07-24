<?php
/**
 * Template for Password Required screen.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shrikant_short_links_slug_text = isset( $slug ) ? '/' . esc_html( $slug ) : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php esc_html_e( 'Password Required', 'shrikant-short-links' ); ?></title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background: radial-gradient(circle at top right, #f8fafc, #f1f5f9); color: #1e293b; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box;">
	<div style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05); padding: 40px; max-width: 420px; width: 100%; border: 1px solid #e2e8f0; box-sizing: border-box;">
		<span style="font-size: 40px; margin-bottom: 20px; display: inline-block; text-align: center; width: 100%;">🔒</span>
		<h1 style="font-size: 22px; font-weight: 700; margin: 0 0 8px 0; color: #0f172a; text-align: center; font-family: inherit;"><?php esc_html_e( 'Password Required', 'shrikant-short-links' ); ?></h1>
		<p style="font-size: 14px; line-height: 1.5; color: #64748b; margin: 0 0 24px 0; text-align: center; font-family: inherit;">
			<?php
			/* translators: %s: short link slug */
			printf( esc_html__( 'The short link %s is password protected. Enter the password to continue.', 'shrikant-short-links' ), '<strong>' . esc_html( $shrikant_short_links_slug_text ) . '</strong>' );
			?>
		</p>
		
		<?php if ( ! empty( $password_error ) ) : ?>
			<div style="background: #fef2f2; border: 1px solid #fee2e2; color: #ef4444; border-radius: 10px; padding: 12px; font-size: 13px; margin-bottom: 20px; text-align: center; font-weight: 500; font-family: inherit;">
				<?php echo esc_html( $password_error ); ?>
			</div>
		<?php endif; ?>

		<form method="post" action="" style="display: flex; flex-direction: column; gap: 15px;">
			<?php wp_nonce_field( 'shrikant_short_links_unlock_action_' . ( isset( $slug ) ? $slug : '' ), 'shrikant_short_links_unlock_nonce' ); ?>
			<div style="display: flex; flex-direction: column; gap: 6px;">
				<label for="ssl_password" style="font-size: 13px; font-weight: 600; color: #475569; font-family: inherit;"><?php esc_html_e( 'Enter Password', 'shrikant-short-links' ); ?></label>
				<input type="password" name="shrikant_short_links_password" id="ssl_password" style="font-family: inherit; font-size: 15px; padding: 12px 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; outline: none; transition: all 0.2s; box-sizing: border-box; width: 100%;" placeholder="••••••••" required autofocus autocomplete="off" onfocus="this.style.borderColor='#4f46e5'; this.style.boxShadow='0 0 0 4px rgba(79, 70, 229, 0.1)';" onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';" />
			</div>
			
			<button type="submit" name="shrikant_short_links_password_submit" style="font-family: inherit; font-size: 14px; font-weight: 600; background: #4f46e5; color: #ffffff; border: none; border-radius: 10px; padding: 14px; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">
				<?php esc_html_e( 'Unlock & Redirect', 'shrikant-short-links' ); ?>
			</button>
		</form>
	</div>
</body>
</html>
