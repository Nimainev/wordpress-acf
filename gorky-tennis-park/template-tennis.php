<?php
/**
 * Template Name: Тренеры / Детский теннис
 */
get_header();
$t = defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri();
?>
        <section class="hero hero--in hero--tu">
            <div class="container">
                <div class="hero__wrapp">
                    <nav class="breadcrumbs" aria-label="Хлебные крошки">
                        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a itemprop="item" href="<?php echo esc_url(home_url('/')); ?>"><span itemprop="name">Главная</span></a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name"><?php echo esc_html(get_field('hero_breadcrumb') ?: 'Детский теннис'); ?></span>
                                <meta itemprop="position" content="2">
                            </li>
                        </ol>
                    </nav>
                    <h1 class="hero__titles"><?php echo esc_html(get_field('hero_title') ?: 'Детский теннис'); ?></h1>
                </div>
            </div>
        </section>

        <section class="tennis">
            <div class="container">
                <div class="tennis__inner">
                    <div class="tennis__photo">
                        <?php $tennis_img = get_field('tennis_photo'); ?>
                        <img src="<?php echo esc_url(gtp_img_url($tennis_img, $t . '/img/tennis.jpg')); ?>" alt="">
                    </div>
                    <div class="tennis__info">
                        <h2 class="tennis__title title"><?php echo esc_html(get_field('tennis_title') ?: 'Теннис с детства — это уверенность, дисциплина, интеллект и радость побед.'); ?></h2>
                        <div class="tennis__descr"><?php echo wp_kses_post(get_field('tennis_text') ?: '<p class="text">В Gorky Tennis Park дети занимаются по продуманным программам: от первых шагов на корте — до турниров и серьёзного спортивного пути.</p>'); ?></div>
                        <a href="#coaches" class="tennis__btn btn-tu btn">
                            <span><?php echo esc_html(get_field('tennis_btn_text') ?: 'Выбрать тренера'); ?></span>
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="skills">
            <div class="container">
                <span class="skills__overtitle overtitle"><?php echo esc_html(get_field('skills_overtitle') ?: '# Теннис для детей и подростков'); ?></span>
                <div class="skills__top top">
                    <h2 class="skills__title title"><?php echo esc_html(get_field('skills_title') ?: 'Развиваем навыки, уверенность и любовь к теннису у детей всех возрастов и уровней подготовки'); ?></h2>
                    <p class="skills__text text"><?php echo esc_html(get_field('skills_text') ?: 'В Gorky Tennis Park детский теннис построен на системном подходе, учитывающем возраст и физические возможности ребенка.'); ?></p>
                </div>
                <div class="skills__cards">
                    <?php
                    $skill_cards = get_field('skills_cards');
                    $def_skills = array(
                        array('image' => 'skills-1.jpg', 'title' => 'Возрастной и безопасный подход', 'text' => 'Тренировки строятся с учетом возраста и уровня подготовки ребенка.'),
                        array('image' => null, 'title' => 'Система уровней и прогресса', 'text' => 'Обучение разделено на уровни от Red Ball до Tennis Academy.'),
                        array('image' => null, 'title' => 'Лицензированные детские тренеры', 'text' => 'Занятия проводят опытные тренеры с международными лицензиями.'),
                        array('image' => 'skills-2.jpg', 'title' => 'Развитие через игру и дисциплину', 'text' => 'Тренировки формируют не только спортивные навыки, но и уверенность в себе.'),
                    );
                    if (empty($skill_cards) || !is_array($skill_cards)) $skill_cards = $def_skills;
                    foreach ($skill_cards as $k => $card) :
                        $has_img = is_array($card) && !empty($card['image']);
                        $cls = $has_img ? 'skills__card skills__card--photo' : 'skills__card skills__card--tu';
                        $st = is_array($card) && !empty($card['title']) ? $card['title'] : ($def_skills[$k % 4]['title'] ?? '');
                        $sx = is_array($card) && !empty($card['text']) ? $card['text'] : ($def_skills[$k % 4]['text'] ?? '');
                        $sim = $has_img ? gtp_img_url($card['image'], $t . '/img/skills-1.jpg') : '';
                    ?>
                    <div class="<?php echo esc_attr($cls); ?>">
                        <?php if ($has_img) : ?>
                        <img src="<?php echo esc_url($sim); ?>" alt="">
                        <?php else : ?>
                        <div class="skills__card-tu"><svg width="296" height="263" viewBox="0 0 296 263" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="209.5" cy="209.5" r="209.5" fill="url(#paint0_linear_1_755)"/><defs><linearGradient id="paint0_linear_1_755" x1="209.5" y1="0" x2="209.5" y2="419" gradientUnits="userSpaceOnUse"><stop stop-color="#E15616"/><stop offset="1" stop-color="#E18216"/></linearGradient></defs></svg></div>
                        <div class="skills__card-info">
                            <h3 class="skills__card-title"><?php echo esc_html($st); ?></h3>
                            <p class="skills__card-text text"><?php echo esc_html($sx); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="children">
            <div class="container">
                <div class="children__overtitle overtitle"><?php echo esc_html(get_field('children_overtitle') ?: '# Программы детского тенниса'); ?></div>
                <div class="children__top top">
                    <h2 class="children__title title"><?php echo esc_html(get_field('children_title') ?: 'Детский теннис — уверенный старт в большом спорте'); ?></h2>
                    <p class="children__text text"><?php echo esc_html(get_field('children_text') ?: 'В Gorky Tennis Park обучение детей теннису выстроено поэтапно — с учётом возраста, уровня подготовки и физических особенностей каждого ребёнка. Программы с цветными мячами помогают постепенно освоить технику ударов, улучшить координацию движений и сформировать понимание игры.'); ?></p>
                </div>
                <div class="children__tabs tabs">
                    <?php
                    $children_tabs = get_field('children_tabs');
                    $def_tabs = array(
                        array('name' => 'Мягкий мяч', 'age' => '3-5 лет'),
                        array('name' => 'Красный мяч', 'age' => '3-5 лет'),
                        array('name' => 'Оранжевый мяч', 'age' => '8-10 лет'),
                        array('name' => 'Зеленый мяч', 'age' => '9-10 лет'),
                        array('name' => 'Стандартный теннис', 'age' => '10-18 лет'),
                    );
                    if (empty($children_tabs) || !is_array($children_tabs)) $children_tabs = $def_tabs;
                    foreach ($children_tabs as $i => $tab) :
                        $tab_name = is_array($tab) && !empty($tab['name']) ? $tab['name'] : ($def_tabs[$i % 5]['name'] ?? '');
                        $tab_age = is_array($tab) && isset($tab['age']) ? $tab['age'] : ($def_tabs[$i % 5]['age'] ?? '');
                        $active = $i === 0 ? ' active' : '';
                    ?>
                    <button class="children__tab-btn tab-btn<?php echo $active; ?>" data-tab="<?php echo (int) $i; ?>">
                        <?php echo esc_html($tab_name); ?>
                        <span><?php echo esc_html($tab_age); ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
                <div class="children__items cards-container">
                    <?php
                    $children_cards = get_field('children_cards');
                    $def_card = array(
                        'image' => 'children-1.jpg',
                        'title' => 'Красный мяч',
                        'char_1' => 'На 25% медленнее стандартного жёлтого мяча',
                        'char_2' => 'Длинна ракети: 17" – 23" (43–58 cm)',
                        'description' => 'Красный мяч делится на 3 уровня, где третий уровень предназначен для начинающих, а первый — для продвинутых игроков. Каждый ребенок в возрасте от 4 до 8 лет начинает с уровня Red Ball 3 и играет в теннис только дважды в неделю по 60 минут в течение первого месяца.',
                        'net_height' => '0,80–0,83 м',
                        'court_size' => '10,97–12,8 × 4,88–6,1 м',
                        'duration' => '1 месяц',
                        'cost' => '50 000 тг.',
                    );
                    if (empty($children_cards) || !is_array($children_cards)) $children_cards = array_fill(0, 5, $def_card);
                    foreach ($children_cards as $i => $card) :
                        $card = is_array($card) ? $card : $def_card;
                        $cimg = !empty($card['image']) ? gtp_img_url($card['image'], $t . '/img/children-1.jpg') : $t . '/img/children-1.jpg';
                        $ctitle = !empty($card['title']) ? $card['title'] : ($def_card['title'] ?? '');
                        $c1 = !empty($card['char_1']) ? $card['char_1'] : ($def_card['char_1'] ?? '');
                        $c2 = !empty($card['char_2']) ? $card['char_2'] : ($def_card['char_2'] ?? '');
                        $cdesc = !empty($card['description']) ? $card['description'] : ($def_card['description'] ?? '');
                        $cnet = !empty($card['net_height']) ? $card['net_height'] : ($def_card['net_height'] ?? '');
                        $ccourt = !empty($card['court_size']) ? $card['court_size'] : ($def_card['court_size'] ?? '');
                        $cdur = !empty($card['duration']) ? $card['duration'] : ($def_card['duration'] ?? '');
                        $ccost = !empty($card['cost']) ? $card['cost'] : ($def_card['cost'] ?? '');
                        $hidden = $i === 0 ? '' : ' hidden';
                    ?>
                    <div class="children__item cards-group<?php echo esc_attr($hidden); ?>" data-index="<?php echo (int) $i; ?>">
                        <div class="children__item-photo">
                            <img src="<?php echo esc_url($cimg); ?>" alt="">
                        </div>
                        <div class="children__item-info">
                            <h3 class="children__item-title"><?php echo esc_html($ctitle); ?></h3>
                            <div class="children__item-top">
                                <div class="children__item-li">
                                    <div class="children__item-icon">
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M43.75 25C44.7971 24.9999 45.8424 24.9124 46.875 24.7383C46.8071 19.0272 44.5082 13.5691 40.4695 9.53049C36.4309 5.49185 30.9728 3.19293 25.2617 3.125C25.0876 4.15757 25.0001 5.20286 25 6.25C25 16.5889 33.4111 25 43.75 25ZM24.7412 46.875C24.833 46.3213 24.9023 45.7617 24.9453 45.1973C24.9814 44.7207 25 44.2344 25 43.7529C25 33.4141 16.5889 25.0029 6.25 25.0029C5.20286 25.003 4.15757 25.0906 3.125 25.2646C3.1937 30.9757 5.49336 36.4335 9.53255 40.4716C13.5717 44.5097 19.0301 46.8078 24.7412 46.875Z" fill="#EE1B26"/><path d="M28.2822 21.7178C26.2445 19.6913 24.6291 17.2807 23.5292 14.6257C22.4294 11.9706 21.8672 9.12381 21.875 6.25C21.875 5.27018 21.9402 4.29146 22.0703 3.32031C17.3238 3.96309 12.9192 6.14532 9.53226 9.53226C6.14532 12.9192 3.96309 17.3238 3.32031 22.0703C4.29146 21.9402 5.27018 21.875 6.25 21.875C9.12381 21.8672 11.9706 22.4294 14.6257 23.5292C17.2807 24.6291 19.6913 26.2445 21.7178 28.2822C23.7555 30.3087 25.3709 32.7193 26.4708 35.3743C27.5706 38.0294 28.1328 40.8762 28.125 43.75C28.125 44.3105 28.1035 44.876 28.0615 45.4316C28.029 45.8496 27.9847 46.266 27.9287 46.6807C32.6754 46.0377 37.0802 43.8553 40.4673 40.4682C43.8544 37.0811 46.0368 32.6764 46.6797 27.9297C45.7085 28.0598 44.7298 28.125 43.75 28.125C40.8762 28.1328 38.0294 27.5706 35.3743 26.4708C32.7193 25.3709 30.3087 23.7555 28.2822 21.7178Z" fill="#EE1B26"/></svg>
                                    </div>
                                    <h4 class="children__item-titles"><?php echo nl2br(esc_html($c1)); ?></h4>
                                </div>
                                <div class="children__item-li">
                                    <div class="children__item-icon">
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22.2923 9.79226C28.5423 3.54226 37.709 2.29226 42.709 7.29226C47.709 12.2923 46.459 21.4589 40.209 27.7089C37.7384 30.2098 34.6463 32.0076 31.2506 32.9173C26.8756 33.9589 22.709 33.1256 19.7923 30.2089C16.8756 27.2923 16.0423 23.1256 17.084 18.7506C17.9937 15.3549 19.7914 12.2628 22.2923 9.79226Z" stroke="#EE1B26" stroke-width="4.16667" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.0827 18.75L12.4993 37.5M12.4993 37.5L31.2494 32.9167M12.4993 37.5L4.16602 45.8333" stroke="#EE1B26" stroke-width="4.16667" stroke-linecap="round" stroke-linejoin="round"/><path d="M41.6667 45.8333C43.9679 45.8333 45.8333 43.9679 45.8333 41.6667C45.8333 39.3655 43.9679 37.5 41.6667 37.5C39.3655 37.5 37.5 39.3655 37.5 41.6667C37.5 43.9679 39.3655 45.8333 41.6667 45.8333Z" stroke="#EE1B26" stroke-width="4.16667" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </div>
                                    <h4 class="children__item-titles"><?php echo nl2br(esc_html($c2)); ?></h4>
                                </div>
                            </div>
                            <div class="children__item-info">
                                <p class="text"><?php echo esc_html($cdesc); ?></p>
                            </div>
                            <div class="children__item-center">
                                <div class="children__item-point">
                                    <img class="children__item-ico" src="<?php echo esc_url($t); ?>/img/children-ico.png" alt="">
                                </div>
                                <div class="children__item-descr">
                                    <div class="children__item-rozrh"><span>Высота сетки:</span> <?php echo esc_html($cnet); ?></div>
                                    <div class="children__item-rozrh"><span>Размеры корта:</span> <?php echo esc_html($ccourt); ?></div>
                                </div>
                            </div>
                            <div class="children__item-empo">
                                <div class="children__item-span">Длительность:</div>
                                <div class="children__item-name"><?php echo esc_html($cdur); ?></div>
                            </div>
                            <div class="children__item-empo">
                                <div class="children__item-span">Стоимость:</div>
                                <div class="children__item-name"><?php echo esc_html($ccost); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="coaches" class="coaches coaches--tu">
            <div class="decor decor-8"><img src="<?php echo esc_url($t); ?>/img/decor-8.svg" alt=""></div>
            <div class="decor decor-9"><img src="<?php echo esc_url($t); ?>/img/decor-9.svg" alt=""></div>
            <div class="decor decor-10"><img src="<?php echo esc_url($t); ?>/img/decor-10.svg" alt=""></div>
            <div class="container decor-content">
                <span class="coaches__overtitle overtitle"><?php echo esc_html(get_field('coaches_overtitle') ?: '# Наша команда профессионалов'); ?></span>
                <div class="coaches__top top">
                    <h2 class="coaches__title title"><?php echo esc_html(get_field('coaches_title') ?: 'Опытные и лицензированные тренеры'); ?></h2>
                    <p class="coaches__text text"><?php echo esc_html(get_field('coaches_text') ?: 'В Gorky Tennis Park работают тренеры с международными сертификатами и многолетним опытом.'); ?></p>
                </div>
                <ul class="coaches__cards">
                    <?php
                    $coaches = get_field('coaches_cards');
                    $def_c = array(
                        array('name' => 'Alexey Politikov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 18 years', 'img' => 'coaches-1.jpg'),
                        array('name' => 'Artem Ashcheulov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 9 years', 'img' => 'coaches-2.jpg'),
                        array('name' => 'Victor Leptikov', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 10 years', 'img' => 'coaches-3.jpg'),
                        array('name' => 'Tatiana Bocharova', 'specialty' => 'Physical training coach', 'experience' => 'Experience: 11 years', 'img' => 'coaches-4.jpg'),
                        array('name' => 'Olga Ippolitova', 'specialty' => 'Experience: 24 years', 'experience' => 'Tennis coach', 'img' => 'coaches-5.jpg'),
                        array('name' => 'Ruslan Abdullatypov', 'specialty' => 'Tennis coach', 'experience' => 'Experience: 15 years', 'img' => 'coaches-6.jpg'),
                    );
                    if (empty($coaches) || !is_array($coaches)) $coaches = $def_c;
                    foreach ($coaches as $k => $c) :
                        $cimg = is_array($c) && !empty($c['photo']) ? gtp_img_url($c['photo'], $t . '/img/coaches-1.jpg') : $t . '/img/' . ($def_c[$k % 6]['img'] ?? 'coaches-1.jpg');
                        $cname = is_array($c) && !empty($c['name']) ? $c['name'] : ($def_c[$k % 6]['name'] ?? '');
                        $cspec = is_array($c) && !empty($c['specialty']) ? $c['specialty'] : ($def_c[$k % 6]['specialty'] ?? '');
                        $cexp = is_array($c) && !empty($c['experience']) ? $c['experience'] : ($def_c[$k % 6]['experience'] ?? '');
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

<?php get_footer(); ?>
