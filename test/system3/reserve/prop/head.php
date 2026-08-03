<?php
session_start();

	switch($_GET["p"]){
		case "check":
		case "complete":
		case "start":
			$post_flg = $_GET["p"];
		break;
		default:
			$post_flg = "start";
		break;
	}

	if($post_flg == "")
		{
			header( "Location: http://gunice.jp/" );
			exit();
		}

	if($post_flg == "start")
		{
		  if((empty($_POST["user_course"]) || empty($_POST["user_gakka"]) || empty($_POST["user_jitsugi"]))&& !isset($_SESSION["user_course"]))
		  	{
		    	header( "Location: http://gunice.jp/schedule.php" );
					exit();
		  	}elseif(!empty($_POST["user_course"]) && !empty($_POST["user_gakka"]) && !empty($_POST["user_jitsugi"]) && !isset($_SESSION["user_course"]))
				{
					//ID確認処理
					$user_yoyakuid = explode("<>", $_POST["user_gakka"]);
					$user_yoyakuid[]=$_POST["user_jitsugi"];

					require_once(dirname(__FILE__)."/../../connect_db.php");
					foreach($user_yoyakuid as $user_id)
				  				{

				    			try{
				    			//データーベースに接続
				        	$pdo = new PDO($dsn, $user, $password);
				        	$pdo->query("set names utf8");
				        	$sql = 'select * from coursetbl where id = $user_id and delflg = 0 and deadline >= CURDATE() and reserve_limit-reserve_cnt >= 1';
				        	$stmt = $pdo->prepare($sql);
				        	$stmt->execute(array());
				        	//$result = $stmt->fetch(PDO::FETCH_ASSOC);

				        	if($stmt == "")
				          	{
											header( "Location: http://gunice.jp/schedule.php" );
											exit();
				          	}else{
											$_SESSION["id"]=$_POST["user_gakka"]."<>".$_POST["user_jitsugi"];
										}


				        	//接続終了
				        	$pdo = null;
				      		}

				        	//接続に失敗した際のエラー処理
				        	catch (PDOException $e){
				        	print('エラーが発生しました。:'.$e->getMessage());
				        	die();
				        	}
				  }

			}else{}

	}

	if($post_flg == "check"){
		require(dirname(__FILE__)."/input_check.php");
	}

?>
