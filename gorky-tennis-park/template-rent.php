<?php
/**
 * Template Name: Аренда корта
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--fem">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Забронировать корт'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Аренда корта'); ?></h1>
                </div>
            </div>
        </section>

        <section class="court">
            <div class="decor rendecor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container">
                <div class="court__overtitle overtitle"><?php echo esc_html(get_field('court_overtitle') ?: '# Современная инфраструктура'); ?></div>
                <div class="court__top top">
                    <h2 class="court__title title"><?php echo esc_html(get_field('court_title') ?: 'Наши корты обеспечивают профессиональные условия для тренировок и турниров любого уровня'); ?></h2>
                    <p class="court__text text"><?php echo esc_html(get_field('court_text') ?: 'Крытые и открытые корты Gorky Tennis Park соответствуют международным стандартам.'); ?></p>
                </div>
                <div class="court__wrapp">
                    <div class="court__photo">
                        <?php $court_img = get_field('court_photo'); ?>
                        <img src="<?php echo esc_url(gtp_img_url($court_img, $t . '/img/court.jpg')); ?>" alt="">
                    </div>
                    <div class="court__info">
                        <h3 class="court__name"><?php echo esc_html(get_field('court_name') ?: 'Аренда корта'); ?></h3>
                        <ul class="court__list">
                            <?php
                            $rows = get_field('court_prices');
                            $def_rows = array(
                                array('title' => 'Стандартное время (вне специальных тарифов)', 'price_left' => '12 000 тг.', 'text_left' => 'Обычный корт', 'price_right' => '14 000 тг.', 'text_right' => '1-2 грунт'),
                                array('title' => 'Ранее утро (07:00 - 08:00)', 'price_left' => '12 000 тг.', 'text_left' => 'Обычный корт', 'price_right' => '12 000 тг.', 'text_right' => '1-2 грунт'),
                                array('title' => 'Жаркое время (грунт до 30 сентября)', 'price_left' => '10 000 тг.', 'text_left' => '3-8 грунт', 'price_right' => '12 000 тг.', 'text_right' => '1-2 грунт'),
                                array('title' => 'Ночное время (22:00 - 22:30)', 'price_left' => '12 000 тг.', 'text_left' => 'Обычный корт', 'price_right' => '', 'text_right' => ''),
                                array('title' => 'Для детей клуба (07:00 - 23:00)', 'price_left' => '9 000 тг.', 'text_left' => 'Обычный корт', 'price_right' => '', 'text_right' => ''),
                                array('title' => 'Проведение турнира (07:00 - 23:00)', 'price_left' => '(тариф * 1,5) тг.', 'text_left' => '', 'price_right' => '', 'text_right' => ''),
                            );
                            if (empty($rows) || !is_array($rows)) $rows = $def_rows;
                            foreach ($rows as $k => $row) :
                                $rt = is_array($row) && !empty($row['title']) ? $row['title'] : ($def_rows[$k % 6]['title'] ?? '');
                                $pl = is_array($row) && isset($row['price_left']) ? $row['price_left'] : ($def_rows[$k % 6]['price_left'] ?? '');
                                $tl = is_array($row) && isset($row['text_left']) ? $row['text_left'] : ($def_rows[$k % 6]['text_left'] ?? '');
                                $pr = is_array($row) && isset($row['price_right']) ? $row['price_right'] : ($def_rows[$k % 6]['price_right'] ?? '');
                                $tr = is_array($row) && isset($row['text_right']) ? $row['text_right'] : ($def_rows[$k % 6]['text_right'] ?? '');
                            ?>
                            <li class="court__list-item">
                                <h4 class="court__list-title"><?php echo esc_html($rt); ?></h4>
                                <div class="court__list-content">
                                    <div class="court__list-one">
                                        <div class="court__list-namber">1</div>
                                        <span class="court__list-span">Час</span>
                                    </div>
                                    <div class="court__list-tu">
                                        <div class="court__list-left">
                                            <div class="court__list-time"><?php echo esc_html($pl); ?></div>
                                            <span class="court__list-text"><?php echo esc_html($tl); ?></span>
                                        </div>
                                        <?php if ($pr !== '' || $tr !== '') : ?>
                                        <div class="court__list-rigth">
                                            <div class="court__list-time"><?php echo esc_html($pr); ?></div>
                                            <span class="court__list-text"><?php echo esc_html($tr); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <button class="court__btn btn-tu btn open-modal">
                            <span><?php echo esc_html(get_field('court_btn_text') ?: 'Забронировать корт'); ?></span>
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

<?php get_footer(); ?>
