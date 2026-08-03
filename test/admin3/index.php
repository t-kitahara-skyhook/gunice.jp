<?php
session_start();
require("../system3/connect_db.php");
require("../system3/config/function.php");

$area_text = array();
$area_id = array();
try {
	//データーベースに接続　会場取得
	$pdo = new PDO($dsn, $user, $password);
	$sql = 'select * from areatbl';
	$stmt = $pdo->prepare($sql);
	$stmt->execute(array());
	//$result = $stmt->fetch(PDO::FETCH_ASSOC);
	foreach ($stmt as $row) {
		$area_text[] = $row["name"] . "会場";
		$area_id[] = $row["id"];
	}
	//接続終了
	$pdo = null;
}
//接続に失敗した際のエラー処理
catch (PDOException $e) {
	print('エラーが発生しました。:' . $e->getMessage());
	die();
}


if (isset($_POST) == true) {
	foreach ($_POST as $key => $val) {
		$post_data[$key] = htmlspecialchars($val, ENT_QUOTES);
	}
	if (isset($_POST["del_flg"]) == true) {
		$post_data["del_flg"] = htmlspecialchars($_POST["del_flg"][0], ENT_QUOTES);
	} else {
		$post_data["del_flg"] = 1;
	}
}


$result = -1;
switch ($post_data["case"]) {
	case "update":	//修正変更

		break;	//case "update":
	case "new":		//新規登録

		$check_flg = 0;
		if (
			$post_data["course"] != "" &&
			$post_data["area"] != "" &&
			$post_data["class_type"] != "" &&
			$post_data["date1"] != "" &&
			$post_data["time1"] != "" &&
			$post_data["time2"] != "" &&
			$post_data["re_max"] != "" &&
			$post_data["date2"] != ""
		) {
			mb_internal_encoding("UTF-8");
			$year1 = mb_substr($post_data[date1], 0, 4);
			$month1 = mb_substr($post_data[date1], 5, 2);
			$day1 = mb_substr($post_data[date1], 8, 2);

			$year2 = mb_substr($post_data[date2], 0, 4);
			$month2 = mb_substr($post_data[date2], 5, 2);
			$day2 = mb_substr($post_data[date2], 8, 2);

			$time = $post_data[time1] . "〜" . $post_data[time2];

			$sql = "INSERT INTO coursetbl (";
			$sql .= "place,";
			$sql .= "course,";
			$sql .= "type,";
			$sql .= "date,";
			$sql .= "time,";
			$sql .= "reserve_limit,";
			$sql .= "reserve_cnt,";
			$sql .= "deadline,";
			$sql .= "delflg";
			$sql .= ") VALUES (";
			$sql .= $post_data["area"] . ",";
			$sql .= "'" . $post_data["course"] . "',";
			$sql .= $post_data["class_type"] . ",";
			$sql .= "'" . $year1 . "-" . $month1 . "-" . $day1 . "',";
			$sql .= "'" . $time . "',";
			$sql .= $post_data["re_max"] . ",";
			$sql .= "0,";
			$sql .= "'" . $year2 . "-" . $month2 . "-" . $day2 . "',";
			$sql .= "0";
			$sql .= ");";

			if ($check_flg == 1) {
				$att = "日付が正しくありません。";
			} else if ($check_flg == 0) {
				try {
					//データーベースに接続
					$pdo = new PDO($dsn, $user, $password);
					$stmt = $pdo->prepare($sql);
					$stmt->execute();
					$post_data["id"] = $pdo->lastInsertId('id');
					$pdo = null;
					$rows = true;
				}
				//接続に失敗した際のエラー処理
				catch (PDOException $e) {
					$rows = false;
					die();
				}

				if ($rows == true) {
					//$post_data["id"] = mysql_insert_id($link);
					$att = "新規登録しました。（背景が赤色の列です）<br/ >" . $sql;
					$table_class = ' class="re"';
				} else {
					$att = "通信中にエラーが発生しました。<br />再試行してください。<br />";
				}
				unset($rows);
			}
		} else {
			$att = "";
			$att = "新規登録出来ません。<br />データ入力に不備があります。";
		}
		break;	//case "new":
	default:
		break;	//default:
}
switch ($post_data["case"]) {
	case "search":	//検索
	case "update":	//修正変更
	case "new":		//新規登録

		$sql = 'SELECT * FROM coursetbl WHERE ';
		$sql .= 'place=' . $post_data[area] . ' AND course="' . $post_data[course] . '" AND type=' . $post_data["class_type"];
		$sql .= ' ORDER BY date DESC;';

		try {
			//データーベースに接続
			$pdo = new PDO($dsn, $user, $password);
			$stmt = $pdo->prepare($sql);
			$stmt->execute();

			$result = 0;
			$i = 0;
			$date = array();
			foreach ($stmt as $row) {
				$data[$i] = $row;
				$i++;
			}
			$result = $i;

			$pdo = null;
		}
		//接続に失敗した際のエラー処理
		catch (PDOException $e) {
			die();
		}


		unset($rows);
		break;	//case "search","update","new":
	default:
		break;	//default:
}


echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" xml:lang="ja" lang="ja">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta http-equiv="Content-Script-Type" content="Javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1/jquery-ui.min.js"></script>
	<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/themes/smoothness/jquery-ui.css" />
	<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1/themes/redmond/jquery-ui.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/jquery-ui.min.js"></script>
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">


	<title>教習日程管理</title>
	<link rel="stylesheet" href="admin.css" /> <!--※アップロード時　要書き換え-->
	<script type="text/javascript">
		function val_check(val, flg) {
			var form = document.forms["update_" + val];
			if (flg == 1) {
				if (window.confirm("選択された1件を削除します。\nよろしいでしょうか？") == true) {
					var input = document.createElement("input");
					input.setAttribute("type", "hidden");
					input.setAttribute("name", "case_flg");
					input.setAttribute("value", "delete");
					form.appendChild(input);
					form.submit();
					return true
				} else {
					return false;
				}
			} else {
				form.submit();
				return true;
			}
		}
	</script>
	<script>
		$(function() {
			$("#datepicker").datepicker();
			$("#datepicker_2").datepicker();
		});


		jQuery(function($) {
			$.datepicker.regional['ja'] = {
				closeText: '閉じる',
				prevText: '<前',
				nextText: '次>',
				currentText: '今日',
				monthNames: ['1月', '2月', '3月', '4月', '5月', '6月',
					'7月', '8月', '9月', '10月', '11月', '12月'
				],
				monthNamesShort: ['1月', '2月', '3月', '4月', '5月', '6月',
					'7月', '8月', '9月', '10月', '11月', '12月'
				],
				dayNames: ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'],
				dayNamesShort: ['日', '月', '火', '水', '木', '金', '土'],
				dayNamesMin: ['日', '月', '火', '水', '木', '金', '土'],
				weekHeader: '週',
				dateFormat: 'yy年mm月dd日',
				firstDay: 0,
				isRTL: false,
				showMonthAfterYear: true,
				yearSuffix: '年'
			};
			$.datepicker.setDefaults($.datepicker.regional['ja']);
		});

		$(document).ready(function() {
			$('.timepicker').timepicker({
				timeFormat: 'HH:mm',
				interval: 30,
				minTime: '8',
				maxTime: '9:00pm',
				defaultTime: '8',
				startTime: '8:00',
				dynamic: false,
				dropdown: true,
				scrollbar: false
			});
		});
	</script>
	<script>
		$(function() {




			$("select[name=course]").change(function() {
				var lic_val = document.new_form.course.value;

				lic_html = "<select name='class_type'>";

				if (lic_val == "1_s") {
					lic_html += "<option value='1'>学科講習</option>";
				} else if (lic_val == "2_4" || lic_val == "1_4" || lic_val == "3") {
					lic_html += "<option value='1'>学科講習</option><option value='2'>実技講習</option>";
				} else if (lic_val == "2_2" || lic_val == "1_2") {
					lic_html += "<option value='1'>学科講習</option><option value='2'>実技・学科講習</option>";
				}

				lic_html += "</select>";
				$("#course_html").html(lic_html);
			});


			$("select[name=course]").change(function() {
				var lic_val = document.search.course.value;

				lic_html = "<select name='class_type'>";

				if (lic_val == "1_s") {
					lic_html += "<option value='1'>学科講習</option>";
				} else if (lic_val == "2_4" || lic_val == "1_4" || lic_val == "3") {
					lic_html += "<option value='1'>学科講習</option><option value='2'>実技講習</option>";
				} else if (lic_val == "2_2" || lic_val == "1_2") {
					lic_html += "<option value='1'>学科講習</option><option value='2'>実技・学科講習</option>";
				}

				lic_html += "</select>";
				$("#s_course_html").html(lic_html);
			});

			$("input[name=date1]").change(function() {
				var date1 = $("input[name=date1]").val();
				var date1_year = date1.substring(0, 4);
				var date1_month = date1.substring(5, 7);
				var date1_day = date1.substring(8, 10);

				dateObj = new Date(date1_year + "-" + date1_month + "-" + date1_day);
				dateObj.setDate(dateObj.getDate() - 2);
				var yea = dateObj.getFullYear();
				var mon = dateObj.getMonth() + 1;
				var day = dateObj.getDate();
				if (mon < 10) {
					mon = "0" + mon;
				}
				if (day < 10) {
					day = "0" + day;
				}
				$("input[name=date2]").val(yea + "年" + mon + "月" + day + "日");
			});

			var button_area_val = "";
			$(".form_button_inline").on('click', function() {
				var v_button_val = $(this).val();

				if (button_area_val == v_button_val) {
					$(".form_button_inline").css("background", "");
					$(this).css("background", "");
					button_area_val = "";
					console.log(button_area_val);
				} else {
					$(".form_button_inline").css("background", "");
					$(this).css("background", "#ffffff");
					button_area_val = v_button_val;
					console.log(button_area_val);
				}
			});



		});
	</script>
</head>

<body>

	<div id="header">
		<h1>教習日程管理 ver2.0</h1>
		<a href="../login/?st=logout">ログアウト</a>
	</div><!-- END header -->
	<div id="main">
		<div id="att"><?php echo $att; ?></div>
		<div id="forms">
			<form id="search" name="search" action="http://gunice.jp/admin/?" method="post">
				<input type="hidden" name="case" value="search">
				<h2>修正・変更</h2>
				<p>
					検索条件を選んで検索し、<br>
					下記に表示される検索結果から修正・変更をしてください。
				</p>
				<dl>
					<dt>コース</dt>
					<dd>
						<select name="course">
							<option value="" selected="selected">選択してください</option>
							<option value="2_4">２級　学科３日間実技１日４日間コース</option>
							<option value="2_2">２級　２日間コース</option>
							<option value="3">特殊小型　２日間コース</option>
							<option value="1_s">１級　ステップアップ学科2日間コース</option>
							<option value="1_4">１級　学科３日間実技１日４日間コース</option>
							<option value="1_2">１級　２日間コース</option>
						</select>
					</dd>
					<dt>会場</dt>
					<dd>
						<select name="place">
							<option value="">選択してください</option>

							<?php
							$i = 0;
							foreach ($area_text as $row) {
								echo "<option value=" . $area_id[$i] . ">" . $area_text[$i] . "</option>";
								$i++;
							}
							?>
						</select>
					</dd>
					<dt>講習内容</dt>
					<dd id="s_course_html">
						<select name="class_type">
							<option value="">選択してください</option>
							<option value="gakka">学科講習</option>
							<option value="jitsugi">実技講習</option>
						</select>
					</dd>
					<dt>表示年月（基準：学科教習）</dt>
					<dd>
						<select name="year">
							<option value="">----</option>
							<option value="2013">2013</option>
							<option value="2014">2014</option>
							<option value="2015">2015</option>
							<option value="2016">2016</option>
							<option value="2017" selected="selected">2017</option>
							<option value="2018">2018</option>
							<option value="2019">2019</option>
							<option value="2020">2020</option>
							<option value="2021">2021</option>
							<option value="2022">2022</option>
							<option value="2023">2023</option>
							<option value="2024">2024</option>
							<option value="2025">2025</option>
							<option value="2026">2026</option>
							<option value="2027">2027</option>
							<option value="2028">2028</option>
							<option value="2029">2029</option>
							<option value="2030">2030</option>
							<option value="2031">2031</option>
							<option value="2032">2032</option>
							<option value="2033">2033</option>
							<option value="2034">2034</option>
							<option value="2035">2035</option>
							<option value="2036">2036</option>
							<option value="2037">2037</option>
							<option value="2038">2038</option>
							<option value="2039">2039</option>
							<option value="2040">2040</option>
							<option value="2041">2041</option>
							<option value="2042">2042</option>
							<option value="2043">2043</option>
							<option value="2044">2044</option>
							<option value="2045">2045</option>
							<option value="2046">2046</option>
							<option value="2047">2047</option>
							<option value="2048">2048</option>
							<option value="2049">2049</option>
							<option value="2050">2050</option>
						</select>&nbsp;年<select name="month">
							<option value="">--</option>
							<option value="1">1</option>
							<option value="2">2</option>
							<option value="3">3</option>
							<option value="4">4</option>
							<option value="5">5</option>
							<option value="6">6</option>
							<option value="7" selected="selected">7</option>
							<option value="8">8</option>
							<option value="9">9</option>
							<option value="10">10</option>
							<option value="11">11</option>
							<option value="12">12</option>
						</select>月
					</dd>
				</dl>
				<a><input type="submit" value="検索"></a>
			</form>









			<!--新規登録フォーム-->

			<form id="new" name="new_form" action="?" method="post">
				<input type="hidden" name="case" value="new">
				<h3>新規登録</h3>
				<table id="new_form_table">
					<tbody>
						<tr>
							<th>コース</th>
							<td>
								<select name="course">
									<option value="" selected="selected">選択してください</option>
									<option value="2_4">２級　学科３日間実技１日４日間コース</option>
									<option value="2_2">２級　２日間コース</option>
									<option value="3">特殊小型　２日間コース</option>
									<option value="1_s">１級　ステップアップ学科2日間コース</option>
									<option value="1_4">１級　学科３日間実技１日４日間コース</option>
									<option value="1_2">１級　２日間コース</option>
								</select>
							</td>
						</tr>
						<tr>
							<th>会場</th>
							<td class="new_area">
								<select name="area">
									<option value="">選択してください</option>
									<?php
									$i = 0;
									foreach ($area_text as $row) {
										echo "<option value=" . $area_id[$i] . ">" . $area_text[$i] . "</option>";
										$i++;
									}
									?>
								</select>
							</td>
						</tr>

						<tr>
							<th>実施内容</th>
							<td id="course_html">

							</td>
						</tr>

						<tr>
							<th>実施日</th>
							<td>
								<input type="text" id="datepicker" name="date1" class="form_text_date" />
							</td>
						</tr>
						<tr>
							<th>実施時間</th>
							<td>
								<input type="text" class="timepicker" name="time1" />&nbsp;〜&nbsp;<input type="text" class="timepicker" name="time2" />
							</td>
						</tr>
						<tr>
							<th>申込上限人数</th>
							<td><input class="s" type="text" name="re_max" value="" />人</td>
						</tr>
						<tr>
							<th>締切日</th>
							<td>
								<input type="text" id="datepicker_2" name="date2" class="form_text_date" />
							</td>
						</tr>
					</tbody>
				</table>
				<a><input type="submit" value="新規登録"></a>
			</form>
			<div class="c_both">
				<hr />
			</div>
		</div><!-- END #forms -->

		<div id="result">
			<?php if ($result == 0) { ?>
				<h4>検索条件の教習日程はありません</h4>
			<?php } else if ($result > 0) { ?>
				<h4>検索結果<?php echo $result; ?>件</h4>
				<table>
					<tr>
						<th class="t1">コース</th>
						<th class="t2">会場</th>
						<th class="t3">講習内容</th>
						<th class="t4">実施日</th>
						<th class="t5">実施時間</th>
						<th class="t6">申込上限人数</th>
						<th class="t7">申込人数</th>
						<th class="t8">締切日</th>
						<th class="t9">表示</th>
						<th class="t10">修正・変更・削除</th>
					</tr>

					<?php
					$dtp_c = 0;
					$val_c = 0;
					foreach ($data as $val) {
						$val_c++; ?>
						<form id="update" name="update_<?php echo $val["id"]; ?>" action="?" method="post" onsubmit="return false;">
							<input type="hidden" name="case" value="update" />
							<input type="hidden" name="id" value="<?php echo $val["id"]; ?>" />
							<input type="hidden" name="area" value="<?php echo $val["place"]; ?>" />
							<tr <?php if ($val["id"] == $post_data["id"]) {
									echo $table_class;
								} ?>>
								<td class="t1">
									<select name="course">
										<?php
										echo "<option value='2_4'";
										if ($val["course"] == "2_4") {
											echo " selected='selected'";
										}
										echo ">２級　学科３日間実技１日４日間コース</option>";
										echo "<option value='2_2'";
										if ($val["course"] == "2_2") {
											echo " selected='selected'";
										}
										echo ">２級　２日間コース</option>";
										echo "<option value='3'";
										echo ">特殊小型　２日間コース</option>";
										if ($val["course"] == "3") {
											echo " selected='selected'";
										}
										echo "<option value='1_s'";
										echo ">１級　ステップアップ学科2日間コース</option>";
										if ($val["course"] == "1_s") {
											echo " selected='selected'";
										}
										echo "<option value='1_4'";
										if ($val["course"] == "1_4") {
											echo " selected='selected'";
										}
										echo ">１級　学科３日間実技１日４日間コース</option>";
										echo "<option value='1_2'";
										if ($val["course"] == "1_2") {
											echo " selected='selected'";
										}
										echo ">１級　２日間コース</option>";
										?>
									</select>
								</td>
								<td class="t2">
									<select name="area">
										<?php
										$i = 0;
										foreach ($area_text as $row) {
											echo "<option value=" . $area_id[$i];
											if ($val["place"] == $area_id[$i]) {
												echo " selected='selected'";
											}
											echo ">" . $area_text[$i] . "</option>";
											$i++;
										}
										?>
									</select>
								</td>
								<td class="t3">
									<select name="course_type">
										<?php
										if ($val["course"] == "1_2" || $val["course"] == "2_2") {
											echo "<option valie='1'";
											if ($val[type] == 1) {
												echo " selected='selected'";
											}
											echo ">学科講習</option>";
											echo "<option valie='2'";
											if ($val[type] == 2) {
												echo " selected='selected'";
											}
											echo ">実技・学科講習</option>";
										} else if ($val["course"] == "1_4" || $val["course"] == "2_4" || $val["course"] == "3") {
											echo "<option valie='1'";
											if ($val[type] == 1) {
												echo " selected='selected'";
											}
											echo ">学科講習</option>";
											echo "<option valie='2'";
											if ($val[type] == 2) {
												echo " selected='selected'";
											}
											echo ">実技講習</option>";
										} else if ($val["course"] == "1_s") {
											echo "<option valie='1'";
											echo ">学科講習</option>";
										}
										?>
									</select>
								</td>
								<td class="t4">
									<script>
										<?php
										$dtp = "dpicker_" . $dtp_c;
										$dtp2 = "#" . $dtp;
										$dtp_c++;
										$year1 = mb_substr($val["date"], 0, 4);
										$month1 = mb_substr($val["date"], 5, 2);
										$day1 = mb_substr($val["date"], 8, 2);
										?>
										$(function() {
											$('<?php echo $dtp2 ?>').datepicker();
										});
									</script>
									<input type='text' id='<?php echo $dtp ?>' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='date1' class='form_text_date' />
								</td>
								<td class="t5">
									<?php
									$time1 = mb_substr($val["time"], 0, 5);
									$time2 = mb_substr($val["time"], 6, 5);
									?>
									<script>
										$(document).ready(function() {
											$('.timepicker<?php echo $val_c ?>').timepicker({
												timeFormat: 'HH:mm',
												interval: 30,
												minTime: '8',
												maxTime: '9:00pm',
												defaultTime: '<?php echo $time1 ?>',
												startTime: '8:00',
												dynamic: false,
												dropdown: true,
												scrollbar: false
											});
											$('.timepicker<?php echo $val_c ?>_2').timepicker({
												timeFormat: 'HH:mm',
												interval: 30,
												minTime: '8',
												maxTime: '9:00pm',
												defaultTime: '<?php echo $time2 ?>',
												startTime: '8:00',
												dynamic: false,
												dropdown: true,
												scrollbar: false
											});
										});
									</script>
									<input type="text" class="timepicker<?php echo $val_c ?>" name="time1" value="<?php echo $time1 ?>" /><br />
									〜<br />
									<input type="text" class="timepicker<?php echo $val_c ?>_2" name="time2" value="<?php echo $time2 ?>" />
								</td>
								<td class="t6">
									<input type="text" class="s" name="re_max" value="<?php echo $val["reserve_limit"]; ?>">人
								</td>
								<td class="t7">
									<input class="s" type="text" name="re_count" value="<?php echo $val["reserve_cnt"]; ?>" />人
								</td>
								<td class="t8">
									<script>
										<?php
										$dtp = "dpicker_" . $dtp_c . "_2";
										$dtp2 = "#" . $dtp;
										$dtp_c++;
										$year2 = mb_substr($val[deadline], 0, 4);
										$month2 = mb_substr($val[deadline], 5, 2);
										$day2 = mb_substr($val[deadline], 8, 2);
										?>
										$(function() {
											$('<?php echo $dtp2 ?>').datepicker();
										});
									</script>
									<input type='text' id='<?php echo $dtp ?>' value='<?php echo $year2 ?>年<?php echo $month2 ?>月<?php echo $day2 ?>日' name='date2' class='form_text_date' />
								</td>
								<td class="t9">
									<input type="checkbox" name="del_flg[]" value="0" <?php if ($val["delflg"] == 0) {
																							echo ' checked="checked"';
																						} ?> />
								</td>
								<td class="t10">
									<a style="margin-bottom: 3px;"><input type="submit" value="修正・変更" onclick="val_check(<?php echo $val["id"]; ?>,0)" /></a>
									<a><input type="submit" value="削除" onclick="val_check(<?php echo $val["id"]; ?>,1)" /></a>
								</td>
							</tr>
						</form>
					<?php 	} ?>

				<?php } ?>

		</div><!-- END #result -->
	</div><!-- END #main -->

	<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
</body>

</html>