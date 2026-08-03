<?php
	if($_SESSION["mail"] == true){

	//メールの送信先
		$sendto = "info@gunice.jp";

	//メールのタイトルを入力
		$title1 = "船舶免許受講申込（自動返信メール）";
		$title2 = "船舶免許受講申込（通知メール）";

		$border = "--------------------------------------------------------\n";
		$header1 = $border.$title1."\n".$border."\n";
		$header2 = $border.$title2."\n".$border."\n※申込者に下記のメールを送信しました。\n\n▼------------------------▼---------------------------▼\n\n";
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
		$footer = "\n\n".$border;
		$footer .= "愛知県船舶免許グーニース事務局\n";
		$footer .= "TEL・FAX：052-381-9762\n";
		$footer .= "携帯番号：090-7432-4607（担当 杉浦）\n";
		$footer .= "E-mail : info@gunice.jp\n".$border;

	//送信者
		if($_SESSION["mail"] != ""){
			$head1 = "From: ".$sendto;
			$head2 = "From: ".$_SESSION["mail"];
		}

	//DBに書き込み
		require(dirname(__FILE__)."/../../config/function.php");
		$sql = 'SELECT reserve_cnt FROM coursetbl WHERE id='.mysql_real_escape_string($_SESSION["attend_id"]).';';
		$rows = mysql_query($sql,$link);
		$row = mysql_fetch_array($rows);
		$reserve_cnt = $row["reserve_cnt"] + 1;
		$sql = 'UPDATE coursetbl SET reserve_cnt='.mysql_real_escape_string($reserve_cnt).' WHERE id='.mysql_real_escape_string($_SESSION["attend_id"]).';';
		$result = mysql_query($sql,$link);
		mysql_close($link);

	//DBに書き込み成功した場合メール送信処理
		if($result != false){

		//メール本文
			$mess = $header_common;
			$mess .= "■会場：".$_SESSION["attend_place"]."\n";
			$mess .= "■コース：".$_SESSION["attend_course"]."\n";
			$mess .= "■お名前：".$_SESSION["name"]."\n";
			$mess .= "■ふりがな：".$_SESSION["kana"]."\n";
			$mess .= "■年齢：".$_SESSION["age"]."歳\n";
			$mess .= "■性別：".$_SESSION["sex"]."\n";
			$mess .= "■郵便番号：".$_SESSION["zip1"]."-".$_SESSION["zip2"]."\n";
			$mess .= "■住所：".$_SESSION["state"].$_SESSION["address1"].$_SESSION["address2"]."\n";
			$mess .= "■連絡先電話番号：".$_SESSION["tel1"]."-".$_SESSION["tel2"]."-".$_SESSION["tel3"]."\n";
			$mess .= "■メールアドレス：".$_SESSION["mail"]."\n";
			$mess .= "■現在所有する免許の種類：".$_SESSION["license"]."\n";
			$mess .= "■申込受講日：".$_SESSION["attend_day"]."\n";
			$mess .= "■備考その他お問い合わせ：".$_SESSION["comment"]."\n";
			$mess .= $footer;

		//送信処理
			mb_language("Ja");
			mb_internal_encoding("utf-8");
			mb_send_mail($_SESSION["mail"],$title1,$header1.$mess,$head1,"-f ".$sendto);		//管理者→客に
			mb_send_mail($sendto,$title2,$header2.$mess,$head2,"-f ".$_SESSION["mail"]);		//客→管理者に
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
		}else{
			echo '<p>送信処理中にエラーが発生しました。<br />';
			echo 'お手数ですが、最初からやり直して下さい。<p>';
		}
	}else{
		echo '<p>エラーが発生しました。<br />';
		echo 'お手数ですが、最初からやり直して下さい。<p>';
	}
?>
