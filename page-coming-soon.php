<?php
/*
Template Name: Coming Soon
*/
get_header();
$theme = get_template_directory_uri();
?>

<main class="coming">
  <div class="coming_inner">

    <div class="coming_bg">
      <picture>
        <source srcset="<?php echo $theme; ?>/images/404/SP404.png" media="(max-width: 767px)">
        <img src="<?php echo $theme; ?>/images/404/PC404.png" alt="">
      </picture>
    </div>

    <div class="coming_content">
      <h1 class="coming_title">COMING SOON</h1>

      <p class="coming_text">
        現在、一部ページは公開準備中です。<br>
        順次ご覧いただけるよう更新しておりますので、<br>
        もうしばらくお待ちください。
      </p>

      <a href="<?php echo home_url('/'); ?>" class="coming_btn">
        ＜ TOPへ戻る
      </a>
    </div>

  </div>
</main>

<?php get_footer(); ?>