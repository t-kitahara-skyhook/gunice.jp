<?php

	//ブログ
	require_once '../inc/rss/rssfunction.php';
	$entry = getrss('3','http://feedblog.ameba.jp/rss/ameblo/gunice/rss20.xml','','../inc/rss/','desc');
	$entry2 = getrss('3','http://feedblog.ameba.jp/rss/ameblo/nagoyagunice/rss20.xml','','../inc/rss/','desc');
	
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width">
<title>愛知船舶免許 国家試験免除スクール「グーニース」 ジェットスキー・ボート・小型船舶免許取得・失効再交付講習</title>
<meta name="keywords" content="ジェットスキー免許,ボート免許,小型船舶免許,失効,再交付,愛知県,名古屋,水上オートバイ,水上バイク,マリンスポーツ">
<meta name="description" content="国家試験免除でジェットスキー免許・ボート免許・小型船舶免許取得、失効再交付講習が受講できる。名古屋市内、駐車場完備なので仕事帰りに講習を受けることも可能。">
<meta name="robots" content="INDEX,FOLLOW">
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

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-39738984-3']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<script type="text/javascript">
$(function(){  
      
    $("h5").hide(); 
	$('.closesptag').hide(); 
	
    $("h6").click(function(){  
		$("h5").slideToggle();  
		$(".closesptag").slideToggle(); 
		$('h6').hide();  
    });  
	
	$(".closesptag").click(function(){  
		$("h5").hide(); 
		$(".closesptag").hide(); 
		$('h6').slideToggle(); 
		window.scroll( 0, 860 );
    });  
}) 

$(function(){
    $('.subMenu').hide();
	$('.contentsfoot_onlsp .archive').click(function(e){     
		$('+ul.subMenu',this).slideToggle();
	});
});

$(function(){
    $('#index_img').click(function(){
      $('#index_youtube').html("<iframe width='780' height='439' src='https://www.youtube.com/embed/2bJO9jE2pRk?autoplay=1&rel=0&amp;showinfo=0' frameborder='0' allowfullscreen></iframe>");
    });
});

$(function(){
    $('#index_img_sp').click(function(){
      $('#index_youtube').html("<iframe width='300' height='169' src='https://www.youtube.com/embed/2bJO9jE2pRk?autoplay=1&rel=0&amp;showinfo=0' frameborder='0' allowfullscreen></iframe>");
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
<li><a href="schedule.php#c01" title="教習日程・会場">教習日程・会場</a></li>
</ul>
<h2><a href="about01.php" title="国家試験免除とは？"><img src="image/image_51.png" alt="国家試験免除とは？"></a></h2>
<ul>
<li><a href="about01.php#c01" title="国家試験免除コース詳細">国家試験免除コース詳細</a></li>
</ul>
<h2><a href="doc.php" title="各種書類ダウンロード"><img src="image/image_59.png" alt="各種書類ダウンロード"></a></h2>
<ul>
<li><a href="doc.php#c01" title="申込み書">申込み書</a></li>
</ul>
			<h2><a href="voice.php" title="お役立ちページ"><img src="image/image_67.png" alt="お役立ちページ"></a></h2>
				<ul>
					<li><a href="voice.php#c01" title="お客様の声">お客様の声</a></li>
					<li><a href="access.php" title="アクセス">アクセス</a></li>
				</ul>
			<h2><a href="shikkou.php" title="更新・失効について"><img src="image/image_n01.png" alt="更新・失効について"></a></h2>
				<ul>
					<li><a href="shikkou.php" title="更新・失効について">更新・失効について</a></li>
					<li><a href="shikkou.php#c2" title="講習のお申込み">講習のお申込み</a></li>
				</ul>
</div>
		
		
		
<div class="about">
<div class="about_noimages"><img src="image/image_72.png" alt="会社案内"></div>
<div class="contents_area">

<div class="about_images"><img src="image/image_75.png" alt="国土交通省登録小型船舶教習所　国家試験免除"><br><img src="image/image_78.png" alt="愛知船舶免許　グーニース"></div>
<p>愛知県名古屋市港区<br>小碓2-103<br>TEL・FAX：052-381-9762<br>携帯電話：090-7432-4607<br>担当：杉浦</p>
<div class="about_images2">
<center><img src="image/image_86.png" alt="写真"><br></center>
<img src="image/image_93.png" alt="駐車場10台完備">
<center><a href="summary.php" title="会社概要"><img src="navi-img/bn_summary.jpg" alt="詳しく見る" /></a></center>
</div>
<div class="about_noimages2"><img src="image/image_96.png" alt="-"></div>	

</div>
</div>
</div>
	
	
<div id="mainarea">

<div id="index_youtube">
	<h1><img src="image/index.jpg" alt="最短２週間から取得可能 愛知県・名古屋でボート免許取得・国家試験免除スクールならグーニース" id="index_img">
　　　　　<img src="image/index.jpg" alt="最短２週間から取得可能 愛知県・名古屋でボート免許取得・国家試験免除スクールならグーニース" id="index_img_sp">
　　</h1>
</div>

<ul class="sp_onlynavi">
<li class="on1"><a href="./" title="HOME"><img src="navi-img/menusp_03.png" alt="HOME"></a></li><li class="on2"><a href="schedule.php" title="教習日程・会場"><img src="navi-img/menusp_04.png" alt="教習日程・会場"></a></li>
<li class="on2"><a href="inquiry.php" title="お問い合わせ"><img src="navi-img/menusp_05.png" alt="お問い合わせ"></a></li>
<li class="on1"><a href="#menulist" title="メニュー"><img src="navi-img/menusp_06.png" alt="メニュー"></a></li>
</ul>


<div class="btn_images"><a href="about01.php" title="国家試験免除スクールとは？"><img src="image/image_39.png" alt="国家試験免除スクールとは？"></a></div>
<div class="btn_images_sp"><a href="about01.php" title="国家試験免除スクールとは？"><img src="image/sp_image_39.png" alt="国家試験免除スクールとは？"></a></div>
<ul class="point_images">
<li><a href="1kyu.php" title="１級小型船舶操縦士" ><img src="image/image_44.png" alt="１級小型船舶操縦士"></a></li>
<li><a href="2kyu.php" title="２級小型船舶操縦士" ><img src="image/image_46.png" alt="２級小型船舶操縦士"></a></li>
<li><a href="tokuchu.php" title="特殊小型船舶操縦士（水上バイク）" ><img src="image/image_48.png" alt="特殊小型船舶操縦士（水上バイク）"></a></li>
</ul>


<div class="ban_sponl"><a href="schedule.php" title="船舶・ジェット免許取得WEB申し込み"><img src="image/image_25.png" alt="受講・お申し込み"></a> <a href="inquiry.php" title="船舶免許常時教習員募集"><img src="navi-img/bn_kyoshuin.jpg" alt="船舶免許常時教習員募集"></a></div>

<div class="wide739">

<h3>グーニースの魅力</h3>
<ul class="point_imagesbakimages">
<li class="point1"><p>グーニースは『国家試験免除』の国土交通省登録小型船舶教習所だから安心。最短2週間での免許取得が可能。</p></li>
<li class="point2"><p>駐車場10台完備！<br>会社帰りに受講可能愛知、三重、岐阜からのアクセスも便利。</p></li>
<li class="point3"><p>受講生の立場に立ったきめ細やかな指導を行う。実技講習は経験豊かな講師のもと、「親切・丁寧」をモットーに小型船舶の基礎をがきちんと学べる。</p></li></ul>



  
<h5> 
<p class="atenteion">グーニースは、『国家試験免除』の国土交通省登録小型船舶教習所。安心・確実にボートライセンスが取得できます。</p> 
    <p class="atenteion">
受講生の立場に立った、きめ細やかな指導を行っています。実技講習は経験豊かな講師のもと、「親切・丁寧」をモットーに、小型船舶の基礎をきちんと学んでいただき、ライセンス取得後も安全にマリンレジャーを楽しんでほしい。それが私達グーニーススタッフの願いです。
「水上オートバイ（ジェットスキー）」や「船に乗って釣りをしたい」等、マリンスポーツを楽しむためには、水上オートバイ（ジェットスキー）免許・小型船舶免許が必要となります。基礎からきちんと学び、マリンスポーツを一緒に楽しみましょう！
</p>
<p class="atenteion">
国家試験免除、水上オートバイ・2級ボート免許が最短2日で取得できます。
ボートフィッシングはボート免許から小型船舶操縦免許を最速2日で取得可能です。
免許は約2週間で発行されます。
</p>
</h5>  
<h6>&gt;&gt;詳しく見る</h6>
<div class="closesptag">&gt;&gt;閉じる</div>  
  

<p class="atenteion spnone">グーニースは、『国家試験免除』の国土交通省登録小型船舶教習所。安心・確実にボートライセンスが取得できます。</p> 
<p class="atenteion spnone">
受講生の立場に立った、きめ細やかな指導を行っています。実技講習は経験豊かな講師のもと、「親切・丁寧」をモットーに、小型船舶の基礎をきちんと学んでいただき、ライセンス取得後も安全にマリンレジャーを楽しんでほしい。それが私達グーニーススタッフの願いです。
「水上オートバイ（ジェットスキー）」や「船に乗って釣りをしたい」等、マリンスポーツを楽しむためには、水上オートバイ（ジェットスキー）免許・小型船舶免許が必要となります。基礎からきちんと学び、マリンスポーツを一緒に楽しみましょう！
</p>
<p class="atenteion spnone">
国家試験免除・国家試験ジェットスキー、水上オートバイ・2級ボート免許が最短2日で取得できます。
ボートフィッシングはボート免許から小型船舶操縦免許を最速2日で取得可能です。
免許は2週間で発行されます。
</p>



<h3>受講お申し込みの流れ</h3>
<div class="mousikomi"><img src="image/image_84.png" alt="受講お申し込みの流れ"></div>
<div class="mousikomispimages"><img src="image/kihon_images.png" alt="受講お申し込みの流れ"></div>
<div class="link_mousikomi"><a href="schedule.php" title="受講お申し込みについてはこちら">＞＞受講お申し込みについてはこちら</a></div>
<div class="btn_images"><a href="schedule.php" title="講習日程・会場"><img src="image/image_90.png" alt="講習日程・会場"></a></div>

<div class="onlsp_linkmoushikomi"><a href="schedule.php" title="インターネットでの受講申込はこちらからご予約ください">インターネットでの受講申込はこちらからご予約ください</a></div>
<div class="btn_images_sp"><a href="schedule.php" title="講習日程・会場"><img src="image/sp_image_90.png" alt="講習日程・会場"></a></div>
</div>

<div class="wide739">
<h3>グーニースブログ新着情報</h3>
<dl class="blog">
<?php echo $entry; ?>
</dl>


<h3>教習部長ブログ新着情報</h3>
<dl class="blog">
<?php echo $entry2; ?>
</dl>
</div>

<div class="pageup"><a href="#head" title="ページの先頭">↑ページの先頭にもどる</a></div>

</div>

</div>
<div class="clb"></div>

<footer>
<div id="footer">
<div class="contents_box">
<div class="menusp"><a name="menulist"></a><img src="image/menu.png" alt="menu"></div>
<ul class="contentsfoot">

<li>
	<p><a href="./" title="ホーム">＞ホーム</a></p>
	<p><a href="mousikomi.php" title="受講お申し込み">＞受講お申し込み</a></p>
	<ul>
	<li><a href="mousikomi.php" title="免許概要">免許概要</a></li>

	<li><a href="1kyu.php" title="1級小型">1級小型</a></li>
	<li><a href="2kyu.php" title="2級小型">2級小型</a></li>
	<li><a href="tokuchu.php" title="特殊小型（ジェット）">特殊小型（ジェット）</a></li>
	</ul>
</li>

<li>
	<p><a href="schedule.php" title="教習日程">＞教習日程</a></p>
	<ul>
	<li><a href="schedule.php#c01" title="教習日程・会場">教習日程・会場</a></li>
	</ul>
	<div class="pconl"><br><br></div>
	
	<p><a href="about01.php" title="国家試験免除とは？">＞国家試験免除とは？</a></p>
	<ul>
	<li><a href="about01.php#c01" title="国家試験免除コース詳細">国家試験免除コース詳細</a></li>
	</ul>
</li>

<li>
	<p><a href="doc.php" title="各種書類ダウンロード">＞各種書類ダウンロード</a></p>
	<ul>
	<li><a href="doc.php#c01" title="各種書類">各種書類</a></li>
	</ul>
	<div class="pconl"><br><br></div>
	
	<p><a href="voice.php" title="お役立ちページ">＞お役立ちページ</a></p>
	<ul>
	<li><a href="voice.php#c01" title="お客様の声">お客様の声</a></li>
	<li><a href="access.php" title="アクセス">アクセス</a></li>
	</ul>
	
	<p><a href="shikkou.php" title="更新・失効について">＞更新・失効について</a></p>
	<ul>
	<li><a href="shikkou.php" title="お客様の声">更新・失効講習受付</a></li>
	<li><a href="shikkou.php#c2" title="講習のお申込み">講習のお申込み</a></li>
	</ul>
	
</li>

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

<li>
	<p><a href="./" title="ホーム">＞ホーム</a></p>
	<p class="archive">＞受講お申し込み</p>
	<ul class="subMenu"><li><a href="mousikomi.php" title="免許概要">免許概要</a></li>

	<li><a href="1kyu.php" title="1級小型">1級小型</a></li>
	<li><a href="2kyu.php" title="2級小型">2級小型</a></li>
	<li><a href="tokuchu.php" title="特殊小型（ジェット）">特殊小型（ジェット）</a></li>
	</ul>
</li>

<li>
	<p class="archive">＞教習日程</p>
	<ul class="subMenu">
	<li><a href="schedule.php#c01" title="教習日程・会場">教習日程・会場</a></li>
	</ul>
	<div class="pconl"><br><br></div>
	
	<p class="archive">＞国家試験免除とは？</p>
	<ul class="subMenu">
	<li><a href="about01.php" title="国家試験免除とは？">国家試験免除とは？</a></li>
	<li><a href="about01.php#c01" title="国家試験免除コース詳細">国家試験免除コース詳細</a></li>
	</ul>
</li>

<li>
	<p class="archive">＞各種書類ダウンロード</p>
	<ul class="subMenu">
	<li><a href="doc.php#c01" title="各種書類">各種書類</a></li>
	</ul>
	<div class="pconl"><br><br></div>
	
	<p class="archive">＞お役立ちページ</p>
	<ul class="subMenu">
	<li><a href="voice.php#c01" title="お客様の声">お客様の声</a></li>
</ul>

	<p class="archive">＞更新・失効について</p>
	<ul class="subMenu">
	<li><a href="shikkou.php" title="更新・失効について">更新・失効について</a></li>
	<li><a href="shikkou.php#c02" title="講習のお申し込み">講習のお申し込み</a></li>
</ul>
	<p><a href="summary.php" title="スクール案内">＞スクール案内</a></p>
	<p><a href="access.php" title="アクセス">＞アクセス</a></p>
	<p><a href="inquiry.php" title="お問い合わせ">＞お問い合わせ</a></p>

	
</li>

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