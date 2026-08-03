<?php


require(dirname(__FILE__) . "/../../connect_db.php");
//require(dirname(__FILE__) . "/database_general.php");

try {
	//データーベースに接続
	$pdo = new PDO($dsn, $user, $password); // array(PDO::ATTR_PERSISTENT => true))
	$sql = 'select * from kakuyasutbl where delflg = 0 and id = :id and date >= DATE_ADD(CURRENT_DATE, INTERVAL 3  WEEK) and reserve_limit-reserve_cnt >= 1';
	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':id', $getted_id);
	$stmt->execute();
	//接続終了
	$pdo = null;

	foreach ($stmt as $row) {
		$read_course = $row['course'];
		// DateTimeオブジェクトを作成
		$date = new DateTime($row['date']);
		$formatter = new IntlDateFormatter(
			'ja_JP',                               // ロケールを日本語に設定
			IntlDateFormatter::FULL,               // 日付と時刻のフル表示
			IntlDateFormatter::NONE,               // 時刻は表示しない
			'Asia/Tokyo',                          // タイムゾーンを東京に設定
			IntlDateFormatter::GREGORIAN,          // グレゴリオ暦を使用
			'yyyy年MM月dd日(E)'                    // 年月日と曜日の表示形式
		);
		// フォーマットした日付を表示
		$formattedDate = $formatter->format($date);
	}
}
//接続に失敗した際のエラー処理
catch (PDOException $e) {
	print('エラーが発生しました。:' . $e->getMessage());
	die();
}

//土日判定
function adjustDateToFridayIfWeekend($v_date)
{
	// DateTimeオブジェクトを作成
	$dateTime = new DateTime($v_date);
	$dateTime->modify('-1 day'); //振込確認用に１日前に
	setlocale(LC_ALL, 'ja_JP.UTF-8');

	// 曜日を取得（0（日曜日）から6（土曜日））
	$weekday = $dateTime->format('w');

	// 土曜日の場合、2日前の金曜日に調整
	if ($weekday == 6) {
		$dateTime->sub(new DateInterval('P2D'));
	}
	// 日曜日の場合、1日前の金曜日に調整
	elseif ($weekday == 0) {
		$dateTime->sub(new DateInterval('P2D'));
	}

	// 調整後の日付を文字列で返す
	/*
	return strftime(
		'%Y年%m月%d日(%a)',
		$dateTime->getTimestamp()
	);*/

	return $dateTime;

	//return $dateTime->format('Y-m-d');
}

?>




<span class="attention">
	<?php echo $_SESSION["kakuyasu_error"]; ?>
</span>

<form name="con_frm" id="con_frm" action="?p=check" method="post">
	<input type="hidden" name="attend_id" value="<?php echo $getted_id; ?>" />

	<div class="res_table">
		<table>
			<tr>
				<th>コース<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<input type="hidden" name="attend_id" value="<?php echo $getted_id; ?>" />
					<?php
					if ($read_course == 2) {
						echo '【種類】２級小型<br>';
					} else if ($read_course == 3) {
						echo '【種類】特殊小型(ジェット)<br>';
					}

					echo "【日程】" . $formattedDate;
					?>


				</td>
			</tr>


			<tr>
				<th>お名前&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="name_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="name" value="<?php if (isset($_SESSION["name"])) {
																															echo $_SESSION["name"];
																														} ?>" /></td>
			</tr>

			<tr>
				<th>ふりがな&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="kana_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="kana" value="<?php if (isset($_SESSION["kana"])) {
																															echo $_SESSION["kana"];
																														} ?>" /></td>
			</tr>

			<tr>
				<th>生年月日&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<span id="birth_er" class="con_frm_er"></span>
					<select name="birth_year">
						<option value="">----</option>
						<?php for ($i = (date("Y") - 80); $i <= (date("Y") - 15); $i++) { ?>
							<option value="<?php echo $i; ?>" <?php
																if (isset($_SESSION['birth_year'])) {
																	if ($_SESSION["birth_year"] == $i) {
																		echo ' selected="selected"';
																	}
																}
																?>><?php echo $i; ?></option>
						<?php } ?>
					</select>年&nbsp;<select name="birth_month">
						<option value="">--</option>
						<?php for ($i = 1; $i <= 12; $i++) { ?>
							<option value="<?php echo $i; ?>" <?php
																if (isset($_SESSION['birth_month'])) {
																	if ($_SESSION["birth_month"] == $i) {
																		echo ' selected="selected"';
																	}
																}
																?>><?php echo $i; ?></option>
						<?php } ?>
					</select>月&nbsp;<select name="birth_day">
						<option value="">--</option>
						<?php for ($i = 1; $i <= 31; $i++) { ?>
							<option value="<?php echo $i; ?>" <?php
																if (isset($_SESSION['birth_day'])) {
																	if ($_SESSION["birth_day"] == $i) {
																		echo ' selected="selected"';
																	}
																}
																?>><?php echo $i; ?></option>
						<?php } ?>
					</select>日
				</td>
			</tr>

			<tr>
				<th>年齢</th>
				<td><input class="ctrl05" type="text" name="age" value="<?php if (isset($_SESSION['age'])) {
																			echo $_SESSION["age"];
																		} ?>" />歳</td>
			</tr>

			<tr>
				<th>性別</th>
				<td>
					<?php
					$sex = array("男", "女");
					$i = 0;
					foreach ($sex as $val) {
						if ($i > 0) {
							echo "　";
						}
					?>
						<label>
							<input name="sex" type="radio" value="<?php echo $val; ?>" <?php
																						if (isset($_SESSION['sex'])) {
																							if ($_SESSION["sex"] == $val) {
																								echo ' checked="checked"';
																							}
																						}
																						?> />&nbsp;<?php echo $val; ?>
						</label>
					<?php
						$i++;
					}
					?>
				</td>
			</tr>

			<tr>
				<th>郵便番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<span id="zip_er" class="con_frm_er"></span>
					<input class="ctrl05" type="text" id="zip1" name="zip1" maxlength="3" value="<?php if (isset($_SESSION['zip1'])) {
																										echo $_SESSION["zip1"];
																									} ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1','address2');" />
					&nbsp;-&nbsp;<input class="ctrl05" type="text" id="zip2" name="zip2" maxlength="4" value="<?php if (isset($_SESSION['zip2'])) {
																													echo $_SESSION["zip2"];
																												} ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" />
				</td>
			</tr>

			<tr>
				<th>ご住所&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<span id="state_er" class="con_frm_er"></span>
					<select id="state" name="state">
						<?php
						$state = array("北海道", "青森県", "秋田県", "岩手県", "山形県", "宮城県", "栃木県", "福島県", "山梨県", "群馬県", "茨城県", "千葉県", "埼玉県", "東京都", "神奈川県", "静岡県", "長野県", "愛知県", "岐阜県", "新潟県", "富山県", "石川県", "福井県", "滋賀県", "京都府", "三重県", "和歌山県", "奈良県", "大阪府", "兵庫県", "鳥取県", "島根県", "岡山県", "広島県", "山口県", "高知県", "徳島県", "香川県", "愛媛県", "福岡県", "佐賀県", "長崎県", "熊本県", "宮崎県", "大分県", "鹿児島県", "沖縄県");
						foreach ($state as $val) {
						?>
							<option value="<?php echo $val; ?>" <?php
																if (isset($_SESSION['state'])) {
																	if ($_SESSION["state"] != "") {
																		if ($_SESSION["state"] == $val) {
																			echo ' selected="selected"';
																		}
																	} else {
																		if ($val == "愛知県") {
																			echo ' selected="selected"';
																		}
																	}
																}
																?>><?php echo $val; ?></option>
						<?php } ?>
					</select>&nbsp;都道府県
					<br />
					<input class="ctrl01" type="text" id="address1" name="address1" value="<?php if (isset($_SESSION['address1'])) {
																								echo $_SESSION["address1"];
																							} ?>" />&nbsp;市区町村<br />
					<input class="ctrl01" type="text" id="address2" name="address2" value="<?php if (isset($_SESSION['address2'])) {
																								echo $_SESSION["address2"];
																							} ?>" />&nbsp;番地
				</td>
			</tr>


			<tr>
				<th>連絡先電話番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="tel_er" class="con_frm_er"></span><input class="ctrl05" type="text" name="tel1" value="<?php if (isset($_SESSION['tel1'])) {
																															echo $_SESSION["tel1"];
																														} ?>" />&nbsp;-&nbsp;

					<input class="ctrl05" type="text" name="tel2" value="<?php if (isset($_SESSION['tel2'])) {
																				echo $_SESSION["tel2"];
																			} ?>" />&nbsp;-&nbsp;
					<input class="ctrl05" type="text" name="tel3" value="<?php if (isset($_SESSION['tel3'])) {
																				echo $_SESSION["tel3"];
																			} ?>" />
				</td>
			</tr>

			<tr>
				<th>メールアドレス&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="mail_er" class="con_frm_er"></span><input class="ctrl02_2" type="text" name="mail" value="<?php if (isset($_SESSION['mail'])) {
																															echo $_SESSION["mail"];
																														} ?>" /></td>
			</tr>

			<tr>
				<th>お振込予定日&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td class="payment_info">
					<span id="transferdate_er" class="con_frm_er"></span>

					<?php
					$transfer_limited_date = $date;
					$transfer_limited_date->modify('-17 day'); // 17日前の日付を取得する場合
					$limit = adjustDateToFridayIfWeekend($transfer_limited_date->format('Y-m-d'));
					?>
					<input type="date" name="transferdate" value="<?php if (isset($_SESSION['transferdate'])) {
																		echo $_SESSION["transferdate"];
																	} ?>" min="<?php
																				$today = new DateTime();
																				echo $today->format('Y-m-d');
																				?>" max="<?php echo $limit->format('Y-m-d'); ?>"><br>
					<span class="tranferdate_attention">
						<strong>お振込期限：<?php
										//echo strftime('%Y年%m月%d日(%a)', $limit->getTimestamp());
										$formatter = new IntlDateFormatter(
											'ja_JP',                               // ロケールを日本語に設定
											IntlDateFormatter::FULL,               // 日付と時刻のフル表示
											IntlDateFormatter::NONE,               // 時刻は表示しない
											'Asia/Tokyo',                          // タイムゾーンを東京に設定
											IntlDateFormatter::GREGORIAN,          // グレゴリオ暦を使用
											'yyyy年MM月dd日(E)'                    // 年月日と曜日の表示形式
										);
										// フォーマットした日付を表示
										echo $formatter->format($limit);
										?></strong>
						※受講日の17日前には入金が確認できるようにお振込みをお願いします。
					</span>
				</td>
			</tr>
			<th>備考・その他お問い合わせ</th>
			<td><textarea name="comment" class="ctrl04_2" wrap="hard"><?php if (isset($_SESSION['comment'])) {
																			echo $_SESSION["comment"];
																		} ?></textarea></td>
			</tr>
		</table>
	</div>

	<div class="button01">
		<input type="button" onclick="location.href='./kakuyasu.php'" value="日付の選択に戻る" class="new_button" />
		<input type="button" onclick="submit_check()" value="お申込み内容確認" class="nextbutton" />
	</div><!-- END .button -->
</form>

<!--
<a class="test_button" style="width: 20px; height: 20px; background-color: #fefefe; display: block; margin: 0px auto;">　</a>
-->