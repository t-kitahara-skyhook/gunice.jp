<?php

$course_text = array();
$course_text["1_s"] = "1級小型　ステップアップコース";
$course_text["2_3"] = "2級小型　4日間コース(学科3日　実技1日)";
$course_text["2_2"] = "2級小型　3日間コース(学科2日　実技1日)";
$course_text["3_3"] = "特殊小型　3日間コース(学科2日 実技1日)";
$course_text["3_2"] = "特殊小型　2日間コース(学科1日 実技1日)";



function area_write($area_id, $flg, $v_course)
{

  require(dirname(__FILE__) . "/../../connect_db.php");
  $area_name = array();

  if ($flg === 'name') {

    try {
      //データーベースに接続　会場取得
      $pdo = new PDO($dsn, $user, $password);
      $pdo->query("set names utf8");
      $sql = 'select * from areatbl';
      $stmt = $pdo->prepare($sql);
      $stmt->execute(array());
      //$result = $stmt->fetch(PDO::FETCH_ASSOC);
      foreach ($stmt as $row) {
        if ($row["id"] == $area_id) {
          return $row["name"] . "会場";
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
  } else if ($flg === 'mail') {
    try {
      //データーベースに接続　会場取得
      $pdo = new PDO($dsn, $user, $password);
      $pdo->query("set names utf8");
      $sql = 'select * from areatbl';
      $stmt = $pdo->prepare($sql);
      $stmt->execute(array());
      //$result = $stmt->fetch(PDO::FETCH_ASSOC);
      foreach ($stmt as $row) {
        if ($row["id"] == $area_id) {
          $return_src = $row["name"] . "会場\n";
          $return_src .= "学科：" . $row["gakka_name"] . "(" . $row["gakka_address"] . ")\n";
          if ($v_course != "1_s") {
            $return_src .= "実技：" . $row["jitsugi_name"] . "(" . $row["jitsugi_address"] . ")\n";
          }
          return $return_src;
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
  } else {

    try {
      //データーベースに接続　会場取得
      $pdo = new PDO($dsn, $user, $password);
      $pdo->query("set names utf8");
      $sql = 'select * from areatbl';
      $stmt = $pdo->prepare($sql);
      $stmt->execute(array());
      //$result = $stmt->fetch(PDO::FETCH_ASSOC);
      foreach ($stmt as $row) {
        if ($row["id"] == $area_id) {
          $return_src = "<strong>" . $row["name"] . "会場</strong>&nbsp;&nbsp;<a href='access.php#" . $row["slag"] . "' target='_blank'>▶︎会場地図</a><br />";
          $return_src .= "学科：" . $row["gakka_name"] . "(" . $row["gakka_address"] . ")<br />";
          if ($v_course !== "1_s") {
            $return_src .= "実技：" . $row["jitsugi_name"] . "(" . $row["jitsugi_address"] . ")<br />";
          }
          return $return_src;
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
  }
} //function END


//IDから受講内容を書き出す
function class_write($flag, $user_id)
{
  require(dirname(__FILE__) . "/../../connect_db.php");

  $week = array("日", "月", "火", "水", "木", "金", "土");
  $gakka_source = "";
  $jitsugi_source = "";

  try {
    //データーベースに接続
    $pdo = new PDO($dsn, $user, $password);
    $pdo->query("set names utf8");
    //$sql = 'select * from coursetbl where delflg = 0 and id=?';
    $sql = 'select * from coursetbl LEFT OUTER JOIN onestbl on coursetbl.id = onestbl.cid where coursetbl.id = :id and coursetbl.delflg = 0 order by coursetbl.date ASC;';


    if ($flag === "gakka") {

      $select_gakka_id = explode('<>', $user_id);
      foreach ($select_gakka_id as $temp_id) {
        if (empty($temp_id) || $temp_id == "") continue;
        $read_gakka_id = $pdo->prepare($sql);
        $read_gakka_id->bindValue('id', $temp_id);
        $read_gakka_id->execute();



        $row = $read_gakka_id->fetch(PDO::FETCH_ASSOC);
        //var_dump($row);

        //echo gettype((string)$row['date']);

        //$db_m = substr($row["date"], 5, 2);
        //$db_d = substr($row["date"], 8, 2);

        //$row_date = new DateTime($row["date"]);


        $datetime = new DateTime((string)$row["date"]);
        $w = (int)$datetime->format('w');

        /*
        if ($db_m) {
          //$gakka_source .= $db_m . "月" . $db_d . "日(" . $week[$w] . ")" . $row["time"] . "<br />";
          $gakka_source .= $datetime->format('Y年m月d日') . "(" . $week[$w] . ")" . $row["time"] . "<br />";
        }*/
        $gakka_source .= $datetime->format('m月d日') . "(" . $week[$w] . ")" . $row["time"] . "<br />";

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


          $gakka_source .= $db_m2 . "月" . $db_d2 . "日(" . $week[$w2] . ")" . $row["time2"] . "<br />";

          if ($row["time3"] != "") {
            $gakka_source .= $db_m3 . "月" . $db_d3 . "日(" . $week[$w3] . ")" . $row["time3"] . "<br />";
          }
          if ($row["time4"] != "") {
            $gakka_source .= $db_m4 . "月" . $db_d4 . "日(" . $week[$w4] . ")" . $row["time4"] . "<br />";
          }
        }
      }
      return $gakka_source;
    } elseif ($flag === "jitsugi") {
      //実技教習
      $jitsugi_source = "";
      global $user_course;

      if (isset($user_course)) {
        if ($user_course != "1_2") {
          $read_jitsugi_id = $pdo->prepare($sql);
          $read_jitsugi_id->bindValue('id', $user_id);
          $read_jitsugi_id->execute();
          $row = $read_jitsugi_id->fetch(PDO::FETCH_ASSOC);

          $db_m = substr($row["date"], 5, 2);
          $db_d = substr($row["date"], 8, 2);
          $datetime = new DateTime($row["date"]);
          $w = (int)$datetime->format('w');
          if ($db_m) {
            if ($user_course == "2_2" || $user_course == "2_3") {
              // 2級の実技は半日・時間後日調整
              $jitsugi_source .= $db_m . "月" . $db_d . "日(" . $week[$w] . ")　実技4時間（午前・午後）<br />※時間はお申込み後に担当者と調整いたします<br />";
            } else {
              // 特殊などは登録時間を表示
              $jitsugi_source .= $db_m . "月" . $db_d . "日(" . $week[$w] . ")" . $row["time"] . "<br />";
            }
          }
        }
        return $jitsugi_source;
      }
    } elseif ($flag === "tsukakka") {
      //追加学科教習
      $tsukakka_source = "";
      if (!empty($user_id)) {
        $read_tsukakka_id = $pdo->prepare($sql);
        $read_tsukakka_id->bindValue('id', $user_id);
        $read_tsukakka_id->execute();
        $row = $read_tsukakka_id->fetch(PDO::FETCH_ASSOC);
        if ($row) {
          $db_m = substr($row["date"], 5, 2);
          $db_d = substr($row["date"], 8, 2);
          $datetime = new DateTime($row["date"]);
          $w = (int)$datetime->format('w');
          if ($db_m) {
            $tsukakka_source .= $db_m . "月" . $db_d . "日(" . $week[$w] . ")" . $row["time"] . "<br />※受講時間はお申込み後に担当者と調整いたします<br />";
          }
        }
      }
      return $tsukakka_source;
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
