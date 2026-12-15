<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の削除</title>
</head>
<body>
<h2>愛用武器の削除</h2>
<p>削除する愛用武器を選択してください。</p>
<form action="favorite_delete.php" method="post">
<?php
$con = db_connect();

// 登録されている愛用武器の一覧を取得する
$sql = "select player.player_id, player.name, weapon.category, weapon.weapon_name"
	. " from player, favorite, weapon"
	. " where player.player_id = favorite.player_id and favorite.weapon_name = weapon.weapon_name"
	. " order by player.player_id, weapon.category";
$result = pg_query( $con, $sql );

print( "<table border=\"1\">\n" );
print( "<tr><th>選択</th><th>プレイヤーID</th><th>プレイヤー名</th><th>カテゴリ</th><th>武器名</th></tr>\n" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	// 主キーであるプレイヤーIDと武器名を、カンマで区切ってラジオボタンの値とする
	$value = $row["player_id"] . "," . $row["weapon_name"];
	print( "<tr><td><input type=\"radio\" name=\"key\" value=\"" . h( $value ) . "\""
		. ( $i == 0 ? " checked" : "" ) . "></td>" );
	print( "<td>" . h( $row["player_id"] ) . "</td><td>" . h( $row["name"] ) . "</td>" );
	print( "<td>" . h( $row["category"] ) . "</td><td>" . h( $row["weapon_name"] ) . "</td></tr>\n" );
}
print( "</table>\n" );

pg_close( $con );
?>
<br>
<input type="submit" value="削除">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
