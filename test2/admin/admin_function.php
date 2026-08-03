<?php
	session_start();
	require("../system/config/function.php");
	//login_check($_SESSION["id"],$_SESSION["pass"],$_SESSION["time"]);

//POSTが存在する場合、安全な値に変換して変数に代入
	if(isset($_POST) == true){
		foreach($_POST as $key => $val){
			$post_data[$key] = htmlspecialchars($val,ENT_QUOTES);
		}
		if(isset($_POST["del_flg"]) == true){
			$post_data["del_flg"] = htmlspecialchars($_POST["del_flg"][0],ENT_QUOTES);
		}else{
			$post_data["del_flg"] = 1;
		}
	}

	$result = -1;
	switch($post_data["case"]){
		case "update":	//修正変更
			if($post_data["case_flg"] == "delete"){
				$sql = 'DELETE FROM coursetbl WHERE id='.$post_data["id"].';';
				$rows = mysql_query($sql,$link);
				if($rows == true){
					$att = "1件削除しました。";
				}else{
					$att = "通信中にエラーが発生しました。<br />再試行してください。";
				}
				unset($rows);
			}else{
				$check_flg = 0;
				if(
					$post_data["s_year1"] != "" &&
					$post_data["s_month1"] != "" &&
					$post_data["s_day1"] != "" &&
					$post_data["p_year"] != "" &&
					$post_data["p_month"] != "" &&
					$post_data["p_day"] != "" &&
					$post_data["s_hs"] != "" &&
					$post_data["s_ms"] != "" &&
					$post_data["s_he"] != "" &&
					$post_data["s_me"] != "" &&
					$post_data["p_hs"] != "" &&
					$post_data["p_ms"] != "" &&
					$post_data["p_he"] != "" &&
					$post_data["p_me"] != "" &&
					$post_data["re_max"] != "" &&
					$post_data["re_count"] != "" &&
					$post_data["re_year"] != "" &&
					$post_data["re_month"] != "" &&
					$post_data["re_day"] != ""
				){
					$sql = 'UPDATE coursetbl SET ';
					$sql .= 'sub_date="'.$post_data["s_year1"].'-'.$post_data["s_month1"].'-'.$post_data["s_day1"].'",';
					if(checkdate($post_data["s_month1"],$post_data["s_day1"],$post_data["s_year1"]) == false){
						$check_flg = 1;
					}
					if($post_data["s_year2"] == null || $post_data["s_month2"] == null || $post_data["s_day2"] == null){
						$sql .= "sub_date1=NULL,";
					}else{
						$sql .= 'sub_date1="'.$post_data["s_year2"].'-'.$post_data["s_month2"].'-'.$post_data["s_day2"].'",';
						if(checkdate($post_data["s_month2"],$post_data["s_day2"],$post_data["s_year2"]) == false){
							$check_flg = 1;
						}
					}
					if($post_data["s_year3"] == null || $post_data["s_month3"] == null || $post_data["s_day3"] == null){
						$sql .= "sub_date2=NULL,";
					}else{
						$sql .= 'sub_date2="'.$post_data["s_year3"].'-'.$post_data["s_month3"].'-'.$post_data["s_day3"].'",';
						if(checkdate($post_data["s_month3"],$post_data["s_day3"],$post_data["s_year3"]) == false){
							$check_flg = 1;
						}
					}
					$sql .= 'prac_date="'.$post_data["p_year"].'-'.$post_data["p_month"].'-'.$post_data["p_day"].'",';
					if(checkdate($post_data["p_month"],$post_data["p_day"],$post_data["p_year"]) == false){
						$check_flg = 1; if($post_data["license"] == 0){$check_flg = 0;}
					}
					$sql .= 'sub_h_f='.$post_data["s_hs"].',';
					$sql .= 'sub_m_f='.$post_data["s_ms"].',';
					$sql .= 'sub_h_t='.$post_data["s_he"].',';
					$sql .= 'sub_m_t='.$post_data["s_me"].',';
					$sql .= 'prac_h_f='.$post_data["p_hs"].',';
					$sql .= 'prac_m_f='.$post_data["p_ms"].',';
					$sql .= 'prac_h_t='.$post_data["p_he"].',';
					$sql .= 'prac_m_t='.$post_data["p_me"].',';
					$sql .= 'reserve_max='.$post_data["re_max"].',';
					$sql .= 'reserve_cnt='.$post_data["re_count"].',';
					$sql .= 'deadline="'.$post_data["re_year"].'-'.$post_data["re_month"].'-'.$post_data["re_day"].'",';
					if(checkdate($post_data["re_month"],$post_data["re_day"],$post_data["re_year"]) == false){
						$check_flg = 1;
					}
					$sql .= 'delflg='.$post_data["del_flg"].'';
					$sql .= ' WHERE id='.$post_data["id"];
					if($check_flg == 1){
						$att = "日付が正しくありません。";
					}else if($check_flg == 0){
						$rows = mysql_query($sql,$link);
						if($rows == true){
							$att = "修正・変更しました。（背景が赤色の列です）";
							$table_class = ' class="re"';
						}else{
							$att = "通信中にエラーが発生しました。<br />再試行してください。";
						}
						unset($rows);
					}
				}else{
					$att = "修正・変更出来ません。<br />「学科教習日2」と「学科教習日3」以外は必須項目です。";
				}
			}
		break;	//case "update":
		case "new":		//新規登録
			$post_data["year"] = $post_data["s_year1"];
			$post_data["month"] = $post_data["s_month1"];
			$check_flg = 0;
			if(
				$post_data["s_year1"] != "" &&
				$post_data["s_month1"] != "" &&
				$post_data["s_day1"] != "" &&
				$post_data["s_hs"] != "" &&
				$post_data["s_ms"] != "" &&
				$post_data["s_he"] != "" &&
				$post_data["s_me"] != "" &&
				$post_data["re_max"] != "" &&
				$post_data["re_year"] != "" &&
				$post_data["re_month"] != "" &&
				$post_data["re_day"] != ""
			){
				$sql = 'INSERT INTO coursetbl (';
				$sql .= 'pid,';
				$sql .= 'lid,';
				$sql .= 'sub_date,';
				$sql .= 'sub_date1,';
				$sql .= 'sub_date2,';
				$sql .= 'prac_date,';
				$sql .= 'sub_h_f,';
				$sql .= 'sub_m_f,';
				$sql .= 'sub_h_t,';
				$sql .= 'sub_m_t,';
				$sql .= 'prac_h_f,';
				$sql .= 'prac_m_f,';
				$sql .= 'prac_h_t,';
				$sql .= 'prac_m_t,';
				$sql .= 'reserve_max,';
				$sql .= 'reserve_cnt,';
				$sql .= 'deadline,';
				$sql .= 'delflg';
				$sql .= ') VALUES (';
				$sql .= $post_data["place"].',';
				$sql .= $post_data["license"].',';
				$sql .= '"'.$post_data["s_year1"].'-'.$post_data["s_month1"].'-'.$post_data["s_day1"].'",';
				if(checkdate($post_data["s_month1"],$post_data["s_day1"],$post_data["s_year1"]) == false){
					$check_flg = 1;
				}
				if($post_data["s_year2"] == null || $post_data["s_month2"] == null || $post_data["s_day2"] == null){
					$sql .= "NULL,";
				}else{
					$sql .= '"'.$post_data["s_year2"].'-'.$post_data["s_month2"].'-'.$post_data["s_day2"].'",';
					if(checkdate($post_data["s_month2"],$post_data["s_day2"],$post_data["s_year2"]) == false){
						$check_flg = 1;
					}
				}
				if($post_data["s_year3"] == null || $post_data["s_month3"] == null || $post_data["s_day3"] == null){
					$sql .= "NULL,";
				}else{
					$sql .= '"'.$post_data["s_year3"].'-'.$post_data["s_month3"].'-'.$post_data["s_day3"].'",';
					if(checkdate($post_data["s_month3"],$post_data["s_day3"],$post_data["s_year3"]) == false){
						$check_flg = 1;
					}
				}
				$sql .= '"'.$post_data["p_year"].'-'.$post_data["p_month"].'-'.$post_data["p_day"].'",';
				if(checkdate($post_data["p_month"],$post_data["p_day"],$post_data["p_year"]) == false){
					$check_flg = 1;
				}
				$sql .= $post_data["s_hs"].',';
				$sql .= $post_data["s_ms"].',';
				$sql .= $post_data["s_he"].',';
				$sql .= $post_data["s_me"].',';
				$sql .= $post_data["p_hs"].',';
				$sql .= $post_data["p_ms"].',';
				$sql .= $post_data["p_he"].',';
				$sql .= $post_data["p_me"].',';
				$sql .= $post_data["re_max"].',';
				$sql .= '0,';
				$sql .= '"'.$post_data["re_year"].'-'.$post_data["re_month"].'-'.$post_data["re_day"].'",';
				if(checkdate($post_data["re_month"],$post_data["re_day"],$post_data["re_year"]) == false){
					$check_flg = 1;
				}
				$sql .= '0';
				$sql .= ');';
				if($check_flg == 1){
					$att = "日付が正しくありません。";
				}else if($check_flg == 0){
					$rows = mysql_query($sql,$link);
					if($rows == true){
						$post_data["id"] = mysql_insert_id($link);
						$att = "新規登録しました。（背景が赤色の列です）";
						$table_class = ' class="re"';
					}else{
						$att = "通信中にエラーが発生しました。<br />再試行してください。";
					}
					unset($rows);
				}
			}else{
				$att = "新規登録出来ません。<br />「学科教習日2」と「学科教習日3」以外は必須項目です。";
			}
		break;	//case "new":
		default:
		break;	//default:
	}
	switch($post_data["case"]){
		case "search":	//検索
		case "update":	//修正変更
		case "new":		//新規登録
			$sql = 'SELECT * FROM coursetbl AS a INNER JOIN placetbl AS b ON a.pid=b.pid INNER JOIN licensetbl AS c ON a.lid=c.lid WHERE ';
			$sql .= 'a.pid='.$post_data["place"].' ';
			$sql .= 'AND a.lid='.$post_data["license"].' ';
			$sql .= 'AND a.sub_date>="'.$post_data["year"]."-".$post_data["month"].'-01" ';
			$sql .= 'AND a.sub_date<"'.date("Y-m",mktime(0,0,0,$post_data["month"],46,$post_data["year"])).'-01" ';
			$sql .= 'ORDER BY a.sub_date;';
			$rows = mysql_query($sql,$link);
			if(mysql_num_rows($rows) > 0){
				$i = 0;
				while($row = mysql_fetch_array($rows)){
					$data[$i] = $row;
					$i++;
				}
				$result = $i;
			}else{
				$result = 0;
			}
			unset($rows);
		break;	//case "search","update","new":
		default:
		break;	//default:
	}
	echo '<?xml version="1.0" encoding="utf-8"?>'."\n";
?>
