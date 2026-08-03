<?php
$i=0;

$user_course = "";
$user_gakka = "";
$user_jitsugi = "";
$user_area  = "";

		$user_course = $_POST["user_course"];
		$user_gakka = $_POST["user_gakka"];
		$user_jitsugi = $_POST["user_jitsugi"];
		$user_area = $_POST["user_area"];

    if(isset($_SESSION["user_course"])&& empty($_POST["user_course"]))
      {
        $user_course = $_SESSION["user_course"];
    		$user_gakka = $_SESSION["user_gakka"];
    		$user_jitsugi = $_SESSION["user_jitsugi"];
				$user_area = $_SESSION["user_area"];
      }



require(dirname(__FILE__)."/../../connect_db.php");
require(dirname(__FILE__)."/database_general.php");
?>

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
	<?php echo $_SESSION["error"]; ?>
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
		<?php echo area_write($user_area,'',$user_course); ?>
	</td>
	</tr>

	<tr>
	<th>申込受講日<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="user_gakka" value="<?php echo $user_gakka; ?>" />
		<input type="hidden" name="user_jitsugi" value="<?php echo $user_jitsugi; ?>" />
		<strong>【学科教習】</strong><br />
			<?php
			echo class_write('gakka',$user_gakka);
			if($user_course != "1_s")
				{
					echo "<strong>【";
					if($user_course == "2_2"){echo "学科・実技教習";}else{echo "実技教習";}
					echo "】</strong></br >";
					echo class_write('jitsugi',$user_jitsugi);
				}
        ?>

	</td>
	</tr>

	<tr>
	<th>お名前&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><span id="name_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="name" value="<?php echo $_SESSION["name"]; ?>" /></td>
	</tr>

	<tr>
	<th>ふりがな&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><span id="kana_er" class="con_frm_er"></span><input class="ctrl01" type="text" name="kana" value="<?php echo $_SESSION["kana"]; ?>" /></td>
	</tr>

	<tr>
	<th>生年月日&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<span id="birth_er" class="con_frm_er"></span>
		<select name="birth_year">
			<option value="">----</option>
			<?php for($i = (date("Y") - 80); $i <= (date("Y") - 15); $i++){ ?>
			<option value="<?php echo $i; ?>"<?php
				if($_SESSION["birth_year"] == $i){
					echo ' selected="selected"';
				}
			?>><?php echo $i; ?></option>
			<?php } ?>
		</select>年&nbsp;<select name="birth_month">
			<option value="">--</option>
			<?php for($i = 1; $i <= 12; $i++){ ?>
			<option value="<?php echo $i; ?>"<?php
				if($_SESSION["birth_month"] == $i){
					echo ' selected="selected"';
				}
			?>><?php echo $i; ?></option>
			<?php } ?>
		</select>月&nbsp;<select name="birth_day">
			<option value="">--</option>
			<?php for($i = 1; $i <= 31; $i++){ ?>
			<option value="<?php echo $i; ?>"<?php
				if($_SESSION["birth_day"] == $i){
					echo ' selected="selected"';
				}
			?>><?php echo $i; ?></option>
			<?php } ?>
		</select>日
	</td>
	</tr>

	<tr>
	<th>年齢</th>
	<td><input class="ctrl05" type="text" name="age" value="<?php echo $_SESSION["age"]; ?>" />歳</td>
	</tr>

	<tr>
	<th>性別</th>
	<td>
		<?php
			$sex = array("男","女");
			$i = 0;
			foreach($sex as $val){
				if($i > 0){
					echo "　";
				}
		?>
		<label>
			<input name="sex" type="radio" value="<?php echo $val; ?>"<?php
				if($_SESSION["sex"] == $val){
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

	<tr>
	<th>郵便番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
    <span id="zip_er" class="con_frm_er"></span>
    <input class="ctrl05" type="text" id="zip1" name="zip1" maxlength="3" value="<?php echo $_SESSION["zip1"]; ?>"
    onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1','address2');" />
    &nbsp;-&nbsp;<input class="ctrl05" type="text" id="zip2" name="zip2" maxlength="4" value="<?php echo $_SESSION["zip2"]; ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" /></td>
	</tr>

	<tr>
	<th>ご住所&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<span id="state_er" class="con_frm_er"></span>
		<select id="state" name="state">
			<?php
				$state = array("北海道","青森県","秋田県","岩手県","山形県","宮城県","栃木県","福島県","山梨県","群馬県","茨城県","千葉県","埼玉県","東京都","神奈川県","静岡県","長野県","愛知県","岐阜県","新潟県","富山県","石川県","福井県","滋賀県","京都府","三重県","和歌山県","奈良県","大阪府","兵庫県","鳥取県","島根県","岡山県","広島県","山口県","高知県","徳島県","香川県","愛媛県","福岡県","佐賀県","長崎県","熊本県","宮崎県","大分県","鹿児島県","沖縄県");
				foreach($state as $val){
			?>
			<option value="<?php echo $val; ?>"<?php
				if($_SESSION["state"] != ""){
					if($_SESSION["state"] == $val){
						echo ' selected="selected"';
					}
				}else{
					if($val == "愛知県"){
						echo ' selected="selected"';
					}
				}
			?>><?php echo $val; ?></option>
			<?php } ?>
		</select>&nbsp;都道府県
		<br />
		<input class="ctrl01" type="text" id="address1" name="address1" value="<?php echo $_SESSION["address1"]; ?>" />&nbsp;市区町村<br />
		<input class="ctrl01" type="text" id="address2" name="address2" value="<?php echo $_SESSION["address2"]; ?>" />&nbsp;番地
	</td>
	</tr>


	<tr>
	<th>連絡先電話番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><span id="tel_er" class="con_frm_er"></span><input class="ctrl05" type="text" name="tel1" value="<?php echo $_SESSION["tel1"]; ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel2" value="<?php echo $_SESSION["tel2"]; ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel3" value="<?php echo $_SESSION["tel3"]; ?>" /></td>
	</tr>

	<tr>
	<th>メールアドレス&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><span id="mail_er" class="con_frm_er"></span><input class="ctrl02_2" type="text" name="mail" value="<?php echo $_SESSION["mail"]; ?>" /></td>
	</tr>

	<tr>
	<th>現在所有する免許の種類&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<span id="license_er" class="con_frm_er"></span>
		<?php
			$license = array("なし","1級・2級","その他");
			$i = 0;
			foreach($license as $val){
				if($i > 0){
					echo "　";
				}
		?>
		<label>
			<input name="license" class="license" type="radio" value="<?php echo $val; ?>"<?php
				if($_SESSION["license"] == $val){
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
	<?php if($user_course != "1_s"): ?>
	<tr>
		<th>セットコース&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
		<td>
			<Small><strong>セットコース : 特殊小型船舶と1,2級小型を一緒に受講して頂くとよりお得に受講して頂けます。</strong></Small><br />
		<label for="set_course"><input type="radio" name="set_course" value="none" checked>
			お申込みなし</label><Br />
			<?php if($user_course == "3_2" || $user_course == "3_3"): ?>
			<label for="set_course"><input type="radio" name="set_course" value="1"
			<?php if($_SESSION['set_course'] === '1') echo 'checked'; ?>>
			１級＋特殊セットで申し込む</label><br />
			<?php endif; ?>
			<label for="set_course"><input type="radio" name="set_course" value="2"
			<?php if($_SESSION['set_course'] === '2') echo 'checked'; ?>>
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
	<td><textarea name="comment" class="ctrl04_2" wrap="hard"><?php echo $_SESSION["comment"]; ?></textarea></td>
	</tr>
	</table>
	</div>


	<script>
	function payment_change(x)
		{
			var li_val = $('input[name="license"]:checked').val();
			var y_course ="<?php echo $course_text[$user_course]; ?>";
			if ( y_course.match(/1級/))
				{
					li_val="１級";
				}
			if(x){li_val=x;}
			console.log(li_val);
			$(function(){
				if(li_val == "なし")
					{
						$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br />');
					}else if(li_val == "カード"){
							$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br /><label for="payment_2"><input type="radio" id="payment_2" name="payment" value="card">&nbsp;クレジットカード(オンライン決済)</label>');
					}else{
						$('td.payment_info').html('<label for="payment"><input type="radio" id="payment" name="payment" value="normal" checked>&nbsp;銀行振込</label><br /><small>※新規の免許取得以外の場合は、銀行振込のみ対応しております。申し訳ございません。</small>');
					}
			});
		}

	$( 'input[name="license"]:radio' ).change( function() {
		payment_change();
	});
	$(window).load()
	{
		payment_change();
	}

	$(function(){
	$('a.test_button').click(function(e){
	  e.preventDefault();
	  e.stopPropagation();
		payment_change('カード');
		console.log("test");
		});
	});

</script>


	<div class="button01">
		<input type="button" onclick="location.href='./schedule.php?course=<?php echo $user_course; ?>&area=<?php echo $user_area; ?>'"value="日付の選択に戻る" class="new_button"/>
		<input type="button" onclick="submit_check()"value="お申込み内容確認" class="nextbutton"/></div><!-- END .button -->
</form>

<a class="test_button" style="width: 20px; height: 20px; background-color: #fefefe; display: block; margin: 0px auto;">　</a>
