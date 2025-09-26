<?php
// テーマのセットアップ
function furuyama_theme_setup() {
  // タイトルタグのサポート
  add_theme_support('title-tag');
  // アイキャッチ画像のサポート（必要なら）
  add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'furuyama_theme_setup');

// CSSファイルの読み込み
function furuyama_enqueue_styles() {
  // Google Fonts
  wp_enqueue_style(
    'furuyama-google-fonts',
    'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap',
    array(),
    null
  );

  // CSSファイルの読み込み（順番注意）
  wp_enqueue_style(
    'furuyama-reset',
    get_template_directory_uri() . '/css/reset.css',
    array(),
    filemtime(get_template_directory() . '/css/reset.css')
  );
  wp_enqueue_style(
    'furuyama-main',
    get_template_directory_uri() . '/css/main.css',
    array('furuyama-reset'),
    filemtime(get_template_directory() . '/css/main.css')
  );
    if (is_page_template('index.php')) {
    wp_enqueue_style(
      'furuyama-profile',
      get_template_directory_uri() . '/css/top.css',
      array('furuyama-main'),
      filemtime(get_template_directory() . '/css/pro.css')
    );
  }
  // ページごとのCSS（必要に応じて）
  if (is_page_template('profile.php')) {
    wp_enqueue_style(
      'furuyama-profile',
      get_template_directory_uri() . '/css/pro.css',
      array('furuyama-main'),
      filemtime(get_template_directory() . '/css/pro.css')
    );
  }
  if (is_page_template('media.php')) {
    wp_enqueue_style(
      'furuyama-media',
      get_template_directory_uri() . '/css/media.css',
      array('furuyama-main'),
      filemtime(get_template_directory() . '/css/media.css')
    );
  }
  if (is_page_template('news.php')) {
    wp_enqueue_style(
      'furuyama-news',
      get_template_directory_uri() . '/css/news.css',
      array('furuyama-main'),
      filemtime(get_template_directory() . '/css/news.css')
    );
  }
}
add_action('wp_enqueue_scripts', 'furuyama_enqueue_styles');

// JavaScriptを使う場合はここに追加
// wp_enqueue_script(...) で読み込み可
