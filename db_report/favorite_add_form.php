<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の追加</title>
</head>
<body>
<h2>愛用武器の追加</h2>
<form action="favorite_add.php" method="post">
<?php
$con = db_connect();

// プレイヤーの選択肢を、プレイヤーテーブルから作成する
$result = pg_query( $con, "select player_id, name from player order by player_id" );
print( "プレイヤー：<select name=\"player_id\">\n" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	print( "<option value=\"" . h( $row["player_id"] ) . "\">"
		. h( $row["player_id"] . " " . $row["name"] ) . "</option>\n" );
}
print( "</select><br><br>\n" );

// 武器の選択肢を、武器テーブルから作成する（カテゴリごとにまとめて表示する）
$result = pg_query( $con, "select weapon_name, category, ammo from weapon order by category, weapon_name" );
print( "武器：<select name=\"weapon_name\">\n" );
$prev_category = "";
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	if ( $row["category"] != $prev_category ) {
		if ( $prev_category != "" ) {
			print( "</optgroup>\n" );
		}
		print( "<optgroup label=\"" . h( $row["category"] ) . "\">\n" );
		$prev_category = $row["category"];
	}
	print( "<option value=\"" . h( $row["weapon_name"] ) . "\">"
		. h( $row["weapon_name"] . "（" . $row["ammo"] . "）" ) . "</option>\n" );
}
print( "</optgroup>\n</select><br><br>\n" );

pg_close( $con );
?>
<input type="submit" value="追加">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
