<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header>
  <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
      <a class="navbar-brand site-title" href="<?php echo esc_url(home_url('/')); ?>">
        <?php bloginfo('name'); ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-principal"
              aria-controls="menu-principal" aria-expanded="false" aria-label="<?php esc_attr_e('Abrir menú', 'wp-basic'); ?>">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu-principal">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'navbar-nav ms-auto',
            'fallback_cb'    => false,
        ));
        ?>
      </div>
    </div>
  </nav>
  <?php $descripcion = get_bloginfo('description'); ?>
  <?php if ($descripcion) : ?>
    <div class="container py-3">
      <p class="lead mb-0"><?php echo esc_html($descripcion); ?></p>
    </div>
  <?php endif; ?>
</header>

<main class="container py-4">
