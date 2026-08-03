<?php
session_start();
if (isset($_GET["st"])) {

	if ($_GET["st"] == "logout") {
		$_SESSION = array();
		session_destroy();
		$_SESSION["error"] = "<br />ログアウトしました。";
	} else if ($_GET["st"] == "timeout") {
		$_SESSION = array();
		session_destroy();
		$_SESSION["error"] = "<br />タイムアウトしました。";
	}
}

function is_session($key)
{
	if (isset($_SESSION[$key])) {
		return $_SESSION[$key];
	} else {
		return "";
	}
}

echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta http-equiv="Content-Script-Type" content="Javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<title>ログイン｜教習日程管理ver2.0</title>
	<link rel="stylesheet" href="../inc/admin.css" />
</head>

<body>
	<div id="header">
		<h1>教習日程管理 ver2.0</h1>
	</div><!-- END header -->
	<form id="login" action="auth.php" method="post">
		<span><?php echo is_session("error"); ?></span>
		<dl>
			<dt>ID</dt>
			<dd><input type="text" name="id" value="<?php echo is_session("id"); ?>" /></dd>
			<dt>PASSWORD</dt>
			<dd><input type="password" name="pass" value="<?php echo is_session("pass"); ?>" /></dd>
		</dl>
		<a><input type="submit" value="ログイン" /></a>
	</form>
</body>

</html>