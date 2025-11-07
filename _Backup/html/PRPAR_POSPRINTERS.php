<?php










//###########################################################################################################
//################################ NORMAL PARASTATIKA    737GREEK   #########################################
//###########################################################################################################

if($CurrParTypeIsTameiaki=="0"   && ($printerTypeId=="1" || $printerTypeId=="6") ){
    
    //  if( $debugONlog == "1"){   error_log("PARASTATIKA 737GREEK   ++++++++++++++++++++++++",0);  }
    
    
    
    if($debugONPrintParast=="1" ){
        $debugTXT = "RSF PRINTparastatiko PARASTATIKA 737GREEK  PRPAR_POSPRINTERS  ++++++++++++++++++++++++++++++++++++++++++++++++++++ ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
        $debugTXT = "RSF PRINTparastatiko   CurrParMyDataType:$CurrParMyDataType  directMyData:$directMyData   Paroxos:$Paroxos";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
    }
    
    
    
    //  if($directMyData=="1"  ||  $Paroxos=="1"){
    
    
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PRINT_ZEROLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    $OPENTABLE_TOTAL = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'OPENTABLE_TOTAL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $OPENTABLE_TOTAL = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ANALYSIFPA_ONLIANIKI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ANALYSIFPA_ONLIANIKI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
    $rs100->free();
    
    
    $NOTE_EXTRAORDERS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NOTE_EXTRAORDERS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $NOTE_EXTRAORDERS = $row100[1];     }
    $rs100->free();
    
    
    
    $QTY_FIRST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'QTY_FIRST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $QTY_FIRST = $row100[1];     }
    $rs100->free();
    
    
    
    
    $BIG_VAT_ANALYSIS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIG_VAT_ANALYSIS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIG_VAT_ANALYSIS = $row100[1];     }
    $rs100->free();
    
    
    
    $BIGTBLNUM_ONPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIGTBLNUM_ONPARAST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIGTBLNUM_ONPARAST = $row100[1];     }
    $rs100->free();
    
    
    $PARLINES_DOUBLEHEIGHT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PARLINES_DOUBLEHEIGHT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PARLINES_DOUBLEHEIGHT = $row100[1];     }
    $rs100->free();
    
    
    $LOGO_DOUBLEHEIGHT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'LOGO_DOUBLEHEIGHT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LOGO_DOUBLEHEIGHT = $row100[1];     }
    $rs100->free();
    
    
    
    
    $PARAST_ENDNOCUT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PARAST_ENDNOCUT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PARAST_ENDNOCUT = $row100[1];     }
    $rs100->free();
    
    
    
    
    //BIG_PARASTNAME
    $BIG_PARASTNAME = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIG_PARASTNAME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIG_PARASTNAME = $row100[1];     }
    $rs100->free();
    
    
    
    if($PAROXOSID>1){
        $PRINT_ZEROLINES="0";
        $OPENTABLE_TOTAL = "0";
        $ANALYSIFPA_ONLIANIKI = "0";
    }
    
    
    
    
    $ADVERT_QRCODE = "0";
    $QRCODE_CONTENT = "NONE";
    
    
    
    $IS_EXTRAORDER="0";
    
    
    if($NOTE_EXTRAORDERS == "1"){
        $numOfOrdersInAccount=0;
        $sql05 = "SELECT count(id), max(id) FROM parastatika WHERE fk_accounts>0 AND fk_accounts=$currParAccId AND fk_parseires=$currParSeiraId" ;
        
        if($debugONPrintParast=="1" ){
            $debugTXT = "RS PRINTparastatiko  sql05:  $sql05";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        
        
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
        $rs05->free();
        
        if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
    }
    

    
    $outText="";
    
    
    
    
    if($BIGTBLNUM_ONPARAST=="1"){
        $outText  .= "\n";
        $outText  .= '------------------------------------------'."\n";
        
        
        $outText  .= chr(27).chr(33).chr(255);
        $outText  .= fixUTF8StringFor437Printer("Τραπ:    ".$CurrParTableName);
        if($IS_EXTRAORDER=="1"){
            $outText  .= fixUTF8StringFor437Printer("    *****");
        }
        $outText  .= "\n";
        $outText  .= chr(27).chr(33).chr(0);
        
    }
    
    
    if($LOGO_DOUBLEHEIGHT=="1"){   $outText  .= chr(27).chr(33).chr(16); }
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
            //$outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            $outText  .= $currLogoLine."\n";;
        }
    }
    $rs10->free();
    
    if($LOGO_DOUBLEHEIGHT=="1"){  $outText  .= chr(27).chr(33).chr(0); }
    
    
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  .= "\n";
    $outText  .= chr(27).chr(33).chr(0);
    
    
    
    // $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    
    if($BIG_PARASTNAME=="1"){
        $outText  .= chr(27).chr(33).chr(255);
        $outText  .=$currParName."\n";
        
        if($isOriginalOrReprint=="0"){
            $outText  .=" ( ΑΝΤΙΓΡΑΦΟ - COPY )\n";
        }
        
        $outText  .= chr(27).chr(33).chr(0);
        
        
        
    }else{
        $outText  .=    sprintf("%-35s",$currParName)."\n";
        if($isOriginalOrReprint=="0"){
            $outText  .=" ( ΑΝΤΙΓΡΑΦΟ - COPY )\n";
        }
    }
    
    
    
    
    $outText  .=    "Αρ:". sprintf("%8s",$currParNum)."   Σειρά:".sprintf("%-10s",$CurrParSeiraStr)."\n";
    
    if($CurrParMyDataType=="8.6"){
        $outText  .= chr(27).chr(33).chr(255);
        // $outText  .= chr(27).chr(33).chr(16);
    }
    
    
    if($CurrParEAFDSScode=="188" && $IS_EXTRAORDER=="1"){
        $outText  .=  "Ημ.-ώρα: ". sprintf("%-18s",$currParDttm)."   EXTRA\n";
    }else{
        $outText  .=    "Ημ.-ώρα: ". sprintf("%-18s",$currParDttm)."\n";
    }
    
    if($CurrParMyDataType=="8.6"){
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    
    if($CurrParIsInvoice=="1"){
        $outText  .= "Επωνυμία: ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustName))."\n";
        $outText  .= "Επάγγ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustProff))."\n";
        $outText  .= "Διεύθ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustAddress))."\n";
        $outText  .= "Πόλη    : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustCity))."\n";
        $outText  .= "ΑΦΜ     : ". sprintf("%-11s",fixUTF8StringFor437Printer($CurrParCustAFM)) ."  ΔΟΥ:".  sprintf("%-12s",fixUTF8StringFor437Printer($CurrParCustDOY))."\n";
    }
    if($CurrParIsInvoice=="0" && $CurrParCustId!="1"){
        $outText  .= "Επωνυμία: ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustName))."\n";
        $outText  .= "Διεύθ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustAddress))."\n";
    }
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("ΤΡΑΠΕΖΙ: "). sprintf("%-31s",fixUTF8StringFor437Printer($CurrParTableName))."\n";
    $outText  .= chr(27).chr(33).chr(0);
    
    
    //$outText  .= "Σερβιτ:  ". sprintf("%-31s",fixUTF8StringFor437Printer($CurrParWaiterName))."\n";
    $outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";
    
    //$outText  .= "Σχετ Παρ: ". sprintf("%-31s",$CurrParRelevant)."\n";
    $outText  .= "Σχετ Παρ: ". $CurrParRelevant."\n";
    
    
    
    
    
    
    
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    if($QTY_FIRST=="0"){
        $outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
    }else{
        $outText  .= 'ΠΟΣ   ΕΙΔΟΣ                 ΑΞΙΑ       ΦΠΑ'."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    
    $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";
    if($PRINT_ZEROLINES=="0"){
        $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
        
    }
    
    // if( $debugONlog == "1"){   error_log("PARASTATIKA 737GREEK  sql20 : $sql20",0);  }
    
    $rs20 = $conn->query($sql20);
    
    if($PARLINES_DOUBLEHEIGHT=="1"){   $outText  .= chr(27).chr(33).chr(16); }
    
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        
        
        
        if($QTY_FIRST=="0"){
            $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }else{
            $outText  .=  sprintf("%7.3f", $parlineQty)." ".sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ";
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }
        
        
        
    }
    
    if($PARLINES_DOUBLEHEIGHT=="1"){  $outText  .= chr(27).chr(33).chr(0); }
    
    $rs20->free();
    
    
    //Totals Part -------------------------------------------------------------------------
    
    $ParastTotal = "0";
    $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $ParastTotal = $row25[1];
    }
    $rs25->free();
    //$outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    
    $TOTAL_DESCR = "ΣΥΝΟΛΟ";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='TOTAL_DESCR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TOTAL_DESCR = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    if($CurrParMyDataType!="8.6" || $OPENTABLE_TOTAL=="1"){   //IF NOT DELTIO PARAGGELIAS
        $outText  .= '------------------------------------------'."\n";
        $outText  .= chr(27).chr(33).chr(16);
        $outText  .= fixUTF8StringFor437Printer($TOTAL_DESCR).":               ".sprintf("%6.2f", $ParastTotal)."\n";
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    // Analysi FPA Part -------------------------------------------------------------------------
    if(  ($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1")) && $BIG_VAT_ANALYSIS=="0"){
        // if($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1" && $CurrParEAFDSScode=="188")){
        
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        // if( $debugONlog == "1"){   error_log("PARASTATIKA 737GREEK  sql30 : $sql30",0);  }
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
            $outText  .= sprintf("%6.2f", $fteo) ."  ";
            $outText  .= sprintf("%6.2f", $posoFPA) ."  ";
            $outText  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
    }
    
    
    
    if($ANALYSIFPA_ONLIANIKI=="1" && $BIG_VAT_ANALYSIS=="1"){
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ% -> ΣΥΝΟΛΟ)" ."\n";
        $outText  .= chr(27).chr(33).chr(16);
        
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        // if( $debugONlog == "1"){   error_log("PARASTATIKA 737GREEK  sql30 : $sql30",0);  }
        
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
            $outText  .=  "  ->  ";
            $outText  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    
    
    
    
    //FOOTER Part -------------------------------------------------------------------------
    $RECEIPT_FOOTER_TEXT = "_";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
    $rs100->free();
    $outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    if($CurrParMyDataType=="8.6"){
        
        
        if($debugONPrintParast=="1" ){
            $debugTXT = "RSF PRINTparastatiko   DELTIO PARAGGELIAS .................";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        
        
        $outText.= fixUTF8StringFor437Printer("ΤΟ ΠΑΡΟΝ ΕΙΝΑΙ ΠΛΗΡΟΦΟΡΙΑΚΟ ΣΤΟΙΧΕΙΟ ΚΑΙ ΔΕΝ")."\n";
        $outText.= fixUTF8StringFor437Printer("AΠΟΤΕΛΕΙ ΝΟΜΙΜΗ ΦΟΡΟΛΟΓΙΚΗ ΑΠΟΔΕΙΞΗ-ΤΙΜΟΛΟΓΙΟ.")."\n";
        $outText.= fixUTF8StringFor437Printer("THE PRESENT DOCUMENT IS ISSUED ONLY FOR")."\n";
        $outText.= fixUTF8StringFor437Printer("INFORMATION PURPOSES AND DOES NOT STAND")."\n";
        $outText.= fixUTF8StringFor437Printer("FOR A VALID TAX RECEIPT-INVOICE.")."\n";
        $outText.= '------------------------------------------'."\n";
        
    }
    
    
    
    
    
    
    
    $outText  .= chr(27).chr(33).chr(16);
    $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_%' order BY `param`";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $currFotter= $row90[1];
        if((strlen($currFotter))>2){
            //array_push($FooterArr, $row90);
            $outText  .= $currFotter."\n";
        }
    }
    $rs90->free();
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    if($CurrParTableName=="DELIVERY" && $CurrParCustId!="1"){
        
        $sql92 = "SELECT id,person,address,area,city,deliveryremarks,floor,ringname  FROM customers WHERE id='$CurrParCustId'";
        $rs92 = $conn->query($sql92);
        while ($row92 = $rs92->fetch_array(MYSQLI_NUM)) {
            $DLVperson= $row92[1];
            $DLVaddress= $row92[2];
            $DLVarea= $row92[3];
            $DLVcity = $row92[4];
            $DLVremarks= $row92[5];
            $DLVfloor= $row92[6];
            $DLVringname= $row92[7];
        }
        
        
        $rs92->free();
        
        $DLVPhonesStr = "";
        $sql93 = "SELECT id,`phone` FROM phones WHERE fk_customers='$CurrParCustId';";
        $rs93 = $conn->query($sql93);
        while ($row93 = $rs93->fetch_array(MYSQLI_NUM)) {
            $DLVPhonesStr .= $row93[1]."  ";
        }
        $rs93->free();
        
        
        $DLVParaggeliaRemarks = "";
        $sql94 = "SELECT id,remarks FROM parastatika WHERE  id = '$inParId'";
        $rs94 = $conn->query($sql94);
        while ($row94 = $rs94->fetch_array(MYSQLI_NUM)) {
            $DLVParaggeliaRemarks = $row94[1];
        }
        $rs94->free();
        
        if($DLVfloor=="0"){$DLVfloor="ΙΣΟΓΕΙΟ";}
        
        $outText  .= fixUTF8StringFor437Printer("ΣΤΟΙΧΕΙΑ DELIVERY: ")."\n";
        
        if(mb_strlen($DLVperson, 'UTF-8')>1){
            $outText  .= fixUTF8StringFor437Printer($DLVperson)."\n";
        }
        if(mb_strlen($DLVaddress, 'UTF-8')>1){     $outText  .= fixUTF8StringFor437Printer($DLVaddress)."\n";  }
        if(mb_strlen($DLVarea, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVarea)."\n";  }
        if(mb_strlen($DLVcity, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVcity)."\n";}
        if(mb_strlen($DLVremarks, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVremarks)."\n";}
        if(mb_strlen($DLVfloor, 'UTF-8')>0){$outText  .= fixUTF8StringFor437Printer("Οροφος : ").fixUTF8StringFor437Printer($DLVfloor)."\n";}
        if(mb_strlen($DLVringname, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Κουδούνι: ").fixUTF8StringFor437Printer($DLVringname)."\n";}
        if(mb_strlen($DLVPhonesStr, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Τηλ : ").fixUTF8StringFor437Printer($DLVPhonesStr)."\n";}
        // if(mb_strlen($DLVParaggeliaRemarks, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVParaggeliaRemarks)."\n";}
        
        // $outText  .= '------------------------------------------'."\n";
        
        
        
        
    }//if delivery
    
    
    
    $parRemarks = "";
    $sql94 = "SELECT id,remarks FROM parastatika WHERE  id = '$inParId'";
    $rs94 = $conn->query($sql94);
    while ($row94 = $rs94->fetch_array(MYSQLI_NUM)) {
        $parRemarks = $row94[1];
    }
    $rs94->free();
    
    if(mb_strlen($parRemarks, 'UTF-8')>2){
        $outText  .= fixUTF8StringFor437Printer($parRemarks)."\n";
        $outText  .= '------------------------------------------'."\n";
    }
    
    
    
    /*
     * $PAROXOSID
     */
    
    
    //********----MYDATA - PAROXOS QRCODE
    
    
    
    
    if($debugONPrintParast=="1" ){
        $debugTXT = "RSF PRINTparastatiko   QRCODE PART  PAROXOSID:$PAROXOSID   Paroxos:$Paroxos   directMyData:$directMyData  ParoxosError:$ParoxosError   isMyData:$isMyData";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    if($PAROXOSID>1 && $ParoxosError==1){
        $outText.= fixUTF8StringFor437Printer("Αδυναμία επικοινωνίας οντότητας με τον πάροχο (error 1)")."\n";
        $outText.= fixUTF8StringFor437Printer("Entity unable to communicate with the provider (error 1)")."\n";
        $outText.= '------------------------------------------'."\n";
        
    }
    
    if($PAROXOSID>1 && $ParoxosError==2){
        $outText.= fixUTF8StringFor437Printer("Αδυναμία επικοινωνίας του παρόχου με το myDATA (error 2)")."\n";
        $outText.= fixUTF8StringFor437Printer("Provider unable to communicate with myDATA (error 2)")."\n";
        $outText.= '------------------------------------------'."\n";
        
    }
    
    
    
    
    if($isMyData=="1"  ||  ($isParoxos=="1" && $PAROXOSID>1)){
        
        //$currParQurl= $conn->real_escape_string($currParQurl);
        //$myQrCodeSTRurl = str_replace(' ', '%20', $currParQurl);
        
        
        
        if($currParMark=="0"){$currParMark = "Απώλεια Διασύνδεσης";}
        
        if($debugONPrintParast=="1" ){
            $debugTXT = "RSF PRINTparastatiko   QRCODE PART  $currParQurl";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        $outText  .= 'Μ.ΑΡ.Κ:'.$currParMark."\n";
        
        $outText  .= 'uid:'.$currParMyDataUid."\n";
        
       
        
        
        
        
        if($Signature!=""){
            $outText  .= "Signature - Auth Code: \n";
            $outText  .=  $Signature."\n";
        }
   
        $outText  .= 'url: '.$currParQurl."\n";
        
        //$outText.= "\n";
        

        $outText  .= qrCode($currParQurl);
        
        
        // $myTestQrcodeUrl = "https://einvoiceapiuat.impact.gr/TransmissionFailure?issuerTin=EL039482602&customerTin=&customerName=ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ&invoiceType=11.10&series=ANEY&number=144&dateIssued=20250206193609&totalAmount=8.50&totalNetAmount=6.86&totalVatAmount=1.64&internalId=1962&signature=e91084dc4b11efc92766e0e40ebd6a67b3d3e4db";
        // $outText  .= qrCode($myTestQrcodeUrl);
        
        
        //$outText  .= qrCode("https://mydatapi.aade.gr/myDATA/TimologioQR/QRInfo?q=uatlux91T3Tsudt5Inu3WlwneM4YrnRV2Z0%2frdeV21kjcb3APYEL0phlJQBx5TEJ5Ttud7rgMK8ljB3Dw3GZw6R3yZiaFGficsAKdC7TeMY%3d");
        //$outText .=qrCode("https://einvoiceportaluat.impact.gr/v/EL039482602-2930460-163932C94808942AA5D12515CC214B7305DDDDD3-FF8AF599416440D4B0E3297DC8744583");
        
        
        // $outText  .= "\n";
        $outText  .= '------------------------------------------'."\n";
    }//end if $directMyData==1
    
    
    
    
    //*********************
    
    $LINES_AFTERPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LINES_AFTERPARAST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERPARAST = $row100[1];     }
    $rs100->free();
    
    
    $LinesAfterParastInt = intval($LINES_AFTERPARAST);
    for ($ln=0; $ln<= $LinesAfterParastInt; $ln++){
        $outText  .= "\n";
    }
    
    $outText  .= chr(27).chr(33).chr(0);
    
    
    $newStr3 = "";
    
    
    $newStr3 .= fixUTF8StringFor437Printer($outText);
    $newStr3.= "\n"."\n";
    if($PARAST_ENDNOCUT=="0"){
        $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    }else{
        $newStr4 = $newStr3;
    }
    
    
    
    
}//end if($CurrParTypeIsTameiaki=="0"){

//###########################################################################################################































//###########################################################################################################
//################################ NORMAL PARASTATIKA    typeid=3  #########################################
//###########################################################################################################





if($CurrParTypeIsTameiaki=="0"  && $printerTypeId=="3" ){
    // if( $debugONlog == "1"){   error_log("PARASTATIKA CP1253   ++++++++++++++++++++++++",0);  }
    
    
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko PARASTATIKA CP1253   ++++++++++++++++++++++++ ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PRINT_ZEROLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    $OPENTABLE_TOTAL = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'OPENTABLE_TOTAL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $OPENTABLE_TOTAL = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ANALYSIFPA_ONLIANIKI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ANALYSIFPA_ONLIANIKI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
    $rs100->free();
    
    
    
    $BIG_VAT_ANALYSIS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'BIG_VAT_ANALYSIS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIG_VAT_ANALYSIS = $row100[1];     }
    $rs100->free();
    
    
    
    $NOTE_EXTRAORDERS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NOTE_EXTRAORDERS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $NOTE_EXTRAORDERS = $row100[1];     }
    $rs100->free();
    
    
    
    $QTY_FIRST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'QTY_FIRST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $QTY_FIRST = $row100[1];     }
    $rs100->free();
    
    
    $IS_EXTRAORDER="0";
    
    $outText="";
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
            //$outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            $outText  .= $currLogoLine."\n";;
        }
    }
    $rs10->free();
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  .= "\n";
    $outText  .= '------------------------------------------'."\n";
    
    
    
    if($NOTE_EXTRAORDERS == "1"){
        $numOfOrdersInAccount=0;
        //  $CurrParTableName
        $sql05 = "SELECT count(t1.id),MAX(t1.id) FROM orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id
              WHERE t3.`name`='$CurrParTableName' ORDER BY t2.id DESC LIMIT 1";
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
        $rs05->free();
        
        if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
    }
    
    
    
    
    
    $outText  .=    mb_sprintfOEM("%-35s",$currParName)."\n";
    $outText  .=    "Αρ:". mb_sprintfOEM("%8s",$currParNum)."   Σειρά:".mb_sprintfOEM("%-10s",$CurrParSeiraStr)."\n";
    
    if($CurrParEAFDSScode=="188" && $IS_EXTRAORDER=="1"){
        $outText  .=  "Ημνία-ώρα:". mb_sprintfOEM("%-18s",$currParDttm)."   EXTRA\n";
    }else{
        $outText  .=    "Ημνία-ώρα:". mb_sprintfOEM("%-18s",$currParDttm)."\n";
    }
    
    if($CurrParIsInvoice=="1"){
        $outText  .= "Επωνυμία: ". mb_sprintfOEM("%-30s",$CurrParCustName)."\n";
        $outText  .= "Επάγγ.  : ". mb_sprintfOEM("%-30s", $CurrParCustProff)."\n";
        $outText  .= "Διεύθ.  : ". mb_sprintfOEM("%-30s", $CurrParCustAddress)."\n";
        $outText  .= "Πόλη    : ". mb_sprintfOEM("%-30s", $CurrParCustCity)."\n";
        $outText  .= "ΑΦΜ     : ". mb_sprintfOEM("%-11s", $CurrParCustAFM) ."  ΔΟΥ:".  mb_sprintfOEM("%-12s", $CurrParCustDOY)."\n";
    }
    if($CurrParIsInvoice=="0" && $CurrParCustId!="1"){
        $outText  .= "Επωνυμία: ". mb_sprintfOEM("%-30s", $CurrParCustName)."\n";
        $outText  .= "Διεύθ.  : ". mb_sprintfOEM("%-30s", $CurrParCustAddress)."\n";
    }
    
    $outText  .=  "ΤΡΑΠΕΖΙ: ". mb_sprintfOEM("%-31s", $CurrParTableName)."\n";
    $outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";
    $outText  .= "Σχετ Παρ: ". $CurrParRelevant."\n";
    
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    if($QTY_FIRST=="0"){
        $outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
    }else{
        $outText  .= 'ΠΟΣ   ΕΙΔΟΣ                 ΑΞΙΑ       ΦΠΑ'."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    
    $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";
    if($PRINT_ZEROLINES=="0"){
        $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    }
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        if($QTY_FIRST=="0"){
            $outText  .=  mb_sprintfOEM("%-18s", $parlineItemName) ." ".  mb_sprintfOEM("%7.3f", $parlineQty)." ";
            $outText  .= mb_sprintfOEM("%6.2f", $parlinePrice) ."  ";
            $outText  .=  mb_sprintfOEM("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }else{
            $outText  .=  mb_sprintfOEM("%7.3f", $parlineQty)." ".mb_sprintfOEM("%-18s", $parlineItemName) ." ";
            $outText  .= mb_sprintfOEM("%6.2f", $parlinePrice) ."  ";
            $outText  .=  mb_sprintfOEM("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }
    }
    $rs20->free();
    
    
    //Totals Part -------------------------------------------------------------------------
    
    $ParastTotal = "0";
    $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $ParastTotal = $row25[1];
    }
    $rs25->free();
    //$outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    
    $TOTAL_DESCR = "ΣΥΝΟΛΟ";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='TOTAL_DESCR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TOTAL_DESCR = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    if($CurrParEAFDSScode!="188" || $OPENTABLE_TOTAL=="1"){   //IF NOT DELTIO PARAGGELIAS
        $outText  .= '------------------------------------------'."\n";
        $outText  .=  $TOTAL_DESCR.":               ".mb_sprintfOEM("%6.2f", $ParastTotal)."\n";
    }
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    // Analysi FPA Part -------------------------------------------------------------------------
    if(  ($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1")) && $BIG_VAT_ANALYSIS=="0"){
        // if($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1" && $CurrParEAFDSScode=="188")){
        
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  mb_sprintfOEM("%3.1f", $posostoFpa) ."%" ;
            $outText  .= mb_sprintfOEM("%6.2f", $fteo) ."  ";
            $outText  .= mb_sprintfOEM("%6.2f", $posoFPA) ."  ";
            $outText  .= mb_sprintfOEM("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
    }
    
    
    
    
    if($ANALYSIFPA_ONLIANIKI=="1" && $BIG_VAT_ANALYSIS=="1"){
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ% -> ΣΥΝΟΛΟ)" ."\n";
        $outText  .= chr(27).chr(33).chr(16);
        
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  mb_sprintfOEM("%3.1f", $posostoFpa) ."%" ;
            $outText  .= mb_sprintfOEM("  ->  ");
            $outText  .= mb_sprintfOEM("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    //FOOTER Part -------------------------------------------------------------------------
    $RECEIPT_FOOTER_TEXT = "_";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
    $rs100->free();
    $outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    $outText  .= '------------------------------------------'."\n";
    
    $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_%' order BY `param`";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $currFotter= $row90[1];
        if((strlen($currFotter))>2){
            //array_push($FooterArr, $row90);
            $outText  .= $currFotter."\n";
        }
    }
    $rs90->free();
    
    
    
    if($CurrParTableName=="DELIVERY" && $CurrParCustId!="1"){
        
        $sql92 = "SELECT id,person,address,area,city,deliveryremarks,floor,ringname  FROM customers WHERE id='$CurrParCustId'";
        $rs92 = $conn->query($sql92);
        while ($row92 = $rs92->fetch_array(MYSQLI_NUM)) {
            $DLVperson= $row92[1];
            $DLVaddress= $row92[2];
            $DLVarea= $row92[3];
            $DLVcity = $row92[4];
            $DLVremarks= $row92[5];
            $DLVfloor= $row92[6];
            $DLVringname= $row92[7];
        }
        
        
        $rs92->free();
        
        $DLVPhonesStr = "";
        $sql93 = "SELECT id,`phone` FROM phones WHERE fk_customers='$CurrParCustId';";
        $rs93 = $conn->query($sql93);
        while ($row93 = $rs93->fetch_array(MYSQLI_NUM)) {
            $DLVPhonesStr .= $row93[1]."  ";
        }
        $rs93->free();
        
        
        $DLVParaggeliaRemarks = "";
        $sql94 = "SELECT id,remarks FROM parastatika WHERE  id = '$inParId'";
        $rs94 = $conn->query($sql94);
        while ($row94 = $rs94->fetch_array(MYSQLI_NUM)) {
            $DLVParaggeliaRemarks = $row94[1];
        }
        $rs94->free();
        
        if($DLVfloor=="0"){$DLVfloor="ΙΣΟΓΕΙΟ";}
        
        $outText  .=  "ΣΤΟΙΧΕΙΑ DELIVERY: "."\n";
        
        if(mb_strlen($DLVperson, 'UTF-8')>1){
            $outText  .=  $DLVperson."\n";
        }
        if(mb_strlen($DLVaddress, 'UTF-8')>1){     $outText  .=  $DLVaddress."\n";  }
        if(mb_strlen($DLVarea, 'UTF-8')>1){$outText  .=  $DLVarea."\n";  }
        if(mb_strlen($DLVcity, 'UTF-8')>1){$outText  .=  $DLVcity."\n";}
        if(mb_strlen($DLVremarks, 'UTF-8')>1){$outText  .=  $DLVremarks."\n";}
        if(mb_strlen($DLVfloor, 'UTF-8')>0){$outText  .=  "Οροφος : ". $DLVfloor."\n";}
        if(mb_strlen($DLVringname, 'UTF-8')>1){$outText  .=  "Κουδούνι: ". $DLVringname."\n";}
        if(mb_strlen($DLVPhonesStr, 'UTF-8')>1){$outText  .=  "Τηλ : ". $DLVPhonesStr."\n";}
        if(mb_strlen($DLVParaggeliaRemarks, 'UTF-8')>1){$outText  .=  $DLVParaggeliaRemarks."\n";}
        
        $outText  .= '------------------------------------------'."\n";
        
        
        
        
    }//if delivery
    
    
    
    
    
    
    
    
    
    //EAFDSS  Part -------------------------------------------------------------------------
    $ALGOBOX_SYMBOLS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ALGOBOX_SYMBOLS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ALGOBOX_SYMBOLS = $row100[1];     }
    $rs100->free();
    if($ALGOBOX_SYMBOLS=="1"){
        $outText  .= "$*39"."\n";
        $outText  .= "$*38"."\n";
    }
    
    
    
    $EAFDSS_ETXT_ON = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'EAFDSS_ETXT_ON'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_ETXT_ON = $row100[1];     }
    $rs100->free();
    
    $TECHNORAN_ELINE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TECHNORAN_ELINE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TECHNORAN_ELINE = $row100[1];     }
    $rs100->free();
    
    
    if($EAFDSS_ETXT_ON=="1"){
        
        
        $EAFDSS_EXTXBEGIN = "[[";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_EXTXBEGIN'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_EXTXBEGIN = $row100[1];     }
        $rs100->free();
        
        $EAFDSS_EXTXEND = "]]";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_EXTXEND'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_EXTXEND = $row100[1];     }
        $rs100->free();
        
        $EAFDSS_ETXT_DELIMITER = ";";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_ETXT_DELIMITER'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_ETXT_DELIMITER = $row100[1];     }
        $rs100->free();
        
        $EAFDSS_AFM = ";";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_AFM'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   $EAFDSS_AFM = $row100[1];    }
        $rs100->free();
        
        $PELATIS_AFM = "000000000";
        if($CurrParCustId!="1"){$PELATIS_AFM = $CurrParCustAFM;}
        
        $EAFDSS_DTTM  = getEAFDSSDate($currParDttm);
        $EAFDSS_PARCODE =  $CurrParEAFDSScode;
        $EAFDSS_SEIRA = $CurrParSeiraStr;
        $EAFDSS_ARPARAST = $currParNum;
        
        $sql35 = "SELECT t1.vatclass, IFNULL((SUM(t2.price)-SUM(t2.vatammount)),'0') AS fteo, IFNULL(SUM(t2.vatammount),'0') AS fpa
                  FROM vat t1 LEFT JOIN parlines t2 ON (t2.fk_vat=t1.id AND t2.fk_parastatika='$inParId') GROUP BY t1.vatclass";
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            $FoundVatClass = $row35[0];
            if($FoundVatClass=="Α"){$EAFDSS_POSOA = $row35[1] ;  $EAFDSS_AFPA= $row35[2];}
            if($FoundVatClass=="Β"){$EAFDSS_POSOB = $row35[1] ;  $EAFDSS_BFPA= $row35[2];}
            if($FoundVatClass=="Γ"){$EAFDSS_POSOC = $row35[1] ;  $EAFDSS_CFPA= $row35[2];}
            if($FoundVatClass=="Δ"){$EAFDSS_POSOD = $row35[1] ;  $EAFDSS_DFPA= $row35[2];}
            if($FoundVatClass=="Ε"){$EAFDSS_POSOE = $row35[1] ;}
            
            
            
        }
        $rs35->free();
        
        $EAFDSS_SYNOLO = $ParastTotal;
        
        if($CurrParEAFDSScode=="188"){
            $EAFDSS_POSOA = "0.00" ;  $EAFDSS_AFPA=  "0.00";
            $EAFDSS_POSOB =  "0.00" ;  $EAFDSS_BFPA=  "0.00";
            $EAFDSS_POSOC = "0.00" ;  $EAFDSS_CFPA=  "0.00";
            $EAFDSS_POSOD =  "0.00" ;  $EAFDSS_DFPA=  "0.00";
            $EAFDSS_POSOE = "0.00";
            $EAFDSS_SYNOLO =  "0.00";
        }
        
        
        $EAFDSS_NOMISMA = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_NOMISMA'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   $EAFDSS_NOMISMA = $row100[1];    }
        $rs100->free();
        
        //  $english_format_number = number_format($number, 2, '.', '');
        $EAFDSS_POSOA = number_format($EAFDSS_POSOA, 2, '.', '');
        $EAFDSS_POSOB = number_format($EAFDSS_POSOB, 2, '.', '');
        $EAFDSS_POSOC = number_format($EAFDSS_POSOC, 2, '.', '');
        $EAFDSS_POSOD = number_format($EAFDSS_POSOD, 2, '.', '');
        $EAFDSS_POSOE = number_format($EAFDSS_POSOE, 2, '.', '');
        $EAFDSS_AFPA = number_format($EAFDSS_AFPA, 2, '.', '');
        $EAFDSS_BFPA = number_format($EAFDSS_BFPA, 2, '.', '');
        $EAFDSS_CFPA = number_format($EAFDSS_CFPA, 2, '.', '');
        $EAFDSS_DFPA = number_format($EAFDSS_DFPA, 2, '.', '');
        $EAFDSS_SYNOLO = number_format($EAFDSS_SYNOLO, 2, '.', '');
        
        
        $dlm = $EAFDSS_ETXT_DELIMITER;
        
        
        if($TECHNORAN_ELINE=="1"){
            //                                1              2         3           4                     5                    6
            $ETXT = $EAFDSS_EXTXBEGIN.$EAFDSS_AFM.$dlm.$PELATIS_AFM.$dlm.$dlm.$EAFDSS_PARCODE.$dlm.$EAFDSS_SEIRA.$dlm.$EAFDSS_ARPARAST.$dlm;
            //               7                8                 9                  10               11                   12              13                     14             15
            $ETXT .= $EAFDSS_POSOA.$dlm.$EAFDSS_POSOB.$dlm.$EAFDSS_POSOC.$dlm.$EAFDSS_POSOD.$dlm.$EAFDSS_POSOE.$dlm.$EAFDSS_AFPA.$dlm.$EAFDSS_BFPA.$dlm.$EAFDSS_CFPA.$dlm.$EAFDSS_DFPA.$dlm;
            //            16                    17
            $ETXT .= $EAFDSS_SYNOLO.$dlm.$EAFDSS_NOMISMA.$dlm;
            //       18   19
            $ETXT .= $dlm.$dlm.$EAFDSS_EXTXEND;
        }else{
            $ETXT = $EAFDSS_EXTXBEGIN.$EAFDSS_AFM.$dlm.$PELATIS_AFM.$dlm.$dlm.$EAFDSS_DTTM.$dlm.$EAFDSS_PARCODE.$dlm.$EAFDSS_SEIRA.$dlm.$EAFDSS_ARPARAST.$dlm;
            $ETXT .= $EAFDSS_POSOA.$dlm.$EAFDSS_POSOB.$dlm.$EAFDSS_POSOC.$dlm.$EAFDSS_POSOD.$dlm.$EAFDSS_POSOE.$dlm.$EAFDSS_AFPA.$dlm.$EAFDSS_BFPA.$dlm.$EAFDSS_CFPA.$dlm.$EAFDSS_DFPA.$dlm;
            $ETXT .= $EAFDSS_SYNOLO.$dlm.$EAFDSS_NOMISMA;
            $ETXT .= $EAFDSS_EXTXEND;
        }
        
        /*
         $ETXT = $EAFDSS_EXTXBEGIN.$EAFDSS_AFM.$dlm.$PELATIS_AFM.$dlm.$dlm.$EAFDSS_DTTM.$dlm.$EAFDSS_PARCODE.$dlm.$EAFDSS_SEIRA.$dlm.$EAFDSS_ARPARAST.$dlm;
         $ETXT .= $EAFDSS_POSOA.$dlm.$EAFDSS_POSOB.$dlm.$EAFDSS_POSOC.$dlm.$EAFDSS_POSOD.$dlm.$EAFDSS_POSOE.$dlm.$EAFDSS_AFPA.$dlm.$EAFDSS_BFPA.$dlm.$EAFDSS_CFPA.$dlm.$EAFDSS_DFPA.$dlm;
         $ETXT .= $EAFDSS_SYNOLO.$dlm.$EAFDSS_NOMISMA;
         
         
         if($TECHNORAN_ELINE=="1"){
         $ETXT .= ";;".$EAFDSS_EXTXEND;
         }else{
         $ETXT .= $EAFDSS_EXTXEND;
         }*/
        
        $outText  .=  $ETXT."\n";
        
    }//end if $EAFDSS_ETXT_ON
    
    
    
    
    
    $LINES_AFTERPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LINES_AFTERPARAST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERPARAST = $row100[1];     }
    $rs100->free();
    
    
    $LinesAfterParastInt = intval($LINES_AFTERPARAST);
    for ($ln=0; $ln<= $LinesAfterParastInt; $ln++){
        $outText  .= "\n";
    }
    
    $outText  .= chr(27).chr(33).chr(0);
    
    $newStr3 =  $outText;
    $newStr3.= "\n"."\n";
    
    if($PARAST_ENDNOCUT=="0"){
        $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    }else{
        $newStr4 = $newStr3;
    }
    
    $newStr4 =   iconv("UTF-8", "CP1253", $newStr4);
    
}//  NORMAL IP typeid=4

//###########################################################################################################














?>