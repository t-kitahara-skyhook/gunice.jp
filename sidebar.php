<?php
//シーズンオフキャンペーン
function seasonoff()
{
	$today = date("Y/m/d");
	$start_day = "2018/12/01";
	$end_day = "2019/03/24";

	$testmode = "";
	if (isset($_GET['testmode'])) {
		$testmode = "seasonoff";
	}
	if ($start_day <= $today && $today < $end_day) {
		return 0;
	} else if ($testmode  == "seasonoff") {
		return 0;
	} else {
		return 1;
	}
}
?>

<div id="sidebar">

	<div class="menkyobanar"><a href="schedule.php" title="船舶・ジェット免許取得WEB申し込み"><img src="image/image_25.png" alt="船舶・ジェット免許取得"></a></div>
	<div class="menkyobanar menkyobanar02"><a href="inquiry.php" title="船舶免許常時教習員募集"><img src="navi-img/bn_kyoshuin.jpg" alt="船舶免許常時教習員募集"></a></div>

	<div class="navibox">
		<h2><a href="mousikomi.php" title="受講お申し込み"><img src="image/image_31.png" alt="受講お申し込み"></a></h2>
		<ul>
			<li><a href="mousikomi.php" title="免許概要">免許概要</a></li>

			<li><a href="1kyu.php" title="1級小型">1級小型</a></li>
			<li><a href="2kyu.php" title="2級小型">2級小型</a></li>
			<li><a href="tokuchu.php" title="特殊小型（ジェット）">特殊小型（ジェット）</a></li>
		</ul>
		<h2><a href="schedule.php" title="教習日程"><img src="image/image_41.png" alt="教習日程"></a></h2>
		<ul>
			<li><a href="schedule.php#c01" title="教習日程・会場">教習日程の予約</a></li>
			<li><a href="kakuyasu.php" title="格安受講コース">格安受講コース</a></li>
			<!--<li><a href="minokamo.php" title="岐阜県美濃加茂会場について">岐阜県美濃加茂会場について</a></li>-->
		</ul>
		<h2><a href="about01.php" title="国家試験免除とは？"><img src="image/image_51.png" alt="国家試験免除とは？"></a></h2>
		<ul>
			<li><a href="about01.php#c01" title="国家試験免除コース詳細">国家試験免除コース詳細</a></li>
		</ul>
		<h2><a href="shikkou.php" title="更新・失効について"><img src="image/image_n01.png" alt="更新・失効について"></a></h2>
		<ul>
			<li><a href="shikkou.php" title="更新・失効について">更新・失効について</a></li>
			<li><a href="shikkou.php#c2" title="講習のお申込み">更新・失効講習のお申込み</a></li>
		</ul>
		<h2><a href="doc.php" title="各種書類ダウンロード"><img src="image/image_59.png" alt="各種書類ダウンロード"></a></h2>
		<ul>
			<li><a href="doc.php#c01" title="申込み書">申込み書</a></li>
		</ul>
		<h2><a href="staff_active.php" title="グーニーススタッフの活動"><img src="image/image_0226.png" alt="グーニーススタッフの活動"></a></h2>
		<ul>
			<li><a href="staff_active.php#c01" title="お客様の声">NPO法人 日本水上オートバイ救助普及協会の運営</a></li>
			<li><a href="staff_active.php#c02" title="アクセス">フライボード教室</a></li>
		</ul>
		<h2><a href="voice.php" title="お役立ちページ"><img src="image/image_67.png" alt="お役立ちページ"></a></h2>
		<ul>
			<li><a href="voice.php#c01" title="お客様の声">お客様の声</a></li>
			<li><a href="access.php" title="アクセス">アクセス</a></li>
			<li><a href="movie.php" title="グーニースの様子(ムービー)">グーニースの様子(ムービー)</a></li>
			<li><a href="https://www.instagram.com/gunice106/" target="_blank" title="公式Instagram">公式Instagram</a></li>
		</ul>

	</div>

	<div class="about">
		<div class="about_noimages"><img src="image/image_72.png" alt="会社案内"></div>
		<div class="contents_area">

			<div class="about_images"><img src="image/image_75.png" alt="国土交通省登録小型船舶教習所　国家試験免除"><br><img src="image/image_78.png" alt="愛知船舶免許　グーニース">
			</div>
			<p>愛知県名古屋市港区<br>いろは町4-8-1<Br>クレステージ築地口1004号<br />
				TEL:052-304-8483<br />FAX:052-304-8487<br>携帯：090-7432-4607<br>担当：杉浦</p>
			<div class="about_images2">
				<center><a href="summary.php" title="会社概要"><img src="navi-img/bn_summary.jpg" alt="詳しく見る" /><br />(特定商取引法に基づく表記)</a></center>
			</div>
			<div class="about_noimages2"><img src="image/image_96.png" alt="-"></div>

		</div>
	</div>
</div>