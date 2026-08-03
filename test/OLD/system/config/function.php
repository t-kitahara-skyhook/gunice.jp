<?php
//DB接続
	function connect_db(){
		$link = mysql_connect("mysql707.xserver.jp","gunice13_user01","S2bAot46");
		if(!$link) {
			die('データベースに接続できませんでした: ' . mysql_error());
		}
		mysql_select_db("gunice13_db01",$link);
		mysql_set_charset("utf8",$link);
		return $link;
	}

//ハッシュ処理化
	function create_hash($str,$str2){
		if($str2 == ""){
			return hash_hmac("sha256",$str,"homuhomu");
		}else{
			return hash_hmac("sha256",$str,"homuhomu".$str2);
		}
	}

//SESSIONタイム設定（24分設定）
	function initi_time(){
		$_SESSION["time"] = time() + 1440;
	}

//ログイン処理
	function login($id,$pass){
		if($id == ""){
			$result = "「ID」が未入力です。";
			return $result;
		}else if($pass == ""){
			$result = "「PASSWORD」が未入力です。";
			return $result;
		}
		$link = connect_db();
		$result = $link;
		$sql = 'SELECT pass FROM admin WHERE id="'.mysql_real_escape_string($id).'";';
		$rows = mysql_query($sql,$link);
		$row = mysql_fetch_array($rows);
		if($row["pass"] == create_hash($pass,"")){
			$result = create_hash($row["pass"],$id);
		}else if($row["pass"] == ""){
			$result = "「ID」エラー！";
		}else{
			$result = "「PASSWORD」エラー！";
		}
		return $result;
	}

//ログインチェック
	function login_check($id,$pass,$time){
		$link = connect_db();
		$sql = 'SELECT pass FROM admin WHERE id="'.mysql_real_escape_string($id).'";';
		$rows = mysql_query($sql,$link);
		$row = mysql_fetch_array($rows);
		if($pass != create_hash($row["pass"],$id) || $time < time()){
			header("Location: ../login/?st=timeout");
			exit();
		}
		$_SESSION["id"] = $id;
		$_SESSION["pass"] = $pass;
		initi_time();
	}


	$week = array("(日)", "(月)", "(火)", "(水)", "(木)", "(金)", "(土)");
	$link = connect_db();
?>
