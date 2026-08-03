<?php
$i = 0;

$user_course = "";
$user_gakka = "";
$user_jitsugi = "";
$user_tsukakka = "";
$user_area  = "";

$user_course = $_POST["user_course"];
$user_gakka = $_POST["user_gakka"];
$user_jitsugi = $_POST["user_jitsugi"];
$user_tsukakka = isset($_POST["user_tsukakka"]) ? $_POST["user_tsukakka"] : "";
$user_area = $_POST["user_area"];

if (isset($_SESSION["user_course"]) && empty($_POST["user_course"])) {
	$user_course = $_SESSION["user_course"];
	$user_gakka = $_SESSION["user_gakka"];
	$user_jitsugi = $_SESSION["user_jitsugi"];
	$user_tsukakka = isset($_SESSION["user_tsukakka"]) ? $_SESSION["user_tsukakka"] : "";
	$user_area = $_SESSION["user_area"];
}

$seasonoff_flg = 1;
if (seasonoff() == 0) {
	if ($user_course === "2_2" || $user_course === "2_3") {
		if ($user_area == 8 || $user_area == 4) {
			$seasonoff_flg = 0;
		} else {
			$seasonoff_flg = 1;
		}
	} else if ($user_course == "3_2" || $user_course == "3_3") {
		if ($user_area == "0") {
			$seasonoff_flg = 0;
		} else {
			$seasonoff_flg = 1;
		}
	} else {
		$seasonoff_flg = 1;
	}
} else {
	$seasonoff_flg = 1;
}

function is_session($key)
{
	if (isset($_SESSION[$key])) {
		return $_SESSION[$key];
	} else {
		return '';
	}
}


require(dirname(__FILE__) . "/../../connect_db.php");
require(dirname(__FILE__) . "/database_general.php");
?>

<style>
/* === 受講者情報フォーム モバイル最適化 === */
@media screen and (max-width: 768px) {
	#con_frm .res_table table { width: 100% !important; max-width: 100%; }
	#con_frm .res_table table th { width: auto; }
}
@media screen and (max-width: 600px) {
	#con_frm .res_table { padding: 0 12px; box-sizing: border-box; }
	#con_frm .res_table table,
	#con_frm .res_table table tbody,
	#con_frm .res_table table tr,
	#con_frm .res_table table th,
	#con_frm .res_table table td {
		display: block;
		width: 100% !important;
		box-sizing: border-box;
	}
	#con_frm .res_table table { border: 0; }
	#con_frm .res_table table th {
		background-color: #FFFFEB;
		border: 1px solid #CCC;
		border-bottom: 0;
		padding: 10px 12px;
		font-weight: bold;
	}
	#con_frm .res_table table td {
		border: 1px solid #CCC;
		padding: 12px;
		margin-bottom: 10px;
	}
	/* 入力欄：横幅いっぱい・iOSの自動ズーム防止に font-size:16px */
	#con_frm input[type="text"],
	#con_frm textarea,
	#con_frm select {
		font-size: 16px;
		padding: 10px;
		box-sizing: border-box;
		max-width: 100%;
	}
	#con_frm input.ctrl01,
	#con_frm input.ctrl02,
	#con_frm input.ctrl02_2,
	#con_frm textarea.ctrl04_2 {
		width: 100% !important;
		height: auto;
	}
	#con_frm textarea.ctrl04_2 { height: 120px; }
	/* 郵便番号・電話・年齢など短い入力は固定幅で横並び維持 */
	#con_frm input.ctrl05 { width: 4.5em !important; display: inline-block; }
	/* ボタンは縦並び・タップしやすく */
	.button01 input { display: block; width: 100%; margin: 8px auto; padding: 14px 0; font-size: 16px; box-sizing: border-box; }
}
</style>

<div id="schedule_progress">
	<div id="comment_box">
		<div id="comment">
			<strong>STEP 2/3</strong>
			<span>受講者情報の入力</span>
		</div>
	</div>
	<progress id="progress_bar" value="60" max="100"></progress>
</div>

<span class="attention">
	<?php echo is_session("error"); ?>
</span>

<form name="con_frm" id="con_frm" action="./reserve.php?p=check" method="post">
	<input type="hidden" name="attend_id" value="<?php echo $id; ?>" />

	<div class="res_table">
		<table>
			<tr>
				<th>コース<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<input type="hidden" name="user_course" value="<?php echo $user_course; ?>" />
					<?php echo $course_text[$user_course]; ?>
				</td>
			</tr>

			<tr>
				<th>会場<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<input type="hidden" name="user_area" value="<?php echo $user_area; ?>" />
					<?php echo area_write($user_area, '', $user_course); ?>
				</td>
			</tr>

			<tr>
				<th>申込受講日<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<input type="hidden" name="user_gakka" value="<?php echo $user_gakka; ?>" />
					<input type="hidden" name="user_jitsugi" value="<?php echo $user_jitsugi; ?>" />
					<input type="hidden" name="user_tsukakka" value="<?php echo $user_tsukakka; ?>" />
					<strong>【学科教習】</strong><br />
					<?php
					echo class_write('gakka', $user_gakka);
					if ($user_course != "1_s") {
						echo "<strong>【実技教習】</strong></br >";
						echo class_write('jitsugi', $user_jitsugi);
					}
					?>

				</td>
			</tr>

			<tr>
				<th>お名前&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="name_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="name" value="<?php echo is_session("name"); ?>" /></td>
			</tr>

			<tr>
				<th>ふりがな&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="kana_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="kana" value="<?php echo is_session("kana"); ?>" /></td>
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
				<td><input class="ctrl05" type="text" name="age" value="<?php echo is_session("age"); ?>" />歳</td>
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
					<input class="ctrl05" type="text" id="zip1" name="zip1" maxlength="3" value="<?php echo is_session("zip1"); ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1','address2');" />
					&nbsp;-&nbsp;<input class="ctrl05" type="text" id="zip2" name="zip2" maxlength="4" value="<?php echo is_session("zip2"); ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" />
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
																if (isset($_SESSION["state"])) {
																	if ($_SESSION["state"] == $val) {
																		echo ' selected="selected"';
																	}
																} else {
																	if ($val == "愛知県") {
																		echo ' selected="selected"';
																	}
																}
																?>><?php echo $val; ?></option>
						<?php } ?>
					</select>&nbsp;都道府県
					<br />
					<input class="ctrl01" type="text" id="address1" name="address1" value="<?php echo is_session("address1"); ?>" />&nbsp;市区町村<br />
					<input class="ctrl01" type="text" id="address2" name="address2" value="<?php echo is_session("address2"); ?>" />&nbsp;番地
				</td>
			</tr>


			<tr>
				<th>連絡先電話番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="tel_er" class="con_frm_er"></span><input class="ctrl05" type="text" name="tel1" value="<?php echo is_session("tel1"); ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel2" value="<?php is_session("tel2"); ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel3" value="<?php is_session("tel3"); ?>" /></td>
			</tr>

			<tr>
				<th>メールアドレス&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td><span id="mail_er" class="con_frm_er"></span><input class="ctrl02_2" type="text" name="mail" value="<?php echo is_session("mail"); ?>" /></td>
			</tr>

			<tr>
				<th>現在所有する免許の種類&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td>
					<span id="license_er" class="con_frm_er"></span>
					<?php
					$license = array("なし", "1級・2級", "その他");
					$i = 0;
					foreach ($license as $val) {
						if ($i > 0) {
							echo "　";
						}
					?>
						<label>
							<input name="license" class="license" type="radio" value="<?php echo $val; ?>" <?php
																											if (isset($_SESSION['license'])) {
																												if ($_SESSION["license"] == $val) {
																													echo ' checked="checked"';
																												}
																											}
																											if (!isset($_SESSION["license"]) && $val == "なし") {
																												echo ' checked="checked"';
																											}

																											?> />&nbsp;<?php echo $val; ?>
						</label>
					<?php
						$i++;
					}
					?>
				</td>
			</tr>
			<?php if ($user_course != "1_s") : ?>
				<tr>
					<th>セットコース&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
					<td>
						<Small><strong>セットコース : 特殊小型船舶と1,2級小型を一緒に受講して頂くとよりお得に受講して頂けます。</strong></Small><br />
						<label><input type="radio" name="set_course" value="none" checked>
							お申込みなし</label><Br />
						<?php if ($user_course == "3_2" || $user_course == "3_3") : ?>
							<label><input type="radio" name="set_course" value="1" <?php
																					if (isset($_SESSION['set_course'])) {
																						if ($_SESSION['set_course'] === '1') echo 'checked';
																					}
																					?>>
								１級＋特殊セットで申し込む</label><br />
						<?php endif; ?>
						<label><input type="radio" name="set_course" value="2" <?php
																				if (isset($_SESSION['set_course'])) {
																					if ($_SESSION['set_course'] === '2') echo 'checked';
																				} ?>>
							２級＋特殊セットで申し込む</label><br />
					</td>
				</tr>
			<?php endif; ?>
			<tr>
				<th>お支払い方法&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
				<td class="payment_info">
					<input type="radio" class="payment" name="payment" value="normal" checked>
					<label for="payment">銀行振込</label><br />
				</td>
			</tr>
			<th>備考・その他お問い合わせ</th>
			<td><textarea name="comment" class="ctrl04_2" wrap="hard"><?php echo is_session("comment"); ?></textarea></td>
			</tr>
		</table>
	</div>


	<script>
		function payment_change(x) {
			var li_val = $('input[name="license"]:checked').val();
			var y_course = "<?php echo $course_text[$user_course]; ?>";
			var y_area = <?php echo $user_area; ?>;
			var select_set = $('input[name="set_course"]:checked').val();
			if (y_course.match(/1級/)) {
				li_val = "１級";
			}
			if (y_area == 2 && select_set == 1) {
				li_val = "美濃加茂１級セット";
			}
			if (y_area == 4 || y_area == 5) {
				li_val = "西浦";
			}
			if (x) {
				li_val = x;
			}
			console.log(li_val);
			var paypay = '<label for="payment2"><input type="radio" id="payment2" name="payment" value="paypay">&nbsp;PayPay決済</label><br /><small>※講習の５日前までにグーニース事務所にお越しいただき決済してください。(※更新執行講習の方は当日決済可能)</small><br />';
			var paypay = '';
			var card = '<label for="payment_2"><input type="radio" id="payment_2" name="payment" value="card">&nbsp;クレジットカード(オンライン決済)</label>';
			//card = '<strong>※ただいまクレジットカードでの決済は一時休止しております。</strong><br />';
			$(function() {
				if (li_val == "なし") {
					//$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />');
					$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />' + paypay + card + '<?php if ($seasonoff_flg == 0) : ?><br /><strong style="color: red">※銀行振込のみ場合のみ、シーズンオフ特別価格が適応されますのでご注意ください。(セットコースは特別価格の適応外です。)</strong><br /><?php endif; ?>');
				} else if (li_val == "カード") {
					$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />' + paypay + card + '<?php if ($seasonoff_flg == 0) : ?><br /><strong style="color: red">※銀行振込のみ場合のみ、シーズンオフ特別価格が適応されますのでご注意ください。(セットコースは特別価格の適応外です。)</strong><br /><?php endif; ?>');
				} else if (li_val == "美濃加茂１級セット") {
					$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />' + paypay + '<small>※こちらのセットコースは、クレジットカード決済には対応しておりません。申し訳ございません。</small>');
				} else if (li_val == '西浦') {
					$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />' + paypay + '<strong style="color: red">※西浦会場の特別価格講習は銀行振込のみ対応しております。</strong>');
				} else if (li_val != "なし" && y_course.match(/特殊/)) {
					$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />' + paypay + '<small>※新規の免許取得以外の場合は、クレジットカード決済には対応しておりません。申し訳ございません。</small>');
				}
			});
		}

		$('input[name="license"]:radio').change(function() {
			payment_change();
		});
		$('input[name="set_course"]:radio').change(function() {
			payment_change();
		});
		/*
		$(window).load() {
			payment_change();
		}*/

		$(window).on('load', payment_change());

		$(function() {
			$('a.test_button').click(function(e) {
				e.preventDefault();
				e.stopPropagation();
				payment_change('カード');
				console.log("test");
			});
		});
	</script>


	<div class="button01">
		<input type="button" onclick="location.href='./schedule.php?course=<?php echo $user_course; ?>&area=<?php echo $user_area; ?>&pg=<?php echo urlencode($user_gakka); ?>&pj=<?php echo urlencode($user_jitsugi); ?>&pt=<?php echo urlencode($user_tsukakka); ?>'" value="日付の選択に戻る" class="new_button" />
		<input type="button" onclick="submit_check()" value="お申込み内容確認" class="nextbutton" />
	</div><!-- END .button -->
</form>

<!--
<a class="test_button" style="width: 20px; height: 20px; background-color: #fefefe; display: block; margin: 0px auto;">　</a>
-->