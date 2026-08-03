/* =========================================================
   日程選択（一覧型リストUI）
   - 学科と実技は順序関係なし（どちらを先に選んでもよい）
   - 2級：学科は昼(2_2)・夜(2_3)をまとめた学科プール(g_*)から必要日数を選択
       2_2 → 学科2日 + 実技1日 / 2_3 → 学科3日 + 実技1日
   - 特殊：自コースの学科(type=1)から必要日数 + 実技1日
       3_2 → 学科1日 / 3_3 → 学科2日
   - 1級：従来のパッケージ選択（step1_s_select）
   ========================================================= */

var selGakka = [];   // 選択した学科ID（順不同）
var selJitsugi = "";   // 選択した実技ID
var gakkaLimit = 1;
var jitsugiLimit = 1;


/* ====== 共通ユーティリティ ====== */
function pagetop() {
  $(function () { $('html,body').animate({ scrollTop: $("#schedule_progress").offset().top }, 10, 'swing'); });
}
function button_scroll() {
  $(function () { $('html,body').animate({ scrollTop: $("#nextbuttonarea").offset().top - 250 }, 500, 'swing'); });
}
function f_scroll(x) {
  $(function () { if ($(x).length) { $('html,body').animate({ scrollTop: $(x).offset().top - 25 }, 500, 'swing'); } });
}


/* ====== 初期化 ====== */
$(document).ready(function () {
  step2();
});

function step2() {
  $(function () {
    $("#progress_bar").val("30");
    $("#comment").html("<strong>STEP1/3</strong><span>教習日程の選択</span>");
    $("#backbutton").css("display", "inline-block");
    $("#schedule_progress").css("display", "block");
  });

  if (user_course === "1_s") {
    show1kyuUI();    // 1級：パッケージ選択
  } else {
    showListUI();    // 2級・特殊：学科／実技の一覧選択
  }
}


/* ====== コース別の学科必要日数 ====== */
function gakkaLimitFor(c) {
  if (c === "2_3") return 3;   // 学科3日（4日間コース）
  if (c === "2_2") return 2;   // 学科2日（3日間コース）
  if (c === "3_3") return 2;   // 特殊 学科2
  return 1;                    // 3_2 特殊 学科1
}

// 開始時刻から昼/夜を判定
function dayNightLabel(time) {
  var hh = parseInt((time || "").split("〜")[0], 10);
  return (hh >= 17) ? "夜" : "昼";
}

// 昼/夜タグHTML
function dnTagHtml(dn) {
  if (dn === "夜") { return "<span class='dn-tag dn-night'>夜</span>"; }
  if (dn === "昼") { return "<span class='dn-tag dn-day'>昼</span>"; }
  return "";
}

// 一覧UIのスタイル
function listStyleBlock() {
  return "<style>" +
    "#step2_contents tr.selected-row td{background-color:#fff3cd !important;}" +
    "#step2_contents input.sel_btn{width:5em;box-sizing:border-box;font-weight:bold;border:1px solid #ccc;}" +
    "#step2_contents input.sel_btn.on{background:#ff9800;color:#fff;border-color:#ef8c00;}" +
    ".dn-tag{display:inline-block;font-size:0.8em;font-weight:bold;color:#fff;border-radius:4px;padding:2px 8px !important;margin-right:6px;line-height:1.4;}" +
    ".dn-day{background:#f5a623;}" +
    ".dn-night{background:#3f51b5;}" +
    ".sub_text{font-size:0.9em;color:#555;margin:4px 0 10px;}" +
    "</style>";
}

// 行の選択状態を反映（kind: 'g' 学科 / 'j' 実技）
function setRowSelected(kind, id, on) {
  var $row = $("#tr" + kind + id);
  var $btn = $("#" + kind + "btn" + id);
  if (on) {
    $row.addClass("selected-row");
    $btn.addClass("on").val("選択中");
  } else {
    $row.removeClass("selected-row");
    $btn.removeClass("on").val("選択");
  }
}


/* ====== 2級・特殊：一覧UI ====== */
function showListUI() {
  gakkaLimit = gakkaLimitFor(user_course);
  selGakka = [];
  selJitsugi = "";
  var is2kyu = (user_course === "2_2" || user_course === "2_3");

  /* --- 学科プールの行データ --- */
  var gakkaRows = [];
  if (is2kyu) {
    // g_* は会場で絞り込み済み。2_3（夜間コース）は夜帯のみ表示
    var nightOnly = (user_course === "2_3");
    for (var i = 0; i < g_date.length; i++) {
      var dn = dayNightLabel(g_time[i]);
      if (nightOnly && dn !== "夜") { continue; }
      gakkaRows.push({ id: g_id[i], date: g_date[i], time: g_time[i], states: g_states[i], dn: dn });
    }
  } else {
    // 特殊：自コースの学科(type=1)
    for (var i = 0; i < c_date.length; i++) {
      if (c_course[i] == user_course && c_area[i] == user_area && c_type[i] == 1) {
        gakkaRows.push({ id: c_id[i], date: c_date[i], time: c_time[i], states: c_states[i], dn: "" });
      }
    }
  }

  /* --- 学科テーブル --- */
  var src = "<h4 id='step2'>「学科教習」の日程選択</h4>";
  src += "<p class='main_text' id='gakka_att'>下記から<span>学科教習を" + gakkaLimit + "日</span>選択してください。</p>";
  if (is2kyu) {
    if (user_course === "2_3") {
      src += "<p class='sub_text'>" + dnTagHtml("夜") + "夜の部（夜間）の開催日から選択してください。</p>";
    } else {
      src += "<p class='sub_text'>" + dnTagHtml("昼") + "昼の部・" + dnTagHtml("夜") + "夜の部のどちらの開催日も選べます。</p>";
    }
  }

  if (gakkaRows.length > 0) {
    src += "<h5>" + areas[user_area] + "学科会場</h5>";
    src += areas_gakka_name[user_area] + "会場(" + areas_gakka_address[user_area] + ")";
    src += "&nbsp;&nbsp;<a href='access.php#" + areas_slag[user_area] + "' target='_blank'>▶会場地図</a>";
    src += "<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>";
    for (var r = 0; r < gakkaRows.length; r++) {
      var g = gakkaRows[r];
      var timeCell = dnTagHtml(g.dn) + g.time;
      src += "<tr id='trg" + g.id + "'><td>" + g.date + "</td><td>" + timeCell + "</td><td class='center'>" + g.states + "</td><td class='center'>";
      src += "<input type='button' class='sel_btn' id='gbtn" + g.id + "' onclick='toggleGakka(" + g.id + ")' value='選択'";
      if (g.states == "×") { src += " disabled "; }
      src += "></td></tr>";
    }
    src += "</table>";
  } else {
    src += "<strong>申し訳ありません。この会場での学科教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";
  }

  /* --- 実技プールの行データ（c_* type=2） --- */
  var jitsugiRows = [];
  for (var i = 0; i < c_date.length; i++) {
    if (c_course[i] == user_course && c_area[i] == user_area && c_type[i] == 2) {
      jitsugiRows.push({ id: c_id[i], date: c_date[i], time: c_time[i], states: c_states[i] });
    }
  }

  /* --- 実技テーブル --- */
  var srcJ = "<h4 id='step3'>「実技教習」の日程選択</h4>";
  srcJ += "<p class='main_text' id='jitsugi_att'>下記から<span>実技教習を1日</span>選択してください。</p>";
  if (is2kyu) {
    srcJ += "<p class='sub_text'>実技は半日（4時間）です。午前・午後のどちらになるかはお申込み後に担当者と調整いたします。</p>";
  }

  if (jitsugiRows.length > 0) {
    srcJ += "<h5>" + areas[user_area] + "実技会場</h5>";
    srcJ += areas_jitsugi_name[user_area] + "会場(" + areas_jitsugi_address[user_area] + ")";
    srcJ += "&nbsp;&nbsp;<a href='access.php#" + areas_slag[user_area] + "' target='_blank'>▶会場地図</a>";
    srcJ += "<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>";
    for (var r = 0; r < jitsugiRows.length; r++) {
      var j = jitsugiRows[r];
      // 2級の実技は時間を後日調整（午前・午後）、特殊は実時間を表示
      var jTime = is2kyu ? "午前・午後（後日調整）" : j.time;
      srcJ += "<tr id='trj" + j.id + "'><td>" + j.date + "</td><td>" + jTime + "</td><td class='center'>" + j.states + "</td><td class='center'>";
      srcJ += "<input type='button' class='sel_btn' id='jbtn" + j.id + "' onclick='toggleJitsugi(" + j.id + ")' value='選択'";
      if (j.states == "×") { srcJ += " disabled "; }
      srcJ += "></td></tr>";
    }
    srcJ += "</table>";
  } else {
    srcJ += "<strong>申し訳ありません。この会場での実技教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";
  }

  $(function () {
    $("#step2_contents").html(listStyleBlock() + src + srcJ).show();
    restoreListSelection();   // 「日付選択に戻る」で戻った場合の復元
    updateGakkaMsg();
    updateJitsugiMsg();
    updateNext();
  });
}


/* ====== 選択ハンドラ ====== */
function toggleGakka(id) {
  id = String(id);
  var idx = selGakka.indexOf(id);
  if (idx >= 0) {
    selGakka.splice(idx, 1);
    setRowSelected("g", id, false);
  } else {
    if (selGakka.length >= gakkaLimit) {
      alert("学科教習は" + gakkaLimit + "日まで選択できます。選択を解除してから選び直してください。");
      return;
    }
    selGakka.push(id);
    setRowSelected("g", id, true);
  }
  updateGakkaMsg();
  updateNext();
  // 学科が必要日数そろったら実技へスクロール
  if (selGakka.length === gakkaLimit) { f_scroll("#step3"); }
}

function toggleJitsugi(id) {
  id = String(id);
  if (selJitsugi === id) {
    selJitsugi = "";
    setRowSelected("j", id, false);
  } else {
    if (selJitsugi) { setRowSelected("j", selJitsugi, false); }
    selJitsugi = id;
    setRowSelected("j", id, true);
  }
  updateJitsugiMsg();
  updateNext();
}

function updateGakkaMsg() {
  var remain = gakkaLimit - selGakka.length;
  if (remain > 0) {
    $("#gakka_att").html("下記から<span>学科教習を" + remain + "日</span>選択してください。");
  } else {
    $("#gakka_att").html("学科教習の選択は完了しています。");
  }
}

function updateJitsugiMsg() {
  if (selJitsugi) {
    $("#jitsugi_att").html("実技教習の選択は完了しています。");
  } else {
    $("#jitsugi_att").html("下記から<span>実技教習を1日</span>選択してください。");
  }
}

function updateNext() {
  if (selGakka.length === gakkaLimit && selJitsugi !== "") {
    $("#nextbuttonarea").html("<input type='button' value='受講者情報の入力へ' onclick='step4()' id='nextbutton'>");
    $("#nextbuttonarea").show();
    button_scroll();
  } else {
    $("#nextbuttonarea").hide();
  }
}


/* ====== 「日付選択に戻る」で戻った場合の復元 ====== */
function restoreListSelection() {
  var pg = (typeof preselect_gakka !== "undefined") ? preselect_gakka : "";
  var pj = (typeof preselect_jitsugi !== "undefined") ? preselect_jitsugi : "";
  var pt = (typeof preselect_tsukakka !== "undefined") ? preselect_tsukakka : "";

  // 学科：pg（＋旧データの pt）を学科選択として復元
  var ids = [];
  if (pg) { ids = ids.concat(pg.split("<>")); }
  if (pt) { ids = ids.concat(pt.split("<>")); }
  for (var k = 0; k < ids.length; k++) {
    var id = String(ids[k]);
    if (!id) { continue; }
    if ($("#trg" + id).length && selGakka.indexOf(id) < 0 && selGakka.length < gakkaLimit) {
      selGakka.push(id);
      setRowSelected("g", id, true);
    }
  }
  // 実技
  if (pj) {
    var jid = String(pj);
    if ($("#trj" + jid).length) {
      selJitsugi = jid;
      setRowSelected("j", jid, true);
    }
  }
}


/* ====== 送信 ====== */
function step4() {
  if (user_course === "1_s") { return; } // 1級は step1_s_select で送信

  if (selGakka.length !== gakkaLimit) {
    alert("学科教習を" + gakkaLimit + "日選択してください。");
    return;
  }
  if (!selJitsugi) {
    alert("実技教習を選択してください。");
    return;
  }
  document.fom.user_gakka.value = selGakka.join("<>");
  document.fom.user_jitsugi.value = selJitsugi;
  document.fom.user_tsukakka.value = "";
  document.fom.post_flg.value = "start";
  document.fom.submit();
}


/* ====== 1級：パッケージ選択UI ====== */
function show1kyuUI() {
  var source = "<h4 id='step2'>「学科教習」の日程選択</h4><p class='main_text' id='gakka_att'>下記から学科教習の日程を選択してください。";

  var rows = "";
  for (var i = 0; i < c_date.length; i++) {
    if (c_course[i] == user_course && c_area[i] == user_area && c_type[i] == 1) {
      var v_rowspan = 4;
      if (!c_time4[i]) { v_rowspan = 3; }
      if (!c_time3[i]) { v_rowspan = 2; }
      if (!c_time2[i]) { v_rowspan = 1; }
      rows += "<tr id='tr" + c_id[i] + "'><td>" + c_date[i] + "</td><td>" + c_time[i] + "</td><td class='center' rowspan='" + v_rowspan + "'>" + c_states[i] + "</td><td class='center' rowspan='" + v_rowspan + "'><input type='button' onclick='step1_s_select(" + c_id[i] + ")' value='選択'";
      if (c_states[i] == "×") { rows += " disabled=disabled"; }
      rows += "></td></tr>";
      rows += "<tr><td>" + c_date2[i] + "</td><td>" + c_time2[i] + "</td></tr>";
      if (c_time3[i]) { rows += "<tr><td>" + c_date3[i] + "</td><td>" + c_time3[i] + "</td></tr>"; }
      if (c_time4[i]) { rows += "<tr><td>" + c_date4[i] + "</td><td>" + c_time4[i] + "</td></tr>"; }
    }
  }

  if (rows != "") {
    source += "<h5>" + areas[user_area] + "学科会場</h5>";
    source += areas_gakka_name[user_area] + "会場(" + areas_gakka_address[user_area] + ")";
    source += "&nbsp;&nbsp;<a href='access.php#" + areas_slag[user_area] + "' target='_blank'>▶会場地図</a>";
    source += "<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>" + rows + "</table>";
  } else {
    source = "<strong>申し訳ありません。この会場での学科教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";
  }

  $(function () { $("#step2_contents").html(source).show(); });
}

function step1_s_select(x) {
  document.fom.user_gakka.value = x;
  document.fom.user_tsukakka.value = "";
  document.fom.post_flg.value = "start";
  document.fom.submit();
}
