<?php require_once(dirname(__FILE__)."/database_general.php");?>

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
<div class="input"><?php echo area_write($_SESSION["user_area"],'',$_SESSION["user_course"]); ?></div>
<h4>受講日</h4>
<div class="input">
  <strong>【学科教習】</strong><br />
  <?php

  $user_course = $_SESSION["user_course"];
  echo class_write('gakka',$_SESSION["user_gakka"]);
  if($user_course != "1_s")
    {
      echo "<br /><strong>【";
      if($user_course == "2_2"){echo "学科・実技教習";}else{echo "実技教習";}
      echo "】</strong></br >";
      echo class_write('jitsugi',$_SESSION["user_jitsugi"]);
    }

  ?>
</div>
<h4>お名前&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["name"]; ?></div>
<h4>ふりがな&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["kana"]; ?></div>
<h4>生年月日&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["birth_year"]."年&nbsp;".$_SESSION["birth_month"]."月&nbsp;".$_SESSION["birth_day"]."日"; ?></div>
<h4>年齢</h4>
<div class="input"><?php echo $_SESSION["age"]; ?>歳</div>
<h4>性別</h4>
<div class="input"><?php echo $_SESSION["sex"]; ?></div>
<h4>郵便番号&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["zip1"]."-".$_SESSION["zip2"]; ?></div>
<h4>ご住所&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["state"].$_SESSION["address1"].$_SESSION["address2"]; ?></div>
<h4>連絡先電話番号&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["tel1"]."-".$_SESSION["tel2"]."-".$_SESSION["tel3"]; ?></div>
<h4>メールアドレス&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["mail"]; ?></div>
<h4>現在所有する免許の種類&nbsp;必須</h4>
<div class="input"><?php echo $_SESSION["license"]; ?></div>
<h4>備考・その他お問い合わせ</h4>
<div class="input"><?php echo nl2br($_SESSION["comment"]); ?></div>
<div class="button01">
  <input type="button" value="修正する" onclick="location.href='./reserve.php'" class="new_button"/>
  <input type="button" value="申し込む" onclick="location.href='./reserve.php?p=complete'" class="nextbutton"/></div><!-- END .button -->
