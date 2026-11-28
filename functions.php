<?php
function theme_enqueue_vite_assets() {
    $dev_server  = 'http://localhost:5173';
    $entry_point = 'src/js/scripts.js';
    $is_dev      = false;

    $handle = @fsockopen('localhost', 5173, $errno, $errstr, 0.1);
    if ($handle) {
        $is_dev = true;
        fclose($handle);
    }

    if ($is_dev) {
        wp_enqueue_script('vite-client', $dev_server . '/@vite/client', [], null, true);
        wp_enqueue_script('theme-main', $dev_server . '/' . $entry_point, [], null, true);
    } else {
        $manifest_path = get_template_directory() . '/dist/.vite/manifest.json';
        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            $entry    = $manifest[$entry_point] ?? null;
            if ($entry) {
                if (!empty($entry['file'])) {
                    wp_enqueue_script(
                        'theme-main',
                        get_template_directory_uri() . '/dist/' . $entry['file'],
                        [],
                        null,
                        true
                    );
                }
                if (!empty($entry['css'])) {
                    foreach ($entry['css'] as $index => $css_file) {
                        wp_enqueue_style(
                            'theme-style-' . $index,
                            get_template_directory_uri() . '/dist/' . $css_file,
                            [],
                            null
                        );
                    }
                }
            }
        }
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_vite_assets');

add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if (in_array($handle, ['vite-client', 'theme-main'], true)) {
        return '<script type="module" src="' . esc_url($src) . '"></script>';
    }
    return $tag;
}, 10, 3);

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 72,
        'width'       => 72,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'header_menu'     => 'Главное меню в шапке',
        'footer_nav'      => 'Меню навигации в футере',
        'footer_services' => 'Меню услуг в футере',
    ]);
});

// Настройки шапки и футера в Внешний вид -> Настроить (Customizer)
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('mindcare_header_footer', [
        'title'    => 'Шапка и футер клиники',
        'priority' => 30,
    ]);

    $settings = [
        'mindcare_brand_name' => [
            'default' => 'MindCare Clinic',
            'label'   => 'Название клиники (рядом с логотипом и в копирайте)',
            'type'    => 'text',
        ],
        'mindcare_header_btn_text' => [
            'default' => 'Записаться на приём',
            'label'   => 'Текст кнопки записи в шапке',
            'type'    => 'text',
        ],
        'mindcare_footer_desc' => [
            'default' => 'Бережная психиатрическая и психологическая помощь для душевного равновесия и счастливой жизни.',
            'label'   => 'Описание под логотипом в футере',
            'type'    => 'textarea',
        ],
        'mindcare_footer_col1_title' => [
            'default' => 'Навигация',
            'label'   => 'Заголовок 1-й колонки футера',
            'type'    => 'text',
        ],
        'mindcare_footer_col2_title' => [
            'default' => 'Услуги',
            'label'   => 'Заголовок 2-й колонки футера',
            'type'    => 'text',
        ],
        'mindcare_footer_col3_title' => [
            'default' => 'Контакты',
            'label'   => 'Заголовок 3-й колонки футера',
            'type'    => 'text',
        ],
    ];

    foreach ($settings as $id => $cfg) {
        $wp_customize->add_setting($id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => $cfg['type'] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field',
        ]);

        $wp_customize->add_control($id, [
            'label'   => $cfg['label'],
            'section' => 'mindcare_header_footer',
            'type'    => $cfg['type'],
        ]);
    }
});


// Добавляем БЭМ-классы к пунктам <li> меню WordPress
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    if (!empty($args->li_class)) {
        $classes[] = $args->li_class;
    }
    return $classes;
}, 10, 3);

// Добавляем БЭМ-классы к ссылкам <a> меню WordPress
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if (!empty($args->a_class)) {
        $atts['class'] = trim(($atts['class'] ?? '') . ' ' . $args->a_class);
    }
    return $atts;
}, 10, 3);

add_action('wp_ajax_mindcare_submit_form', 'mindcare_handle_form_submission');
add_action('wp_ajax_nopriv_mindcare_submit_form', 'mindcare_handle_form_submission');

// Гарантированно передаём настройки AJAX в <head> до загрузки ES-модулей Vite
add_action('wp_head', function () {
    $data = [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mindcare_form_nonce'),
    ];
    echo '<script>window.mindcareAjax = ' . wp_json_encode($data) . ';</script>' . "\n";
}, 1);

// Единый AJAX-обработчик для форм сайта
function mindcare_handle_form_submission() {
    if (!check_ajax_referer('mindcare_form_nonce', 'nonce', false)) {
        wp_send_json_error(['message' => 'Ошибка безопасности (обновите страницу и попробуйте снова).']);
    }

    $form_type = sanitize_text_field($_POST['form_type'] ?? 'contact');
    $phone     = sanitize_text_field($_POST['phone'] ?? '');

    if (empty($phone)) {
        wp_send_json_error(['message' => 'Пожалуйста, укажите номер телефона.']);
    }

    $to        = get_option('admin_email');
    $site_host = wp_parse_url(home_url(), PHP_URL_HOST) ?: 'localhost.local';
    // Явный From: нужен, чтобы локальный sendmail / Mailpit не отклонял письмо
    $headers   = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: MindCare Clinic <noreply@' . $site_host . '>',
    ];

    $services_map = [
        'diagnostics' => 'Психиатрическая диагностика',
        'therapy'     => 'Индивидуальная или семейная терапия',
        'group'       => 'Групповая терапия',
        'crisis'      => 'Кризисная помощь',
    ];

    if ($form_type === 'appointment') {
        $name         = sanitize_text_field($_POST['name'] ?? '');
        $date         = sanitize_text_field($_POST['date'] ?? '');
        $service_key  = sanitize_text_field($_POST['service'] ?? '');
        $service_name = $services_map[$service_key] ?? $service_key;
        $comment      = sanitize_textarea_field($_POST['comment'] ?? '');

        $subject = 'Новая запись на консультацию — MindCare Clinic';
        $body    = "Поступила заявка на запись из модального окна:\n\n"
            . "Имя: {$name}\n"
            . "Телефон: {$phone}\n"
            . "Желаемая дата: " . ($date ?: 'Не указана') . "\n"
            . "Направление: {$service_name}\n"
            . "Комментарий: " . ($comment ?: 'Нет') . "\n";
    } else {
        $first_name = sanitize_text_field($_POST['first_name'] ?? '');
        $last_name  = sanitize_text_field($_POST['last_name'] ?? '');
        $email      = sanitize_email($_POST['email'] ?? '');
        $message    = sanitize_textarea_field($_POST['message'] ?? '');

        if ($email && is_email($email)) {
            $headers[] = "Reply-To: {$first_name} {$last_name} <{$email}>";
        }

        $subject = 'Новое сообщение с сайта — MindCare Clinic';
        $body    = "Поступило обращение из формы контактов:\n\n"
            . "Имя: {$first_name} {$last_name}\n"
            . "Email: {$email}\n"
            . "Телефон: {$phone}\n"
            . "Сообщение:\n{$message}\n";
    }

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success([
            'message' => $form_type === 'appointment'
                ? 'Заявка принята! Администратор свяжется с вами для подтверждения времени.'
                : 'Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.',
        ]);
    } else {
        wp_send_json_error([
            'message' => 'Не удалось отправить сообщение (ошибка wp_mail). Проверьте настройки почты.',
        ]);
    }
}
add_action('wp_ajax_mindcare_submit_form', 'mindcare_handle_form_submission');
add_action('wp_ajax_nopriv_mindcare_submit_form', 'mindcare_handle_form_submission');

// Безопасный хелпер получения поля ACF с резервным значением
function mindcare_field($field_name, $default = '', $post_id = false) {
    if (function_exists('get_field')) {
        $value = get_field($field_name, $post_id);
        if ($value !== null && $value !== '' && $value !== false) {
            return $value;
        }
    }
    return $default;
}

// Регистрация группы полей ACF для главной страницы
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $fields = [
        // Вкладка 1: Первый экран (Hero)
        ['key' => 'field_tab_hero', 'label' => 'Первый экран', 'type' => 'tab'],
        ['key' => 'field_hero_title', 'label' => 'Заголовок H1', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Ваше ментальное здоровье имеет значение'],
        ['key' => 'field_hero_description', 'label' => 'Описание', 'name' => 'hero_description', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Профессиональная психиатрическая и психологическая помощь в безопасной, доброжелательной атмосфере. Мы здесь, чтобы поддержать вас на пути к внутреннему равновесию.'],
        ['key' => 'field_hero_btn_primary', 'label' => 'Текст основной кнопки', 'name' => 'hero_btn_primary', 'type' => 'text', 'default_value' => 'Записаться на консультацию'],
        ['key' => 'field_hero_btn_secondary', 'label' => 'Текст второй кнопки', 'name' => 'hero_btn_secondary', 'type' => 'text', 'default_value' => 'Узнать больше'],
        ['key' => 'field_hero_feature_1', 'label' => 'Преимущество 1', 'name' => 'hero_feature_1', 'type' => 'text', 'default_value' => 'Лицензированные специалисты'],
        ['key' => 'field_hero_feature_2', 'label' => 'Преимущество 2', 'name' => 'hero_feature_2', 'type' => 'text', 'default_value' => 'Полная конфиденциальность'],
        ['key' => 'field_hero_image', 'label' => 'Фото на первом экране', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'array'],
        ['key' => 'field_hero_badge_title', 'label' => 'Бейдж — заголовок', 'name' => 'hero_badge_title', 'type' => 'text', 'default_value' => 'Более 15 лет опыта'],
        ['key' => 'field_hero_badge_subtitle', 'label' => 'Бейдж — подзаголовок', 'name' => 'hero_badge_subtitle', 'type' => 'text', 'default_value' => 'Нам доверяют 10 000+ пациентов'],

        // Вкладка 2: Преимущества
        ['key' => 'field_tab_benefits', 'label' => 'Преимущества', 'type' => 'tab'],
        ['key' => 'field_benefits_title', 'label' => 'Заголовок секции', 'name' => 'benefits_title', 'type' => 'text', 'default_value' => 'Почему выбирают нашу клинику'],
        ['key' => 'field_benefits_subtitle', 'label' => 'Подзаголовок секции', 'name' => 'benefits_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Мы оказываем комплексную помощь в сфере ментального здоровья с индивидуальным подходом к каждому пациенту'],
        ['key' => 'field_benefit_1_title', 'label' => 'Карточка 1 — заголовок', 'name' => 'benefit_1_title', 'type' => 'text', 'default_value' => 'Опытные специалисты'],
        ['key' => 'field_benefit_1_text', 'label' => 'Карточка 1 — текст', 'name' => 'benefit_1_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Наша команда лицензированных психиатров и психотерапевтов обладает многолетним опытом для вашей эффективной поддержки.'],
        ['key' => 'field_benefit_2_title', 'label' => 'Карточка 2 — заголовок', 'name' => 'benefit_2_title', 'type' => 'text', 'default_value' => 'Гибкое расписание'],
        ['key' => 'field_benefit_2_text', 'label' => 'Карточка 2 — текст', 'name' => 'benefit_2_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Записывайтесь на приём в удобное для вас время, включая вечерние часы и выходные дни.'],
        ['key' => 'field_benefit_3_title', 'label' => 'Карточка 3 — заголовок', 'name' => 'benefit_3_title', 'type' => 'text', 'default_value' => 'Безопасно и конфиденциально'],
        ['key' => 'field_benefit_3_text', 'label' => 'Карточка 3 — текст', 'name' => 'benefit_3_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Ваша приватность — наш главный приоритет. Все консультации проходят строго конфиденциально и безопасно.'],

        // Вкладка 3: О клинике
        ['key' => 'field_tab_about', 'label' => 'О клинике', 'type' => 'tab'],
        ['key' => 'field_about_title', 'label' => 'Заголовок', 'name' => 'about_title', 'type' => 'text', 'default_value' => 'О клинике MindCare Clinic'],
        ['key' => 'field_about_text_1', 'label' => 'Первый абзац', 'name' => 'about_text_1', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Основанная в 2008 году, клиника MindCare Clinic занимает передовые позиции в области психиатрической и психологической помощи, предлагая пациентам бережное лечение, основанное на принципах доказательной медицины.'],
        ['key' => 'field_about_text_2', 'label' => 'Второй абзац', 'name' => 'about_text_2', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Наша мультидисциплинарная команда специализируется на терапии депрессии, тревожных расстройств, ПТСР, биполярного расстройства и других состояний. Мы придерживаемся комплексного подхода, сочетая медикаментозную поддержку, психотерапию и бережную коррекцию образа жизни.'],
        ['key' => 'field_about_image', 'label' => 'Фото секции О клинике', 'name' => 'about_image', 'type' => 'image', 'return_format' => 'array'],
        ['key' => 'field_stat_1_val', 'label' => 'Цифра 1', 'name' => 'stat_1_val', 'type' => 'text', 'default_value' => '10 000+'],
        ['key' => 'field_stat_1_lbl', 'label' => 'Подпись 1', 'name' => 'stat_1_lbl', 'type' => 'text', 'default_value' => 'Пациентов получили помощь'],
        ['key' => 'field_stat_2_val', 'label' => 'Цифра 2', 'name' => 'stat_2_val', 'type' => 'text', 'default_value' => '15+'],
        ['key' => 'field_stat_2_lbl', 'label' => 'Подпись 2', 'name' => 'stat_2_lbl', 'type' => 'text', 'default_value' => 'Лет успешной работы'],
        ['key' => 'field_stat_3_val', 'label' => 'Цифра 3', 'name' => 'stat_3_val', 'type' => 'text', 'default_value' => '25+'],
        ['key' => 'field_stat_3_lbl', 'label' => 'Подпись 3', 'name' => 'stat_3_lbl', 'type' => 'text', 'default_value' => 'Опытных специалистов'],
        ['key' => 'field_stat_4_val', 'label' => 'Цифра 4', 'name' => 'stat_4_val', 'type' => 'text', 'default_value' => '98%'],
        ['key' => 'field_stat_4_lbl', 'label' => 'Подпись 4', 'name' => 'stat_4_lbl', 'type' => 'text', 'default_value' => 'Довольных пациентов'],

        // Вкладка 4: Услуги
        ['key' => 'field_tab_services', 'label' => 'Услуги', 'type' => 'tab'],
        ['key' => 'field_services_title', 'label' => 'Заголовок секции', 'name' => 'services_title', 'type' => 'text', 'default_value' => 'Наши услуги'],
        ['key' => 'field_services_subtitle', 'label' => 'Подзаголовок секции', 'name' => 'services_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Комплексная помощь в сфере ментального здоровья, адаптированная под ваши задачи'],
        ['key' => 'field_service_1_title', 'label' => 'Услуга 1 — название', 'name' => 'service_1_title', 'type' => 'text', 'default_value' => 'Психиатрическая диагностика'],
        ['key' => 'field_service_1_text', 'label' => 'Услуга 1 — описание', 'name' => 'service_1_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Комплексная оценка состояния для постановки точного диагноза и составления индивидуального плана лечения.'],
        ['key' => 'field_service_1_bg', 'label' => 'Услуга 1 — фон шапки', 'name' => 'service_1_bg', 'type' => 'image', 'return_format' => 'url'],
        ['key' => 'field_service_2_title', 'label' => 'Услуга 2 — название', 'name' => 'service_2_title', 'type' => 'text', 'default_value' => 'Терапия и консультирование'],
        ['key' => 'field_service_2_text', 'label' => 'Услуга 2 — описание', 'name' => 'service_2_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Индивидуальная, парная и семейная психотерапия с использованием научно обоснованных подходов.'],
        ['key' => 'field_service_2_bg', 'label' => 'Услуга 2 — фон шапки', 'name' => 'service_2_bg', 'type' => 'image', 'return_format' => 'url'],
        ['key' => 'field_service_3_title', 'label' => 'Услуга 3 — название', 'name' => 'service_3_title', 'type' => 'text', 'default_value' => 'Групповая терапия'],
        ['key' => 'field_service_3_text', 'label' => 'Услуга 3 — описание', 'name' => 'service_3_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Поддерживающие групповые сессии для обмена опытом, взаимной поддержки и совместного восстановления.'],
        ['key' => 'field_service_3_bg', 'label' => 'Услуга 3 — фон шапки', 'name' => 'service_3_bg', 'type' => 'image', 'return_format' => 'url'],
        ['key' => 'field_service_4_title', 'label' => 'Услуга 4 — название', 'name' => 'service_4_title', 'type' => 'text', 'default_value' => 'Кризисная помощь'],
        ['key' => 'field_service_4_text', 'label' => 'Услуга 4 — описание', 'name' => 'service_4_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Оперативная поддержка и профессиональное вмешательство в острых и кризисных эмоциональных состояниях.'],
        ['key' => 'field_service_4_bg', 'label' => 'Услуга 4 — фон шапки', 'name' => 'service_4_bg', 'type' => 'image', 'return_format' => 'url'],

        // Вкладка 5: Отзывы
        // ['key' => 'field_tab_testimonials', 'label' => 'Отзывы', 'type' => 'tab'],
        // ['key' => 'field_testimonials_title', 'label' => 'Заголовок секции', 'name' => 'testimonials_title', 'type' => 'text', 'default_value' => 'Отзывы наших пациентов'],
        // ['key' => 'field_testimonials_subtitle', 'label' => 'Подзаголовок секции', 'name' => 'testimonials_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Реальные истории людей, которым мы помогли на пути к гармоничному ментальному здоровью'],
        // ['key' => 'field_review_1_initials', 'label' => 'Отзыв 1 — инициалы', 'name' => 'review_1_initials', 'type' => 'text', 'default_value' => 'АС'],
        // ['key' => 'field_review_1_text', 'label' => 'Отзыв 1 — текст', 'name' => 'review_1_text', 'type' => 'textarea', 'rows' => 3, 'default_value' => '«Помощь, которую я получила в клинике MindCare Clinic, изменила мою жизнь. Специалисты невероятно чуткие, тактичные и по-настоящему заботятся о вашем состоянии. Я наконец-то снова чувствую себя собой».'],
        // ['key' => 'field_review_1_name', 'label' => 'Отзыв 1 — имя', 'name' => 'review_1_name', 'type' => 'text', 'default_value' => 'Анна Смирнова'],
        // ['key' => 'field_review_1_meta', 'label' => 'Отзыв 1 — подпись', 'name' => 'review_1_meta', 'type' => 'text', 'default_value' => 'Пациент клиники с 2022 года'],
        // ['key' => 'field_review_2_initials', 'label' => 'Отзыв 2 — инициалы', 'name' => 'review_2_initials', 'type' => 'text', 'default_value' => 'МК'],
        // ['key' => 'field_review_2_text', 'label' => 'Отзыв 2 — текст', 'name' => 'review_2_text', 'type' => 'textarea', 'rows' => 3, 'default_value' => '«Долго не решался обратиться к психотерапевту, но уже после первой встречи почувствовал облегчение. Грамотный подбор терапии и поддержка помогли мне справиться с тревогой и вернуть уверенность».'],
        // ['key' => 'field_review_2_name', 'label' => 'Отзыв 2 — имя', 'name' => 'review_2_name', 'type' => 'text', 'default_value' => 'Михаил Ковалёв'],
        // ['key' => 'field_review_2_meta', 'label' => 'Отзыв 2 — подпись', 'name' => 'review_2_meta', 'type' => 'text', 'default_value' => 'Пациент клиники с 2023 года'],
        // ['key' => 'field_review_3_initials', 'label' => 'Отзыв 3 — инициалы', 'name' => 'review_3_initials', 'type' => 'text', 'default_value' => 'ЕВ'],
        // ['key' => 'field_review_3_text', 'label' => 'Отзыв 3 — текст', 'name' => 'review_3_text', 'type' => 'textarea', 'rows' => 3, 'default_value' => '«Очень спокойная, безопасная атмосфера и внимательное отношение без осуждения. Удобно, что можно выбрать вечернее время приёма после работы. Искренне благодарна команде клиники».'],
        // ['key' => 'field_review_3_name', 'label' => 'Отзыв 3 — имя', 'name' => 'review_3_name', 'type' => 'text', 'default_value' => 'Елена Волкова'],
        // ['key' => 'field_review_3_meta', 'label' => 'Отзыв 3 — подпись', 'name' => 'review_3_meta', 'type' => 'text', 'default_value' => 'Пациент клиники с 2024 года'],
        // Вкладка 6: Контакты
        ['key' => 'field_tab_contact', 'label' => 'Контакты', 'type' => 'tab'],
        ['key' => 'field_contact_title', 'label' => 'Заголовок секции', 'name' => 'contact_title', 'type' => 'text', 'default_value' => 'Свяжитесь с нами'],
        ['key' => 'field_contact_subtitle', 'label' => 'Подзаголовок секции', 'name' => 'contact_subtitle', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Готовы сделать первый шаг? Напишите или позвоните нам — мы поможем подобрать специалиста и удобное время приёма.'],
        ['key' => 'field_contact_phone_display', 'label' => 'Телефон (отображаемый)', 'name' => 'contact_phone_display', 'type' => 'text', 'default_value' => '+7 (495) 123-45-67'],
        ['key' => 'field_contact_phone_link', 'label' => 'Телефон (для ссылки tel:)', 'name' => 'contact_phone_link', 'type' => 'text', 'default_value' => '+74951234567'],
        ['key' => 'field_contact_hours', 'label' => 'Режим работы', 'name' => 'contact_hours', 'type' => 'text', 'default_value' => 'Пн–Пт: 8:00 – 20:00'],
        ['key' => 'field_contact_email', 'label' => 'Электронная почта', 'name' => 'contact_email', 'type' => 'text', 'default_value' => 'contact@mindcareclinic.ru'],
        ['key' => 'field_contact_email_note', 'label' => 'Подпись под почтой', 'name' => 'contact_email_note', 'type' => 'text', 'default_value' => 'Отвечаем в течение 24 часов'],
        ['key' => 'field_contact_address', 'label' => 'Адрес клиники', 'name' => 'contact_address', 'type' => 'text', 'default_value' => 'ул. Здоровья, д. 123, Москва, 101000'],
        ['key' => 'field_contact_image', 'label' => 'Фото в блоке контактов', 'name' => 'contact_image', 'type' => 'image', 'return_format' => 'array'],
    ];
    acf_add_local_field_group([
        'key'      => 'group_mindcare_front_page',
        'title'    => 'Контент главной страницы MindCare Clinic',
        'fields'   => $fields,
        'location' => [
            [
                [
                    'param'    => 'page_type',
                    'operator' => '==',
                    'value'    => 'front_page',
                ],
            ],
        ],
    ]);
});

// Регистрация раздела «Отзывы» в админке WordPress
add_action('init', function () {
    register_post_type('testimonial', [
        'labels' => [
            'name'               => 'Отзывы',
            'singular_name'     => 'Отзыв',
            'add_new'           => 'Добавить отзыв',
            'add_new_item'      => 'Добавить новый отзыв',
            'edit_item'         => 'Редактировать отзыв',
            'new_item'          => 'Новый отзыв',
            'view_item'         => 'Посмотреть отзыв',
            'search_items'      => 'Найти отзыв',
            'not_found'         => 'Отзывов пока нет',
            'not_found_in_trash' => 'В корзине отзывов нет',
            'menu_name'         => 'Отзывы',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_position' => 25,
        'menu_icon'     => 'dashicons-format-quote',
        'supports'      => ['title', 'editor', 'page-attributes'],
    ]);
});

// Поля ACF для каждого отзыва в разделе «Отзывы»
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_mindcare_testimonial_item',
        'title'    => 'Данные пациента',
        'fields'   => [
            [
                'key'          => 'field_testimonial_initials',
                'label'        => 'Инициалы в кружке (2 буквы)',
                'name'         => 'testimonial_initials',
                'type'         => 'text',
                'maxlength'    => 3,
                'placeholder'  => 'Например: АС',
                'instructions' => 'Если оставить пустым, подставятся автоматически из имени в заголовке.',
            ],
            [
                'key'         => 'field_testimonial_meta',
                'label'       => 'Подпись под именем',
                'name'        => 'testimonial_meta',
                'type'        => 'text',
                'placeholder' => 'Например: Пациент клиники с 2024 года',
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'testimonial',
                ],
            ],
        ],
    ]);
});
