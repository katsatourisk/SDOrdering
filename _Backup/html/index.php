<?php

/*
 if (isset($_SESSION['sessionactive'])){
 //do nothing
 }else { session_start(); }
 */

if (!isset($_SESSION['sessionactive'])){ 
    session_start(); 
    $_SESSION['LogSrvHost'] = "0.0.0.0";
    $_SESSION['$LogSrvPort'] ="514";
}

$_SESSION['data']   = array();

//GLOBAL VARS


//$LogSrvHost= "0.0.0.0";
//$LogSrvPort="514";



require ("RSfunctions.php");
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


$my_User_IP =$_SERVER['REMOTE_ADDR'];

$CurrUsrArray = array();
$CurrUsrArray = CheckUserFromDB($posteduser,$postedpswd);
//echo '<script language="JavaScript">window.alert("currusrarr:'.print_r($CurrUsrArray).'");</script>';


//echo($debugtxt);
$SUPERADMIN_FEATURE = "1";

$currentusrid = $CurrUsrArray[0];
$currUserName = $CurrUsrArray[1];
$CurrUserLevel = $CurrUsrArray[2];
$CurrUsrArray[3] = $my_User_IP;
$CurrUsrArray[4] = session_id();
$LiteEdition = $CurrUsrArray[5];
$VOIDENABLED = $CurrUsrArray[6];
$MASTERSRVURL = $CurrUsrArray[7];
$SUBSHOPSRVURLS = $CurrUsrArray[8];
$FUTUREORDERPREPARETIME = $CurrUsrArray[9];
$SUPERADMIN_FEATURE = $CurrUsrArray[10];
$SUPERADMIN_ACTIVATED = $CurrUsrArray[11];
$AUTO_LOGIN = $CurrUsrArray[12];
$AUTO_LOGIN_USER = $CurrUsrArray[13];
$AUTO_LOGIN_PSWD = $CurrUsrArray[14];
$CURRCSSTHEME = $CurrUsrArray[15];
$TAMEIAKH_CONNECTED  = $CurrUsrArray[16];
$PAROXOSID  = $CurrUsrArray[17];
$TAMEIAKH_MAT  = $CurrUsrArray[18];

if($TAMEIAKH_MAT=="1"){$TAMEIAKH_CONNECTED="0";}


$NUMOFLISTLINES = 15;




$_SESSION['usr_id'] = $currentusrid;

$_SESSION['cust_id'] = "1";



echo '<!DOCTYPE html>';
echo '<head>';
echo '<title>RSystem gen3 WebApp</title>';

echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo "<meta http-equiv=\"Content-Security-Policy\" content=\"default-src * gap: ws: https://ssl.gstatic.com;style-src * 'unsafe-inline' 'self' data: blob:;script-src * 'unsafe-inline' 'unsafe-eval' data: blob:;img-src * data: 'unsafe-inline' 'self' content:;media-src mediastream;\">";
echo "<meta name=\"format-detection\" content=\"telephone=no\">";
echo " <meta name=\"msapplication-tap-highlight\" content=\"no\">";
//echo "<meta name=\"viewport\" content=\"user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, width=device-width\" value=\"27-12-2017\">";
echo '<script type="text/javascript">var LOGIN_UNAME = "'.$currUserName.'"; </script>';
echo '<script type="text/javascript">var USER_ID = "'.$currentusrid.'"; </script>';
echo '<script type="text/javascript">var NUMOFLISTLINES = "'.$NUMOFLISTLINES.'"; </script>';
echo '<script type="text/javascript">var VOIDENABLED = "'.$VOIDENABLED.'"; </script>';
echo '<script type="text/javascript">var MASTERSRVURL = "'.$MASTERSRVURL.'"; </script>';
echo '<script type="text/javascript">var SUBSHOPSRVURLS = "'.$SUBSHOPSRVURLS.'"; </script>';
echo '<script type="text/javascript">var CURRUSERLEVEL = "'.$CurrUserLevel.'"; </script>';
echo '<script type="text/javascript">var FUTUREORDERPREPARETIME = "'.$FUTUREORDERPREPARETIME.'"; </script>';
echo '<script type="text/javascript">var LITEEDITION = "'.$LiteEdition.'"; </script>';
echo '<script type="text/javascript">var AUTOLOGIN = "'.$AUTO_LOGIN.'"; </script>';
echo '<script type="text/javascript">var AUTOLOGINUSER = "'.$AUTO_LOGIN_USER.'"; </script>';
echo '<script type="text/javascript">var AUTOLOGINPSWD = "'.$AUTO_LOGIN_PSWD.'"; </script>';
echo '<script type="text/javascript">var CURRCSSTHEEME = "'.$CURRCSSTHEME.'"; </script>';
echo '<script type="text/javascript">var TAMEIAKH_CONNECTED = "'.$TAMEIAKH_CONNECTED.'"; </script>';
echo '<script type="text/javascript">var PAROXOSID = "'.$PAROXOSID.'"; </script>';
echo '<script type="text/javascript">var TAMEIAKH_MAT = "'.$TAMEIAKH_MAT.'"; </script>';






echo '<script src="js/jquery-3.7.1.js" type="text/javascript"></script>';



echo '<script src="js/jquery-ui.min.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/jquery-ui.min.css" />';



echo '<script src="js/jquery.ui.timepicker.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/jquery.ui.timepicker.css" />';


echo '<link rel="stylesheet" type="text/css" href="js/keyboard.css" />';
echo '<script type="text/javascript" src="js/jquery-keyboard-min.js" ></script>';
echo '<script type="text/javascript" src="js/jquery-keyboard-greek.js" ></script>';

echo '<link rel="stylesheet" type="text/css" href="js/jquery.simplecolorpicker.css" />';
echo '<script type="text/javascript" src="js/jquery.simplecolorpicker.js" ></script>';

echo '<script src="js/index.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/style.css" />';

echo '<link rel="icon" type="image/png"  href="img/rsystemicon.png">';




echo '<script src="js/d3.min.js" type="text/javascript"></script>';    //d3 version5  compatible with c3
echo '<script src="js/c3.min.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/c3.min.css" />';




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
echo '<div class="MenuItem MenuItem_Sales"  onClick="tab10();"><div id="nav_pos" class="MenuItemStr">Πωλήσεις</div></div>';
echo '<div class="MenuItem MenuItem_Items"  onClick="tab20();"><div id="nav_items" class="MenuItemStr">Είδη</div></div>';
echo '<div class="MenuItem MenuItem_Customers"  onClick="tab30();"><div id="nav_customers" class="MenuItemStr">Πελάτες</div></div>';
if($LiteEdition=="0"){
    echo '<div class="MenuItem MenuItem_Reports"  onClick="tab40();"><div id="nav_reports" class="MenuItemStr">Reports</div></div>';
}//end if($LiteEdition=="0"){
echo '<div class="MenuItem MenuItem_Config"  onClick="tab90();"><div id="nav_settings" class="MenuItemStr">Ρυθμίσεις</div></div>';
echo '<div class="MenuItem MenuItem_About"  onClick="tab99();"><div id="nav_about" class="MenuItemStr">About</div></div>';
echo '</div>';   //MenuContainer
//-------------Main Menu   END --------------------------------------------------------





echo '<div id="init_sales" class="MainPrgdiv">';
echo '<div class="subMenuItem"  onClick="tab100();"><div class="subMenuItemStr">Πωλήσεις Εντός</div></div>';
echo '<div class="subMenuItem"  onClick="tab102();"><div class="subMenuItemStr">Delivery</div></div>';
echo '<div class="subMenuItem"  onClick="tab103();"><div class="subMenuItemStr">TakeAway</div></div>';

echo '<div class="subMenuItem"  onClick="tab105();"><div class="subMenuItemStr">Τιμολόγιο από Απόδειξη</div></div>';




if($SUPERADMIN_FEATURE=="1" && $LiteEdition=="0"){
    //echo '<div class="subMenuItem"  onClick="tab110();"><div class="subMenuItemStr">Πληρωμές Τραπ.</div></div>';
    
    echo '<div class="subMenuItem"  onClick="tab112();"><div class="subMenuItemStr">Πληρωμές Παραστατικών</div></div>';
    
    echo '<div class="subMenuItem"  onClick="tab114();"><div class="subMenuItemStr">POS Payments</div></div>';
    
    
    echo '<div class="subMenuItem"  onClick="tab116();"><div class="subMenuItemStr">Εκκρεμή Δ.Παραγγ. (Πάροχος)</div></div>';
    
    
    
    
    
    
    echo '<div class="subMenuItem"  onClick="tab120();"><div class="subMenuItemStr">Κλείσιμο Ημέρας</div></div>';
    if($VOIDENABLED=="1"){
    echo '<div class="subMenuItem"  onClick="tab130();"><div class="subMenuItemStr">Ακυρωτικά - Πιστωτικά</div></div>';
    }
}

echo '<div class="subMenuItem"  onClick="tab140();"><div class="subMenuItemStr">Waiter Calls</div></div>';



if($LiteEdition=="0"){
    echo '<div class="subMenuItem"  onClick="tab150();"><div class="subMenuItemStr">Cloud Connector</div></div>';
    echo '<div class="subMenuItem"  onClick="tab180();"><div class="subMenuItemStr">MyData - Πάροχος</div></div>';
}//end if($LiteEdition=="0"){






echo '</div>';


echo '<div id="init_items" class="MainPrgdiv">';
if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab200();"><div class="subMenuItemStr">Groups Ειδών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab202();"><div class="subMenuItemStr">Κατηγορίες Ειδών</div></div>';
}

echo '<div class="subMenuItem"  onClick="tab204();"><div class="subMenuItemStr">Είδη</div></div>';

if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab210();"><div class="subMenuItemStr">Κατηγορίες Remarks</div></div>';
}
echo '<div class="subMenuItem"  onClick="tab212();"><div class="subMenuItemStr">Remarks</div></div>';
echo '<div class="subMenuItem"  onClick="tab214();"><div class="subMenuItemStr">Ανάθεση Remarks</div></div>';
if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab220();"><div class="subMenuItemStr">Τιμοκατάλογοι</div></div>';
}
echo '<div class="subMenuItem"  onClick="tab222();"><div class="subMenuItemStr">Τιμές Ειδών</div></div>';
echo '<div class="subMenuItem"  onClick="tab224();"><div class="subMenuItemStr">Τιμές Remarks</div></div>';
echo '<div class="subMenuItem"  onClick="tab230();"><div class="subMenuItemStr">Μερίδες</div></div>';

echo '</div>';




echo '<div id="init_customers" class="MainPrgdiv">';
echo '<div class="subMenuItem"  onClick="tab300();"><div class="subMenuItemStr">Στοιχεία Πελατών</div></div>';
echo '<div class="subMenuItem"  onClick="tab310();"><div class="subMenuItemStr">Εισερχ.Κλήσεις</div></div>';
    if($SUPERADMIN_FEATURE=="1" && $LiteEdition=="0"){
        echo '<div class="subMenuItem"  onClick="tab320();"><div class="subMenuItemStr">Κινήσεις Πελατών</div></div>';
        echo '<div class="subMenuItem"  onClick="tab330();"><div class="subMenuItemStr">Υπόλοιπα Πελατών</div></div>';
        echo '<div class="subMenuItem"  onClick="tab340();"><div class="subMenuItemStr">Καρτέλες Πελατών</div></div>';
    }
echo '</div>';

    
    
if($LiteEdition=="0"){
echo '<div id="init_reports" class="MainPrgdiv">';
if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab400();"><div class="subMenuItemStr">Ζ Report</div></div>';
    echo '<div class="subMenuItem"  onClick="tab402();"><div class="subMenuItemStr">Κλείσιμο Σερβιτόρων</div></div>';
    echo '<div class="subMenuItem"  onClick="tab404();"><div class="subMenuItemStr">Ανοικτά Tραπέζια- Εκδ.Παραστατικά</div></div>';
    echo '<div class="subMenuItem"  onClick="tab410();"><div class="subMenuItemStr">Λογιστική Κατάσταση</div></div>';
    echo '<div class="subMenuItem"  onClick="tab412();"><div class="subMenuItemStr">Λογιστική Κατάσταση (Συνοπτική)</div></div>';
    echo '<div class="subMenuItem"  onClick="tab412();"><div class="subMenuItemStr">Συγκεντρωτική Τιμολογίων</div></div>';
    echo '<div class="subMenuItem"  onClick="tab420();"><div class="subMenuItemStr">Παραστατικά</div></div>';
    echo '<div class="subMenuItem"  onClick="tab422();"><div class="subMenuItemStr">Παραγγελίες</div></div>';
    echo '<div class="subMenuItem"  onClick="tab430();"><div class="subMenuItemStr">Export Data</div></div>';
    echo '<div class="subMenuItem"  onClick="tab440();"><div class="subMenuItemStr">Στατιστικά Ειδών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab442();"><div class="subMenuItemStr">Στατιστικά Πελατών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab444();"><div class="subMenuItemStr">Στατιστικά Τραπεζιών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab446();"><div class="subMenuItemStr">Στατ. Ειδών-Σερβιτόρων</div></div>';
    echo '<div class="subMenuItem"  onClick="tab448();"><div class="subMenuItemStr">Στατ. Ειδών-Πελατών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab450();"><div class="subMenuItemStr">Χρόνοι Παραμονής</div></div>';
    echo '<div class="subMenuItem"  onClick="tab452();"><div class="subMenuItemStr">Πωλήσεις Ανά Ώρα</div></div>';
    echo '<div class="subMenuItem"  onClick="tab470();"><div class="subMenuItemStr">Κατ. Ελέγχου</div></div>';
    echo '<div class="subMenuItem"  onClick="tab480();"><div class="subMenuItemStr">MyData</div></div>';
    
}else{
    require ("norights.php");  
}
echo '</div>';

}//end if($LiteEdition=="0"){





echo '<div id="init_settings" class="MainPrgdiv">';

if($LiteEdition=="0"){
    echo '<div class="subMenuItem"  onClick="tab900();"><div class="subMenuItemStr">Γενικές Παράμετροι</div></div>';
    echo '<div class="subMenuItem"  onClick="tab902();"><div class="subMenuItemStr">Χρήστες</div></div>';
}

echo '<div class="subMenuItem"  onClick="tab905();"><div class="subMenuItemStr">Άδειες Χρήσης</div></div>';

if($LiteEdition=="0"){
    echo '<div class="subMenuItem"  onClick="tab910();"><div class="subMenuItemStr">Εκτυπωτές</div></div>';
}



echo '<div class="subMenuItem"  onClick="tab912();"><div class="subMenuItemStr">Εκτυπώσεις Κουζίνας</div></div>';
echo '<div class="subMenuItem"  onClick="tab913();"><div class="subMenuItemStr">Extra Εκτυπ. Κουζίνας</div></div>';

if($LiteEdition=="0" && $SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab914();"><div class="subMenuItemStr">Εκτυπώσεις Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab920();"><div class="subMenuItemStr">Πόστα Τραπεζιών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab922();"><div class="subMenuItemStr">Τραπέζια</div></div>';
    echo '<div class="subMenuItem"  onClick="tab924();"><div class="subMenuItemStr">Πλάνο Τραπεζιών</div></div>';
}


echo '<div class="subMenuItem"  onClick="tab930();"><div class="subMenuItemStr">Σερβιτόροι</div></div>';

echo '<div class="subMenuItem"  onClick="tab931();"><div class="subMenuItemStr">Συντ.ΦΠΑ</div></div>';


echo '<div class="subMenuItem"  onClick="tab932();"><div class="subMenuItemStr">Τμήματα Ταμειακών</div></div>';

echo '<div class="subMenuItem"  onClick="tab934();"><div class="subMenuItemStr">Τρόποι Πληρωμής</div></div>';
echo '<div class="subMenuItem"  onClick="tab936();"><div class="subMenuItemStr">Συσκευές POS</div></div>';
echo '<div class="subMenuItem"  onClick="tab938();"><div class="subMenuItemStr">POS Vendors</div></div>';





if($LiteEdition=="0" && $SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab940();"><div class="subMenuItemStr">Data Sync</div></div>';
    echo '<div class="subMenuItem"  onClick="tab942();"><div class="subMenuItemStr">iHost Logs</div></div>';
    echo '<div class="subMenuItem"  onClick="tab950();"><div class="subMenuItemStr">Groups Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab952();"><div class="subMenuItemStr">Τύποι Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab954();"><div class="subMenuItemStr">Σειρές Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab980();"><div class="subMenuItemStr">RSystem3Cloud Update</div></div>';
    echo '<div class="subMenuItem"  onClick="tab990();"><div class="subMenuItemStr">RSystem2 Data Import</div></div>';
    echo '<div class="subMenuItem"  onClick="tab992();"><div class="subMenuItemStr">Backup Database</div></div>';
    
}


echo '<div class="subMenuItem"  onClick="tab998();"><div class="subMenuItemStr">Stress Test</div></div>';

echo '<div class="subMenuItem"  onClick="tab999();"><div class="subMenuItemStr">Γενική Διαγραφή Δεδομένων</div></div>';


echo '</div>';


/*
if($LiteEdition=="0"){


echo '<div class="subMenuItem"  onClick="tab900();"><div class="subMenuItemStr">Γενικές Παράμετροι</div></div>';
echo '<div class="subMenuItem"  onClick="tab902();"><div class="subMenuItemStr">Χρήστες</div></div>';

echo '<div class="subMenuItem"  onClick="tab905();"><div class="subMenuItemStr">Άδειες Χρήσης</div></div>';

echo '<div class="subMenuItem"  onClick="tab910();"><div class="subMenuItemStr">Εκτυπωτές</div></div>';
echo '<div class="subMenuItem"  onClick="tab912();"><div class="subMenuItemStr">Εκτυπώσεις Κουζίνας</div></div>';
echo '<div class="subMenuItem"  onClick="tab913();"><div class="subMenuItemStr">Extra Εκτυπ. Κουζίνας</div></div>';
if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab914();"><div class="subMenuItemStr">Εκτυπώσεις Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab920();"><div class="subMenuItemStr">Πόστα Τραπεζιών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab922();"><div class="subMenuItemStr">Τραπέζια</div></div>';
    echo '<div class="subMenuItem"  onClick="tab924();"><div class="subMenuItemStr">Πλάνο Τραπεζιών</div></div>';
}
echo '<div class="subMenuItem"  onClick="tab930();"><div class="subMenuItemStr">Σερβιτόροι</div></div>';
if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab940();"><div class="subMenuItemStr">Data Sync</div></div>';
    echo '<div class="subMenuItem"  onClick="tab942();"><div class="subMenuItemStr">iHost Logs</div></div>';
}

if($SUPERADMIN_FEATURE=="1"){
    echo '<div class="subMenuItem"  onClick="tab950();"><div class="subMenuItemStr">Groups Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab952();"><div class="subMenuItemStr">Τύποι Παραστατικών</div></div>';
    echo '<div class="subMenuItem"  onClick="tab954();"><div class="subMenuItemStr">Σειρές Παραστατικών</div></div>';
}



echo '<div class="subMenuItem"  onClick="tab980();"><div class="subMenuItemStr">RSystem3Cloud Update</div></div>';


echo '<div class="subMenuItem"  onClick="tab990();"><div class="subMenuItemStr">RSystem2 Data Import</div></div>';

echo '<div class="subMenuItem"  onClick="tab992();"><div class="subMenuItemStr">Backup Database</div></div>';

echo '<div class="subMenuItem"  onClick="tab999();"><div class="subMenuItemStr">Γενική Διαγραφή Δεδομένων</div></div>';


}//end if($LiteEdition=="0"){

*/




echo '<div id="sales_inside" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 0){	 require_once("sales_inside.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="pos_new" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_new.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="pos_delivery" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_delivery.php");     } else {   require ("norights.php");    }
echo '</div>';




/*
echo '<div id="pos_newTakeaway" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newTakeaway.php");     } else {   require ("norights.php");    }
echo '</div>';
*/

echo '<div id="pos_newremarks" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newremarks.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="pos_newinvoice" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newinvoice.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="pos_newpay" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newpay.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="pos_newview" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newview.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="pos_newtblmove" class="POSDiv">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newtblmove.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="pos_newmsg" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newmsg.php");     } else {   require ("norights.php");    }
echo '</div>';





echo '<div id="pos_newnotblacc" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newnotblacc.php");     } else {   require ("norights.php");    }
echo '</div>';




echo '<div id="pos_newreceiptall" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 4){	 require_once("pos_newreceiptall.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="pos_newpayall" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 4){	 require_once("pos_newpayall.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="pos_newchgwaiter" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 4){	 require_once("pos_newchgwaiter.php");     } else {   require ("norights.php");    }
echo '</div>';



echo '<div id="sales_delivery" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 0){	 require_once("sales_delivery.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="sales_takeaway" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 0){	 require_once("sales_takeaway.php");     } else {   require ("norights.php");    }
echo '</div>';

/*
 * DEPRICIATED
echo '<div id="pos_newpoppay" class="POSDivOverlap">';
if (intval($CurrUserLevel) > 0){	 require_once("pos_newpoppay.php");     } else {   require ("norights.php");    }
echo '</div>';
*/

echo '<div id="sales_payments" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_payments.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="sales_timologio" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_timologio.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="sales_parpayments" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_parpayments.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="sales_pospayments" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_pospayments.php");     } else {   require ("norights.php");    }
echo '</div>';


//**
echo '<div id="sales_pendingdap" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_pendingdap.php");     } else {   require ("norights.php");    }
echo '</div>';



if($VOIDENABLED=="1"){
echo '<div id="sales_canclelations" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_canclelations.php");     } else {   require ("norights.php");    }
echo '</div>';
}


echo '<div id="sales_waitercalls" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 2){	 require_once("sales_waitercalls.php");     } else {   require ("norights.php");    }
echo '</div>';





if($LiteEdition=="0"){
    
    echo '<div id="sales_closeday" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("sales_closeday.php");     } else {   require ("norights.php");    }
    echo '</div>';
    

    echo '<div id="sales_cloudconnector" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 2){	 require_once("sales_cloudconnector.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    echo '<div id="sales_mydata" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 2){	 require_once("sales_mydata.php");     } else {   require ("norights.php");    }
    echo '</div>';
}








echo '<div id="items_groups" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_groups.php");     } else {   require ("norights.php");    }
echo '</div>';
echo '<div id="items_cats" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_cats.php");     } else {   require ("norights.php");    }
echo '</div>';
echo '<div id="items_items" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_items.php");     } else {   require ("norights.php");    }
echo '</div>';




echo '<div id="items_remarkcats" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_remarkcats.php");     } else {   require ("norights.php");    }
echo '</div>';
echo '<div id="items_remarks" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_remarks.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="items_itemremarks" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_itemremarks.php");     } else {   require ("norights.php");    }
echo '</div>';



echo '<div id="items_pricelists" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 5){	 require_once("items_pricelists.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="items_itemprices" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_itemprices.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="items_remarkprices" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_remarkprices.php");     } else {   require ("norights.php");    }
echo '</div>';


echo '<div id="items_portions" class="MainPrgdiv">';
if (intval($CurrUserLevel) >= 5){	 require_once("items_portions.php");     } else {   require ("norights.php");    }
echo '</div>';









echo '<div id="cust_data" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 0){	 require_once("cust_data.php");     } else {   require ("norights.php");    }
echo '</div>';

echo '<div id="cust_phonecalls" class="MainPrgdiv">';
if (intval($CurrUserLevel) > 0){	 require_once("cust_phonecalls.php");     } else {   require ("norights.php");    }
echo '</div>';






if($LiteEdition=="0"){
echo '<div id="cust_kiniseis" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 4){	 require_once("cust_kiniseis.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="cust_balances" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 4){	 require_once("cust_balances.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    //cust_karteles
    echo '<div id="cust_karteles" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 4){	 require_once("cust_karteles.php");     } else {   require ("norights.php");    }
    echo '</div>';
    

    
    echo '<div id="rep_zreport" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_zreport.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_waiters" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_waiters.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_opentables" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_opentables.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_exportdata" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_exportdata.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_logistiki" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_logistiki.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_logistiki2" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_logistiki2.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_statitems" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_statitems.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    //rep_statcustomers
    echo '<div id="rep_statcustomers" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_statcustomers.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    //rep_statcustomers
    echo '<div id="rep_stattables" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_stattables.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    //rep_statwitems
    echo '<div id="rep_statwitems" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_statwitems.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="rep_statcustitems" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_statcustitems.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    echo '<div id="rep_srvtime" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_srvtime.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="rep_salesperhour" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_salesperhour.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
       
    echo '<div id="rep_parastatika" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_parastatika.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_orders" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_orders.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_checkall" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("rep_checkall.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="rep_mydata" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5){	 require_once("rep_mydata.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
}
    
    
    
    
    
    
    
    
    
    
    echo '<div id="cnf_general" class="MainPrgdiv">';
    
    if (intval($CurrUserLevel)> 7 && $LiteEdition=="0"){	 require_once("cnf_general.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="cnf_users" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7 && $LiteEdition=="0"){	 require_once("cnf_users.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
   
    
    echo '<div id="cnf_licencies" class="MainPrgdiv">';
    //require_once("cnf_licencies.php"); 
    if (intval($CurrUserLevel) > 8 || intval($CurrUserLevel)==(-1)){	 require_once("cnf_licencies.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    echo '<div id="cnf_printers" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_printers.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="cnf_print_kitchen" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_print_kitchen.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_print_kitchen2" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_print_kitchen2.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_print_parast" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7 && $LiteEdition=="0"){	 require_once("cnf_print_parast.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
       
    echo '<div id="cnf_rest_posts" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_rest_posts.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    echo '<div id="cnf_rest_tables" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_rest_tables.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_rest_plan" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_rest_plan.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    echo '<div id="cnf_rest_waiters" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_rest_waiters.php");     } else {   require ("norights.php");    }
    echo '</div>';

    echo '<div id="cnf_vat" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_vat.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_tameiakideps" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_tameiakideps.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    echo '<div id="cnf_paytypes" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_paytypes.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_posdevices" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_posdevices.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_posvendors" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7){	 require_once("cnf_posvendors.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    // /cnf_datasync
    echo '<div id="cnf_datasync" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8  && $LiteEdition=="0"){	 require_once("cnf_datasync.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_ihostlogs" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 5  && $LiteEdition=="0"){	 require_once("cnf_ihostlogs.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    
    
    
    echo '<div id="cnf_pargroups" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_pargroups.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_partypes" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_partypes.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    echo '<div id="cnf_parseires" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 7  && $LiteEdition=="0"){	 require_once("cnf_parseires.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    
    
    
    
    //cnf_rs3cloudupd
    echo '<div id="cnf_rs3cloudupd" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8  && $LiteEdition=="0"){	 require_once("cnf_rs3cloudupd.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    echo '<div id="cnf_import_rsystemg2" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8  && $LiteEdition=="0"){	 require_once("cnf_import_rsystemg2.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    
    //  cnf_backupdatabase
    echo '<div id="cnf_backupdatabase" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8  && $LiteEdition=="0"){	 require_once("cnf_backupdatabase.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    
    //cnf_delldata
    echo '<div id="cnf_delldata" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8){	 require_once("cnf_delldata.php");     } else {   require ("norights.php");    }
    echo '</div>';
    
    
    
    // /cnf_stresstest
    echo '<div id="cnf_stresstest" class="MainPrgdiv">';
    if (intval($CurrUserLevel) > 8  && $LiteEdition=="0"){	 require_once("cnf_stresstest.php");     } else {   require ("norights.php");    }
    echo '</div>';
    




echo '<div id="about" class="MainPrgdiv">';
require_once 'about.php';
echo '</div>';


echo '</div>';   //MainArea


echo '<div id="myPopUpWindow" class="PopUpWindow"></div>';
//echo '<div id="myDialog"><a>DialogText</a></div>';





echo '<div id="VALIDATE_PopUpWindow" class="PopUpWindowData" style="height:300px;">';
echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="VALIDATE_PUP_TopTitle" >RSystem Validation</div>';
echo  '<div class="PopUpWindowDataTopClose" id="VALIDATE_PUP_TopCloseID"></div>';
echo  '</div>';
echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Message:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="VALIDATE_PUP_MSG" readonly/></div>';
echo '</div>';

echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="VALIDATE_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="VALIDATE_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //VALIDATE_PUP_
//-------------Login Window   END ----------------------------------------------------




echo '</div>';   //AppArea
echo '</div>';   //OuterAppArea
echo '</body>';

//echo '<iframe id="myiframe" style="visibility:hidden; position:absolute; top:50px; left:1350px; width:2500px; height:3000px; z-index:-1;  overflow:visible; "></iframe>';

echo '</html>';


?>