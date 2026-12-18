<?php get_header(); ?>

<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('mb-5'); ?>>
      <h2 class="h3">
        <a class="text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
      </h2>
      <p class="text-body-secondary small mb-2">
        <?php echo esc_html(get_the_date()); ?>
      </p>
      <?php if (has_post_thumbnail()) : ?>
        <a href="<?php the_permalink(); ?>">
          <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded mb-3')); ?>
        </a>
      <?php endif; ?>
      <div class="entry-content">
        <?php the_excerpt(); ?>
      </div>
      <a class="btn btn-outline-primary btn-sm" href="<?php the_permalink(); ?>">
        <?php esc_html_e('Leer más', 'wp-basic'); ?>
      </a>
    </article>
  <?php endwhile; ?>

  <nav aria-label="<?php esc_attr_e('Entradas', 'wp-basic'); ?>">
    <?php
    the_posts_pagination(array(
        'prev_text' => __('&laquo; Anteriores', 'wp-basic'),
        'next_text' => __('Siguientes &raquo;', 'wp-basic'),
    ));
    ?>
  </nav>
<?php else : ?>
  <p><?php esc_html_e('Todavía no hay entradas.', 'wp-basic'); ?></p>
<?php endif; ?>

<?php get_footer(); ?>
