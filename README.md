# eloquent-app-practice

## 概要
COACHTECH 教材 Tutorial 9-4「Eloquent ORM ハンズオン演習」で作成した成果物です。
ブログの新規作成・編集・削除

## 使用技術
- PHP 8.x
- Laravel 10.x
- Eloquent ORM
- MySQL
- ClaudeCode

## 学んだこと
- （**自分の言葉で2〜3項目書きましょう**）
- $fillable 登録を許可する項目をあらかじめ指定する
- $casts 文字列データを日時データに変換する
- $posts = Post::latest()->all(); all()は全件取得のときのみ
- create()やupdate()は引数に配列を入力する

## 動作確認
（**どうやって動かして確認するかを記載してください**）
http://localhost/posts