user_jitsugi_class1="";
user_gakka_class1="";
user_gakka_class2="";
user_gakka_class3="";
course_no=new Array("1_s","2_2","2_3","3_2","3_3");

function pagetop(){
$(function(){
    var target = $("#schedule_progress");
    var targetY = target.offset().top;
    $('html,body').animate({scrollTop: targetY}, 10, 'swing');
});
}

function button_scroll(){
$(function(){
    var target = $("#nextbuttonarea");
    var targetY = target.offset().top-250;
    $('html,body').animate({scrollTop: targetY}, 500, 'swing');
});
}

function f_scroll(x){
$(function(){
    var target = $(x);
    var targetY = target.offset().top-25;
    $('html,body').animate({scrollTop: targetY}, 500, 'swing');
});
}

$(document).ready(function () {

  // tdタグのbackground-colorを無効にする
  //$("td").css('background-color', 'transparent');
  $("#step2_contents").hide();
  step2();
});


function step2(){

  $(function(){
      $("#progress_bar").val("30");
      $("#comment").html("<strong>STEP1/3</strong><span>教習日程の選択</span>");
      $("#backbutton").css("display","inline-block");
      $("#schedule_progress").css("display","block");
  });


//開講予定を会場ごとに描写
  var source="<h4 id='step2'>「学科教習」の日程選択</h4><p class='main_text' id='gakka_att'>下記から<span>学科教習を";
  if(user_course=="2_2"){source+="1";}
  if(user_course=="2_3"){source+="2";}
  if(user_course=="3_2"){source+="1";}
  if(user_course=="3_3"){source+="2";}
  source+="日</span>選択してください。<br /><br />";

if(user_course=="2_3"){source+="<span>2級3日間コースを受講される方は、必ず実技・学科教習の前に学科教習2日間を受講ください。</span>";}
if(user_course=="1_s"){source="<h4 id='step2'>「学科教習」の日程選択</h4><p class='main_text' id='gakka_att'>下記から学科教習の日程を選択してください。";}

      var source2="";
      var t=0;
      for(var i=0; i<=c_date.length; i++){
        t++;
          if(c_course[i] == user_course && c_area[i]== user_area && c_type[i] == 1)
            {

              if(user_course != "1_s")
                {
                  source2+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'>"+c_states[i]+"</td><td class='center'>";
                  source2+="<input type='button' id='gakka"+c_id[i]+"'onclick='step2_select("+c_id[i]+")' value='選択'";
                   if(c_states[i] == "×"){source2+=" disabled ";}
                  source2+="></td></tr>";
                }else{
                  v_rowspan=4;
                  if(!c_time4[i]){v_rowspan=3;}
                  if(!c_time3[i]){v_rowspan=2;}
                  if(!c_time2[i]){v_rowspan=1;}

                  source2+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'rowspan='"+v_rowspan+"'>"+c_states[i]+"</td><td class='center' rowspan='"+v_rowspan+"'><input type='button' id='gakka"+c_id[i]+"'onclick='step1_s_select("+c_id[i]+")' value='選択'";
                   if(c_states[i] == "×"){source2+="disabled=disabled";}
                  source2+="></td></tr>";
                  source2+="<tr><td>"+c_date2[i]+"</td><td>"+c_time2[i]+"</td></tr>";
                  if(c_time3[i]){source2+="<tr><td>"+c_date3[i]+"</td><td>"+c_time3[i]+"</td></tr>";}
                  if(c_time4[i]){source2+="<tr><td>"+c_date4[i]+"</td><td>"+c_time4[i]+"</td></tr>";}

                }

            }
      }

      if(source2!="")
      {
        source+="<h5>"+areas[user_area]+"学科会場</h5>";
        source+=areas_gakka_name[user_area]+"会場("+areas_gakka_address[user_area]+")";
        source+="&nbsp;&nbsp;<a href='access.php#"+areas_slag[user_area]+"' target='_blank'>▶会場地図</a>";
        source=source+"<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>"+source2+"</table>";
      }else {
        source="<strong>申し訳ありません。この会場での学科教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";
      }

    $(function(){
        $("#step2_contents").html(source);
        $("#step2_contents").show("slow");
        });


  //実技教習検索
  source_j="";
  if(user_course == "2_2" || user_course == "2_3")
  {source_j="<h4 id='step3'>「実技・学科教習」の日程選択</h4><p class='main_text' id='jitsugi_att'>下記から<span>実技・学科教習を1日</span>選択してください。</p>";
  }else{
  source_j="<h4 id='step3'>「実技教習」の日程選択</h4><p class='main_text' id='jitsugi_att'>下記から<span>実技教習を1日</span>選択してください。</p>";
  }

  var source3="";
  for(var i=0; i<c_date.length; i++){
      if(c_course[i] == user_course && c_area[i]== user_area && c_type[i] == 2)
        {
          source3+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'>"+c_states[i]+"</td><td class='center'><input type='button' id='jitsugi"+c_id[i]+"'onclick='step3_select("+c_id[i]+")' value='選択'";
            if(c_states[i] == "×"){source3+=" disabled ";}
          source3+="></td></tr>";
        }
  }
  if(source3!="")
  {
    source_j+="<h5>"+areas[user_area]+"実技会場</h5>";
    source_j+=areas_jitsugi_name[user_area]+"会場("+areas_jitsugi_address[user_area]+")";
    source_j+="&nbsp;&nbsp;<a href='access.php#"+areas_slag[user_area]+"' target='_blank'>▶会場地図</a>";
    source_j=source_j+"<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>"+source3+"</table>";
  }else{
    if(user_course == "2_2" || user_course == "2_3"){
    source_j="<strong>申し訳ありません。この会場での実技・学科教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";}
    if(user_course != "1_s"){
      source_j="<strong>申し訳ありません。この会場での実技教習の開講はありません。</strong>ページを戻り、会場選択をやり直してください。<br />";}
  }

 　if(user_course == "1_s"){source_j="";}

  $(function(){
    $("#step2_contents").append(source_j);
    $("#step2_contents").slideDown("slow");
    });
    //pagetop();

    $(window).load(function () {
      var targetY = $('#schedule_progress').offset().top;
      $('body').animate({scrollTop: targetY }, 5000, 'swing');
      console.log(targetY+"JS内");
    });
}


user_gakka_class1="";
user_gakka_class2="";
user_gakka_class3="";
user_gakka_count=0;
user_gakka_limit=0;

if(user_course=="1_s"){user_gakka_limit=2;}
if(user_course=="2_2"){user_gakka_limit=1;}
if(user_course=="2_3"){user_gakka_limit=2;}
if(user_course=="3_2"){user_gakka_limit=1;}
if(user_course=="3_3"){user_gakka_limit=2;}

function step2_select(x){

  if(x==""){return;}
  if(user_gakka_class1 == x)
    {
      user_gakka_class1="";
      user_gakka_count=user_gakka_count-1;
      var trname="#tr"+x;
      $(function(){
      $("td").css('background-color', 'transparent');
      $(trname).css('background-color','#ffffff');});
      $(function(){$("#nextbuttonarea").hide();});
      att_change('gakka');
      return;
    }
  if(user_gakka_class2 == x)
    {
      user_gakka_class2="";
      user_gakka_count=user_gakka_count-1;
      var trname="#tr"+x;
      $(function(){
      $("td").css('background-color', 'transparent');
      $(trname).css('background-color','#ffffff');});
      $(function(){$("#nextbuttonarea").hide();});
      att_change('gakka');
      return;
    }
  if(user_gakka_class3 == x)
    {
      user_gakka_class3="";
      user_gakka_count=user_gakka_count-1;
      var trname="#tr"+x;
      $(function(){
      $("td").css('background-color', 'transparent');
      $(trname).css('background-color','#ffffff');});
      $(function(){$("#nextbuttonarea").hide();});
      att_change('gakka');
      return;
    }


  if(user_gakka_count == user_gakka_limit)
    {
          alert("選択された日数が、上限に達しています。");
          att_change('gakka');
          return;

    }else{
      user_gakka_count++;
      if(user_gakka_class1 == "")
      {
            user_gakka_class1=x;
            var trname="#tr"+x;
            $(function(){
              $("td").css('background-color', 'transparent');
              $(trname).css('background-color','#ffba00');});
      }else if(user_gakka_class2 ==""){
            user_gakka_class2=x;
            var trname="#tr"+x;
            $(function(){
              $("td").css('background-color', 'transparent');
              $(trname).css('background-color','#ffba00');});
      }else if(user_gakka_class3 ==""){
            user_gakka_class3=x;
            var trname="#tr"+x;
            $(function(){
              $("td").css('background-color', 'transparent');
              $(trname).css('background-color','#ffba00');});
  }
    if(user_gakka_count == user_gakka_limit)
      {
        f_scroll('#step3');
        limit_check();
      }

  }
  att_change('gakka');

}


user_jitsugi_class1="";
user_jitsugi_limit=1;
user_jitsugi_count=0;

function step3_select(x){

  if(x==""){return;}
  if(user_jitsugi_class1 == x)
    {
      user_jitsugi_class1="";
      user_jitsugi_count=user_jitsugi_count-1;
      var trname="#tr"+x;
      $(function(){
      $("td").css('background-color', 'transparent');
      $(trname).css('background-color','#ffffff');});
      $(function(){$("#nextbuttonarea").hide();});
      att_change('jitsugi');
      return;
    }


  if(user_jitsugi_count == user_jitsugi_limit)
    {
          alert("選択された日数が上限に達しています。");
          att_change('jitsugi');
          return;

    }else{
      user_jitsugi_count++;
      if(user_jitsugi_class1 == "")
      {
            user_jitsugi_class1=x;
            var trname="#tr"+x;
            $(function(){
              $("td").css('background-color', 'transparent');
              $(trname).css('background-color','#ffba00');});
      }
    }
    if(user_jitsugi_count == user_jitsugi_limit)
      {
        limit_check();
      }

   att_change('jitsugi');
  }


  function att_change(type)
    {
      if(type == "gakka")
      {
          var count=user_gakka_limit-user_gakka_count;
          if(count != 0){
            $(function(){$("#gakka_att").html('下記から<span>学科教習を'+count+'日</span>選択してください');});
          }else{
            $(function(){$("#gakka_att").html('学科教習の選択は完了しています。');});
          }

      }else if(type == "jitsugi"){

        var count=user_jitsugi_limit-user_jitsugi_count;
        var jitsugi_name="実技教習";
        if(user_course=="2_2" || user_course=="2_3"){jitsugi_name="実技・学科教習";}

        if(count != 0){
          $(function(){$("#jitsugi_att").html('下記から<span>'+jitsugi_name+'を'+count+'日</span>選択してください');});
        }else{
          $(function(){$("#jitsugi_att").html(jitsugi_name+'の選択は完了しています。');});
        }
      }
    }

function limit_check()
  {
    if(user_gakka_count == user_gakka_limit && user_jitsugi_count == user_jitsugi_limit)
    {

      if(user_course == "2_3")
        {
          for(i=0;i<c_id.length;i++)
              {
                if(c_id[i] == user_gakka_class1){gakka_date1 = c_date[i];}
                if(c_id[i] == user_gakka_class2){gakka_date2 = c_date[i];}
                if(c_id[i] == user_jitsugi_class1){jitsugi_date1 = c_date[i];}
              }
          gakka_date1_month=gakka_date1.slice(0,2);
          gakka_date1_day=gakka_date1.slice(3,5);
          var gakka_date1_js = new Date(2020, gakka_date1_month, gakka_date1_day, 00, 00, 00);

          gakka_date2_month=gakka_date2.slice(0,2);
          gakka_date2_day=gakka_date2.slice(3,5);
          var gakka_date2_js = new Date(2020, gakka_date2_month, gakka_date2_day, 00, 00, 00);

          jitsugi_date1_month=jitsugi_date1.slice(0,2);
          jitsugi_date1_day=jitsugi_date1.slice(3,5);
          var jitsugi_date1_js = new Date(2020, jitsugi_date1_month, jitsugi_date1_day, 00, 00, 00);

          console.log(gakka_date1_js+":"+gakka_date2_js+":"+jitsugi_date1_js);

          if(gakka_date1_js > jitsugi_date1_js || gakka_date2_js > jitsugi_date1_js)
            {
              alert("学科教習の日程が、実技教習より後に選択されています。こちらのコースでは、必ず先に学科教習を受講してください。");
              return;
            }
        }


      $(function(){
      $("#nextbuttonarea").html("<input type='button' value='受講者情報の入力へ' onclick='step4()'  id='nextbutton'>");
      $("#nextbuttonarea").show("slow");});
      button_scroll();
    }
  }


function step4(){
  if(user_course == "2_3")
    {
      for(i=0;i<c_id.length;i++)
          {
            if(c_id[i] == user_gakka_class1){gakka_date1 = c_date[i];}
            if(c_id[i] == user_gakka_class1){gakka_date2 = c_date[i];}
            if(c_id[i] == user_jitsugi_class1){jitsugi_date1 = c_date[i];}
          }
      gakka_date1_month=gakka_date1.slice(0,2);
      gakka_date1_day=gakka_date1.slice(3,5);
      var gakka_date1_js = new Date(2020, gakka_date1_month, gakka_date1_day, 00, 00, 00);

      gakka_date2_month=gakka_date2.slice(0,2);
      gakka_date2_day=gakka_date2.slice(3,5);
      var gakka_date2_js = new Date(2020, gakka_date2_month, gakka_date2_day, 00, 00, 00);

      jitsugi_date1_month=jitsugi_date1.slice(0,2);
      jitsugi_date1_day=jitsugi_date1.slice(3,5);
      var jitsugi_date1_js = new Date(2020, jitsugi_date1_month, jitsugi_date1_day, 00, 00, 00);

      if(gakka_date1_js > jitsugi_date1_js || gakka_date2_js > jitsugi_date1_js)
        {
          alert("学科教習の日程が、実技教習より後に選択されています。こちらのコースでは、必ず先に学科教習を受講してください。");
          return;
        }
    }
  document.fom.user_gakka.value = user_gakka_class1+"<>"+user_gakka_class2;
  document.fom.user_jitsugi.value = user_jitsugi_class1;
  document.fom.post_flg.value = "start";
  document.fom.submit();
}

function step1_s_select(x){
  document.fom.user_gakka.value = x;
  document.fom.post_flg.value = "start";
  document.fom.submit();
}
