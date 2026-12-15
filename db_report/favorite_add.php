<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の追加</title>
</head>
<body>
<h2>愛用武器の追加</h2>
<?php
// 前のページで選択された情報を受け取る
$player_id = $_POST["player_id"];
$weapon_name = $_POST["weapon_name"];

$con = db_connect();

// 追加する武器と同じカテゴリの武器を、そのプレイヤーが既に登録していないか調べる（条件5）
$sql = "select weapon.category, weapon.weapon_name from favorite, weapon"
	. " where favorite.weapon_name = weapon.weapon_name and favorite.player_id = $1"
	. " and weapon.category = ( select category from weapon where weapon_name = $2 )";
$result = pg_query_params( $con, $sql, array( $player_id, $weapon_name ) );

if ( pg_num_rows( $result ) > 0 ) {
	$row = pg_fetch_array( $result, 0, PGSQL_ASSOC );
	print( "プレイヤー " . h( $player_id ) . " は、カテゴリ「" . h( $row["category"] )
		. "」の愛用武器として「" . h( $row["weapon_name"] ) . "」を既に登録しています。<br>\n" );
	print( "1つのカテゴリには、1つの愛用武器しか登録できません。<br>\n" );
} else {
	// 愛用テーブルにデータを追加する
	$sql = "insert into favorite values( $1, $2 )";
	$result = @pg_query_params( $con, $sql, array( $player_id, $weapon_name ) );
	if ( $result ) {
		print( "プレイヤー " . h( $player_id ) . " の愛用武器として「" . h( $weapon_name ) . "」を追加しました。<br>\n" );
	} else {
		print( "追加に失敗しました。<br>\n" . h( pg_last_error( $con ) ) . "<br>\n" );
	}
}

pg_close( $con );
?>
<br>
<a href="favorite_list.php">一覧を表示する</a><br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
