<?php
	mb_language("Ja");
	mb_internal_encoding("utf-8");

//機種依存文字変換
	function md_replace($str){
		$md_str = array(
			"①" => "1",
			"②" => "2",
			"③" => "3",
			"④" => "4",
			"⑤" => "5",
			"⑥" => "6",
			"⑦" => "7",
			"⑧" => "8",
			"⑨" => "9",
			"⑩" => "10",
			"⑪" => "11",
			"⑫" => "12",
			"⑬" => "13",
			"⑭" => "14",
			"⑮" => "15",
			"⑯" => "16",
			"⑰" => "17",
			"⑱" => "18",
			"⑲" => "19",
			"⑳" => "20",
			"Ⅰ" => "I",
			"Ⅱ" => "II",
			"Ⅲ" => "III",
			"Ⅳ" => "IV",
			"Ⅴ" => "V",
			"Ⅵ" => "VI",
			"Ⅶ" => "VII",
			"Ⅷ" => "VIII",
			"Ⅸ" => "IX",
			"Ⅹ" => "X",
			"㍉" => "ミリ",
			"㌔" => "キロ",
			"㌢" => "センチ",
			"㍍" => "メートル",
			"㌘" => "グラム",
			"㌧" => "トン",
			"㌃" => "アール",
			"㌶" => "ヘクトル",
			"㍑" => "リットル",
			"㍗" => "ワット",
			"㌍" => "カロリー",
			"㌦" => "ドル",
			"㌣" => "セント",
			"㌫" => "パーセント",
			"㍊" => "ミリバール",
			"㌻" => "ページ",
			"㎜" => "mm",
			"㎝" => "cm",
			"㎞" => "km",
			"㎎" => "mg",
			"㎏" => "kg",
			"㏄" => "cc",
			"㎡" => "m2",
			"㍻" => "平成",
			"〝" => '"',
			"〟" => '"',
			"№" => "No.",
			"㏍" => "KK.",
			"℡" => "TEL",
			"㊤" => "（上）",
			"㊥" => "（中）",
			"㊦" => "（下）",
			"㊧" => "（左）",
			"㊨" => "（右）",
			"㈱" => "（株）",
			"㈲" => "（有）",
			"㈹" => "（代）",
			"㍾" => "明治",
			"㍽" => "大正",
			"㍼" => "昭和",
			"∮" => "積分",
			"∟" => "└",
			"⊿" => "△",
			"ⅰ" => "i",
			"ⅱ" => "ii",
			"ⅲ" => "iii",
			"ⅳ" => "iv",
			"ⅴ" => "v",
			"ⅵ" => "vi",
			"ⅶ" => "vii",
			"ⅷ" => "viii",
			"ⅸ" => "ix",
			"ⅹ" => "x",
			"￢" => "－",
			"￤" => "｜",
			"＇" => "'",
			"＂" => '"',
			">" => '＞',
			"<" => '＜',
			"/" => '／',
		);
		foreach($md_str as $key => $val){
			$str = str_replace($key,$val,$str);
		}
		return $str;
	}

//電話番号からハイフン取り除いて、半角数字に変換
	function tel_check($str){
		$str = md_replace($str);
		$str = str_replace(array("－","-","～","~","ー","―","‐","　"," "),"",$str);
		$str = mb_convert_kana($str,"n","utf-8");
		return $str;
	}

	$_SESSION["error"] = "";

//申込みID
//	if(isset($_POST["attend_id"]) == true){
//		$_SESSION["attend_id"] = htmlspecialchars($_POST["attend_id"],ENT_QUOTES);
//	}

//コース
	if(isset($_POST["user_course"]) == true){
		require(dirname(__FILE__)."/database_general.php");
		$_SESSION["user_course"] = htmlspecialchars($_POST["user_course"],ENT_QUOTES);
		$_SESSION["user_course_text"] = htmlspecialchars($course_text[$_POST["user_course"]],ENT_QUOTES);
	}

	//会場
		if(isset($_POST["user_area"]) == true){
			$_SESSION["user_area"] = htmlspecialchars($_POST["user_area"],ENT_QUOTES);
			$_SESSION["user_area_text"] = area_write($_POST["user_area"],"name",$_SESSION["user_course"]);
		}else{
			$_SESSION["error"] .= '<span class="req">会場は必須項目です。</span><br />';
		}



	//講習
		if(isset($_POST["user_gakka"]) == true){
			$_SESSION["user_gakka"] = $_POST["user_gakka"];
		}
		if(isset($_POST["user_jitsugi"]) == true){
			$_SESSION["user_jitsugi"] = $_POST["user_jitsugi"];
		}
		if(isset($_POST["user_tsukakka"]) == true){
			$_SESSION["user_tsukakka"] = $_POST["user_tsukakka"];
		}

//名前 ※
		if(isset($_POST["name"]) == true){
			$_SESSION["name"] =  md_replace(htmlspecialchars(mb_convert_kana($_POST["name"],"KV"),ENT_QUOTES));
		}
		if($_SESSION["name"] == ""){
			$_SESSION["error"] .= '<span class="req">名前は必須項目です。</span><br />';
		}

//ふりがな ※
	if(isset($_POST["kana"]) == true){
		$_SESSION["kana"] = md_replace(htmlspecialchars(mb_convert_kana($_POST["kana"],"KV","utf-8"),ENT_QUOTES));
	}
	if($_SESSION["kana"] == ""){
		$_SESSION["error"] .= '<span class="req">ふりがなは必須項目です。</span><br />';
	}

//生年月日 ※
	if(isset($_POST["birth_year"]) == true){
		$_SESSION["birth_year"] = htmlspecialchars($_POST["birth_year"],ENT_QUOTES);
	}
	if(isset($_POST["birth_month"]) == true){
		$_SESSION["birth_month"] = htmlspecialchars($_POST["birth_month"],ENT_QUOTES);
	}
	if(isset($_POST["birth_day"]) == true){
		$_SESSION["birth_day"] = htmlspecialchars($_POST["birth_day"],ENT_QUOTES);
	}
	if($_SESSION["birth_year"] == "" || $_SESSION["birth_month"] == "" || $_SESSION["birth_day"] == ""){
		$_SESSION["error"] .= '<span class="req">生年月日は必須項目です。</span><br />';
	}else if(checkdate($_SESSION["birth_month"],$_SESSION["birth_day"],$_SESSION["birth_year"]) == false){
		$_SESSION["error"] .= '<span class="req">生年月日を確認してください。</span><br />';
	}

//年齢
	if(isset($_POST["age"]) == true){
		$_SESSION["age"] = md_replace(htmlspecialchars(mb_convert_kana($_POST["age"],"n","utf-8"),ENT_QUOTES));
	}

//性別
	if(isset($_POST["sex"]) == true){
		$_SESSION["sex"] = htmlspecialchars($_POST["sex"],ENT_QUOTES);
	}

//郵便番号 ※
	if(isset($_POST["zip1"]) == true){
		$_SESSION["zip1"] = htmlspecialchars(mb_convert_kana($_POST["zip1"],"a","utf-8"),ENT_QUOTES);
	}
	if(isset($_POST["zip2"]) == true){
		$_SESSION["zip2"] = htmlspecialchars(mb_convert_kana($_POST["zip2"],"a","utf-8"),ENT_QUOTES);
	}
	if($_SESSION["zip1"] == "" || $_SESSION["zip2"] == ""){
		$_SESSION["error"]["tel"] = '<span class="req">郵便番号は必須項目です。</span><br />';
	}

//ご住所 ※
	if(isset($_POST["state"]) == true){
		$_SESSION["state"] = htmlspecialchars($_POST["state"],ENT_QUOTES);
	}
	if(isset($_POST["address1"]) == true){
		$_SESSION["address1"] = md_replace(htmlspecialchars(mb_convert_kana($_POST["address1"],"KV"),ENT_QUOTES));
	}
	if(isset($_POST["address2"]) == true){
		$_SESSION["address2"] = md_replace(htmlspecialchars(mb_convert_kana($_POST["address2"],"KV"),ENT_QUOTES));
	}
	if($_SESSION["state"] == "" || $_SESSION["address1"] == "" || $_SESSION["address2"] == ""){
		$_SESSION["error"] .= '<span class="req">ご住所は必須項目です。</span><br />';
	}

//連絡先電話番号 ※
	if(isset($_POST["tel1"]) == true){
		$_SESSION["tel1"] = tel_check(htmlspecialchars($_POST["tel1"],ENT_QUOTES));
	}
	if(isset($_POST["tel2"]) == true){
		$_SESSION["tel2"] = tel_check(htmlspecialchars($_POST["tel2"],ENT_QUOTES));
	}
	if(isset($_POST["tel3"]) == true){
		$_SESSION["tel3"] = tel_check(htmlspecialchars($_POST["tel3"],ENT_QUOTES));
	}
	if($_SESSION["tel1"] == "" || $_SESSION["tel2"] == "" || $_SESSION["tel3"] == ""){
		$_SESSION["error"] .= '<span class="req">連絡先電話番号は必須項目です。</span><br />';
	}

//メールアドレス ※
	if(isset($_POST["mail"]) == true){
		$_SESSION["mail"] = htmlspecialchars(mb_convert_kana($_POST["mail"],"a"),ENT_QUOTES);
	}
	if($_SESSION["mail"] == ""){
		$_SESSION["error"] .= '<span class="req">メールアドレスは必須項目です。</span><br />';
	}else if(!preg_match('/^[\w\-\.\+]+@([\w\-]+\.)+[a-z]{2,4}$/',$_SESSION["mail"]) == true){
		$_SESSION["error"] .= '<span class="req">入力したメールアドレスをご確認ください。</span><br />';
	}

//現在所有する免許の種類 ※
	if(isset($_POST["license"]) == true){
		$_SESSION["license"] = htmlspecialchars($_POST["license"],ENT_QUOTES);
	}
	if($_SESSION["license"] == ""){
		$_SESSION["error"] .= '<span class="req">現在所有する免許の種類は必須項目です。</span><br />';
	}

//お支払い方法
if(isset($_POST["payment"]) == true){
	if($_POST["payment"]==="normal")
		{
			$_SESSION["payment"] = "銀行振込";
		}else if($_POST["payment"]==="card"){
			$_SESSION["payment"] = "クレジットカード";
		}else if($_POST["payment"]==="already"){
			$_SESSION["payment"] = "支払済み";
		}else if($_POST["payment"]==="paypay"){
			$_SESSION["payment"] = "PayPay決済";
		}
	//$_SESSION["payment"] = htmlspecialchars($_POST["payment"],ENT_QUOTES);
}

//セットコース
if(isset($_POST["set_course"]) == true){
	if($_POST["set_course"] === "none")
	{
		$_SESSION["set_course"] = "お申し込みなし";
	}else if($_POST["set_course"] === "1"){
		$_SESSION["set_course"] = "１級＋特殊セット";
	}else if($_POST["set_course"] === "2"){
		$_SESSION["set_course"] = "２級＋特殊セット";
	}
	//$_SESSION["set_course"] = htmlspecialchars($_POST["set_course"],ENT_QUOTES);
}

//備考その他お問い合わせ
	if(isset($_POST["comment"]) == true){
		$_SESSION["comment"] = md_replace(htmlspecialchars($_POST["comment"],ENT_QUOTES));
	}


	if(($_SESSION["error"] == "") == false){
		header("Location: ./reserve.php");
		exit();
	}
?>
