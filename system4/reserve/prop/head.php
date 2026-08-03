<?php
session_start();

if (!isset($_SESSION["kakuyasu_error"])) {
	$_SESSION["kakuyasu_error"] = "";
}

switch ($_GET["p"]) {
	case "check":
	case "complete":
	case "start":
		$post_flg = htmlspecialchars($_GET['p'], ENT_QUOTES);
		break;
	default:
		$post_flg = "start";
		break;
}

if ($post_flg == "start") {
	//フォームの開始

	//GETされたIDがあるかDBをチェックする

	$getted_id = htmlspecialchars($_GET['id'], ENT_QUOTES);
	if (empty($getted_id)) {
		//IDの指定がなければ元ページに戻す
		header("Location: kakuyasu.php");
		exit();
	} else {
		//IDが存在するか確認する
		//DBにIDがあり、その日付が有効(削除状態でない・申し込みまで猶予がある・参加人数の枠がある)
		require(dirname(__FILE__) . "/../../connect_db.php");
		try {
			//データーベースに接続
			$pdo = new PDO($dsn, $user, $password); // array(PDO::ATTR_PERSISTENT => true))
			$sql = 'select * from kakuyasutbl where delflg = 0 and id = :id and date >= DATE_ADD(CURRENT_DATE, INTERVAL 3  WEEK) and reserve_limit-reserve_cnt >= 1';
			$stmt = $pdo->prepare($sql);
			$stmt->bindValue(':id', $getted_id);
			$stmt->execute();
			//接続終了
			$pdo = null;
		}
		//接続に失敗した際のエラー処理
		catch (PDOException $e) {
			print('エラーが発生しました。:' . $e->getMessage());
			die();
		}


		if (!empty($stmt)) {
			$_SESSION["attend_id"] = $getted_id;
		}
	}
}

if ($post_flg == "check") {
	$getted_id = htmlspecialchars($_POST['attend_id'], ENT_QUOTES);
	if (empty($getted_id)) {
		//IDの指定がなければ元ページに戻す
		header("Location: http://gunice.jp/kakuyasu.php");
		exit();
	} else {
		//IDが存在するか確認する
		//DBにIDがあり、その日付が有効(削除状態でない・申し込みまで猶予がある・参加人数の枠がある)
		require(dirname(__FILE__) . "/../../connect_db.php");
		try {
			//データーベースに接続
			$pdo = new PDO($dsn, $user, $password); // array(PDO::ATTR_PERSISTENT => true))
			$sql = 'select * from kakuyasutbl where delflg = 0 and id = :id and date >= DATE_ADD(CURRENT_DATE, INTERVAL 3  WEEK) and reserve_limit-reserve_cnt >= 1';
			$stmt = $pdo->prepare($sql);
			$stmt->bindValue(':id', $getted_id);
			$stmt->execute();
			//接続終了
			$pdo = null;
		}
		//接続に失敗した際のエラー処理
		catch (PDOException $e) {
			print('エラーが発生しました。:' . $e->getMessage());
			die();
		}


		if (!empty($stmt)) {
			$_SESSION["attend_id"] = $getted_id;
		} else {
			//IDの指定がなければ元ページに戻す
			header("Location: kakuyasu.php");
			exit();
		}
	}
	require(dirname(__FILE__) . "/input_check.php");
}
