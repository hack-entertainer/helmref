<?php
if (PHP_SAPI !== 'cli' || $argc !== 2) exit(2);
$state = $argv[1];
$settings = json_decode(file_get_contents($state . '/settings.json'), true, 512, JSON_THROW_ON_ERROR);
define('WP_INSTALLING', true);
require $state . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
if (!is_blog_installed()) {
    wp_install('Sailing Coconuts', 'helmref-admin', 'operator@example.invalid', false, '', $settings['admin_password']);
}
$plugin = 'sailing-coconuts/sailing-coconuts.php';
if (!is_plugin_active($plugin)) {
    $result = activate_plugin($plugin);
    if (is_wp_error($result)) throw new RuntimeException($result->get_error_message());
}

$pages = [
    'home' => ['Sailing Coconuts', <<<'HTML'
<h2>Lion Town's premier greasy shortstop academy.</h2>
<p>Tardy to second base? Fielding ground balls like a baboon? For 32 years, Albeano Whimes has helped aspiring shortstops discover their inner coconuts.</p>
<p><a href="{{contact}}">Book your training session today.</a></p>
HTML],
    'services' => ['Services', <<<'HTML'
<h2>Greasy Glove Training</h2><p>Advanced techniques for slippery fielding situations.</p>
<h2>Coconut Batting Practice</h2><p>An unconventional approach to hand-eye coordination.</p>
<h2>Sailing the Bases</h2><p>Specialized footwork for habitually tardy athletes.</p>
HTML],
    'about' => ['About', <<<'HTML'
<p>Albeano Whimes founded Sailing Coconuts after a mysterious fog shrouded a baboon during the Lion Town regional championships. Baseball was never the same.</p>
HTML],
    'testimonials' => ['Testimonials', <<<'HTML'
<p>Fictional testimonials from the academy.</p>
<blockquote><p>I haven't been tardy to second base since.</p></blockquote>
<blockquote><p>My hands are greasier than ever.</p></blockquote>
<blockquote><p>Finally, someone who understands baseball and coconuts.</p></blockquote>
HTML],
    'contact' => ['Contact', "[sc_inquiry]"],
];

$ids = [];
foreach (['contact', 'home', 'services', 'about', 'testimonials'] as $slug) {
    $existing = get_page_by_path($slug);
    if ($existing) {
        if (!get_post_meta($existing->ID, '_sc_page', true)) {
            throw new RuntimeException('An unmanaged page already uses the requested slug: ' . $slug);
        }
        $ids[$slug] = $existing->ID;
        continue;
    }
    [$title, $content] = $pages[$slug];
    if ($slug === 'home') $content = str_replace('{{contact}}', esc_url(get_permalink($ids['contact'])), $content);
    $id = wp_insert_post([
        'post_type' => 'page', 'post_name' => $slug, 'post_title' => $title,
        'post_content' => $content, 'post_status' => 'publish', 'meta_input' => ['_sc_page' => '1'],
    ], true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    $ids[$slug] = $id;
}
if (!get_option('sc_initial_navigation')) {
    $menu = wp_get_nav_menu_object('Sailing Coconuts');
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu('Sailing Coconuts');
    if (is_wp_error($menu_id)) throw new RuntimeException($menu_id->get_error_message());
    $existing_items = wp_get_nav_menu_items($menu_id) ?: [];
    $indexed = array_map(static fn($item) => (int) $item->object_id, $existing_items);
    foreach (array_keys($pages) as $index => $slug) {
        if (in_array($ids[$slug], $indexed, true)) continue;
        $item = wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-object-id' => $ids[$slug], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type',
            'menu-item-title' => $slug === 'home' ? 'Home' : $pages[$slug][0],
            'menu-item-position' => $index + 1, 'menu-item-status' => 'publish',
        ]);
        if (is_wp_error($item)) throw new RuntimeException($item->get_error_message());
    }
    update_option('show_on_front', 'page');
    update_option('page_on_front', $ids['home']);
    update_option('sc_initial_navigation', 1);
}
echo "Provisioned Sailing Coconuts.\n";
