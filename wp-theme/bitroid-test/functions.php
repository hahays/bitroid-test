<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'script', 'style']);
    add_theme_support('custom-logo');
    register_nav_menus([
        'primary' => 'Основное меню',
    ]);
});

add_action('wp_enqueue_scripts', function () {
    $theme_uri = get_template_directory_uri();
    $ver = wp_get_theme()->get('Version');
    wp_enqueue_style('normalize', $theme_uri . '/assets/css/normalize.css', [], $ver);
    wp_enqueue_style('main', $theme_uri . '/assets/css/main.css', ['normalize'], $ver);
    wp_enqueue_script('main-js', $theme_uri . '/assets/js/main.js', [], $ver, true);
});

add_action('wp_head', function () {
    $desc = get_bloginfo('description');
    $home = home_url('/');
    echo '<meta name="theme-color" content="#242424">' . "\n";
    echo '<meta name="format-detection" content="telephone=no">' . "\n";
    echo '<link rel="canonical" href="' . esc_url($home) . '">' . "\n";
    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
}, 1);

add_action('wp_head', function () {
    $home  = home_url('/');
    $title = wp_get_document_title();
    $desc  = get_bloginfo('description');
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($home) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    if ($desc) {
        echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    }
}, 5);

add_action('wp_head', function () {
    $home = home_url('/');
    $site = get_bloginfo('name');

    $logo_url = '';
    if (function_exists('has_custom_logo') && has_custom_logo()) {
        $logo_id  = get_theme_mod('custom_logo');
        $logo_url = wp_get_attachment_image_url($logo_id, 'full');
    } elseif (function_exists('has_site_icon') && has_site_icon()) {
        $logo_url = get_site_icon_url();
    }

    $website = [
        '@type' => 'WebSite',
        'name'  => $site,
        'url'   => $home,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => $home . '?s={search_term_string}',
            'query-input' => 'required name=search_term_string'
        ]
    ];

    $organization = [
        '@type' => 'Organization',
        'name'  => $site,
        'url'   => $home,
        'sameAs' => [
            'https://t.me/your-channel',
            'https://www.youtube.com/@your-channel'
        ],
        'contactPoint' => [[
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'email' => 'test@mail.ru',
            'telephone' => '+7-900-444-55-88'
        ]]
    ];

    if (!empty($logo_url)) {
        $organization['logo'] = [
            '@type' => 'ImageObject',
            'url'   => $logo_url
        ];
    }

    $json = [
        '@context' => 'https://schema.org',
        '@graph'   => [$website, $organization]
    ];

    echo '<script type="application/ld+json">' .
        wp_json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
        '</script>' . "\n";
}, 9);
