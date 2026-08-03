<?php
$kaiko_area = array();
function kaiko_check($x)
{
  require(dirname(__FILE__) . "/../../connect_db.php");
  $cc = 0;
  $code = "";
  $checkflg = 0;
  try {
    //データーベースに接続
    $pdo = new PDO($dsn, $user, $password); // array(PDO::ATTR_PERSISTENT => true))
    //$sql = 'select * from coursetbl where delflg = 0 and deadline >= CURDATE() and reserve_limit-reserve_cnt >= 1';
    //$sql = 'select * from coursetbl where delflg = 0 and deadline >= dateadd(day,-3,getdate()) and reserve_limit-reserve_cnt >= 1';
    $sql = 'select * from kakuyasutbl where delflg = 0 and course = :course and date >= DATE_ADD(CURRENT_DATE, INTERVAL 3  WEEK) and reserve_limit-reserve_cnt >= 1 ORDER BY date';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':course', $x);
    $stmt->execute();
    //接続終了
    $pdo = null;
  }
  //接続に失敗した際のエラー処理
  catch (PDOException $e) {
    print('エラーが発生しました。:' . $e->getMessage());
    die();
  }

  if (!empty($stmt)) {
    $code .= "<div id='schedule'><table><tr><th>コース</th><th>日程</th><th>定員</th></tr>";
  }

  foreach ($stmt as $row) {
    $checkflg = 1;
    $code .= "<tr><td>";
    if ($row['course'] == 2) {
      $code .= "2級小型";
    } else if ($row['course'] == 3) {
      $code .= "特殊小型";
    }
    $code .= "</td><td>";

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

    $code .= $formattedDate;
    if (!empty($row['notes'])) {
      $code .= "<br>" . $row['notes'];
    }
    $code .= "</td><td>" . ($row['reserve_limit'] - $row['reserve_cnt']) . "人</td>";

    //$code .= "<td><a href='kakuyasu_reserve.php?id=" . $row['id'] . "&p=start'>予約する</a></td></tr>";
    $code .= "</tr>";
  }

  $code .= "</table></div>";

  if ($checkflg == 0) {
    $code = "開催予定なし";
  }

  return $code;
}

?>

<!-- END #schedule -->