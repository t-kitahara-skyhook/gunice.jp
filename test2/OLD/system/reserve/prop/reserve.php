<div id="contact" class="wide739">
	<div class="title_imagesone"><img src="image/ti_9.png" alt="受講申し込み"></div>
	<h3>受講予約フォーム</h3>
	<p class="atenteion">
		<?php
			switch($inq_page){
				case "check":
					echo "ご入力内容をご確認のうえ、「申し込む」を押して下さい。<br />ご入力内容を修正する場合は、「修正する」を押し、入力フォームへお戻り下さい。";
				break;
				case "complete":
				break;
				case "start":
				default:
					echo "お申込みされる方は下記の入力フォームよりお申込みください。";
				break;
			}
		?>
	</p>
	<?php
		switch($post_flg){
			case "check":
				require(dirname(__FILE__)."/check.php");
			break;
			case "complete":
				require(dirname(__FILE__)."/complete.php");
			break;
			case "start":
			default:
				require(dirname(__FILE__)."/start.php");
			break;
		}
	?>
</div><!-- END #contact -->
