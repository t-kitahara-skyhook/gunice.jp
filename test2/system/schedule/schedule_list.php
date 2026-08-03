<div id="schedule" class="wide739">
	<div class="title_imagesone"><img src="image/ti_2.png" alt="教習日程"></div>
	<h3>講習日程・予約状況</h3>
	
	<p class="atenteion" id="attention_0923">
		受講申込は下記日程の一週間前まで受付可能です。<br />
		ただし、空きがある場合は前日まで申込できます。<br />
		予約締切以降でもキャンセルによって受付が出来る場合があります。<br />
		詳細はお電話にてお問い合わせください。</p>
		<img src="image/gunice_info_0923.png"id="img_0923">
		
		<div style="clear: both;"></div>
		
	<div class="sche_box">
		<p>▼こちらの日程表からは下記会場の受講予約ができます。</p>
		<ul>
		<li><a href="#nishiura"><img src="image/pl_1.jpg" alt="西浦会場" /></a></li>
		<li><a href="#nagoya"><img src="image/pl_2.jpg" alt="名古屋会場"></a></li>
		<li><a href="#tokoname"><img src="image/pl_3.jpg" alt="常滑会場"></a></li>
		<li><a href="#kisogawam"><img src="image/pl_4.jpg" alt="木曽川マリーナ会場"></a></li>
		<li><a href="#minokamo"><img src="image/pl_5.jpg" alt="岐阜県美濃加茂会場"></a></li>
		</ul>
		</div>
		
		<p class="atenteion">1級小型船舶免許受講ご希望のお客様は、お電話にてお申し込みください。<br />
		<span class="bl_tel">TEL. 090-7432-4607：担当杉浦</span>
	</p>
	<p class="atenteion">＜予約状況＞○：予約可　△：定員まで僅か　×：定員・予約不可</p>
<?php
	require(dirname(__FILE__)."/../config/function.php");
//	$sql = 'SELECT * FROM coursetbl a INNER JOIN placetbl b ON a.pid=b.pid INNER JOIN licensetbl c ON a.lid=c.lid WHERE a.delflg=0 AND a.sub_date>now() ORDER BY a.sub_date;';
	$sql = 'SELECT * FROM coursetbl a INNER JOIN placetbl b ON a.pid=b.pid INNER JOIN licensetbl c ON a.lid=c.lid WHERE a.delflg=0 AND a.deadline>=current_date ORDER BY a.sub_date;';
	$rows = mysql_query($sql,$link);

	$sql = 'SELECT * FROM placetbl ORDER BY pid;';
	$pdatas = mysql_query($sql,$link);

	$sql = 'SELECT * FROM licensetbl ORDER BY lid;';
	$ldatas = mysql_query($sql,$link);

?>

<?php
	while($pdata = mysql_fetch_array($pdatas)){
		mysql_data_seek($ldatas,0);
		while($ldata = mysql_fetch_array($ldatas)){

			$sql = 'SELECT * FROM coursetbl WHERE pid='.$pdata["pid"].' AND lid='.$ldata["lid"].' AND delflg=0 AND sub_date>now();';
			$sdatas = mysql_query($sql,$link);
			$cnt = mysql_num_rows($sdatas);

?>
<?php if($cnt > 0) { ?>
	<h4 id="<?php
		switch($pdata["pname"]){
			case "西浦会場":
				echo "nishiura";
			break;
			case "名古屋会場":
				echo "nagoya";
			break;
			case "常滑会場":
				echo "tokoname";
			break;
			case "木曽川マリーナ会場":
				echo "kisogawam";
			break;
			case "岐阜県美濃加茂会場":
				echo "minokamo";
			break;
			default:
			break;
		}
	?>"><?php echo $pdata["pname"]; ?></h4>
	<div>
	<?php
		switch($pdata["pname"]){
			case "西浦会場":
	?>


<?php if($ldata["lname"] === "特殊小型船舶免許（水上オートバイ）２日間コース"){
echo "<ul class='pl_box'>";
echo "<li><span class='bl'>【学科会場】</span>&nbsp;愛知県蒲郡市西浦町倉舞52（西浦シーサイドマリーナ）&emsp;<a href='access.php#c04'>会場地図&nbsp;&gt;&gt;</a></li>";
echo "<li><span class='bl'>【実技会場】</span>&nbsp;愛知県蒲郡市西浦町倉舞52（西浦シーサイドマリーナ）&emsp;<a href='access.php#c04'>会場地図&nbsp;&gt;&gt;</a></li>";
echo "</ul>";
echo "<table border='0' cellspacing='0' cellpadding='0' class='abouttable'>";
echo "<tr>";
echo "<td class='title'>特殊小型船舶は西浦会場がお得です！</td>";
echo "<td class='price'>";
echo "特殊小型船舶西浦会場特別価格:<br /><span> 67,000円<span> (税込)</span></span></td>";
echo "</tr>";
echo "</table>";
}else{
echo "<ul class='pl_box' style='color: #ee2222;'>";
echo "<li><span class='bl'>【学科会場】</span>&nbsp;愛知県西尾市東幡豆町緑ヶ崎１&emsp;<a href='access.php#c07'>会場地図&nbsp;&gt;&gt;</a></li>";
echo "<li><span class='bl'>【実技会場】</span>&nbsp;愛知県西尾市東幡豆町緑ヶ崎１&emsp;<a href='access.php#c07'>会場地図&nbsp;&gt;&gt;</a></li>";
echo "</ul><br />会場がかわりました。ご注意ください。 <br />";
}?>

	<?php
			break;

			case "岐阜県美濃加茂会場":
	?>
<ul class="pl_box">
<li><span class="bl">【学科会場】</span>&nbsp;岐阜県美濃加茂市下米町小山1054&emsp;<a href="access.php#c06">会場地図&nbsp;&gt;&gt;</a></li>
<li><span class="bl">【実技会場】</span>&nbsp;※学科会場と同様です。</li>
<li><span class="bl">教習料金について</span>※こちらの会場で受講されるお客様は教習料金が少々高くなりますので、何卒ご理解のほどよろしくお願いいたします。詳細は<a href="minokamo.php">「岐阜県美濃加茂会場について」</a>をご確認ください。</li>
</ul>
	<?php
			break;

			case "名古屋会場":
	?>
<ul class="pl_box">
<li><span class="bl">【学科会場】</span>&nbsp;愛知県名古屋市港区小碓2丁目103（グーニース事務所）&emsp;<a href="access.php#c01">会場地図&nbsp;&gt;&gt;</a></li>
<li><span class="bl">【実技会場】</span>&nbsp;木曽川尾張大橋&emsp;<a href="access.php#c02">会場地図&nbsp;&gt;&gt;</a></li>
</ul>
	<?php
			break;
			case "常滑会場":
	?>
<ul class="pl_box">
<li><span class="bl">【学科会場】</span>&nbsp;常滑市新開町6-1-10（常滑市福祉会館）&emsp;<a href="access.php#c05">会場地図&nbsp;&gt;&gt;</a></li>
<li><span class="bl">【実技会場】</span>&nbsp;愛知県常滑市保示町１丁目周辺&emsp;<a href="access.php#c05">会場地図&nbsp;&gt;&gt;</a></li>
</ul>
	<?php
			break;
			case "木曽川マリーナ会場":
	?>
<ul class="pl_box">
<li><span class="bl">【学科・実技会場】</span>&nbsp;愛知県弥富市堺町38&emsp;<a href="access.php#c03">会場地図&nbsp;&gt;&gt;</a></li>
</ul>
	<?php
			break;
			default:
			break;
		}
	?>
	</div>
	<h5><?php echo $ldata["lname"]; ?></h5>
<?php } ?>

<?php
	if($cnt > 0) {
?>
	<table>
		<tr>
			<th>日にち</th>
			<th>時間</th>
			<th class="s1 td_cl">教習内容</th>
			<th class="s2">予約状況</th>
			<th class="s3">&nbsp;</th>
		</tr>
		<tr class="blank">
			<td colspan="4">&nbsp;</td>
		</tr>
<?php } ?>
	<?php
		mysql_data_seek($rows,0);
		while($row = mysql_fetch_array($rows)){
			if(($pdata["pid"] == $row["pid"]) && ($ldata["lid"] == $row["lid"])) {
	?>
		<tr>
			<td>
				<?php
					$adddata = '';
					if(!empty($row["sub_date1"])) {
						$adddata .= '<br />';
						$adddata .= date('n月d日',strtotime($row["sub_date1"])).$week[date("w",strtotime($row["sub_date1"]))];
					}
					if(!empty($row["sub_date2"])) {
						$adddata .= '<br />';
						$adddata .= date('n月d日',strtotime($row["sub_date2"])).$week[date("w",strtotime($row["sub_date2"]))];
					}
				?>
				<?php echo date('n月d日',strtotime($row["sub_date"])).$week[date("w",strtotime($row["sub_date"]))].$adddata; ?>
			</td>
			<td>
				<?php echo $row["sub_h_f"]; ?>:<?php echo sprintf("%02d",$row["sub_m_f"]); ?>～<?php echo $row["sub_h_t"]; ?>:<?php echo sprintf("%02d",$row["sub_m_t"]); ?>
			</td>
			<td class="td_cl">
				学科教習
			</td>
			<td rowspan="<?php if($ldata["lname"] === "1級小型船舶免許　ステップアップ学科2日間コース"){echo "1";}else{echo "2";} ?>" class="center">
				<?php
					$iset = 0;
					if($row["reserve_cnt"] == $row["reserve_max"]){
						echo "×";
						$iset = 1;
					}else if(($row["reserve_max"] / 2) <= $row["reserve_cnt"]){
						echo "△";
					}else{
						echo "○";
					}
				?>
			</td>
			<?php
				if(strtotime($row["deadline"]) <= strtotime("today")){
					$iset = 1;
				}
			?>
			<td rowspan="<?php if($ldata["lname"] === "1級小型船舶免許　ステップアップ学科2日間コース"){echo "1";}else{echo "2";} ?>" class="center">
				<?php if($iset == 0){ ?>
					<button onclick="location.href='./reserve.php?id=<?php echo $row["id"]; ?>'">申込</button>
				<?php }else{ ?>
					<button disabled>申込</button>
				<?php } ?>
			</td>

		</tr>
		
		<?php if($ldata["lname"] === "1級小型船舶免許　ステップアップ学科2日間コース"){}else{
		echo "<tr><td>";
		echo date('n月d日',strtotime($row["prac_date"])).$week[date("w",strtotime($row["prac_date"]))];
		echo "</td><td>";
		echo $row["prac_h_f"]; ?>:<?php echo sprintf("%02d",$row["prac_m_f"]);
		echo "～";
		echo $row["prac_h_t"]; ?>:<?php echo sprintf("%02d",$row["prac_m_t"]);
		echo "</td><td class='td_cl'>実技教習</td></tr><tr class='blank'><td colspan='4'> </td></tr>";
		}
		?>
		
				<tr class="blank">
			<td colspan="4">&nbsp;</td>
		</tr>
		
	<?php } /* if */ ?>
	<?php } /* loop */ ?>

<?php if($cnt > 0) { ?>
	</table>
	</br>
<?php } ?>


<?php
	} /* loop */
} /* loop */
?>
	<p class="atenteion att"><?php echo mb_convert_encoding(file_get_contents(dirname(__FILE__)."/attention.txt"),"utf-8","sjis-win"); ?></p>
</div><!-- END #schedule -->
