<?php
$kaiko_area = array();
function kaiko_check($x)
{
  require(dirname(__FILE__) . "/../../connect_db.php");
  $cc = 0;
  $checkflg = 0;
  try {
    //データーベースに接続
    $pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_PERSISTENT => true));
    //$sql = 'select * from coursetbl where delflg = 0 and deadline >= CURDATE() and reserve_limit-reserve_cnt >= 1';
    //$sql = 'select * from coursetbl where delflg = 0 and deadline >= dateadd(day,-3,getdate()) and reserve_limit-reserve_cnt >= 1';
    $sql = 'select * from coursetbl where delflg = 0 and date >= DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY) and reserve_limit-reserve_cnt >= 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array());
    foreach ($stmt as $row) {
      $cc++;
      if ($x === $row["course"]) {
        $kaiko_area[] = $row["place"];
        $checkflg = 1;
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

  $kaiko_src = "";
  if ($checkflg == 0) {
    $kaiko_src = "<tr><td>現在このコースの開講予定はありません。<br />受講希望の方は、お電話にてお問い合わせください。<br />TEL. 090-7432-4607：担当杉浦<br /><br /></td></tr>";
    return $kaiko_src;
  } else if ($checkflg == 1) {
    //開講予定あり

    $kaiko_area = array_unique($kaiko_area);
    $kaiko_area = array_values($kaiko_area);
    for ($i = 0; $i < count($kaiko_area); $i++) {
      try {
        //データーベースに接続
        $pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_PERSISTENT => true));
        $sql = 'select * from areatbl';
        $area_stmt = $pdo->prepare($sql);
        $area_stmt->execute(array());

        foreach ($area_stmt as $area_row) {
          if ($area_row["id"] == $kaiko_area[$i]) {
            $kaiko_src .= "<tr>";
            $kaiko_src .= "<td class='cb_tbl_th' rowspan='2'><a href='schedule.php?area=" . $area_row["id"] . "&course=" . $x . "'><input type='button' value='" . $area_row["name"] . "会場'></a>";
            $today = date("Y/m/d");
            $start_day = "2018/12/01";
            $end_day = "2019/04/01";
            if ($start_day <= $today && $today < $end_day) {
              if ((($x === "2_2" || $x === "2_3") && ($area_row["id"] == 8 || $area_row["id"] == 4 || $area_row["id"] == 6)) || (($x === "3_2" || $x === "3_3") && ($area_row["id"] == 0))) {
                //$kaiko_src .="<br/><small style='color: red'>シーズンオフ特別価格適応</small>";
              }
            }
            $kaiko_src .= "</td>";
            $kaiko_src .= "<td class='cb_tbl_tr_th'>学科会場</td>";
            $kaiko_src .= "<td class='cb_tbl_tr_tb'><strong>" . $area_row["gakka_name"] . "会場</strong>&nbsp;&nbsp;" . $area_row["gakka_address"] . "<a href='access.php#" . $area_row["slag"] . "' target='_blank'>▶︎地図</a></td></tr>";
            $kaiko_src .= "<tr>";
            if ($x !== "1_s") {
              if ($x === "2_2" || $x === "2_3") {
                $kaiko_src .= "<td class='cb_tbl_tr_th'>実技・学科会場</td>";
              } else {
                $kaiko_src .= "<td class='cb_tbl_tr_th'>実技会場</td>";
              }
              $kaiko_src .= "<td class='cb_tbl_tr_tb'><strong>" . $area_row["jitsugi_name"] . "会場</strong>&nbsp;&nbsp;" . $area_row["jitsugi_address"] . "<a href='access.php#" . $area_row["slag"] . "' target='_blank'>▶︎地図</a></td>";
              $kaiko_src .= "</tr>";
            }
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
    //$kaiko_src .="</table>";
    return $kaiko_src;
  }
}
?>

<!-- END #schedule -->