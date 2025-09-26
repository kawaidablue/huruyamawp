<?php
/*
Template Name: Media Page
*/
get_header();
?>

<section class="pr" id="pr">
  <div class="media-wrap">
    <div class="title"><h1>MEDIA</h1></div>
    <div class="subtitle"><p>出演情報</p></div>

    <div class="media-wrap__body">
      <div class="media-wrap__body__about">
        <a href="#">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/img/1.png" alt="メディア画像" />
            <p class="media-text">週刊エコノミスト<br>”ビジネスクロニクル”<br>に掲載されました</p>
          </div>
        </a>
      </div>
      <div class="media-wrap__body__about">
        <a href="#">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/img/2.png" alt="メディア画像" />
            <p class="media-text">web番組「KENJA GLOBAL」<br>に出演しました</p>
          </div>
        </a>
      </div>
      <div class="media-wrap__body__about">
        <a href="#">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/img/名称未設定のデザイン (9).png" alt="メディア画像" />
            <p class="media-text">BS11「Credence Clue」<br>に出演いたしました。</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
