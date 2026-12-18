<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class(); ?>>
    <h1 class="mb-2"><?php the_title(); ?></h1>
    <p class="text-body-secondary small">
      <?php echo esc_html(get_the_date()); ?>
      <?php
      $categorias = get_the_category_list(', ');
      if ($categorias) {
          echo ' &middot; ' . wp_kses_post($categorias);
      }
      ?>
    </p>
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded mb-4')); ?>
    <?php endif; ?>
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
    <?php
    wp_link_pages(array(
        'before' => '<nav class="mt-4">' . esc_html__('Páginas:', 'wp-basic') . ' ',
        'after'  => '</nav>',
    ));
    ?>
  </article>

  <nav class="d-flex justify-content-between mt-5" aria-label="<?php esc_attr_e('Entrada anterior y siguiente', 'wp-basic'); ?>">
    <span><?php previous_post_link('&laquo; %link'); ?></span>
    <span><?php next_post_link('%link &raquo;'); ?></span>
  </nav>

  <?php
  if (comments_open() || get_comments_number()) {
      comments_template();
  }
  ?>
<?php endwhile; ?>

<?php get_footer(); ?>
