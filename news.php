<?php
/*
Template Name: News Page
*/
get_header();
?>

<section class="pr" id="pr">
  <div class="news-wrap">
    <div class="title">
      <h1>NEWS</h1>
    </div>
    <div class="subtitle">
      <p>お知らせ</p>
    </div>
    <div class="news-wrap__body">
      <div class="news-wrap__body__left">
        <ul class="category-list">
          <li class="active"><span class="dot"></span> all</li>
          <li><span class="dot"></span> info</li>
          <li><span class="dot"></span> works</li>
          <li><span class="dot"></span> media</li>
        </ul>
      </div>
      <div class="news-wrap__body__right">
        <ul class="news-wrap__body__right__list">
          <!-- ▼ ここは動的にする場合、カスタム投稿やACFを利用してもよい -->
          <li class="news-wrap__body__right__list__item" data-category="works">
            <div class="news-wrap__body__right__list__item__txt">
              <p class="news-wrap__body__right__list__item__date">24.1.15</p>
              <p class="news-wrap__body__right__list__item__kinds">works</p>
              <p class="news-wrap__body__right__list__item__text">書籍が出版されました！</p>
              <div class="news-wrap__body__right__list__item__link"><a href="#">→</a></div>
            </div>
          </li>
          <li class="news-wrap__body__right__list__item" data-category="media">
            <div class="news-wrap__body__right__list__item__txt">
              <p class="news-wrap__body__right__list__item__date">23.9.1</p>
              <p class="news-wrap__body__right__list__item__kinds">media</p>
              <p class="news-wrap__body__right__list__item__text">ビジネスクロニクルに掲載されました。</p>
              <div class="news-wrap__body__right__list__item__link"><a href="#">→</a></div>
            </div>
          </li>
          <!-- ... 他のリストも同様に -->
        </ul>
      </div>
    </div>

    <nav class="pagination">
      <ul>
        <li><a href="#" class="prev"><span class="icon"><</span> PREV</a></li>
        <li class="number"><a href="#" class="active">1</a></li>
        <li class="number"><a href="#">2</a></li>
        <li class="number"><a href="#">3</a></li>
        <li class="number"><span class="dots">...</span></li>
        <li class="number"><a href="#">10</a></li>
        <li><a href="#" class="next">NEXT <span class="icon">></span></a></li>
      </ul>
    </nav>
  </div>
</section>

<?php get_footer(); ?>

    <script>
  document.addEventListener('DOMContentLoaded', function () {
    const categoryItems = document.querySelectorAll('.category-list li');
    const articles = document.querySelectorAll('.news-wrap__body__right__list__item');

    categoryItems.forEach(item => {
      item.addEventListener('click', function () {
        // 全てのカテゴリから active を外す
        categoryItems.forEach(li => li.classList.remove('active'));
        this.classList.add('active');

        const category = this.textContent.trim().toLowerCase();

        articles.forEach(article => {
          const articleCategory = article.getAttribute('data-category');

          if (category === 'all' || articleCategory === category) {
            article.style.display = 'block';
          } else {
            article.style.display = 'none';
          }
        });
      });
    });
  });
</script>

  
