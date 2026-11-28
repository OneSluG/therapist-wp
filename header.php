<?php
$brand_name      = get_theme_mod('mindcare_brand_name', 'MindCare Clinic');
$header_btn_text = get_theme_mod('mindcare_header_btn_text', 'Записаться на приём');
$custom_logo_id  = get_theme_mod('custom_logo');
$custom_logo_url = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : '';
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
   <meta charset="<?php bloginfo('charset'); ?>" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
   <?php wp_body_open(); ?>

   <header class="header">
      <div class="container header__inner">
         <a class="header__logo" href="<?php echo esc_url(home_url('/')); ?>">
            <?php if ($custom_logo_url) : ?>
               <img
                  class="header__logo-img"
                  src="<?php echo esc_url($custom_logo_url); ?>"
                  alt="<?php echo esc_attr($brand_name); ?>"
                  width="36"
                  height="36" />
            <?php else : ?>
               <span class="header__logo-icon">
                  <svg class="icon" aria-hidden="true">
                     <use href="#icon-logo"></use>
                  </svg>
               </span>
            <?php endif; ?>
            <span><?php echo esc_html($brand_name); ?></span>
         </a>

         <nav class="header__nav" id="header-nav" data-nav aria-label="Основная навигация">
            <?php
            if (has_nav_menu('header_menu')) {
               wp_nav_menu([
                  'theme_location' => 'header_menu',
                  'container'      => false,
                  'menu_class'     => 'header__menu',
                  'li_class'       => 'header__menu-item',
                  'a_class'        => 'header__menu-link',
                  'depth'          => 1,
               ]);
            } else {
            ?>
               <ul class="header__menu">
                  <li class="header__menu-item"><a class="header__menu-link" href="<?php echo esc_url(home_url('/#hero')); ?>">Главная</a></li>
                  <li class="header__menu-item"><a class="header__menu-link" href="<?php echo esc_url(home_url('/#about')); ?>">О нас</a></li>
                  <li class="header__menu-item"><a class="header__menu-link" href="<?php echo esc_url(home_url('/#services')); ?>">Услуги</a></li>
                  <li class="header__menu-item"><a class="header__menu-link" href="<?php echo esc_url(home_url('/#testimonials')); ?>">Отзывы</a></li>
                  <li class="header__menu-item"><a class="header__menu-link" href="<?php echo esc_url(home_url('/#contact')); ?>">Контакты</a></li>
               </ul>
            <?php
            }
            ?>
            <button
               class="button button--primary visible-mobile"
               type="button"
               data-modal-open="appointment-modal">
               <?php echo esc_html($header_btn_text); ?>
            </button>
         </nav>

         <div class="header__actions">
            <button
               class="button button--primary button--sm hidden-mobile"
               type="button"
               data-modal-open="appointment-modal">
               <?php echo esc_html($header_btn_text); ?>
            </button>
            <button
               class="header__burger"
               type="button"
               data-burger
               aria-controls="header-nav"
               aria-expanded="false"
               aria-label="Открыть меню">
               <span></span>
               <span></span>
               <span></span>
            </button>
         </div>
      </div>
   </header>