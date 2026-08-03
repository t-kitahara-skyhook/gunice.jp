<?php
	$zip = $_GET["zip1"].$_GET["zip2"];
	$zip = mb_convert_kana(htmlspecialchars($zip,ENT_QUOTES),"a","utf8");
	if($zip != ""){
		if(preg_match('/^\d{7}$/',$zip) == false){
			$result = "error";
		}else{
			$db = "sqlite:./prop/db/address.db";
			$pdo = new PDO($db);
			$sql = 'SELECT * FROM address WHERE num_post7 = "'.sqlite_escape_string($zip).'";';
			$entries = $pdo->query($sql);
			$entry = $entries->fetch();
			if($entry == true){
				$result = $entry["add1"]."_".$entry["add2"].$entry["add3"];
			}else{
				$result = "error";
			}
		}
	}else{
		$result = "none";
	}
	echo 'call_back("'.$result.'")';
?>
