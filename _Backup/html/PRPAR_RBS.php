<?php




//###########################################################################################################
//################################ TAMEIAKH RBS  ΕΣΤΙΑΣΗΣ                             #######################
//###########################################################################################################
// PROTOCOL STYLE

if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.ΕΣΤΙΑΣΗΣ" && $printerTypeId=="21"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko RBS ESTIASHS  currParTypeId:$currParTypeId +++++++++++++++++++++  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    
    
    
    
    
}
















//###########################################################################################################
//################################ TAMEIAKH RBS  ΕΣΤΙΑΣΗΣ                             #######################
//###########################################################################################################



if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.ΕΣΤΙΑΣΗΣ" && $printerTypeId=="21"){
    
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko RBS ESTIASHS  currParTypeId:$currParTypeId +++++++++++++++++++++  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    //Rsystem TblNum And Tameiaki Tbl Num
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        $TicketsVal += $row22[2];
        $TicketsQTY += $row22[1];
        
    }
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = "  ΤΡΑΠ:".$CurrParTableName;
    $TopRemark03 = "-----------------------";
    
    if($TicketsQTY>0){
        $TopRemark01 = " ΤΡΑΠ:".$CurrParTableName;
        $TopRemark02 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    $outText  = "";
    
    
    if($TAMEIAKH_PRINTCOMMENTS=="1"){
        /*
         $outText  .= "HL/";
         $outText  .= $TopRemark01."/";
         $outText  .= $TopRemark02."/";
         $outText  .= $TopRemark03;
         $outText  .="\r\n";
         */
    }
    
    if($currParTypeId=="10"){
        
    }
    
    
    if($currParTypeId=="10"){
        //Prosorini Apodeixi **********************************************************
        
        $outText  .= "TB/0/".$CurrParTameiakiTableNum."//////////////";
        $outText  .="\r\n";
        
        //                              0            1     2              3           4
        //$sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep    FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
        $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),vatval, cashdep    FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
        
        /*
         $sql20 = "SELECT UPPER(LEFT(t1.itemname,20)), t1.qty, ABS(t1.price),TRUNCATE(t1.vatval, 1), IFNULL(t1.cashdep,'1')  , IFNULL(t3.val,'13.00')
         FROM parlines t1 LEFT JOIN tameiakideps t2 ON t1.cashdep=t2.depno LEFT JOIN vat t3 ON t2.fk_vat=t3.id
         WHERE t1.fk_parastatika='$inParId' AND t1.price!=0 AND t1.isticket='0' ORDER BY t1.id";
         */
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $parlineItemName = $row20[0];
            $parlineQty = $row20[1];
            $parlinePrice = $row20[2];
            $parlineVatval = $row20[3];
            $parlineCashDep = $row20[4];
            // $parlineCashDepVatVal = $row20[5];
            
            
            if($parlinePrice>0){
                
                $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
                // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
                $outText  .= "SL/";
                $outText  .= $parlineItemName."//";
                $outText  .= number_format((float)$parlineQty, 3, '.', '')."/";
                $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."/";
                $outText  .= $parlineCashDep."/";
                $outText  .= number_format((float)$parlineVatval, 1, '.', '');
                $outText  .="\r\n";
            }
            
        }
        $rs20->free();
        
        $outText  .= "CM/".$TopRemark01."/".$TopRemark02;
        $outText .="\r\n";
        
        $outText  .= "CR/1/0";
        $outText .="\r\n";
        
        
    }//end  if($currParTypeId=="10")
    
    
    
    
    
    
    
    if($currParTypeId=="11"){
        //Teliki Apodeixi***********************************************************************
        
        
        
        $outText  .= "TB/1/".$CurrParTameiakiTableNum."//0////////////";
        $outText  .="\r\n";
        
        
        $ParastTotal = "0";
        $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId' AND isticket='0'";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            $ParastTotal = $row25[1];
        }
        $rs25->free();
        
        
        //------
        
        $PaymentsFoundArr = array();
        $SumOfPaymentsFound = 0;
        $IsNotOnlyCash = "0";
        $sql30 = "SELECT t1.id, t1.ammount, t1.tips, UPPER(LEFT(t3.ecr_paydevname,20)), t3.ecr_paycode , '0' AS LineAA  , t3.id AS paytypeId
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId' AND t1.ammount>0
                  ORDER BY t1.id DESC";
        $rs30 = $conn->query($sql30);
        $PaymentAA = 1 ;
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            
            $SumOfPaymentsFound += $row30[1];
            $currPayCode = $row30[4];
            $parlineAmmount = $row30[1];
            $parLinePayDevName = $row30[3];
            $row30[5] = $PaymentAA;
            array_push($PaymentsFoundArr, $row30);
            
            $currPayTypeId = $row30[6];
            if($currPayTypeId!="1"){$IsNotOnlyCash="1";}
            
            
            $PaymentAA+=1;
            
            
            
        }
        $rs30->free();
        
        //------
        $PaymentsFoundArrSize = sizeof($PaymentsFoundArr);
        
        
        /*
         if($IsNotOnlyCash=="1"){
         $outText  .= "TB/1/".$CurrParTameiakiTableNum."//0////////////";
         $outText  .="\r\n";
         }
         */
        
        
        
        //Part a TB
        for ($s=0; $s< $PaymentsFoundArrSize; $s++){
            $currPayCode = $PaymentsFoundArr[$s][4];
            $parlineAmmount = $PaymentsFoundArr[$s][1];
            $parLinePayDevName = $PaymentsFoundArr[$s][3];
            
            
            if($PaymentsFoundArrSize==1){
                $outText  .= "TB/3/".$CurrParTameiakiTableNum."//0/".$currPayCode."////////".$parLinePayDevName."//";
                $outText .="\r\n";
            }else{
                
                $outText  .= "TB/3/".$CurrParTameiakiTableNum."//0/".$currPayCode."///////".$parlineAmmount."/".$parLinePayDevName."//";
                $outText .="\r\n";
            }
        }
        
        
        
        //PartB LR CR
        for ($s=0; $s< $PaymentsFoundArrSize; $s++){
            $currPayCode = $PaymentsFoundArr[$s][4];
            $parlineAmmount = $PaymentsFoundArr[$s][1];
            $parLinePayDevName = $PaymentsFoundArr[$s][3];
            
            /*
             if($PaymentsFoundArrSize==1){
             $outText  .= "CR/".$currPayCode."/0/".$parLinePayDevName;
             $outText .="\r\n";
             }else{
             
             
             }
             */
            
            $BeginCommand = "LR";
            if($s==($PaymentsFoundArrSize-1)){ $BeginCommand = "CR";  }
            
            if($PaymentsFoundArrSize==1){
                $outText  .= $BeginCommand."/".$currPayCode."/0/".$parLinePayDevName;
            }else{
                $outText  .= $BeginCommand."/".$currPayCode."/".$parlineAmmount."/".$parLinePayDevName;
            }
            $outText .="\r\n";
            
        }
        
        
        
        /*
         $outText  .= "CR/1/0/ΜΕΤΡΗΤΑ";
         $outText .="\r\n";
         */
        
        
        
    }//end if($currParTypeId=="11"){
    
    //$newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    $newStr4 =$outText;
    
}//end if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜ.INFOCARINA"){





/*
 if($TicketsVal>0){
 $ParastTotal = $ParastTotal-$TicketsVal;
 
 $outText  .= "TE/";
 $outText  .= number_format((float)$TicketsVal, 2, '.', '');
 $outText  .="\r\n";
 }
 */


//$outText  .= "CR/1/0/ΜΕΤΡΗΤΑ";
//$outText  .= number_format((float)$ParastTotal, 2, '.', '')."/ΜΕΤΡΗΤΑ";
//$outText  .="\r\n";








//###########################################################################################################
//################################ TAMEIAKH RBS  RETAIL                               #######################
//###########################################################################################################



if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.RETAIL" && $printerTypeId=="26"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko RBS RETAIL +++++++++++++++++++++  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $outText  = "";
    
    //$sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep    FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
    $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),vatval, cashdep    FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        $parlineCashDep = $row20[4];
        // $parlineCashDepVatVal = $row20[5];
        
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
            $outText  .= "SL/";
            $outText  .= $parlineItemName."//";
            $outText  .= number_format((float)$parlineQty, 3, '.', '')."/";
            $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."/";
            $outText  .= $parlineCashDep."/";
            $outText  .= number_format((float)$parlineVatval, 1, '.', '');
            $outText  .="\r\n";
        }
        
    }
    $rs20->free();
    
    
    
    
    
    
    $ParastTotal = "0";
    $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId' AND isticket='0'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $ParastTotal = $row25[1];
    }
    $rs25->free();
    
    $PaymentsFoundArr = array();
    $SumOfPaymentsFound = 0;
    $IsNotOnlyCash = "0";
    $sql30 = "SELECT t1.id, t1.ammount, t1.tips, UPPER(LEFT(t3.ecr_paydevname,20)), t3.ecr_paycode
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId' AND t1.ammount>0
                  ORDER BY t1.id DESC";
    $rs30 = $conn->query($sql30);
    $PaymentAA = 1 ;
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        
        $SumOfPaymentsFound += $row30[1];
        $currPayCode = $row30[4];
        $parlineAmmount = $row30[1];
        $parLinePayDevName = $row30[3];
        $row30[5] = $PaymentAA;
        array_push($PaymentsFoundArr, $row30);
        
        $currPayTypeId = $row30[6];
        if($currPayTypeId!="1"){$IsNotOnlyCash="1";}
        
        
        $PaymentAA+=1;
        
        /*
         $SumOfPaymentsFound += $row30[1];
         $currPayCode = $row30[4];
         $parlineAmmount = $row30[1];
         $parLinePayDevName = $row30[3];
         $outText  .= "CR/".$currPayCode."/0/".$parLinePayDevName;
         // $outText  .=  mb_sprintfOEM("%10.2f", $parlineAmmount);
         //$outText .= "\"to".$currPayCode."\" ". mb_sprintfOEM("%10.2f", $parlineAmmount);
         $outText .="\r\n";
         $PaymentAA+=1;
         */
    }
    $rs30->free();
    
    //------
    $PaymentsFoundArrSize = sizeof($PaymentsFoundArr);
    
    for ($s=0; $s< $PaymentsFoundArrSize; $s++){
        $currPayCode = $PaymentsFoundArr[$s][4];
        $parlineAmmount = $PaymentsFoundArr[$s][1];
        $parLinePayDevName = $PaymentsFoundArr[$s][3];
        $outText .= "CR/".$currPayCode."/0/".$parLinePayDevName;
        $outText .="\r\n";
    }
    
    
    
    
    /*
     $outText  .= "ER/";
     $outText .="\r\n";
     */
    
    
    //$newStr4 = iconv("UTF-8", "CP1253", $outText);
    $newStr4 = $outText;
    
    
}//end

















?>