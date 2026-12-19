<?php
/**
 * Plugin Name: Sailing Coconuts
 * Description: Local reference site for a fictional shortstop academy.
 */
defined('ABSPATH') || exit;

const SC_SERVICES = [
    'greasy-glove' => 'Greasy Glove Training',
    'coconut-batting' => 'Coconut Batting Practice',
    'sailing-bases' => 'Sailing the Bases',
];
const SC_LEVELS = ['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'];

function sc_install_table(): void {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table = $wpdb->prefix . 'sc_inquiries';
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        submitted_at datetime NOT NULL,
        name varchar(120) NOT NULL,
        email varchar(254) NOT NULL,
        phone varchar(40) NOT NULL,
        experience varchar(20) NOT NULL,
        service varchar(30) NOT NULL,
        message text NOT NULL,
        PRIMARY KEY  (id)
    ) " . $wpdb->get_charset_collate() . ';');
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) {
        throw new RuntimeException('Inquiry table was not created.');
    }
}
register_activation_hook(__FILE__, 'sc_install_table');

function sc_release(): array {
    $release = json_decode(file_get_contents(__DIR__ . '/release.json'), true, 512, JSON_THROW_ON_ERROR);
    return ['revision' => $release['revision'], 'version' => $release['version']];
}

add_action('rest_api_init', static function (): void {
    register_rest_route('sailing-coconuts/v1', '/status', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => static function (): WP_REST_Response {
            global $wpdb;
            $ready = (string) $wpdb->get_var('SELECT 1') === '1';
            $response = new WP_REST_Response(
                ['ok' => $ready, 'target' => HELMREF_TARGET] + sc_release(),
                $ready ? 200 : 503
            );
            $response->header('Cache-Control', 'no-store');
            return $response;
        },
    ]);
});

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style('sailing-coconuts', plugins_url('site.css', __FILE__), [], sc_release()['revision']);
});
add_filter('template_include', static function (string $template): string {
    if (is_page() && get_post_meta(get_queried_object_id(), '_sc_page', true)) {
        return __DIR__ . '/page.php';
    }
    return $template;
});

function sc_request_result(): string {
    $state = $_GET['inquiry'] ?? '';
    if ($state === 'saved') return 'Training request saved locally.';
    if ($state === 'invalid') return 'Check the form fields and submit again.';
    if ($state === 'unavailable') return 'The request could not be saved. Try again.';
    return '';
}

function sc_options(array $choices): void {
    echo '<option value="">Select one</option>';
    foreach ($choices as $value => $label) {
        printf('<option value="%s">%s</option>', esc_attr($value), esc_html($label));
    }
}

add_shortcode('sc_inquiry', static function (): string {
    ob_start();
    ?>
    <form class="sc-inquiry" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <p>Use fictional contact details in this reference instance.</p>
        <?php if (sc_request_result() !== ''): ?>
            <p role="status"><?php echo esc_html(sc_request_result()); ?></p>
        <?php endif; ?>
        <input type="hidden" name="action" value="sc_submit_inquiry">
        <?php wp_nonce_field('sc_submit_inquiry', 'sc_nonce', false); ?>
        <label>Name <input name="name" required maxlength="120" autocomplete="name"></label>
        <label>Email <input name="email" type="email" required maxlength="254" autocomplete="email"></label>
        <label>Phone <input name="phone" type="tel" required maxlength="40" autocomplete="tel"></label>
        <label>Experience level <select name="experience" required><?php sc_options(SC_LEVELS); ?></select></label>
        <label>Service of interest <select name="service" required><?php sc_options(SC_SERVICES); ?></select></label>
        <label>Message <textarea name="message" required maxlength="2000" rows="4"></textarea></label>
        <button type="submit">Submit inquiry</button>
    </form>
    <?php
    return ob_get_clean();
});

function sc_handle_inquiry(): void {
    global $wpdb;
    $nonce = $_POST['sc_nonce'] ?? null;
    $result = 'invalid';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && is_string($nonce) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($nonce)), 'sc_submit_inquiry')) {
        $fields = ['name' => 120, 'email' => 254, 'phone' => 40, 'experience' => 20, 'service' => 30, 'message' => 2000];
        $values = [];
        foreach ($fields as $field => $limit) {
            $raw = $_POST[$field] ?? null;
            if (!is_string($raw)) break;
            $raw = trim(wp_unslash($raw));
            if ($raw === '' || strlen($raw) > $limit) break;
            $values[$field] = $field === 'message' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
            if ($values[$field] === '') break;
        }
        if (count($values) === count($fields) && !in_array('', $values, true) &&
            is_email($values['email']) && preg_match('/\A[+0-9(). -]{7,40}\z/D', $values['phone']) &&
            strlen(preg_replace('/\D/', '', $values['phone'])) >= 7 &&
            isset(SC_LEVELS[$values['experience']], SC_SERVICES[$values['service']])) {
            $values['submitted_at'] = current_time('mysql', true);
            $table = $wpdb->prefix . 'sc_inquiries';
            $result = $wpdb->insert($table, $values) === 1 ? 'saved' : 'unavailable';
        }
    }
    $contact = get_page_by_path('contact');
    $redirect = $contact ? get_permalink($contact) : home_url('/');
    wp_safe_redirect(add_query_arg('inquiry', $result, $redirect), 303);
    exit;
}
add_action('admin_post_nopriv_sc_submit_inquiry', 'sc_handle_inquiry');
add_action('admin_post_sc_submit_inquiry', 'sc_handle_inquiry');

add_action('admin_menu', static function (): void {
    add_management_page('Training inquiries', 'Training inquiries', 'manage_options', 'sc-inquiries', 'sc_render_inquiries');
});
function sc_render_inquiries(): void {
    if (!current_user_can('manage_options')) wp_die('You cannot view training inquiries.', '', ['response' => 403]);
    global $wpdb;
    $table = $wpdb->prefix . 'sc_inquiries';
    $inquiries = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC LIMIT 100", ARRAY_A);
    echo '<div class="wrap"><h1>Training inquiries</h1><p>Showing the latest 100 synthetic inquiries.</p>';
    echo '<table class="widefat striped"><thead><tr>';
    $headings = ['submitted_at' => 'UTC', 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone',
        'experience' => 'Experience', 'service' => 'Service', 'message' => 'Message'];
    foreach ($headings as $heading) echo '<th scope="col">' . esc_html($heading) . '</th>';
    echo '</tr></thead><tbody>';
    foreach ($inquiries as $row) {
        echo '<tr>';
        foreach ($headings as $key => $heading) echo '<td>' . esc_html($row[$key]) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
