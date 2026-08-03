var att_comment="は必須入力項目です。";
var submit_flag=0;

  function form_check(form,er,jpn){
    var formname = eval("document.con_frm."+form+".value")+"";
    String(formname);
    if(formname=="" || !formname.match(/\S/g))
      {
        submit_flag=1;
        var er = "#"+er+"_er";
        $(function(){$(er).css("display","block"); $(er).text(jpn+att_comment);});
      }else{
        var er = "#"+er+"_er";
        $(function(){$(er).text(""); $(er).css("display","hidden");});
      }
  }

	function submit_check(){
    submit_flag=0;
      form_check("name","name","お名前");
      form_check("kana","kana","ふりがな");
      form_check("birth_year","birth","生年月日");
      form_check("birth_month","birth","生年月日");
      form_check("birth_day","birth","生年月日");
      form_check("zip1","zip","郵便番号");
      form_check("zip2","zip","郵便番号");
      form_check("state","state","都道府県");
      form_check("address1","state","住所");
      form_check("address2","state","住所");
      form_check("tel1","tel","電話番号");
      form_check("tel2","tel","電話番号");
      form_check("tel3","tel","電話番号");
      form_check("mail","mail","メールアドレス");
      form_check("license","license","現在所有する免許の種類");

      if(submit_flag == 0){document.con_frm.submit();}
	}
