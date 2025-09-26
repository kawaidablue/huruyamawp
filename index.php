<?php get_header(); ?>

<main>
  <section class="top" id="top">
    <div class="top-wrap">
      <div class="top-wrap__title">
        <h1>FURUYAMA<br />YASUYUKI</h1>
        <div class="top-wrap__text">
          <p class="top-wrap__text__japan">
            <span>古</span><span>山</span><span>保</span><span>幸</span>
          </p>
          <p class="top-wrap__text__sub">official page</p>
        </div>
      </div>
      <div class="top-wrap__img">
        <img src="<?php echo get_template_directory_uri(); ?>/img/top.jpg" alt="FURUYAMA YASUYUKI" />
      </div>
    </div>
  </section>

  <!-- ABOUT セクション -->
  <section class="about" id="about">
    <div class="about-wrap __inner">

      <!-- NEWS -->
      <div class="about-wrap__news">
        <div class="about-wrap__title"><h3>NEWS</h3></div>
        <ul class="about-wrap__news__list">
          <!-- 固定記事として出力 -->
          <li class="about-wrap__news__list__item">
            <div class="about-wrap__news__list__item__txt">
              <p class="about-wrap__news__list__item__date">24.1.15</p>
              <p class="about-wrap__news__list__item__kinds">works</p>
              <p class="about-wrap__news__list__item__text">書籍が出版されました！</p>
            </div>
          </li>
          <!-- 他のNEWSも同様に -->
        </ul>
        <div class="about-wrap__more">
          <a href="<?php echo home_url('/news'); ?>">READ MORE</a>
        </div>
      </div>

      <!-- MEDIA -->
      <div class="about-wrap__media">
        <div class="about-wrap__title"><h3>MEDIA</h3></div>
        <ul class="about-wrap__media__list">
          <li class="about-wrap__media__list__item">
            <img src="<?php echo get_template_directory_uri(); ?>/img/1.png" alt="メディア" />
          </li>
          <!-- 他の画像も同様に -->
        </ul>
        <div class="about-wrap__more">
          <a href="<?php echo home_url('/media'); ?>">READ MORE</a>  
        </div>
      </div>

      <!-- BOOKS -->
      <div class="about-wrap__books">
        <div class="about-wrap__title"><h3>BOOKS</h3></div>  
        <div class="about-wrap__books__body">
          <div class="about-wrap__books__body__left">
            <img src="<?php echo get_template_directory_uri(); ?>/img/books.png" alt="書籍画像" />
          </div>
          <div class="about-wrap__books__right">
            <h4 class="about-wrap__books__body__right__title">倍速で失敗しよう</h4>
            <h5 class="about-wrap__books__body__right__subtitle">香港で起業し、6か国で事業展開する経営者が伝えたい思考習慣</h5>
            <hr class="custom-hr">
            <p class="about-wrap__books__body__right__txt">
              「仕事がつらい」「会社を辞めたい」<br>
              「起業でもしようかな」<br>
              そんな人に手に取ってもらいたいのが、この一冊です。<br><br>
              本書では、経営の本質から、「準備は2割」という世界基準の仕事術…（省略）
            </p>
            <a href="https://www.amazon.co.jp/…">
              <img src="<?php echo get_template_directory_uri(); ?>/img/amazon.png" alt="amazon" class="about-wrap__books__body__right__img">
            </a>
          </div>
        </div>
      </div>

      <!-- PROFILE -->
      <div class="about-wrap__profile">
        <div class="about-wrap__title"><h3>PROFILE</h3></div>
        <div class="about-wrap__profile__body">
          <div class="about-wrap__profile__body__top">
            <div class="about-wrap__profile__body__top__txt">
              <p>1977年生まれ。…（省略）</p>
            </div>
          </div>
          <div class="about-wrap__profile__body__bottom">
            <div class="about-wrap__profile__body__bottom__left">
              <div class="about-wrap__mores">
                <a href="<?php echo home_url('/profile'); ?>">READ MORE</a>  
              </div>
            </div>
            <div class="about-wrap__profile__body__bottom__right">
              <img src="<?php echo get_template_directory_uri(); ?>/img/profile.jpg" alt="プロフィール画像" /> 
            </div>
          </div>
        </div>
      </div>

      <!-- バナー -->
      <div class="banar">
        <div class="banar-wrap">
          <a href="/" class="banar-wrap__left">
            <img src="<?php echo get_template_directory_uri(); ?>/img/banner_c.png" alt="バナー画像1" />
          </a>
        </div>
      </div>

    </div>
  </section>
</main>

<?php get_footer(); ?>
