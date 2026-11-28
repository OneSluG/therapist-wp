<?php
get_header();

$theme_uri  = get_template_directory_uri();
$hero_img   = mindcare_field('hero_image');
$about_img  = mindcare_field('about_image');
?>

<main>
   <section class="hero" id="hero">
      <div class="container hero__inner">
         <div class="hero__content">
            <h1 class="hero__title"><?php echo esc_html(mindcare_field('hero_title', 'Ваше ментальное здоровье имеет значение')); ?></h1>
            <p class="hero__description">
               <?php echo esc_html(mindcare_field('hero_description', 'Профессиональная психиатрическая и психологическая помощь в безопасной, доброжелательной атмосфере. Мы здесь, чтобы поддержать вас на пути к внутреннему равновесию.')); ?>
            </p>

            <div class="hero__actions">
               <button
                  class="button button--primary"
                  type="button"
                  data-modal-open="appointment-modal">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-calendar"></use>
                  </svg>
                  <span><?php echo esc_html(mindcare_field('hero_btn_primary', 'Записаться на консультацию')); ?></span>
               </button>
               <a class="button button--outline" href="#about">
                  <?php echo esc_html(mindcare_field('hero_btn_secondary', 'Узнать больше')); ?>
               </a>
            </div>

            <ul class="hero__features">
               <li class="hero__feature-item">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-check-circle"></use>
                  </svg>
                  <span><?php echo esc_html(mindcare_field('hero_feature_1', 'Лицензированные специалисты')); ?></span>
               </li>
               <li class="hero__feature-item">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-check-circle"></use>
                  </svg>
                  <span><?php echo esc_html(mindcare_field('hero_feature_2', 'Полная конфиденциальность')); ?></span>
               </li>
            </ul>
         </div>

         <div class="hero__media">
            <div class="hero__image-wrapper">
               <img
                  class="hero__image"
                  src="<?php echo esc_url($hero_img['url'] ?? ($theme_uri . '/src/assets/img/hero-img1.webp')); ?>"
                  alt="<?php echo esc_attr($hero_img['alt'] ?? 'Специалист клиники MindCare Clinic'); ?>"
                  width="520"
                  height="520"
                  fetchpriority="high" />
            </div>

            <div class="hero__badge">
               <span class="hero__badge-icon">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-award"></use>
                  </svg>
               </span>
               <div class="hero__badge-text">
                  <strong class="hero__badge-title"><?php echo esc_html(mindcare_field('hero_badge_title', 'Более 15 лет опыта')); ?></strong>
                  <span class="hero__badge-subtitle"><?php echo esc_html(mindcare_field('hero_badge_subtitle', 'Нам доверяют 10 000+ пациентов')); ?></span>
               </div>
            </div>
         </div>
      </div>
   </section>

   <section class="benefits">
      <div class="container">
         <header class="benefits__header">
            <h2 class="benefits__title"><?php echo esc_html(mindcare_field('benefits_title', 'Почему выбирают нашу клинику')); ?></h2>
            <p class="benefits__subtitle">
               <?php echo esc_html(mindcare_field('benefits_subtitle', 'Мы оказываем комплексную помощь в сфере ментального здоровья с индивидуальным подходом к каждому пациенту')); ?>
            </p>
         </header>

         <ul class="benefits__list">
            <li class="benefits__item">
               <div class="benefits__icon-wrapper">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-user-check"></use>
                  </svg>
               </div>
               <h3 class="benefits__item-title"><?php echo esc_html(mindcare_field('benefit_1_title', 'Опытные специалисты')); ?></h3>
               <p class="benefits__item-text">
                  <?php echo esc_html(mindcare_field('benefit_1_text', 'Наша команда лицензированных психиатров и психотерапевтов обладает многолетним опытом для вашей эффективной поддержки.')); ?>
               </p>
            </li>

            <li class="benefits__item">
               <div class="benefits__icon-wrapper">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-clock"></use>
                  </svg>
               </div>
               <h3 class="benefits__item-title"><?php echo esc_html(mindcare_field('benefit_2_title', 'Гибкое расписание')); ?></h3>
               <p class="benefits__item-text">
                  <?php echo esc_html(mindcare_field('benefit_2_text', 'Записывайтесь на приём в удобное для вас время, включая вечерние часы и выходные дни.')); ?>
               </p>
            </li>

            <li class="benefits__item">
               <div class="benefits__icon-wrapper">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-shield"></use>
                  </svg>
               </div>
               <h3 class="benefits__item-title"><?php echo esc_html(mindcare_field('benefit_3_title', 'Безопасно и конфиденциально')); ?></h3>
               <p class="benefits__item-text">
                  <?php echo esc_html(mindcare_field('benefit_3_text', 'Ваша приватность — наш главный приоритет. Все консультации проходят строго конфиденциально и безопасно.')); ?>
               </p>
            </li>
         </ul>
      </div>
   </section>

   <section class="about" id="about">
      <div class="container about__inner">
         <div class="about__media">
            <div class="about__image-wrapper">
               <img
                  class="about__image"
                  src="<?php echo esc_url($about_img['url'] ?? ($theme_uri . '/src/assets/img/about-img1.webp')); ?>"
                  alt="<?php echo esc_attr($about_img['alt'] ?? 'Консультация психотерапевта в MindCare Clinic'); ?>"
                  width="540"
                  height="405"
                  loading="lazy" />
            </div>
         </div>

         <div class="about__content">
            <h2 class="about__title"><?php echo esc_html(mindcare_field('about_title', 'О клинике MindCare Clinic')); ?></h2>

            <div class="about__text">
               <p><?php echo esc_html(mindcare_field('about_text_1', 'Основанная в 2008 году, клиника MindCare Clinic занимает передовые позиции в области психиатрической и психологической помощи, предлагая пациентам бережное лечение, основанное на принципах доказательной медицины.')); ?></p>
               <p><?php echo esc_html(mindcare_field('about_text_2', 'Наша мультидисциплинарная команда специализируется на терапии депрессии, тревожных расстройств, ПТСР, биполярного расстройства и других состояний. Мы придерживаемся комплексного подхода, сочетая медикаментозную поддержку, психотерапию и бережную коррекцию образа жизни.')); ?></p>
            </div>

            <?php
            $stats_defaults = [
               1 => ['val' => '10 000+', 'lbl' => 'Пациентов получили помощь'],
               2 => ['val' => '15+', 'lbl' => 'Лет успешной работы'],
               3 => ['val' => '25+', 'lbl' => 'Опытных специалистов'],
               4 => ['val' => '98%', 'lbl' => 'Довольных пациентов'],
            ];
            ?>
            <dl class="about__stats">
               <?php foreach ($stats_defaults as $i => $stat) : ?>
                  <div class="about__stat-item">
                     <dt class="about__stat-value"><?php echo esc_html(mindcare_field("stat_{$i}_val", $stat['val'])); ?></dt>
                     <dd class="about__stat-label"><?php echo esc_html(mindcare_field("stat_{$i}_lbl", $stat['lbl'])); ?></dd>
                  </div>
               <?php endforeach; ?>
            </dl>

         </div>
      </div>
   </section>

   <section class="services" id="services">
      <div class="container">
         <header class="services__header">
            <h2 class="services__title"><?php echo esc_html(mindcare_field('services_title', 'Наши услуги')); ?></h2>
            <p class="services__subtitle">
               <?php echo esc_html(mindcare_field('services_subtitle', 'Комплексная помощь в сфере ментального здоровья, адаптированная под ваши задачи')); ?>
            </p>
         </header>

         <?php
         $services_config = [
            1 => ['mod' => 'diagnostics', 'icon' => 'brain', 'title' => 'Психиатрическая диагностика', 'text' => 'Комплексная оценка состояния для постановки точного диагноза и составления индивидуального плана лечения.'],
            2 => ['mod' => 'therapy', 'icon' => 'heart', 'title' => 'Терапия и консультирование', 'text' => 'Индивидуальная, парная и семейная психотерапия с использованием научно обоснованных подходов.'],
            3 => ['mod' => 'group', 'icon' => 'users', 'title' => 'Групповая терапия', 'text' => 'Поддерживающие групповые сессии для обмена опытом, взаимной поддержки и совместного восстановления.'],
            4 => ['mod' => 'crisis', 'icon' => 'shield', 'title' => 'Кризисная помощь', 'text' => 'Оперативная поддержка и профессиональное вмешательство в острых и кризисных эмоциональных состояниях.'],
         ];
         ?>

         <ul class="services__list">
            <?php foreach ($services_config as $idx => $srv) :
               $custom_bg = mindcare_field("service_{$idx}_bg");
               $bg_style  = $custom_bg ? ' style="background-image: var(--card-overlay), url(' . esc_url($custom_bg) . ');"' : '';
            ?>
               <li class="services__item">
                  <article class="services__card">
                     <div class="services__card-top services__card-top--<?php echo esc_attr($srv['mod']); ?>" <?php echo $bg_style; ?>>
                        <span class="services__icon-wrapper">
                           <svg class="icon" aria-hidden="true">
                              <use href="#icon-<?php echo esc_attr($srv['icon']); ?>"></use>
                           </svg>
                        </span>
                        <h3 class="services__card-title"><?php echo esc_html(mindcare_field("service_{$idx}_title", $srv['title'])); ?></h3>
                     </div>
                     <div class="services__card-body">
                        <p class="services__card-text">
                           <?php echo esc_html(mindcare_field("service_{$idx}_text", $srv['text'])); ?>
                        </p>
                     </div>
                  </article>
               </li>
            <?php endforeach; ?>
         </ul>
      </div>
   </section>

   <section class="testimonials" id="testimonials">
      <div class="container">
         <header class="testimonials__header">
            <h2 class="testimonials__title"><?php echo esc_html(mindcare_field('testimonials_title', 'Отзывы наших пациентов')); ?></h2>
            <p class="testimonials__subtitle">
               <?php echo esc_html(mindcare_field('testimonials_subtitle', 'Реальные истории людей, которым мы помогли на пути к гармоничному ментальному здоровью')); ?>
            </p>
         </header>

         <?php
         $testimonials_query = new WP_Query([
            'post_type'      => 'testimonial',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
         ]);

         $slides = [];

         if ($testimonials_query->have_posts()) {
            while ($testimonials_query->have_posts()) {
               $testimonials_query->the_post();
               $author_name = get_the_title();
               $initials    = mindcare_field('testimonial_initials', '', get_the_ID());

               // Если инициалы не заполнены вручную — генерируем первые буквы имени и фамилии
               if (!$initials && $author_name) {
                  $parts    = preg_split('/\s+/u', trim($author_name));
                  $initials = mb_strtoupper(
                     mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1)
                  );
               }

               $slides[] = [
                  'initials' => $initials ?: 'П',
                  'text'     => wp_strip_all_tags(get_the_content()),
                  'name'     => $author_name,
                  'meta'     => mindcare_field('testimonial_meta', 'Пациент клиники', get_the_ID()),
               ];
            }
            wp_reset_postdata();
         } else {
            // Резервные отзывы по умолчанию (пока раздел «Отзывы» в админке пуст)
            $slides = [
               [
                  'initials' => 'АС',
                  'text'     => '«Помощь, которую я получила в клинике MindCare Clinic, изменила мою жизнь. Специалисты невероятно чуткие, тактичные и по-настоящему заботятся о вашем состоянии. Я наконец-то снова чувствую себя собой».',
                  'name'     => 'Анна Смирнова',
                  'meta'     => 'Пациент клиники с 2022 года',
               ],
               [
                  'initials' => 'МК',
                  'text'     => '«Долго не решался обратиться к психотерапевту, но уже после первой встречи почувствовал облегчение. Грамотный подбор терапии и поддержка помогли мне справиться с тревогой и вернуть уверенность».',
                  'name'     => 'Михаил Ковалёв',
                  'meta'     => 'Пациент клиники с 2023 года',
               ],
               [
                  'initials' => 'ЕВ',
                  'text'     => '«Очень спокойная, безопасная атмосфера и внимательное отношение без осуждения. Удобно, что можно выбрать вечернее время приёма после работы. Искренне благодарна команде клиники».',
                  'name'     => 'Елена Волкова',
                  'meta'     => 'Пациент клиники с 2024 года',
               ],
            ];
         }
         ?>

         <div class="testimonials__slider" data-testimonials-slider>
            <div class="testimonials__viewport">
               <div class="testimonials__track" data-testimonials-track>
                  <?php foreach ($slides as $rev) : ?>
                     <article class="testimonials__slide" data-testimonials-slide>
                        <div class="testimonials__avatar" aria-hidden="true"><?php echo esc_html($rev['initials']); ?></div>
                        <blockquote class="testimonials__quote">
                           <?php echo esc_html($rev['text']); ?>
                        </blockquote>
                        <div class="testimonials__author">
                           <cite class="testimonials__author-name"><?php echo esc_html($rev['name']); ?></cite>
                           <span class="testimonials__author-meta"><?php echo esc_html($rev['meta']); ?></span>
                        </div>
                     </article>
                  <?php endforeach; ?>
               </div>
            </div>

            <div class="testimonials__controls">
               <button
                  class="testimonials__arrow testimonials__arrow--prev"
                  type="button"
                  data-testimonials-prev
                  aria-label="Предыдущий отзыв">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-arrow-right"></use>
                  </svg>
               </button>

               <span class="testimonials__counter" data-testimonials-counter aria-live="polite">
                  1 / <?php echo count($slides); ?>
               </span>

               <button
                  class="testimonials__arrow testimonials__arrow--next"
                  type="button"
                  data-testimonials-next
                  aria-label="Следующий отзыв">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-arrow-right"></use>
                  </svg>
               </button>
            </div>
         </div>

      </div>
   </section>

   <?php
   $contact_img   = mindcare_field('contact_image');
   $phone_display = mindcare_field('contact_phone_display', '+7 (495) 123-45-67');
   $phone_link    = mindcare_field('contact_phone_link', '+74951234567');
   $contact_email = mindcare_field('contact_email', 'contact@mindcareclinic.ru');
   ?>

   <section class="contact" id="contact">
      <div class="container contact__inner" id="appointment">
         <div class="contact__info">
            <h2 class="contact__title"><?php echo esc_html(mindcare_field('contact_title', 'Свяжитесь с нами')); ?></h2>
            <p class="contact__subtitle">
               <?php echo esc_html(mindcare_field('contact_subtitle', 'Готовы сделать первый шаг? Напишите или позвоните нам — мы поможем подобрать специалиста и удобное время приёма.')); ?>
            </p>

            <ul class="contact__list">
               <li class="contact__item">
                  <span class="contact__icon-wrapper">
                     <svg class="icon" aria-hidden="true">
                        <use href="#icon-phone"></use>
                     </svg>
                  </span>
                  <div class="contact__item-content">
                     <strong class="contact__item-label">Телефон</strong>
                     <a class="contact__item-value" href="tel:<?php echo esc_attr($phone_link); ?>">
                        <?php echo esc_html($phone_display); ?>
                     </a>
                     <span class="contact__item-note"><?php echo esc_html(mindcare_field('contact_hours', 'Пн–Пт: 8:00 – 20:00')); ?></span>
                  </div>
               </li>

               <li class="contact__item">
                  <span class="contact__icon-wrapper">
                     <svg class="icon" aria-hidden="true">
                        <use href="#icon-mail"></use>
                     </svg>
                  </span>
                  <div class="contact__item-content">
                     <strong class="contact__item-label">Электронная почта</strong>
                     <a
                        class="contact__item-value"
                        href="mailto:<?php echo esc_attr($contact_email); ?>">
                        <?php echo esc_html($contact_email); ?>
                     </a>
                     <span class="contact__item-note"><?php echo esc_html(mindcare_field('contact_email_note', 'Отвечаем в течение 24 часов')); ?></span>
                  </div>
               </li>

               <li class="contact__item">
                  <span class="contact__icon-wrapper">
                     <svg class="icon" aria-hidden="true">
                        <use href="#icon-map-pin"></use>
                     </svg>
                  </span>
                  <div class="contact__item-content">
                     <strong class="contact__item-label">Адрес клиники</strong>
                     <address class="contact__item-value">
                        <?php echo esc_html(mindcare_field('contact_address', 'ул. Здоровья, д. 123, Москва, 101000')); ?>
                     </address>
                  </div>
               </li>
            </ul>

            <div class="contact__image-wrapper">
               <img
                  class="contact__image"
                  src="<?php echo esc_url($contact_img['url'] ?? ($theme_uri . '/src/assets/img/contact-img1.webp')); ?>"
                  alt="<?php echo esc_attr($contact_img['alt'] ?? 'Врач клиники MindCare Clinic'); ?>"
                  width="540"
                  height="256"
                  loading="lazy" />
            </div>
         </div>

         <div class="contact__form-card">
            <h3 class="contact__form-title">Отправить сообщение</h3>
            <p class="contact__form-subtitle">
               Заполните форму ниже, и наш администратор свяжется с вами в ближайшее
               время.
            </p>

            <form class="contact__form" data-contact-form>
               <input type="hidden" name="form_type" value="contact" />

               <div class="contact__form-row">
                  <div class="contact__field">
                     <label class="contact__label" for="contact-first-name">Имя</label>
                     <input
                        class="contact__input"
                        id="contact-first-name"
                        name="first_name"
                        type="text"
                        placeholder="Иван"
                        required />
                  </div>

                  <div class="contact__field">
                     <label class="contact__label" for="contact-last-name">Фамилия</label>
                     <input
                        class="contact__input"
                        id="contact-last-name"
                        name="last_name"
                        type="text"
                        placeholder="Иванов"
                        required />
                  </div>
               </div>

               <div class="contact__field">
                  <label class="contact__label" for="contact-email">Электронная почта</label>
                  <input
                     class="contact__input"
                     id="contact-email"
                     name="email"
                     type="email"
                     placeholder="ivan.ivanov@example.ru"
                     required />
               </div>

               <div class="contact__field">
                  <label class="contact__label" for="contact-phone">Телефон</label>
                  <input
                     class="contact__input"
                     id="contact-phone"
                     name="phone"
                     type="tel"
                     placeholder="+7 (999) 123-45-67"
                     required />
               </div>

               <div class="contact__field">
                  <label class="contact__label" for="contact-message">Сообщение</label>
                  <textarea
                     class="contact__textarea"
                     id="contact-message"
                     name="message"
                     placeholder="Расскажите, чем мы можем вам помочь..."
                     required></textarea>
               </div>

               <button class="contact__submit" type="submit">
                  Отправить сообщение
               </button>

               <p class="contact__status" data-contact-status role="status" aria-live="polite"></p>
            </form>
         </div>
      </div>
   </section>
</main>

<?php get_footer(); ?>