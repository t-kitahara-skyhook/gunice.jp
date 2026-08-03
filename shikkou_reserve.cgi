#!/usr/bin/perl516

use utf8;
binmode(STDOUT, ":utf8"); 

use Jcode;

use CGI; #POSTデータ取得
$q = new CGI;
$p_state = $q->param('p_state');

 $p_state =~ tr/+/ /;
 $p_state =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
 utf8::decode($p_state);
 
$getdata=$ENV{'QUERY_STRING'};#GETデータ取得

 $attend_id = $q->param('attend_id'); #記事ID
 $attend_place = $q->param('attend_place'); #会場
 $attend_day = $q->param('attend_day'); #日時
 $name = $q->param('name'); #名前
 $kana = $q->param('kana'); #ふりがな
 $birth_year = $q->param('birth_year'); #生年
 $birth_month = $q->param('birth_month'); #生月
 $birth_day = $q->param('birth_day'); #生日
 $age = $q->param('age'); #年齢
 $sex = $q->param('sex'); #性別
 $zip1 = $q->param('zip1'); #郵便番号１
 $zip2 = $q->param('zip2'); #郵便番号2
 $state = $q->param('state'); #都道府県
 $address1 = $q->param('address1'); #住所1
 $address2 = $q->param('address2'); #住所2
 $tel1 = $q->param('tel1'); #電話番号1
 $tel2 = $q->param('tel2'); #電話番号2
 $tel3 = $q->param('tel3'); #電話番号3
 $mail = $q->param('mail'); #メールアドレス
 $licence = $q->param('licence'); #免許の種類
 $comment = $q->param('comment'); #備考
#my $ = $q->param(''); #

@form_ele=("sex","attend_id","attend_place","attend_day","name","kana","age","state","zip1","zip2","address1","address2","mail","tel1","tel2","tel3","comment","licence");
foreach $i(@form_ele){
 ${$i} =~ tr/+/ /;
 ${$i} =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
 utf8::decode(${$i});
}


#状態の確認

if($getdata ne ""){ $p_state = "start";}
elsif($getdata eq "" && $p_state eq "check"){ $p_state = "check";}
elsif($getdata eq "" && $p_state eq ""){ $p_state = "start";}

#外部ファイル参照 header描画
require 'system2/shikkou_header.pl'; 
&header();

require 'system2/shikkou_lib.pl'; 


$sou="";

if($p_state eq "check" || $p_state eq "res"){
&form_check();
}



####状態が「スタート」、初めてのアクセスだったら
if($p_state eq "start"){

open(LIST, "< system2/shikkou_list.dat");
@slist = <LIST>;
close(LIST);

foreach $i(@slist){
 $i =~ tr/+/ /;
 $i =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
 utf8::decode($i);
}


($id2,$id)=split(/=/, $getdata);


foreach $i(@slist){
	 @list_ele = split(/<>/, $i);
	 if($id eq ""){$id = $list_ele[0];}
	 if($list_ele[0] == $id)
	 	{
		 $mon = $list_ele[2];
		 $date = $list_ele[3];
		 $day = $list_ele[4];
		 if($day eq "sun"){$day2="日";}
		 if($day eq "mon"){$day2="月";}
		 if($day eq "tue"){$day2="火";}
		 if($day eq "wed"){$day2="水";}
		 if($day eq "thu"){$day2="木";}
		 if($day eq "fri"){$day2="金";}
		 if($day eq "sat"){$day2="土";}
		 $time = $list_ele[5];
		 $site = $list_ele[6];
		 if($site eq "gunice"){ $site2="名古屋市港区小碓会場(グーニース前教室)";}
		 if($site eq "atsuta"){ $site2="名古屋市熱田区会場";}
		 if($site eq "kiso"){ $site2="弥富市木曽川マリーナ会場";}
		 if($site eq "gama"){ $site2="西尾市会場";}
		}
	}
	
#もし該当番号がなかったら
if($mon eq ""){
	@list_ele = split(/<>/, $slist[@slist-1]);
	 $mon = $list_ele[2];
	 $date = $list_ele[3];
	 $day = $list_ele[4];
		 if($day eq "sun"){$day2="日";}
		 if($day eq "mon"){$day2="月";}
		 if($day eq "tue"){$day2="火";}
		 if($day eq "wed"){$day2="水";}
		 if($day eq "thu"){$day2="木";}
		 if($day eq "fri"){$day2="金";}
		 if($day eq "sat"){$day2="土";}
	 $time = $list_ele[5];
	 $site = $list_ele[6];
	 if($site eq "gunice"){ $site2="名古屋市港区小碓会場(グーニース前教室)";}
	 if($site eq "atsuta"){ $site2="名古屋市熱田区会場";}
	 if($site eq "kiso"){ $site2="弥富市木曽川マリーナ会場";}
	 if($site eq "gama"){ $site2="西尾市会場";}
	 $id = $list_ele[0];
    }

	$attend_id = $id;
	print "<p class=\"atenteion\">お申込みされる方は下記の入力フォームよりお申込みください。</p>";
	&formwriting();
	


}


if($p_state eq "complete"){
	print "<!-- after header -->\n";

    require 'system2/shikkou_com_lib.pl';
    &complete_write();
    &complete_send();

    my $mail_error = '';

    eval {
        # 申込者へ
    &sendm($mail);

    # 管理者へ
    &sendm('info@gunice.jp');
    };
    if ($@) {
        $mail_error = $@;
        # ここで止めない（完了画面は出す）
    }

    # 完了画面は必ず出す
    &complete();

    # 任意：メール失敗だけ薄く表示（必要なら）
    if ($mail_error ne '') {
        print "<!-- mail_error: $mail_error -->\n";
    }
}


&footer();

exit;