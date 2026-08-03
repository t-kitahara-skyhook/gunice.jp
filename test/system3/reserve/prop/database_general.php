<?php


$course_text = array();
$course_text["1_s"] = "1級小型　ステップアップ学科2日間コース";
$course_text["1_2"] = "1級小型　2日間コース";
$course_text["1_4"] = "1級小型　学科3日間 実技1日 4日間コース";
$course_text["2_4"] = "2級小型　学科3日間 実技1日 4日間コース";
$course_text["2_2"] = "2級小型　2日間コース";
$course_text["3"] = "特殊小型(ジェット)　2日間コース";


//IDから受講内容を書き出す
function class_write($flag, $user_id)
{
  require(dirname(__FILE__) . "/../../connect_db.php");

  $area_text = array();
  try {
    //データーベースに接続　会場取得
    $pdo = new PDO($dsn, $user, $password);
    $sql = 'select * from areatbl';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array());
    //$result = $stmt->fetch(PDO::FETCH_ASSOC);
    foreach ($stmt as $row) {
      $area_text[$row["id"]] = $row["name"] . "会場";
    }

    //接続終了
    $pdo = null;
  }

  //接続に失敗した際のエラー処理
  catch (PDOException $e) {
    print('エラーが発生しました。:' . $e->getMessage());
    die();
  }

  $week = array("日", "月", "火", "水", "木", "金", "土");
  $gakka_source = "";
  $jitsugi_source = "";

  try {
    //データーベースに接続
    $pdo = new PDO($dsn, $user, $password);
    $sql = 'select * from coursetbl where delflg = 0 and id=?';

    if ($flag === "gakka") {

      $select_gakka_id = explode('<>', $user_id);
      foreach ($select_gakka_id as $temp_id) {
        $read_gakka_id = $pdo->prepare($sql);
        $read_gakka_id->execute(array($temp_id));
        $row = $read_gakka_id->fetch(PDO::FETCH_ASSOC);
        $db_m = substr($row["date"], 5, 2);
        $db_d = substr($row["date"], 8, 2);
        $datetime = new DateTime($row["date"]);
        $w = (int)$datetime->format('w');
        if ($db_m) {
          $gakka_source .= "<strong>" . $area_text[$row["place"]] . "</strong>&nbsp;&nbsp;" . $db_m . "月" . $db_d . "日(" . $week[$w] . ")" . $row["time"] . "<br />";
        }
      }
      return $gakka_source;
    } elseif ($flag === "jitsugi") {

      if ($user_course != "1_2") {
        $read_jitsugi_id = $pdo->prepare($sql);
        $read_jitsugi_id->execute(array($user_id));
        $row = $read_jitsugi_id->fetch(PDO::FETCH_ASSOC);
        $db_m = substr($row["date"], 5, 2);
        $db_d = substr($row["date"], 8, 2);
        $datetime = new DateTime($row["date"]);
        $w = (int)$datetime->format('w');
        if ($db_m) {
          $jitsugi_source .= "<strong>" . $area_text[$row["place"]] . "</strong>&nbsp;&nbsp;" . $db_m . "月" . $db_d . "日(" . $week[$w] . ")" . $row["time"] . "<br />";
        }
      }
      return $jitsugi_source;
    }

    //接続終了
    $pdo = null;
  }
  //接続に失敗した際のエラー処理
  catch (PDOException $e) {
    print('エラーが発生しました。:' . $e->getMessage());
    die();
  }
}
