# ichitaka58.site

WordPress の自作クラシックテーマと自作プラグインで作った、個人のポートフォリオサイトです。

https://ichitaka58.site

## 概要

- テーマ・プラグインともに、ブロックテーマやページビルダーを使わず PHP で作成
- ローカル開発環境は Docker Compose で構築
- 制作実績や Qiita 記事を、WordPress の管理画面や API から取得して表示

## 主な機能

### テーマ（themes/ichitaka58-mono）

- トップページ：Hero / About / Skills / Works / Articles / Contact の 1 ページ構成
- About：固定ページ（スラッグ `about`）の本文を読み込んで表示
- Skills：カスタマイザーで「使用頻度が高いもの」「アプリで使用経験あり」を編集
- GitHub の草（コントリビューション）を表示
- スマートフォン用のハンバーガーメニュー（JavaScript）
- OGP / X カードのメタタグ出力
- プライバシーポリシーページ（`page-privacy-policy.php`）とフッターのリンク
- Google アナリティクス 4（GA4）の計測タグ
- 404 ページ

### プラグイン

- **ichitaka58 Works**（plugins/ichitaka58-works）
  - 制作実績用のカスタム投稿タイプ `work` と、使用技術用のタクソノミー `skill`（Skills）を追加
  - 投稿画面に、GitHub URL と Demo URL の入力欄を追加
- **ichitaka58 Qiita Articles**（plugins/ichitaka58-qiita）
  - Qiita API から自分の記事一覧を取得し、ショートコード `[ichitaka58_qiita]` で表示

### セキュリティ対策

- ログイン試行回数の制限（一定回数失敗すると一時的にロック）
- ユーザー名が分かる REST API・サイトマップ・著者ページを非公開に
- 2 段階認証（Two Factor プラグイン）

## 使用技術

- WordPress（PHP）
- MySQL 8.4
- Docker Compose / phpMyAdmin / WP-CLI
- HTML / CSS / JavaScript

## ローカルでの起動方法

1. `.env.example` をコピーして `.env` を作り、DB の名前・ユーザー・パスワードを書く
2. コンテナを起動する

   ```
   docker compose up -d
   ```

3. ブラウザで開く
   - WordPress：http://localhost:8080
   - phpMyAdmin：http://localhost:8081
4. 管理画面で、テーマ `ichitaka58-mono` とプラグイン 2 つを有効化する

## ディレクトリ構成

- themes/ichitaka58-mono：自作のクラシックテーマ（現在サイトで使用中）
- themes/ichitaka58：最初に作った子テーマ（親：Twenty Twenty-Five。現在は未使用）
- plugins/ichitaka58-works：Works（制作実績）プラグイン
- plugins/ichitaka58-qiita：Qiita 記事一覧プラグイン
- php/uploads.ini：アップロード上限の設定（16MB）
