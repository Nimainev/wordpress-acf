<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
    <div class="menu-overlay"></div>
    <div class="container">
        <div class="header__inner">
            <button class="burger" aria-label="Открыть меню">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="header__logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo-link">
                    <?php
                    $logo = get_field('header_logo', 'option');
                    if ($logo && is_array($logo) && !empty($logo['url'])) : ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php bloginfo('name'); ?>">
                    <?php else : ?>
                        <img src="<?php echo esc_url(GTP_THEME_URI); ?>/img/logo.svg" alt="<?php bloginfo('name'); ?>">
                    <?php endif; ?>
                </a>
            </div>
            <nav class="header__menu">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'header',
                    'menu_class'     => 'header__menu-list',
                    'container'      => false,
                    'fallback_cb'    => 'gtp_header_menu_fallback',
                ));
                ?>
                <a href="#" class="header__buttons-btns open-modal mobail btn"><?php echo esc_html(get_field('header_btn_contact', 'option') ?: 'Связаться с нами'); ?></a>
            </nav>
            <div class="header__buttons">
                <button class="header__buttons-btns open-modal btn"><?php echo esc_html(get_field('header_btn_contact', 'option') ?: 'Связаться с нами'); ?></button>
                <?php
                $rent_url = get_field('header_btn_rent_url', 'option');
                if (!$rent_url) {
                    $rent_page = get_page_by_path('rent');
                    $rent_url = $rent_page ? get_permalink($rent_page) : home_url('/rent/');
                }
                ?>
                <?php $rent_btn_text = get_field('header_btn_rent_text', 'option') ?: 'Забронировать корт'; $rent_btn_parts = preg_match('/^(.+)\s+(.+)$/', $rent_btn_text, $m) ? array($m[1], $m[2]) : array($rent_btn_text, ''); ?>
                <a href="<?php echo esc_url($rent_url); ?>" class="header__buttons-btn btn"><?php echo esc_html($rent_btn_parts[0]); ?><?php if (!empty($rent_btn_parts[1])) { ?> <span><?php echo esc_html($rent_btn_parts[1]); ?></span><?php } ?></a>
            </div>
        </div>
    </div>
</header>
<main class="main">
