<?php
/**
 * Template Name: Турниры
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--fira">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Турниры'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Турниры'); ?></h1>
                </div>
            </div>
        </section>

        <section class="tournaments tournaments--tu">
            <div class="decor tudecor-1"><img src="<?php echo esc_url($t); ?>/img/decor-1.svg" alt=""></div>
            <div class="container decor-content">
                <div class="tournaments__overtitle overtitle"><?php echo esc_html(get_field('tournaments_overtitle') ?: '# Соревнования и события'); ?></div>
                <div class="tournaments__top top">
                    <h2 class="tournaments__title title"><?php echo esc_html(get_field('tournaments_title') ?: 'Наши турниры показывают активную жизнь клуба и высокий уровень подготовки спортсменов'); ?></h2>
                    <p class="tournaments__text text"><?php echo esc_html(get_field('tournaments_text') ?: 'Наш клуб регулярно проводит и участвует в турнирах для детей и взрослых, профессионалов и любителей.'); ?></p>
                </div>
                <div class="tournaments__cards">
                    <?php
                    $tourn = get_field('tournaments_cards');
                    $def = array(
                        array('title' => 'Детский турнир', 'date' => '12-18 Мая', 'text' => 'Соревнования для юных спортсменов 6–16 лет.', 'img' => 'tournaments-1.jpg'),
                        array('title' => 'Взрослый турнир', 'date' => '12-18 Мая', 'text' => 'Турнир для любителей и опытных игроков.', 'img' => 'tournaments-2.jpg'),
                        array('title' => 'Корпоративный турнир', 'date' => '12-18 Мая', 'text' => 'Элитные турниры для корпоративных клиентов.', 'img' => 'tournaments-3.jpg'),
                    );
                    if (empty($tourn) || !is_array($tourn)) $tourn = $def;
                    foreach ($tourn as $k => $card) :
                        $timg = is_array($card) && !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/tournaments-1.jpg') : $t . '/img/' . ($def[$k % 3]['img'] ?? 'tournaments-1.jpg');
                        $tt = is_array($card) && !empty($card['title']) ? $card['title'] : ($def[$k % 3]['title'] ?? '');
                        $td = is_array($card) && !empty($card['date']) ? $card['date'] : ($def[$k % 3]['date'] ?? '');
                        $tx = is_array($card) && !empty($card['text']) ? $card['text'] : ($def[$k % 3]['text'] ?? '');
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
                <a href="<?php echo esc_url(get_field('tournaments_btn_url') ?: '#'); ?>" class="tournaments__btn btn btn-tu">
                    <span><?php echo esc_html(get_field('tournaments_btn_text') ?: 'Все турниры'); ?></span>
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
        </section>

<?php get_footer(); ?>
