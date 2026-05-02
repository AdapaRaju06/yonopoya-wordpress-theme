<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
  <div class="container" style="display:flex;align-items:center;">
    <div class="site-branding">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/IMG-20251025-WA0031.jpg" alt="logo" style="height:40px;object-fit:cover;border-radius:4px;">
      <h1 class="site-title">The Yenopoya World</h1>
    </div>
    <nav class="site-nav">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false)); ?>
    </nav>
  </div>
</header>
