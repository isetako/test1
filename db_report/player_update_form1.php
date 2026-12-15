<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>プレイヤー情報の更新</title>
</head>
<body>
<h2>プレイヤー情報の更新</h2>
<p>更新するプレイヤーを選択してください。</p>
<form action="player_update_form2.php" method="post">
<?php
$con = db_connect();

// プレイヤーの一覧を取得する
$result = pg_query( $con, "select player_id, name, player_rank from player order by player_id" );

print( "<table border=\"1\">\n" );
print( "<tr><th>選択</th><th>プレイヤーID</th><th>プレイヤー名</th><th>ランク</th></tr>\n" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	print( "<tr><td><input type=\"radio\" name=\"player_id\" value=\"" . h( $row["player_id"] ) . "\""
		. ( $i == 0 ? " checked" : "" ) . "></td>" );
	print( "<td>" . h( $row["player_id"] ) . "</td><td>" . h( $row["name"] ) . "</td>" );
	print( "<td>" . h( $row["player_rank"] ) . "</td></tr>\n" );
}
print( "</table>\n" );

pg_close( $con );
?>
<br>
<input type="submit" value="選択">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
