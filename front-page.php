<?php get_header(); ?>

<?php $theme = get_template_directory_uri(); ?>

<main>
  <section class="mv_flex">
    <div class="wrapper">
      <div class="mv_swiper swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="swiper-slide__item">
              <picture>
                <source srcset="<?php echo $theme; ?>/images/sp/mv_sp1.png" media="(max-width: 767px)">
                <img src="<?php echo $theme; ?>/images/main/mv1.png" alt="">
              </picture>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="swiper-slide__item">
              <picture>
                <source srcset="<?php echo $theme; ?>/images/sp/mv_sp2.png" media="(max-width: 767px)">
                <img src="<?php echo $theme; ?>/images/main/mv2.png" alt="">
              </picture>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="swiper-slide__item">
              <picture>
                <source srcset="<?php echo $theme; ?>/images/sp/mv_sp3.png" media="(max-width: 767px)">
                <img src="<?php echo $theme; ?>/images/main/mv3.png" alt="">
              </picture>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="swiper-slide__item">
              <picture>
                <source srcset="<?php echo $theme; ?>/images/sp/mv_sp4.png" media="(max-width: 767px)">
                <img src="<?php echo $theme; ?>/images/main/mv4.png" alt="">
              </picture>
            </div>
          </div>
        </div>

        <div class="swiper-pagination"></div>
      </div>
    </div>
    <div class="mv_text">
      <p>すべての花嫁の憧れを叶えるために<br>
        おふたりらしいスタイルを提案します。</p>
    </div>
  </section>

  <section class="fair fadeUp">
    <div class="fair_inner">

      <h2 class="fair_title">BRIDAL FAIR</h2>

      <div class="fair_slider swiper">
        <div class="swiper-wrapper">

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle1.png" alt="">
            <p class="fair_text">
              【貸切邸宅体験フェア】<br>
              シェフ特製豪華試食会<br>
              付見学＆体験会
            </p>
            <span class="fair_icon"></span>
          </a>

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle2.png" alt="">
            <p class="fair_text">
              【ブランドドレス試着】<br>
              初めての式場見学＆<br>
              ドレス試着会
            </p>
            <span class="fair_icon"></span>
          </a>

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle3.png" alt="">
            <p class="fair_text">
              【12月平日水曜2組限定】<br>
              完全個別の丸ごと見学会
            </p>
            <span class="fair_icon"></span>
          </a>

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle4.png" alt="">
            <p class="fair_text">
              【クリスマスフェア】<br>
              豪華相談会
            </p>
            <span class="fair_icon"></span>
          </a>

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle5.png" alt="">
            <p class="fair_text">
              【クリスマスフェア】<br>
              パティシエこだわりの<br>
              ウェディングケーキ試食会
            </p>
            <span class="fair_icon"></span>
          </a>

          <a href="<?php echo home_url('/bridal-fair/'); ?>" class="fair_card swiper-slide">
            <img src="<?php echo $theme; ?>/images/main/Rectangle6.png" alt="">
            <p class="fair_text">
              【ふたりの記念写真体験】<br>
              プロのカメラマンとスタイリストとの<br>
              体験会＆相談会
            </p>
            <span class="fair_icon"></span>
          </a>

        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
      </div>

      <div class="fair_more">
        <a href="#">VIEW MORE →</a>
      </div>

    </div>
  </section>

  <section class="concept fadeUp">
    <div class="concept_inner">

      <div class="concept_logo">
        <img src="<?php echo $theme; ?>/images/concept_logo.png" alt="">
      </div>

      <p class="concept_text">
        私たちが一番大切にしていることは<br>
        新郎新婦はもちろん<br>
        ゲストが心から“楽しい”一日を<br>
        過ごしていただくこと<br>
        シェフの料理パフォーマンス<br>
        貸切邸宅での記念撮影<br>
        緑豊かな場でのおもてなし<br>
        みんなで一緒に楽しび<br>
        笑顔あふれる結婚式を
      </p>

    </div>
  </section>

  <section class="philosophy fadeUp">

    <div class="philosophy_grid">

      <div class="philosophy_card">
        <img src="<?php echo $theme; ?>/images/main/philosophy.png" alt="">
        <div class="philosophy_text">
          <h3>誓</h3>
          <p>私たちの未来が<br>ココから始まる。</p>
        </div>
      </div>

      <div class="philosophy_card">
        <img src="<?php echo $theme; ?>/images/main/philosophy2.png" alt="">
        <div class="philosophy_text">
          <h3>祝</h3>
          <p>たくさんの笑顔に<br>かこまれて。</p>
        </div>
      </div>
      <div class="philosophy_card">
        <img src="<?php echo $theme; ?>/images/main/philosophy3.png" alt="">
        <div class="philosophy_text">
          <h3>迎</h3>
          <p>ゲストのみなさまに<br>心をつくして。</p>
        </div>
      </div>
      <div class="philosophy_card">
        <img src="<?php echo $theme; ?>/images/main/philosophy4.png" alt="">
        <div class="philosophy_text">
          <h3>彩</h3>
          <p>世界でひとり<br>最高の花嫁に。</p>
        </div>
      </div>
    </div>
  </section>

  <section class="concept2 fadeUp">
    <div class="concept2_inner">
      <div class="concept2_text">
        <h2 class="concept2_title">CONCEPT</h2>
        <p>
          石造りの独立型教会と貸切一軒家<br>
          豊かな自然と温かな祝福に包まれる時間<br>
          大切な人たちの笑顔に囲まれて
        </p>
      </div>
      <div class="concept2_image">
        <img src="<?php echo $theme; ?>/images/main/concept.png" alt="">
      </div>
    </div>
  </section>

  <section class="plan fadeUp">
    <div class="plan_bg"></div>
    <div class="plan_inner">
      <h2 class="plan_title">PLAN</h2>
      <div class="plan_grid">
        <div class="plan_card">
          <img src="<?php echo $theme; ?>/images/main/PLAN1.png" alt="Wedding Plan">
          <a href="<?php echo home_url('/wedding-plan/'); ?>" class="plan_text">
            <h3>WEDDING PLAN</h3>
            <p>1日貸切で楽しむガーデン付き邸宅プラン</p>
            <span class="fair_icon"></span>
          </a>
        </div>
        <div class="plan_card">
          <img src="<?php echo $theme; ?>/images/main/PLAN2.png" alt="Photo Plan">
          <a href="<?php echo home_url('/photo-plan/'); ?>" class="plan_text">
            <h3>PHOTO PLAN</h3>
            <p>お二人だけでゆっくりフォトウェディング</p>
            <span class="fair_icon"></span>
          </a>

        </div>
      </div>
    </div>
  </section>

  <section class="info fadeUp">
    <div class="info_inner">
      <div class="info_left">
        <h2 class="info_title">INFORMATION</h2>
        <ul class="info_category">
          <li>
            <a href="<?php echo home_url('/'); ?>">ALL</a>
          </li>
          <li>
            <a href="<?php echo home_url('/category/news'); ?>">news</a>
          </li>
          <li>
            <a href="<?php echo home_url('/category/media'); ?>">media</a>
          </li>
          <li>
            <a href="<?php echo home_url('/category/report'); ?>">report</a>
          </li>
        </ul>
      </div>
      <div class="info_right">
        <?php
        $args = array(
          'post_type' => 'post',
          'posts_per_page' => 3
        );
        $query = new WP_Query($args);
        if ($query->have_posts()) :
          while ($query->have_posts()) : $query->the_post();
        ?>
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
        <?php endwhile;
        endif;
        wp_reset_postdata(); ?>
        <div class="info_more">
          <a href="<?php echo home_url('/category/news'); ?>">
            VIEW MORE →
          </a>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part('parts-contact'); ?>

</main>

<a href="#" class="back_to_top">back to top</a>

<?php get_footer(); ?>