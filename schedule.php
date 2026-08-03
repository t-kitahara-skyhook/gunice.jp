<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width">
	<title>船舶免許　教習予約｜愛知船舶免許 グーニース</title>
	<meta name="keywords" content="ジェットスキー免許,ボート免許,小型船舶免許,愛知県,名古屋,水上オートバイ,水上バイク,マリンスポーツ">
	<meta name="description" content="国家試験免除でジェットスキー免許・ボート免許・小型船舶免許取得できる。名古屋市内、駐車場完備なので仕事帰りに講習を受けることも可能。">
	<meta http-equiv="Content-Style-type" content="text/css">
	<meta http-equiv="Content-Script-Type" content="text/javascript">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
	<script type="text/javascript" src="inc/pageup.js"></script>
	<?php include_once("css.php") ?>

	<script type="text/javascript">
		$(function() {
			$('.subMenu').hide();
			$('.contentsfoot_onlsp .archive').click(function(e) {
				$('+ul.subMenu', this).slideToggle();
			});

			$(".cb_contents").hide();
		});
	</script>
	<link rel="stylesheet" type="text/css" href="style.css">

	<?php if (!isset($_GET["course"]) && !isset($_GET["area"])) : ?>
		<script>
			$(function() {
				$('.cb_div').click(function() {
					$(this).parents('li').find('.cb_contents').slideToggle("slow");
				});

				$(document).ready(function() {
					$(".cb_contents").hide();

					//$(".cb_contents">"table").length
				});
			});

			function cb_op(x) {
				$(function() {
					trg = "." + x;
					$(trg).css('opacity', '0.5');
				});
			}
		</script>
	<?php else : ?>
		<script>
			user_course = "<?php echo htmlspecialchars($_GET["course"]); ?>";
			user_area = "<?php echo htmlspecialchars($_GET["area"]); ?>";
			// フォームから「日付選択に戻る」で戻った場合の選択保持用（数字と区切り<>のみ許可しXSS防止）
			preselect_gakka = "<?php echo isset($_GET['pg']) ? preg_replace('/[^0-9<>]/', '', $_GET['pg']) : ''; ?>";
			preselect_jitsugi = "<?php echo isset($_GET['pj']) ? preg_replace('/[^0-9]/', '', $_GET['pj']) : ''; ?>";
			preselect_tsukakka = "<?php echo isset($_GET['pt']) ? preg_replace('/[^0-9]/', '', $_GET['pt']) : ''; ?>";

			<?php
			$course_array = array("1_s" => "1級 ステップアップコース", "2_2" => "2級 3日間コース", "2_3" => "2級 4日間コース", "3_2" => "特殊 2日間コース", "3_3" => "特殊 3日間コース");
			$checkflg_course = 0;
			$checkflg_area = 0;
			require_once(dirname(__FILE__) . "/system3/connect_db.php");
			try {
				//データーベースに接続
				$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_PERSISTENT => true));
				$sql = 'select * from areatbl';
				$area_stmt = $pdo->prepare($sql);
				$area_stmt->execute(array());

				foreach ($area_stmt as $area_row) {
					if ($_GET["area"] == $area_row["id"]) {
						$checkflg_area = 1;
						$area_name_test = $area_row["name"];
						$user_area = $_GET["area"];
					}
				}
				//接続終了
				$pdo = null;
			}
			//接続に失敗した際のエラー処理
			catch (PDOException $e) {
				print('エラーが発生しました。:' . $e->getMessage());
				die();
			}

			if ($_GET["course"] === "1_s" || $_GET["course"] === "2_2" || $_GET["course"] === "2_3" || $_GET["course"] === "3_2" || $_GET["course"] === "3_3") {
				$checkflg_course = 1;
				$user_course = $_GET["course"];
			}

			require("system3/schedule/prop/schedule_db_connet.php");
			?>
		</script>
		<script src="system3/schedule/prop/schedule_list.js?v=<?php echo filemtime(dirname(__FILE__) . '/system3/schedule/prop/schedule_list.js'); ?>" charset="utf-8"></script>
	<?PHP endif; ?>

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

				<ul class="sp_onlynavi">
					<li class="on1"><a href="./" title="HOME"><img src="navi-img/menusp_03.png" alt="HOME"></a></li>
					<li class="on2"><a href="schedule.php" title="教習日程・会場"><img src="navi-img/menusp_04.png" alt="教習日程・会場"></a></li>
					<li class="on2"><a href="inquiry.php" title="お問い合わせ"><img src="navi-img/menusp_05.png" alt="お問い合わせ"></a></li>
					<li class="on1"><a href="#menulist" title="メニュー"><img src="navi-img/menusp_06.png" alt="メニュー"></a></li>
				</ul>


				<div id="schedule" class="wide739">
					<div class="title_imagesone"><img src="image/ti_2.png" alt="教習日程"></div>
					<h3>講習日程・予約お申し込み</h3>


					<p class="atenteion" id="attention_0923">
						<?php /*
		受講申込は下記日程の一週間前まで受付可能です。<br />
		ただし、空きがある場合は前日まで申込できます。<br />
		*/ ?>
						予約締切以降でもキャンセルによって受付が出来る場合があります。<br />
						詳細はお電話にてお問い合わせください。<br /><br />
						<!--
    <strong style="color:red; font-weight: bold;">
      ※ただいまクレジットカードでの決済を一時休止しております。<br />
      ご迷惑をお掛けしますがご了承のほどよろしくお願いいたします。
    </strong><br />
-->
					</p>
					<img src="image/gunice_info_0923.png" id="img_0923">



					<div style="clear: both;"></div>


					<?php if (seasonoff() == 0) : ?>
						<img src="image/seasonoff_banner.png" style="width: 100%;">
						<strong>【特殊小型】67,000円⇒58,000円　【２級小型】120,000円⇒98,000円</strong><br />
						<small>※【特殊小型】名古屋会場　【２級小型】名古屋(港区)会場　西浦会場　木曽川マリーナ会場限定です。<br />
							また支払方法は銀行振込に限ります。クレジットカード決済では適応されません。ご了承ください。</small>
						<br /><Br />

					<?php endif; ?>


					<?php

					if (!isset($_GET["course"]) && !isset($_GET["area"])) {
						require("system3/schedule/prop/schedule_inc.php");
					} else {
						echo "<div class='schedule_2'>";
						require("system3/schedule/prop/schedule_inc2.php");
						echo "</div>";
					}
					?>


				</div>

				<br style="clear:both;">
				<?php include('common/kakuyasu_banner.php'); ?>

			</div>
		</div>
		<div class="clb"></div>
		<footer>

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
									<li><a href="minokamo.php" title="岐阜県美濃加茂会場について">岐阜県美濃加茂会場について</a></li>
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

								<p><a href="staff_active.php" title="グーニーススタッフの活動">＞グーニーススタッフの活動</a></p>
								<ul>
									<li><a href="staff_active.php#c01" title="NPO法人日本水上オートバイ救助普及協会の運営">NPO法人日本水上オートバイ救助普及協会の運営</a></li>
									<li><a href="staff_active.php#c02" title="フライボード教室">フライボード教室</a></li>
								</ul>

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
								<ul class="subMenu">
									<li><a href="mousikomi.php" title="免許概要">免許概要</a></li>

									<li><a href="1kyu.php" title="1級小型">1級小型</a></li>
									<li><a href="2kyu.php" title="2級小型">2級小型</a></li>
									<li><a href="tokuchu.php" title="特殊小型（ジェット）">特殊小型（ジェット）</a></li>
								</ul>
							</li>

							<li>
								<p class="archive">＞教習日程</p>
								<ul class="subMenu">
									<li><a href="schedule.php#c01" title="教習日程・会場">教習日程・会場</a></li>
									<li><a href="minokamo.php" title="岐阜県美濃加茂会場について">岐阜県美濃加茂会場について</a></li>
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

								<p class="archive">＞グーニーススタッフの活動</p>
								<ul class="subMenu">
									<li><a href="staff_active.php#c01" title="NPO法人日本水上オートバイ救助普及協会の運営">NPO法人日本水上オートバイ救助普及協会の運営</a></li>
									<li><a href="staff_active.php#c02" title="フライボード">フライボード</a></li>
								</ul>

								<p class="archive">＞お役立ちページ</p>
								<ul class="subMenu">
									<li><a href="voice.php#c01" title="お客様の声">お客様の声</a></li>
								</ul>

								<p class="archive">＞更新・失効について</p>
								<ul class="subMenu">
									<li><a href="shikkou.php" title="更新・失効について">更新・失効について</a></li>
									<li><a href="shikkou.php#c02" title="講習のお申し込み">講習のお申し込み</a></li>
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