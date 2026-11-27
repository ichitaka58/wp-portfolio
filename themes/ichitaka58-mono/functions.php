<?php

// テーマの機能を有効にする（タイトル・アイキャッチ画像・メニュー）
function ichitaka58_mono_setup()
{
  // <title> タグを WordPress に出させる（header.php の wp_head() の中に出る）
  add_theme_support('title-tag');
  // アイキャッチ画像を使えるようにする（Works の画像。front-page.php の the_post_thumbnail() で表示）
  add_theme_support('post-thumbnails');
  // 「外観 → メニュー」で使うメニューの場所を登録する
  // 'primary' は header.php の wp_nav_menu() の theme_location で呼ぶ名前
  register_nav_menus(
    array(
      'primary' => 'メインメニュー',
    )
  );
}
add_action('after_setup_theme', 'ichitaka58_mono_setup');

// Google Fonts・CSS・JavaScript を読み込む
function ichitaka58_mono_enqueue()
{
  // Google Fonts を読み込む（バージョンは null：URL に ?ver= を付けない）
  wp_enqueue_style(
    'ichitaka58-mono-fonts',
    'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Shippori+Mincho:wght@400;500&family=Noto+Sans+JP:wght@300;400;500&display=swap',
    array(),
    null
  );
  // style.cssを読み込む（フォントの後に読む。テーマのバージョンを付けて、更新したときに古いキャッシュが使われないようにする）
  wp_enqueue_style(
    'ichitaka58-mono-style',
    get_stylesheet_uri(),
    array('ichitaka58-mono-fonts'),
    wp_get_theme()->get('Version')
  );
  // スマホ用メニューの開け閉めをする nav.js を読み込む（defer：HTML を読み終えてから動かす）
  wp_enqueue_script(
    'ichitaka58-mono-nav',
    get_theme_file_uri('assets/js/nav.js'), // テーマフォルダの中のファイルの URL を作る
    array(),
    wp_get_theme()->get('Version'),
    array(
      'strategy' => 'defer'
    )
  );
}
add_action('wp_enqueue_scripts', 'ichitaka58_mono_enqueue');

// カスタマイザーに Skills の入力欄を作る
function ichitaka58_mono_customize_register($wp_customize)
{
  $wp_customize->add_section('ichitaka58_mono_skills', array(
    'title' => 'Skills'
  ));

  $wp_customize->add_setting('skills_frequent', array(
    'default' => 'TypeScript, React, Next.js, PHP / Laravel, TailwindCSS, JavaScript, GitHub',
    'sanitize_callback' => 'sanitize_text_field'
  ));

  $wp_customize->add_control('skills_frequent', array(
    'label' => '使用頻度が高いもの',
    'section' => 'ichitaka58_mono_skills',
    'type' => 'text'
  ));

  $wp_customize->add_setting('skills_app', array(
    'default' => 'Python, Hono, GitHub Actions, Docker, Cloudflare, Firebase',
    'sanitize_callback' => 'sanitize_text_field'
  ));

  $wp_customize->add_control('skills_app', array(
    'label' => 'アプリで使用経験あり',
    'section' => 'ichitaka58_mono_skills',
    'type' => 'text'
  ));
}
add_action('customize_register', 'ichitaka58_mono_customize_register');

// skillのリストを取得して表示する関数
function ichitaka58_mono_skills_list($mod_name)
{
  // カスタマイザーで保存した文字列を取り出す（例："TypeScript, React, Next.js"）
  // $mod_name は 'skills_frequent' か 'skills_app'（front-page.php から渡す）
  $skills = get_theme_mod($mod_name);
  $skills = explode(',', $skills);
  foreach ($skills as $skill) {
    $skill = trim($skill);
    if ($skill === '') continue;
    echo '<li>' . esc_html($skill) . '</li>';
  }
}

// 投稿・アーカイブ・検索を使わないので 404 にする
function ichitaka58_mono_redirect_to_404()
{
  // is_singular('post')：通常の投稿の詳細 / is_archive()：カテゴリー・日付などの一覧 / is_search()：検索結果
  if (is_singular('post') || is_archive() || is_search()) {
    global $wp_query; // WordPressが今表示しようとしているページの情報
    $wp_query->set_404(); // 「見つからないページ」に切り替える → 404.php が使われる
    status_header(404); // ブラウザに返す番号も 404 にする
  }
}
add_action('template_redirect', 'ichitaka58_mono_redirect_to_404');

// ログインしていない人には REST API のユーザー一覧を見せない
function ichitaka58_mono_hide_user_endpoints($endpoints)
{
  if (is_user_logged_in()) return $endpoints;
  unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'], $endpoints['/wp/v2/users/me']);
  return $endpoints;
}
add_filter('rest_endpoints', 'ichitaka58_mono_hide_user_endpoints', 10, 1);

// サイトマップのユーザー一覧を消す
function ichitaka58_mono_hide_user_sitemaps($provider, $name)
{
  if ($name === 'users') return false;
  return $provider;
}
add_filter('wp_sitemaps_add_provider', 'ichitaka58_mono_hide_user_sitemaps', 10, 2);

// 作成者のユーザー名をURLに表示させない
function ichitaka58_mono_redirect_canonical($redirect_url)
{
  if (is_author()) return false;
  return $redirect_url;
}
add_filter('redirect_canonical', 'ichitaka58_mono_redirect_canonical');

// IPを取り出してtransientの名前をつくる関数
function ichitaka58_mono_login_fail_key()
{
  // クライアントのIPアドレスを取得
  $ip = $_SERVER['REMOTE_ADDR'];
  // IPアドレス毎に一意のTransientキーを作成
  $transient_key = 'ichitaka58_mono_login_fail_' . $ip;

  return $transient_key;
}

// 回数を読んで数にする
function ichitaka58_mono_get_login_attempts()
{
  return (int) get_transient(ichitaka58_mono_login_fail_key());
}

// 5以上か調べる
function ichitaka58_mono_is_login_locked()
{
  return ichitaka58_mono_get_login_attempts() >= 5;
}

// ログインのエラー文を1つにして、ユーザー名が合っているかをわからなくする
function ichitaka58_mono_replace_error_message($error_message)
{
  if (ichitaka58_mono_is_login_locked()) {
    return 'ログイン試行回数が上限を超えました。しばらくしてから再度お試しください。';
  }
  return 'ユーザー名またはパスワードが違います。';
}
add_filter('login_errors', 'ichitaka58_mono_replace_error_message');

// ログイン失敗時に回数をカウントしてtransientに保存
function ichitaka58_mono_login_failed()
{
  $attempts = ichitaka58_mono_get_login_attempts();
  // 失敗回数を1増やす
  $attempts++;
  // 30分間失敗回数を保存する
  set_transient(ichitaka58_mono_login_fail_key(), $attempts, 30 * MINUTE_IN_SECONDS);
}
add_action('wp_login_failed', 'ichitaka58_mono_login_failed');

// パスワード確認の後に失敗回数をチェックしてブロックする
function ichitaka58_mono_check_login_attempts($user, $username, $password)
{
  if (empty($username) || empty($password)) {
    return $user;
  }
  // 5回以上失敗していたらエラーを返し、ログインを拒否
  if (ichitaka58_mono_is_login_locked()) {
    return new WP_Error(
      'too_many_attempts',
      '<strong>エラー</strong>: ログイン試行回数が上限を超えました。しばらくしてから再度お試しください。'
    );
  }
  return $user;
}
add_filter('authenticate', 'ichitaka58_mono_check_login_attempts', 30, 3);

// サイトマップのPostsからWorksを消す
function ichitaka58_mono_hide_work_sitemaps($post_types)
{
  unset($post_types['work']);
  return $post_types;
}
add_filter('wp_sitemaps_post_types', 'ichitaka58_mono_hide_work_sitemaps');

// サイトマップのTaxonomiesからskillを消す
function ichitaka58_mono_hide_skill_sitemaps($taxonomies)
{
  unset($taxonomies['skill']);
  return $taxonomies;
}
add_filter('wp_sitemaps_taxonomies', 'ichitaka58_mono_hide_skill_sitemaps');

// メタタグをheadに挿入する
function ichitaka58_mono_ogp_tags()
{
  $ogp_title = get_bloginfo('name'); // サイトのタイトル
  $ogp_description = get_bloginfo('description'); // キャッチフレーズ
  $ogp_url = home_url('/'); // ホーム画面URL
  $ogp_image = get_theme_file_uri('assets/images/ogp.png'); // 画像ファイルのURL
  $twitter_image = get_theme_file_uri('assets/images/ogp-square.png'); // X用の画像ファイルのURL

  echo '<meta property="og:title" content="' . esc_attr($ogp_title) . '">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($ogp_description) . '">' . "\n";
  echo '<meta property="og:url" content="' . esc_url($ogp_url) . '">' . "\n";
  echo '<meta property="og:image" content="' . esc_url($ogp_image) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
  echo '<meta name="twitter:card" content="summary">' . "\n";
  echo '<meta name="twitter:image" content="' . esc_url($twitter_image) . '">' . "\n";
}
add_action('wp_head', 'ichitaka58_mono_ogp_tags');

// GA4のタグをheadに挿入する
function ichitaka58_mono_ga4_tag()
{
  if (is_user_logged_in()) return;
?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-JH13MYMMLM"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-JH13MYMMLM');
  </script>
<?php
}
add_action('wp_head', 'ichitaka58_mono_ga4_tag');
