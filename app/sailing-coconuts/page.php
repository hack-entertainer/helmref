<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('sc-site'); ?>>
<?php wp_body_open(); ?>
<header class="sc-header">
    <div class="sc-wrap sc-header-inner">
        <a class="sc-brand" href="<?php echo esc_url(home_url('/')); ?>">Sailing Coconuts</a>
        <?php wp_nav_menu([
            'menu' => 'Sailing Coconuts',
            'container' => 'nav',
            'container_aria_label' => 'Primary',
            'fallback_cb' => false,
            'depth' => 1,
        ]); ?>
    </div>
</header>
<main class="sc-wrap sc-main">
    <?php while (have_posts()): the_post(); ?>
        <article>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</main>
<footer class="sc-footer">
    <div class="sc-wrap">Fictional training academy · Practice starts in Lion Town · <?php echo esc_html(HELMREF_TARGET); ?> reference instance · App <?php echo esc_html(sc_release()['version']); ?></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
