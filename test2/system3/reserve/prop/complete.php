<?php
if ($_SESSION["mail"] == true) {

	//メールの送信先
	$sendto = "0624skyhook@gmail.com";

	//メールのタイトルを入力
	$title1 = "グーニース 船舶免許受講申込（自動返信メール）";
	$title2 = "グーニース 船舶免許受講申込（通知メール）";

	$border = "--------------------------------------------------------\n";
	$header1 = $border . $title1 . "\n" . $border . "\n";
	$header2 = $border . $title2 . "\n" . $border . "\n※申込者に下記のメールを送信しました。\n\n▼------------------------▼---------------------------▼\n\n";
	$header_common = "受講申し込みありがとうございます。\n\n";
	$header_common .= "ご質問事項などがある場合は、\n";
	$header_common .= "内容によりはお時間がかかる場合がございます。\n";
	$header_common .= "ご返信・ご連絡は順次行っております。予めご了承ください。\n\n";
	$header_common .= "なお、二週間経っても返信・連絡がない場合は\n";
	$header_common .= "何らかの原因により届いていない可能性がございます。\n";
	$header_common .= "お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。\n\n";
	$header_common .= "愛知県船舶免許グーニース（担当 杉浦）\n";
	$header_common .= "携帯番号：090-7432-4607\n";
	$header_common .= "E-mail : info@gunice.jp\n\n";
	$header_common .= "========================================================\n";
	$header_common .= "送信内容\n";
	$header_common .= "========================================================\n\n";

	//フッター
	$footer = "\n\n" . $border;
	$footer .= "愛知県船舶免許グーニース事務局\n";
	$footer .= "TEL・FAX：052-381-9762\n";
	$footer .= "携帯番号：090-7432-4607（担当 杉浦）\n";
	$footer .= "E-mail : info@gunice.jp\n" . $border;

	//送信者
	if ($_SESSION["mail"] != "") {
		$head1 = "From: " . $sendto;
		$head2 = "From: " . $_SESSION["mail"];
	}

	//DBに書き込み
	$user_yoyakuid = explode("<>", $_SESSION["id"]);

	require(dirname(__FILE__) . "/../../connect_db.php");
	try {
		$pdo = new PDO($dsn, $user, $password);
		$pdo->query("set names utf8");
		$sql = 'select * from coursetbl where delflg = 0 and id=?';
		$sql_update = 'update coursetbl set reserve_cnt=:cnt where id=:id';

		foreach ($user_yoyakuid as $temp_id) {
			$read_gakka_id = $pdo->prepare($sql);
			$read_gakka_id->execute(array($temp_id));
			$row = $read_gakka_id->fetch(PDO::FETCH_ASSOC);
			$temp_reserve_cnt = $row["reserve_cnt"] + 1;

			$complete = $pdo->prepare($sql_update);
			$complete->bindParam(':cnt', $temp_reserve_cnt, PDO::PARAM_INT);
			$complete->bindValue(':id', $temp_id, PDO::PARAM_INT);
			$complete->execute();
		}
		$pdo = null;
		$result = true;
		//接続終了

	}

	//接続に失敗した際のエラー処理
	catch (PDOException $e) {
		print('エラーが発生しました。:' . $e->getMessage());
		$result = false;
		die();
	}



	//DBに書き込み成功した場合メール送信処理
	if ($result != false) {

		$user_course = $_SESSION["user_course"];
		require_once(dirname(__FILE__) . "/database_general.php");

		$yoyaku_source = "【学科教習】\n" . class_write('gakka', $_SESSION["user_gakka"]);
		if ($user_course != "1_s") {
			if ($user_course == "2_2" || $user_course == "2_3") {
				$yoyaku_source .= "\n【学科・実技教習】\n";
			} else {
				$yoyaku_source .= "\n【実技教習】\n";
			}
			$yoyaku_source .= class_write('jitsugi', $_SESSION["user_jitsugi"]);
		}

		$yoyaku_source = str_replace("<strong>", "", $yoyaku_source);
		$yoyaku_source = str_replace("</strong>", "", $yoyaku_source);
		$yoyaku_source = str_replace("<br />", "\n", $yoyaku_source);
		$yoyaku_source = str_replace("&nbsp;", " ", $yoyaku_source);

		$areas = area_write($_SESSION["user_area"], 'mail', $user_course);


		//メール本文
		$mess = $header_common;
		$mess .= "■コース：" . $_SESSION["user_course_text"] . "\n";
		$mess .= "■会場：\n" . $areas . "\n";
		$mess .= "■受講日：\n" . $yoyaku_source . "\n";
		$mess .= "■お名前：" . $_SESSION["name"] . "\n";
		$mess .= "■ふりがな：" . $_SESSION["kana"] . "\n";
		$mess .= "■年齢：" . $_SESSION["age"] . "歳\n";
		$mess .= "■性別：" . $_SESSION["sex"] . "\n";
		$mess .= "■郵便番号：" . $_SESSION["zip1"] . "-" . $_SESSION["zip2"] . "\n";
		$mess .= "■住所：" . $_SESSION["state"] . $_SESSION["address1"] . $_SESSION["address2"] . "\n";
		$mess .= "■連絡先電話番号：" . $_SESSION["tel1"] . "-" . $_SESSION["tel2"] . "-" . $_SESSION["tel3"] . "\n";
		$mess .= "■メールアドレス：" . $_SESSION["mail"] . "\n";
		$mess .= "■現在所有する免許の種類：" . $_SESSION["license"] . "\n";
		$mess .= "■申込受講日：" . $_SESSION["attend_day"] . "\n";
		$mess .= "■備考その他お問い合わせ：" . $_SESSION["comment"] . "\n";
		$mess .= $footer;

		//送信処理
		mb_language("Ja");
		mb_internal_encoding("utf-8");
		mb_send_mail($_SESSION["mail"], $title1, $header1 . $mess, $head1, "-f " . $sendto);		//管理者→客に
		mb_send_mail($sendto, $title2, $header2 . $mess, $head2, "-f " . $_SESSION["mail"]);		//客→管理者に
		$_SESSION = array();

		echo '<div id="complete">';
		echo '<p><strong>受講申し込みありがとうございます。</strong></p>';
		echo '<p>ご質問事項などがある場合は、内容によりはお時間がかかる場合がございます。<br />';
		echo 'ご返信・ご連絡は順次行っております。予めご了承ください。</p>';
		echo '<p>なお、二週間経っても返信・連絡がない場合は何らかの原因により届いていない可能性がございます。<br />';
		echo 'お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。</p>';
		echo '<p>愛知県船舶免許グーニース（担当 杉浦）<br />';
		echo '携帯番号：<strong>090-7432-4607</strong><br />';
		echo 'E-mail : <strong>info@gunice.jp</strong></p>';
		echo '</div><!-- END #complate -->';
	} else {
		echo '<p>送信処理中にエラーが発生しました。<br />';
		echo 'お手数ですが、最初からやり直して下さい。<p>';
	}
} else {
	echo '<p>エラーが発生しました。<br />';
	echo 'お手数ですが、最初からやり直して下さい。<p>';
}
