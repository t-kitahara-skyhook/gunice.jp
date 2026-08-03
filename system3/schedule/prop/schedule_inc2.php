<?php if ($checkflg_course == 1 && $checkflg_area == 1) : ?>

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
    <div class="selected_course">
      <span>選択したコース</span> <?php echo $course_array[htmlspecialchars($_GET['course'])]; ?>
      <span>選択した会場</span> <?php echo $area_name_test; ?>会場
    </div>
  </div>
  <?php if ($area_name_test === "岐阜県美濃加茂") {
    echo "<strong>教習料金について</strong>※こちらの会場で受講されるお客様は教習料金が少々高くなりますので、何卒ご理解のほどよろしくお願いいたします。詳細は<a href='http://gunice.jp/minokamo.php'>「岐阜県美濃加茂会場について」</a>をご確認ください。<br /><br />";
  } ?>

  <div id="step2_contents" style="display:none"></div>

  </br>
  <form name="fom" method="post" action="reserve.php?p=start">
    <input type="hidden" name="user_course" value="<?php echo htmlspecialchars($_GET["course"]); ?>">
    <input type="hidden" name="user_area" value="<?php echo htmlspecialchars($_GET["area"]); ?>">
    <input type="hidden" name="user_gakka" value="">
    <input type="hidden" name="user_jitsugi" value="">
    <input type="hidden" name="user_tsukakka" value="">
    <input type="hidden" name="post_flg" value="">
    <div id="schedule_buttonarea">
      <input type="button" value="最初からやりなおす" onclick="location.href='?'" id="backbutton">
      <span id="nextbuttonarea" style="display:none"><input type="button" value="次へ" onclick="location.href='';" id="nextbutton"></span>
    </div>
  </form>

  <div class="modal">
    <span></span>
  </div>
  <!-- END #schedule -->

<?php else : ?>
  <h4>エラーが検出されました。最初からやりなおしてください。</h4>
<?php endif; ?>