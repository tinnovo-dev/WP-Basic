<?php get_header(); ?>

<h1 class="mb-3"><?php esc_html_e('Página no encontrada', 'wp-basic'); ?></h1>
<p><?php esc_html_e('La página que buscas no existe o se ha movido.', 'wp-basic'); ?></p>
<a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">
  <?php esc_html_e('Ir al inicio', 'wp-basic'); ?>
</a>

<?php get_footer(); ?>
