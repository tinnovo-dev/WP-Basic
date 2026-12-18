<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class(); ?>>
    <h1 class="mb-4"><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded mb-4')); ?>
    <?php endif; ?>
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
  </article>
<?php endwhile; ?>

<?php get_footer(); ?>
