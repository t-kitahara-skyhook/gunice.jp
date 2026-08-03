<?php
	if(isset($_GET["id"]) == true){
		$row = mysql_fetch_array($rows);
		$attend_place = $row["pname"];
		$attend_course = $row["lname"];
		$adddata = "";
		if(!empty($row["sub_date1"])) {
			$adddata .= " ".date('d日',strtotime($row["sub_date1"])).$week[date("w",strtotime($row["sub_date1"]))];
		}
		if(!empty($row["sub_date2"])) {
			$adddata .= " ".date('d日',strtotime($row["sub_date2"])).$week[date("w",strtotime($row["sub_date2"]))];
		}
		$sub = "学科教習　".date('n月d日',strtotime($row["sub_date"])).$week[date("w",strtotime($row["sub_date"]))].$adddata."　".$row["sub_h_f"].":".sprintf("%02d",$row["sub_m_f"])."～".$row["sub_h_t"].":".sprintf("%02d",$row["sub_m_t"]);
		$prac = "実技教習　".date('n月d日',strtotime($row["prac_date"])).$week[date("w",strtotime($row["prac_date"]))]."　".$row["prac_h_f"].":".sprintf("%02d",$row["prac_m_f"])."～".$row["prac_h_t"].":".sprintf("%02d",$row["prac_m_t"]);
		
		if(strpos($attend_course,'ステップアップ') !== false){$attend_day = $sub;}else{$attend_day = $sub."\n".$prac;}
		
	}else{
		$attend_place = $_SESSION["attend_place"];
		$attend_course = $_SESSION["attend_course"];
		$attend_day = $_SESSION["attend_day"];
	}
	
	
	
?>
<script type="text/javascript" src="./system/reserve/address_search.js"></script>
<form name="con_frm" id="con_frm" action="./reserve.php?p=check" method="post">
	<input type="hidden" name="attend_id" value="<?php echo $id; ?>" />
	
	<div class="res_table">
	<table>
	<tr>
	<th>会場<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="attend_place" value="<?php echo $attend_place; ?>" />
		<?php echo $attend_place; ?>
	</td>
	</tr>
	<tr>
	<th>コース<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="attend_course" value="<?php echo $attend_course; ?>" />
		<?php echo $attend_course; ?>
	</td>
	</tr>
	
	<tr>
	<th>申込受講日<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="attend_day" value="<?php echo $attend_day; ?>" />
		<?php echo nl2br($attend_day); ?>
	</td>
	</tr>
	
	<tr>
	<th>お名前&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><?php echo $_SESSION["error"]["name"]; ?><input class="ctrl01" type="text" name="name" value="<?php echo $_SESSION["name"]; ?>" /></td>
	</tr>
	
	<tr>
	<th>ふりがな&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><?php echo $_SESSION["error"]["kana"]; ?><input class="ctrl01" type="text" name="kana" value="<?php echo $_SESSION["kana"]; ?>" /></td>
	</tr>
	
	<tr>
	<th>生年月日&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<?php echo $_SESSION["error"]["birth"]; ?>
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
	<td><?php echo $_SESSION["error"]["zip"]; ?><input class="ctrl05" type="text" id="zip1" name="zip1" maxlength="3" value="<?php echo $_SESSION["zip1"]; ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" />&nbsp;-&nbsp;<input class="ctrl05" type="text" id="zip2" name="zip2" maxlength="4" value="<?php echo $_SESSION["zip2"]; ?>" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" /></td>
	</tr>
	
	<tr>
	<th>ご住所&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<?php echo $_SESSION["error"]["address"]; ?>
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
	<td><?php echo $_SESSION["error"]["tel"]; ?><input class="ctrl05" type="text" name="tel1" value="<?php echo $_SESSION["tel1"]; ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel2" value="<?php echo $_SESSION["tel2"]; ?>" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel3" value="<?php echo $_SESSION["tel3"]; ?>" /></td>
	</tr>
	
	<tr>
	<th>メールアドレス&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td><?php echo $_SESSION["error"]["mail"]; ?><input class="ctrl02_2" type="text" name="mail" value="<?php echo $_SESSION["mail"]; ?>" /></td>
	</tr>
	
	<tr>
	<th>現在所有する免許の種類&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<?php echo $_SESSION["error"]["license"]; ?>
		<?php
			$license = array("なし","1級・2級","その他");
			$i = 0;
			foreach($license as $val){
				if($i > 0){
					echo "　";
				}
		?>
		<label>
			<input name="license" type="radio" value="<?php echo $val; ?>"<?php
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
	
	
	
	<tr>
	<th>備考・その他お問い合わせ</th>
	<td><textarea name="comment" class="ctrl04_2" wrap="hard"><?php echo $_SESSION["comment"]; ?></textarea></td>
	</tr>
	</table>
	</div>
	
	
	
	<div class="button01"><input type="submit" value="お申込み内容確認" /></div><!-- END .button -->
</form>
