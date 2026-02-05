<?php
/**
 * ACF поля для внутренних страниц (О нас, Программы, Турниры, Аренда, Тренеры, Магазин, Сертификаты)
 */
if (!defined('ABSPATH') || !function_exists('acf_add_local_field_group')) {
    return;
}

// ——— Страница «О нас» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_about',
    'title' => 'Страница «О нас»',
    'fields' => array(
        array('key' => 'tab_about_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_about_hero_breadcrumb', 'label' => 'Хлебная крошка (2-й пункт)', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'О Нас'),
        array('key' => 'field_about_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'О Нас'),
        array('key' => 'tab_about_block', 'label' => 'Блок «О нас»', 'type' => 'tab'),
        array('key' => 'field_about_image', 'label' => 'Фото', 'name' => 'about_image', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_about_title', 'label' => 'Заголовок', 'name' => 'about_title', 'type' => 'text', 'default_value' => 'О нас'),
        array('key' => 'field_about_text', 'label' => 'Текст', 'name' => 'about_text', 'type' => 'wysiwyg'),
        array('key' => 'field_about_btn_text', 'label' => 'Текст кнопки', 'name' => 'about_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_about_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'about_btn_url', 'type' => 'url'),
        array('key' => 'tab_about_coaches', 'label' => 'Блок «Тренеры»', 'type' => 'tab'),
        array('key' => 'field_about_coaches_overtitle', 'label' => 'Надзаголовок', 'name' => 'coaches_overtitle', 'type' => 'text', 'default_value' => '# Наша команда профессионалов'),
        array('key' => 'field_about_coaches_title', 'label' => 'Заголовок', 'name' => 'coaches_title', 'type' => 'text'),
        array('key' => 'field_about_coaches_text', 'label' => 'Текст', 'name' => 'coaches_text', 'type' => 'textarea'),
        array(
            'key' => 'field_about_coaches_cards',
            'label' => 'Карточки тренеров',
            'name' => 'coaches_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'acc_photo', 'label' => 'Фото', 'name' => 'photo', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'acc_name', 'label' => 'Имя', 'name' => 'name', 'type' => 'text'),
                array('key' => 'acc_specialty', 'label' => 'Специализация', 'name' => 'specialty', 'type' => 'text'),
                array('key' => 'acc_experience', 'label' => 'Опыт', 'name' => 'experience', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 20,
        ),
        array('key' => 'field_about_coaches_btn_text', 'label' => 'Текст кнопки', 'name' => 'coaches_btn_text', 'type' => 'text', 'default_value' => 'Смотреть всех'),
        array('key' => 'field_about_coaches_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'coaches_btn_url', 'type' => 'url'),
        array('key' => 'tab_about_courts', 'label' => 'Блок «Корты»', 'type' => 'tab'),
        array('key' => 'field_about_courts_overtitle', 'label' => 'Надзаголовок', 'name' => 'courts_overtitle', 'type' => 'text', 'default_value' => '# Современная инфраструктура'),
        array('key' => 'field_about_courts_title', 'label' => 'Заголовок', 'name' => 'courts_title', 'type' => 'text'),
        array('key' => 'field_about_courts_text', 'label' => 'Текст', 'name' => 'courts_text', 'type' => 'textarea'),
        array(
            'key' => 'field_about_courts_gallery',
            'label' => 'Слайды (левое + правое фото)',
            'name' => 'courts_gallery',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'acg_left', 'label' => 'Фото левое', 'name' => 'image_left', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'acg_right', 'label' => 'Фото правое', 'name' => 'image_right', 'type' => 'image', 'return_format' => 'array'),
            ),
            'min' => 0,
            'max' => 10,
        ),
        array('key' => 'field_about_courts_btn_text', 'label' => 'Текст кнопки', 'name' => 'courts_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_about_courts_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'courts_btn_url', 'type' => 'url'),
        array('key' => 'tab_about_cert', 'label' => 'Блок «Сертификаты»', 'type' => 'tab'),
        array('key' => 'field_about_cert_overtitle', 'label' => 'Надзаголовок', 'name' => 'cert_overtitle', 'type' => 'text', 'default_value' => '# Лицензии и признания'),
        array('key' => 'field_about_cert_title', 'label' => 'Заголовок', 'name' => 'cert_title', 'type' => 'text'),
        array(
            'key' => 'field_about_cert_slider',
            'label' => 'Изображения слайдера',
            'name' => 'cert_slider',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'acs_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
            ),
            'min' => 0,
            'max' => 15,
        ),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-about.php'),
    )),
));

// ——— Страница «Программы» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_programs',
    'title' => 'Страница «Программы»',
    'fields' => array(
        array('key' => 'tab_prog_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_prog_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Программы тренировок'),
        array('key' => 'field_prog_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Программы тренировок'),
        array('key' => 'tab_prog_block', 'label' => 'Блок программ', 'type' => 'tab'),
        array('key' => 'field_prog_overtitle', 'label' => 'Надзаголовок', 'name' => 'programs_overtitle', 'type' => 'text', 'default_value' => '# Программы и форматы тренировок'),
        array('key' => 'field_prog_title', 'label' => 'Заголовок', 'name' => 'programs_title', 'type' => 'text'),
        array('key' => 'field_prog_text', 'label' => 'Текст', 'name' => 'programs_text', 'type' => 'textarea'),
        array(
            'key' => 'field_prog_cards',
            'label' => 'Карточки программ (4 шт)',
            'name' => 'programs_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fpc_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'fpc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 8,
        ),
        array('key' => 'tab_prog_faq', 'label' => 'FAQ', 'type' => 'tab'),
        array('key' => 'field_prog_faq_title', 'label' => 'Заголовок FAQ', 'name' => 'faq_title', 'type' => 'text', 'default_value' => 'Часто задаваемые вопросы'),
        array(
            'key' => 'field_prog_faq_items',
            'label' => 'Вопрос — ответ',
            'name' => 'faq_items',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fpq_question', 'label' => 'Вопрос', 'name' => 'question', 'type' => 'text'),
                array('key' => 'fpq_answer', 'label' => 'Ответ', 'name' => 'answer', 'type' => 'textarea', 'rows' => 3),
            ),
            'min' => 0,
            'max' => 20,
        ),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-programs.php'),
    )),
));

// ——— Страница «Турниры» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_tournaments',
    'title' => 'Страница «Турниры»',
    'fields' => array(
        array('key' => 'tab_tour_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_tour_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Турниры'),
        array('key' => 'field_tour_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Турниры'),
        array('key' => 'tab_tour_block', 'label' => 'Блок турниров', 'type' => 'tab'),
        array('key' => 'field_tour_overtitle', 'label' => 'Надзаголовок', 'name' => 'tournaments_overtitle', 'type' => 'text', 'default_value' => '# Соревнования и события'),
        array('key' => 'field_tour_title', 'label' => 'Заголовок', 'name' => 'tournaments_title', 'type' => 'text'),
        array('key' => 'field_tour_text', 'label' => 'Текст', 'name' => 'tournaments_text', 'type' => 'textarea'),
        array(
            'key' => 'field_tour_cards',
            'label' => 'Карточки турниров',
            'name' => 'tournaments_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'ftc_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'ftc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 'ftc_date', 'label' => 'Дата', 'name' => 'date', 'type' => 'text'),
                array('key' => 'ftc_text', 'label' => 'Описание', 'name' => 'text', 'type' => 'textarea'),
            ),
            'min' => 0,
            'max' => 15,
        ),
        array('key' => 'field_tour_btn_text', 'label' => 'Текст кнопки', 'name' => 'tournaments_btn_text', 'type' => 'text', 'default_value' => 'Все турниры'),
        array('key' => 'field_tour_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'tournaments_btn_url', 'type' => 'url'),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-tournaments.php'),
    )),
));

// ——— Страница «Аренда корта» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_rent',
    'title' => 'Страница «Аренда корта»',
    'fields' => array(
        array('key' => 'tab_rent_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_rent_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_rent_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Аренда корта'),
        array('key' => 'tab_rent_court', 'label' => 'Блок «Корты»', 'type' => 'tab'),
        array('key' => 'field_rent_court_overtitle', 'label' => 'Надзаголовок', 'name' => 'court_overtitle', 'type' => 'text', 'default_value' => '# Современная инфраструктура'),
        array('key' => 'field_rent_court_title', 'label' => 'Заголовок', 'name' => 'court_title', 'type' => 'text'),
        array('key' => 'field_rent_court_text', 'label' => 'Текст', 'name' => 'court_text', 'type' => 'textarea'),
        array('key' => 'field_rent_court_photo', 'label' => 'Фото', 'name' => 'court_photo', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_rent_court_name', 'label' => 'Название блока (например: Аренда корта)', 'name' => 'court_name', 'type' => 'text', 'default_value' => 'Аренда корта'),
        array(
            'key' => 'field_rent_court_prices',
            'label' => 'Тарифы (строки)',
            'name' => 'court_prices',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'rcp_title', 'label' => 'Заголовок строки', 'name' => 'title', 'type' => 'text'),
                array('key' => 'rcp_price_left', 'label' => 'Цена слева (например: 12 000 тг.)', 'name' => 'price_left', 'type' => 'text'),
                array('key' => 'rcp_text_left', 'label' => 'Подпись слева (например: Обычный корт)', 'name' => 'text_left', 'type' => 'text'),
                array('key' => 'rcp_price_right', 'label' => 'Цена справа (оставьте пусто, если одна колонка)', 'name' => 'price_right', 'type' => 'text'),
                array('key' => 'rcp_text_right', 'label' => 'Подпись справа', 'name' => 'text_right', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 20,
        ),
        array('key' => 'field_rent_court_btn_text', 'label' => 'Текст кнопки', 'name' => 'court_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-rent.php'),
    )),
));

// ——— Страница «Тренеры / Детский теннис» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_tennis',
    'title' => 'Страница «Тренеры / Детский теннис»',
    'fields' => array(
        array('key' => 'tab_tennis_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_tennis_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Детский теннис'),
        array('key' => 'field_tennis_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Детский теннис'),
        array('key' => 'tab_tennis_block', 'label' => 'Блок «Теннис»', 'type' => 'tab'),
        array('key' => 'field_tennis_photo', 'label' => 'Фото', 'name' => 'tennis_photo', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_tennis_title', 'label' => 'Заголовок', 'name' => 'tennis_title', 'type' => 'text'),
        array('key' => 'field_tennis_text', 'label' => 'Текст', 'name' => 'tennis_text', 'type' => 'wysiwyg'),
        array('key' => 'field_tennis_btn_text', 'label' => 'Текст кнопки', 'name' => 'tennis_btn_text', 'type' => 'text', 'default_value' => 'Выбрать тренера'),
        array('key' => 'tab_tennis_skills', 'label' => 'Блок «Навыки»', 'type' => 'tab'),
        array('key' => 'field_tennis_skills_overtitle', 'label' => 'Надзаголовок', 'name' => 'skills_overtitle', 'type' => 'text', 'default_value' => '# Теннис для детей и подростков'),
        array('key' => 'field_tennis_skills_title', 'label' => 'Заголовок', 'name' => 'skills_title', 'type' => 'text'),
        array('key' => 'field_tennis_skills_text', 'label' => 'Текст', 'name' => 'skills_text', 'type' => 'textarea'),
        array(
            'key' => 'field_tennis_skills_cards',
            'label' => 'Карточки (с фото или только заголовок+текст)',
            'name' => 'skills_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'tsc_image', 'label' => 'Изображение (если пусто — блок с заголовком и текстом)', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'tsc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 'tsc_text', 'label' => 'Текст', 'name' => 'text', 'type' => 'textarea'),
            ),
            'min' => 0,
            'max' => 10,
        ),
        array('key' => 'tab_tennis_children', 'label' => 'Блок «Программы детского тенниса»', 'type' => 'tab'),
        array('key' => 'field_tennis_children_overtitle', 'label' => 'Надзаголовок', 'name' => 'children_overtitle', 'type' => 'text', 'default_value' => '# Программы детского тенниса'),
        array('key' => 'field_tennis_children_title', 'label' => 'Заголовок', 'name' => 'children_title', 'type' => 'text', 'default_value' => 'Детский теннис — уверенный старт в большом спорте'),
        array('key' => 'field_tennis_children_text', 'label' => 'Текст под заголовком', 'name' => 'children_text', 'type' => 'textarea', 'default_value' => 'В Gorky Tennis Park обучение детей теннису выстроено поэтапно — с учётом возраста, уровня подготовки и физических особенностей каждого ребёнка. Программы с цветными мячами помогают постепенно освоить технику ударов, улучшить координацию движений и сформировать понимание игры.'),
        array(
            'key' => 'field_tennis_children_tabs',
            'label' => 'Вкладки (Мягкий мяч, Красный мяч и т.д.)',
            'name' => 'children_tabs',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'tch_name', 'label' => 'Название', 'name' => 'name', 'type' => 'text'),
                array('key' => 'tch_age', 'label' => 'Возраст (например: 3-5 лет)', 'name' => 'age', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 10,
        ),
        array(
            'key' => 'field_tennis_children_cards',
            'label' => 'Карточки программ (по одной на вкладку)',
            'name' => 'children_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'tchc_img', 'label' => 'Фото', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'tchc_title', 'label' => 'Заголовок программы', 'name' => 'title', 'type' => 'text'),
                array('key' => 'tchc_char_1', 'label' => 'Характеристика 1 (мяч/скорость)', 'name' => 'char_1', 'type' => 'text'),
                array('key' => 'tchc_char_2', 'label' => 'Характеристика 2 (ракетка)', 'name' => 'char_2', 'type' => 'text'),
                array('key' => 'tchc_description', 'label' => 'Описание программы', 'name' => 'description', 'type' => 'textarea'),
                array('key' => 'tchc_net_height', 'label' => 'Высота сетки', 'name' => 'net_height', 'type' => 'text'),
                array('key' => 'tchc_court_size', 'label' => 'Размеры корта', 'name' => 'court_size', 'type' => 'text'),
                array('key' => 'tchc_duration', 'label' => 'Длительность', 'name' => 'duration', 'type' => 'text'),
                array('key' => 'tchc_cost', 'label' => 'Стоимость', 'name' => 'cost', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 10,
        ),
        array('key' => 'tab_tennis_coaches', 'label' => 'Блок «Тренеры»', 'type' => 'tab'),
        array('key' => 'field_tennis_coaches_overtitle', 'label' => 'Надзаголовок', 'name' => 'coaches_overtitle', 'type' => 'text'),
        array('key' => 'field_tennis_coaches_title', 'label' => 'Заголовок', 'name' => 'coaches_title', 'type' => 'text'),
        array('key' => 'field_tennis_coaches_text', 'label' => 'Текст', 'name' => 'coaches_text', 'type' => 'textarea'),
        array(
            'key' => 'field_tennis_coaches_cards',
            'label' => 'Карточки тренеров',
            'name' => 'coaches_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'tcc_photo', 'label' => 'Фото', 'name' => 'photo', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'tcc_name', 'label' => 'Имя', 'name' => 'name', 'type' => 'text'),
                array('key' => 'tcc_specialty', 'label' => 'Специализация', 'name' => 'specialty', 'type' => 'text'),
                array('key' => 'tcc_experience', 'label' => 'Опыт', 'name' => 'experience', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 20,
        ),
        array('key' => 'field_tennis_coaches_btn_text', 'label' => 'Текст кнопки «Смотреть всех»', 'name' => 'coaches_btn_text', 'type' => 'text', 'default_value' => 'Смотреть всех'),
        array('key' => 'field_tennis_coaches_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'coaches_btn_url', 'type' => 'url'),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-tennis.php'),
    )),
));

// ——— Страница «Магазин» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_shop',
    'title' => 'Страница «Магазин»',
    'fields' => array(
        array('key' => 'tab_shop_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_shop_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Магазин'),
        array('key' => 'field_shop_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Магазин'),
        array('key' => 'tab_shop_block', 'label' => 'Блок магазина', 'type' => 'tab'),
        array('key' => 'field_shop_overtitle', 'label' => 'Надзаголовок', 'name' => 'shop_overtitle', 'type' => 'text', 'default_value' => '# Pro Shop Gorky Tennis Park'),
        array('key' => 'field_shop_title', 'label' => 'Заголовок', 'name' => 'shop_title', 'type' => 'text'),
        array('key' => 'field_shop_text', 'label' => 'Текст', 'name' => 'shop_text', 'type' => 'textarea'),
        array(
            'key' => 'field_shop_tabs',
            'label' => 'Вкладки (Ракетки, Струны, Мячи...)',
            'name' => 'shop_tabs',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fst_name', 'label' => 'Название вкладки', 'name' => 'name', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 15,
        ),
        array(
            'key' => 'field_shop_cards',
            'label' => 'Карточки товаров',
            'name' => 'shop_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fsc_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'fsc_title', 'label' => 'Название', 'name' => 'title', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 30,
        ),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-shop.php'),
    )),
));

// ——— Страница «Сертификаты» ———
acf_add_local_field_group(array(
    'key' => 'group_gtp_page_certificates',
    'title' => 'Страница «Сертификаты»',
    'fields' => array(
        array('key' => 'tab_cert_hero', 'label' => 'Hero', 'type' => 'tab'),
        array('key' => 'field_cert_hero_breadcrumb', 'label' => 'Хлебная крошка', 'name' => 'hero_breadcrumb', 'type' => 'text', 'default_value' => 'Сертификаты'),
        array('key' => 'field_cert_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Подарочные сертификаты'),
        array('key' => 'tab_cert_gift', 'label' => 'Блок «Подарок»', 'type' => 'tab'),
        array('key' => 'field_cert_gift_overtitle', 'label' => 'Надзаголовок', 'name' => 'gift_overtitle', 'type' => 'text', 'default_value' => '# Идея для подарка'),
        array('key' => 'field_cert_gift_title', 'label' => 'Заголовок', 'name' => 'gift_title', 'type' => 'text'),
        array('key' => 'field_cert_gift_text', 'label' => 'Текст', 'name' => 'gift_text', 'type' => 'wysiwyg'),
        array(
            'key' => 'field_cert_gift_cards',
            'label' => 'Карточки сертификатов',
            'name' => 'gift_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fgc_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'fgc_name', 'label' => 'Название (например: Детский теннис)', 'name' => 'name', 'type' => 'text'),
                array('key' => 'fgc_description', 'label' => 'Описание', 'name' => 'description', 'type' => 'textarea'),
            ),
            'min' => 0,
            'max' => 10,
        ),
    ),
    'location' => array(array(
        array('param' => 'page_template', 'operator' => '==', 'value' => 'template-certificates.php'),
    )),
));
