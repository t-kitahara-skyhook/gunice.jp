<?php
require(dirname(__FILE__) . "/../../connect_db.php");
?>

c_date = new Array();c_time = new Array();c_states = new Array();c_id = new Array();c_area = new Array();c_type = new Array();c_course = new Array();
c_date_raw = new Array();
c_date2 = new Array(); c_time2 = new Array();
c_date3 = new Array(); c_time3 = new Array();
c_date4 = new Array(); c_time4 = new Array();
// 追加学科ステップ用：2級の学科(type=1)を昼(2_2)・夜(2_3)まとめたプール
g_date = new Array(); g_date_raw = new Array(); g_time = new Array(); g_states = new Array(); g_id = new Array(); g_course = new Array();

<?php
$i = 0;

try {
  //データーベースに接続
  $pdo = new PDO($dsn, $user, $password);
  $pdo->query("set names utf8");
  //$pdo = array(PDO::MYSQL_ATTR_INIT_COMMAND=>"SET CHARACTER SET 'utf8'");
  //$pdo->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND,'SET NAMES utf8');
  //$pdo->query("set names utf8");
  $sql = 'select * from coursetbl LEFT OUTER JOIN onestbl on coursetbl.id = onestbl.cid where coursetbl.delflg = 0 and coursetbl.course = :course and coursetbl.place = :place and coursetbl.deadline >= CURDATE() order by coursetbl.date ASC;';
  $sql = 'select * from coursetbl LEFT OUTER JOIN onestbl on coursetbl.id = onestbl.cid where coursetbl.delflg = 0 and coursetbl.course = :course and coursetbl.place = :place and coursetbl.date >= DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY) order by coursetbl.date ASC;';
  //and coursetbl.reserve_limit - coursetbl.reserve_cnt >= 1
  $stmt = $pdo->prepare($sql);
  $stmt->execute(array(':course' => $user_course, ':place' => $user_area));
  //$result = $stmt->fetch(PDO::FETCH_ASSOC);
  foreach ($stmt as $row) {

    $db_m = substr($row["date"], 5, 2);
    $db_d = substr($row["date"], 8, 2);
    $datetime = new DateTime($row["date"]);
    $week = array("日", "月", "火", "水", "木", "金", "土");
    $w = (int)$datetime->format('w');

    echo "c_date[" . $i . "]='" . $db_m . "月" . $db_d . "日(" . $week[$w] . ")';";
    echo "c_date_raw[" . $i . "]='" . $row["date"] . "';";

    $time = str_replace(array("\r\n", "\r", "\n"), '', $row["time"]);
    echo "c_time[" . $i . "]='" . $time . "';\n";

    $limit = $row["reserve_limit"] - $row["reserve_cnt"];
    $db_states = "";
    if ($limit < 2) {
      $db_states = "△";
    } else {
      $db_states = "◯";
    }
    if ($limit == 0) {
      $db_states = "×";
    }

    echo "c_states[" . $i . "]='" . $db_states . "';";
    echo "c_id[" . $i . "]=" . $row["id"] . ";";
    echo "c_area[" . $i . "]=" . $row["place"] . ";";
    echo "c_type[" . $i . "]=" . $row["type"] . ";";
    echo "c_course[" . $i . "]='" . $row["course"] . "';";

    if ($row["course"] === "1_s") {
      $db_m2 = substr($row["date2"], 5, 2);
      $db_d2 = substr($row["date2"], 8, 2);
      $db_m3 = substr($row["date3"], 5, 2);
      $db_d3 = substr($row["date3"], 8, 2);
      $db_m4 = substr($row["date4"], 5, 2);
      $db_d4 = substr($row["date4"], 8, 2);

      $datetime2 = new DateTime($row["date2"]);
      $w2 = (int)$datetime2->format('w');
      $datetime3 = new DateTime($row["date3"]);
      $w3 = (int)$datetime3->format('w');
      $datetime4 = new DateTime($row["date4"]);
      $w4 = (int)$datetime4->format('w');


      echo "c_date2[" . $i . "]='" . $db_m2 . "月" . $db_d2 . "日(" . $week[$w2] . ")';";
      echo "c_time2[" . $i . "]='" . $row["time2"] . "';";

      if ($row["time3"] != "") {
        echo "c_date3[" . $i . "]='" . $db_m3 . "月" . $db_d3 . "日(" . $week[$w3] . ")';";
        echo "c_time3[" . $i . "]='" . $row["time3"] . "';";
      }
      if ($row["time4"] != "") {
        echo "c_date4[" . $i . "]='" . $db_m4 . "月" . $db_d4 . "日(" . $week[$w4] . ")';";
        echo "c_time4[" . $i . "]='" . $row["time4"] . "';";
      }
    }

    $i++;
  }

  //接続終了
  $pdo = null;
}

//接続に失敗した際のエラー処理
catch (PDOException $e) {
  print('エラーが発生しました。:' . $e->getMessage());
  die();
}


// 追加学科ステップ用：2級の学科(type=1)を昼(2_2)・夜(2_3)まとめて取得（同一会場）
$gi = 0;
if (isset($user_course) && ($user_course === '2_2' || $user_course === '2_3')) {
  try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->query("set names utf8");
    $sql_g = 'select * from coursetbl where delflg = 0 and type = 1 and place = :place and course in (:c1, :c2) and date >= DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY) order by date ASC';
    $stmt_g = $pdo->prepare($sql_g);
    $stmt_g->execute(array(':place' => $user_area, ':c1' => '2_2', ':c2' => '2_3'));
    $week = array("日", "月", "火", "水", "木", "金", "土");
    foreach ($stmt_g as $row) {
      $db_m = substr($row["date"], 5, 2);
      $db_d = substr($row["date"], 8, 2);
      $datetime = new DateTime($row["date"]);
      $w = (int)$datetime->format('w');
      echo "g_date[" . $gi . "]='" . $db_m . "月" . $db_d . "日(" . $week[$w] . ")';";
      echo "g_date_raw[" . $gi . "]='" . $row["date"] . "';";
      $time = str_replace(array("\r\n", "\r", "\n"), '', $row["time"]);
      echo "g_time[" . $gi . "]='" . $time . "';";
      $limit = $row["reserve_limit"] - $row["reserve_cnt"];
      $g_states = ($limit < 2) ? "△" : "◯";
      if ($limit == 0) {
        $g_states = "×";
      }
      echo "g_states[" . $gi . "]='" . $g_states . "';";
      echo "g_id[" . $gi . "]=" . $row["id"] . ";";
      echo "g_course[" . $gi . "]='" . $row["course"] . "';\n";
      $gi++;
    }
    $pdo = null;
  } catch (PDOException $e) {
    print('エラーが発生しました。:' . $e->getMessage());
    die();
  }
}


//会場テーブル読み込み

$area_id = "";
$area_slag = "";
$area_name = "";
$area_gakka_name = "";
$area_gakka_address = "";
$area_jitsugi_name = "";
$area_jitsugi_address = "";
$i = 0;


echo "areas = new Array();";
echo "areas_gakka_name = new Array();";
echo "areas_gakka_address = new Array();";
echo "areas_jitsugi_name = new Array();";
echo "areas_jitsugi_address = new Array();";
echo "areas_slag = new Array();";


try {
  //データーベースに接続
  $pdo = new PDO($dsn, $user, $password);
  $pdo->query("set names utf8");
  //$pdo = array(PDO::MYSQL_ATTR_INIT_COMMAND=>"SET CHARACTER SET 'utf8'");
  $sql = 'select * from areatbl where id = :id';
  $stmt = $pdo->prepare($sql);
  $stmt->execute(array(':id' => $user_area));
  //$result = $stmt->fetch(PDO::FETCH_ASSOC);
  foreach ($stmt as $row) {

    echo "areas[" . $row["id"] . "]='" . $row["name"] . "';";
    echo "areas_slag[" . $row["id"] . "]='" . $row["slag"] . "';";
    echo "areas_gakka_name[" . $row["id"] . "]='" . $row["gakka_name"] . "';";
    echo "areas_gakka_address[" . $row["id"] . "]='" . $row["gakka_address"] . "';";
    echo "areas_jitsugi_name[" . $row["id"] . "]='" . $row["jitsugi_name"] . "';";
    echo "areas_jitsugi_address[" . $row["id"] . "]='" . $row["jitsugi_address"] . "';";
  }

  //接続終了
  $pdo = null;
}

//接続に失敗した際のエラー処理
catch (PDOException $e) {
  print('エラーが発生しました。:' . $e->getMessage());
  die();
}

?>