<?php
session_start();
require("../system3/config/function.php");
if (isset($_SESSION["id"]) && isset($_SESSION["pass"]) && isset($_SESSION["time"])) {
  login_check($_SESSION["id"], $_SESSION["pass"], $_SESSION["time"]);
} else {
  header('Location: ../login3/?st=logout');
  exit();
}

require("../system3/connect_db.php");
$area_text = array();
$area_id = array();
try {
  //データーベースに接続　会場取得
  $pdo = new PDO($dsn, $user, $password);
  $pdo->query("set names utf8");
  $sql = 'select * from areatbl';
  $stmt = $pdo->prepare($sql);
  $stmt->execute(array());
  //$result = $stmt->fetch(PDO::FETCH_ASSOC);
  foreach ($stmt as $row) {
    $area_text[] = $row["name"] . "会場";
    $area_id[] = $row["id"];
  }
  //接続終了
  $pdo = null;
}
//接続に失敗した際のエラー処理
catch (PDOException $e) {
  print('エラーが発生しました。:' . $e->getMessage());
  die();
}


if (isset($_POST) == true) {
  foreach ($_POST as $key => $val) {
    if ($key != "del_flg") {
      $post_data[$key] = htmlspecialchars($val, ENT_QUOTES);
    }
  }
  if (isset($_POST["del_flg"]) == true) {
    $post_data["del_flg"] = htmlspecialchars($_POST["del_flg"][0], ENT_QUOTES);
  } else {
    $post_data["del_flg"] = 1;
  }
}

function is_session($key)
{
  if (isset($_SESSION[$key])) {
    return $_SESSION[$key];
  } else {
    return "";
  }
}


$result = -1;
$att = "";
if (isset($post_data['case'])) {

  // CSRFトークン検証（不正なら処理せずエラー表示。caseを無効化して両switchをスキップ）
  if (!csrf_check(isset($_POST['csrf']) ? $_POST['csrf'] : '')) {
    $att = "セッションの有効期限が切れたか、不正なリクエストです。お手数ですが操作をやり直してください。";
    $post_data['case'] = '__invalid__';
  }

  switch ($post_data["case"]) {
    case "update":  //修正変更


      if (!isset($post_data["case_flg"])) {
        $post_data["case_flg"] = 'none';
      }

      if ($post_data["case_flg"] == "delete") { //削除

        $sql = 'DELETE FROM coursetbl WHERE id=:id ';
        try {
          //データーベースに接続
          $pdo = new PDO($dsn, $user, $password);
          $pdo->query("set names utf8");

          $stmt = $pdo->prepare($sql);
          $stmt->bindValue(':id', $post_data["id"], PDO::PARAM_INT);
          $stmt->execute();
          $pdo = null;
          $rows = true;
        }
        //接続に失敗した際のエラー処理
        catch (PDOException $e) {
          $rows = false;
          die();
        }
        if ($rows == true) {
          $att = "1件削除しました。";
        } else {
          $att = "通信中にエラーが発生しました。<br />再試行してください。";
        }
        unset($rows);
      } else { //修正
        $check_flg = 0;
        if (
          $post_data["course"] != "" &&
          $post_data["area"] != "" &&
          $post_data["class_type"] != "" &&
          $post_data["re_max"] != "" //&&
          //$post_data["date2"] != ""
        ) {

          if ($post_data["course"] != "1_s") {
            $sql = "";
            $sql = 'UPDATE coursetbl SET ';
            $sql .= 'place = :place , course = :course , type= :type , date = :date , time = :time , reserve_limit = :reserve_limit , reserve_cnt = :reserve_cnt ,  delflg = :delflg WHERE id = :id'; //deadline = :deadline ,

            mb_internal_encoding("UTF-8");
            $year1 = mb_substr($post_data['date1'], 0, 4);
            $month1 = mb_substr($post_data['date1'], 5, 2);
            $day1 = mb_substr($post_data['date1'], 8, 2);

            /*
          $year2 = mb_substr($post_data['date2'], 0, 4);
          $month2 = mb_substr($post_data['date2'], 5, 2);
          $day2 = mb_substr($post_data['date2'], 8, 2);
          */

            $s_year = $year1;
            $s_month = $month1;

            // サーバ側バリデーション
            if (
              !adm_is_valid_ymd($year1, $month1, $day1) ||
              !adm_is_valid_time($post_data['time1']) ||
              !adm_is_valid_time($post_data['time2']) ||
              !ctype_digit((string)$post_data['re_max']) ||
              !ctype_digit((string)$post_data['re_cnt']) ||
              !ctype_digit((string)$post_data['area']) ||
              !in_array((string)$post_data['class_type'], array('1', '2'), true)
            ) {
              $att = "修正・変更できません。日付・時刻・人数の入力内容をご確認ください。";
              break;
            }

            $date = $year1 . '-' . $month1 . '-' . $day1;
            $time = $post_data['time1'] . "〜" . $post_data['time2'];
            //$deadline = $year2 . '-' . $month2 . '-' . $day2;
            $deadline = '';

            try {
              //データーベースに接続
              $pdo_options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
              ];
              $pdo = new PDO($dsn, $user, $password, $pdo_options);
              $pdo->query("set names utf8");

              $stmt = $pdo->prepare($sql);

              $stmt->bindValue(':place', $post_data["area"], PDO::PARAM_INT);
              $stmt->bindValue(':course', $post_data['course'], PDO::PARAM_STR);
              $class_type = intval($post_data["class_type"]);
              $stmt->bindValue(':type', $class_type, PDO::PARAM_INT);
              $stmt->bindValue(':date', $date, PDO::PARAM_STR);
              $stmt->bindValue(':time', $time, PDO::PARAM_STR);
              $stmt->bindValue(':reserve_limit', $post_data["re_max"], PDO::PARAM_INT);
              $stmt->bindValue(':reserve_cnt', $post_data["re_cnt"], PDO::PARAM_INT);
              //$stmt->bindValue(':deadline', $deadline, PDO::PARAM_STR);
              $stmt->bindValue(':delflg', $post_data["del_flg"], PDO::PARAM_INT);
              $stmt->bindValue(':id', $post_data["id"], PDO::PARAM_INT);

              $stmt->execute();
              $pdo = null;
              $rows = true;
            }
            //接続に失敗した際のエラー処理
            catch (PDOException $e) {
              $rows = false;
            }
          } else {
            //1_s変更
            $sql = 'UPDATE coursetbl LEFT OUTER JOIN onestbl on coursetbl.id = onestbl.cid SET ';
            $sql .= 'coursetbl.place = :place , coursetbl.course = :course , coursetbl.type= :type , coursetbl.date = :date , coursetbl.time = :time ,  coursetbl.reserve_limit = :reserve_limit , coursetbl.reserve_cnt = :reserve_cnt , coursetbl.deadline = :deadline , coursetbl.delflg = :delflg';

            if (isset($post_data["ones_date2"])) {
              $sql .= ' , onestbl.date2 = :date2 , onestbl.time2 = :time2';
            }
            if (isset($post_data["ones_date3"])) {
              $sql .= ' , onestbl.date3 = :date3 , onestbl.time3 = :time3';
            }
            if (isset($post_data["ones_date4"])) {
              $sql .= ' , onestbl.date4 = :date4 , onestbl.time4 = :time4';
            }

            $sql .= ' WHERE coursetbl.id = :id';

            mb_internal_encoding("UTF-8");
            $year1 = mb_substr($post_data['ones_date1'], 0, 4);
            $month1 = mb_substr($post_data['ones_date1'], 5, 2);
            $day1 = mb_substr($post_data['ones_date1'], 8, 2);

            $year2 = mb_substr($post_data['date2'], 0, 4);
            $month2 = mb_substr($post_data['date2'], 5, 2);
            $day2 = mb_substr($post_data['date2'], 8, 2);

            $s_year = $year1;
            $s_month = $month1;

            $date = $year1 . '-' . $month1 . '-' . $day1;
            $time = $post_data['ones_time1_1'] . "〜" . $post_data['ones_time1_2'];
            $deadline = $year2 . '-' . $month2 . '-' . $day2;

            if (isset($post_data["ones_date2"])) {
              mb_internal_encoding("UTF-8");
              $v_year = mb_substr($post_data['ones_date2'], 0, 4);
              $v_month = mb_substr($post_data['ones_date2'], 5, 2);
              $v_day = mb_substr($post_data['ones_date2'], 8, 2);

              $ones_date2 = $v_year . '-' . $v_month . '-' . $v_day;
              $ones_time2 = $post_data['ones_time2_1'] . "〜" . $post_data['ones_time2_2'];
            }
            if (isset($post_data["ones_date3"])) {
              mb_internal_encoding("UTF-8");
              $v_year = mb_substr($post_data['ones_date3'], 0, 4);
              $v_month = mb_substr($post_data['ones_date3'], 5, 2);
              $v_day = mb_substr($post_data['ones_date3'], 8, 2);

              $ones_date3 = $v_year . '-' . $v_month . '-' . $v_day;
              $ones_time3 = $post_data['ones_time3_1'] . "〜" . $post_data['ones_time3_2'];
            }
            if (isset($post_data["ones_date4"])) {
              mb_internal_encoding("UTF-8");
              $v_year = mb_substr($post_data['ones_date4'], 0, 4);
              $v_month = mb_substr($post_data['ones_date4'], 5, 2);
              $v_day = mb_substr($post_data['ones_date4'], 8, 2);

              $ones_date4 = $v_year . '-' . $v_month . '-' . $v_day;
              $ones_time4 = $post_data['ones_time4_1'] . "〜" . $post_data['ones_time4_2'];
            }

            try {
              //データーベースに接続
              $pdo = new PDO($dsn, $user, $password);
              $pdo->query("set names utf8");

              $stmt = $pdo->prepare($sql);

              $stmt->bindValue(':place', $post_data["area"], PDO::PARAM_INT);
              $stmt->bindValue(':course', $post_data['course'], PDO::PARAM_STR);
              $class_type = intval($post_data["class_type"]);
              $stmt->bindValue(':type', $class_type, PDO::PARAM_INT);
              $stmt->bindValue(':date', $date, PDO::PARAM_STR);
              $stmt->bindValue(':time', $time, PDO::PARAM_STR);
              $stmt->bindValue(':reserve_limit', (int)$post_data["re_max"], PDO::PARAM_INT);
              $stmt->bindValue(':reserve_cnt', (int)$post_data["re_cnt"], PDO::PARAM_INT);
              $stmt->bindValue(':deadline', $deadline, PDO::PARAM_STR);
              $stmt->bindValue(':delflg', (int)$post_data["delflg"], PDO::PARAM_INT);

              if (isset($post_data["ones_date2"])) {
                $stmt->bindValue(':date2', $ones_date2, PDO::PARAM_STR);
                $stmt->bindValue(':time2', $ones_time2, PDO::PARAM_STR);
              }
              if (isset($post_data["ones_date3"])) {
                $stmt->bindValue(':date3', $ones_date3, PDO::PARAM_STR);
                $stmt->bindValue(':time3', $ones_time3, PDO::PARAM_STR);
              }
              if (isset($post_data["ones_date4"])) {
                $stmt->bindValue(':date4', $ones_date4, PDO::PARAM_STR);
                $stmt->bindValue(':time4', $ones_time4, PDO::PARAM_STR);
              }

              $stmt->bindValue(':id', $post_data["id"], PDO::PARAM_INT);
              $stmt->execute();
              $pdo = null;
              $rows = true;
            }
            //接続に失敗した際のエラー処理
            catch (PDOException $e) {
              $rows = false;
            }
          }


          if ($rows == true) {
            $att = "修正・変更しました。（背景が赤色の列です)";
            $table_class = ' class="re"';
          } else {
            $att = "通信中にエラーが発生しました。<br />再試行してください。";
          }
        } else {
          $att = "修正・変更出来ません。エラーが発生しました。やりなおしてください。";
        }
      }

      break;  //case "update":
    case "new":    //新規登録

      $check_flg = 0;
      if (
        $post_data["course"] != "" &&
        $post_data["area"] != "" &&
        $post_data["class_type"] != "" &&
        $post_data["date1"] != "" &&
        $post_data["time1"] != "" &&
        $post_data["time2"] != "" &&
        $post_data["re_max"] != "" //&&
        //$post_data["date2"] != ""
      ) {
        mb_internal_encoding("UTF-8");
        $year1 = mb_substr($post_data['date1'], 0, 4);
        $s_year = $year1;
        $month1 = mb_substr($post_data['date1'], 5, 2);
        $s_month = $month1;
        $day1 = mb_substr($post_data['date1'], 8, 2);

        /*
      $year2 = mb_substr($post_data['date2'], 0, 4);
      $month2 = mb_substr($post_data['date2'], 5, 2);
      $day2 = mb_substr($post_data['date2'], 8, 2);
      */

        // サーバ側バリデーション
        if (
          !adm_is_valid_ymd($year1, $month1, $day1) ||
          !adm_is_valid_time($post_data['time1']) ||
          !adm_is_valid_time($post_data['time2']) ||
          !ctype_digit((string)$post_data['re_max']) ||
          !ctype_digit((string)$post_data['area']) ||
          !in_array((string)$post_data['class_type'], array('1', '2'), true)
        ) {
          $att = "新規登録できません。日付・時刻・人数の入力内容をご確認ください。";
          break;
        }

        $date = $year1 . '-' . $month1 . '-' . $day1;
        $time = $post_data['time1'] . "〜" . $post_data['time2'];

        // deadline は表示フィルタ未使用のため実施日を入れる（ゼロ日付＝strictモードで失敗 を回避）
        $sql = 'INSERT INTO coursetbl (place, course, type, date, time, reserve_limit, reserve_cnt, deadline, delflg) '
             . 'VALUES (:place, :course, :type, :date, :time, :reserve_limit, 0, :deadline, 0)';

        $cid = 1;

        if ($post_data["course"] === "1_s") {
          if ($post_data["1_s_date2"] != "" && $post_data["1_s_time2_1"] != "" && $post_data["1_s_time2_2"] != "") {
            $one_s_flg = true;
          } else {
            $one_s_flg = false;
            $rows = false;
          }
        } else {
          $one_s_flg = true;
        }

        if ($one_s_flg == true) {
          try {
            //データーベースに接続
            //データーベースに接続
            $pdo_options = [
              PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ];
            $pdo = new PDO($dsn, $user, $password, $pdo_options);
            $pdo->query("set names utf8");
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':place', (int)$post_data['area'], PDO::PARAM_INT);
            $stmt->bindValue(':course', $post_data['course'], PDO::PARAM_STR);
            $stmt->bindValue(':type', (int)$post_data['class_type'], PDO::PARAM_INT);
            $stmt->bindValue(':date', $date, PDO::PARAM_STR);
            $stmt->bindValue(':time', $time, PDO::PARAM_STR);
            $stmt->bindValue(':reserve_limit', (int)$post_data['re_max'], PDO::PARAM_INT);
            $stmt->bindValue(':deadline', $date, PDO::PARAM_STR);
            $stmt->execute();
            $post_data["id"] = $pdo->lastInsertId('id');
            $cid = $pdo->lastInsertId('id');
            $pdo = null;
            $rows = true;
          }
          //接続に失敗した際のエラー処理
          catch (PDOException $e) {
            $rows = false;
          }
        }

        //1_S追加（プリペアドステートメント）
        $rows2 = true;
        if ($post_data["course"] == "1_s") {
          $cols   = array('cid');
          $ph     = array(':cid');
          $params = array(':cid' => (int)$cid);

          if ($post_data["1_s_date2"] != "" && $post_data["1_s_time2_1"] != "" && $post_data["1_s_time2_2"] != "") {
            $y = mb_substr($post_data["1_s_date2"], 0, 4);
            $m = mb_substr($post_data["1_s_date2"], 5, 2);
            $d = mb_substr($post_data["1_s_date2"], 8, 2);
            $cols[] = 'date2';
            $ph[]   = ':date2';
            $params[':date2'] = $y . "-" . $m . "-" . $d;
            $cols[] = 'time2';
            $ph[]   = ':time2';
            $params[':time2'] = $post_data["1_s_time2_1"] . "〜" . $post_data["1_s_time2_2"];

            if ($post_data["1_s_date3"] != "" && $post_data["1_s_time3_1"] != "" && $post_data["1_s_time3_2"] != "") {
              $y = mb_substr($post_data["1_s_date3"], 0, 4);
              $m = mb_substr($post_data["1_s_date3"], 5, 2);
              $d = mb_substr($post_data["1_s_date3"], 8, 2);
              $cols[] = 'date3';
              $ph[]   = ':date3';
              $params[':date3'] = $y . "-" . $m . "-" . $d;
              $cols[] = 'time3';
              $ph[]   = ':time3';
              $params[':time3'] = $post_data["1_s_time3_1"] . "〜" . $post_data["1_s_time3_2"];

              if ($post_data["1_s_date4"] != "" && $post_data["1_s_time4_1"] != "" && $post_data["1_s_time4_2"] != "") {
                $y = mb_substr($post_data["1_s_date4"], 0, 4);
                $m = mb_substr($post_data["1_s_date4"], 5, 2);
                $d = mb_substr($post_data["1_s_date4"], 8, 2);
                $cols[] = 'date4';
                $ph[]   = ':date4';
                $params[':date4'] = $y . "-" . $m . "-" . $d;
                $cols[] = 'time4';
                $ph[]   = ':time4';
                $params[':time4'] = $post_data["1_s_time4_1"] . "〜" . $post_data["1_s_time4_2"];
              }
            }
          }

          $sql2 = 'INSERT INTO onestbl (' . implode(',', $cols) . ') VALUES (' . implode(',', $ph) . ')';

          try {
            $pdo_options = [
              PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ];
            $pdo = new PDO($dsn, $user, $password, $pdo_options);
            $pdo->query("set names utf8");
            $stmt = $pdo->prepare($sql2);
            $stmt->execute($params);
            $pdo = null;
            $rows2 = true;
          }
          //接続に失敗した際のエラー処理
          catch (PDOException $e) {
            $rows2 = false;
          }
        }


        //SQLアクセスが成功したら
        if ($rows == true && $rows2 == true) {
          //$post_data["id"] = mysql_insert_id($link);
          $att = "新規登録しました。（背景が赤色の列です）<br/ >";
          $table_class = ' class="re"';

          $_SESSION['course'] = $post_data["course"];
          $_SESSION['area'] = $post_data["area"];
          $_SESSION['class_type'] = $post_data["class_type"];
          $_SESSION['time1'] = $post_data["time1"];
          $_SESSION['time2'] = $post_data["time2"];
          $_SESSION['re_max'] = $post_data["re_max"];
        } else {
          $att = "通信中にエラーが発生しました。<br />再試行してください。<br />";
        }
        unset($rows);
      } else {
        $att = "";
        $att = "新規登録出来ません。<br />データ入力に不備があります。";
      }
      break;  //case "new":
    default:
      break;  //default:
  }
  switch ($post_data["case"]) {
    case "search":  //検索
    case "update":  //修正変更
    case "new":    //新規登録

      $params = array(
        ':place'  => (int)$post_data["area"],
        ':course' => $post_data["course"],
        ':type'   => (int)$post_data["class_type"],
      );
      $sql = 'SELECT * FROM coursetbl LEFT OUTER JOIN onestbl on coursetbl.id = onestbl.cid WHERE ';
      $sql .= 'coursetbl.place = :place AND coursetbl.course = :course AND coursetbl.type = :type';

      if ($post_data["case"] == "search") {
        $month = $post_data["month"];
        $month2 = $post_data["month"] + 1;
        $year = $post_data["year"];
        if ($month2 == 13) {
          $year++;
          $month2 = 1;
        }

        if ($month2 < 10) {
          $month2 = "0" . $month2;
        }
        $l_date = new DateTime($year . "-" . $month2 . "-01");
        $l_date->modify('-1 days');
        $l_date2 = $l_date->format('Y-m-d');

        if ($month < 10) {
          $month = "0" . $month;
        }
        $sql .= ' AND coursetbl.date BETWEEN :from AND :to';
        $params[':from'] = $post_data["year"] . '-' . $month . '-01';
        $params[':to']   = $l_date2;
      } else if ($post_data["case"] == "update" || $post_data["case"] == "new") {

        $month = $s_month;
        $month2 = $s_month + 1;
        $year = $s_year;
        if ($month2 == 13) {
          $year++;
          $month2 = 1;
        }
        if ($month2 < 10) {
          $month2 = "0" . $month2;
        }
        $l_date = new DateTime($year . "-" . $month2 . "-01");
        $l_date->modify('-1 days');
        $l_date2 = $l_date->format('Y-m-d');
        $sql .= ' AND coursetbl.date BETWEEN :from AND :to';
        $params[':from'] = $s_year . '-' . $month . '-01';
        $params[':to']   = $l_date2;
      }

      $sql .= ' ORDER BY date DESC;';

      try {
        //データーベースに接続
        $pdo = new PDO($dsn, $user, $password);
        $pdo->query("set names utf8");
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $result = 0;
        $i = 0;
        $date = array();
        foreach ($stmt as $row) {
          $data[$i] = $row;
          $i++;
        }
        $result = $i;

        $pdo = null;
      }
      //接続に失敗した際のエラー処理
      catch (PDOException $e) {
        die();
      }

      $_SESSION['course'] = $post_data["course"];
      $_SESSION['area'] = $post_data["area"];
      $_SESSION['class_type'] = $post_data["class_type"];

      unset($rows);
      break;  //case "search","update","new":
    default:
      break;  //default:
  }
}

echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" xml:lang="ja" lang="ja">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta http-equiv="Content-Script-Type" content="Javascript" />
  <meta http-equiv="Content-Style-Type" content="text/css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1/jquery-ui.min.js"></script>
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/themes/smoothness/jquery-ui.css" />
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1/themes/redmond/jquery-ui.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/jquery-ui.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">


  <title>教習日程管理</title>
  <link rel="stylesheet" href="admin.css" /> <!--※アップロード時　要書き換え-->

  <style>
    .re {
      background-color: #FFCCCC;
    }
  </style>

  <script type="text/javascript">
    function val_check(val, flg) {
      var form = document.forms["update_" + val];
      if (flg == 1) {
        if (window.confirm("選択された1件を削除します。\nよろしいでしょうか？") == true) {
          var input = document.createElement("input");
          input.setAttribute("type", "hidden");
          input.setAttribute("name", "case_flg");
          input.setAttribute("value", "delete");
          form.appendChild(input);
          form.submit();
          return true
        } else {
          return false;
        }
      } else {
        form.submit();
        return true;
      }
    }
  </script>
  <script>
    $(function() {
      $("#datepicker").datepicker();
      $("#datepicker_lim").datepicker();
      $("#datepicker_2").datepicker();
      $("#datepicker_3").datepicker();
      $("#datepicker_4").datepicker();
    });


    jQuery(function($) {
      $.datepicker.regional['ja'] = {
        closeText: '閉じる',
        prevText: '<前',
        nextText: '次>',
        currentText: '今日',
        monthNames: ['1月', '2月', '3月', '4月', '5月', '6月',
          '7月', '8月', '9月', '10月', '11月', '12月'
        ],
        monthNamesShort: ['1月', '2月', '3月', '4月', '5月', '6月',
          '7月', '8月', '9月', '10月', '11月', '12月'
        ],
        dayNames: ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'],
        dayNamesShort: ['日', '月', '火', '水', '木', '金', '土'],
        dayNamesMin: ['日', '月', '火', '水', '木', '金', '土'],
        weekHeader: '週',
        dateFormat: 'yy年mm月dd日',
        firstDay: 0,
        isRTL: false,
        showMonthAfterYear: true,
        yearSuffix: '年'
      };
      $.datepicker.setDefaults($.datepicker.regional['ja']);
    });

    $(document).ready(function() {
      $('.timepicker').timepicker({
        timeFormat: 'HH:mm',
        interval: 30,
        minTime: '8',
        maxTime: '11:30pm',
        defaultTime: '8',
        startTime: '8:00',
        dynamic: false,
        dropdown: true,
        scrollbar: false
      });

      $(".one_sform").css("display", "none");

      var s_course = "<?php if (isset($_SESSION["course"])) {
                        echo $_SESSION["course"];
                      } ?>";
      if (s_course == "1_s") {
        $(".one_sform").slideDown();
      }

      session_check = "<?php if (isset($_SESSION["course"])) {
                          echo $_SESSION["course"];
                        } ?>";
      if (session_check != "") {
        document.new_form.course.value = session_check;
        var lic_val = document.new_form.course.value;

        lic_html = "<select name='class_type'>";

        if (lic_val == "1_s") {
          lic_html += "<option value='1'>学科教習</option>";
        } else if (lic_val == "3_2" || lic_val == "3_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        } else if (lic_val == "2_2" || lic_val == "2_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        }

        lic_html += "</select>";
        $("#course_html").html(lic_html);
      }
    });

    $(function() {

      $("select[name=course]").change(function() {
        $(".one_sform").slideUp('slow');
        var lic_val = document.new_form.course.value;

        lic_html = "<select name='class_type'>";

        if (lic_val == "1_s") {
          lic_html += "<option value='1'>学科教習</option>";
          $(".one_sform").slideDown('slow');
        } else if (lic_val == "3_2" || lic_val == "3_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        } else if (lic_val == "2_2" || lic_val == "2_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        }

        lic_html += "</select>";
        $("#course_html").html(lic_html);
      });


      $("select[name=course]").change(function() {
        var lic_val = document.search.course.value;

        lic_html = "<select name='class_type'>";

        if (lic_val == "1_s") {
          lic_html += "<option value='1'>学科教習</option>";
        } else if (lic_val == "3_2" || lic_val == "3_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        } else if (lic_val == "2_2" || lic_val == "2_3") {
          lic_html += "<option value='1'>学科教習</option><option value='2'>実技教習</option>";
        }

        lic_html += "</select>";
        $("#s_course_html").html(lic_html);
      });

      $("form#new input[name=date1]").change(function() {
        var date1 = $("input[name=date1]").val();
        var date1_year = date1.substring(0, 4);
        var date1_month = date1.substring(5, 7);
        var date1_day = date1.substring(8, 10);

        dateObj = new Date(date1_year + "-" + date1_month + "-" + date1_day);
        dateObj.setDate(dateObj.getDate() - 1);
        var yea = dateObj.getFullYear();
        var mon = dateObj.getMonth() + 1;
        var day = dateObj.getDate();
        if (mon < 10) {
          mon = "0" + mon;
        }
        if (day < 10) {
          day = "0" + day;
        }
        $("form#new input[name=date2]").val(yea + "年" + mon + "月" + day + "日");
      });

      var button_area_val = "";
      $(".form_button_inline").on('click', function() {
        var v_button_val = $(this).val();

        if (button_area_val == v_button_val) {
          $(".form_button_inline").css("background", "");
          $(this).css("background", "");
          button_area_val = "";
          console.log(button_area_val);
        } else {
          $(".form_button_inline").css("background", "");
          $(this).css("background", "#ffffff");
          button_area_val = v_button_val;
          console.log(button_area_val);
        }
      });



    });
  </script>
</head>

<body>

  <div id="header">
    <h1>教習日程管理 ver2.0</h1>
    <a href="../login3/?st=logout">ログアウト</a>
  </div><!-- END header -->
  <div id="main">
    <div id="att"><?php echo $att; ?></div>
    <div id="forms">
      <form id="search" name="search" action="?" method="post">
        <input type="hidden" name="case" value="search">
        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
        <h2>修正・変更</h2>
        <p>
          検索条件を選んで検索し、<br>
          下記に表示される検索結果から修正・変更をしてください。
        </p>
        <dl>
          <dt>コース</dt>
          <dd>
            <select name="course">
              <option value="" <?php if (!isset($_SESSION["course"])) {
                                  echo "selected='selected'";
                                } ?>>選択してください</option>
              <option value="2_2" <?php if (isset($_SESSION["course"]) && $_SESSION["course"] === "2_2") {
                                    echo "selected='selected'";
                                  } ?>>２級　3日間コース</option>
              <option value="2_3" <?php if (isset($_SESSION["course"]) && $_SESSION["course"] === "2_3") {
                                    echo "selected='selected'";
                                  } ?>>２級　4日間コース</option>
              <option value="3_2" <?php if (isset($_SESSION["course"]) && $_SESSION["course"] === "3_2") {
                                    echo "selected='selected'";
                                  } ?>>特殊小型　2日間コース</option>
              <option value="3_3" <?php if (isset($_SESSION["course"]) && $_SESSION["course"] === "3_3") {
                                    echo "selected='selected'";
                                  } ?>>特殊小型　3日間コース</option>
              <option value="1_s" <?php if (isset($_SESSION["course"]) && $_SESSION["course"] === "1_s") {
                                    echo "selected='selected'";
                                  } ?>>１級　ステップアップコース</option>
            </select>
          </dd>
          <dt>会場</dt>
          <dd>
            <select name="area">
              <option value="">選択してください</option>

              <?php
              $i = 0;
              foreach ($area_text as $row) {
                echo "<option value=" . $area_id[$i];
                if (isset($_SESSION["area"])) {
                  if ($area_id[$i] == $_SESSION["area"]) {
                    echo " selected='selected' ";
                  }
                }


                echo ">" . $area_text[$i] . "</option>";
                $i++;
              }
              ?>
            </select>
          </dd>
          <dt>教習内容</dt>
          <dd id="s_course_html">
            <select name="class_type">
              <option value="" <?php if (!isset($_SESSION["class_type"])) {
                                  echo "selected='selected'";
                                } ?>>選択してください</option>
              <option value="1" <?php if (isset($_SESSION["class_type"]) && $_SESSION["class_type"] === "1") {
                                  echo "selected='selected'";
                                } ?>>学科教習</option>
              <option value="2" <?php if (isset($_SESSION["class_type"]) && $_SESSION["class_type"] === "2") {
                                  echo "selected='selected'";
                                } ?>>実技教習</option>
            </select>
          </dd>
          <dt>表示年月</dt>
          <dd>
            <select name="year">
              <option value="">----</option>
              <?php for ($i = 2017; $i <= 2050; $i++) { ?>
                <option value="<?php echo $i; ?>" <?php
                                                  if (isset($post_data["year"]) == true) {
                                                    if ($i == $post_data["year"]) {
                                                      echo ' selected="selected"';
                                                    }
                                                  } else {
                                                    if ($i == date("Y")) {
                                                      echo ' selected="selected"';
                                                    }
                                                  }
                                                  ?>><?php echo $i; ?></option>
              <?php } ?>
            </select>&nbsp;年<select name="month">
              <option value="">--</option>
              <?php for ($i = 1; $i <= 12; $i++) { ?>
                <option value="<?php echo $i; ?>" <?php
                                                  if (isset($post_data["month"]) == true) {
                                                    if ($i == $post_data["month"]) {
                                                      echo ' selected="selected"';
                                                    }
                                                  } else {
                                                    if ($i == date("n")) {
                                                      echo ' selected="selected"';
                                                    }
                                                  }
                                                  ?>><?php echo $i; ?></option>
              <?php } ?>
            </select>月
          </dd>
        </dl>
        <a><input type="submit" value="検索"></a>
      </form>




      <!--新規登録フォーム-->

      <form id="new" name="new_form" action="?" method="post">
        <input type="hidden" name="case" value="new">
        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
        <h3>新規登録</h3>
        <table id="new_form_table">
          <tbody>
            <tr>
              <th>コース</th>
              <td>
                <select name="course">
                  <option value="" selected="selected">選択してください</option>
                  <option value="2_2">２級　3日間コース</option>
                  <option value="2_3">２級　4日間コース</option>
                  <option value="3_2">特殊小型　2日間コース</option>
                  <option value="3_3">特殊小型　3日間コース</option>
                  <option value="1_s">１級　ステップアップコース</option>
                </select>
              </td>
            </tr>
            <tr>
              <th>会場</th>
              <td class="new_area">
                <select name="area">
                  <option value="">選択してください</option>
                  <?php
                  $i = 0;
                  foreach ($area_text as $row) {
                    echo "<option value=" . $area_id[$i];
                    if (isset($_SESSION["area"])) {
                      if ($_SESSION['area'] == $area_id[$i]) {
                        echo " selected='selected'";
                      }
                    }

                    echo ">" . $area_text[$i] . "</option>";
                    $i++;
                  }
                  ?>
                </select>
              </td>
            </tr>

            <tr>
              <th>実施内容</th>
              <td id="course_html">

              </td>
            </tr>

            <tr>
              <th>実施日</th>
              <td>
                <input type="text" id="datepicker" name="date1" class="form_text_date" />
              </td>
            </tr>
            <tr>
              <th>実施時間</th>
              <td>
                <input type="text" class="timepicker" name="time1" />&nbsp;〜&nbsp;<input type="text" class="timepicker" name="time2" />
              </td>
            </tr>

            <!--  1_sの場合のみ表示 -->
            <tr class="one_sform">
              <th>実施日[2]</th>
              <td>
                <input type="text" id="datepicker_2" name="1_s_date2" class="form_text_date" />
              </td>
            </tr>
            <tr class="one_sform">
              <th>実施時間[2]</th>
              <td>
                <input type="text" class="timepicker" name="1_s_time2_1" />&nbsp;〜&nbsp;<input type="text" class="timepicker" name="1_s_time2_2" />
              </td>
            </tr>

            <tr class="one_sform">
              <th>実施日[3]</th>
              <td>
                <input type="text" id="datepicker_3" name="1_s_date3" class="form_text_date" />
              </td>
            </tr>
            <tr class="one_sform">
              <th>実施時間[3]</th>
              <td>
                <input type="text" class="timepicker" name="1_s_time3_1" />&nbsp;〜&nbsp;<input type="text" class="timepicker" name="1_s_time3_2" />
              </td>
            </tr>

            <tr class="one_sform">
              <th>実施日[4]</th>
              <td>
                <input type="text" id="datepicker_4" name="1_s_date4" class="form_text_date" />
              </td>
            </tr>
            <tr class="one_sform">
              <th>実施時間[4]</th>
              <td>
                <input type="text" class="timepicker" name="1_s_time4_1" />&nbsp;〜&nbsp;<input type="text" class="timepicker" name="1_s_time4_2" />
              </td>
            </tr>

            <!-- 1_s限定ここまで-->


            <tr>
              <th>申込上限人数</th>
              <td><input class="s" type="text" name="re_max" value="<?php echo is_session('re_max'); ?>" />人</td>
            </tr>
            <tr>
              <th>締切日</th>
              <td>
                <input type="text" name="date2" class="form_text_date" disabled /><!-- id="datepicker_lim"-->
              </td>
            </tr>
          </tbody>
        </table>
        <a><input type="submit" value="新規登録"></a>
      </form>
      <div class="c_both">
        <hr />
      </div>
    </div><!-- END #forms -->





    <div id="result">
      <?php if ($result == 0) { ?>
        <h4>検索条件の教習日程はありません</h4>
      <?php } else if ($result > 0) { ?>
        <h4>検索結果<?php echo $result; ?>件</h4>
        <?php if ($post_data['course'] !== "1_s") { ?>
          <table>
            <tr>
              <th class="t1">コース</th>
              <th class="t2">会場</th>
              <th class="t3">教習内容</th>
              <th class="t4">実施日</th>
              <th class="t5">実施時間</th>
              <th class="t6">申込上限人数</th>
              <th class="t7">申込人数</th>
              <th class="t8">締切日</th>
              <th class="t9">表示</th>
              <th class="t10">修正・削除</th>
            </tr>

            <?php
            $dtp_c = 0;
            $val_c = 0;
            foreach ($data as $val) {
              $val_c++; ?>
              <form id="update" name="update_<?php echo $val['id']; ?>" action="?" method="post" onsubmit="return false;">
                <input type="hidden" name="case" value="update" />
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>" />
                <input type="hidden" name="id" value="<?php echo $val['id']; ?>" />
                <tr <?php
                    if (isset($post_data["id"])) {
                      if ($val['id'] == $post_data["id"]) {
                        echo $table_class;
                      }
                    }
                    ?>>
                  <td class="t1" <?php
                                  if (isset($post_data["id"])) {
                                    if ($val['id'] == $post_data["id"]) {
                                      echo $table_class;
                                    }
                                  } ?>>
                    <select name="course">
                      <?php
                      echo "<option value='2_3'";
                      if ($val["course"] == "2_3") {
                        echo " selected='selected'";
                      }
                      echo ">２級　４日間コース</option>";

                      echo "<option value='2_2'";
                      if ($val["course"] == "2_2") {
                        echo " selected='selected'";
                      }
                      echo ">２級　３日間コース</option>";

                      echo "<option value='3_3'";
                      if ($val["course"] == "3_3") {
                        echo " selected='selected'";
                      }
                      echo ">特殊小型　3日間コース</option>";

                      echo "<option value='3_2'";
                      if ($val["course"] == "3_2") {
                        echo " selected='selected'";
                      }
                      echo ">特殊小型　2日間コース</option>";

                      echo "<option value='1_s'";
                      if ($val["course"] == "1_s") {
                        echo " selected='selected'";
                      }
                      echo ">１級　ステップアップコース</option>";
                      ?>
                    </select>
                  </td>
                  <td class="t2">
                    <select name="area">
                      <?php
                      $i = 0;
                      foreach ($area_text as $row) {
                        echo "<option value=" . $area_id[$i];
                        if ($val["place"] == $area_id[$i]) {
                          echo " selected='selected'";
                        }
                        echo ">" . $area_text[$i] . "</option>";
                        $i++;
                      }
                      ?>
                    </select>
                  </td>
                  <td class="t3">
                    <select name="class_type">
                      <?php
                      if ($val["course"] == "2_2" || $val["course"] == "2_3") {
                        echo "<option value='1'";
                        if ($val['type'] == 1) {
                          echo " selected='selected'";
                        }
                        echo ">学科教習</option>";
                        echo "<option value='2'";
                        if ($val['type'] == 2) {
                          echo " selected='selected'";
                        }
                        echo ">実技教習</option>";
                      } else if ($val["course"] == "3_2" || $val["course"] == "3_3") {
                        echo "<option value='1'";
                        if ($val['type'] == 1) {
                          echo " selected='selected'";
                        }
                        echo ">学科教習</option>";
                        echo "<option value='2'";
                        if ($val['type'] == 2) {
                          echo " selected='selected'";
                        }
                        echo ">実技教習</option>";
                      } else if ($val["course"] == "1_s") {
                        echo "<option value='1'";
                        echo ">学科教習</option>";
                      }
                      ?>
                    </select>
                  </td>
                  <td class="t4">
                    <script>
                      <?php
                      $dtp = "dpicker_" . $dtp_c;
                      $dtp2 = "#" . $dtp;
                      $dtp_c++;
                      $year1 = mb_substr($val["date"], 0, 4);
                      $month1 = mb_substr($val["date"], 5, 2);
                      $day1 = mb_substr($val["date"], 8, 2);
                      ?>
                      $(function() {
                        $('<?php echo $dtp2 ?>').datepicker();
                      });
                    </script>
                    <input type='text' id='<?php echo $dtp ?>' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='date1' class='form_text_date' />
                  </td>
                  <td class="t5">
                    <?php
                    $time1 = mb_substr($val["time"], 0, 5);
                    $time2 = mb_substr($val["time"], 6, 5);
                    ?>
                    <script>
                      $(document).ready(function() {
                        $('.timepicker<?php echo $val_c ?>').timepicker({
                          timeFormat: 'HH:mm',
                          interval: 30,
                          minTime: '8',
                          maxTime: '11:30pm',
                          defaultTime: '<?php echo $time1 ?>',
                          startTime: '8:00',
                          dynamic: false,
                          dropdown: true,
                          scrollbar: false
                        });
                        $('.timepicker<?php echo $val_c ?>_2').timepicker({
                          timeFormat: 'HH:mm',
                          interval: 30,
                          minTime: '8',
                          maxTime: '11:30pm',
                          defaultTime: '<?php echo $time2 ?>',
                          startTime: '8:00',
                          dynamic: false,
                          dropdown: true,
                          scrollbar: false
                        });
                      });
                    </script>
                    <input type="text" class="timepicker<?php echo $val_c ?>" name="time1" value="<?php echo $time1 ?>" />
                    〜
                    <input type="text" class="timepicker<?php echo $val_c ?>_2" name="time2" value="<?php echo $time2 ?>" />
                  </td>
                  <td class="t6">
                    <input type="text" class="s" name="re_max" value="<?php echo $val["reserve_limit"]; ?>">人
                  </td>
                  <td class="t7">
                    <input class="s" type="text" name="re_cnt" value="<?php echo $val["reserve_cnt"]; ?>" />人
                  </td>
                  <td class="t8">
                    <script>
                      <?php
                      $dtp = "dpicker_" . $dtp_c . "_2";
                      $dtp2 = "#" . $dtp;
                      $dtp_c++;
                      $year2 = mb_substr($val['deadline'], 0, 4);
                      $month2 = mb_substr($val['deadline'], 5, 2);
                      $day2 = mb_substr($val['deadline'], 8, 2);
                      ?>
                      $(function() {
                        $('<?php echo $dtp2 ?>').datepicker();
                      });
                    </script>
                    <input type='text' id='<?php echo $dtp ?>' value='<?php echo $year2 ?>年<?php echo $month2 ?>月<?php echo $day2 ?>日' name='date2' class='form_text_date' disabled />
                  </td>
                  <td class="t9">
                    <input type="checkbox" name="del_flg[]" value="0" <?php if ($val["delflg"] == 0) {
                                                                        echo ' checked="checked"';
                                                                      } ?> />
                  </td>
                  <td class="t10">
                    <a style="margin-bottom: 3px;"><input type="submit" value="修正" onclick="val_check(<?php echo $val['id']; ?>,0)" /></a>
                    <a><input type="submit" value="削除" onclick="val_check(<?php echo $val['id']; ?>,1)" /></a>
                  </td>
                </tr>
              </form>
            <?php   } ?>

          <?php   } else {  // 1_sだった場合の表示
          ?>

            <table>
              <tr>
                <th class="t1">コース</th>
                <th class="t2">会場</th>
                <th class="t3">教習内容</th>
                <th class="t4">実施日1</th>
                <th class="t5">実施時間1</th>
                <th class="t4">実施日2</th>
                <th class="t5">実施時間2</th>
                <th class="t4">実施日3</th>
                <th class="t5">実施時間3</th>
                <th class="t4">実施日4</th>
                <th class="t5">実施時間4</th>
                <th class="t6">申込上限人数</th>
                <th class="t7">申込人数</th>
                <th class="t8">締切日</th>
                <th class="t9">表示</th>
                <th class="t10">修正・削除</th>
              </tr>

              <?php
              $dtp_c = 0;
              $val_c = 0;
              foreach ($data as $val) {
                $val_c++; ?>
                <form id="update" name="update_<?php echo $val['id']; ?>" action="?" method="post" onsubmit="return false;">
                  <input type="hidden" name="case" value="update" />
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>" />
                  <input type="hidden" name="id" value="<?php echo $val['id']; ?>" />
                  <tr <?php if ($val['id'] == $post_data["id"]) {
                        echo $table_class;
                      } ?>>
                    <td class="t1" <?php if ($val['id'] == $post_data["id"]) {
                                      echo $table_class;
                                    } ?>>
                      <select name="course">
                        <?php
                        echo "<option value='2_3'";
                        if ($val["course"] == "2_3") {
                          echo " selected='selected'";
                        }
                        echo ">２級　４日間コース</option>";

                        echo "<option value='2_2'";
                        if ($val["course"] == "2_2") {
                          echo " selected='selected'";
                        }
                        echo ">２級　３日間コース</option>";

                        echo "<option value='3_3'";
                        if ($val["course"] == "3_3") {
                          echo " selected='selected'";
                        }
                        echo ">特殊小型　3日間コース</option>";

                        echo "<option value='3_2'";
                        if ($val["course"] == "3_2") {
                          echo " selected='selected'";
                        }
                        echo ">特殊小型　2日間コース</option>";

                        echo "<option value='1_s'";
                        if ($val["course"] == "1_s") {
                          echo " selected='selected'";
                        }
                        echo ">１級　ステップアップ</option>";
                        ?>
                      </select>
                    </td>
                    <td class="t2">
                      <select name="area">
                        <?php
                        $i = 0;
                        foreach ($area_text as $row) {
                          echo "<option value=" . $area_id[$i];
                          if ($val["place"] == $area_id[$i]) {
                            echo " selected='selected'";
                          }
                          echo ">" . $area_text[$i] . "</option>";
                          $i++;
                        }
                        ?>
                      </select>
                    </td>
                    <td class="t3">
                      <select name="class_type">
                        <?php
                        if ($val["course"] == "2_2" || $val["course"] == "2_3") {
                          echo "<option value='1'";
                          if ($val['type'] == 1) {
                            echo " selected='selected'";
                          }
                          echo ">学科教習</option>";
                          echo "<option value='2'";
                          if ($val['type'] == 2) {
                            echo " selected='selected'";
                          }
                          echo ">実技教習</option>";
                        } else if ($val["course"] == "3_2" || $val["course"] == "3_3") {
                          echo "<option value='1'";
                          if ($val['type'] == 1) {
                            echo " selected='selected'";
                          }
                          echo ">学科教習</option>";
                          echo "<option value='2'";
                          if ($val['type'] == 2) {
                            echo " selected='selected'";
                          }
                          echo ">実技教習</option>";
                        } else if ($val["course"] == "1_s") {
                          echo "<option value='1'";
                          echo ">学科教習</option>";
                        }
                        ?>
                      </select>
                    </td>
                    <td class="t4">
                      <script>
                        <?php
                        $dtp = "ones_dpicker_" . $dtp_c;
                        $dtp2 = "#" . $dtp;
                        $dtp_c++;
                        $year1 = mb_substr($val["date"], 0, 4);
                        $month1 = mb_substr($val["date"], 5, 2);
                        $day1 = mb_substr($val["date"], 8, 2);
                        ?>
                        $(function() {
                          $('<?php echo $dtp2 ?>').datepicker();
                        });
                      </script>
                      <input type='text' id='<?php echo $dtp ?>' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='ones_date1' class='form_text_date' />
                    </td>
                    <td class="t5">
                      <?php
                      $time1 = mb_substr($val["time"], 0, 5);
                      $time2 = mb_substr($val["time"], 6, 5);
                      ?>
                      <script>
                        $(document).ready(function() {
                          $('.timepicker<?php echo $val_c ?>_1_1').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time1 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                          $('.timepicker<?php echo $val_c ?>_1_2').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time2 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                        });
                      </script>
                      <input type="text" class="timepicker<?php echo $val_c ?>_1_1" name="ones_time1_1" value="<?php echo $time1 ?>" />
                      〜
                      <input type="text" class="timepicker<?php echo $val_c ?>_1_2" name="ones_time1_2" value="<?php echo $time2 ?>" />
                    </td>





                    <td class="t4"><!--実施日2-->
                      <script>
                        <?php
                        $dtp = "ones_dpicker_" . $dtp_c . "_2";
                        $dtp2 = "#" . $dtp;
                        $dtp_c++;
                        $year1 = mb_substr($val['date2'], 0, 4);
                        $month1 = mb_substr($val['date2'], 5, 2);
                        $day1 = mb_substr($val['date2'], 8, 2);
                        ?>
                        $(function() {
                          $('<?php echo $dtp2 ?>').datepicker();
                        });
                      </script>
                      <input type='text' id='<?php echo $dtp ?>' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='ones_date2' class='form_text_date' />
                    </td>
                    <td class="t5">
                      <?php
                      $time1 = mb_substr($val['time2'], 0, 5);
                      $time2 = mb_substr($val['time2'], 6, 5);
                      ?>
                      <script>
                        $(document).ready(function() {
                          $('.timepicker<?php echo $val_c ?>_2_1').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time1 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                          $('.timepicker<?php echo $val_c ?>_2_2').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time2 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                        });
                      </script>
                      <input type="text" class="timepicker<?php echo $val_c ?>_2_1" name="ones_time2_1" value="<?php echo $time1 ?>" />
                      〜
                      <input type="text" class="timepicker<?php echo $val_c ?>_2_2" name="ones_time2_2" value="<?php echo $time2 ?>" />
                    </td>


                    <td class="t4"><!--実施日3-->
                      <?php if ($val['date3'] == false) {
                        echo "入力なし</td><td>入力なし</td>";
                      } else { ?>
                        <script>
                          <?php
                          $dtp = "ones_dpicker_" . $dtp_c . "_3";
                          $dtp2 = "#" . $dtp;
                          $dtp_c++;
                          $year1 = mb_substr($val['date3'], 0, 4);
                          $month1 = mb_substr($val['date3'], 5, 2);
                          $day1 = mb_substr($val['date3'], 8, 2);
                          ?>
                          $(function() {
                            $('<?php echo $dtp2 ?>_3').datepicker();
                          });
                        </script>
                        <input type='text' id='<?php echo $dtp ?>_3' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='ones_date3' class='form_text_date' />

                    </td>
                    <td class="t5">
                      <?php
                        $time1 = mb_substr($val['time3'], 0, 5);
                        $time2 = mb_substr($val['time3'], 6, 5);
                      ?>
                      <script>
                        $(document).ready(function() {
                          $('.timepicker<?php echo $val_c ?>_3_1').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time1 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                          $('.timepicker<?php echo $val_c ?>_3_2').timepicker({
                            timeFormat: 'HH:mm',
                            interval: 30,
                            minTime: '8',
                            maxTime: '11:30pm',
                            defaultTime: '<?php echo $time2 ?>',
                            startTime: '8:00',
                            dynamic: false,
                            dropdown: true,
                            scrollbar: false
                          });
                        });
                      </script>
                      <input type="text" class="timepicker<?php echo $val_c ?>_3_1" name="ones_time3_1" value="<?php echo $time1 ?>" />
                      〜
                      <input type="text" class="timepicker<?php echo $val_c ?>_3_2" name="ones_time3_2" value="<?php echo $time2 ?>" />
                    </td>

                  <?php } ?>


                  <td class="t4"><!--実施日4-->
                    <?php if ($val['date4'] == false) {
                      echo "入力なし</td><td>入力なし</td>";
                    } else { ?>
                      <script>
                        <?php
                        $dtp = "ones_dpicker_" . $dtp_c . "_4";
                        $dtp2 = "#" . $dtp;
                        $dtp_c++;
                        $year1 = mb_substr($val['date4'], 0, 4);
                        $month1 = mb_substr($val['date4'], 5, 2);
                        $day1 = mb_substr($val['date4'], 8, 2);
                        ?>
                        $(function() {
                          $('<?php echo $dtp2 ?>_4').datepicker();
                        });
                      </script>
                      <input type='text' id='<?php echo $dtp ?>_4' value='<?php echo $year1 ?>年<?php echo $month1 ?>月<?php echo $day1 ?>日' name='ones_date4' class='form_text_date' />
                  </td>
                  <td class="t5">
                    <?php
                      $time1 = mb_substr($val['time4'], 0, 5);
                      $time2 = mb_substr($val['time4'], 6, 5);
                    ?>
                    <script>
                      $(document).ready(function() {
                        $('.timepicker<?php echo $val_c ?>_4_1').timepicker({
                          timeFormat: 'HH:mm',
                          interval: 30,
                          minTime: '8',
                          maxTime: '11:30pm',
                          defaultTime: '<?php echo $time1 ?>',
                          startTime: '8:00',
                          dynamic: false,
                          dropdown: true,
                          scrollbar: false
                        });
                        $('.timepicker<?php echo $val_c ?>_4_2').timepicker({
                          timeFormat: 'HH:mm',
                          interval: 30,
                          minTime: '8',
                          maxTime: '11:30pm',
                          defaultTime: '<?php echo $time2 ?>',
                          startTime: '8:00',
                          dynamic: false,
                          dropdown: true,
                          scrollbar: false
                        });
                      });
                    </script>
                    <input type="text" class="timepicker<?php echo $val_c ?>_4_1" name="ones_time4_1" value="<?php echo $time1 ?>" />
                    〜
                    <input type="text" class="timepicker<?php echo $val_c ?>_4_2" name="ones_time4_2" value="<?php echo $time2 ?>" />
                  </td>
                <?php } ?>


                <td class="t6">
                  <input type="text" class="s" name="re_max" value="<?php echo $val["reserve_limit"]; ?>">人
                </td>
                <td class="t7">
                  <input class="s" type="text" name="re_cnt" value="<?php echo $val["reserve_cnt"]; ?>" />人
                </td>
                <td class="t8">
                  <script>
                    <?php
                    $dtp = "dpicker_" . $dtp_c . "_2";
                    $dtp2 = "#" . $dtp;
                    $dtp_c++;
                    $year2 = mb_substr($val['deadline'], 0, 4);
                    $month2 = mb_substr($val['deadline'], 5, 2);
                    $day2 = mb_substr($val['deadline'], 8, 2);
                    ?>
                    $(function() {
                      $('<?php echo $dtp2 ?>').datepicker();
                    });
                  </script>
                  <input type='text' id='<?php echo $dtp ?>' value='<?php echo $year2 ?>年<?php echo $month2 ?>月<?php echo $day2 ?>日' name='date2' class='form_text_date' disabled />
                </td>
                <td class="t9">
                  <input type="checkbox" name="del_flg" value="0" <?php if ($val["delflg"] == 0) {
                                                                    echo ' checked="checked"';
                                                                  } ?> />
                </td>
                <td class="t10">
                  <a style="margin-bottom: 3px;"><input type="submit" value="修正" onclick="val_check(<?php echo $val['id']; ?>,0)" /></a>
                  <a><input type="submit" value="削除" onclick="val_check(<?php echo $val['id']; ?>,1)" /></a>
                </td>
                  </tr>
                </form>
              <?php   } ?>



            <?php   } ?>

          <?php   } ?>



    </div><!-- END #result -->
  </div><!-- END #main -->

  <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
</body>

</html>