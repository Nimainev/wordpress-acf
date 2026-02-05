<?php
/**
 * Регистрация полей ACF для главной страницы — всё редактируется из админки
 */
if (!defined('ABSPATH') || !function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key' => 'group_gtp_home',
    'title' => 'Главная страница — все блоки',
    'fields' => array(

        // ——— Шапка ———
        array(
            'key' => 'tab_header',
            'label' => 'Шапка',
            'type' => 'tab',
        ),
        array('key' => 'field_header_logo', 'label' => 'Логотип', 'name' => 'header_logo', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_header_btn_contact', 'label' => 'Текст кнопки «Связаться»', 'name' => 'header_btn_contact', 'type' => 'text', 'default_value' => 'Связаться с нами'),
        array('key' => 'field_header_btn_rent_text', 'label' => 'Текст кнопки «Забронировать корт»', 'name' => 'header_btn_rent_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_header_btn_rent_url', 'label' => 'Ссылка «Забронировать корт»', 'name' => 'header_btn_rent_url', 'type' => 'url', 'placeholder' => 'или оставьте пусто — подставится страница /rent/'),

        // ——— Hero ———
        array('key' => 'tab_hero', 'label' => 'Hero (первый экран)', 'type' => 'tab'),
        array('key' => 'field_hero_overtitle', 'label' => 'Надзаголовок', 'name' => 'hero_overtitle', 'type' => 'text', 'default_value' => '# Премиальный теннисный центр в Алматы'),
        array('key' => 'field_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Ближе к победе с каждым ударом'),
        array('key' => 'field_hero_subtitle', 'label' => 'Подзаголовок (текст)', 'name' => 'hero_subtitle', 'type' => 'textarea', 'rows' => 4, 'default_value' => 'Gorky Tennis Park — премиальный теннисный клуб с современными кортами, лицензированными тренерами и индивидуальными программами для взрослых и детей. Здесь создают настоящих чемпионов и атмосферу, которая вдохновляет на новые достижения.'),
        array('key' => 'field_hero_btn_text', 'label' => 'Текст кнопки', 'name' => 'hero_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_hero_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'hero_btn_url', 'type' => 'url', 'default_value' => ''),

        // ——— О нас ———
        array('key' => 'tab_about', 'label' => 'Блок «О нас»', 'type' => 'tab'),
        array('key' => 'field_about_intro_span', 'label' => 'Вводный заголовок — первое слово (в span)', 'name' => 'about_intro_span', 'type' => 'text', 'default_value' => 'Gorky'),
        array('key' => 'field_about_intro_rest', 'label' => 'Вводный заголовок — остальное', 'name' => 'about_intro_rest', 'type' => 'text', 'default_value' => 'Tennis Park'),
        array('key' => 'field_about_image', 'label' => 'Фото блока', 'name' => 'about_image', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_about_title', 'label' => 'Заголовок «О нас»', 'name' => 'about_title', 'type' => 'text', 'default_value' => 'О нас'),
        array('key' => 'field_about_text', 'label' => 'Текст (два абзаца)', 'name' => 'about_text', 'type' => 'wysiwyg', 'default_value' => ''),
        array('key' => 'field_about_btn_text', 'label' => 'Текст кнопки', 'name' => 'about_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_about_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'about_btn_url', 'type' => 'url'),

        // ——— Услуги (Services) ———
        array('key' => 'tab_services', 'label' => 'Услуги (3 карточки)', 'type' => 'tab'),
        array(
            'key' => 'field_services_cards',
            'label' => 'Карточки услуг',
            'name' => 'services_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 's_img', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 's_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 's_url', 'label' => 'Ссылка', 'name' => 'url', 'type' => 'url'),
            ),
            'min' => 1,
            'max' => 10,
        ),

        // ——— Клуб (Klub) ———
        array('key' => 'tab_klub', 'label' => 'Блок «Клуб Roland-Garros»', 'type' => 'tab'),
        array('key' => 'field_klub_title', 'label' => 'Заголовок', 'name' => 'klub_title', 'type' => 'text', 'default_value' => 'Gorky Tennis Park — официальный клуб Roland-Garros.'),
        array('key' => 'field_klub_text', 'label' => 'Текст', 'name' => 'klub_text', 'type' => 'wysiwyg'),
        array('key' => 'field_klub_image', 'label' => 'Изображение', 'name' => 'klub_image', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_klub_btn_text', 'label' => 'Текст кнопки', 'name' => 'klub_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_klub_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'klub_btn_url', 'type' => 'url'),

        // ——— Программы ———
        array('key' => 'tab_programs', 'label' => 'Программы тренировок', 'type' => 'tab'),
        array('key' => 'field_programs_overtitle', 'label' => 'Надзаголовок', 'name' => 'programs_overtitle', 'type' => 'text', 'default_value' => '# Программы и форматы тренировок'),
        array('key' => 'field_programs_title', 'label' => 'Заголовок', 'name' => 'programs_title', 'type' => 'text', 'default_value' => 'Программы тренировок, разработанные для разных уровней подготовки и целей игроков'),
        array('key' => 'field_programs_text', 'label' => 'Текст под заголовком', 'name' => 'programs_text', 'type' => 'textarea', 'default_value' => 'Мы предлагаем разнообразные форматы тренировок — от первых шагов в теннисе до профессиональной подготовки, с индивидуальным подходом, современными методиками обучения и комфортной атмосферой на кортах.'),
        array(
            'key' => 'field_programs_cards',
            'label' => 'Карточки программ (4 шт)',
            'name' => 'programs_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'pc_img', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'pc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 'pc_url', 'label' => 'Ссылка', 'name' => 'url', 'type' => 'url'),
            ),
            'min' => 1,
            'max' => 8,
        ),
        array(
            'key' => 'field_programs_items',
            'label' => 'Нижние блоки (4 иконки с текстом)',
            'name' => 'programs_items',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'pi_icon', 'label' => 'Иконка', 'name' => 'icon', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'pi_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 'pi_text', 'label' => 'Текст', 'name' => 'text', 'type' => 'textarea'),
                array('key' => 'pi_orange', 'label' => 'Оранжевый блок (да/нет)', 'name' => 'is_orange', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0),
            ),
            'min' => 1,
            'max' => 8,
        ),

        // ——— Корты ———
        array('key' => 'tab_courts', 'label' => 'Корты (слайдер)', 'type' => 'tab'),
        array('key' => 'field_courts_overtitle', 'label' => 'Надзаголовок', 'name' => 'courts_overtitle', 'type' => 'text', 'default_value' => '# Современная инфраструктура'),
        array('key' => 'field_courts_title', 'label' => 'Заголовок', 'name' => 'courts_title', 'type' => 'text', 'default_value' => 'Наши корты обеспечивают профессиональные условия для тренировок и турниров любого уровня'),
        array('key' => 'field_courts_text', 'label' => 'Текст', 'name' => 'courts_text', 'type' => 'textarea', 'default_value' => 'Крытые и открытые корты Gorky Tennis Park соответствуют международным стандартам и оборудованы для эффективной работы тренеров и комфортного игрового процесса для взрослых и детей.'),
        array('key' => 'field_courts_gallery', 'label' => 'Фото для слайдера (2 фото на слайд: левое и правое)', 'name' => 'courts_gallery', 'type' => 'repeater', 'layout' => 'block', 'min' => 1, 'max' => 10,
            'sub_fields' => array(
                array('key' => 'cg_left', 'label' => 'Фото левое', 'name' => 'image_left', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'cg_right', 'label' => 'Фото правое', 'name' => 'image_right', 'type' => 'image', 'return_format' => 'array'),
            )),
        array('key' => 'field_courts_btn_text', 'label' => 'Текст кнопки', 'name' => 'courts_btn_text', 'type' => 'text', 'default_value' => 'Забронировать корт'),
        array('key' => 'field_courts_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'courts_btn_url', 'type' => 'url'),

        // ——— Преимущества (Features) ———
        array('key' => 'tab_features', 'label' => 'Преимущества (иконки + заголовки)', 'type' => 'tab'),
        array('key' => 'field_features_overtitle', 'label' => 'Надзаголовок', 'name' => 'features_overtitle', 'type' => 'text', 'default_value' => '# Современная инфраструктура'),
        array('key' => 'field_features_title', 'label' => 'Заголовок', 'name' => 'features_title', 'type' => 'text', 'default_value' => 'Gorky Tennis Park — это центр с продуманной спортивной и клубной инфраструктурой, где комфорт и профессионализм идут вместе.'),
        array(
            'key' => 'field_features_cards',
            'label' => 'Карточки преимуществ',
            'name' => 'features_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fc_icon', 'label' => 'Иконка', 'name' => 'icon', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'fc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
            ),
            'min' => 1,
            'max' => 10,
        ),

        // ——— Тренеры ———
        array('key' => 'tab_coaches', 'label' => 'Тренеры', 'type' => 'tab'),
        array('key' => 'field_coaches_overtitle', 'label' => 'Надзаголовок', 'name' => 'coaches_overtitle', 'type' => 'text', 'default_value' => '# Наша команда профессионалов'),
        array('key' => 'field_coaches_title', 'label' => 'Заголовок', 'name' => 'coaches_title', 'type' => 'text', 'default_value' => 'Опытные и лицензированные тренеры, которые помогут раскрыть потенциал каждого игрока'),
        array('key' => 'field_coaches_text', 'label' => 'Текст', 'name' => 'coaches_text', 'type' => 'textarea', 'default_value' => 'В Gorky Tennis Park работают тренеры с международными сертификатами и многолетним опытом работы с детьми и взрослыми. Каждый тренер уделяет внимание технике, тактике и индивидуальному прогрессу, создавая профессиональную и вдохновляющую атмосферу на кортах.'),
        array(
            'key' => 'field_coaches_cards',
            'label' => 'Карточки тренеров',
            'name' => 'coaches_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'cc_photo', 'label' => 'Фото', 'name' => 'photo', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'cc_name', 'label' => 'Имя', 'name' => 'name', 'type' => 'text'),
                array('key' => 'cc_specialty', 'label' => 'Специализация', 'name' => 'specialty', 'type' => 'text'),
                array('key' => 'cc_experience', 'label' => 'Опыт (например: Experience: 18 years)', 'name' => 'experience', 'type' => 'text'),
            ),
            'min' => 1,
            'max' => 20,
        ),
        array('key' => 'field_coaches_btn_text', 'label' => 'Текст кнопки «Смотреть всех»', 'name' => 'coaches_btn_text', 'type' => 'text', 'default_value' => 'Смотреть всех'),
        array('key' => 'field_coaches_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'coaches_btn_url', 'type' => 'url'),

        // ——— Турниры ———
        array('key' => 'tab_tournaments', 'label' => 'Турниры', 'type' => 'tab'),
        array('key' => 'field_tournaments_overtitle', 'label' => 'Надзаголовок', 'name' => 'tournaments_overtitle', 'type' => 'text', 'default_value' => '# Соревнования и события'),
        array('key' => 'field_tournaments_title', 'label' => 'Заголовок', 'name' => 'tournaments_title', 'type' => 'text', 'default_value' => 'Наши турниры показывают активную жизнь клуба и высокий уровень подготовки спортсменов'),
        array('key' => 'field_tournaments_text', 'label' => 'Текст', 'name' => 'tournaments_text', 'type' => 'textarea'),
        array(
            'key' => 'field_tournaments_cards',
            'label' => 'Карточки турниров',
            'name' => 'tournaments_cards',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'tc_image', 'label' => 'Изображение', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'),
                array('key' => 'tc_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'),
                array('key' => 'tc_date', 'label' => 'Дата', 'name' => 'date', 'type' => 'text'),
                array('key' => 'tc_text', 'label' => 'Описание', 'name' => 'text', 'type' => 'textarea'),
            ),
            'min' => 1,
            'max' => 10,
        ),
        array('key' => 'field_tournaments_btn_text', 'label' => 'Текст кнопки', 'name' => 'tournaments_btn_text', 'type' => 'text', 'default_value' => 'Все турниры'),
        array('key' => 'field_tournaments_btn_url', 'label' => 'Ссылка кнопки', 'name' => 'tournaments_btn_url', 'type' => 'url'),

        // ——— FAQ ———
        array('key' => 'tab_faq', 'label' => 'FAQ', 'type' => 'tab'),
        array('key' => 'field_faq_title', 'label' => 'Заголовок блока', 'name' => 'faq_title', 'type' => 'text', 'default_value' => 'Часто задаваемые вопросы'),
        array(
            'key' => 'field_faq_items',
            'label' => 'Вопрос — ответ',
            'name' => 'faq_items',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fq_question', 'label' => 'Вопрос', 'name' => 'question', 'type' => 'text'),
                array('key' => 'fq_answer', 'label' => 'Ответ', 'name' => 'answer', 'type' => 'textarea', 'rows' => 3),
            ),
            'min' => 1,
            'max' => 30,
        ),

        // ——— Подвал ———
        array('key' => 'tab_footer', 'label' => 'Подвал', 'type' => 'tab'),
        array('key' => 'field_footer_logo', 'label' => 'Логотип в подвале', 'name' => 'footer_logo', 'type' => 'image', 'return_format' => 'array'),
        array('key' => 'field_footer_text', 'label' => 'Текст в подвале', 'name' => 'footer_text', 'type' => 'textarea', 'default_value' => 'Наш клуб регулярно проводит и участвует в турнирах для детей и взрослых, профессионалов и любителей. Каждое событие отражает высокие стандарты организации'),
        array('key' => 'field_footer_contacts_title', 'label' => 'Заголовок «Контакты»', 'name' => 'footer_contacts_title', 'type' => 'text', 'default_value' => 'Контакты'),
        array('key' => 'field_footer_address', 'label' => 'Адрес', 'name' => 'footer_address', 'type' => 'text', 'default_value' => 'г. Алматы, проспект Назарбаева, 123'),
        array('key' => 'field_footer_phone', 'label' => 'Телефон', 'name' => 'footer_phone', 'type' => 'text', 'default_value' => '+7 (727) 123-45-67'),
        array('key' => 'field_footer_hours', 'label' => 'Часы работы', 'name' => 'footer_hours', 'type' => 'text', 'default_value' => 'Пн–Вс: 08:00–22:00'),
        array('key' => 'field_footer_name', 'label' => 'Название внизу (крупно)', 'name' => 'footer_name', 'type' => 'text', 'default_value' => 'Gorky Tennis Park'),
        array('key' => 'field_footer_copyright', 'label' => 'Копирайт', 'name' => 'footer_copyright', 'type' => 'text', 'default_value' => '© 2025 Gorky Tennis Center. Все права защищены.'),
        array(
            'key' => 'field_footer_social',
            'label' => 'Соцсети',
            'name' => 'footer_social',
            'type' => 'repeater',
            'layout' => 'block',
            'sub_fields' => array(
                array('key' => 'fs_url', 'label' => 'URL', 'name' => 'url', 'type' => 'url'),
                array('key' => 'fs_name', 'label' => 'Название (Instagram, Facebook...)', 'name' => 'name', 'type' => 'text'),
            ),
            'min' => 0,
            'max' => 10,
        ),
    ),
    'location' => array(array(
        array('param' => 'options_page', 'operator' => '==', 'value' => 'gtp-home-settings'),
    )),
));
