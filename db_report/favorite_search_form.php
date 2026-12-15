<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の検索</title>
</head>
<body>
<h2>愛用武器の検索</h2>
<p>条件を選択して、愛用武器を登録しているプレイヤーを検索します。</p>
<form action="favorite_search_result.php" method="post">
<?php
$con = db_connect();

// カテゴリの選択肢を、武器テーブルから動的に作成する
$result = pg_query( $con, "select distinct category from weapon order by category" );
print( "カテゴリ：<select name=\"category\">\n<option value=\"ALL\">すべてのカテゴリ</option>\n" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$category = pg_fetch_result( $result, $i, 0 );
	print( "<option value=\"" . h( $category ) . "\">" . h( $category ) . "</option>\n" );
}
print( "</select><br><br>\n" );

// 弾薬の選択肢を、武器テーブルから動的に作成する
$result = pg_query( $con, "select distinct ammo from weapon order by ammo" );
print( "弾薬：<select name=\"ammo\">\n<option value=\"ALL\">すべての弾薬</option>\n" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$ammo = pg_fetch_result( $result, $i, 0 );
	print( "<option value=\"" . h( $ammo ) . "\">" . h( $ammo ) . "</option>\n" );
}
print( "</select><br><br>\n" );

pg_close( $con );

// ランクの範囲の選択肢を作成する
print( "ランク：<select name=\"rank_min\">\n" );
foreach ( rank_list() as $i => $rank ) {
	print( "<option value=\"{$i}\">" . h( $rank ) . "</option>\n" );
}
print( "</select> 以上 <select name=\"rank_max\">\n" );
foreach ( rank_list() as $i => $rank ) {
	$selected = ( $i == count( rank_list() ) - 1 ) ? " selected" : "";
	print( "<option value=\"{$i}\"{$selected}>" . h( $rank ) . "</option>\n" );
}
print( "</select> 以下<br><br>\n" );
?>
<input type="submit" value="検索">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
