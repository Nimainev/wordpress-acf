<?php
/**
 * Template Name: О нас
 * Шаблон страницы «О нас» — все секции редактируются через ACF на этой странице
 */
get_header();

$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
$rent_url = get_field('about_btn_url') ?: (get_permalink(get_page_by_path('rent')) ?: home_url('/rent/'));
?>
        <section class="hero hero--in hero--en">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'О Нас'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'О Нас'); ?></h1>
                </div>
            </div>
        </section>

        <section class="about">
            <div class="decor abotdecor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container decor-content">
                <div class="about__inner">
                    <div class="about__photo">
                        <?php $about_img = get_field('about_image'); ?>
                        <img src="<?php echo esc_url(gtp_img_url($about_img, $t . '/img/about-2.jpg')); ?>" alt="">
                    </div>
                    <div class="about__content">
                        <h2 class="about__title"><?php echo esc_html(get_field('about_title') ?: 'О нас'); ?></h2>
                        <div class="about__text"><?php echo wp_kses_post(get_field('about_text') ?: '<p class="text">Gorky Tennis Park — это современный теннисный комплекс, созданный для тех, кто ценит высокий уровень сервиса, профессиональный подход и атмосферу спорта.</p><p class="text">В основе работы Gorky Tennis Park лежит системный подход к обучению и индивидуальная работа с каждым клиентом.</p>'); ?></div>
                        <a href="<?php echo esc_url($rent_url); ?>" class="about__btn btn-tu btn">
                            <span><?php echo esc_html(get_field('about_btn_text') ?: 'Забронировать корт'); ?></span>
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="coaches" class="coaches">
            <div class="decor decor-8"><img src="<?php echo esc_url($t); ?>/img/decor-8.svg" alt=""></div>
            <div class="decor decor-9"><img src="<?php echo esc_url($t); ?>/img/decor-9.svg" alt=""></div>
            <div class="decor decor-10"><img src="<?php echo esc_url($t); ?>/img/decor-10.svg" alt=""></div>
            <div class="container decor-content">
                <span class="coaches__overtitle overtitle"><?php echo esc_html(get_field('coaches_overtitle') ?: '# Наша команда профессионалов'); ?></span>
                <div class="coaches__top top">
                    <h2 class="coaches__title title"><?php echo esc_html(get_field('coaches_title') ?: 'Опытные и лицензированные тренеры, которые помогут раскрыть потенциал каждого игрока'); ?></h2>
                    <p class="coaches__text text"><?php echo esc_html(get_field('coaches_text') ?: 'В Gorky Tennis Park работают тренеры с международными сертификатами и многолетним опытом работы с детьми и взрослыми.'); ?></p>
                </div>
                <ul class="coaches__cards">
                    <?php
                    $coaches = get_field('coaches_cards');
                    $coaches_defaults = array(
                        array('name' => 'Alexey Politikov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 18 years', 'img' => 'coaches-1.jpg'),
                        array('name' => 'Artem Ashcheulov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 9 years', 'img' => 'coaches-2.jpg'),
                        array('name' => 'Victor Leptikov', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 10 years', 'img' => 'coaches-3.jpg'),
                        array('name' => 'Tatiana Bocharova', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 11 years', 'img' => 'coaches-4.jpg'),
                        array('name' => 'Olga Ippolitova', 'specialty' => 'Experience: 24 years', 'experience' => 'Tennis coach', 'img' => 'coaches-5.jpg'),
                        array('name' => 'Ruslan Abdullatypov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 15 years', 'img' => 'coaches-6.jpg'),
                    );
                    if (empty($coaches) || !is_array($coaches)) $coaches = $coaches_defaults;
                    foreach ($coaches as $k => $c) :
                        $cimg = is_array($c) && !empty($c['photo']) ? gtp_img_url($c['photo'], $t . '/img/coaches-1.jpg') : $t . '/img/' . ($coaches_defaults[$k % 6]['img'] ?? 'coaches-1.jpg');
                        $cname = is_array($c) && !empty($c['name']) ? $c['name'] : ($coaches_defaults[$k % 6]['name'] ?? '');
                        $cspec = is_array($c) && !empty($c['specialty']) ? $c['specialty'] : ($coaches_defaults[$k % 6]['specialty'] ?? '');
                        $cexp = is_array($c) && !empty($c['experience']) ? $c['experience'] : ($coaches_defaults[$k % 6]['experience'] ?? '');
                    ?>
                    <li class="coaches__card">
                        <img src="<?php echo esc_url($cimg); ?>" alt="" class="coaches__card-img">
                        <div class="coaches__card-name">
                            <h2 class="coaches__card-title"><?php echo esc_html($cname); ?></h2>
                            <span class="coaches__card-special"><?php echo esc_html($cspec); ?></span>
                        </div>
                        <span class="coaches__card-years"><?php echo esc_html($cexp); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?php echo esc_url(get_field('coaches_btn_url') ?: '#'); ?>" class="coaches__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('coaches_btn_text') ?: 'Смотреть всех'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
        </section>

        <section class="courts">
            <div class="decor decor-11"><img src="<?php echo esc_url($t); ?>/img/decor-11.svg" alt=""></div>
            <div class="container decor-content">
                <span class="courts__ovetritle overtitle"><?php echo esc_html(get_field('courts_overtitle') ?: '# Современная инфраструктура'); ?></span>
                <div class="courts__top top">
                    <h2 class="courts__title title"><?php echo esc_html(get_field('courts_title') ?: 'Наши корты обеспечивают профессиональные условия для тренировок и турниров любого уровня'); ?></h2>
                    <p class="courts__text text"><?php echo esc_html(get_field('courts_text') ?: 'Крытые и открытые корты Gorky Tennis Park соответствуют международным стандартам.'); ?></p>
                </div>
                <div class="courts__slider swiper myCourts">
                    <div class="swiper-wrapper">
                        <?php
                        $courts_slides = get_field('courts_gallery');
                        if (empty($courts_slides) || !is_array($courts_slides)) $courts_slides = array_fill(0, 5, array('image_left' => null, 'image_right' => null));
                        foreach ($courts_slides as $slide) :
                            $img_l = is_array($slide) && !empty($slide['image_left']) ? gtp_img_url($slide['image_left'], $t . '/img/courts-1.jpg') : $t . '/img/courts-1.jpg';
                            $img_r = is_array($slide) && !empty($slide['image_right']) ? gtp_img_url($slide['image_right'], $t . '/img/courts-2.jpg') : $t . '/img/courts-2.jpg';
                        ?>
                        <div class="swiper-slide">
                            <div class="courts__photos">
                                <img src="<?php echo esc_url($img_l); ?>" alt="" class="courts__photos-img">
                                <img src="<?php echo esc_url($img_r); ?>" alt="" class="courts__photos-img">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <a href="<?php echo esc_url(get_field('courts_btn_url') ?: $rent_url); ?>" class="courts__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('courts_btn_text') ?: 'Забронировать корт'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
            <div class="decor decor-12"><img src="<?php echo esc_url($t); ?>/img/decor-12.svg" alt=""></div>
        </section>

        <section class="certificates">
            <div class="decor aboutdecor-2"><img src="<?php echo esc_url($t); ?>/img/aboutdecor-2.svg" alt=""></div>
            <div class="container decor-content">
                <div class="certificates__top">
                    <div class="certificates__overtitle overtitle"><?php echo esc_html(get_field('cert_overtitle') ?: '# Лицензии и признания'); ?></div>
                    <h2 class="certificates__title title"><?php echo esc_html(get_field('cert_title') ?: 'Наши сертификаты подтверждают высокий уровень профессионализма и соответствие международным стандартам'); ?></h2>
                </div>
                <div class="certificates__slider swiper mySertifi">
                    <div class="swiper-wrapper">
                        <?php
                        $cert_imgs = get_field('cert_slider');
                        if (empty($cert_imgs) || !is_array($cert_imgs)) $cert_imgs = array_fill(0, 9, array('image' => null));
                        foreach ($cert_imgs as $ci) :
                            $cert_src = $t . '/img/scertificates-1.png';
                            if (is_array($ci) && !empty($ci['image'])) $cert_src = gtp_img_url($ci['image'], $cert_src);
                            elseif (is_numeric($ci)) { $u = wp_get_attachment_image_url($ci, 'full'); if ($u) $cert_src = $u; }
                        ?>
                        <div class="swiper-slide">
                            <img src="<?php echo esc_url($cert_src); ?>" alt="" class="certificates__slider-img">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

<?php get_footer(); ?>
