<?php
/**
 * Главная страница — весь контент редактируется через ACF (Главная (ACF) в админке)
 */
get_header();

$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
$rent_url = get_field('hero_btn_url', 'option') ?: get_field('header_btn_rent_url', 'option');
if (!$rent_url) {
    $rent_page = get_page_by_path('rent');
    $rent_url = $rent_page ? get_permalink($rent_page) : home_url('/rent/');
}
?>

        <section class="hero">
            <div class="container">
                <div class="hero__wrapp">
                    <p class="hero__overtitle"><?php echo esc_html(get_field('hero_overtitle', 'option') ?: '# Премиальный теннисный центр в Алматы'); ?></p>
                    <h1 class="hero__title"><?php echo esc_html(get_field('hero_title', 'option') ?: 'Ближе к победе с каждым ударом'); ?></h1>
                    <p class="hero__subtitle"><?php echo esc_html(get_field('hero_subtitle', 'option') ?: 'Gorky Tennis Park — премиальный теннисный клуб с современными кортами, лицензированными тренерами и индивидуальными программами для взрослых и детей. Здесь создают настоящих чемпионов и атмосферу, которая вдохновляет на новые достижения.'); ?></p>
                    <a href="<?php echo esc_url($rent_url); ?>" class="hero__btn btn-tu btn">
                        <?php echo esc_html(get_field('hero_btn_text', 'option') ?: 'Забронировать корт'); ?>
                        <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="about">
            <div class="decor decor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container decor-content">
                <div class="blok__intro">
                    <h2 class="blok__intro-title">
                        <span><?php echo esc_html(get_field('about_intro_span', 'option') ?: 'Gorky'); ?></span> <?php echo esc_html(get_field('about_intro_rest', 'option') ?: 'Tennis Park'); ?>
                    </h2>
                </div>
                <div class="about__inner">
                    <div class="about__photo">
                        <?php $about_img = get_field('about_image', 'option'); ?>
                        <img src="<?php echo esc_url(gtp_img_url($about_img, $t . '/img/about.jpg')); ?>" alt="">
                    </div>
                    <div class="about__content">
                        <h2 class="about__title"><?php echo esc_html(get_field('about_title', 'option') ?: 'О нас'); ?></h2>
                        <div class="about__text"><?php echo wp_kses_post(get_field('about_text', 'option') ?: '<p class="text">Gorky Tennis Park — это современный теннисный комплекс, созданный для тех, кто ценит высокий уровень сервиса, профессиональный подход и атмосферу спорта.</p><p class="text">В основе работы Gorky Tennis Park лежит системный подход к обучению и индивидуальная работа с каждым клиентом.</p>'); ?></div>
                        <a href="<?php echo esc_url(get_field('about_btn_url', 'option') ?: $rent_url); ?>" class="about__btn btn-tu btn">
                            <span><?php echo esc_html(get_field('about_btn_text', 'option') ?: 'Забронировать корт'); ?></span>
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="services">
            <div class="decor decor-2"><img src="<?php echo esc_url($t); ?>/img/decor-2.svg" alt=""></div>
            <div class="container decor-content">
                <div class="services__inner">
                    <?php
                    $services = get_field('services_cards', 'option');
                    $services_defaults = array(
                        array('image' => null, 'title' => 'Забронировать корт', 'url' => home_url('/rent/')),
                        array('image' => null, 'title' => 'Выбрать тренера', 'url' => home_url('/tennis/')),
                        array('image' => null, 'title' => 'Программы тренировок', 'url' => home_url('/programs/')),
                    );
                    if (empty($services) || !is_array($services)) {
                        $services = $services_defaults;
                    }
                    $left = array_shift($services);
                    $right = is_array($services) ? $services : array();
                    $left_url = is_array($left) && !empty($left['url']) ? $left['url'] : home_url('/rent/');
                    $left_img = is_array($left) && !empty($left['image']) ? gtp_img_url($left['image'], $t . '/img/services-1.jpg') : $t . '/img/services-1.jpg';
                    $left_title = is_array($left) && !empty($left['title']) ? $left['title'] : 'Забронировать корт';
                    ?>
                    <div class="services__left">
                        <article class="services__card" onclick="window.location.href='<?php echo esc_url($left_url); ?>'">
                            <img class="services__card-img" src="<?php echo esc_url($left_img); ?>" alt="">
                            <a href="#" class="services__card-btn"><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.875418 14.0744L14.0747 0.875041M14.0747 0.875041L14.0747 10.7745M14.0747 0.875041L4.17525 0.87504" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" /></svg></a>
                            <h3 class="services__card-title"><?php echo esc_html($left_title); ?></h3>
                        </article>
                    </div>
                    <div class="services__right">
                        <?php foreach ($right as $card) : 
                            $card_url = is_array($card) && !empty($card['url']) ? $card['url'] : home_url('/programs/');
                            $card_img = is_array($card) && !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/services-2.jpg') : $t . '/img/services-2.jpg';
                            $card_title = is_array($card) && !empty($card['title']) ? $card['title'] : 'Услуга';
                        ?>
                        <article class="services__card" onclick="window.location.href='<?php echo esc_url($card_url); ?>'">
                            <img class="services__card-img" src="<?php echo esc_url($card_img); ?>" alt="">
                            <a href="#" class="services__card-btn"><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.875418 14.0744L14.0747 0.875041M14.0747 0.875041L14.0747 10.7745M14.0747 0.875041L4.17525 0.87504" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" /></svg></a>
                            <h3 class="services__card-title"><?php echo esc_html($card_title); ?></h3>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="decor decor-3"><img src="<?php echo esc_url($t); ?>/img/decor-3.svg" alt=""></div>
        </section>

        <section class="klub">
            <div class="decor decor-4"><img src="<?php echo esc_url($t); ?>/img/decor-4.svg" alt=""></div>
            <div class="container decor-content">
                <div class="klub__inner">
                    <div class="klub__info">
                        <h2 class="klub__title title"><?php echo esc_html(get_field('klub_title', 'option') ?: 'Gorky Tennis Park — официальный клуб Roland-Garros.'); ?></h2>
                        <div class="klub__text"><?php echo wp_kses_post(get_field('klub_text', 'option') ?: '<p class="text">Это подтверждение высокого уровня организации, качества тренировочного процесса и соответствия международным стандартам.</p><p class="text">Наш клуб входит в число признанных теннисных центров Азии и мира.</p>'); ?></div>
                        <a href="<?php echo esc_url(get_field('klub_btn_url', 'option') ?: $rent_url); ?>" class="klub__btn btn-tu btn">
                            <span><?php echo esc_html(get_field('klub_btn_text', 'option') ?: 'Забронировать корт'); ?></span>
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                    <div class="klub__photo">
                        <?php $klub_img = get_field('klub_image', 'option'); ?>
                        <img src="<?php echo esc_url(gtp_img_url($klub_img, $t . '/img/klub-photo.svg')); ?>" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="programs">
            <div class="decor decor-5"><img src="<?php echo esc_url($t); ?>/img/decor-5.svg" alt=""></div>
            <div class="container decor-content">
                <span class="programs__overtitle overtitle"><?php echo esc_html(get_field('programs_overtitle', 'option') ?: '# Программы и форматы тренировок'); ?></span>
                <div class="programs__top top">
                    <h2 class="programs__title title"><?php echo esc_html(get_field('programs_title', 'option') ?: 'Программы тренировок, разработанные для разных уровней подготовки и целей игроков'); ?></h2>
                    <p class="programs__text text"><?php echo esc_html(get_field('programs_text', 'option') ?: 'Мы предлагаем разнообразные форматы тренировок — от первых шагов в теннисе до профессиональной подготовки.'); ?></p>
                </div>
                <div class="programs__cards">
                    <?php
                    $prog_cards = get_field('programs_cards', 'option');
                    $prog_titles = array('Взрослый теннис', 'Детский теннис', 'Персональные тренировки', 'Групповые тренировки');
                    $prog_imgs = array('programs-1.jpg', 'programs-2.jpg', 'programs-3.jpg', 'programs-4.jpg');
                    for ($i = 0; $i < 4; $i++) :
                        $row = is_array($prog_cards) && isset($prog_cards[$i]) ? $prog_cards[$i] : null;
                        $ptitle = $row && !empty($row['title']) ? $row['title'] : $prog_titles[$i];
                        $purl = $row && !empty($row['url']) ? $row['url'] : home_url('/programs/');
                        $pimg = $row && !empty($row['image']) ? gtp_img_url($row['image'], $t . '/img/' . $prog_imgs[$i]) : $t . '/img/' . $prog_imgs[$i];
                    ?>
                    <article class="programs__card" onclick="window.location.href='<?php echo esc_url($purl); ?>'">
                        <img src="<?php echo esc_url($pimg); ?>" alt="" class="programs__card-img">
                        <div class="programs__card-btn"><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.875418 14.0744L14.0747 0.875041M14.0747 0.875041L14.0747 10.7745M14.0747 0.875041L4.17525 0.87504" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" /></svg></div>
                        <h3 class="programs__card-title"><?php echo esc_html($ptitle); ?></h3>
                    </article>
                    <?php endfor; ?>
                </div>
                <div class="programs__items">
                    <?php
                    $prog_items = get_field('programs_items', 'option');
                    $prog_items_defaults = array(
                        array('icon' => 'programsi-1.svg', 'title' => 'Лицензированные тренеры', 'text' => 'Наши тренеры имеют международные сертификаты ITF и ATP.', 'orange' => true),
                        array('icon' => 'programsi-2.svg', 'title' => 'Крытые и открытые корты', 'text' => 'Современные корты для тренировок и турниров в любое время года.', 'orange' => false),
                        array('icon' => 'programsi-3.svg', 'title' => 'Международные стандарты ATP', 'text' => 'Мы соблюдаем требования ATP и создаем условия для соревнований.', 'orange' => false),
                        array('icon' => 'programsi-4.svg', 'title' => 'Программы для всех возрастов', 'text' => 'Занятия для детей, взрослых и профессионалов.', 'orange' => true),
                    );
                    if (empty($prog_items) || !is_array($prog_items)) {
                        $prog_items = $prog_items_defaults;
                    }
                    $chunks = array_chunk($prog_items, 2);
                    $orange_classes = array('orange-left', '', '', 'orange-right');
                    $idx = 0;
                    foreach ($chunks as $chunk) :
                        echo '<div class="programs__item-impo">';
                        foreach ($chunk as $item) :
                            $def = $prog_items_defaults[$idx % 4];
                            if (!empty($item['icon']) && is_array($item['icon'])) {
                                $ic = gtp_img_url($item['icon'], $t . '/img/' . $def['icon']);
                            } else {
                                $ic = $t . '/img/' . (!empty($item['icon']) && is_string($item['icon']) ? $item['icon'] : $def['icon']);
                            }
                            $it = is_array($item) && !empty($item['title']) ? $item['title'] : $def['title'];
                            $ip = is_array($item) && !empty($item['text']) ? $item['text'] : $def['text'];
                            $io = is_array($item) && !empty($item['is_orange']);
                            $cls = 'programs__item';
                            if ($io) {
                                $cls .= ' programs__item--orange ' . ($orange_classes[$idx] ?? '');
                            }
                            $idx++;
                    ?>
                        <div class="<?php echo esc_attr($cls); ?>">
                            <img src="<?php echo esc_url($ic); ?>" alt="" class="programs__item-img">
                            <h3 class="programs__item-ttile"><?php echo esc_html($it); ?></h3>
                            <p class="programs__item-text text"><?php echo esc_html($ip); ?></p>
                        </div>
                        <?php endforeach; echo '</div>'; endforeach; ?>
                </div>
            </div>
        </section>

        <section class="courts">
            <div class="decor decor-6"><img src="<?php echo esc_url($t); ?>/img/decor-6.svg" alt=""></div>
            <div class="container decor-content">
                <span class="courts__ovetritle overtitle"><?php echo esc_html(get_field('courts_overtitle', 'option') ?: '# Современная инфраструктура'); ?></span>
                <div class="courts__top top">
                    <h2 class="courts__title title"><?php echo esc_html(get_field('courts_title', 'option') ?: 'Наши корты обеспечивают профессиональные условия для тренировок и турниров любого уровня'); ?></h2>
                    <p class="courts__text text"><?php echo esc_html(get_field('courts_text', 'option') ?: 'Крытые и открытые корты Gorky Tennis Park соответствуют международным стандартам.'); ?></p>
                </div>
                <div class="courts__slider swiper myCourts">
                    <div class="swiper-wrapper">
                        <?php
                        $courts_slides = get_field('courts_gallery', 'option');
                        if (empty($courts_slides) || !is_array($courts_slides)) {
                            $courts_slides = array_fill(0, 5, array('image_left' => null, 'image_right' => null));
                        }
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
                <a href="<?php echo esc_url(get_field('courts_btn_url', 'option') ?: $rent_url); ?>" class="courts__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('courts_btn_text', 'option') ?: 'Забронировать корт'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
            <div class="decor decor-7"><img src="<?php echo esc_url($t); ?>/img/decor-7.svg" alt=""></div>
        </section>

        <section class="features">
            <div class="container">
                <span class="features__overtitle overtitle"><?php echo esc_html(get_field('features_overtitle', 'option') ?: '# Современная инфраструктура'); ?></span>
                <h2 class="features__title title"><?php echo esc_html(get_field('features_title', 'option') ?: 'Gorky Tennis Park — это центр с продуманной спортивной и клубной инфраструктурой, где комфорт и профессионализм идут вместе.'); ?></h2>
                <ul class="features__cards">
                    <?php
                    $feat = get_field('features_cards', 'option');
                    $feat_defaults = array(
                        array('icon' => 'features-1.svg', 'title' => 'Удобные тренировочные и рекреационные зоны'),
                        array('icon' => 'features-2.svg', 'title' => 'Современная сауна для восстановления'),
                        array('icon' => 'features-3.svg', 'title' => 'Кафе с уютной атмосферой и зоной общения'),
                        array('icon' => 'features-4.svg', 'title' => 'Спортивный магазин с экипировкой и аксессуарами'),
                        array('icon' => 'features-5.svg', 'title' => 'Премиальная Lounge-зона для членов клуба'),
                    );
                    if (empty($feat) || !is_array($feat)) {
                        $feat = $feat_defaults;
                    }
                    foreach ($feat as $k => $card) :
                        $fic = is_array($card) && !empty($card['icon']) ? gtp_img_url($card['icon'], $t . '/img/features-1.svg') : $t . '/img/' . ($feat_defaults[$k % 5]['icon'] ?? 'features-1.svg');
                        $ft = is_array($card) && !empty($card['title']) ? $card['title'] : ($feat_defaults[$k % 5]['title'] ?? '');
                    ?>
                    <li class="features__card">
                        <img src="<?php echo esc_url($fic); ?>" alt="" class="features__card-icon">
                        <h4 class="features__card-title"><?php echo esc_html($ft); ?></h4>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section id="coaches" class="coaches">
            <div class="decor decor-8"><img src="<?php echo esc_url($t); ?>/img/decor-8.svg" alt=""></div>
            <div class="decor decor-9"><img src="<?php echo esc_url($t); ?>/img/decor-9.svg" alt=""></div>
            <div class="decor decor-10"><img src="<?php echo esc_url($t); ?>/img/decor-10.svg" alt=""></div>
            <div class="container decor-content">
                <span class="coaches__overtitle overtitle"><?php echo esc_html(get_field('coaches_overtitle', 'option') ?: '# Наша команда профессионалов'); ?></span>
                <div class="coaches__top top">
                    <h2 class="coaches__title title"><?php echo esc_html(get_field('coaches_title', 'option') ?: 'Опытные и лицензированные тренеры, которые помогут раскрыть потенциал каждого игрока'); ?></h2>
                    <p class="coaches__text text"><?php echo esc_html(get_field('coaches_text', 'option') ?: 'В Gorky Tennis Park работают тренеры с международными сертификатами и многолетним опытом работы с детьми и взрослыми.'); ?></p>
                </div>
                <ul class="coaches__cards">
                    <?php
                    $coaches = get_field('coaches_cards', 'option');
                    $coaches_defaults = array(
                        array('name' => 'Alexey Politikov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 18 years', 'img' => 'coaches-1.jpg'),
                        array('name' => 'Artem Ashcheulov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 9 years', 'img' => 'coaches-2.jpg'),
                        array('name' => 'Victor Leptikov', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 10 years', 'img' => 'coaches-3.jpg'),
                        array('name' => 'Tatiana Bocharova', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 11 years', 'img' => 'coaches-4.jpg'),
                        array('name' => 'Olga Ippolitova', 'specialty' => 'Experience: 24 years', 'experience' => 'Tennis coach', 'img' => 'coaches-5.jpg'),
                        array('name' => 'Ruslan Abdullatypov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 15 years', 'img' => 'coaches-6.jpg'),
                    );
                    if (empty($coaches) || !is_array($coaches)) {
                        $coaches = $coaches_defaults;
                    }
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
                <a href="<?php echo esc_url(get_field('coaches_btn_url', 'option') ?: '#'); ?>" class="coaches__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('coaches_btn_text', 'option') ?: 'Смотреть всех'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
        </section>

        <section class="tournaments">
            <div class="decor decor-11"><img src="<?php echo esc_url($t); ?>/img/decor-11.svg" alt=""></div>
            <div class="container decor-content">
                <div class="tournaments__overtitle overtitle"><?php echo esc_html(get_field('tournaments_overtitle', 'option') ?: '# Соревнования и события'); ?></div>
                <div class="tournaments__top top">
                    <h2 class="tournaments__title title"><?php echo esc_html(get_field('tournaments_title', 'option') ?: 'Наши турниры показывают активную жизнь клуба и высокий уровень подготовки спортсменов'); ?></h2>
                    <p class="tournaments__text text"><?php echo esc_html(get_field('tournaments_text', 'option') ?: 'Наш клуб регулярно проводит и участвует в турнирах для детей и взрослых, профессионалов и любителей.'); ?></p>
                </div>
                <div class="tournaments__cards">
                    <?php
                    $tourn = get_field('tournaments_cards', 'option');
                    $tourn_defaults = array(
                        array('title' => 'Детский турнир', 'date' => '12-18 Мая', 'text' => 'Соревнования для юных спортсменов 6–16 лет.', 'img' => 'tournaments-1.jpg'),
                        array('title' => 'Взрослый турнир', 'date' => '12-18 Мая', 'text' => 'Турнир для любителей и опытных игроков.', 'img' => 'tournaments-2.jpg'),
                        array('title' => 'Корпоративный турнир', 'date' => '12-18 Мая', 'text' => 'Элитные турниры для корпоративных клиентов.', 'img' => 'tournaments-3.jpg'),
                    );
                    if (empty($tourn) || !is_array($tourn)) {
                        $tourn = $tourn_defaults;
                    }
                    foreach ($tourn as $k => $card) :
                        $timg = is_array($card) && !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/tournaments-1.jpg') : $t . '/img/' . ($tourn_defaults[$k % 3]['img'] ?? 'tournaments-1.jpg');
                        $tt = is_array($card) && !empty($card['title']) ? $card['title'] : ($tourn_defaults[$k % 3]['title'] ?? '');
                        $td = is_array($card) && !empty($card['date']) ? $card['date'] : ($tourn_defaults[$k % 3]['date'] ?? '');
                        $tx = is_array($card) && !empty($card['text']) ? $card['text'] : ($tourn_defaults[$k % 3]['text'] ?? '');
                    ?>
                    <article class="tournaments__card">
                        <img src="<?php echo esc_url($timg); ?>" alt="" class="tournaments__card-img">
                        <div class="tournaments__card-top">
                            <h3 class="tournaments__card-title"><?php echo esc_html($tt); ?></h3>
                            <span class="tournaments__card-date"><?php echo esc_html($td); ?></span>
                        </div>
                        <p class="tournaments__card-text"><?php echo esc_html($tx); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo esc_url(get_field('tournaments_btn_url', 'option') ?: home_url('/tournaments/')); ?>" class="tournaments__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('tournaments_btn_text', 'option') ?: 'Все турниры'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
            <div class="decor decor-12"><img src="<?php echo esc_url($t); ?>/img/decor-12.svg" alt=""></div>
        </section>

        <section class="faq">
            <div class="decor decor-13"><img src="<?php echo esc_url($t); ?>/img/decor-13.svg" alt=""></div>
            <div class="container decor-content">
                <h2 class="faq__title title"><?php echo esc_html(get_field('faq_title', 'option') ?: 'Часто задаваемые вопросы'); ?></h2>
                <?php
                $faq = get_field('faq_items', 'option');
                $faq_defaults = array(
                    array('question' => 'Как записаться на тренировку?', 'answer' => 'Вы можете записаться через наш сайт, по телефону или в мессенджерах. Администратор подберёт удобное время и формат занятий.'),
                    array('question' => 'Какие программы есть для детей?', 'answer' => 'Для детей доступны групповые и индивидуальные программы с учётом возраста и уровня подготовки.'),
                    array('question' => 'Есть ли персональные тренировки для взрослых?', 'answer' => 'Да, мы проводим персональные тренировки для взрослых любого уровня.'),
                    array('question' => 'Можно ли арендовать корт для игры с друзьями?', 'answer' => 'Корт можно арендовать по предварительной записи в удобное для вас время.'),
                    array('question' => 'Какие корты есть в клубе?', 'answer' => 'В клубе есть современные крытые и открытые корты с качественным покрытием.'),
                    array('question' => 'Нужно ли иметь собственный инвентарь?', 'answer' => 'При необходимости мы можем предоставить ракетки и инвентарь на время занятий.'),
                    array('question' => 'Какие сертификаты имеют тренеры?', 'answer' => 'Все тренеры имеют профессиональные сертификаты и большой опыт работы с детьми и взрослыми.'),
                    array('question' => 'Есть ли пробная тренировка?', 'answer' => 'Да, вы можете посетить пробную тренировку, чтобы познакомиться с тренером и форматом занятий.'),
                    array('question' => 'Проводятся ли турниры для участников клуба?', 'answer' => 'Мы регулярно организуем внутренние турниры для участников разного уровня подготовки.'),
                    array('question' => 'Какова стоимость занятий?', 'answer' => 'Стоимость зависит от формата и программы. Актуальные цены уточняйте у администратора.'),
                );
                    if (empty($faq) || !is_array($faq)) {
                        $faq = $faq_defaults;
                    }
                    foreach ($faq as $k => $item) :
                        $q = is_array($item) && !empty($item['question']) ? $item['question'] : ($faq_defaults[$k % 10]['question'] ?? '');
                        $a = is_array($item) && !empty($item['answer']) ? $item['answer'] : ($faq_defaults[$k % 10]['answer'] ?? '');
                ?>
                <div class="faq__item">
                    <button class="faq__question">
                        <span class="faq__text"><?php echo esc_html($q); ?></span>
                        <span class="faq__icon"></span>
                    </button>
                    <div class="faq__answer">
                        <p><?php echo esc_html($a); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

<?php get_footer(); ?>
