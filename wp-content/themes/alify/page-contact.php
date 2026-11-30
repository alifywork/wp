<?php
/** Contact page with a native, plugin-free inquiry form. */
defined( 'ABSPATH' ) || exit;
get_header();
$email = sanitize_email( alify_get_field( 'alify_contact_email', alify_get_home_field( 'alify_cta_email', 'hello@alify.work' ) ) );
$phone = alify_get_field( 'alify_contact_phone' );
$address = alify_get_field( 'alify_contact_address' );
$status = isset( $_GET['contact'] ) && is_string( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
?>
<main id="main-content" class="container content-wrap contact-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-heading"><p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', __( 'Let’s talk', 'alify' ) ) ); ?></p><h1><?php the_title(); ?></h1><p class="collection-intro"><?php echo esc_html( alify_get_field( 'alify_page_intro', __( 'Tell us what you are building, what you need, or what you are curious about. We will get back to you soon.', 'alify' ) ) ); ?></p></header>
		<div class="row contact-page-grid">
			<div class="col contact-details-column"><div class="contact-details">
				<?php if ( $email ) : ?><div class="contact-detail"><span class="contact-detail-icon"><?php echo alify_icon( 'envelope-simple' ); ?></span><div><small><?php esc_html_e( 'Email', 'alify' ); ?></small><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></div></div><?php endif; ?>
				<?php if ( $phone ) : ?><div class="contact-detail"><span class="contact-detail-icon"><?php echo alify_icon( 'phone' ); ?></span><div><small><?php esc_html_e( 'Phone / WhatsApp', 'alify' ); ?></small><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></div></div><?php endif; ?>
				<?php if ( $address ) : ?><div class="contact-detail"><span class="contact-detail-icon"><?php echo alify_icon( 'map-pin' ); ?></span><div><small><?php esc_html_e( 'Location', 'alify' ); ?></small><span><?php echo esc_html( $address ); ?></span></div></div><?php endif; ?>
				<div class="contact-detail"><span class="contact-detail-icon"><?php echo alify_icon( 'clock' ); ?></span><div><small><?php esc_html_e( 'Working hours', 'alify' ); ?></small><span><?php esc_html_e( 'Monday–Friday · We reply within two working days', 'alify' ); ?></span></div></div>
			</div></div>
			<div class="col contact-form-column"><section class="contact-form-panel" aria-labelledby="contact-form-title">
				<h2 id="contact-form-title"><?php echo esc_html( alify_get_field( 'alify_contact_form_heading', __( 'Tell us about your project', 'alify' ) ) ); ?></h2>
				<?php if ( 'sent' === $status ) : ?><p class="form-notice form-notice-success" role="status"><?php esc_html_e( 'Thanks for getting in touch. Your message has been sent.', 'alify' ); ?></p><?php elseif ( 'error' === $status ) : ?><p class="form-notice form-notice-error" role="alert"><?php esc_html_e( 'Your message could not be sent. Please try again or email us directly.', 'alify' ); ?></p><?php endif; ?>
				<form class="contact-form" id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="alify_contact_submit">
					<input type="hidden" name="contact_page_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
					<?php wp_nonce_field( 'alify_contact_submit', 'alify_contact_nonce' ); ?>
					<div class="contact-form-trap" aria-hidden="true"><label><?php esc_html_e( 'Leave this field empty', 'alify' ); ?><input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
					<div class="row contact-form-fields">
						<div class="col contact-field contact-field-half"><label for="alify-contact-name"><?php esc_html_e( 'Your name', 'alify' ); ?></label><input id="alify-contact-name" name="alify_name" type="text" autocomplete="name" required></div>
						<div class="col contact-field contact-field-half"><label for="alify-contact-email"><?php esc_html_e( 'Email address', 'alify' ); ?></label><input id="alify-contact-email" name="alify_email" type="email" autocomplete="email" required></div>
						<div class="col contact-field contact-field-wide"><label for="alify-contact-company"><?php esc_html_e( 'Company (optional)', 'alify' ); ?></label><input id="alify-contact-company" name="alify_company" type="text" autocomplete="organization"></div>
						<div class="col contact-field contact-field-wide"><label for="alify-contact-message"><?php esc_html_e( 'Tell us a little about your project', 'alify' ); ?></label><textarea id="alify-contact-message" name="alify_message" rows="5" required></textarea></div>
						<div class="col contact-field contact-field-wide"><button class="button button-primary" type="submit"><?php echo esc_html( alify_get_field( 'alify_contact_form_button', __( 'Send inquiry', 'alify' ) ) ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></button></div>
					</div>
				</form>
			</section></div>
		</div>
		<?php $body = alify_get_field( 'alify_page_body' ); if ( $body ) : ?><div class="entry-content contact-page-body"><?php echo wp_kses_post( $body ); ?></div><?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer();
