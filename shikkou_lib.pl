#!/usr/bin/perl516

use utf8;
binmode(STDOUT, ":utf8"); 


sub formwriting { #フォーム描画

($n_mday,$n_mon,$n_year) = (localtime(time))[3..5];
$n_year += 1900;
$n_mon += 1;

$n_year=2013;
$n_mon=12;
$n_mday = 1;

$birth_source="";
for($i=$n_year-80;$i<= $n_year-15; $i++){
 if($birth_year == $i){$birth_source .= "<option value=\"$i\" selected>$i</option>";}else{
 $birth_source .= "<option value=\"$i\">$i</option>";}
}

$birth_source .= "</select>年&nbsp;<select name=\"birth_month\">";
$birth_source .= "<option value=\"\">--</option>";

for($i=1; $i<= 12; $i++){
if($birth_month == $i){$birth_source .= "<option value=\"$i\" selected>$i</option>";}else{
 $birth_source .= "<option value=\"$i\">$i</option>";}
}

$birth_source .= "</select>月&nbsp;<select name=\"birth_day\">";
$birth_source .= "<option value=\"\">--</option>";

for($i=1; $i<= 31; $i++){
if($birth_day == $i){$birth_source .= "<option value=\"$i\" selected>$i</option>";}else{
 $birth_source .= "<option value=\"$i\">$i</option>";}
}

$birth_source .= "</select>日";

$pref_source="";
@state = ("北海道","青森県","秋田県","岩手県","山形県","宮城県","栃木県","福島県","山梨県","群馬県","茨城県","千葉県","埼玉県","東京都","神奈川県","静岡県","長野県","愛知県","岐阜県","新潟県","富山県","石川県","福井県","滋賀県","京都府","三重県","和歌山県","奈良県","大阪府","兵庫県","鳥取県","島根県","岡山県","広島県","山口県","高知県","徳島県","香川県","愛媛県","福岡県","佐賀県","長崎県","熊本県","宮崎県","大分県","鹿児島県","沖縄県");
foreach $i(@state){
if($state eq $i){$pref_source .= "<option value=\"$i\" selected>$i</option>";}else{
$pref_source .="<option value=\"$i\">$i</option>";}
}

if($site2 eq ""){$site2 = $attend_place;}
if($mon ne ""){$attend_day = "${mon}月${date}日(${day2})$time:00〜";}
if($attend_day eq ""){$attend_day = "${mon}月${date}日(${day2})${time}:00〜";}

if($sex eq "男"){$sex_source="<input name=\"sex\" type=\"radio\" value=\"男\" checked>\&nbsp\;男\&nbsp\;\&nbsp\;<input name=\"sex\" type=\"radio\" value=\"女\">\&nbsp\;女";}
elsif($sex eq "女"){$sex_source="<input name=\"sex\" type=\"radio\" value=\"男\">\&nbsp\;男\&nbsp\;\&nbsp\;<input name=\"sex\" type=\"radio\" value=\"女\" checked>\&nbsp\;女";}
else{$sex_source="<input name=\"sex\" type=\"radio\" value=\"男\">\&nbsp\;男\&nbsp\;\&nbsp\;<input name=\"sex\" type=\"radio\" value=\"女\">\&nbsp\;女";}

if($licence eq "1級小型"){$licence_source ="<input name=\"licence\" type=\"radio\" value=\"1級小型\" checked>\&nbsp\;1級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"2級小型\">\&nbsp\;2級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"特殊小型\">\&nbsp\;特殊小型";}
elsif($licence eq "2級小型"){$licence_source ="<input name=\"licence\" type=\"radio\" value=\"1級小型\">\&nbsp\;1級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"2級小型\" checked>\&nbsp\;2級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"特殊小型\">\&nbsp\;特殊小型";}
elsif($licence eq "特殊小型"){$licence_source ="<input name=\"licence\" type=\"radio\" value=\"1級小型\">\&nbsp\;1級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"2級小型\">\&nbsp\;2級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"特殊小型\" checked>\&nbsp\;特殊小型";}
else{$licence_source ="<input name=\"licence\" type=\"radio\" value=\"1級小型\">\&nbsp\;1級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"2級小型\">\&nbsp\;2級小型\&nbsp\;\&nbsp\;<input name=\"licence\" type=\"radio\" value=\"特殊小型\">\&nbsp\;特殊小型";}

print << "FOR";

<script type="text/javascript" src="./system/reserve/address_search.js"></script>
<form name="con_frm" id="con_frm" action="shikkou_reserve.cgi" method="post">
	<input type="hidden" name="attend_id" value="$attend_id" />
	<input type="hidden" name="p_state" value="check" />
	
	<div class="res_table">
	<table>
	<tr>
	<th>会場<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="attend_place" value="$site2" />
		$site2
	</td>
	</tr>
	<tr>
	<th>コース<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<!--<input type="hidden" name="attend_course" value="" />-->
		更新講習・失効再交付講習
	</td>
	</tr>
	
	<tr>
	<th>申込受講日<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>
		<input type="hidden" name="attend_day" value="$attend_day" />
		$attend_day
	</td>
	</tr>
	
	<tr>
	<th>お名前&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$name_error<input class="ctrl01" type="text" name="name" value="$name" /></td>
	</tr>
	
	<tr>
	<th>ふりがな&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$kana_error<input class="ctrl01" type="text" name="kana" value="$kana" /></td>
	</tr>
	
	<tr>
	<th>生年月日&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$birth_error
		<select name="birth_year">
			<option value="">----</option>
			
			$birth_source
			
	</td>
	</tr>
	
	<tr>
	<th>年齢</th>
	<td><input class="ctrl05" type="text" name="age" value="$age" />歳</td>
	</tr>
	
	<tr>
	<th>性別</th>
	<td>
		<label>
			$sex_source
		</label>
	</td>
	</tr>
	
	<tr>
	<th>郵便番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$zip_error<input class="ctrl05" type="text" id="zip1" name="zip1" maxlength="3" value="$zip1" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" />&nbsp;-&nbsp;<input class="ctrl05" type="text" id="zip2" name="zip2" maxlength="4" value="$zip2" onKeyUp="AjaxZip3.zip2addr('zip1','zip2','state','address1');" /></td>
	</tr>
	
	<tr>
	<th>ご住所&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$address_error
		<select id="state" name="state">
		<option value="">----</option>
		$pref_source
		</select>&nbsp;都道府県
		<br />
		<input class="ctrl01" type="text" id="address1" name="address1" value="$address1" />&nbsp;市区町村<br />
		<input class="ctrl01" type="text" id="address2" name="address2" value="$address2" />&nbsp;番地
	</td>
	</tr>
	
	
	<tr>
	<th>連絡先電話番号&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$tel_error<input class="ctrl05" type="text" name="tel1" value="$tel1" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel2" value="$tel2" />&nbsp;-&nbsp;<input class="ctrl05" type="text" name="tel3" value="$tel3" /></td>
	</tr>
	
	<tr>
	<th>メールアドレス&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$mail_error<input class="ctrl02_2" type="text" name="mail" value="$mail" /></td>
	</tr>
	
	<tr>
	<th>現在所有する免許の種類&nbsp;<span class="necessary"><span class="red">(</span>必須<span class="red">)</span></span></th>
	<td>$licence_error
		<label>
		$licence_source
		</label>
	</td>
	</tr>

	<tr>
	<th>備考・その他お問い合わせ</th>
	<td><textarea name="comment" class="ctrl04_2" wrap="hard">$comment</textarea></td>
	</tr>
	</table>
	</div>
	
	
	
	<div class="button01"><input type="submit" value="お申込み内容確認" /></div><!-- END .button -->
</form>

FOR

}



sub form_check {

#機種依存文字の変更
@dep_word1=("\'","\"","&",">","<","①","②","③","④","⑤","⑥","⑦","⑧","⑨","⑩","⑪","⑫","⑬","⑭","⑮","⑯","⑰","⑱","⑲","⑳","Ⅰ","Ⅱ","Ⅲ","Ⅳ","Ⅴ","Ⅵ","Ⅶ","Ⅷ","Ⅸ","Ⅹ","㍉","㌔","㌢","㍍","㌘","㌧","㌃","㌶","㍑","㍗","㌍","㌦","㌣","㌫","㍊","㌻","㎜","㎝","㎞","㎎","㎏","㏄","㎡","㍻","〝","〟","№","㏍","℡","㊤","㊥","㊥","㊧","㊨","㈱","㈲","㈹","㍾","㍽","㍼","∮","∟","⊿","ⅰ","ⅱ","ⅲ","ⅳ","ⅴ","ⅵ","ⅶ","ⅷ","ⅸ","ⅹ","￢","￤","＇","＇");
@dep_word2=("’","”","&amp;","&gt;","&lt;","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","I","II","III","IV","V","VI","VII","VIII","IX","X","ミリ","キロ","センチ","メートル","グラム","トン","アール","ヘクタール","リットル","ワット","カロリー","ドル","セント","パーセント","ミリバール","ページ","mm","cm","km","mg","kg","cc","m2","平成","\"","\"","No.","KK.","TEL","(上)","(中)","(下)","(左)","(右)","(株)","(有)","(代)","明治","大正","昭和","積分","└","△","i","ii","iii","iv","v","vi","vii","viii","ix","x","－","｜","'","\"");

@form_ele=("sex","attend_id","attend_place","attend_day","name","kana","age","state","zip1","zip2","address1","address2","mail","tel1","tel2","tel3","comment","licence");

$val_c=0;
foreach $i(@form_ele){
	for($ii=0; $ii<@dep_word1-1; $ii++)
	   {
	   ${$i} =~ s/$dep_word1[$ii]/$dep_word2[$ii]/g;
	   }
}



#電話番号のハイフンを削除
$tel1 =~ s/(-|~|ー|－|〜|―|‐| |　)//g;
$tel2 =~ s/(-|~|ー|－|〜|―|‐| |　)//g;
$tel3 =~ s/(-|~|ー|－|〜|―|‐| |　)//g;

#全角を半角へ
$age =~ tr/０１２３４５６７８９/0123456789/;

$zip1 =~ tr/０１２３４５６７８９/0123456789/;
$zip2 =~ tr/０１２３４５６７８９/0123456789/;

$address1 =~ tr/０１２３４５６７８９/0123456789/;
$address2 =~ tr/０１２３４５６７８９/0123456789/;

$tel1 =~ tr/０１２３４５６７８９/0123456789/;
$tel2 =~ tr/０１２３４５６７８９/0123456789/;
$tel3 =~ tr/０１２３４５６７８９/0123456789/;

$mail =~ tr/０１２３４５６７８９/0123456789/;
$mail =~ tr/ＡＢＣＤＥＦＧＨＩＪＫＬＭＮＯＰＱＲＳＴＵＶＷＸＹＺ/ABCDEFGHIJKLMNOPQRSTUVWXYZ/;
$mail =~ tr/ａｂｃｄｅｆｇｈｉｊｋｌｍｎｏｐｑｒｓｔｕｖｗｘｙｚ/abcdefghijklmnopqrstuvwxyz/;
$mail =~ s/＠/@/g;
$mail =~ s/．/\./g;
$mail =~ s/ー/-/g;
$mail =~ s/／/\//g;


#入力内容のチェック

$error_flg=0;

if($name eq ""){$name_error = "<span class=\"req\">お名前は必須項目です。</span><br />";$error_flg=1;}
if($kana eq ""){$kana_error = "<span class=\"req\">ふりがなは必須項目です。</span><br />";$error_flg=1;}

if($birth_year eq "" || $birth_month eq "" || $birth_day eq "" )
{$birth_error = "<span class=\"req\">生年月日は必須項目です。</span><br />";$error_flg=1;}

if($birth_month == 2&& $birth_day > 29){$birth_error = "<span class=\"req\">生年月日を確認してください。</span><br />";$error_flg=1;}
if($birth_month == 4&& $birth_day > 30){$birth_error = "<span class=\"req\">生年月日を確認してください。</span><br />";$error_flg=1;}
if($birth_month == 6&& $birth_day > 30){$birth_error = "<span class=\"req\">生年月日を確認してください。</span><br />";$error_flg=1;}
if($birth_month == 9&& $birth_day > 30){$birth_error = "<span class=\"req\">生年月日を確認してください。</span><br />";$error_flg=1;}
if($birth_month == 11&& $birth_day > 30){$birth_error = "<span class=\"req\">生年月日を確認してください。</span><br />";$error_flg=1;}

if($zip1 eq "" || $zip2 eq "" )
{$zip_error = "<span class=\"req\">郵便番号は必須項目です。</span><br />";$error_flg=1;}

if($address1 eq "" || $address2 eq "" || $state eq "")
{$address_error = "<span class=\"req\">ご住所は必須項目です。</span><br />";$error_flg=1;}

if($tel1 eq "" || $tel2 eq "" || $tel3 eq "")
{$tel_error = "<span class=\"req\">連絡先電話番号は必須項目です。</span><br />";$error_flg=1;}

if($mail =~ /^[^@]+@[^.]+\..+/){}else{$mail_error = "<span class=\"req\">入力したメールアドレスをご確認ください。</span><br />";$error_flg=1;}
if($mail eq ""){$mail_error = "<span class=\"req\">メールアドレスは必須項目です。</span><br />";$error_flg=1;}

if($licence eq ""){$licence_error = "<span class=\"req\">現在所有する免許の種類は必須項目です。</span><br />";$error_flg=1;}

#エラーがあるかないか
if($error_flg == 1 ){print "<p class=\"atenteion\">入力内容を確認してください。</p><br />"; &formwriting(); }
elsif($error_flg == 0 && $p_state eq "check"){ &confirm();}
else{print "<p class=\"atenteion\">入力内容を確認してください。</p><br />"; &formwriting();}


}


sub confirm {

&confirm_form();

print << "FOR";

<script type="text/javascript" src="./system/reserve/address_search.js"></script>

	<p class="attention">ご入力内容をご確認のうえ、「申し込む」を押して下さい。<br />
ご入力内容を修正する場合は、「修正する」を押し、入力フォームへお戻り下さい。<br /></p>


<h4>会場</h4>
<div class="input">$attend_place</div>

<h4>コース</h4>
<div class="input">更新講習・失効再交付講習</div>

<h4>お名前</h4>
<div class="input">$name</div>

<h4>ふりがな</h4>
<div class="input">$kana</div>

<h4>生年月日</h4>
<div class="input">${birth_year}年${birth_month}月${birth_day}日</div>

<h4>年齢</h4>
<div class="input">$age</div>

<h4>性別</h4>
<div class="input">$sex</div>

<h4>郵便番号</h4>
<div class="input">$zip1-$zip2</div>

<h4>ご住所</h4>
<div class="input">${state}${address1}${address2}</div>

<h4>連絡先電話番号</h4>
<div class="input">$tel1-$tel2-$tel3</div>

<h4>メールアドレス</h4>
<div class="input">$mail</div>

<h4>申込受講日</h4>
<div class="input">$attend_day</div>

<h4>備考・その他お問い合わせ</h4>
<div class="input">$comment</div>


<form name="con_frm" id="res_f" action="shikkou_reserve.cgi" method="post">
<input type="hidden"name="p_state"value="res">
$form_source</form>
<form name="con_frm" id="com_f" action="shikkou_reserve.cgi" method="post">
<input type="hidden"name="p_state"value="complete">
$form_source</form>

<div class="button01"><input type="submit" name="res" value="修正する" / form="res_f">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" value="申し込む" / form="com_f"></div><!-- END .button -->


FOR

}


sub confirm_form {

$form_source ="<input type=\"hidden\" name=\"attend_id\" value=\"$attend_id\" />";
$form_source .="<input type=\"hidden\" name=\"attend_place\" value=\"$attend_place\" />";
$form_source .="<input type=\"hidden\" name=\"name\" value=\"$name\" />";
$form_source .="<input type=\"hidden\" name=\"kana\" value=\"$kana\" />";
$form_source .="<input type=\"hidden\" name=\"birth_year\" value=\"$birth_year\" />";
$form_source .="<input type=\"hidden\" name=\"birth_month\" value=\"$birth_month\" />";
$form_source .="<input type=\"hidden\" name=\"birth_day\" value=\"$birth_day\" />";
$form_source .="<input type=\"hidden\" name=\"age\" value=\"$age\" />";
$form_source .="<input type=\"hidden\" name=\"sex\" value=\"$sex\" />";
$form_source .="<input type=\"hidden\" name=\"zip1\" value=\"$zip1\" />";
$form_source .="<input type=\"hidden\" name=\"zip2\" value=\"$zip2\" />";
$form_source .="<input type=\"hidden\" name=\"state\" value=\"$state\" />";
$form_source .="<input type=\"hidden\" name=\"address1\" value=\"$address1\" />";
$form_source .="<input type=\"hidden\" name=\"address2\" value=\"$address2\" />";
$form_source .="<input type=\"hidden\" name=\"tel1\" value=\"$tel1\" />";
$form_source .="<input type=\"hidden\" name=\"tel2\" value=\"$tel2\" />";
$form_source .="<input type=\"hidden\" name=\"tel3\" value=\"$tel3\" />";
$form_source .="<input type=\"hidden\" name=\"mail\" value=\"$mail\" />";
$form_source .="<input type=\"hidden\" name=\"licence\" value=\"$licence\" />";
$form_source .="<input type=\"hidden\" name=\"attend_day\" value=\"$attend_day\" />";
$form_source .="<input type=\"hidden\" name=\"comment\" value=\"$comment\" />";

}







1;