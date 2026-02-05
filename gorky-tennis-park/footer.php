</main>

<footer class="footer">
    <div class="container">
        <div class="footer__inner">
            <div class="footer__info">
                <div class="footer__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo-link">
                        <?php
                        $flogo = get_field('footer_logo', 'option');
                        $flogo_src = $flogo && is_array($flogo) && !empty($flogo['url']) ? esc_url($flogo['url']) : (defined('GTP_THEME_URI') ? GTP_THEME_URI : get_template_directory_uri()) . '/img/footer-logo.svg';
                        ?>
                        <img src="<?php echo $flogo_src; ?>" alt="<?php bloginfo('name'); ?>" class="footer__logo-img">
                    </a>
                </div>
                <p class="footer__text"><?php echo esc_html(get_field('footer_text', 'option') ?: 'Наш клуб регулярно проводит и участвует в турнирах для детей и взрослых, профессионалов и любителей. Каждое событие отражает высокие стандарты организации'); ?></p>
            </div>
            <nav class="footer__nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer__nav-list',
                    'container'      => false,
                    'fallback_cb'    => 'gtp_footer_menu_fallback',
                ));
                ?>
            </nav>
            <div class="footer__contacts">
                <h3 class="footer__contacts-title"><?php echo esc_html(get_field('footer_contacts_title', 'option') ?: 'Контакты'); ?></h3>
                <a href="#" class="footer__contacts-link">
                    <svg width="18" height="21" viewBox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 0C11.3869 0 13.6761 0.948211 15.364 2.63604C17.0518 4.32387 18 6.61305 18 9C18 12.074 16.324 14.59 14.558 16.395C13.6757 17.2871 12.7129 18.0958 11.682 18.811L11.256 19.101L11.056 19.234L10.679 19.474L10.343 19.679L9.927 19.921C9.64463 20.0822 9.32513 20.1669 9 20.1669C8.67487 20.1669 8.35537 20.0822 8.073 19.921L7.657 19.679L7.137 19.359L6.945 19.234L6.535 18.961C5.42283 18.2085 4.3869 17.3491 3.442 16.395C1.676 14.589 0 12.074 0 9C0 6.61305 0.948211 4.32387 2.63604 2.63604C4.32387 0.948211 6.61305 0 9 0ZM9 6C8.60603 6 8.21593 6.0776 7.85195 6.22836C7.48797 6.37913 7.15726 6.6001 6.87868 6.87868C6.6001 7.15726 6.37913 7.48797 6.22836 7.85195C6.0776 8.21593 6 8.60603 6 9C6 9.39397 6.0776 9.78407 6.22836 10.1481C6.37913 10.512 6.6001 10.8427 6.87868 11.1213C7.15726 11.3999 7.48797 11.6209 7.85195 11.7716C8.21593 11.9224 8.60603 12 9 12C9.79565 12 10.5587 11.6839 11.1213 11.1213C11.6839 10.5587 12 9.79565 12 9C12 8.20435 11.6839 7.44129 11.1213 6.87868C10.5587 6.31607 9.79565 6 9 6Z" fill="white" /></svg>
                    <span><?php echo esc_html(get_field('footer_address', 'option') ?: 'г. Алматы, проспект Назарбаева, 123'); ?></span>
                </a>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', get_field('footer_phone', 'option') ?: '+77271234567')); ?>" class="footer__contacts-link">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.2037 12.25L13.6637 11.96C13.365 11.9249 13.0623 11.958 12.7782 12.0567C12.4942 12.1554 12.2362 12.3173 12.0237 12.53L10.1837 14.37C7.34507 12.9259 5.03774 10.6186 3.59367 7.78L5.44367 5.93C5.87367 5.5 6.08367 4.9 6.01367 4.29L5.72367 1.77C5.66719 1.28209 5.43314 0.832026 5.06614 0.505596C4.69913 0.179166 4.22484 -0.000800071 3.73367 2.67396e-06H2.00367C0.873674 2.67396e-06 -0.0663265 0.940003 0.00367348 2.07C0.533673 10.61 7.36367 17.43 15.8937 17.96C17.0237 18.03 17.9637 17.09 17.9637 15.96V14.23C17.9737 13.22 17.2137 12.37 16.2037 12.25Z" fill="white" /></svg>
                    <span><?php echo esc_html(get_field('footer_phone', 'option') ?: '+7 (727) 123-45-67'); ?></span>
                </a>
                <div class="footer__contacts-time">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="mask0_1_350" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22"><path d="M11 21C16.523 21 21 16.523 21 11C21 5.477 16.523 1 11 1C5.477 1 1 5.477 1 11C1 16.523 5.477 21 11 21Z" fill="white" stroke="white" stroke-width="2" stroke-linejoin="round" /><path d="M11.0078 5V11.005L15.2473 15.245" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></mask><g mask="url(#mask0_1_350)"><path d="M-1 -1H23V23H-1V-1Z" fill="white" /></g></svg>
                    <span><?php echo esc_html(get_field('footer_hours', 'option') ?: 'Пн–Вс: 08:00–22:00'); ?></span>
                </div>
            </div>
            <div class="footer__info mobail">
                <div class="footer__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo-link">
                        <img src="<?php echo $flogo_src; ?>" alt="<?php bloginfo('name'); ?>" class="footer__logo-img">
                    </a>
                </div>
                <p class="footer__text"><?php echo esc_html(get_field('footer_text', 'option') ?: 'Наш клуб регулярно проводит и участвует в турнирах для детей и взрослых.'); ?></p>
            </div>
            <ul class="footer__social">
                <?php
                $social = get_field('footer_social', 'option');
                $social_defaults = array(
                    array('url' => 'https://www.instagram.com/gorkytennis/', 'name' => 'Instagram'),
                    array('url' => 'https://www.facebook.com/Gorkytennis/', 'name' => 'Facebook'),
                    array('url' => '#', 'name' => 'VK'),
                    array('url' => 'https://t.me/GorkyTennisPark_bot', 'name' => 'Telegram'),
                );
                if (empty($social) || !is_array($social)) {
                    $social = $social_defaults;
                }
                foreach ($social as $k => $s) :
                    $surl = is_array($s) && !empty($s['url']) ? $s['url'] : ($social_defaults[$k % 4]['url'] ?? '#');
                ?>
                <li class="footer__social-item">
                    <a href="<?php echo esc_url($surl); ?>" target="_blank" rel="noopener" class="footer__social-link">
                        <?php if (($social_defaults[$k % 4]['name'] ?? '') === 'Instagram') : ?>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.0286 0C12.1536 0.003 12.7246 0.009 13.2176 0.023L13.4116 0.03C13.6356 0.038 13.8566 0.0479999 14.1236 0.0599999C15.1876 0.11 15.9136 0.278 16.5506 0.525C17.2106 0.779 17.7666 1.123 18.3226 1.678C18.8313 2.17773 19.2248 2.78247 19.4756 3.45C19.7226 4.087 19.8906 4.813 19.9406 5.878C19.9526 6.144 19.9626 6.365 19.9706 6.59L19.9766 6.784C19.9916 7.276 19.9976 7.847 19.9996 8.972L20.0006 9.718V11.028C20.003 11.7574 19.9953 12.4868 19.9776 13.216L19.9716 13.41C19.9636 13.635 19.9536 13.856 19.9416 14.122C19.8916 15.187 19.7216 15.912 19.4756 16.55C19.2248 17.2175 18.8313 17.8223 18.3226 18.322C17.8228 18.8307 17.2181 19.2242 16.5506 19.475C15.9136 19.722 15.1876 19.89 14.1236 19.94L13.4116 19.97L13.2176 19.976C12.7246 19.99 12.1536 19.997 11.0286 19.999L10.2826 20H8.97357C8.24383 20.0026 7.51409 19.9949 6.78457 19.977L6.59057 19.971C6.35318 19.962 6.11584 19.9517 5.87857 19.94C4.81457 19.89 4.08857 19.722 3.45057 19.475C2.7834 19.2241 2.17901 18.8306 1.67957 18.322C1.17051 17.8224 0.776678 17.2176 0.525569 16.55C0.278569 15.913 0.110569 15.187 0.0605687 14.122L0.0305688 13.41L0.0255689 13.216C0.00713493 12.4868 -0.00119929 11.7574 0.000568797 11.028V8.972C-0.0021991 8.2426 0.00513501 7.5132 0.0225689 6.784L0.0295688 6.59C0.0375688 6.365 0.0475688 6.144 0.0595688 5.878C0.109569 4.813 0.277569 4.088 0.524569 3.45C0.776263 2.7822 1.17079 2.17744 1.68057 1.678C2.17972 1.16955 2.78376 0.776074 3.45057 0.525C4.08857 0.278 4.81357 0.11 5.87857 0.0599999C6.14457 0.0479999 6.36657 0.038 6.59057 0.03L6.78457 0.0239999C7.51376 0.00623271 8.24316 -0.0014347 8.97257 0.000999928L11.0286 0ZM10.0006 5C8.67449 5 7.40272 5.52678 6.46503 6.46447C5.52735 7.40215 5.00057 8.67392 5.00057 10C5.00057 11.3261 5.52735 12.5979 6.46503 13.5355C7.40272 14.4732 8.67449 15 10.0006 15C11.3267 15 12.5984 14.4732 13.5361 13.5355C14.4738 12.5979 15.0006 11.3261 15.0006 10C15.0006 8.67392 14.4738 7.40215 13.5361 6.46447C12.5984 5.52678 11.3267 5 10.0016 7M15.2516 3.5C14.92 3.5 14.6021 3.6317 14.3677 3.86612C14.1333 4.10054 14.0016 4.41848 14.0016 4.75C14.0016 5.08152 14.1333 5.39946 14.3677 5.63388C14.6021 5.8683 14.92 6 15.2516 6C15.5831 6 15.901 5.8683 16.1355 5.63388C16.3699 5.39946 16.5016 5.08152 16.5016 4.75C16.5016 4.41848 16.3699 4.10054 16.1355 3.86612C15.901 3.6317 15.5831 3.5 15.2516 3.5Z" fill="white" /></svg>
                        <?php elseif (($social_defaults[$k % 4]['name'] ?? '') === 'Facebook') : ?>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 10C20 4.48 15.52 0 10 0C4.48 0 0 4.48 0 10C0 14.84 3.44 18.87 8 19.8V13H6V10H8V7.5C8 5.57 9.57 4 11.5 4H14V7H12C11.45 7 11 7.45 11 8V10H14V13H11V19.95C16.05 19.45 20 15.19 20 10Z" fill="white" /></svg>
                        <?php elseif (($social_defaults[$k % 4]['name'] ?? '') === 'Telegram') : ?>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM14.64 6.8C14.49 8.38 13.84 12.22 13.51 13.99C13.37 14.74 13.09 14.99 12.83 15.02C12.25 15.07 11.81 14.64 11.25 14.27C10.37 13.69 9.87 13.33 9.02 12.77C8.03 12.12 8.67 11.76 9.24 11.18C9.39 11.03 11.95 8.7 12 8.49C12.0069 8.45819 12.006 8.42517 11.9973 8.3938C11.9886 8.36244 11.9724 8.33367 11.95 8.31C11.89 8.26 11.81 8.28 11.74 8.29C11.65 8.31 10.25 9.24 7.52 11.08C7.12 11.35 6.76 11.49 6.44 11.48C6.08 11.47 5.4 11.28 4.89 11.11C4.26 10.91 3.77 10.8 3.81 10.45C3.83 10.27 4.08 10.09 4.55 9.9C7.47 8.63 9.41 7.79 10.38 7.39C13.16 6.23 13.73 6.03 14.11 6.03C14.19 6.03 14.38 6.05 14.5 6.15C14.6 6.23 14.63 6.34 14.64 6.42C14.63 6.48 14.65 6.66 14.64 6.8Z" fill="white" /></svg>
                        <?php else : ?>
                        <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.44 2.82C11.7566 2.03953 11.3799 1.0374 11.38 0H8.29V12.4C8.26666 13.0712 7.98352 13.7071 7.50031 14.1735C7.01709 14.6399 6.3716 14.9004 5.7 14.9C4.28 14.9 3.1 13.74 3.1 12.3C3.1 10.58 4.76 9.29 6.47 9.82V6.66C3.02 6.2 0 8.88 0 12.3C0 15.63 2.76 18 5.69 18C8.83 18 11.38 15.45 11.38 12.3V6.01C12.633 6.90985 14.1374 7.39265 15.68 7.39V4.3C15.68 4.3 13.8 4.39 12.44 2.82Z" fill="white" /></svg>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <h2 class="footer__name"><?php echo esc_html(get_field('footer_name', 'option') ?: 'Gorky Tennis Park'); ?></h2>
        <div class="footer__coppy"><?php echo esc_html(get_field('footer_copyright', 'option') ?: '© 2025 Gorky Tennis Center. Все права защищены.'); ?></div>
    </div>
</footer>

<div class="modal" id="modal">
    <div class="modal__content">
        <span class="modal__close" id="modalClose">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.76667 10.6333L2.23333 17.1667C1.98889 17.4111 1.67778 17.5333 1.3 17.5333C0.922222 17.5333 0.611111 17.4111 0.366666 17.1667C0.122222 16.9222 0 16.6111 0 16.2333C0 15.8556 0.122222 15.5444 0.366666 15.3L6.9 8.76667L0.366666 2.23333C0.122222 1.98889 0 1.67778 0 1.3C0 0.922222 0.122222 0.611111 0.366666 0.366666C0.611111 0.122222 0.922222 0 1.3 0C1.67778 0 1.98889 0.122222 2.23333 0.366666L8.76667 6.9L15.3 0.366666C15.5444 0.122222 15.8556 0 16.2333 0C16.6111 0 16.9222 0.122222 17.1667 0.366666C17.4111 0.611111 17.5333 0.922222 17.5333 1.3C17.5333 1.67778 17.4111 1.98889 17.1667 2.23333L10.6333 8.76667L17.1667 15.3C17.4111 15.5444 17.5333 15.8556 17.5333 16.2333C17.5333 16.6111 17.4111 16.9222 17.1667 17.1667C16.9222 17.4111 16.6111 17.5333 16.2333 17.5333C15.8556 17.5333 15.5444 17.4111 15.3 17.1667L8.76667 10.6333Z" fill="black" /></svg>
        </span>
        <h2 class="modal__title">Хочу играть в теннис!</h2>
        <form class="modal__form" id="modalForm">
            <input type="hidden" id="certType" name="certificate_type">
            <input type="hidden" id="certPrice" name="certificate_price">
            <input class="modal__input" type="text" name="firstname" placeholder="Ваше имя" required>
            <input class="modal__input" type="text" name="lastname" placeholder="Ваша фамилия" required>
            <input class="modal__input" type="email" name="email" placeholder="E-mail" required>
            <input class="modal__input" type="tel" name="phone" placeholder="Телефон" required>
            <button class="modal__btn btn-tu btn" type="submit">
                <span>Связаться с нами</span>
                <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 6.75L16.75 6.75M16.75 6.75L10.75 12.75M16.75 6.75L10.75 0.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </button>
        </form>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
