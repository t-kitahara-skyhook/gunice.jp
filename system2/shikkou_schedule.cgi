#!/usr/bin/perl516

#use utf8;
#use Encode;


if($ENV{'HTTP_REFERER'} ne "http://gunice.jp/shikkou.php" && $ENV{'HTTP_REFERER'} ne "https://gunice.jp/shikkou.php"){ exit; }

$get = $ENV{'QUERY_STRING'};

($n_mday,$n_mon,$n_year) = (localtime(time))[3..5];
$n_year += 1900;
$n_mon += 1;

open(LIST, "< shikkou_list.dat") or die("ERROR\n");
flock(LIST, 1);
@slist = <LIST>;
flock(LIST, 8);
close(LIST);


#foreach $i(@slist){
# $del_flg=0;
# $i =~ tr/+/ /;
# $i =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
# utf8::decode($i);

# @v_ele = split(/<>/, $i);
# if($v_ele[1]<$n_year){$del_flg=1;}
# if($v_ele[1] == $n_year && $v_ele[2]<$n_mon){$del_flg=1;}
# if($v_ele[1] == $n_year && $v_ele[2]<=$n_mon && $v_ele[3]<$n_mday){$del_flg=1;}
# if($del_flg == 1 && $ccc == 0){$i="";}
# }

#open(OUT, "> shikkou_list.dat") or die("Error\n");
#foreach $i(@slist){
#  print OUT $i;
# }
#close(OUT);


#	open(LIST, "< shikkou_list.dat");
#	@slist = <LIST>;
#	close(LIST);

$sou="";

@gunice;

foreach $i(@slist){
@cons = split(/<>/, $i);
if($cons[6] eq $get){push(@gunice,$i);}
}

$count=0;
($mday,$mon,$year) = (localtime(time + (4 * 24 * 60 * 60)))[3..5];
$year += 1900;
$mon += 1;

$limit_count=0;

for($i=0;$i<360;$i++){
	foreach $g(@gunice){
		@gcons = split(/<>/, $g);
		if($year == $gcons[1] && $mon == $gcons[2] && $mday == $gcons[3] && $limit_count<100)
			{
			$limit_count++;
			$sou .="<tr><td>$gcons[2]月$gcons[3]日";
			if($gcons[4] eq 'sun'){ $sou.="(日)";}
			if($gcons[4] eq 'mon'){ $sou.="(月)";}
			if($gcons[4] eq 'tue'){ $sou.="(火)";}
			if($gcons[4] eq 'wed'){ $sou.="(水)";}
			if($gcons[4] eq 'thu'){ $sou.="(木)";}
			if($gcons[4] eq 'fri'){ $sou.="(金)";}
			if($gcons[4] eq 'sat'){ $sou.="(土)";}
			$sou .="</td><td>$gcons[5]:00〜</td><td class='td_cl'>更新・失効</td>";
			if($gcons[7]<6){ $sou.="<td class='center'>○</td><td class='center'><button onclick='location.href=\\\"shikkou_reserve.cgi?id=$gcons[0]\\\"'>申込</button></td></tr>";}
			elsif($gcons[7]<8 && $gcons[7]>=6){ $sou.="<td class='center'>△</td><td class='center'><button onclick='location.href=\\\"shikkou_reserve.cgi?id=$gcons[0]\\\"'>申込</button></td></tr>";}
			elsif($gcons[7]>=8){ $sou.="<td class='center'>×</td><td class='center'><button disabled>申込</button></td></tr>";}
			}
	}
	$mday++;
	if($mday>31){$mday=1; $mon++;}
	if($mon>12){$mon=1; $year++;}
}


print "Content-Type: application/x-javascript\n\n";

print << "END";
document.write(\"$sou\");
END

exit;
