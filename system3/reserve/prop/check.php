<?php require_once(dirname(__FILE__) . "/database_general.php"); ?>

<div id="schedule_progress">
  <div id="comment_box">
    <div id="comment">
      <strong>STEP 3/3</strong>
      <span>入力情報の確認</span>
    </div>
  </div>
  <progress id="progress_bar" value="99" max="100"></progress>
</div>

<h4>受講コース</h4>
<div class="input"><?php echo $course_text[$_SESSION["user_course"]]; ?></div>
<h4>受講会場</h4>
<div class="input"><?php echo area_write($_SESSION["user_area"], '', $_SESSION["user_course"]); ?></div>
<h4>受講日</h4>
<div class="input">
  <strong>【学科教習】</strong><br />
  <?php

  $user_course = $_SESSION["user_course"];
  echo class_write('gakka', $_SESSION["user_gakka"]);
  if ($user_course != "1_s") {
    echo "<br /><strong>【実技教習】</strong></br >";
    echo class_write('jitsugi', $_SESSION["user_jitsugi"]);
  }

  ?>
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
<h4>現在所有する免許の種類&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["license"]; ?></div>
<h4>セットコース&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["set_course"]; ?></div>

<?php
$set_price = "0";
$course_title = "none";

$price = array();
$course_name = array();
$send_price = 900;

$price['0'] = -900;
$course_name['0'] = 'エラー';


$price['1'] = 149000;
$course_name['1'] = "１級小型コース(" . $price['1'] . "円＋テキスト送料" . $send_price . ")";
$price['2'] = 120000;
$course_name['2'] = "２級小型コース(" . $price['2'] . "円＋テキスト送料" . $send_price . ")";
$price['tokushu'] = 70000;
$course_name['tokushu'] = "特殊小型(ジェット)コース(" . $price['tokushu'] . "円＋テキスト送料" . $send_price . ")";

$price['1plus'] = 198000;
$course_name['1plus'] = "１級＋特殊セットコース(" . $price['1plus'] . "円＋テキスト送料" . $send_price . ")";
$price['2plus'] = 170000;
$course_name['2plus'] = "２級＋特殊セットコース(" . $price['2plus'] . "円＋テキスト送料" . $send_price . ")";

$price['tokushu_mino'] = 76000;
$course_name['tokushu_mino'] = "特殊小型(ジェット)コース(美濃加茂会場)(" . $price['tokushu_mino'] . "円＋テキスト送料" . $send_price . ")";
$price['2_mino'] = 126000;
$course_name['2_mino'] = "２級小型コース(美濃加茂会場)(" . $price['2_mino'] . "円＋テキスト送料" . $send_price . ")";
$price['2plus_mino'] = 185000;
$course_name['2plus_mino'] = "２級＋特殊セットコース(美濃加茂会場)(" . $price['2plus_mino'] . "円＋テキスト送料" . $send_price . ")";

$price['2_nishiura'] = 120000;
$course_name['2_nishiura'] = "２級小型コース(西浦会場)(" . $price['2_nishiura'] . "円＋テキスト送料" . $send_price . ")";


$p_val = "99";
$_SESSION['set_price'] = 0;
$_SESSION['course_title'] = "銀行振込";


if ($_SESSION["payment"] == "クレジットカード") //カード払い
{
  $p_val = "0";

  if ($_SESSION["user_area"] != "2" && $_SESSION["user_area"] != "9") {
    //美濃加茂以外
    //免許なし
    if ($_SESSION['set_course'] == "お申し込みなし") {
      //セット・コースなし
      if ($user_course == "3_3" || $user_course == "3_2") {
        //特殊
        $p_val = "tokushu";
      } else if ($user_course == "2_3" || $user_course == "2_2") {
        //2級
        if ($user_course == "2_2" && $_SESSION["user_area"] == "4") {
          $p_val = "2_nishiura";
        } else {
          $p_val = "2";
        }
      }
    } else if ($_SESSION['set_course'] == "１級＋特殊セット") {
      //セットコース１級
      $p_val = "1plus";
    } else if ($_SESSION['set_course'] == "２級＋特殊セット") {
      //セットコース２級
      $p_val = "2plus";
    }
  } else {
    //美濃加茂
    //免許なし
    if ($_SESSION['set_course'] == "お申し込みなし") {
      //セット・コースなし
      if ($user_course == "3_3" || $user_course == "3_2") {
        //特殊
        $p_val = "tokushu_mino";
      } else if ($user_course == "2_3" || $user_course == "2_2") {
        //2級
        $p_val = "2_mino";
      } else if ($user_course == "1_s") {
        //1級ステップアップ
        $p_val = "1";
      }
    } else if ($_SESSION['set_course'] == "１級＋特殊セット") {
      //セットコース１級
      //$p_val = "1plus_mino";
    } else if ($_SESSION['set_course'] == "２級＋特殊セット") {
      //セットコース２級
      $p_val = "2plus_mino";
    }
  }

  $set_price = $price[$p_val];
  $course_title = $course_name[$p_val];

  $kei_price = $set_price + $send_price;

  $_SESSION['set_price'] = $kei_price;
  $_SESSION['course_title'] = $course_title;
}

if ($p_val != "0" && $p_val != "99") {
  echo '<h4>お支払い方法&nbsp;必須</h4>';
  echo '<div class="input">' . $_SESSION["payment"] . '<br /><span style="color: red;">※お申し込み後にカード決済画面へ続くボタンが表示されます。<br />必ずそちらから決済をおこなってください。</span></div>';
  echo '<h4>お支払い金額</h4>';
  echo '<div class="input">' . $course_title . '<br /><strong>総計：' . number_format($kei_price) . '円</strong></div>';
} else if ($p_val == "0") {
  $_SESSION["payment"] = "銀行振込";
  echo '<h4>お支払い方法&nbsp;必須</h4>';
  echo '<div class="input">' . $_SESSION["payment"] . '<br />※こちらのコースは銀行振込のみ対応しております。</div>';
} else {
  echo '<h4>お支払い方法&nbsp;必須</h4>';
  echo '<div class="input">' . $_SESSION["payment"] . '</div>';
}

?>

<h4>備考・その他お問い合わせ</h4>
<div class="input"><?php echo nl2br($_SESSION["comment"]); ?></div>

<div class="button01">
  <input type="button" value="修正する" onclick="location.href='./reserve.php'" class="new_button" />
  <input type="button" value="申し込む" onclick="location.href='./reserve.php?p=complete'" class="nextbutton" />
</div><!-- END .button -->