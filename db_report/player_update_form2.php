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
// 前のページで選択されたプレイヤーIDを受け取る
$player_id = $_POST["player_id"];

$con = db_connect();

// 選択されたプレイヤーの現在の情報を取得する
$sql = "select player_id, name, player_rank from player where player_id = $1";
$result = pg_query_params( $con, $sql, array( $player_id ) );
$row = pg_fetch_array( $result, 0, PGSQL_ASSOC );

pg_close( $con );
?>
<p>変更したい項目を書き換えて、更新ボタンを押してください。</p>
<form action="player_update.php" method="post">
<input type="hidden" name="player_id" value="<?php print( h( $row["player_id"] ) ); ?>">
プレイヤーID：<?php print( h( $row["player_id"] ) ); ?><br><br>
プレイヤー名：<input type="text" name="name" maxlength="16" value="<?php print( h( $row["name"] ) ); ?>"><br><br>
ランク：<select name="player_rank">
<?php
// 現在のランクを選択された状態にして、ランクの選択肢を表示する
foreach ( rank_list() as $rank ) {
	$selected = ( $rank == $row["player_rank"] ) ? " selected" : "";
	print( "<option value=\"" . h( $rank ) . "\"{$selected}>" . h( $rank ) . "</option>\n" );
}
?>
</select><br><br>
<input type="submit" value="更新">
</form>
<br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
