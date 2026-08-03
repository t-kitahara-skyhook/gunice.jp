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


$(document).ready(function () {

  // tdタグのbackground-colorを無効にする
  $("td").css('background-color', 'transparent');
  $("#step2_contents").hide();


  //開講予定を確認し、ボタンの表示・非表示をきめる
  for(var j=0; j<course_no.length; j++)
    {
      var course_check_flg=0;
      for(var i=0; i<c_date.length; i++)
        {
          if(c_course[i] == course_no[j])
            {course_check_flg=1;}
          }
      if(course_check_flg==0)
        {
          var classname="."+course_no[j];
          //$(classname).css('opacity', '0.5');
          //ここのデザインを、開講がない場合にはそれを伝えるメッセージに変更する
        }
    }


});


function step1(x){
  user_course=x;
  $(function(){$("#step2_contents").hide("fast");});
     $(function(){$("#step1_contents").css("display","none");});
     step2();
     //$(function(){$("#step2_contents").show("slow");});
  }


function step2(){

  $(function(){
      $("#progress_bar").val("0");
      $("#comment").html("<strong>STEP1/4</strong><span>学科講習の選択</span>");
      $("#backbutton").css("display","inline-block");
      $("#schedule_progress").css("display","block");
  });

  var course_check_flg=0; //選択したコースの開講予定があるか確認
  for(var i=0; i<c_date.length; i++)
    {

      if(c_course[i] == user_course)
        {
          course_check_flg=1;
        }
    }

  if(course_check_flg==0)
  {
    //開講予定なし
    source="<span class='c_attention'>申し訳ありません。現在このコースの開講予定はありません。受講希望の方は、お電話にてお問い合わせください。</span>";
    source+="<span class='bl_tel'>TEL. 090-7432-4607：担当杉浦</span>";
    $(function(){
      $("#step2_contents").html(source);
      $("#step2_contents").show("slow");}); return;
  }

//開講予定を会場ごとに描写
  var source="<h4 id='step2'>STEP2:「学科講習」の日程選択</h4><p class='main_text'>下記から<span>学科講習を";
  if(user_course=="1_s"){source+="2";}
  if(user_course=="1_2"){source+="1";}
  if(user_course=="1_4"){source+="3";}
  if(user_course=="2_4"){source+="3";}
  if(user_course=="2_2"){source+="1";}
  if(user_course=="3"){source+="1";}
  source+="日</span>選択してください。";

  for(var j=0; j<areas.length; j++)
    {
      var source2="";
      for(var i=0; i<c_date.length; i++){
          if(c_course[i] == user_course && c_area[i]== j && c_type[i] == 1)
            {
              source2+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'>"+c_states[i]+"</td><td class='center'><input type='button' id='gakka"+c_id[i]+"'onclick='step2_select("+c_id[i]+")' value='選択'></td></tr>";
            }
      }

      if(source2!="")
      {
        source+="<h5>"+areas[j]+"会場</h5>";
        source+=areas_address[j];
        source+="&nbsp;&nbsp;<a href='access.php#"+areas_slag[j]+"'>▶会場地図</a>";
        source=source+"<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>"+source2+"</table>";
      }

    }



/*
  for(var j=0; j<areas.length; j++)
    {
      source+="<h5>"+areas[j]+"会場</h5>";
      source+=areas_address[j];
      var source2="";

      for(var i=0; i<c_date.length; i++){
          if(c_course[i] == user_course && c_area[i]== j && c_type[i] == 1)
            {
              source2+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'>"+c_states[i]+"</td><td class='center'><input type='button' id='gakka"+c_id[i]+"'onclick='step2_select("+c_id[i]+")' value='選択'></td></tr>";
            }
      }

      if(source2=="")
      {
        source2="<br /><span class='c_attention'>この会場での開講予定はありません</span>";
        source=source+source2;
      }else{
        source=source+"<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>"+source2+"</table>";
      }

    }
    */

  $(function(){
    $("#step2_contents").html(source);
    $("#step2_contents").show("slow");});

    pagetop();

}

user_gakka_class1="";
user_gakka_class2="";
user_gakka_class3="";
user_gakka_count=0;
user_gakka_limit=0;

function step2_select(x){

  if(x==""){return;}
  if(user_course=="1_s"){user_gakka_limit=1;}
  if(user_course=="1_2"){user_gakka_limit=2;}
  if(user_course=="1_4"){user_gakka_limit=3;}
  if(user_course=="2_4"){user_gakka_limit=3;}
  if(user_course=="2_2"){user_gakka_limit=1;}
  if(user_course=="3"){user_gakka_limit=1;}


  if(user_gakka_class1 == x)
    {
      user_gakka_class1="";
      user_gakka_count=user_gakka_count-1;
      var trname="#tr"+x;
      $(function(){
      $("td").css('background-color', 'transparent');
      $(trname).css('background-color','#ffffff');});
      $(function(){$("#nextbuttonarea").hide();});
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
      return;
    }


  if(user_gakka_count == user_gakka_limit)
    {
          //alert("選択された日数が上限に達しています。");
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
        $(function(){
          $("#nextbuttonarea").html("<input type='button' value='次へ' onclick='step3()'  id='nextbutton'>");
          $("#nextbuttonarea").show("slow");});
          button_scroll();
      }

  }

}

function step3(){

  $(function(){
      $("#progress_bar").val("30");
      if(user_course == "1_2" ||user_course == "2_2")
        {
          $("#comment").html("<strong>STEP2/4</strong><span>実技・学科講習の選択</span>");
        }else{
          $("#comment").html("<strong>STEP2/4</strong><span>実技講習の選択</span>");
        }

  });

  if(user_course == "1_s"){step4(); return;}

  $(function(){$("#nextbuttonarea").hide();
  $("#step2_contents").hide();});

  var source="";
  var course_check_flg=0; //選択したコースの開講予定があるか確認
  for(var i=0; i<c_date.length; i++)
    {
      if(c_course[i] == user_course && c_type[i] == 2)
        {
          course_check_flg=1;
        }
    }
  if(course_check_flg==0)
  {
    //開講予定なし
    source="<span class='c_attention'>申し訳ありません。現在このコースの開講予定はありません。受講希望の方は、お電話にてお問い合わせください。</span>";
    source+="<span class='bl_tel'>TEL. 090-7432-4607：担当杉浦</span>";
    $(function(){
      $("#step2_contents").html(source);
      $("#step2_contents").show("slow");}); return;
  }

//開講予定を会場ごとに描写
  if(user_course == "2_2")
  {source="<h4 id='step2'>STEP3:「実技・学科講習」の日程選択</h4><p class='main_text'>下記から<span>実技・学科講習を1日</span>選択してください。</p>";
  }else{
  source="<h4 id='step2'>STEP3:「実技講習」の日程選択</h4><p class='main_text'>下記から<span>実技講習を1日</span>選択してください。</p>";
  }

  for(var j=0; j<areas.length; j++)
    {

      var source2="";
      for(var i=0; i<c_date.length; i++)
        {
          if(c_course[i] == user_course && c_area[i]== j && c_type[i] == 2)
            {
              source2+="<tr id='tr"+c_id[i]+"'><td>"+c_date[i]+"</td><td>"+c_time[i]+"</td><td class='center'>"+c_states[i]+"</td><td class='center'><input type='button' id='gakka"+c_id[i]+"'onclick='step3_select("+c_id[i]+")' value='選択'></td></tr>";
            }
        }

      if(source2!=="")
      {
        source+="<h5>"+areas[j]+"会場</h5>";
        source+=areas_address[j];
        source+="&nbsp;&nbsp;<a href='access.php#"+areas_slag[j]+"'>▶会場地図</a>";
        source+="<table><tr><th>日程</th><th>時間</th><th>予約状況</th><th>選択</th></tr>"+source2+"</table>";
      }

    }

  $(function(){
    $("#step2_contents").html(source);
    $("#step2_contents").show("slow");
    });

  pagetop();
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
      return;
    }


  if(user_jitsugi_count == user_jitsugi_limit)
    {
          alert("選択された日数が上限に達しています。");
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
        $(function(){
          $("#nextbuttonarea").html("<input type='button' value='次へ' onclick='step4()'  id='nextbutton'>");
          $("#nextbuttonarea").show("slow");});
          button_scroll();
      }

  }


function step4(){
  document.fom.user_course.value = user_course;
  document.fom.user_gakka.value = user_gakka_class1+"<>"+user_gakka_class2+"<>"+user_gakka_class3;
  document.fom.user_jitsugi.value = user_jitsugi_class1;
  document.fom.post_flg.value = "start";
  document.fom.submit();
}
