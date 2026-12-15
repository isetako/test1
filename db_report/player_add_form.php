<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>プレイヤーの追加</title>
</head>
<body>
<h2>プレイヤーの追加</h2>
<p>追加するプレイヤーの情報と、最初に登録する愛用武器を入力してください。</p>
<form action="player_add.php" method="post">
プレイヤーID：<input type="text" name="player_id" maxlength="4" size="6">（例：P009）<br><br>
プレイヤー名：<input type="text" name="name" maxlength="16"><br><br>
ランク：<select name="player_rank">
<?php
foreach ( rank_list() as $rank ) {
	print( "<option value=\"" . h( $rank ) . "\">" . h( $rank ) . "</option>\n" );
}
?>
</select><br><br>
愛用武器：<select name="weapon_name">
<?php
$con = db_connect();

// 武器の選択肢を、武器テーブルから作成する
$result = pg_query( $con, "select weapon_name, category from weapon order by category, weapon_name" );
for ( $i = 0; $i < pg_num_rows( $result ); $i++ ) {
	$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
	print( "<option value=\"" . h( $row["weapon_name"] ) . "\">"
		. h( $row["category"] . "：" . $row["weapon_name"] ) . "</option>\n" );
}

pg_close( $con );
?>
</select><br><br>
<input type="submit" value="追加">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
