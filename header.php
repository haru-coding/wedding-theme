<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?php bloginfo('name'); ?></title>

  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/images/Group7.png">

  <!-- フォント -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,300..700&family=Julius+Sans+One&family=Noto+Sans+JP:wght@100..900&family=Noto+Serif+JP:wght@200..900&display=swap" rel="stylesheet">

  <?php wp_head(); ?>
</head>

<body>

  <header class="header">
    <div class="header_inner">
      <div class="header_contents">

        <div class="header_logo">
          <a href="<?php echo home_url('/'); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/images/main/header_logo.png" alt="CARINOロゴ">
          </a>
        </div>

        <nav class="header_nav  pc-only">
          <ul>
            <li><a href="<?php echo home_url('/'); ?>">HOME</a></li>
            <li><a href="<?php echo home_url('/about/'); ?>">ABOUT</a></li>
            <li><a href="<?php echo home_url('/bridal-fair/'); ?>">BRIDAL FAIR</a></li>
            <li><a href="<?php echo home_url('/plan/'); ?>">PLAN</a></li>
            <li><a href="<?php echo home_url('/information/'); ?>">INFORMATION</a></li>
            <li><a href="<?php echo home_url('/contact/'); ?>">CONTACT</a></li>
          </ul>
        </nav>

        <div class="hamburger sp-only">
          <span class="hamburger__span"></span>
        </div>
        <nav class="header__nav">
          <ul class="header__list">
            <li><a href="<?php echo home_url('/'); ?>">HOME</a></li>
            <li><a href="<?php echo home_url('/about/'); ?>">ABOUT</a></li>
            <li><a href="<?php echo home_url('/bridal-fair/'); ?>">BRIDAL FAIR</a></li>
            <li><a href="<?php echo home_url('/plan/'); ?>">PLAN</a></li>
            <li><a href="<?php echo home_url('/information/'); ?>">INFORMATION</a></li>
            <li><a href="<?php echo home_url('/contact/'); ?>">CONTACT</a></li>
          </ul>
          <div class="hamburger_logo sp-only">
            <a href="<?php echo home_url('/'); ?>">
              <img src="<?php echo get_template_directory_uri(); ?>/images/main/footer_logo.png" alt="CARINOロゴ">
            </a>
          </div>
        </nav>
      </div>
    </div>
  </header>