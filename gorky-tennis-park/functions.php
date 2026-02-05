<?php
/**
 * Gorky Tennis Park — функции темы
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GTP_THEME_VERSION', '1.0');
define('GTP_THEME_URI', get_template_directory_uri());
define('GTP_THEME_DIR', get_template_directory());

// Подключение стилей и скриптов
function gtp_scripts_styles() {
    wp_enqueue_style(
        'gtp-fonts',
        'https://fonts.googleapis.com/css2?family=Geologica:wght,CRSV@100..900,0&family=Inter:ital,opsz,wght@0,14..32,100..900&family=Manrope:wght@200..800&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
        array(),
        '12'
    );
    wp_enqueue_style(
        'gtp-main',
        GTP_THEME_URI . '/css/style.css',
        array('swiper'),
        GTP_THEME_VERSION
    );
    wp_enqueue_style(
        'gtp-images-fit',
        GTP_THEME_URI . '/css/images-fit.css',
        array('gtp-main'),
        GTP_THEME_VERSION
    );

    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
        array(),
        '12',
        true
    );
    wp_enqueue_script(
        'gtp-main',
        GTP_THEME_URI . '/js/script.js',
        array('swiper'),
        GTP_THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'gtp_scripts_styles');

// Поддержка темы
function gtp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    load_theme_textdomain('gorky-tennis-park', GTP_THEME_DIR . '/languages');
}
add_action('after_setup_theme', 'gtp_theme_setup');

// Регистрация меню
function gtp_menus() {
    register_nav_menus(array(
        'header' => __('Меню в шапке', 'gorky-tennis-park'),
        'footer' => __('Меню в подвале', 'gorky-tennis-park'),
    ));
}
add_action('init', 'gtp_menus');

// Классы для меню (совместимость с разметкой темы)
function gtp_nav_menu_css_class($classes, $item, $args) {
    if ($args->theme_location === 'header') {
        $classes[] = 'header__menu-item';
    }
    if ($args->theme_location === 'footer') {
        $classes[] = 'footer__nav-item';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'gtp_nav_menu_css_class', 10, 3);

function gtp_nav_menu_link_attributes($atts, $item, $args) {
    if ($args->theme_location === 'header') {
        $atts['class'] = 'header__menu-link';
    }
    if ($args->theme_location === 'footer') {
        $atts['class'] = 'footer__nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'gtp_nav_menu_link_attributes', 10, 3);

// Fallback меню подвала
function gtp_footer_menu_fallback() {
    $items = array(
        array('Главная', home_url('/')),
        array('О нас', home_url('/about/')),
        array('Тренеры', home_url('/#coaches')),
        array('Программы', home_url('/programs/')),
        array('Академия GTP', '#'),
        array('Тренажерный зал', '#'),
        array('Турниры', home_url('/tournaments/')),
        array('Политика конфиденциальности', '#'),
    );
    echo '<ul class="footer__nav-list"><li class="footer__nav-item">';
    echo implode('</li><li class="footer__nav-item">', array_map(function ($i) {
        return '<a href="' . esc_url($i[1]) . '" class="footer__nav-link">' . esc_html($i[0]) . '</a>';
    }, $items));
    echo '</li></ul>';
}

// Fallback меню шапки
function gtp_header_menu_fallback() {
    $pages = array(
        array('Главная', home_url('/')),
        array('О нас', home_url('/about/')),
        array('Программы', home_url('/programs/')),
        array('Турниры', home_url('/tournaments/')),
        array('Тренеры', home_url('/#coaches')),
        array('Магазин', home_url('/shop/')),
        array('Сертификаты', home_url('/certificates/')),
        array('Сервис', home_url('/#services')),
    );
    echo '<ul class="header__menu-list">';
    foreach ($pages as $p) {
        $active = (is_front_page() && $p[0] === 'Главная') ? ' header__menu-link active' : '';
        echo '<li class="header__menu-item"><a href="' . esc_url($p[1]) . '" class="header__menu-link' . $active . '">' . esc_html($p[0]) . '</a></li>';
    }
    echo '</ul>';
}

// ACF Options Page (для общих настроек и главной страницы)
function gtp_acf_options_page() {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
            'page_title' => 'Настройки главной страницы',
            'menu_title' => 'Главная (ACF)',
            'menu_slug'  => 'gtp-home-settings',
            'capability' => 'edit_posts',
            'redirect'   => false,
        ));
    }
}
add_action('acf/init', 'gtp_acf_options_page');

// Регистрация полей ACF (только если плагин ACF установлен)
if (function_exists('acf_add_local_field_group')) {
    require_once GTP_THEME_DIR . '/inc/acf-fields.php';
    require_once GTP_THEME_DIR . '/inc/acf-fields-pages.php';
}

// Хелпер: URL изображения из ACF (массив или ID) или дефолт
function gtp_img_url($img, $default = '') {
    if (is_array($img) && !empty($img['url'])) {
        return esc_url($img['url']);
    }
    if (is_numeric($img)) {
        $src = wp_get_attachment_image_url($img, 'full');
        return $src ? esc_url($src) : $default;
    }
    return $default ? esc_url($default) : '';
}
