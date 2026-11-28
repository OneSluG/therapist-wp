<?php
$brand_name      = get_theme_mod('mindcare_brand_name', 'MindCare Clinic');
$footer_desc     = get_theme_mod('mindcare_footer_desc', 'Бережная психиатрическая и психологическая помощь для душевного равновесия и счастливой жизни.');
$col1_title      = get_theme_mod('mindcare_footer_col1_title', 'Навигация');
$col2_title      = get_theme_mod('mindcare_footer_col2_title', 'Услуги');
$col3_title      = get_theme_mod('mindcare_footer_col3_title', 'Контакты');
$custom_logo_id  = get_theme_mod('custom_logo');
$custom_logo_url = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : '';
?>
<footer class="footer">
   <div class="container">
      <div class="footer__top">
         <div class="footer__brand">
            <a class="footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
               <?php if ($custom_logo_url) : ?>
                  <img
                     class="footer__logo-img"
                     src="<?php echo esc_url($custom_logo_url); ?>"
                     alt="<?php echo esc_attr($brand_name); ?>"
                     width="36"
                     height="36" />
               <?php else : ?>
                  <span class="footer__logo-icon">
                     <svg class="icon" aria-hidden="true">
                        <use href="#icon-logo"></use>
                     </svg>
                  </span>
               <?php endif; ?>
               <span><?php echo esc_html($brand_name); ?></span>
            </a>
            <p class="footer__description">
               <?php echo esc_html($footer_desc); ?>
            </p>
         </div>

         <div class="footer__col">
            <h3 class="footer__heading"><?php echo esc_html($col1_title); ?></h3>
            <?php
            if (has_nav_menu('footer_nav')) {
               wp_nav_menu([
                  'theme_location' => 'footer_nav',
                  'container'      => false,
                  'menu_class'     => 'footer__list',
                  'a_class'        => 'footer__link',
                  'depth'          => 1,
               ]);
            } else {
            ?>
               <ul class="footer__list">
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#hero')); ?>">Главная</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#about')); ?>">О нас</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#services')); ?>">Услуги</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#testimonials')); ?>">Отзывы</a></li>
               </ul>
            <?php
            }
            ?>
         </div>

         <div class="footer__col">
            <h3 class="footer__heading"><?php echo esc_html($col2_title); ?></h3>
            <?php
            if (has_nav_menu('footer_services')) {
               wp_nav_menu([
                  'theme_location' => 'footer_services',
                  'container'      => false,
                  'menu_class'     => 'footer__list',
                  'a_class'        => 'footer__link',
                  'depth'          => 1,
               ]);
            } else {
            ?>
               <ul class="footer__list">
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#services')); ?>">Психиатрическая диагностика</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#services')); ?>">Терапия и консультирование</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#services')); ?>">Групповая терапия</a></li>
                  <li><a class="footer__link" href="<?php echo esc_url(home_url('/#services')); ?>">Кризисная помощь</a></li>
               </ul>
            <?php
            }
            ?>
         </div>

         <?php
         $front_id      = (int) get_option('page_on_front');
         $phone_display = mindcare_field('contact_phone_display', '+7 (495) 123-45-67', $front_id);
         $phone_link    = mindcare_field('contact_phone_link', '+74951234567', $front_id);
         $contact_email = mindcare_field('contact_email', 'contact@mindcareclinic.ru', $front_id);
         $contact_addr  = mindcare_field('contact_address', 'ул. Здоровья, д. 123, Москва, 101000', $front_id);
         ?>
         <div class="footer__col">
            <h3 class="footer__heading"><?php echo esc_html($col3_title); ?></h3>
            <ul class="footer__list">
               <li>
                  <a class="footer__link" href="tel:<?php echo esc_attr($phone_link); ?>">
                     <?php echo esc_html($phone_display); ?>
                  </a>
               </li>
               <li>
                  <a class="footer__link" href="mailto:<?php echo esc_attr($contact_email); ?>">
                     <?php echo esc_html($contact_email); ?>
                  </a>
               </li>
               <li>
                  <address class="footer__address">
                     <?php echo esc_html($contact_addr); ?>
                  </address>
               </li>
            </ul>
         </div>
      </div>

      <div class="footer__bottom">
         <p class="footer__copyright">© <?php echo esc_html(date('Y') . ' ' . $brand_name); ?>. Все права защищены.</p>

         <ul class="footer__legal">
            <li>
               <a class="footer__legal-link" href="<?php echo esc_url(get_privacy_policy_url() ?: home_url('/privacy-policy/')); ?>">
                  Политика конфиденциальности
               </a>
            </li>
            <li>
               <a class="footer__legal-link" href="<?php echo esc_url(home_url('/terms/')); ?>">
                  Условия использования
               </a>
            </li>
            <li>
               <a class="footer__legal-link" href="<?php echo esc_url(home_url('/medical-privacy/')); ?>">
                  Защита медицинских данных
               </a>
            </li>
         </ul>

         <span class="footer__dev">
            Разработка сайта —
            <a
               href="https://github.io"
               target="_blank"
               rel="noopener noreferrer"
               title="Портфолио разработчика OneSluG">
               OneSluG
            </a>
         </span>
      </div>
   </div>
</footer>

<dialog
   class="modal"
   id="appointment-modal"
   aria-labelledby="appointment-modal-title">
   <div class="modal__inner">
      <button
         class="modal__close"
         type="button"
         data-modal-close
         aria-label="Закрыть окно">
         <svg class="icon" aria-hidden="true">
            <use href="#icon-close"></use>
         </svg>
      </button>

      <header class="modal__header">
         <h2 class="modal__title" id="appointment-modal-title">
            Запись на консультацию
         </h2>
         <p class="modal__subtitle">
            Оставьте ваши контакты, и мы подберём удобное время для очного или
            онлайн-приёма.
         </p>
      </header>

      <form class="modal__form" data-modal-form>
         <input type="hidden" name="form_type" value="appointment" />
         <div class="modal__field">
            <label class="modal__label" for="modal-name">Ваше имя</label>
            <input
               class="modal__input"
               id="modal-name"
               name="name"
               type="text"
               placeholder="Анна Смирнова"
               required />
         </div>

         <div class="modal__row">
            <div class="modal__field">
               <label class="modal__label" for="modal-phone">Телефон</label>
               <input
                  class="modal__input"
                  id="modal-phone"
                  name="phone"
                  type="tel"
                  placeholder="+7 (999) 123-45-67"
                  required />
            </div>

            <div class="modal__field">
               <label class="modal__label" for="modal-date">Желаемая дата</label>
               <input
                  class="modal__input"
                  id="modal-date"
                  name="date"
                  type="date" />
            </div>
         </div>

         <div class="modal__field">
            <label class="modal__label" for="modal-service">Направление</label>
            <select class="modal__select" id="modal-service" name="service">
               <option value="diagnostics">Психиатрическая диагностика</option>
               <option value="therapy">Индивидуальная или семейная терапия</option>
               <option value="group">Групповая терапия</option>
               <option value="crisis">Кризисная помощь</option>
            </select>
         </div>

         <div class="modal__field">
            <label class="modal__label" for="modal-comment">
               Комментарий (необязательно)
            </label>
            <textarea
               class="modal__textarea"
               id="modal-comment"
               name="comment"
               placeholder="Удобное время для звонка или формат приёма (очно / онлайн)"></textarea>
         </div>

         <button class="modal__submit" type="submit">
            Подтвердить запись
         </button>

         <p class="modal__note">
            Гарантируем полную конфиденциальность ваших персональных данных.
         </p>

         <p
            class="modal__status"
            data-modal-status
            role="status"
            aria-live="polite"></p>
      </form>
   </div>
</dialog>

<?php wp_footer(); ?>
</body>

</html>