<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width">
	<title>お問い合わせ | 愛知県・名古屋市 船舶免許 ボート免許「グーニース」</title>
	<meta name="keywords" content="ジェットスキー免許,ボート免許,小型船舶免許,愛知県,名古屋">
	<meta name="description" content="">
	<meta name="robots" content="INDEX,FOLLOW">
	<meta http-equiv="Content-Style-type" content="text/css">
	<meta http-equiv="Content-Script-Type" content="text/javascript">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<?php include_once("css.php") ?>
	<script type="text/javascript" src="inc/pageup.js"></script>
	<script>
		(function(i, s, o, g, r, a, m) {
			i['GoogleAnalyticsObject'] = r;
			i[r] = i[r] || function() {
				(i[r].q = i[r].q || []).push(arguments)
			}, i[r].l = 1 * new Date();
			a = s.createElement(o),
				m = s.getElementsByTagName(o)[0];
			a.async = 1;
			a.src = g;
			m.parentNode.insertBefore(a, m)
		})(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

		ga('create', 'UA-106318685-1', 'auto');
		ga('send', 'pageview');
	</script>
	<script type="text/javascript">
		$(function() {
			$('.subMenu').hide();
			$('.contentsfoot_onlsp .archive').click(function(e) {
				$('+ul.subMenu', this).slideToggle();
			});
		});
	</script>
</head>

<body><?php include_once("analyticstracking.php") ?>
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
					<li><a href="./" title="HOME"><img src="navi-img/image_home.png" alt="HOME"></a></li>
					<li><a href="faq.php" title="よくある質問"><img src="navi-img/image_15.png" alt="よくある質問"></a></li>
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
				<div class="wide739">

					<ul class="sp_onlynavi">
						<li class="on1"><a href="./" title="HOME"><img src="navi-img/menusp_03.png" alt="HOME"></a></li>
						<li class="on2"><a href="schedule.php" title="教習日程・会場"><img src="navi-img/menusp_04.png" alt="教習日程・会場"></a></li>
						<li class="on2"><a href="inquiry.php" title="お問い合わせ"><img src="navi-img/menusp_05.png" alt="お問い合わせ"></a></li>
						<li class="on1"><a href="#menulist" title="メニュー"><img src="navi-img/menusp_06.png" alt="メニュー"></a></li>
					</ul>

					<div class="title_imagesone"><img src="image/ti_8.png" alt="お問い合わせ"></div>
					<h3>お問い合わせ・資料請求フォーム</h3>




					<p class="atenteion">船舶免許に関するお問い合わせ・資料請求は下記のフォームをご利用ください。<br>お電話の方は <strong>090-7432-4607</strong>（担当：杉浦）までお問い合わせください。</p>

					<div class="formBox01">

						<form action="contact/mail.php" method="post">

							<h4>お問い合わせの種類&nbsp;&nbsp;<span>※必須</span></h4>
							<div class="inputMate">
								<select name="お問い合わせの種類">
									<option value="更新・失効">更新・失効</option>
									<option value="資料請求">資料請求</option>
									<option value="常時教習員募集">常時教習員募集</option>
									<option value="その他のお問い合わせ">その他のお問い合わせ</option>
								</select>
							</div>

							<h4>お名前&nbsp;&nbsp;<span>※必須</span></h4>
							<div class="inputMate">
								<input name="お名前" type="text" class="ctrl01">
							</div>

							<h4>ふりがな&nbsp;<span>※必須</span></h4>
							<div class="inputMate">
								<input name="ふりがな" type="text" class="ctrl01">
							</div>

							<h4>連絡先電話番号&nbsp;&nbsp;<span>※必須</span></h4>
							<div class="inputMate">
								<input name="電話番号" type="text" id="PS_tel1" class="ctrl05">

								<h4>郵便番号&nbsp;&nbsp;<span>※資料請求時必須</span></h4>
								<div class="inputMate">
									<input name="郵便番号" type="text" class="ctrl05" />
								</div>

								<h4>ご住所&nbsp;&nbsp;<span>※資料請求時必須</span></h4>
								<div class="inputMate">
									<select name="都道府県">
										<option value="北海道">北海道</option>
										<option value="青森県">青森県</option>
										<option value="岩手県">岩手県</option>
										<option value="宮城県">宮城県</option>
										<option value="秋田県">秋田県</option>
										<option value="山形県">山形県</option>
										<option value="福島県">福島県</option>
										<option value="茨城県">茨城県</option>
										<option value="栃木県">栃木県</option>
										<option value="群馬県">群馬県</option>
										<option value="埼玉県">埼玉県</option>
										<option value="千葉県">千葉県</option>
										<option value="東京都">東京都</option>
										<option value="神奈川県">神奈川県</option>
										<option value="新潟県">新潟県</option>
										<option value="富山県">富山県</option>
										<option value="石川県">石川県</option>
										<option value="福井県">福井県</option>
										<option value="山梨県">山梨県</option>
										<option value="長野県">長野県</option>
										<option value="岐阜県">岐阜県</option>
										<option value="静岡県">静岡県</option>
										<option value="愛知県" selected="selected">愛知県</option>
										<option value="三重県">三重県</option>
										<option value="滋賀県">滋賀県</option>
										<option value="京都府">京都府</option>
										<option value="大阪府">大阪府</option>
										<option value="兵庫県">兵庫県</option>
										<option value="奈良県">奈良県</option>
										<option value="和歌山県">和歌山県</option>
										<option value="鳥取県">鳥取県</option>
										<option value="島根県">島根県</option>
										<option value="岡山県">岡山県</option>
										<option value="広島県">広島県</option>
										<option value="山口県">山口県</option>
										<option value="徳島県">徳島県</option>
										<option value="香川県">香川県</option>
										<option value="愛媛県">愛媛県</option>
										<option value="高知県">高知県</option>
										<option value="福岡県">福岡県</option>
										<option value="佐賀県">佐賀県</option>
										<option value="長崎県">長崎県</option>
										<option value="熊本県">熊本県</option>
										<option value="大分県">大分県</option>
										<option value="宮崎県">宮崎県</option>
										<option value="鹿児島県">鹿児島県</option>
										<option value="沖縄県">沖縄県</option>
									</select>&nbsp;&nbsp;都道府県<br />
									<input type="text" name="市区町村" class="ctrl01">&nbsp;&nbsp;市区町村<br>
									<input type="text" name="番地" class="ctrl01">&nbsp;&nbsp;番地
								</div>


								<h4>メールアドレス&nbsp;&nbsp;<span>※必須</span></h4>
								<div class="inputMate">
									<input name="メールアドレス" type="email" class="ctrl02">
								</div>

								<h4>お問い合わせ内容</h4>
								<div class="inputMate">
									<textarea name="お問い合わせ内容" class="ctrl04"></textarea>
								</div>

								<div class="button01"><input type="submit" value="送信内容確認"></div>
						</form>

					</div>
				</div>


			</div>
		</div>
		<!--<div class="clb"></div>-->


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
						愛知県名古屋市港区いろは町4-8-1クレステージ築地口1004号
						<br><a href="https://www.instagram.com/gunice106/" target="_blank">公式Instagram</a>
					</p>
				</div>
			</div>
		</footer>
	</section>
</body>

</html>