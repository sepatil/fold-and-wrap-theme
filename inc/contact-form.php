<?php
/**
 * Custom enquiry form handler.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Redirect back to the contact page with a status.
 */
function fw_enquiry_redirect($status) {
    $redirect = wp_get_referer();

    if (!$redirect) {
        $redirect = home_url('/contact/');
    }

    $redirect = remove_query_arg('enquiry', $redirect);
    $redirect = add_query_arg('enquiry', $status, $redirect);

    wp_safe_redirect($redirect);
    exit;
}

/**
 * Process custom enquiry submissions.
 */
function fw_handle_custom_enquiry() {

    // Only accept POST requests.
    if ('POST' !== $_SERVER['REQUEST_METHOD']) {
        fw_enquiry_redirect('error');
    }

    // Verify security nonce.
    if (
        !isset($_POST['fw_enquiry_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['fw_enquiry_nonce'])),
            'fw_custom_enquiry'
        )
    ) {
        fw_enquiry_redirect('error');
    }

    // Honeypot spam check.
    if (!empty($_POST['website'])) {
        // Show a generic success response to automated spam submissions.
        fw_enquiry_redirect('success');
    }

    // Collect and sanitize fields.
    $name = isset($_POST['customer_name'])
        ? sanitize_text_field(wp_unslash($_POST['customer_name']))
        : '';

    $email = isset($_POST['customer_email'])
        ? sanitize_email(wp_unslash($_POST['customer_email']))
        : '';

    $phone = isset($_POST['customer_phone'])
        ? sanitize_text_field(wp_unslash($_POST['customer_phone']))
        : '';

    $city = isset($_POST['customer_city'])
        ? sanitize_text_field(wp_unslash($_POST['customer_city']))
        : '';

    $requirement_type = isset($_POST['requirement_type'])
        ? sanitize_text_field(wp_unslash($_POST['requirement_type']))
        : '';

    $occasion = isset($_POST['occasion'])
        ? sanitize_text_field(wp_unslash($_POST['occasion']))
        : '';

    $quantity = isset($_POST['quantity'])
        ? absint(wp_unslash($_POST['quantity']))
        : 0;

    $required_date = isset($_POST['required_date'])
        ? sanitize_text_field(wp_unslash($_POST['required_date']))
        : '';

    $budget = isset($_POST['budget'])
        ? sanitize_text_field(wp_unslash($_POST['budget']))
        : '';

    $preferred_contact = isset($_POST['preferred_contact'])
        ? sanitize_text_field(wp_unslash($_POST['preferred_contact']))
        : '';

    $design_reference = isset($_POST['design_reference'])
        ? esc_url_raw(wp_unslash($_POST['design_reference']))
        : '';

    $details = isset($_POST['requirement_details'])
        ? sanitize_textarea_field(wp_unslash($_POST['requirement_details']))
        : '';

    $consent = isset($_POST['customer_consent'])
        ? sanitize_text_field(wp_unslash($_POST['customer_consent']))
        : '';

    // Validate required fields.
    if (
        empty($name) ||
        empty($email) ||
        !is_email($email) ||
        empty($phone) ||
        empty($requirement_type) ||
        strlen($details) < 10 ||
        'yes' !== $consent
    ) {
        fw_enquiry_redirect('error');
    }

    // Validate the optional date.
    if (!empty($required_date)) {
        $date_object = DateTime::createFromFormat('Y-m-d', $required_date);

        if (!$date_object || $date_object->format('Y-m-d') !== $required_date) {
            fw_enquiry_redirect('error');
        }
    }

    // Prevent unreasonable quantity values.
    if ($quantity > 100000) {
        fw_enquiry_redirect('error');
    }

    // Email recipient.
    $recipient = apply_filters(
        'fw_custom_enquiry_recipient',
        get_option('admin_email')
    );

    if (!is_email($recipient)) {
        fw_enquiry_redirect('error');
    }

    $subject = sprintf(
        'New Custom Enquiry from %s',
        $name
    );

    // Build a readable email.
    $message = "NEW CUSTOM ENQUIRY - FOLD & WRAP\n";
    $message .= "====================================\n\n";

    $message .= "CUSTOMER DETAILS\n";
    $message .= "Name: {$name}\n";
    $message .= "Email: {$email}\n";
    $message .= "Phone: {$phone}\n";
    $message .= "City / Location: " . ($city ?: 'Not provided') . "\n\n";

    $message .= "REQUIREMENT DETAILS\n";
    $message .= "Type: {$requirement_type}\n";
    $message .= "Occasion: " . ($occasion ?: 'Not specified') . "\n";
    $message .= "Quantity: " . ($quantity ?: 'Not specified') . "\n";
    $message .= "Required By: " . ($required_date ?: 'Not specified') . "\n";
    $message .= "Budget: " . ($budget ?: 'Not specified') . "\n";
    $message .= "Preferred Contact: " . ($preferred_contact ?: 'Not specified') . "\n";
    $message .= "Design Reference: " . ($design_reference ?: 'Not provided') . "\n\n";

    $message .= "CUSTOMER'S DESCRIPTION\n";
    $message .= "------------------------------------\n";
    $message .= $details . "\n\n";

    $message .= "Submitted: " . current_time('mysql') . "\n";

    // Set a valid site-domain sender and the customer's address as Reply-To.
    $site_host = wp_parse_url(home_url(), PHP_URL_HOST);
    $site_host = preg_replace('/^www\./', '', (string) $site_host);

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    if ($site_host && is_email('website@' . $site_host)) {
        $headers[] = 'From: Fold & Wrap Website <website@' . $site_host . '>';
    }

    $sent = wp_mail(
        $recipient,
        $subject,
        $message,
        $headers
    );

    if ($sent) {
        fw_enquiry_redirect('success');
    }

    fw_enquiry_redirect('error');
}

add_action('admin_post_nopriv_fw_submit_custom_enquiry', 'fw_handle_custom_enquiry');
add_action('admin_post_fw_submit_custom_enquiry', 'fw_handle_custom_enquiry');
