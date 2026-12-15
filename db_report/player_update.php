<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>プレイヤー情報の更新</title>
</head>
<body>
<h2>プレイヤー情報の更新</h2>
<?php
// 前のページのフォームに入力された情報を受け取る
$player_id = $_POST["player_id"];
$name = trim( $_POST["name"] );
$player_rank = $_POST["player_rank"];

// プレイヤー名が1文字以上16文字以下であることを確認する
if ( mb_strlen( $name, "UTF-8" ) < 1 || mb_strlen( $name, "UTF-8" ) > 16 ) {
	print( "プレイヤー名は1文字以上16文字以下で入力してください。<br>\n" );
} else {
	$con = db_connect();

	// プレイヤーテーブルのデータを更新する
	$sql = "update player set name = $1, player_rank = $2 where player_id = $3";
	$result = @pg_query_params( $con, $sql, array( $name, $player_rank, $player_id ) );
	if ( $result && pg_affected_rows( $result ) == 1 ) {
		print( "プレイヤー " . h( $player_id ) . " の情報を、プレイヤー名「" . h( $name )
			. "」、ランク「" . h( $player_rank ) . "」に更新しました。<br>\n" );
	} else {
		print( "更新に失敗しました。<br>\n" . h( pg_last_error( $con ) ) . "<br>\n" );
	}

	pg_close( $con );
}
?>
<br>
<a href="favorite_list.php">一覧を表示する</a><br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
