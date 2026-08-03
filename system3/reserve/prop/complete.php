<?php
if (!isset($_SESSION["mail"])) {
	echo '<p>エラーが発生しました。<br />';
	echo 'お手数ですが、最初からやり直して下さい。<p>';
	exit;
}
if ($_SESSION["mail"] == true) {

	//メールの送信先
	$sendto = "info@gunice.jp";
	//$sendto = "0624skyhook@gmail.com";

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
	$footer .= "TEL・FAX：052-304-8483\n";
	$footer .= "携帯番号：090-7432-4607（担当 杉浦）\n";
	$footer .= "E-mail : info@gunice.jp\n" . $border;

	//送信者
	if ($_SESSION["mail"] != "") {
		$head1 = "From: " . $sendto;
		$head2 = "From: " . $_SESSION["mail"];
	}

	//DBに書き込み
	$tsukakka_id = isset($_SESSION['user_tsukakka']) ? $_SESSION['user_tsukakka'] : '';
	$_SESSION["id"] = $_SESSION['user_gakka'] . "<>" . $_SESSION['user_jitsugi'] . "<>" . $tsukakka_id;
	$user_yoyakuid = explode("<>", $_SESSION["id"]);

	require(dirname(__FILE__) . "/../../connect_db.php");
	try {
		$pdo = new PDO($dsn, $user, $password);
		$pdo->query("set names utf8");
		$pdo->query("set names utf8");
		$sql = 'select * from coursetbl where delflg = 0 and id=?';
		$sql_update = 'update coursetbl set reserve_cnt=reserve_cnt+1 where id=:id';

		foreach ($user_yoyakuid as $temp_id) {
			$read_gakka_id = $pdo->prepare($sql);
			$read_gakka_id->execute(array($temp_id));
			$row = $read_gakka_id->fetch(PDO::FETCH_ASSOC);

			$complete = $pdo->prepare($sql_update);
			$complete->bindValue('id', $temp_id, PDO::PARAM_INT);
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

	if ($_SESSION['payment'] == "銀行振込" || $_SESSION['payment'] == "PayPay決済") {
		$result2 = true;
	}
	if ($_SESSION["payment"] == "クレジットカード") //カード払い
	{
		//クレジットカード決済書き込み
		require(dirname(__FILE__) . "/../../connect_db.php");
		try {
			$pdo = new PDO($dsn, $user, $password);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$pdo->query("set names utf8");
			$sql_update = 'INSERT INTO paymenttbl (id, date, course, price, order_id, type) VALUES (null, :date, :course, :price, :order_id, "クレジットカード")';

			$complete = $pdo->prepare($sql_update);

			$complete->bindValue(':course', $_SESSION['user_course'], PDO::PARAM_STR);

			$_SESSION['set_price'] = (int) $_SESSION['set_price'];
			$complete->bindValue(':price', $_SESSION['set_price'], PDO::PARAM_INT);

			$now = date("Y-m-d H:i:s");
			$complete->bindValue(':date', $now, PDO::PARAM_STR);

			//$post_id="001";
			$complete->bindValue(':order_id', '000', PDO::PARAM_STR);

			//$complete->bindValue(':type', $_SESSION['payment'], PDO::PARAM_STR);

			$complete->execute();
			$post_id = $pdo->lastInsertId('id');

			$pdo = null;
		}

		//接続に失敗した際のエラー処理
		catch (PDOException $e) {
			print('エラーが発生しています。。:' . $e->getMessage());
			$result2 = false;
			die();
		}

		require(dirname(__FILE__) . "/../../connect_db.php");
		try {
			//オーダーIDセット
			$pdo = new PDO($dsn, $user, $password);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$pdo->query("set names utf8");
			$sql_update = 'update paymenttbl set order_id=:order_id where id=:id';
			$complete = $pdo->prepare($sql_update);

			$order_id = time();
			$order_id = (string)$post_id . "-" . $order_id;
			$complete->bindValue(':order_id', $order_id);
			$complete->bindValue(':id', $post_id, PDO::PARAM_INT);
			$complete->execute();

			$pdo = null;
			$result2 = true;
			//接続終了
		} catch (PDOException $e) {
			print('エラーが発生しています。。:' . $e->getMessage());
			$result2 = false;
			die();
		}
	}




	//DBに書き込み成功した場合メール送信処理
	if ($result != false && $result2 != false) {

		$user_course = $_SESSION["user_course"];
		require_once(dirname(__FILE__) . "/database_general.php");

		$yoyaku_source = "【学科教習】\n" . class_write('gakka', $_SESSION["user_gakka"]);
		if ($user_course != "1_s") {
			$yoyaku_source .= "\n【実技教習】\n";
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
		$mess .= "■お支払い方法：" . $_SESSION["payment"] . "\n";
		$mess .= "■セットコースのお申込み：" . $_SESSION["set_course"] . "\n";
		if ($result2 == true && $_SESSION["payment"] == "クレジットカード") {
			$mess .= "■お支払い金額：" . $_SESSION['course_title'] . "\n";
			$mess .= "■注文番号：" . $order_id . "\n";
		}
		$mess .= "■備考その他お問い合わせ：" . $_SESSION["comment"] . "\n";
		$mess .= $footer;

		//送信処理
		mb_language("Ja");
		mb_internal_encoding("utf-8");
		mb_send_mail($_SESSION["mail"], $title1, $header1 . $mess, $head1, "-f " . $sendto);		//管理者→客に
		mb_send_mail($sendto, $title2, $header2 . $mess, $head2, "-f " . $_SESSION["mail"]);		//客→管理者に

		echo '<div id="complete">';
		echo '<p><strong>受講申し込みありがとうございます。</strong></p>';
		if ($result2 == true && $_SESSION["payment"] == "クレジットカード") {
			echo '	<form name="yamato_form" action="https://payment.kuronekoyamato.co.jp/webcollect/settleSelectAction.gw"method="POST" accept-charset="Shift_JIS">';
			//テスト　https://ptwebcollect.jp/test_gateway/settleSelectAction.gw
			//本番　　https://payment.kuronekoyamato.co.jp/webcollect/settleSelectAction.gw
			echo '		<input type="hidden" name="TRS_MAP" value="V_W02">';
			echo '		<input type="hidden" name="trader_code" value="543627601">';
			echo '		<input type="hidden" name="order_no" value="' . $order_id . '">';
			echo '		<input type="hidden" name="goods_name" value="' . $_SESSION['course_title'] . '">';
			echo '		<input type="hidden" name="settle_price" value="' . $_SESSION['set_price'] . '">';
			echo '		<input type="hidden" name="buyer_name_kanji" value="' . $_SESSION['name'] . '">';
			echo '		<input type="hidden" name="buyer_tel" value="' . $_SESSION['tel1'] . '-' . $_SESSION['tel2'] . '-' . $_SESSION['tel3'] . '">';
			echo '		<input type="hidden" name="buyer_email" value="' . $_SESSION['mail'] . '">';
			echo  <<< EOF
					<div style="margin: 0px auto; width: 80%; height: auto; padding: 20px; text-align: center; border: 2px solid red; line-height: 180%;">
					<strong style="font-size: 22px;">【クレジットカード決済を選択された方】</strong><Br />
					下記のボタンからクロネコヤマトの決済画面へ移動します。<br />カード情報の入力へとお進みください。<br />
					<span style="color: red;">※この画面は一度閉じると決済画面へ移動できなくなりますので、<br />必ず下記のボタンから移動してください。<br /></span>
					<input type="submit" onClick="modChar(this.form)" value="お支払手続きへ" style="margin: 0px auto; display: block; padding: 20px; background-color: red; color: #fff; width:200px; height: 60px; font-size: 16px; font-weight: bold;">
					</div>
					<script type="text/javascript">
					function modChar(objForm)
						{
							orgChar = document.charset;
							document.charset = 'shift_jis';
							objForm.submit();
							document.charset = orgChar;
						}
					</script>
EOF;
			echo '	</form> ';
		}
		echo '<p>ご質問事項などがある場合は、内容によりはお時間がかかる場合がございます。<br />';
		echo 'ご返信・ご連絡は順次行っております。予めご了承ください。</p>';
		echo '<p>なお、二週間経っても返信・連絡がない場合は何らかの原因により届いていない可能性がございます。<br />';
		echo 'お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。</p>';
		echo '<p>愛知県船舶免許グーニース（担当 杉浦）<br />';
		echo '携帯番号：<strong>090-7432-4607</strong><br />';
		echo 'E-mail : <strong>info@gunice.jp</strong></p>';



		$_SESSION = array();
	} else {
		echo '<p>送信処理中にエラーが発生しました。<br />';
		echo 'お手数ですが、最初からやり直して下さい。<p>';
	}
} else {
	echo '<p>エラーが発生しました。<br />';
	echo 'お手数ですが、最初からやり直して下さい。<p>';
}
