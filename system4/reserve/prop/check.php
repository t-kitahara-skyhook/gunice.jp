<?php require_once(dirname(__FILE__) . "/database_general.php"); ?>


<?php
require(dirname(__FILE__) . "/../../connect_db.php");
try {
  //データーベースに接続
  $getted_id = $_SESSION['attend_id'];
  $pdo = new PDO($dsn, $user, $password); // array(PDO::ATTR_PERSISTENT => true))
  $sql = 'select * from kakuyasutbl where delflg = 0 and id = :id and date >= DATE_ADD(CURRENT_DATE, INTERVAL 3  WEEK) and reserve_limit-reserve_cnt >= 1';
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':id', $getted_id);
  $stmt->execute();
  //接続終了
  $pdo = null;

  foreach ($stmt as $row) {
    $read_course = $row['course'];
    // DateTimeオブジェクトを作成
    $date = new DateTime($row['date']);
    $formatter = new IntlDateFormatter(
      'ja_JP',                               // ロケールを日本語に設定
      IntlDateFormatter::FULL,               // 日付と時刻のフル表示
      IntlDateFormatter::NONE,               // 時刻は表示しない
      'Asia/Tokyo',                          // タイムゾーンを東京に設定
      IntlDateFormatter::GREGORIAN,          // グレゴリオ暦を使用
      'yyyy年MM月dd日(E)'                    // 年月日と曜日の表示形式
    );
    // フォーマットした日付を表示
    $formattedDate = $formatter->format($date);
  }
}
//接続に失敗した際のエラー処理
catch (PDOException $e) {
  print('エラーが発生しました。:' . $e->getMessage());
  die();
}

$courses = ['', '', '2級小型', '特殊小型(ジェット)'];
?>

<?php
//セッションの無害化
/*

$tmp_session_keyname = array();
foreach ($_SESSION as $key => $val) {
  $tmp_session_keyname[$key] = htmlspecialchars($val, ENT_QUOTES);
}

foreach ($tmp_session_keyname as $key) {
  $_SESSION[$key] = $tmp_session_keyname[$key];
}
*/

?>

<h4>コース</h4>
<div class="input">
  <strong>【種類】</strong><?php echo $courses[$read_course]; ?><br />
  <strong>【日程】</strong><?php echo $formattedDate; ?>
</div>
<h4>お名前&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["name"]; ?></div>
<h4>ふりがな&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["kana"]; ?></div>
<h4>生年月日&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["birth_year"] . "年&nbsp;" . $_SESSION["birth_month"] . "月&nbsp;" . $_SESSION["birth_day"] . "日"; ?></div>
<h4>年齢</h4>
<div class="input"><?php echo $_SESSION["age"]; ?>歳</div>
<h4>性別</h4>
<div class="input"><?php echo $_SESSION["sex"]; ?></div>
<h4>郵便番号&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["zip1"] . "-" . $_SESSION["zip2"]; ?></div>
<h4>ご住所&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["state"] . $_SESSION["address1"] . $_SESSION["address2"]; ?></div>
<h4>連絡先電話番号&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["tel1"] . "-" . $_SESSION["tel2"] . "-" . $_SESSION["tel3"]; ?></div>
<h4>メールアドレス&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["mail"]; ?></div>
<h4>お振込予定日&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["transferdate"]; ?></div>
<h4>備考・その他お問い合わせ</h4>
<div class="input"><?php echo nl2br($_SESSION["comment"]); ?></div>

<div class="button01">
  <input type="button" value="修正する" onclick="location.href='?p=start&id=<?php echo $getted_id; ?>'" class="new_button" />
  <input type="button" value="申し込む" onclick="location.href='?p=complete'" class="nextbutton" />
</div><!-- END .button -->