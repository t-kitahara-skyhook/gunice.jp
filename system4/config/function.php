<?php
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


		require_once(dirname(__FILE__)."/../connect_db.php");
		try{
		//データーベースに接続
				$pdo = new PDO($dsn, $user, $password);
				$pdo->query("set names utf8");
				$sql = 'select * from admin where id = :id';
				$stmt = $pdo->prepare($sql);
				$stmt->bindValue(':id', $id, PDO::PARAM_STR);
				$stmt->execute();

				while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
					if($row["pass"] == create_hash($pass,"")){
						$result = create_hash($row["pass"],$id);
					}else if($row["pass"] == ""){
						$result = "「ID」エラー！";
					}else{
						$result = "「PASSWORD」エラー！";
					}
				}
				if($result == ""){$result="「ID」エラー！";}
				return $result;
		}
		//接続に失敗した際のエラー処理
		catch (PDOException $e){
				print('エラーが発生しました。:'.$e->getMessage());
				$result = "データベースエラー！";
				return $result;
				die();
		}

	}


//ログインチェック
	function login_check($id,$pass,$time){
		require(dirname(__FILE__)."/../connect_db.php");
		try{
		//データーベースに接続
				$pdo = new PDO($dsn, $user, $password);
				$pdo->query("set names utf8");
				$sql = 'SELECT pass FROM admin WHERE id=:id';
				$stmt = $pdo->prepare($sql);
				$stmt->bindValue(':id', $id, PDO::PARAM_STR);
				$stmt->execute();

				$login_flg=0;
				while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
						if($pass == create_hash($row["pass"],$id) && $time > time()){
							$_SESSION["id"] = $id;
							$_SESSION["pass"] = $pass;
							initi_time();
							$login_flg=1;
						}
					}
					if($login_flg == 0)
						{
							header('Location: ../login3/?st=logout');
							exit();
						}
				}
		//接続に失敗した際のエラー処理
		catch (PDOException $e){
				print('エラーが発生しました。:'.$e->getMessage());
				die();
		}
	}


	$week = array("(日)", "(月)", "(火)", "(水)", "(木)", "(金)", "(土)");
	//$link = connect_db();
?>
