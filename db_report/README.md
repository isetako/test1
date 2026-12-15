# データベース演習 第2回提出 作業メモ

## ファイル

| ファイル | 内容 |
|---|---|
| `report.tex` | レポート本体（1〜3章） |
| `create_tables.sql` | 3つのテーブルの作成 |
| `player_data.txt` / `weapon_data.txt` / `favorite_data.txt` | 初期データ（この順に `\copy` する） |
| `db.php` ほか `*.php`, `menu.html` | Webインターフェース（`~/public_html/` に置く） |

## 1. サーバに置く

1. `menu.html`、`db.php`、すべての `*.php` を `~/public_html/` にコピーする。
2. `db.php` の4行目の接続文字列（`host=localhost dbname=abcd1234 user=abcd1234`）を、授業で指定された自分の設定に書き換える。
   **これを変えると db.php の行番号がずれるので、1行に収めること。**
3. ブラウザで `http://db.tom.ai.kyutech.ac.jp/~アカウント名/menu.html` を開いて動作確認する。
4. `report.tex` の3.1節にある `~????` を自分のアカウント名に置き換える。

PHPファイルを書き換えた場合は、report.tex 3章の「○〜○行目」を確認し直すこと。

## 2. スクリーンショット（この順番で撮る）

順番どおりに操作すると、データの状態とレポートの説明が一致する。
画像は report.tex と同じフォルダに、下のファイル名で保存する（無い間は枠だけが表示される）。

| 順 | ファイル名 | 操作 |
|---|---|---|
| 1 | `menu.png` | メニューページ |
| 2 | `favorite_list.png` | 一覧表示（初期状態、18件） |
| 3 | `favorite_add1.png` | 追加フォームで「P006 タナカ」と「EVA-8」を選択した状態 |
| 4 | `favorite_add2.png` | 追加結果 |
| 5 | `favorite_add3.png` | 一覧（P006 に EVA-8 が増えている） |
| 6 | `favorite_add_error.png` | 「P001」に「フラットライン」を追加しようとしたときのエラー |
| 7 | `favorite_delete1.png` | 削除フォームで「P006 EVA-8」を選択した状態 |
| 8 | `favorite_delete2.png` | 削除結果 |
| 9 | `favorite_delete3.png` | 一覧（EVA-8 が消えている） |
| 10 | `player_update1.png` | 更新の選択で「P005」を選択した状態 |
| 11 | `player_update2.png` | 入力フォーム（現在の値が表示された直後） |
| 12 | `player_update3.png` | ランクを「ブロンズ」に変えた状態 |
| 13 | `player_update4.png` | 更新結果 |
| 14 | `player_update5.png` | 一覧（P005 がブロンズになっている） |
| 15 | `favorite_search1-1.png` | 検索フォーム：カテゴリ「スナイパー」、他はそのまま |
| 16 | `favorite_search1-2.png` | 結果（P003 ロングボウ、P008 センチネルの2件） |
| 17 | `favorite_search2-1.png` | 検索フォーム：弾薬「ライト」、ランク「ゴールド」以上「ダイヤ」以下 |
| 18 | `favorite_search2-2.png` | 結果（4件） |
| 19 | `player_add1.png` | 追加フォーム：P009 / new_player / ゴールド / ボセック |
| 20 | `player_add2.png` | 追加結果 |
| 21 | `player_add3.png` | 一覧（P009 が増えている） |

## 3. コンパイル

```
platex report.tex
platex report.tex
dvipdfmx report.dvi
```

`report.tex` の先頭に日本語フォントを埋め込む設定を入れてある。
Acrobat などの「プロパティ → フォント」で、HaranoAji… に「埋め込みサブセット」と表示されていれば OK。
