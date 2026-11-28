<?php get_header(); ?>

<main>
   <article class="page-section">
      <div class="container page-section__inner">
         <?php
         while (have_posts()) :
            the_post();
         ?>
            <header class="page-section__header">
               <h1 class="page-section__title"><?php the_title(); ?></h1>
               <p class="page-section__meta">
                  Последнее обновление: <?php echo esc_html(get_the_modified_date('d.m.Y')); ?>
               </p>
            </header>

            <div class="page-section__content">
               <?php the_content(); ?>
            </div>
         <?php
         endwhile;
         ?>
      </div>
   </article>
</main>

<?php get_footer(); ?>