<?php

//外部ファイル読込
require_once ( '../inc/inquiry/inquiry_init.php' );
require_once ( INC_DIR . 'inquiry_funciton.php' );
require_once ( '../inc/cmn.php' );
require_once ( SMARTY_DIR . 'Smarty.class.php' );

//テンプレート設定
$smarty = smarty();

$flg = 0;
GpcStripslashes();
ValueTrim();


//-------------------------------------------------------------------
// main
//-------------------------------------------------------------------
if ( ( $_SESSION['mode'] )  && ($_SERVER['REQUEST_METHOD'] == 'POST') ) {

	switch ( $_SESSION['mode'] ) {

		case 'preview':
			Set();
			TpltSet();
			if ( error_check() == 1 ) break;
			PreviewView();
			$_SESSION['mode'] = 'sendmail';
			break;

		case 'sendmail':
			if (( $_POST['submit_back'] ) || ($_POST['submit_back_x'])) { TpltSet(); FormView(''); $_SESSION['mode'] = 'preview'; }
			else { Sendmail(); }
			break;

		default:
			break;
	}

} else {

	if( $_POST['mode'] ) {

		switch ( $_POST['mode'] ) {

			case 'preview':
				Set();
				TpltSet();
				if ( error_check() == 1 ) break;
				PreviewView();
				$_SESSION['mode'] = 'sendmail';
				break;

			default:
				break;
		}

	} else {

		session_clear();
		TpltSet();
		FormView('');
		$_SESSION['mode'] = 'preview';

	}

}

?>
