#!/usr/bin/perl516

use utf8;
use CGI;
use CGI::Session qw/-ip-match/;
use utf8;
use Encode;
use Jcode;
use Digest::MD5 qw(md5 md5_hex md5_base64);

binmode(STDOUT, ":utf8"); 



#ログインチェック(sessionの読み出し)
sub login_check{

 my $cgi = new CGI;
 my $sid = $cgi->cookie("CGISESSID");

 my $session = CGI::Session->load(undef, $sid, {Directory=>'../login2/.session'});
 if ( $session->is_expired ) {
 # セッション満了
 print "Location:http://gunice.jp/login2/?type=00\n\n";
 }
 elsif ( $session->is_empty ) {
 print "Location:http://gunice.jp/login2/\n\n";
 }else{
   $id=$session->param('id');
   $pass=$session->param('pass');
   $ip=$session->param('ip');
   
   open(my $fh, "<../login2/config/login00.pl");
   my $md5 = Digest::MD5->new;
   $md5->addfile($fh);
   $id_check = $md5->hexdigest;
   close($fh);
   open(my $fh, "<../login2/config/login01.pl");
   my $md5 = Digest::MD5->new;
   $md5->addfile($fh);
   $pass_check = $md5->hexdigest;
   close($fh);
   if($id eq $id_check && $pass eq $pass_check)
      {
	   if($ip eq $ENV{'REMOTE_ADDR'}){
	    return;
	   }else{
	    print "Location:http://gunice.jp/login2/?type=4\n\n";
	   }
	  }else{
	   print "Location:http://gunice.jp/login2/\n\n";
	  }
 }


}

sub logout{

my $cgi = new CGI;
my $sid = $cgi->cookie("CGISESSID");
my $session = CGI::Session->load(undef, $sid, {Directory=>'../login2/.session'});
$session->delete();
$str="ログアウトしました。";
}



1;