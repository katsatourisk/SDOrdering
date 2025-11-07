<?php
if (!isset($_SESSION['sessionactive'])){ session_start(); }
require ("RFunctions.php");
$_SESSION['sessionactive'] = 1;
$currentusrid = '1';


if ((empty($_POST['username'])) AND (empty($_POST['pswd']))){
    $posteduser = 'guest'; 	$postedpswd = 'guest';
} else {
    $posteduser = $_POST['username'];
    $posteduser = validate_Fix_Input($posteduser);
    if (strlen($posteduser)>10){		$posteduser = 'guest';	}
    $postedpswd = $_POST['pswd'];
    $postedpswd = validate_Fix_Input($postedpswd);
    if (strlen($postedpswd)>10){		$postedpswd = 'guest';	}
}

// $my_User_IP =$_SERVER['REMOTE_ADDR'];

$CurrUsrArray = array();
$CurrUsrArray = CheckUserFromDB($posteduser,$postedpswd);

/*
 *     $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "-1";     //App active
    $ResultArray[4] =  "-1";   //sessionid
 */
$currentusrid = $CurrUsrArray[0];
$currUserName = $CurrUsrArray[1];
$CurrUserLevel = $CurrUsrArray[2];
$CurrUsrArray[3] = "1";
$CurrUsrArray[4] = session_id();

$_SESSION['usr_id'] = $currentusrid;


echo '<!DOCTYPE html>';
echo '<head>';
echo '<title>RSystem eMenu Web App</title>';

echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo "<meta http-equiv=\"Content-Security-Policy\" content=\"default-src * gap: ws: https://ssl.gstatic.com;style-src * 'unsafe-inline' 'self' data: blob:;script-src * 'unsafe-inline' 'unsafe-eval' data: blob:;img-src * data: 'unsafe-inline' 'self' content:;media-src mediastream;\">";
echo "<meta name=\"format-detection\" content=\"telephone=no\">";
echo " <meta name=\"msapplication-tap-highlight\" content=\"no\">";
echo '<script type="text/javascript">var LOGIN_UNAME = "'.$currUserName.'"; </script>';
echo '<script type="text/javascript">var USER_ID = "'.$currentusrid.'"; </script>';


echo '<script src="js/jquery-3.3.1.min.js" type="text/javascript"></script>';
echo '<script src="js/jquery-ui.min.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/jquery-ui.min.css" />';

echo '<script src="js/index.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/style.css" />';
echo '</head>';


echo '<body>';
echo '<div id="OuterAppArea">';
echo '<div id="AppArea">';

echo '<div id="TopArea">';
echo '<div id="Logo"></div>';
echo '<div id="menuIcon" class="menuIcon"></div>';
echo '<div id="JobName">JobName</div>';


echo '<div id="loginUserName" class="loginUserName">Demo</div>';
echo '<div id="loginIcon" class="loginIcon"></div>';


echo '</div>';   //TopArea



echo '<div id="MainArea">';
//######################################################################################################################################



//-------------Login Window  --------------------------------------------------------
echo '<div id="myLoginPopUpWindow" class="PopUpWindow">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Username:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="myLoginPopUpWindow_username" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="password" id="myLoginPopUpWindow_password" /></div>';
echo '</div>';

echo '<div id="myLoginPopUpWindow_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="myLoginPopUpWindow_OkBtn" class="PopUpWindowOK"></div>';

echo '</div>';   //myLoginPopUpWindow
//-------------Login Window   END ----------------------------------------------------





//-------------Logout Window  --------------------------------------------------------
echo '<div id="myLogoutPopUpWindow" class="PopUpWindow" style="height:250px;">';

echo '<div class="PopUpWindowFormLine">';
echo 'Logout?';
echo '</div>';

echo '<div id="myLogoutPopUpWindow_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="myLogoutPopUpWindow_OkBtn" class="PopUpWindowOK"></div>';

echo '</div>';   //myLogoutPopUpWindow
//-------------Logout Window   END ----------------------------------------------------

//-------------Main Menu  --------------------------------------------------------


echo '<div id="MenuContainer" class="MenuContainer">';
echo '<div class="MenuItem MenuItem_Items"  onClick="tab10();"><div id="nav_pos" class="MenuItemStr">eMenu</div></div>';
echo '<div class="MenuItem MenuItem_Translations"  onClick="tab20();"><div id="nav_items" class="MenuItemStr">Μεταφράσεις</div></div>';
//echo '<div class="MenuItem MenuItem_Customers"  onClick="tab30();"><div id="nav_customers" class="MenuItemStr">Πελάτες</div></div>';
//echo '<div class="MenuItem MenuItem_Reports"  onClick="tab40();"><div id="nav_reports" class="MenuItemStr">Reports</div></div>';
echo '<div class="MenuItem MenuItem_Config"  onClick="tab90();"><div id="nav_settings" class="MenuItemStr">Ρυθμίσεις</div></div>';
echo '<div class="MenuItem MenuItem_About"  onClick="tab99();"><div id="nav_about" class="MenuItemStr">About</div></div>';
echo '</div>';   //MenuContainer
//-------------Main Menu   END --------------------------------------------------------



echo '<div id="init_eMenu" class="MainPrgdiv">';
echo '<div class="subMenuItem"  onClick="tab100();"><div class="subMenuItemStr">Σταθερά Κείμενα</div></div>';
echo '<div class="subMenuItem"  onClick="tab110();"><div class="subMenuItemStr">Κατηγορίες Ειδών</div></div>';
echo '<div class="subMenuItem"  onClick="tab120();"><div class="subMenuItemStr">Είδη</div></div>';
echo '</div>';


echo '<div id="init_translations" class="MainPrgdiv">';
echo '<div class="subMenuItem"  onClick="tab200();"><div class="subMenuItemStr">Μετ.Σταθ. Κειμένων</div></div>';
echo '<div class="subMenuItem"  onClick="tab210();"><div class="subMenuItemStr">Μετ. Κατηγοριών</div></div>';
echo '<div class="subMenuItem"  onClick="tab220();"><div class="subMenuItemStr">Μετ. Ειδών</div></div>';
echo '</div>';


echo '<div id="init_settings" class="MainPrgdiv">';
echo '<div class="subMenuItem"  onClick="tab900();"><div class="subMenuItemStr">Γενικές Παράμετροι</div></div>';
echo '<div class="subMenuItem"  onClick="tab902();"><div class="subMenuItemStr">Χρήστες</div></div>';
echo '<div class="subMenuItem"  onClick="tab910();"><div class="subMenuItemStr">Devices</div></div>';
echo '<div class="subMenuItem"  onClick="tab920();"><div class="subMenuItemStr">Data Import</div></div>';
echo '<div class="subMenuItem"  onClick="tab990();"><div class="subMenuItemStr">Full Delete</div></div>';

echo '</div>';




echo '<div id="cnf_general" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 5){	 require_once("cnf_general.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="cnf_users" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 7){	 require_once("cnf_users.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="about" class="MainPrgdiv">';
require_once 'about.php';
echo '</div>';




//######################################################################################################################################
echo '</div>';   //MainArea


echo '</div>';   //AppArea
echo '</div>';   //OuterAppArea
echo '</body>';

echo '</html>';


?>