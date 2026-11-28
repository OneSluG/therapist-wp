<?php get_header(); ?>

<main>
   <section class="not-found">
      <div class="container not-found__inner">
         <span class="not-found__code" aria-hidden="true">404</span>
         <h1 class="not-found__title">Страница не найдена</h1>
         <p class="not-found__description">
            К сожалению, запрашиваемая страница не существует, была перемещена или
            удалена. Вы можете вернуться на главную или сразу записаться на
            консультацию.
         </p>

         <div class="not-found__actions">
            <a class="button button--primary" href="<?php echo esc_url(home_url('/')); ?>">
               На главную страницу
            </a>
            <button
               class="button button--outline"
               type="button"
               data-modal-open="appointment-modal">
               Записаться на приём
            </button>
         </div>
      </div>
   </section>
</main>

<?php get_footer(); ?>