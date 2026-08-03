<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width">
<title>グーニース</title>
<meta name="keywords" content="ジェットスキー免許,ボート免許,小型船舶免許,愛知県,名古屋,水上オートバイ,水上バイク,マリンスポーツ">
<meta name="description" content="国家試験免除でジェットスキー免許・ボート免許・小型船舶免許取得できる。名古屋市内、駐車場完備なので仕事帰りに講習を受けることも可能。">
<meta http-equiv="Content-Style-type" content="text/css"> 
<meta http-equiv="Content-Script-Type" content="text/javascript">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<script type="text/javascript">
<!--
   if (navigator.userAgent.indexOf('iPhone') != -1) {//iPhone用 stylesheet
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css" media="only screen and (max-device-width:480px) and (-webkit-device-pixel-ratio:1)">');
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css" media="only screen and (max-device-width:480px) and (-webkit-device-pixel-ratio:2)">');
   } else if (navigator.userAgent.indexOf('Android') != -1) {//Android用 stylesheet
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css">');
   } else {//iPhone & Android以外のアクセス向け stylesheet
      document.write('<link rel="stylesheet" href="inc/style.css" media="all">');
   }
-->
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
<script type="text/javascript" src="inc/pageup.js"></script>
<script type="text/javascript">


$(function(){
    $('.subMenu').hide();
	$('.contentsfoot_onlsp .archive').click(function(e){     
		$('+ul.subMenu',this).slideToggle();
	});
});

</script>
</head>
<body>
<header>
<div id="head">
<div class="contents_box">
<div id="logo">
<a href="./" title="国土交通省登録小型船舶教習所　国家試験免除 愛知船舶免許　グーニース"><img src="image/image_05.png" alt="国土交通省登録小型船舶教習所　国家試験免除 愛知船舶免許　グーニース"></a>
</div>
<div id="phone">
<div class="sponlbtn"><a href="tel:0523819762" title="船舶免許のお問い合わせはこちら"><img src="image/image_08.png" alt="船舶免許のお問い合わせはこちら"></a></div>
<div class="pconlbtn"><img src="image/image_08_mb.png" alt="船舶免許のお問い合わせはこちら"></div>
</div>
<div class="clb"></div>
</div>
</div>
<div id="navi">
<div class="contents_box">
<ul>
<li><a href="./" title="HOME"><img src="navi-img/image_home.png" alt="HOME"></a></li><li><a href="faq.php" title="よくある質問"><img src="navi-img/image_15.png" alt="よくある質問"></a></li>
<li><a href="access.php" title="アクセス"><img src="navi-img/image_17.png" alt="アクセス"></a></li>
<li><a href="inquiry.php" title="お問い合わせ"><img src="navi-img/image_19.png" alt="お問い合わせ"></a></li>
</ul>
</div>
</div>
<div class="sp_otoiawase"><a href="tel:09074324607" title="船舶免許のお問い合わせはこちら">担当杉浦携帯：090-7432-4607</a></div>
</header>

<section>
<div class="contents_box">
<?php require("sidebar.php"); ?>
	
	
<div id="mainarea">

<ul class="sp_onlynavi">
<li class="on1"><a href="./" title="HOME"><img src="navi-img/menusp_03.png" alt="HOME"></a></li><li class="on2"><a href="schedule.php" title="教習日程・会場"><img src="navi-img/menusp_04.png" alt="教習日程・会場"></a></li>
<li class="on2"><a href="inquiry.php" title="お問い合わせ"><img src="navi-img/menusp_05.png" alt="お問い合わせ"></a></li>
<li class="on1"><a href="#menulist" title="メニュー"><img src="navi-img/menusp_06.png" alt="メニュー"></a></li>
</ul>


	<?php //echo $data; ?>
	<?php require("./system/schedule/schedule_list.php"); ?>


</div>
		
<br style="clear:both;">		
<div class="pageup"><a href="#head" title="ページの先頭">↑ページの先頭にもどる</a></div>

</div>
</div>
<div class="clb"></div>
<footer>

<footer>
<div id="footer">
<div class="contents_box">
<div class="menusp"><a name="menulist"></a><img src="image/menu.png" alt="menu"></div>
<ul class="contentsfoot">
　
<?php require("footer_menu.php"); ?>

<li>
<hr class="sp_onlihrbo">
	<ul>
	<li class="microsizefoot"><a href="faq.php" title="よくある質問">よくある質問</a></li>
	<li class="microsizefoot"><a href="policy.php" title="プライバシーポリシー">プライバシーポリシー</a></li>
	<li class="microsizefoot"><a href="sitemap.php" title="サイトマップ">サイトマップ</a></li>
	</ul>
</li>
</ul>


<ul class="contentsfoot_onlsp">

<?php require("sp_footer_menu.php"); ?>

<li>
<hr class="sp_onlihrbo">
	<ul>
	<li class="microsizefoot"><a href="faq.php" title="よくある質問">よくある質問</a></li>
	<li class="microsizefoot"><a href="policy.php" title="プライバシーポリシー">プライバシーポリシー</a></li>
	<li class="microsizefoot"><a href="sitemap.php" title="サイトマップ">サイトマップ</a></li>
	</ul>
</li>
</ul>

<p class="note">
国土交通省登録小型船舶教習所　国家試験免除<br>
愛知船舶免許 グーニース<br>
愛知県名古屋市港区小碓２－１０３
</p>
</div>
</div>
</footer>
</section>
</body>
</html>