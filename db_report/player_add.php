<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>プレイヤーの追加</title>
</head>
<body>
<h2>プレイヤーの追加</h2>
<?php
// 前のページのフォームに入力された情報を受け取る
$player_id = trim( $_POST["player_id"] );
$name = trim( $_POST["name"] );
$player_rank = $_POST["player_rank"];
$weapon_name = $_POST["weapon_name"];

// 入力値がドメインを満たしているか確認する
if ( !preg_match( "/^P[0-9]{3}$/", $player_id ) ) {
	print( "プレイヤーIDは「P」と3桁の数字で入力してください（例：P009）。<br>\n" );
} else if ( mb_strlen( $name, "UTF-8" ) < 1 || mb_strlen( $name, "UTF-8" ) > 16 ) {
	print( "プレイヤー名は1文字以上16文字以下で入力してください。<br>\n" );
} else {
	$con = db_connect();

	// プレイヤーと最初の愛用武器を、1つのトランザクションとして追加する
	pg_query( $con, "begin" );
	$result1 = @pg_query_params( $con, "insert into player values( $1, $2, $3 )",
		array( $player_id, $name, $player_rank ) );
	$result2 = $result1 ? @pg_query_params( $con, "insert into favorite values( $1, $2 )",
		array( $player_id, $weapon_name ) ) : false;

	if ( $result1 && $result2 ) {
		pg_query( $con, "commit" );
		print( "プレイヤー " . h( $player_id ) . "（" . h( $name ) . "）を追加し、愛用武器として「"
			. h( $weapon_name ) . "」を登録しました。<br>\n" );
	} else {
		$error = pg_last_error( $con );
		pg_query( $con, "rollback" );
		print( "追加に失敗しました（同じプレイヤーIDが既に存在する可能性があります）。<br>\n" );
		print( h( $error ) . "<br>\n" );
	}

	pg_close( $con );
}
?>
<br>
<a href="favorite_list.php">一覧を表示する</a><br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
