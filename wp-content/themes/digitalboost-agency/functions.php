<?php

function digitalboost_setup_theme() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'menu-principal' => 'Menu principal'
    ]);
}
add_action('after_setup_theme', 'digitalboost_setup_theme');


function digitalboost_enqueue_styles() {
    wp_enqueue_style('digitalboost-style', get_stylesheet_uri());

    wp_enqueue_script(
        'digitalboost-dynamic',
        get_template_directory_uri() . '/assets/js/dynamic.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'digitalboost_enqueue_styles');

function digitalboost_admin_menu() {

    add_menu_page(
        'DigitalBoost CRM',
        'DigitalBoost CRM',
        'manage_options',
        'digitalboost-crm',
        'digitalboost_dashboard_page',
        'dashicons-chart-area',
        3
    );

}

add_action('admin_menu', 'digitalboost_admin_menu');


function digitalboost_create_custom_tables() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'digitalboost_leads';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        nom varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        telephone varchar(50),
        type_demande varchar(100),
        budget varchar(100),
        message text,
        date_creation datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('init', 'digitalboost_create_custom_tables');


function digitalboost_save_devis_form($contact_form) {
    global $wpdb;

    if (!class_exists('WPCF7_Submission')) {
        return;
    }

    $submission = WPCF7_Submission::get_instance();

    if (!$submission) {
        return;
    }

    if ($contact_form->title() !== 'Demande de devis') {
        return;
    }

    $data = $submission->get_posted_data();

    $table_name = $wpdb->prefix . 'digitalboost_leads';

    $wpdb->insert(
        $table_name,
        [
            'nom'          => sanitize_text_field($data['contact'] ?? ''),
            'email'        => sanitize_email($data['email'] ?? ''),
            'telephone'    => sanitize_text_field($data['telephone'] ?? ''),
            'type_demande' => sanitize_text_field($data['projet'] ?? ''),
            'budget'       => sanitize_text_field($data['budget'] ?? ''),
            'message'      => sanitize_textarea_field($data['description'] ?? '')
        ],
        [
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s'
        ]
    );

    // Notifications email (client + admin)
    digitalboost_notify_new_devis([
        'nom'             => $data['contact'] ?? '',
        'email'           => $data['email'] ?? '',
        'service_demande' => $data['projet'] ?? '',
        'budget'          => $data['budget'] ?? '',
        'message'         => $data['description'] ?? ''
    ]);
}

add_action('wpcf7_mail_sent', 'digitalboost_save_devis_form');

function digitalboost_dashboard_page() {

global $wpdb;

$table = $wpdb->prefix . 'digitalboost_leads';

$total_leads = $wpdb->get_var(
"SELECT COUNT(*) FROM $table"
);

?>

<div class="wrap">

<h1>DigitalBoost CRM</h1>

<div style="display:flex;gap:20px;margin-top:30px;">

<div style="background:white;padding:25px;border-radius:12px;width:250px;">
<h2><?php echo $total_leads; ?></h2>
<p>Demandes de devis</p>
</div>

<div style="background:white;padding:25px;border-radius:12px;width:250px;">
<h2><?php echo count_users()['total_users']; ?></h2>
<p>Clients inscrits</p>
</div>

</div>

</div>

<?php

}


/* ==============================================================
   NOTIFICATIONS EMAIL AUTOMATIQUES
   - Nouveau devis reçu
   - Contrat disponible
   - Rendez-vous confirmé
   Emails envoyés au CLIENT + à l'ADMIN
============================================================== */

/**
 * Gabarit HTML commun pour tous les emails de l'agence.
 */
function digitalboost_email_template($titre, $contenu_html) {
    $site = get_bloginfo('name');

    ob_start();
    ?>
    <div style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
      <div style="max-width:560px;margin:auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
        <div style="background:#0f172a;padding:24px 28px;">
          <span style="font-size:22px;font-weight:900;color:#2563eb;">Digital<span style="color:#f59e0b;">Boost</span></span>
        </div>
        <div style="padding:28px;">
          <h1 style="font-size:20px;margin:0 0 16px;color:#0f172a;"><?php echo esc_html($titre); ?></h1>
          <div style="font-size:15px;line-height:1.6;color:#334155;">
            <?php echo $contenu_html; ?>
          </div>
        </div>
        <div style="background:#f8fafc;padding:18px 28px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
          © <?php echo date('Y') . ' ' . esc_html($site); ?> — Cet email a été envoyé automatiquement.
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Envoi d'un email HTML.
 */
function digitalboost_send_html_mail($to, $subject, $title, $body_html) {
    if (empty($to)) {
        return false;
    }

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>'
    ];

    return wp_mail(
        $to,
        $subject,
        digitalboost_email_template($title, $body_html),
        $headers
    );
}

/**
 * 1) NOUVEAU DEVIS REÇU
 */
function digitalboost_notify_new_devis($data) {
    $nom        = $data['nom'] ?? '';
    $email      = $data['email'] ?? '';
    $entreprise = $data['entreprise'] ?? '';
    $service    = $data['service_demande'] ?? ($data['type_demande'] ?? '');
    $budget     = $data['budget'] ?? '';
    $message    = $data['message'] ?? '';

    // Email au CLIENT
    if (is_email($email)) {
        $body  = '<p>Bonjour ' . esc_html($nom) . ',</p>';
        $body .= '<p>Nous avons bien reçu votre demande de devis. Notre équipe l\'étudie et reviendra vers vous très rapidement.</p>';
        $body .= '<p><strong>Récapitulatif :</strong></p>';
        $body .= '<ul>';
        $body .= '<li>Service : ' . esc_html($service) . '</li>';
        $body .= '<li>Budget : ' . esc_html($budget) . '</li>';
        $body .= '</ul>';
        $body .= '<p>À très vite,<br>L\'équipe DigitalBoost Agency</p>';

        digitalboost_send_html_mail($email, 'Votre demande de devis a bien été reçue', 'Demande de devis reçue', $body);
    }

    // Email à l'ADMIN
    $admin = get_option('admin_email');
    $body  = '<p>Une nouvelle demande de devis vient d\'être enregistrée.</p>';
    $body .= '<ul>';
    $body .= '<li><strong>Contact :</strong> ' . esc_html($nom) . '</li>';
    $body .= '<li><strong>Entreprise :</strong> ' . esc_html($entreprise) . '</li>';
    $body .= '<li><strong>Email :</strong> ' . esc_html($email) . '</li>';
    $body .= '<li><strong>Service :</strong> ' . esc_html($service) . '</li>';
    $body .= '<li><strong>Budget :</strong> ' . esc_html($budget) . '</li>';
    $body .= '</ul>';
    $body .= '<p><strong>Message :</strong><br>' . nl2br(esc_html($message)) . '</p>';

    digitalboost_send_html_mail($admin, 'Nouveau devis reçu — ' . $nom, 'Nouvelle demande de devis', $body);
}

/**
 * 2) CONTRAT DISPONIBLE
 * À appeler lorsqu'un contrat est rendu disponible pour un client.
 */
function digitalboost_notify_contract_available($user_id, $contrat_titre = 'Votre contrat') {
    $user = get_userdata($user_id);
    if (!$user) {
        return;
    }

    // Email au CLIENT
    $body  = '<p>Bonjour ' . esc_html($user->display_name) . ',</p>';
    $body .= '<p>Un nouveau contrat est désormais disponible dans votre espace client : <strong>' . esc_html($contrat_titre) . '</strong>.</p>';
    $body .= '<p><a href="' . esc_url(site_url('/mon-compte')) . '" style="display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:bold;">Consulter mon contrat</a></p>';
    $body .= '<p>L\'équipe DigitalBoost Agency</p>';

    digitalboost_send_html_mail($user->user_email, 'Votre contrat est disponible', 'Contrat disponible', $body);

    // Email à l'ADMIN
    $body_admin  = '<p>Le contrat « ' . esc_html($contrat_titre) . ' » a été mis à disposition de ' . esc_html($user->display_name) . ' (' . esc_html($user->user_email) . ').</p>';
    digitalboost_send_html_mail(get_option('admin_email'), 'Contrat mis à disposition — ' . $user->display_name, 'Contrat mis à disposition', $body_admin);
}

/**
 * 3) RENDEZ-VOUS CONFIRMÉ
 */
function digitalboost_notify_rdv_confirmed($nom, $email, $date_rdv = '') {
    // Email au CLIENT
    if (is_email($email)) {
        $body  = '<p>Bonjour ' . esc_html($nom) . ',</p>';
        $body .= '<p>Votre rendez-vous avec DigitalBoost Agency est confirmé.</p>';
        if ($date_rdv) {
            $body .= '<p><strong>Date :</strong> ' . esc_html($date_rdv) . '</p>';
        }
        $body .= '<p>Nous avons hâte d\'échanger avec vous. À bientôt !</p>';
        $body .= '<p>L\'équipe DigitalBoost Agency</p>';

        digitalboost_send_html_mail($email, 'Votre rendez-vous est confirmé', 'Rendez-vous confirmé', $body);
    }

    // Email à l'ADMIN
    $body_admin  = '<p>Un rendez-vous vient d\'être confirmé.</p>';
    $body_admin .= '<ul>';
    $body_admin .= '<li><strong>Client :</strong> ' . esc_html($nom) . '</li>';
    $body_admin .= '<li><strong>Email :</strong> ' . esc_html($email) . '</li>';
    if ($date_rdv) {
        $body_admin .= '<li><strong>Date :</strong> ' . esc_html($date_rdv) . '</li>';
    }
    $body_admin .= '</ul>';

    digitalboost_send_html_mail(get_option('admin_email'), 'Nouveau rendez-vous confirmé — ' . $nom, 'Rendez-vous confirmé', $body_admin);
}

/**
 * Branchement automatique : rendez-vous via Simply Schedule Appointments.
 * (Le hook se déclenche uniquement si le plugin SSA est actif.)
 */
function digitalboost_ssa_rdv_hook($appointment) {
    if (is_array($appointment)) {
        $nom   = trim(($appointment['customer_information']['Name'] ?? '') ?: ($appointment['title'] ?? ''));
        $email = $appointment['customer_information']['Email'] ?? '';
        $date  = $appointment['start_date'] ?? '';
        digitalboost_notify_rdv_confirmed($nom, $email, $date);
    }
}
add_action('ssa/appointment/booked', 'digitalboost_ssa_rdv_hook', 10, 1);


function digitalboost_protected_pages() {

    if (is_admin()) {
        return;
    }

    $protected_slugs = [
        'demande-de-devis',
        'rendez-vous',
        'mon-compte',
        'mes-services',
        'mes-contrats',
        'mes-projets',
        'mes-documents'
    ];

    if (is_page($protected_slugs) && !is_user_logged_in()) {
        wp_redirect(site_url('/mon-compte?access=restricted'));
        exit;
    }
}
add_action('template_redirect', 'digitalboost_protected_pages');