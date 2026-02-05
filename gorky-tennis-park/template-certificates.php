<?php
/**
 * Template Name: Сертификаты
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--sju">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Сертификаты'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Подарочные сертификаты'); ?></h1>
                </div>
            </div>
        </section>

        <section class="gift">
            <div class="decor shopdecor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container decor-content">
                <div class="gift__overtitle overtitle"><?php echo esc_html(get_field('gift_overtitle') ?: '# Идея для подарка'); ?></div>
                <div class="gift__tops top">
                    <h2 class="gift__title title"><?php echo esc_html(get_field('gift_title') ?: 'Подарите спорт, эмоции и профессиональный теннис в Gorky Tennis Park'); ?></h2>
                    <div class="gift__text text"><?php echo wp_kses_post(get_field('gift_text') ?: 'Подарочный сертификат Gorky Tennis Park — это универсальный способ порадовать близких спортом, движением и новыми впечатлениями.'); ?></div>
                </div>
                <div class="gift__wrapper">
                    <?php
                    $gift_cards = get_field('gift_cards');
                    $def_gifts = array(
                        array('image' => 'gift.jpg', 'name' => 'Детский теннис', 'description' => 'Тренировки по возрасту и уровню подготовки под руководством профессиональных тренеров.'),
                        array('image' => 'gift.jpg', 'name' => 'Взрослый теннис', 'description' => 'Индивидуальные и групповые занятия для взрослых любого уровня.'),
                    );
                    if (empty($gift_cards) || !is_array($gift_cards)) $gift_cards = $def_gifts;
                    foreach ($gift_cards as $k => $card) :
                        $gimg = is_array($card) && !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/gift.jpg') : $t . '/img/gift.jpg';
                        $gname = is_array($card) && !empty($card['name']) ? $card['name'] : ($def_gifts[$k % 2]['name'] ?? '');
                        $gdesc = is_array($card) && !empty($card['description']) ? $card['description'] : ($def_gifts[$k % 2]['description'] ?? '');
                    ?>
                    <div class="gift__card">
                        <div class="gift__top">
                            <div class="gift__logo">
                                <img src="<?php echo esc_url($gimg); ?>" alt="">
                            </div>
                        </div>
                        <div class="gift__content">
                            <div class="gift__center">
                                <div class="gift__left">
                                    <h3 class="gift__name"><?php echo esc_html($gname); ?></h3>
                                    <p class="gift__descr text"><?php echo esc_html($gdesc); ?></p>
                                </div>
                                <button class="gift__btn open-modal btn"><span>Купить</span></button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

<?php get_footer(); ?>
