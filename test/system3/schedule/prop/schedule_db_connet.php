<?php
require(dirname(__FILE__) . "/../../connect_db.php");

$i = 0;
$db_id = "";
$db_place = "";
$db_date = "";
$db_time = "";
$db_state = "";
$db_id = "";
$db_area = "";
$db_type = "";
$db_course = "";

try {
  //データーベースに接続
  $pdo = new PDO($dsn, $user, $password);
  $pdo->query("set names utf8");
  $sql = 'select * from coursetbl where delflg = 0 and deadline >= CURDATE() and reserve_limit-reserve_cnt >= 1';
  $stmt = $pdo->prepare($sql);
  $stmt->execute(array());
  //$result = $stmt->fetch(PDO::FETCH_ASSOC);
  foreach ($stmt as $row) {

    if ($i != 0) {
      $db_date .= ",";
      $db_time .= ",";
      $db_states .= ",";
      $db_id .= ",";
      $db_area .= ",";
      $db_type .= ",";
      $db_course .= ",";
    }

    $db_m = substr($row["date"], 5, 2);
    $db_d = substr($row["date"], 8, 2);
    $datetime = new DateTime($row["date"]);
    $week = array("日", "月", "火", "水", "木", "金", "土");
    $w = (int)$datetime->format('w');
    $db_date .= "'" . $db_m . "月" . $db_d . "日(" . $week[$w] . ")'";
    $db_time .= "'" . $row["time"] . "'";
    $limit = $row["reserve_limit"] - $row["reserve_cnt"];
    if ($limit < 5) {
      $db_states .= "'△'";
    } else {
      $db_states .= "'◯'";
    }
    $db_id .= $row["id"];
    $db_area .= $row["place"];
    $db_type .= $row["type"];
    $db_course .= "'" . $row["course"] . "'";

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



//会場テーブル読み込み

$area_id = "";
$area_slag = "";
$area_name = "";
$area_address = "";
$i = 0;


echo "areas = new Array();";
echo "areas_address = new Array();";
echo "areas_slag = new Array();";

try {
  //データーベースに接続
  $pdo = new PDO($dsn, $user, $password);
  //$pdo->query("set names utf8");
  $sql = 'select * from areatbl';
  $stmt = $pdo->prepare($sql);
  $stmt->execute(array());
  //$result = $stmt->fetch(PDO::FETCH_ASSOC);
  foreach ($stmt as $row) {

    if ($i != 0) {
      $area_id .= ",";
      $area_slag .= ",";
      $area_name .= ",";
      $area_address .= ",";
    }

    $area_id .= $row["id"];
    $area_slag .= "'" . $row["slag"] . "'";
    $area_name .= "'" . $row["name"] . "'";
    $area_address .= "'" . $row[address] . "'";
    $i++;

    echo "areas[" . $row["id"] . "]='" . $row["name"] . "';";
    echo "areas_address[" . $row["id"] . "]='" . $row[address] . "';";
    echo "areas_slag[" . $row["id"] . "]='" . $row["slag"] . "';";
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


c_date = new Array(<?php echo $db_date; ?>);
c_time = new Array(<?php echo $db_time; ?>);
c_states = new Array(<?php echo $db_states; ?>);
c_id = new Array(<?php echo $db_id; ?>);
c_area = new Array(<?php echo $db_area; ?>);
c_type = new Array(<?php echo $db_type; ?>);
c_course = new Array(<?php echo $db_course; ?>);