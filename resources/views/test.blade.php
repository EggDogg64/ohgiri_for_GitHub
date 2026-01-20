
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>Open Graph protocol 解説テスト</title>
  <meta name="description" content="OGPとintent/tweetのテスト用ページです。">

  <!-- OGP -->
  <meta property="og:type" content="article">
  <meta property="og:title" content="Open Graph protocol 解説テスト">
  <meta property="og:description" content="実在する画像とURLを使ったOGPテストページです。">
  <meta property="og:url" content="https://ja.wikipedia.org/wiki/Open_Graph_protocol">
  <meta property="og:image" content="{{  asset('storage/' .  'test_images/sample.jpg') }}">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
   @vite(['resources/css/app.css','resources/js/app.js',])
</head>

<body>
      <x-nav-component/>
  <h1>OGP + intent/tweet テスト</h1>
  <p>このページはXシェア確認用です。</p>

  <a
    href="https://x.com/intent/tweet?text=OGP%E3%81%AE%E5%8B%95%E4%BD%9C%E3%83%86%E3%82%B9%E3%83%88&url=https://ja.wikipedia.org/wiki/Open_Graph_protocol"
    target="_blank"
    rel="noopener noreferrer"
  >
    Xでシェア
  </a>
</body>
</html>

