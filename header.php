<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php wp_title(); ?></title>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/reset.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/pro.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css" />
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <header>
      <div class="header-wrap">
        <div class="header-wrap__top">
          <div class="header-wrap__top__name">
            <h4>FURUYAMA YASUYUKI <small>official page</small></h4>
          </div>
        </div>
        <nav class="header-wrap__nav">
          <ul class="header-wrap__nav__list">
            <li class="header-wrap__nav__list__item"><a href="<?php echo home_url(); ?>">TOP</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo home_url('/profile'); ?>">PROFILE</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo home_url('/media'); ?>">MEDIA</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo home_url('/news'); ?>">NEWS</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo home_url('/contact'); ?>">CONTACT</a></li>
          </ul>
        </nav>
      </div>
    </header>
