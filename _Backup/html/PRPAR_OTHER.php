<?php




//###################################################################################################################
//################################ PROLINE ΕΣΤΙΑΣΗΣ  2024   (ELMH)   DIRECT DEPARTMENTS AND TICKETS ##################
//###################################################################################################################

//STAGE


if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.ΕΣΤΙΑΣΗΣ" && $printerTypeId=="23"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko PROLINK ESTIASI ++++++++++++++++++++++++";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        $TicketsVal += $row22[2];
        $TicketsQTY += $row22[1];
        
    }
    
    
    //Rsystem TblNum And Tameiaki Tbl Num
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = " ΤΡΑΠ:".$CurrParTableName;
    $TopRemark03 = " ΤΡ.ΤΑΜ: ".$CurrParTameiakiTableNum;
    
    if($TicketsQTY>0){
        $TopRemark01 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    
    
    $outText  = "";
    
    if($currParTypeId=="10"){
        //Prosorini Apodeixi ***********************************************************
        $outText  .= "CN/";
        $outText  .="\r\n";
        $outText  .= "TBL/".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        
        
        
        $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, price,TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $parlineItemName = $row20[0];
            $parlineQty = $row20[1];
            $parlinePrice = $row20[2];
            $parlineVatval = $row20[3];
            $parlineCashDep = $row20[4];
            
            if($parlinePrice>0){
                $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
                // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
                $outText  .= "SL/";
                $outText  .= $parlineItemName."//";
                $outText  .= number_format((float)$parlineQty, 3, '.', '')."/";
                $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."/";
                $outText  .= $parlineCashDep."/";
                $outText  .= number_format((float)$parlineCashDepVatVal, 1, '.', '');
                $outText  .="\r\n";
            }
            
            
        }
        $rs20->free();
        
        $outText  .= "TMP/".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        
        $outText  .= "CMO/ΤΡΑΠ:".$CurrParTableName;
        $outText  .="\r\n";
        $outText  .= "CMO/ΤΡ.ΤΑΜ:".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        $outText  .= "DN/";
        $outText  .="\r\n";
        
        
    }//end  if($currParTypeId=="10"){
    
    
    
    
    if($currParTypeId=="11"){
        //Teliki Apodeixi***********************************************************************
        $outText  .= "CN/";
        $outText  .="\r\n";
        $outText  .= "TCL/".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        
        $sql20 = "SELECT t1.id, t1.ammount,   t3.ecr_paycode, t3.ecr_paydevName
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id   LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId'";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $paymentECRcode = $row20[2];
            $paymentPoso = $row20[1];
            $paymentECRdevName = $row20[3];
            
            if($paymentPoso>0){
                $outText  .= "CR/";
                $outText  .= $paymentECRcode."//";
                $outText  .= number_format((float)$paymentPoso, 2, '.', '')."/";
                $outText  .= $paymentECRdevName."/";
                $outText  .= $paymentECRdevName."/";
                $outText  .="\r\n";
            }
            
            
        }
        $rs20->free();
        
        
        $outText  .= "CMO/ΤΡΑΠ:".$CurrParTableName;
        $outText  .="\r\n";
        $outText  .= "CMO/ΤΡ.ΤΑΜ:".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        $outText  .= "DN/";
        $outText  .="\r\n";
        
    }//END if($currParTypeId=="11"){
    
    
    
    //χχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχ
    
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end





//###################################################################################################################
//################################ PROLINE RETAIL  2024   (ELMH)   DIRECT DEPARTMENTS AND TICKETS ##################
//###################################################################################################################

//STAGE


if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.RETAIL" && $printerTypeId=="28"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko PROLINK RETAIL ++++++++++++++++++++++++";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        $TicketsVal += $row22[2];
        $TicketsQTY += $row22[1];
        
    }
    
    
    //Rsystem TblNum And Tameiaki Tbl Num
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = " ΤΡΑΠ:".$CurrParTableName;
    //$TopRemark03 = " ΤΡ.ΤΑΜ: ".$CurrParTameiakiTableNum;
    
    if($TicketsQTY>0){
        $TopRemark01 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    
    
    $outText  = "";
    
    $outText  .= "CN/";
    $outText  .="\r\n";
    
    
    
    
    $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, price,TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        $parlineCashDep = $row20[4];
        
        if($parlinePrice>0){
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
            $outText  .= "SL/";
            $outText  .= $parlineItemName."//";
            $outText  .= number_format((float)$parlineQty, 3, '.', '')."/";
            $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."/";
            $outText  .= $parlineCashDep."/";
            $outText  .= number_format((float)$parlineCashDepVatVal, 1, '.', '');
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    
    $sql20 = "SELECT t1.id, t1.ammount,   t3.ecr_paycode, t3.ecr_paydevName
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id   LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId'";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $paymentECRcode = $row20[2];
        $paymentPoso = $row20[1];
        $paymentECRdevName = $row20[3];
        
        if($paymentPoso>0){
            $outText  .= "CR/";
            $outText  .= $paymentECRcode."//";
            $outText  .= number_format((float)$paymentPoso, 2, '.', '')."/";
            $outText  .= $paymentECRdevName."/";
            $outText  .= $paymentECRdevName."/";
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    
    
    
    
    $outText  .= "CMO/ΤΡΑΠ:".$CurrParTableName;
    $outText  .="\r\n";
    $outText  .= "DN/";
    $outText  .="\r\n";
    
    //χχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχ
    
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end













//###################################################################################################################
//#######################          DATECS ΕΣΤΙΑΣΗΣ  2024            DIRECT DEPARTMENTS AND TICKETS ##################
//###################################################################################################################




if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.ΕΣΤΙΑΣΗΣ" && $printerTypeId=="24"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko DATECS  ESTIASI ++++++++++++++++++++++++";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        $TicketsVal += $row22[2];
        $TicketsQTY += $row22[1];
        
    }
    
    
    //Rsystem TblNum And Tameiaki Tbl Num
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = " ΤΡΑΠ:".$CurrParTableName;
    $TopRemark03 = " ΤΡ.ΤΑΜ: ".$CurrParTameiakiTableNum;
    
    if($TicketsQTY>0){
        $TopRemark01 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    
    
    $outText  = "";
    
    if($currParTypeId=="10"){
        //Prosorini Apodeixi ***********************************************************
        //REST_TABLE_ORDER|1|Table by the Seaside Nr 15
        $outText  .= "REST_TABLE_ORDER|".$CurrParTameiakiTableNum."|".$CurrParTableName;
        $outText  .="\r\n";
        
        
        
        $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, price,TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $parlineItemName = $row20[0];
            $parlineQty = $row20[1];
            $parlinePrice = $row20[2];
            $parlineVatval = $row20[3];
            $parlineCashDep = $row20[4];
            
            if($parlinePrice>0){
                
                $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
                // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
                $outText  .= "S|";
                $outText  .= $parlineItemName."|";
                //$outText  .= number_format((float)$parlineQty, 2, '.', '')."/";
                $outText  .= number_format((float)$parlineQty, 0, '.', '')."|";
                $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."|";
                $outText  .= "|";
                // $outText  .= "1/";
                $outText  .= $parlineCashDep."|";
                $outText  .="\r\n";
            }
            
            
        }
        $rs20->free();
        
        //  MCMT|Room 100|24h room service|Thank you
        $outText  .= "MCMT|-------|ΤΡΑΠ:".$CurrParTableName."|ΤΡ.ΤΑΜ:".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        
        
        $outText  .= "REST_TABLE_ORDER_END";
        $outText  .="\r\n";
        
        //xxxxxxxxxxxxxxxxxxxxxxxxxxxxx
        
        
        
        
    }//end  if($currParTypeId=="10"){
    
    
    
    
    if($currParTypeId=="11"){
        //Teliki Apodeixi***********************************************************************
        $outText  .= "REST_TABLE_RECEIPT|".$CurrParTameiakiTableNum."|".$CurrParTableName;
        $outText  .="\r\n";
        
        
        $sql20 = "SELECT t1.id, t1.ammount,   t3.ecr_paycode, t3.ecr_paydevName
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id   LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId'";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $paymentECRcode = $row20[2];
            $paymentPoso = $row20[1];
            $paymentECRdevName = $row20[3];
            
            if($paymentPoso>0){
                $outText  .= "PAY|";
                $outText  .= $paymentECRcode."|";
                $outText  .= $paymentECRdevName."|";
                $outText  .= $paymentECRcode."|";
                $outText  .= "1";
                $outText  .="\r\n";
            }
            
            
        }
        $rs20->free();
        
        
    }//END if($currParTypeId=="11"){
    
    
    
    //χχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχ
    
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end








//###################################################################################################################
//#######################          DATECS RETAIL  2024            DIRECT DEPARTMENTS AND TICKETS ##################
//###################################################################################################################




if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.RETAIL" && $printerTypeId=="29"){
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko DATECS  ESTIASI ++++++++++++++++++++++++";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        $TicketsVal += $row22[2];
        $TicketsQTY += $row22[1];
        
    }
    
    
    //Rsystem TblNum And Tameiaki Tbl Num
    $CurrParTameiakiTableNum = "1";
    $sql10 = "SELECT id,`name`,tamnum FROM `tables` WHERE id='$CurrParTableID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrParTameiakiTableNum = $row10[2];
    }
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = " ΤΡΑΠ:".$CurrParTableName;
    $TopRemark03 = " ΤΡ.ΤΑΜ: ".$CurrParTameiakiTableNum;
    
    if($TicketsQTY>0){
        $TopRemark01 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    
    
    $outText  = "";
    
    
    
    
    $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, price,TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='0' ORDER BY id";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        $parlineCashDep = $row20[4];
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
            $outText  .= "S|";
            $outText  .= $parlineItemName."|";
            //$outText  .= number_format((float)$parlineQty, 2, '.', '')."/";
            $outText  .= number_format((float)$parlineQty, 0, '.', '')."|";
            $outText  .= number_format((float)$parlineOneItemPrice, 2, '.', '')."|";
            $outText  .= "|";
            // $outText  .= "1/";
            $outText  .= $parlineCashDep."|";
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    //  MCMT|Room 100|24h room service|Thank you
    $outText  .= "MCMT|-------|ΤΡΑΠ:".$CurrParTableName."|ΤΡ.ΤΑΜ:".$CurrParTameiakiTableNum;
    $outText  .="\r\n";
    
    
    $sql20 = "SELECT t1.id, t1.ammount,   t3.ecr_paycode, t3.ecr_paydevName
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id   LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId'";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $paymentECRcode = $row20[2];
        $paymentPoso = $row20[1];
        $paymentECRdevName = $row20[3];
        
        if($paymentPoso>0){
            $outText  .= "PAY|";
            $outText  .= $paymentECRcode."|";
            $outText  .= $paymentECRdevName."|";
            $outText  .= $paymentECRcode."|";
            $outText  .= "1";
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    
    
    //χχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχ
    
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end





?>