create table player(
	player_id varchar(4) not null,
	name varchar(16) not null,
	player_rank varchar(10) not null,
	primary key( player_id ),
	check ( player_rank in ( 'ルーキー', 'ブロンズ', 'シルバー', 'ゴールド',
		'プラチナ', 'ダイヤ', 'マスター', 'プレデター' ) )
);
create table weapon(
	weapon_name varchar(20) not null,
	category varchar(10) not null,
	ammo varchar(10) not null,
	primary key( weapon_name ),
	check ( category in ( 'AR', 'SMG', 'LMG', 'マークスマン',
		'スナイパー', 'ショットガン', 'ピストル' ) ),
	check ( ammo in ( 'ライト', 'ヘビー', 'エネルギー',
		'ショットガン', 'スナイパー', 'アロー' ) )
);
create table favorite(
	player_id varchar(4) not null,
	weapon_name varchar(20) not null,
	primary key( player_id, weapon_name ),
	foreign key( player_id ) references player( player_id ),
	foreign key( weapon_name ) references weapon( weapon_name )
);
