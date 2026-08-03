<?php
	session_start();
	switch($_GET["p"]){
		case "check":
		case "complete":
			$inq_page = $_GET["p"];
		break;
		default:
			$inq_page = "start";
		break;
	}
	if($inq_page == "start"){
		if(isset($_GET["id"]) == true){
			$id = htmlspecialchars($_GET["id"],ENT_QUOTES);
		}else{
			$id = $_SESSION["attend_id"];
		}
		require(dirname(__FILE__)."/../../config/function.php");
		$sql = 'SELECT * FROM coursetbl a INNER JOIN placetbl b ON a.pid=b.pid INNER JOIN licensetbl c ON a.lid=c.lid WHERE a.delflg=0 AND id='.mysql_real_escape_string($id).';';
		$rows = mysql_query($sql,$link);
		mysql_close($link);
		if(mysql_num_rows($rows) == false){
			header("Location: ./schedule.php");
			exit();
		}
	}
	if($inq_page == "check"){
		require(dirname(__FILE__)."/input_check.php");
	}
?>
