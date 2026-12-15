<?php require_once( "db.php" ); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>愛用武器の検索結果</title>
</head>
<body>
<h2>愛用武器の検索結果</h2>
<?php
// 前のページで選択された検索条件を受け取る
$category = $_POST["category"];
$ammo = $_POST["ammo"];
$rank_min = (int)$_POST["rank_min"];
$rank_max = (int)$_POST["rank_max"];

// 3つのテーブルを結合する基本のSQL文
$sql = "select player.player_id, player.name, player.player_rank, weapon.category, weapon.weapon_name, weapon.ammo"
	. " from player, favorite, weapon"
	. " where player.player_id = favorite.player_id and favorite.weapon_name = weapon.weapon_name";
$params = array();

// カテゴリが指定された場合は、カテゴリの条件を追加する
if ( $category != "ALL" ) {
	$params[] = $category;
	$sql .= " and weapon.category = $" . count( $params );
}
// 弾薬が指定された場合は、弾薬の条件を追加する
if ( $ammo != "ALL" ) {
	$params[] = $ammo;
	$sql .= " and weapon.ammo = $" . count( $params );
}
// ランクの範囲に含まれるランクを列挙して、ランクの条件を追加する
$ranks = array();
foreach ( rank_list() as $i => $rank ) {
	if ( $rank_min <= $i && $i <= $rank_max ) {
		$params[] = $rank;
		$ranks[] = "$" . count( $params );
	}
}
if ( count( $ranks ) == 0 ) {
	$ranks[] = "null";
}
$sql .= " and player.player_rank in ( " . implode( ", ", $ranks ) . " )";
$sql .= " order by player.player_id, weapon.category";

// 検索条件を表示する
$rank_names = rank_list();
print( "<p>検索条件：カテゴリ「" . ( $category == "ALL" ? "すべて" : h( $category ) ) . "」、"
	. "弾薬「" . ( $ammo == "ALL" ? "すべて" : h( $ammo ) ) . "」、"
	. "ランク「" . h( $rank_names[$rank_min] ) . "」以上「" . h( $rank_names[$rank_max] ) . "」以下</p>\n" );

$con = db_connect();
$result = pg_query_params( $con, $sql, $params );
$rows = pg_num_rows( $result );

if ( $rows == 0 ) {
	print( "条件に一致する愛用武器はありません。<br>\n" );
} else {
	print( "<table border=\"1\">\n" );
	print( "<tr><th>プレイヤーID</th><th>プレイヤー名</th><th>ランク</th><th>カテゴリ</th><th>武器名</th><th>弾薬</th></tr>\n" );
	for ( $i = 0; $i < $rows; $i++ ) {
		$row = pg_fetch_array( $result, $i, PGSQL_ASSOC );
		print( "<tr><td>" . h( $row["player_id"] ) . "</td><td>" . h( $row["name"] ) . "</td>" );
		print( "<td>" . h( $row["player_rank"] ) . "</td><td>" . h( $row["category"] ) . "</td>" );
		print( "<td>" . h( $row["weapon_name"] ) . "</td><td>" . h( $row["ammo"] ) . "</td></tr>\n" );
	}
	print( "</table>\n" );
	print( "<p>{$rows} 件見つかりました。</p>\n" );
}

pg_close( $con );
?>
<a href="favorite_search_form.php">検索条件を変更する</a><br>
<a href="menu.html">メニューに戻る</a>
</body>
</html>
