#!/usr/bin/perl516

#ログイン処理

use CGI;
use CGI::Session qw/-ip-match/;
use utf8;
binmode(STDOUT, ":utf8"); 
use Jcode;

use Digest::MD5 qw(md5 md5_hex md5_base64);

   open(OUT, ">sid.dat");
   print OUT "0";
   close OUT;

#アクセスもとの確認
#if($ENV{'HTTP_REFERER'} ne "http://gunice.jp/longin2/"){ print "Location:http://gunice.jp/\n\n"; }

#フォームからデータを受け取る
$q = new CGI;

$type = $q->param('type');
$type =~ tr/+/ /;
$type =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
utf8::decode($type);

$id = $q->param('id');
$id =~ tr/+/ /;
$id =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
utf8::decode($type);

$pass = $q->param('pass');
$pass =~ tr/+/ /;
$pass =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack('H2', $1)/eg;	# uri escape されたものを元に戻して (4.b)
utf8::decode($type);

if($type eq "login"){

open(my $fh, "<config/login00.pl");
my $md5 = Digest::MD5->new;
$md5->addfile($fh);
$id_check = $md5->hexdigest;
close($fh);

open(my $fh, "<config/login01.pl");
my $md5 = Digest::MD5->new;
$md5->addfile($fh);
$pass_check = $md5->hexdigest;
close($fh);

#未入力項目があったら
if($id eq ""){print "Location:http://gunice.jp/login2/?type=2\n\n";}
if($pass eq ""){print "Location:http://gunice.jp/login2/?type=3\n\n";}

#ハッシュ化
#$id_check = md5_hex($id_check), "\n";
#$pass_check = md5_hex($pass_check), "\n";
$id = md5_hex($id), "\n";
$pass = md5_hex($pass), "\n";

if($id ne $id_check)
  {
   print "Location:http://gunice.jp/login2/?type=0\n\n";
  }elsif($pass ne $pass_check){
   print "Location:http://gunice.jp/login2/?type=1\n\n";
  }

if($id eq $id_check && $pass eq $pass_check)
  {
   #ログイン成功　ハッシュ発行 
   my $session = CGI::Session->new(undef, undef, { Directory => '.session/'});
   $session->expire('+25m'); #有効期限は25分間
   $session->param('id',$id); #セッション経由で引き渡す項目と値
   $session->param('pass',$pass); #セッション経由で引き渡す項目と値
   $session->param('ip',$ENV{'REMOTE_ADDR'}); 
 
   $sid = $session->id();
   #$session->header(CGISESSID => $sid);
   my $cgi = new CGI;   
   $cookie = $cgi->cookie(CGISESSID => $sid);
   print $cgi->header(-cookie => $cookie);
   print $cgi->start_html(-head=>$cgi->meta({-http_equiv=>'refresh', -content=>'0; URL=http://gunice.jp/admin2/'}));
   #<meta http-equiv="Refresh" content="リダイレクトまでの秒数;URL=リダイレクトしたいURL">
   print "ログインに成功しました...";
  }else{
   print "Location:http://gunice.jp/login2/?type=4\n\n";
  }

   
}else{

print "Location:$ENV{'HTTP_REFERER'}\n\n";

}

exit;