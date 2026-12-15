<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の削除</title>
</head>
<body>
<h2>愛用武器の削除</h2>
<?php
// 前のページで選択された値を、プレイヤーIDと武器名に分ける
list( $player_id, $weapon_name ) = explode( ",", $_POST["key"], 2 );

$con = db_connect();

// そのプレイヤーが登録している愛用武器の数を調べる（条件5：1つ以上の愛用武器を登録する）
$sql = "select count(*) from favorite where player_id = $1";
$result = pg_query_params( $con, $sql, array( $player_id ) );
$count = pg_fetch_result( $result, 0, 0 );

if ( $count <= 1 ) {
	print( "プレイヤー " . h( $player_id ) . " の愛用武器は「" . h( $weapon_name ) . "」の1つだけのため、削除できません。<br>\n" );
	print( "各プレイヤーは、1つ以上の愛用武器を登録する必要があります。<br>\n" );
} else {
	// 愛用テーブルからデータを削除する
	$sql = "delete from favorite where player_id = $1 and weapon_name = $2";
	$result = pg_query_params( $con, $sql, array( $player_id, $weapon_name ) );
	if ( $result && pg_affected_rows( $result ) == 1 ) {
		print( "プレイヤー " . h( $player_id ) . " の愛用武器「" . h( $weapon_name ) . "」を削除しました。<br>\n" );
	} else {
		print( "削除に失敗しました。<br>\n" );
	}
}

pg_close( $con );
?>
<br>
<a href="favorite_list.php">一覧を表示する</a><br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
