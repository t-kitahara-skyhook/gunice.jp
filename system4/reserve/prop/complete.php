<?php
// 必要ならセッション開始
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

function sanitize_header_value($v)
{
	// ヘッダインジェクション対策
	return str_replace(["\r", "\n"], '', trim((string)$v));
}

if (!empty($_SESSION["mail"])) {

	// 送信先（管理者）
	$sendto = "info@gunice.jp";

	// 件名
	$title1 = "グーニース 船舶免許受講申込：格安受講コース（自動返信メール）";
	$title2 = "グーニース 船舶免許受講申込：格安受講コース（通知メール）";

	$border = "--------------------------------------------------------\n";
	$header1 = $border . $title1 . "\n" . $border . "\n";
	$header2 = $border . $title2 . "\n" . $border . "\n※申込者に下記のメールを送信しました。\n\n▼------------------------▼---------------------------▼\n\n";

	// 共通ヘッダー本文
	$header_common  = "受講申し込みありがとうございます。確認出来次第、担当よりご連絡差し上げます。\n\n";
	$header_common .= "ご質問事項などがある場合は、\n";
	$header_common .= "内容によりはお時間がかかる場合がございます。\n";
	$header_common .= "ご返信・ご連絡は順次行っております。予めご了承ください。\n\n";
	$header_common .= "なお、二週間経っても返信・連絡がない場合は\n";
	$header_common .= "何らかの原因により届いていない可能性がございます。\n";
	$header_common .= "お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。\n\n";
	$header_common .= "愛知県船舶免許グーニース（担当 杉浦）\n";
	$header_common .= "携帯番号：090-7432-4607\n";
	$header_common .= "E-mail : info@gunice.jp\n\n";
	$header_common .= "========================================================\n";
	$header_common .= "■お振込のお願い■\n";
	$header_common .= "受講料金：【２級小型船舶】79,000円　【特殊小型船舶】49,000円\n";
	$header_common .= "お振込先：三菱UFJ銀行 土古支店(どんこしてん)　普通1024852 杉浦純一\n";
	$header_common .= "※必ず受講日の２週間前に入金が確認できるようにお振込みください。\n";
	$header_common .= "※振込手数料はお客様のご負担となります。ご了承ください。\n";
	$header_common .= "========================================================\n";
	$header_common .= "送信内容\n";
	$header_common .= "========================================================\n\n";

	// フッター
	$footer  = "\n\n" . $border;
	$footer .= "愛知県船舶免許グーニース事務局\n";
	$footer .= "TEL・FAX：052-304-8483\n";
	$footer .= "携帯番号：090-7432-4607（担当 杉浦）\n";
	$footer .= "E-mail : info@gunice.jp\n" . $border;

	// 送信者（ユーザー）メール
	$userMail = sanitize_header_value($_SESSION["mail"]);
	if (!filter_var($userMail, FILTER_VALIDATE_EMAIL)) {
		echo '<p>メールアドレスの形式が正しくありません。<br />お手数ですが、最初からやり直して下さい。</p>';
		exit;
	}

	// DB 接続情報
	require dirname(__FILE__) . "/../../connect_db.php";

	try {
		// PDO 準備
		$pdo = new PDO($dsn, $user, $password, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		]);

		// 1) トランザクション開始
		$pdo->beginTransaction();

		$getted_id = (int)($_SESSION['attend_id'] ?? 0);
		if ($getted_id <= 0) {
			throw new RuntimeException('申込IDが不正です。');
		}

		// 2) 対象行をロックして取得
		$stmt = $pdo->prepare('SELECT * FROM kakuyasutbl WHERE delflg = 0 AND id = :id FOR UPDATE');
		$stmt->bindValue(':id', $getted_id, PDO::PARAM_INT);
		$stmt->execute();
		$row = $stmt->fetch(PDO::FETCH_ASSOC);

		if (!$row) {
			throw new RuntimeException('対象日程が見つかりませんでした。');
		}

		// 3) 受付条件チェック（3週間後以降 & 残席1以上）
		$remain = (int)$row['reserve_limit'] - (int)$row['reserve_cnt'];
		$dateObj = new DateTime($row['date']);
		$isDateOk = $dateObj >= new DateTime('today +3 weeks');

		if ($remain < 1 || !$isDateOk) {
			throw new RuntimeException('満席、または受付対象外の日程のため処理できません。');
		}

		// 4) 在庫更新（reserve_cnt を +1）
		$upd = $pdo->prepare('UPDATE kakuyasutbl SET reserve_cnt = reserve_cnt + 1 WHERE id = :id');
		$upd->bindValue(':id', $getted_id, PDO::PARAM_INT);
		$upd->execute();

		// 5) メール本文に使う値を確定（この時点で row は確定している）
		$coursesMap = [
			2 => '2級小型',
			3 => '特殊小型(ジェット)',
		];
		$read_course = (int)$row['course'];
		$courseLabel = $coursesMap[$read_course] ?? '（不明）';

		// IntlDateFormatter で和暦/曜日付きフォーマット
		$formatter = new IntlDateFormatter(
			'ja_JP',
			IntlDateFormatter::FULL,
			IntlDateFormatter::NONE,
			'Asia/Tokyo',
			IntlDateFormatter::GREGORIAN,
			'yyyy年MM月dd日(E)'
		);
		$formattedDate = $formatter->format($dateObj);
		if ($formattedDate === false || $formattedDate === '') {
			$formattedDate = $dateObj->format('Y-m-d');
		}

		// 6) コミット（DB系はここまでで確定）
		$pdo->commit();

		// 7) 本文生成
		$mess  = $header_common;
		$mess .= "格安受講コース【種類】{$courseLabel}【日程】{$formattedDate}\n";
		$mess .= "■お名前：" . ($_SESSION["name"] ?? '') . "\n";
		$mess .= "■ふりがな：" . ($_SESSION["kana"] ?? '') . "\n";
		$mess .= "■年齢：" . (isset($_SESSION["age"]) ? (int)$_SESSION["age"] . "歳" : "") . "\n";
		$mess .= "■性別：" . ($_SESSION["sex"] ?? '') . "\n";
		$mess .= "■郵便番号：" . (($_SESSION["zip1"] ?? '') . "-" . ($_SESSION["zip2"] ?? '')) . "\n";
		$mess .= "■住所：" . (($_SESSION["state"] ?? '') . ($_SESSION["address1"] ?? '') . ($_SESSION["address2"] ?? '')) . "\n";
		$mess .= "■連絡先電話番号：" . (($_SESSION["tel1"] ?? '') . "-" . ($_SESSION["tel2"] ?? '') . "-" . ($_SESSION["tel3"] ?? '')) . "\n";
		$mess .= "■メールアドレス：" . $userMail . "\n";
		$mess .= "■お振込予定日：" . ($_SESSION["transferdate"] ?? '') . "\n";
		$mess .= "■備考その他お問い合わせ：" . ($_SESSION["comment"] ?? '') . "\n";
		$mess .= $footer;

		// 8) 日本語メール設定
		mb_language("Ja");
		mb_internal_encoding("UTF-8");

		// 9) ヘッダ（DMARCを考慮: From固定、Reply-Toで顧客宛て）
		$headersToCustomer  = "From: {$sendto}\r\n";
		$headersToCustomer .= "Reply-To: {$sendto}\r\n";
		$headersToCustomer .= "MIME-Version: 1.0\r\n";
		$headersToCustomer .= "Content-Type: text/plain; charset=UTF-8\r\n";
		$headersToCustomer .= "Content-Transfer-Encoding: 8bit\r\n";

		$headersToAdmin  = "From: {$sendto}\r\n";
		$headersToAdmin .= "Reply-To: {$userMail}\r\n";
		$headersToAdmin .= "MIME-Version: 1.0\r\n";
		$headersToAdmin .= "Content-Type: text/plain; charset=UTF-8\r\n";
		$headersToAdmin .= "Content-Transfer-Encoding: 8bit\r\n";

		// 10) 送信（エンベロープFromは管理者ドメインに統一）
		$envFrom = "-f {$sendto}";
		// 管理者→申込者（自動返信）
		mb_send_mail($userMail, $title1, $header1 . $mess, $headersToCustomer, $envFrom);
		// 申込者→管理者（通知）
		mb_send_mail($sendto, $title2, $header2 . $mess, $headersToAdmin, $envFrom);

		// 11) 完了画面
		echo '<div id="complete">';
		echo '<p><strong>受講申し込みありがとうございます。</strong></p>';
		echo '<p>ご質問事項などがある場合は、内容によりはお時間がかかる場合がございます。<br />';
		echo 'ご返信・ご連絡は順次行っております。予めご了承ください。</p>';
		echo '<p>なお、二週間経っても返信・連絡がない場合は何らかの原因により届いていない可能性がございます。<br />';
		echo 'お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。</p>';
		echo '<p>愛知県船舶免許グーニース（担当 杉浦）<br />';
		echo '携帯番号：<strong>090-7432-4607</strong><br />';
		echo 'E-mail : <strong>info@gunice.jp</strong></p>';
		echo '</div>';

		// セッションは最後にリセット（必要に応じて）
		$_SESSION = [];
	} catch (Throwable $e) {
		if (isset($pdo) && $pdo->inTransaction()) {
			$pdo->rollBack();
		}
		echo '<p>送信処理中にエラーが発生しました。<br />';
		echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
		echo '<br />お手数ですが、最初からやり直して下さい。</p>';
		exit;
	}
} else {
	echo '<p>エラーが発生しました。<br />';
	echo 'お手数ですが、最初からやり直して下さい。</p>';
}
