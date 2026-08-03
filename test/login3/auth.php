<?php
	session_start();
	if($_SESSION["error_num"] < 1){
		$_SESSION["error_num"] = 1;
	}else if($_SESSION["error_num"] >= 3){
		$_SESSION = array();
		session_destroy();
		header("Location: ../");
		exit();
	}
	$_SESSION["error"] = "";
	$id = htmlspecialchars($_POST["id"],ENT_QUOTES);
	$pass = htmlspecialchars($_POST["pass"],ENT_QUOTES);
	require("../system3/config/function.php");
	$result = login($id,$pass);
	if(strpos($result,"エラー") === false && strpos($result,"未入力") === false){
		$_SESSION["id"] = $id;
		$_SESSION["pass"] = $result;
		initi_time();
		//header("Location: ../admin3/");
		echo "あんで？";
		echo $result;
		exit();
	}else{
		$_SESSION["error"] = $result;
		$_SESSION["error_num"]++;
		header("Location: ./");
		exit();
	}
?>
