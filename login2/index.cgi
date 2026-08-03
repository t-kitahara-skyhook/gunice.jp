#!/usr/bin/perl516

#ログイン画面

use CGI;
use CGI::Session qw/-ip-match/;
use utf8;
use Encode;
use Jcode;
use Digest::MD5 qw(md5 md5_hex md5_base64);

require 'config/login.pl'; 

$getdata=$ENV{'QUERY_STRING'};
if($getdata eq "type=0"){$str="IDエラー";}
if($getdata eq "type=1"){$str="パスワードエラー";}
if($getdata eq "type=2"){$str="IDが未入力です。";}
if($getdata eq "type=3"){$str="パスワードが未入力です。";}
if($getdata eq "type=4"){$str="不正なアクセスを検知しています。";}
if($getdata eq "type=999"){$str="全般的なエラー";}
if($getdata eq "type=00"){$str="タイムアウトしています。";}
if($getdata eq "type=logout"){$str="ログアウトしました?"; &logout();}

#my $session= new CGI::Session(undef,undef,{Directory=>'./.session'});

#$sid =  $session-＞id();
#$session_id = $session->param("id");

#セッションidの生成．ディレクトリ
#$session->expire('+1m'); #有効期限の設定．1分間
#$session->param('name','john'); #セッション経由で引き渡す項目と値

require 'config/login.pl'; 
#&login_check();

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
</head>
<body>
	<div id="header">
		<h1>更新・失効再交付講習日程管理</h1>
	</div><!-- END header -->
	
	<form id="login" action="auth.cgi" method="post">
		<span>$str</span>
		<dl>
			<dt>ID</dt>
			<dd><input type="text" name="id" value="" /></dd>
			<dt>PASSWORD</dt>
			<dd><input type="password" name="pass" value="" /></dd>
		</dl>
		<input type="hidden"name="type"value="login">
		<a><input type="submit" value="ログイン" /></a>
	</form>
</body>
</html>


END

exit;