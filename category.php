<?php get_header(); ?>

<main class="category">

  <div class="info_inner">

    <h1 class="info_title">
      <?php single_cat_title(); ?>
    </h1>

    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>

        <article class="info_item">

          <a href="<?php the_permalink(); ?>">

            <time class="info_date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
              <?php echo get_the_date('M d, Y'); ?>
            </time>

            <span class="info_type">
              <?php
              $cat = get_the_category();
              echo $cat[0]->name;
              ?>
            </span>

            <span class="info_text">
              <?php the_title(); ?>
            </span>

          </a>

        </article>

      <?php endwhile; ?>
    <?php endif; ?>

  </div>

</main>

<?php get_footer(); ?>