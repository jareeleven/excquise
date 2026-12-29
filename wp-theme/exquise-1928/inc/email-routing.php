<?php
if (!defined('ABSPATH')) exit;

/**
 * Email routing for contact form (like Serina-style routing by subject)
 * - Routes to different emails based on subject
 * - Uses wp_mail
 * - AJAX endpoint + fallback normal POST
 */

function exquise_get_routed_email($subject_key) {
    $map = [
        'Information générale'      => exquise_get('exquise_route_general', get_option('admin_email')),
        'Demande de partenariat'    => exquise_get('exquise_route_partner', get_option('admin_email')),
        'Distribution / Revente'    => exquise_get('exquise_route_partner', get_option('admin_email')),
        'Recrutement'               => exquise_get('exquise_route_recruitment', get_option('admin_email')),
        'Autre'                     => exquise_get('exquise_route_other', get_option('admin_email')),
    ];
    if (isset($map[$subject_key]) && is_email($map[$subject_key])) return $map[$subject_key];
    $fallback = exquise_get('exquise_route_other', get_option('admin_email'));
    return is_email($fallback) ? $fallback : get_option('admin_email');
}

function exquise_handle_contact_submission() {
    // nonce
    $nonce = isset($_POST['nonce']) ? $_POST['nonce'] : (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : '');
    if (!wp_verify_nonce($nonce, 'exquise_contact_nonce')) {
        return ['ok' => false, 'message' => 'Erreur de sécurité. Veuillez rafraîchir la page.'];
    }

    // honeypot
    if (!empty($_POST['website'])) {
        return ['ok' => true, 'message' => 'Merci.']; // silently accept bots
    }

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? 'Information générale');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        return ['ok' => false, 'message' => 'Merci de renseigner les champs obligatoires.'];
    }
    if (!is_email($email)) {
        return ['ok' => false, 'message' => 'Adresse email invalide.'];
    }

    $to = exquise_get_routed_email($subject);
    $prefix = exquise_get('exquise_route_subject_prefix', "[L'EXQUISE 1928]");
    $mail_subject = $prefix . ' ' . $subject . ' — ' . $name;

    $body  = "Nouveau message depuis le site L'EXQUISE 1928\n\n";
    $body .= "Nom: {$name}\n";
    $body .= "Email: {$email}\n";
    $body .= "Téléphone: {$phone}\n";
    $body .= "Sujet: {$subject}\n";
    $body .= "Destination (routage): {$to}\n\n";
    $body .= "Message:\n{$message}\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];

    $sent = wp_mail($to, $mail_subject, $body, $headers);

    // Optional: store in DB as simple log (private CPT-like option) for admin traceability
    $log = get_option('exquise_contact_log', []);
    if (!is_array($log)) $log = [];
    array_unshift($log, [
        'date' => current_time('mysql'),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'to' => $to,
        'message' => mb_substr($message, 0, 2000),
        'sent' => $sent ? 1 : 0,
    ]);
    $log = array_slice($log, 0, 200);
    update_option('exquise_contact_log', $log, false);

    if ($sent) {
        return ['ok' => true, 'message' => 'Merci, votre message a bien été envoyé. Notre équipe vous répondra rapidement.'];
    }
    return ['ok' => false, 'message' => "Le message n'a pas pu être envoyé. Merci de réessayer ou de nous contacter par email."];
}

add_action('wp_ajax_exquise_contact', function () {
    $res = exquise_handle_contact_submission();
    wp_send_json($res);
});
add_action('wp_ajax_nopriv_exquise_contact', function () {
    $res = exquise_handle_contact_submission();
    wp_send_json($res);
});

/* Fallback normal POST (no JS) */
add_action('admin_post_nopriv_exquise_contact', 'exquise_contact_post_fallback');
add_action('admin_post_exquise_contact', 'exquise_contact_post_fallback');
function exquise_contact_post_fallback() {
    $res = exquise_handle_contact_submission();
    $redirect = wp_get_referer() ? wp_get_referer() : home_url('/');
    $redirect = add_query_arg('contact_status', $res['ok'] ? 'ok' : 'error', $redirect);
    $redirect = add_query_arg('contact_msg', rawurlencode($res['message']), $redirect);
    wp_safe_redirect($redirect);
    exit;
}

/**
 * Shortcode: [exquise_contact_form]
 */
add_shortcode('exquise_contact_form', function () {
    $status = isset($_GET['contact_status']) ? sanitize_text_field($_GET['contact_status']) : '';
    $msg = isset($_GET['contact_msg']) ? sanitize_text_field(rawurldecode($_GET['contact_msg'])) : '';
    ob_start(); ?>
    <div class="form-wrap">
      <h3>Envoyez-nous un message</h3>
      <p>Pour toute demande d'information, de distribution ou de partenariat, remplissez le formulaire ci-dessous.</p>
      <?php if ($msg): ?>
        <p class="form-status" style="color:<?php echo $status==='ok' ? '#6A7A55' : '#A65A4A'; ?>;"><?php echo esc_html($msg); ?></p>
      <?php endif; ?>
      <form id="contactForm" class="exquise-contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="exquise_contact">
        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('exquise_contact_nonce')); ?>">
        <div style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
          <div class="field"><label for="name">Nom complet *</label><input type="text" id="name" name="name" required placeholder="Votre nom" /></div>
          <div class="field"><label for="email">Email *</label><input type="email" id="email" name="email" required placeholder="votre@email.com" /></div>
          <div class="field"><label for="phone">Téléphone</label><input type="tel" id="phone" name="phone" placeholder="+213 ..." /></div>
          <div class="field"><label for="subject">Sujet</label>
            <select id="subject" name="subject">
              <option value="Information générale">Information générale</option>
              <option value="Demande de partenariat">Demande de partenariat</option>
              <option value="Distribution / Revente">Distribution / Revente</option>
              <option value="Recrutement">Recrutement</option>
              <option value="Autre">Autre</option>
            </select>
          </div>
          <div class="field full"><label for="message">Message *</label><textarea id="message" name="message" required placeholder="Votre message..."></textarea></div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Envoyer le message</button>
          <p class="form-note">* Champs obligatoires.</p>
        </div>
        <p class="form-status" id="formStatus" aria-live="polite"></p>
      </form>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * Admin page: view contact routing log
 */
add_action('admin_menu', function(){
    add_menu_page('Messages Contact', 'Messages Contact', 'manage_options', 'exquise-contact-log', 'exquise_contact_log_page', 'dashicons-email-alt2', 26);
});
function exquise_contact_log_page() {
    if (!current_user_can('manage_options')) return;
    $log = get_option('exquise_contact_log', []);
    echo '<div class="wrap"><h1>Messages Contact (routage)</h1>';
    echo '<p>Les destinations sont configurables dans <strong>Apparence &gt; Personnaliser &gt; L\'EXQUISE 1928 — Réglages du site &gt; Routage des emails</strong>.</p>';
    if (empty($log)) { echo '<p>Aucun message pour le moment.</p></div>'; return; }
    echo '<table class="widefat striped"><thead><tr><th>Date</th><th>Nom</th><th>Email</th><th>Sujet</th><th>Destinataire</th><th>Statut</th><th>Message</th></tr></thead><tbody>';
    foreach ($log as $row) {
        echo '<tr>';
        echo '<td>'.esc_html($row['date'] ?? '').'</td>';
        echo '<td>'.esc_html($row['name'] ?? '').'</td>';
        echo '<td>'.esc_html($row['email'] ?? '').'</td>';
        echo '<td>'.esc_html($row['subject'] ?? '').'</td>';
        echo '<td>'.esc_html($row['to'] ?? '').'</td>';
        echo '<td>'.(!empty($row['sent']) ? '<span style="color:green;font-weight:600">Envoyé</span>' : '<span style="color:#b00;font-weight:600">Échec</span>').'</td>';
        echo '<td>'.esc_html(mb_substr($row['message'] ?? '',0,180)).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
