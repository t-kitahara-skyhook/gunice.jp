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
    $pdo->query("set names utf8");
    //$sql = 'select * from coursetbl where delflg = 0 and deadline >= CURDATE() and reserve_limit-reserve_cnt >= 1';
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


  if ($checkflg == 0) {
    $kaiko_src = "<h4>現在このコースの開講予定はありません。</h4><br />受講希望の方は、お電話にてお問い合わせください。<br />TEL. 090-7432-4607：担当杉浦<br /><br /><script>cb_op('" . $x . "');</script>";
    return $kaiko_src;
  } else if ($checkflg == 1) {
    //開講予定あり

    $kaiko_area = array_unique($kaiko_area);
    $kaiko_area = array_values($kaiko_area);

    $kaiko_src = "<table><tr><th colspan=3>会場を1つ選択してください。</th></tr>";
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
            $kaiko_src .= "<td class='cb_tbl_th' rowspan='2'><a href='?area=" . $area_row["id"] . "&course=" . $x . "'><input type='button' value='" . $area_row["name"] . "会場'></a>";
            //シーズンオフ価格
            if ((($x === "2_2" || $x === "2_3") && ($area_row["id"] == 8 || $area_row["id"] == 4 || $area_row["id"] == 6)) || (($x === "3_2" || $x === "3_3") && ($area_row["id"] == 0))) {
              //$kaiko_src .="<br/><small style='color: red'>シーズンオフ特別価格適応</small>";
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
    $kaiko_src .= "</table>";
    return $kaiko_src;
  }
}
?>

<!-- プログレス -->
<div id="schedule_progress" style="display: none;">
  <div id="comment_box">
    <div id="comment">
      <strong>STEP 1/5</strong>
      <span>受講コースの選択</span>
    </div>
  </div>
  <progress id="progress_bar" value="0" max="100"></progress>
</div>

<!-- 差し替え範囲 -->
<div id="step1_contents">
  <h4>STEP1:受講コースの選択</h4>
  <p class="main_text">下記より受講するコースを<span>1つ</span>選択してください。</p>

  <h5>1級小型船舶</h5>
  <ul class="cb_ul">
    <li class="1_s">
      <div class="cb_div">
        <img src="image/course_banner_1.png" />
        <strong>1級</strong><span>ステップアップコース</span>
      </div>
      <div class="cb_contents" id="1_scontents">
        <?php echo kaiko_check('1_s'); ?>
      </div>
    </li>
  </ul>
  <span class='c_attention'>１級の受講をご検討の方は、お手数ですがお電話にてお問い合わせください。</span><br />
  <span class='bl_tel'>TEL. 090-7432-4607：担当杉浦</span>

  <h5>2級小型船舶</h5>
  <ul>
    <li class="2_2">
      <div class="cb_div" id="cb_2">
        <img src="image/course_banner_2.png" />
        <strong>2級</strong><span>学科2日　実技１日<br />３日間コース</span>
      </div>
      <div class="cb_contents" id="2_2contents">
        <?php echo kaiko_check('2_2'); ?>
      </div>
    </li>
    <li class="2_3">
      <div class="cb_div" id="cb_2">
        <img src="image/course_banner_2.png" />
        <strong>2級</strong><span>【夜間】学科3日　実技１日<br />４日間コース</span>
      </div>
      <div class="cb_contents" id="2_3contents">
        <?php echo kaiko_check('2_3'); ?>
      </div>
      <span style="color: red; text-align: center;">※4日間コースの講習総時間は３日間コースと同じです。学科講習が夜間のみで修了します。</span>
    </li>
  </ul>

  <h5>特殊小型船舶</h5>
  <ul>
    <li class="3_2">
      <div class="cb_div" id="cb_3">
        <img src="image/course_banner_3.png" />
        <strong>特殊</strong><span>学科１日　実技１日<br />2日間コース</span>
      </div></a>
      <div class="cb_contents" id="3_2contents">
        <?php echo kaiko_check('3_2'); ?>
      </div>
    </li>
    <li class="3_3">
      <div class="cb_div" id="cb_3">
        <img src="image/course_banner_3.png" />
        <strong>特殊</strong><span>学科２日　実技１日<br />3日間コース</span>
      </div></a>
      <div class="cb_contents" id="3_3contents">
        <?php echo kaiko_check('3_3'); ?>
      </div>
      <span style="color: red;  text-align: center;"> ※3日間コースの講習総時間は２日間コースと同じです。学科講習が夜間のみで修了します。</span>
    </li>
  </ul>

  <!--
  <h5>２級＋特殊　セットコース</h5>
  ２級と小型特殊のお得なセットコースをご希望の方で、クレジットカード決済をご利用の方は下記をクリックしていただき
  決済を行ってください。その後、担当者より日程のご連絡をさせていただきます。(事前に日程のご相談を頂いても結構です。)<br />
  <strong>
  お問い合わせ：お電話052-381-9762 / 携帯090-7432-4607<br /><br />
  </strong>
-->


</div>

<div id="step2_contents"></div>

</br>

<div id="schedule_buttonarea">
  <input type="button" value="最初からやりなおす" onclick="location.href=''" id="backbutton">
  <span id="nextbuttonarea"><input type="button" value="次へ" onclick="location.href='';" id="nextbutton"></span>
</div>
<!-- END #schedule -->