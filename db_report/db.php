<?php
// データベースへの接続（接続文字列は自分の環境に合わせて変更する）
function db_connect() {
	$con = pg_connect( "host=localhost dbname=abcd1234 user=abcd1234" );
	if ( !$con ) {
		print( "データベースに接続できませんでした。<br>\n" );
		exit;
	}
	return $con;
}

// HTML に出力する文字列のエスケープ
function h( $str ) {
	return htmlspecialchars( $str, ENT_QUOTES, "UTF-8" );
}

// ランクの一覧（低い順）
function rank_list() {
	return array( "ルーキー", "ブロンズ", "シルバー", "ゴールド",
		"プラチナ", "ダイヤ", "マスター", "プレデター" );
}
?>
