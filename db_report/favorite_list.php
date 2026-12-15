<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の一覧</title>
</head>
<body>
<h2>愛用武器の一覧</h2>
<?php
$con = db_connect();

// プレイヤー・愛用・武器の3つのテーブルを結合して、愛用武器の一覧を取得する
$sql = "select player.player_id, player.name, player.player_rank, weapon.category, weapon.weapon_name, weapon.ammo"
	. " from player, favorite, weapon"
	. " where player.player_id = favorite.player_id and favorite.weapon_name = weapon.weapon_name"
	. " order by player.player_id, weapon.category";
$result = pg_query( $con, $sql );
$rows = pg_num_rows( $result );

print( "<table border=\"1\">\n" );
print( "<tr><th>プレイヤーID</th><th>プレイヤー名</th><th>ランク</th><th>カテゴリ</th><th>武器名</th><th>弾薬</th></tr>\n" );
$prev_id = "";
for ( $i = 0; $i < $rows; $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	print( "<tr>" );
	// 直前の行と同じプレイヤーであれば、プレイヤーの情報は表示しない
	if ( $row["player_id"] != $prev_id ) {
		print( "<td>" . h( $row["player_id"] ) . "</td>" );
		print( "<td>" . h( $row["name"] ) . "</td>" );
		print( "<td>" . h( $row["player_rank"] ) . "</td>" );
	} else {
		print( "<td></td><td></td><td></td>" );
	}
	print( "<td>" . h( $row["category"] ) . "</td>" );
	print( "<td>" . h( $row["weapon_name"] ) . "</td>" );
	print( "<td>" . h( $row["ammo"] ) . "</td>" );
	print( "</tr>\n" );
	$prev_id = $row["player_id"];
}
print( "</table>\n" );
print( "<p>登録件数：{$rows} 件</p>\n" );

pg_close( $con );
?>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
