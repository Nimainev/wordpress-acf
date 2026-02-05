<?php
/**
 * Template Name: Магазин
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--sex">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Магазин'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Магазин'); ?></h1>
                </div>
            </div>
        </section>

        <section class="shop">
            <div class="decor shopdecor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container decor-content">
                <div class="shop__overtitle overtitle"><?php echo esc_html(get_field('shop_overtitle') ?: '# Pro Shop Gorky Tennis Park'); ?></div>
                <div class="shop__top top">
                    <h2 class="shop__title title"><?php echo esc_html(get_field('shop_title') ?: 'Профессиональный теннисный инвентарь и аксессуары для игроков любого уровня'); ?></h2>
                    <p class="shop__text text"><?php echo esc_html(get_field('shop_text') ?: 'Магазин Gorky Tennis Park — это тщательно подобранный ассортимент профессионального теннисного оборудования и аксессуаров.'); ?></p>
                </div>
                <div class="shop__tabs tabs">
                    <?php
                    $tabs = get_field('shop_tabs');
                    $def_tabs = array('Ракетки', 'Струны', 'Мячи', 'Сумки и чехлы', 'Аксессуары', 'Экипировка', 'Для детей');
                    if (empty($tabs) || !is_array($tabs)) $tabs = $def_tabs;
                    foreach ($tabs as $i => $tab) :
                        $tab_name = is_array($tab) && !empty($tab['name']) ? $tab['name'] : (is_string($tab) ? $tab : ($def_tabs[$i % 7] ?? ''));
                    ?>
                    <button class="shop__tab tab-btn <?php echo $i === 0 ? 'active' : ''; ?>"><?php echo esc_html($tab_name); ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="shop__container cards-container">
                    <div class="shop__cards cards-group">
                        <?php
                        $cards = get_field('shop_cards');
                        $def_cards = array(
                            array('image' => 'shop-1.png', 'title' => 'Товар 1'),
                            array('image' => 'shop-1.png', 'title' => 'Товар 2'),
                            array('image' => 'shop-1.png', 'title' => 'Товар 3'),
                        );
                        if (empty($cards) || !is_array($cards)) $cards = $def_cards;
                        foreach ($cards as $k => $card) :
                            $sc_img = is_array($card) && !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/shop-1.png') : $t . '/img/shop-1.png';
                            $sc_title = is_array($card) && !empty($card['title']) ? $card['title'] : ($def_cards[$k % 3]['title'] ?? 'Товар');
                        ?>
                        <div class="shop__card">
                            <img src="<?php echo esc_url($sc_img); ?>" alt="" class="shop__card-img">
                            <h3 class="shop__card-title"><?php echo esc_html($sc_title); ?></h3>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

<?php get_footer(); ?>
