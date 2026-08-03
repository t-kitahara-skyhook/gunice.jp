<?php
	session_start();
	require("../system/config/function.php");
	login_check($_SESSION["id"],$_SESSION["pass"],$_SESSION["time"]);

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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" xml:lang="ja" lang="ja">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta http-equiv="Content-Script-Type" content="Javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<title>教習日程管理</title>
	<link rel="stylesheet" href="../inc/admin.css" />
	<script type="text/javascript">
		function val_check(val,flg){
			var form = document.forms["update_" + val];
			if(flg == 1){
				if(window.confirm("選択された1件を削除します。\nよろしいでしょうか？") == true){
					var input = document.createElement("input");
					input.setAttribute("type","hidden");
					input.setAttribute("name","case_flg");
					input.setAttribute("value","delete");
					form.appendChild(input);
					form.submit();
					return true
				}else{
					return false;
				}
			}else{
				form.submit();
				return true;
			}
		}
	</script>
</head>
<body>
	<div id="header">
		<h1>教習日程管理</h1>
		<a href="../login/?st=logout">ログアウト</a>
	</div><!-- END header -->
	<div id="main">
		<div id="att"><?php echo $att; ?></div>
		<div id="forms">
			<p><span class="req">※「学科教習日2」と「学科教習日3」については、「年」「月」「日」のいずれか1項目が未選択の場合、日付が入力されないのでご注意ください。</span></p>
			<?php
			//会場
				$sql = 'SELECT * FROM placetbl ORDER BY pid;';
				$rows = mysql_query($sql,$link);
				while($row = mysql_fetch_array($rows)){
					$place[$row["pid"]] = $row["pname"];
				}
	
				unset($rows);
				unset($row);
	
			//コース
				$sql = 'SELECT * FROM licensetbl ORDER BY lid;';
				$rows = mysql_query($sql,$link);
				while($row = mysql_fetch_array($rows)){
					$license[$row["lid"]] = $row["lname"];
				}
	
				unset($rows);
				unset($row);
			?>
			<form id="search" action="?" method="post">
				<input type="hidden" name="case" value="search" />
				<h2>修正・変更</h2>
				<p>
					検索条件を選んで検索し、<br />
					下記に表示される検索結果から修正・変更をしてください。
				</p>
				<dl>
					<dt>会場</dt>
					<dd>
						<select name="place">
							<option value="">選択してください</option>
							<?php foreach($place as $key => $val){ ?>
							<option value="<?php echo $key; ?>"<?php
								if($key == $post_data["place"]){
									echo ' selected="selected"';
								}
							?>><?php echo $val; ?></option>
							<?php } ?>
						</select>
					</dd>
					<dt>コース</dt>
					<dd>
						<select name="license">
							<option value="">選択してください</option>
							<?php foreach($license as $key => $val){ ?>
							<option value="<?php echo $key; ?>"<?php
								if($key == $post_data["license"]){
									echo ' selected="selected"';
								}
							?>><?php echo $val; ?></option>
							<?php } ?>
						</select>
					</dd>
					<dt>表示年月（基準：学科教習）</dt>
					<dd>
						<select name="year">
							<option value="">----</option>
							<?php for($i = 2013; $i <= 2050; $i++){ ?>
							<option value="<?php echo $i; ?>"<?php
								if(isset($post_data["year"]) == true){
									if($i == $post_data["year"]){
										echo ' selected="selected"';
									}
								}else{
									if($i == date("Y")){
										echo ' selected="selected"';
									}
								}
							?>><?php echo $i; ?></option>
							<?php } ?>
						</select>&nbsp;年<select name="month">
							<option value="">--</option>
							<?php for($i = 1; $i <= 12; $i++){ ?>
							<option value="<?php echo $i; ?>"<?php
								if(isset($post_data["month"]) == true){
									if($i == $post_data["month"]){
										echo ' selected="selected"';
									}
								}else{
									if($i == date("n")){
										echo ' selected="selected"';
									}
								}
							?>><?php echo $i; ?></option>
							<?php } ?>
						</select>月
					</dd>
				</dl>
				<a><input type="submit" value="検索" /></a>
			</form>
			<form id="new" action="?" method="post">
				<input type="hidden" name="case" value="new" />
				<h3>新規登録</h3>
				<p><span class="req">※</span>は必須項目です。</p>
				<table>
					<tr>
						<th>会場&nbsp;<span class="req">※</span></th>
						<td>
							<select name="place">
								<option value="">選択してください</option>
								<?php foreach($place as $key => $val){ ?>
								<option value="<?php echo $key; ?>"<?php
									if($key == $post_data["place"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $val; ?></option>
								<?php } ?>
							</select>
						</td>
					</tr>
					<tr>
						<th>コース&nbsp;<span class="req">※</span></th>
						<td>
							<select name="license">
								<option value="">選択してください</option>
								<?php foreach($license as $key => $val){ ?>
								<option value="<?php echo $key; ?>"<?php
									if($key == $post_data["license"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $val; ?></option>
								<?php } ?>
							</select>
						</td>
					</tr>
					<tr>
						<th>学科教習日1&nbsp;<span class="req">※</span></th>
						<td>
							<select name="s_year1">
								<option value="">----</option>
								<?php for($i = date("Y"); $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["s_year1"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["s_year1"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("Y")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年&nbsp;<select name="s_month1">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["s_month1"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["s_month1"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("n")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月&nbsp;<select name="s_day1">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["s_day1"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["s_day1"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("d")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
					</tr>
					<tr>
						<th>学科教習日2</th>
						<td>
							<select name="s_year2">
								<option value="">----</option>
								<?php for($i = date("Y"); $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_year2"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年&nbsp;<select name="s_month2">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_month2"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月&nbsp;<select name="s_day2">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_day2"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
					</tr>
					<tr>
						<th>学科教習日3</th>
						<td>
							<select name="s_year3">
								<option value="">----</option>
								<?php for($i = date("Y"); $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_year3"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年&nbsp;<select name="s_month3">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_month3"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月&nbsp;<select name="s_day3">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_day3"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
					</tr>
					<tr>
						<th>学科教習時間&nbsp;<span class="req">※</span></th>
						<td>
							<select name="s_hs">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_hs"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="s_ms">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_ms"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>&nbsp;～&nbsp;<select name="s_he">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_he"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="s_me">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["s_me"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>
						</td>
					</tr>
					<tr>
						<th>実技教習日&nbsp;<span class="req">※</span></th>
						<td>
							<select name="p_year">
								<option value="">----</option>
								<?php for($i = date("Y"); $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["p_year"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["p_year"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("Y")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年&nbsp;<select name="p_month">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["p_month"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["p_month"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("n")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月&nbsp;<select name="p_day">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["p_day"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["p_day"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("d")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
					</tr>
					<tr>
						<th>実技教習時間&nbsp;<span class="req">※</span></th>
						<td>
							<select name="p_hs">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["p_hs"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="p_ms">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["p_ms"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>&nbsp;～&nbsp;<select name="p_he">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["p_he"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="p_me">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $post_data["p_me"] && $post_data["case"] == "new"){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>
						</td>
					</tr>
					<tr>
						<th>申込上限人数&nbsp;<span class="req">※</span></th>
						<td><input class="s" type="text" name="re_max" value="<?php if($post_data["case"] == "new"){ echo $post_data["re_max"]; } ?>" />人</td>
					</tr>
					<tr>
						<th>申込締切日&nbsp;<span class="req">※</span></th>
						<td>
							<select name="re_year">
								<option value="0">----</option>
								<?php for($i = date("Y"); $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["re_year"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["re_year"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("Y")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年&nbsp;<select name="re_month">
								<option value="0">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["re_month"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["re_month"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("n")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月&nbsp;<select name="re_day">
								<option value="0">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if(isset($post_data["re_day"]) == true && $post_data["case"] == "new"){
										if($i == $post_data["re_day"]){
											echo ' selected="selected"';
										}
									}else{
										if($i == date("d")){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
					</tr>
				</table>
				<a><input type="submit" value="新規登録" /></a>
			</form>
			<div class="c_both"><hr /></div>
		</div><!-- END #forms -->
		<div id="result">
			<?php if($result == 0){ ?>
			<h4>検索条件の教習日程はありません</h4>
			<?php }else if($result > 0){ ?>
			<h4>検索結果<?php echo $result; ?>件</h4>
			<table>
				<tr>
					<th class="t1">学科教習日1</th>
					<th class="t2">学科教習日2</th>
					<th class="t3">学科教習日3</th>
					<th class="t4">学科教習時間</th>
					<th class="t5">実技教習日</th>
					<th class="t6">実技教習時間</th>
					<th class="t7">申込上限人数</th>
					<th class="t8">申込人数</th>
					<th class="t9">申込締切日</th>
					<th class="t10">表示</th>
					<th class="t11">修正・変更・削除</th>
				</tr>
			</table>
			<?php 	foreach($data as $val){ ?>
			<form id="update" name="update_<?php echo $val["id"]; ?>" action="?" method="post" onsubmit="return false;">
				<input type="hidden" name="case" value="update" />
				<input type="hidden" name="id" value="<?php echo $val["id"]; ?>" />
				<input type="hidden" name="place" value="<?php echo $val["pid"]; ?>" />
				<input type="hidden" name="license" value="<?php echo $val["lid"]; ?>" />
				<input type="hidden" name="year" value="<?php echo date("Y",strtotime($val["sub_date"])); ?>" />
				<input type="hidden" name="month" value="<?php echo date("n",strtotime($val["sub_date"])); ?>" />
				<table<?php if($val["id"] == $post_data["id"]){ echo $table_class; } ?>>
					<tr>
						<td class="t1">
							<select name="s_year1">
								<option value="">----</option>
								<?php for($i = 2013; $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("Y",strtotime($val["sub_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年<br /><select name="s_month1">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("n",strtotime($val["sub_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月<br /><select name="s_day1">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("d",strtotime($val["sub_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
						<td class="t2">
							<select name="s_year2">
								<option value="">----</option>
								<?php for($i = 2013; $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date1"] != null){
										if($i == date("Y",strtotime($val["sub_date1"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年<br /><select name="s_month2">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date1"] != null){
										if($i == date("n",strtotime($val["sub_date1"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月<br /><select name="s_day2">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date1"] != null){
										if($i == date("d",strtotime($val["sub_date1"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
						<td class="t3">
							<select name="s_year3">
								<option value="">----</option>
								<?php for($i = 2013; $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date2"] != null){
										if($i == date("Y",strtotime($val["sub_date2"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年<br /><select name="s_month3">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date2"] != null){
										if($i == date("n",strtotime($val["sub_date2"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月<br /><select name="s_day3">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($val["sub_date2"] != null){
										if($i == date("d",strtotime($val["sub_date2"]))){
											echo ' selected="selected"';
										}
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
						<td class="t4">
							<select name="s_hs">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["sub_h_f"]){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="s_ms">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["sub_m_f"]){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select><br />～<br /><select name="s_he">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["sub_h_t"]){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="s_me">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["sub_m_t"]){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>
						</td>
						<td class="t5">
							<select name="p_year">
								<option value="">----</option>
								<?php for($i = 2013; $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("Y",strtotime($val["prac_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年<br /><select name="p_month">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("n",strtotime($val["prac_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月<br /><select name="p_day">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("d",strtotime($val["prac_date"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
						<td class="t6">
							<select name="p_hs">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["prac_h_f"]){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="p_ms">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["prac_m_f"]){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select><br />～<br /><select name="p_he">
								<option value="">--</option>
								<?php for($i = 0; $i < 24; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["prac_h_t"]){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>&nbsp;：&nbsp;<select name="p_me">
								<option value="">--</option>
								<?php for($i = 0; $i < 60; $i += 10){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == $val["prac_m_t"]){
										echo ' selected="selected"';
									}
								?>><?php echo sprintf("%02d",$i); ?></option>
								<?php } ?>
							</select>
						</td>
						<td class="t7"><input class="s" type="text" name="re_max" value="<?php echo $val["reserve_max"]; ?>" />人</td>
						<td class="t8"><input class="s" type="text" name="re_count" value="<?php echo $val["reserve_cnt"]; ?>" />人</td>
						<td class="t9">
							<select name="re_year">
								<option value="">----</option>
								<?php for($i = 2013; $i <= 2050; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("Y",strtotime($val["deadline"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>年<br /><select name="re_month">
								<option value="">--</option>
								<?php for($i = 1; $i <= 12; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("n",strtotime($val["deadline"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>月<br /><select name="re_day">
								<option value="">--</option>
								<?php for($i = 1; $i <= 31; $i++){ ?>
								<option value="<?php echo $i; ?>"<?php
									if($i == date("d",strtotime($val["deadline"]))){
										echo ' selected="selected"';
									}
								?>><?php echo $i; ?></option>
								<?php } ?>
							</select>日
						</td>
						<td class="t10"><input type="checkbox" name="del_flg[]" value="0"<?php if($val["delflg"] == 0){ echo ' checked="checked"'; } ?> /></td>
						<td class="t11">
							<a style="margin-bottom: 3px;"><input type="submit" value="修正・変更" onclick="val_check(<?php echo $val["id"]; ?>,0)" /></a>
							<a><input type="submit" value="削除" onclick="val_check(<?php echo $val["id"]; ?>,1)" /></a>
						</td>
					</tr>
				</table>
			</form>
			<?php 	} ?>
			<?php } ?>
		</div><!-- END #result -->
	</div><!-- END #main -->
</body>
</html>
<?php mysql_close($link); ?>
