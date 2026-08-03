#!/usr/bin/perl516

#admin2メインプログラム

use CGI;
use CGI::Session qw/-ip_match/;
use utf8;
use Encode;
use Jcode;
use Digest::MD5 qw(md5 md5_hex md5_base64);

binmode(STDOUT, ":utf8"); 

$q = new CGI;

$case = $q->param('case');
$case =~ tr/+/ /;
$case =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
utf8::decode($case);



sub error{
print "location:http://gunice.jp/login2/?type=999\n\n";
}

require '../login2/config/login.pl'; 
&login_check();


($n_mday,$n_mon,$n_year) = (localtime(time))[3..5];
$n_year += 1900;
$n_mon += 1;

open(LIST, "< ../system2/shikkou_list.dat");
@slist = <LIST>;
close(LIST);

my @l_number;
my @l_year;
my @l_month;
my @l_date;
my @l_day;
my @l_time;
my @l_area;
my @l_join;

foreach $i(@slist){
@cons = split(/<>/, $i);
$l_number[$l] = $cons[0];
$l_year[$l] = $cons[1];
$l_month[$l] = $cons[2];
$l_date[$l] = $cons[3];
$l_day[$l] = $cons[4];
$l_time[$l] = $cons[5];
$l_place[$l] = $cons[6];
$l_join[$l] = $cons[7];
$l++;
}

sub list_write{
open(OUT, "> ../system2/shikkou_list.dat") || &error();
foreach $i(@slist){
  print OUT $i;
 }
close(OUT);

open(LIST, "< ../system2/shikkou_list.dat");
@slist = <LIST>;
close(LIST);

$l=0;
foreach $i(@slist){
@cons = split(/<>/, $i);
$l_number[$l] = $cons[0];
$l_year[$l] = $cons[1];
$l_month[$l] = $cons[2];
$l_date[$l] = $cons[3];
$l_day[$l] = $cons[4];
$l_time[$l] = $cons[5];
$l_place[$l] = $cons[6];
$l_join[$l] = $cons[7];
$l++;
}
}

sub search_write{

   $res="<table><tr><th class='t1'>実施日</th><th class='t4'>実施時間</th><th class='t8'>申込人数</th><th class='t11'>修正・変更・削除</th></tr></table>\n\n";
   
   $res_count=0;
   $c=0;
   foreach $i(@slist)
      {
	   if($l_year[$c] == $r_year && $l_month[$c] == $r_month && $l_place[$c] eq $r_place)
	     {
	   $res .="<form name='update_$l_number[$c]' action='' method='post'>\n";
	   $res.="<input type='hidden' name='case' value='update' />\n";
	   $res.="<input type='hidden' name='id' value='$l_number[$c]' />\n";
	   $res.="<input type='hidden' name='place' value='$l_place[$c]' />\n";
	   #res.="update$l_number[$c]"フォーム<br />";
	   if($l_number[$c] == $r_id){$table_class="class='re'";}else{$table_class="";}
	   $res.="<table $table_class>";
	   $res.="<tr>\n";
	   $res.="<td class='t1'>\n";
	   $res.="<select name='year'>\n";
	   $res.="<option value=''>----</option>\n";
	   for($k=$n_year;$k<2050;$k++)
	      {
		   if($k == $l_year[$c]){$res.="<option value='$k' selected>$k</option>\n";}else{
		   $res.="<option value='$k'>$k</option>\n";}
		  }
	   $res.="</select>年<br /><select name='month'>\n";
	   $res.="<option value=''>--</option>\n";
	   for($k=1;$k<13;$k++)
	      {
		   if($k == $r_month){$res.="<option vlaue='$k' selected>$k</option>\n";}else{
		   $res.="<option vlaue='$k'>$k</option>\n";}
		  }
	   $res.="</select>月<br /><select name='day'>\n";
	   $res.="<option value=''>--</option>\n";
	   	   for($k=1;$k<32;$k++)
	      {
		  if($k == $l_date[$c]){$res.="<option value='$k' selected>$k</option>\n";}else{
		  $res.="<option value='$k'>$k</option>\n";}
		  }
	   $res.="</select>日</td>\n";
	   $res.="<td class='t4'><select name='time'><option value=''>----</option>\n";
	   for($k=0;$k<24;$k++)
	      {
		  if($k == $l_time[$c]){$res.="<option value='$k' selected>$k</option>\n";}else{
		  $res.="<option value='$k'>$k</option>\n";}
		  }
	   $res.="</select>&nbsp;:&nbsp;00〜</td>\n";
	   $res.="<td class='t8'><input class='s' type='number' name='re_count' value='$l_join[$c]'>人</td>\n";
	   $res.="<td class='t11'>\n";
	   $res.="<a style='margin-bottom: 3px;'><input type='button' value='修正・変更' onclick='change($l_number[$c])' /></a><a><input type='button' value='削除' onclick='del($l_number[$c])'/></a>\n";
	   $res.="</td></tr></table></form>\n\n";
	   $res_count++;
		 }
	   $c++;
	  }
   
   if($res_count == 0){$res ="<h4>検索条件の教習日程はありません</h4>";}else{$res ="<h4>検索結果$res_count件</h4>".$res;}

}

if($case eq "search")
  {
   #検索
   $err_att="";
   
   $r_place = $q->param('place');
   $r_year = $q->param('year');
   $r_month = $q->param('month');
   
   &search_write();
   
  }


if($case eq "new")
  {
    #新規登録
	
	$r_place = $q->param('n_place');
	$r_year = $q->param('n_year');
	$r_month = $q->param('n_month');
	$r_day = $q->param('n_day');
	$r_time = $q->param('n_time');
	$err_att="新規登録！ $r_year - $r_month - $r_day <Br />";

	$new_number=0;
	foreach $i(@slist){
		 if($l_number[$c] > $new_number){$new_number = $l_number[$c];}
		 $c++;
		}
	$new_number++;
	$r_id=$new_number;
	$flg=0;
	$flg2=0;
	$c=0;
	foreach $i(@slist){
	   if($flg == 0)
	     {
		  if($r_year < $l_year[$c]){$flg2=1;}
		  if($r_year == $l_year[$c] && $r_month < $l_month[$c]){$flg2=1;}
		  if($r_year == $l_year[$c] && $r_month == $l_month[$c] && $r_day < $l_date[$c]){$flg2=1;}
		  
		  if($flg2 == 1)
		    {
			 $weekday = &GetWeekDay($r_year, $r_month, $r_day, 1);
			 splice(@slist, $c, 0, "$new_number<>$r_year<>$r_month<>$r_day<>$weekday<>$r_time<>$r_place<>0<>\n");
		     $err_att= "新規登録が完了しました。";
			 &list_write();
			 $flg=1;
			}
		  
		 }
		 $c++;
	   }
	   
	   $weekday = &GetWeekDay($r_year, $r_month, $r_day, 1);
	   if($flg2 == 0){push(@slist, "\n$new_number<>$r_year<>$r_month<>$r_day<>$weekday<>$r_time<>$r_place<>0<>");}
	   &list_write();
	   $err_att= "新規登録が完了しました。";
	   &search_write();
	
   }


if($case eq "del")
  {
   #削除
   $r_id = $q->param('id');
   $err_att="削除要請";
   $c=0;
   foreach $i(@slist)
      {
	   if($l_number[$c] == $r_id)
	     {
		  $err_att="$l_year[$c]年$l_month[$c]月$l_date[$c]日の教習を削除しました。";
		  splice(@slist, $c, 1);
		  &list_write();
		 }
	   $c++;
	  }
  }
  
if($case eq "change")
  {
  #修正・変更
   $err_att="アップデート";
   $r_id = $q->param('id');
   $r_place = $q->param('place');
   $r_year = $q->param('year');
   $r_month = $q->param('month');
   $r_date = $q->param('day');
   $r_time = $q->param('time');
   $r_count = $q->param('re_count');
   $r_count =~ tr/+/ /;
   $r_count =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
   utf8::decode($r_count);
   
   $c=0;
   $flg3=0;
   foreach $i(@slist)
      {
	  if($flg3 == 0){
	   if($l_number[$c] == $r_id)
	     {
		  splice(@slist, $c, 1);
		  $flg3=1;
		  &list_write();
		 }
	    }
	   $c++;
	  }
	  
	if($flg3 == 1)
	  {
		$flg=0;
		$flg2=0;
		$c=0;
		foreach $i(@slist){
		   if($flg == 0)
	     	{
		 	 if($r_year < $l_year[$c]){$flg2=1;}
		  	if($r_year == $l_year[$c] && $r_month < $l_month[$c]){$flg2=1;}
		  	if($r_year == $l_year[$c] && $r_month == $l_month[$c] && $r_date < $l_date[$c]){$flg2=1;}
		  
		  	if($flg2 == 1)
		    	{
				 $weekday = &GetWeekDay($r_year, $r_month, $r_date, 1);
			 	splice(@slist, $c, 0, "$r_id<>$r_year<>$r_month<>$r_date<>$weekday<>$r_time<>$r_place<>$r_count<>\n");
			 	#&list_write();
			 	$flg=1;
				}
		  
		 	}
		 	$c++;
	   		}
	   
	   	$weekday = &GetWeekDay($r_year, $r_month, $r_date, 1);
	   	if($flg2 == 0){push(@slist, "\n$r_id<>$r_year<>$r_month<>$r_date<>$weekday<>$r_time<>$r_place<>$r_count<>"); }
	   	
		&list_write();
	    $err_att="修正・変更しました。";
		&search_write();
	  }
  }

print "Content-type: text/html\n";

print << "END";

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta http-equiv="Content-Script-Type" content="Javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<title>ログイン｜教習日程管理</title>
	<link rel="stylesheet" href="../inc/admin.css" />
	<script type="text/javascript" src="jquery.js"></script>
<script language="JavaScript">

DD = new Date();
n_year = DD.getYear()+1900;
n_month = DD.getMonth() + 1;
n_day = DD.getDate();


function new_sub(){

f_place = document.new_form.n_place.value;
f_year = document.new_form.n_year.value;
f_month = document.new_form.n_month.value;
f_day = document.new_form.n_day.value;
f_time = document.new_form.n_time.value;
if(f_place == ""){alert("会場を選択してください。"); return;}
if(f_year == ""){alert("実施年を選択してください。"); return;}
if(f_month == ""){alert("実施月を選択してください。"); return;}
if(f_day == ""){alert("実施日を選択してください。"); return;}
if(f_time == ""){alert("実施時間を選択してください。"); return;}
if(f_year < n_year){alert("実施年を確認してください。"); return;}
if(f_year == n_year && f_month < n_month){alert("実施月を確認してください。"); return;}
if(f_year == n_year && f_month == n_month && f_day < n_day){alert("実施日を確認してください。"); return;}
if(f_month == 2 && f_day > 29){alert("実施日を確認してください。"); return;}
if(f_month == 4 && f_day > 30){alert("実施日を確認してください。"); return;}
if(f_month == 6 && f_day > 30){alert("実施日を確認してください。"); return;}
if(f_month == 9 && f_day > 30){alert("実施日を確認してください。"); return;}
if(f_month == 11 && f_day > 30){alert("実施日を確認してください。"); return;}

document.new_form.submit();

}

function del(n){
eval("document.update_"+n+".case.value='del';");
eval("document.update_"+n+".submit();");

}

function change(n){
eval("document.update_"+n+".case.value='change';");
eval("r_year=document.update_"+n+".year.value;");
eval("r_month=document.update_"+n+".month.value;");
eval("r_day=document.update_"+n+".day.value;");
eval("r_count=document.update_"+n+".re_count.value;");

r_year = Number(r_year);
r_month = Number(r_month);
r_day = Number(r_day);

if(r_year < n_year){alert("実施年を確認してください。"); return;}
if(r_year == n_year && r_month < n_month){alert("実施月を確認してください。"); return;}
if(r_year == n_year && r_month == n_month && r_day < n_day ){alert("実施日を確認してください。"); return;}
if(r_month == 2 && r_day > 29){alert("実施日が不正です。"); return;}
if(r_month == 4 && r_day > 30){alert("実施日が不正です。"); return;}
if(r_month == 6 && r_day > 30){alert("実施日が不正です。"); return;}
if(r_month == 9 && r_day > 30){alert("実施日が不正です。"); return;}
if(r_month == 11 && r_day > 30){alert("実施日が不正です。"); return;}
eval("document.update_"+n+".submit();");
}

</script>
</head>
<body>
	<div id="header">
		<h1>更新・失効再交付講習日程管理</h1>
		<a href="../login2/?type=logout">ログアウト</a>
	</div><!-- END header -->

	<div id="main">
		<div id="att">$err_att</div>
		<div id="forms">

<form id="search" name="search" method="post">
				<input type="hidden" name="case" value="search" />
				<h2>修正・変更</h2>
				<p>
					検索条件を選んで検索し、<br />
					下記に表示される検索結果から修正・変更をしてください。
				</p>
				<dl>
					<dt>会場</dt>
					<dd>
						<select name="place">
							<option value="">選択してください</option>
							<option value="gunice">小碓会場</option>
							<option value="kiso">木曽川マリーナ会場</option>
							<option value="atsuta">熱田会場</option>
							<option value="gama">西尾会場(東海マリーナ)</option>
						</select>
					</dd>
					<dt>表示年月（基準：学科教習）</dt>
					<dd>
						<select name="year">
							<option value="">----</option>
END
for($i=$n_year;$i<2051;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
							
						</select>&nbsp;年<select name="month">
							<option value="gunice">--</option>
END
for($i=1;$i<13;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
						</select>月
					</dd>
				</dl>
				<a><input type="submit" value="検索" /></a>
</form>



<form id="new" name="new_form" method="post" action="">
				<input type="hidden" name="case" value="new" />
				<h3>新規登録</h3>
				<p><span class="req">※</span>は必須項目です。</p>
				<table>
					<tr>
						<th>会場&nbsp;<span class="req">※</span></th>
						<td>
							<select name="n_place">
								<option value="" slected>選択してください</option>
								<option value="gunice">小碓会場</option>
								<option value="kiso">木曽川マリーナ会場</option>
								<option value="gama">西尾会場(東海マリーナ)</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>実施日&nbsp;<span class="req">※</span></th>
						<td>
							<select name="n_year">
								<option value="">----</option>
END
for($i=$n_year;$i<2051;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
							</select>年&nbsp;<select name="n_month">
								<option value="">--</option>
END
for($i=1;$i<13;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
							</select>月&nbsp;<select name="n_day">
								<option value="">--</option>
END
for($i=1;$i<32;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
							</select>日
						</td>
					</tr>
					<tr>
						<th>実施時間&nbsp;<span class="req">※</span></th>
						<td>
							<select name="n_time">
								<option value="">--</option>
END
for($i=0;$i<24;$i++){
print "<option value='$i'>$i</option>";
}
print << "END";
							</select>&nbsp;：00〜
						</td>
					</tr>
				</table>
				<a><input type="button" onclick="new_sub()" value="新規登録" /></a>
			</form>
			<div class="c_both"><hr /></div>

</div>
<div id="result">
$res
</div>
</body>
</html>


END

sub GetWeekDay {
    my($year, $mon, $day, $flag) = @_;
    if($year == 1582) {
        if($mon < 10) {
            return -1;
        } elsif($mon == 10) {
            if($day < 15) {
                return -1;
            }
        }
    } elsif($year < 1582) {
        return -1;
    }
    if($mon == 1 || $mon == 2) {
        $year --;
        $mon += 12;
    }
    my $week = ($year + int($year/4) - int($year/100) + int($year/400) + int((13*$mon+8)/5) + $day) % 7;
    if($flag) {
        my @map = ('sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat');
        return $map[$week];
    } else {
        return $week;
    }
 }

exit;