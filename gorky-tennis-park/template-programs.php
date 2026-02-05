<?php
/**
 * Template Name: Программы
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--tre">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Программы тренировок'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Программы тренировок'); ?></h1>
                </div>
            </div>
        </section>

        <section class="programs programs--tu">
            <div class="decor decor-5"><img src="<?php echo esc_url($t); ?>/img/decor-5.svg" alt=""></div>
            <div class="container decor-content">
                <span class="programs__overtitle overtitle"><?php echo esc_html(get_field('programs_overtitle') ?: '# Программы и форматы тренировок'); ?></span>
                <div class="programs__top top">
                    <h2 class="programs__title title"><?php echo esc_html(get_field('programs_title') ?: 'Программы тренировок, разработанные для разных уровней подготовки и целей игроков'); ?></h2>
                    <p class="programs__text text"><?php echo esc_html(get_field('programs_text') ?: 'Мы предлагаем разнообразные форматы тренировок — от первых шагов в теннисе до профессиональной подготовки.'); ?></p>
                </div>
                <div class="programs__cards">
                    <?php
                    $cards = get_field('programs_cards');
                    $def_titles = array('Взрослый теннис', 'Детский теннис', 'Персональные тренировки', 'Групповые тренировки');
                    $def_imgs = array('programs-1.jpg', 'programs-2.jpg', 'programs-3.jpg', 'programs-4.jpg');
                    if (empty($cards) || !is_array($cards)) $cards = array();
                    for ($i = 0; $i < 4; $i++) :
                        $row = isset($cards[$i]) ? $cards[$i] : array();
                        $ptitle = is_array($row) && !empty($row['title']) ? $row['title'] : $def_titles[$i];
                        $pimg = is_array($row) && !empty($row['image']) ? gtp_img_url($row['image'], $t . '/img/' . $def_imgs[$i]) : $t . '/img/' . $def_imgs[$i];
                    ?>
                    <article class="programs__card open-modal" data-modal="#modal">
                        <img src="<?php echo esc_url($pimg); ?>" alt="" class="programs__card-img">
                        <div class="programs__card-btn"><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.875418 14.0744L14.0747 0.875041M14.0747 0.875041L14.0747 10.7745M14.0747 0.875041L4.17525 0.87504" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" /></svg></div>
                        <h3 class="programs__card-title"><?php echo esc_html($ptitle); ?></h3>
                    </article>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <section class="faq faq--tu">
            <div class="decor decor-13"><img src="<?php echo esc_url($t); ?>/img/decor-13.svg" alt=""></div>
            <div class="container decor-content">
                <h2 class="faq__title title"><?php echo esc_html(get_field('faq_title') ?: 'Часто задаваемые вопросы'); ?></h2>
                <?php
                $faq = get_field('faq_items');
                $faq_def = array(
                    array('question' => 'Как записаться на тренировку?', 'answer' => 'Вы можете записаться через наш сайт, по телефону или в мессенджерах.'),
                    array('question' => 'Какие программы есть для детей?', 'answer' => 'Для детей доступны групповые и индивидуальные программы с учётом возраста и уровня подготовки.'),
                    array('question' => 'Есть ли персональные тренировки для взрослых?', 'answer' => 'Да, мы проводим персональные тренировки для взрослых любого уровня.'),
                    array('question' => 'Можно ли арендовать корт для игры с друзьями?', 'answer' => 'Корт можно арендовать по предварительной записи в удобное для вас время.'),
                    array('question' => 'Какие корты есть в клубе?', 'answer' => 'В клубе есть современные крытые и открытые корты с качественным покрытием.'),
                );
                if (empty($faq) || !is_array($faq)) $faq = $faq_def;
                foreach ($faq as $k => $item) :
                    $q = is_array($item) && !empty($item['question']) ? $item['question'] : ($faq_def[$k % 5]['question'] ?? '');
                    $a = is_array($item) && !empty($item['answer']) ? $item['answer'] : ($faq_def[$k % 5]['answer'] ?? '');
                ?>
                <div class="faq__item">
                    <button class="faq__question"><span class="faq__text"><?php echo esc_html($q); ?></span><span class="faq__icon"></span></button>
                    <div class="faq__answer"><p><?php echo esc_html($a); ?></p></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

<?php get_footer(); ?>
