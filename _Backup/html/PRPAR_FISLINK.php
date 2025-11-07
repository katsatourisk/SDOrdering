<?php






//###########################################################################################################
//################################          FISLINK ΕΣΤΙΑΣΗΣ                       ##########################
//###########################################################################################################



if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΤΑΜ.ΕΣΤΙΑΣΗΣ" && $printerTypeId=="20"){
    //if( $debugONlog == "1"){   error_log("FISLINK DEPARTMENTS AND TICKETS-------------------------------",0);  }
    
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINTparastatiko  FISLINK ΕΣΤΙΑΣΗΣ  ++++++++++++++++++++++++  currParTypeId:$currParTypeId  ";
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
    //$TopRemark03 = "-----------------------";
    
    $TopRemark03 = "  ΣΕΡΒ:".$CurrParWaiterName;
    
    
    
    if($TicketsQTY>0){
        $TopRemark01 = " ΤΡΑΠ:".$CurrParTableName;
        $TopRemark02 = "ΕΙΣΙΤΗΡΙΑ:".$TicketsQTY;
    }
    
    $outText  = "";
    
    
    
    
    
    
    $outText  .= "\"com\"";
    $outText  .= $TopRemark01;
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= $TopRemark02;
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= $TopRemark03;
    $outText  .="\r\n";
    
    $outText  .="\r\n";
    
    
    
    
    if($currParTypeId=="10"){
        //Prosorini Apodeixi ******************************************************************************************
        $outText  .= "\"tbo\" ".$CurrParTameiakiTableNum;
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
                
                $outText  .= mb_sprintfOEM("%-5s", "\"plu\"");
                $outText  .= mb_sprintfOEM("%-14s", " ");
                $outText  .= mb_sprintfOEM("%-24s", $parlineItemName);
                $outText  .= mb_sprintfOEM("%11.3f", $parlineQty);
                $outText  .= mb_sprintfOEM("%10.2f", $parlineOneItemPrice);
                $outText  .= mb_sprintfOEM("%9.2f", $parlineVatval);
                
                
                $parlineTMHMA = $parlineCashDep;
                if($parlineTMHMA>0){
                    $outText  .= mb_sprintfOEM("%2.0f", $parlineTMHMA);
                }
                $outText  .="\r\n";
            }
            
            
        }
        $rs20->free();
        
        $outText  .= "\"tbc\" ".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
    }
    
    
    
    
    
    if($currParTypeId=="11"){
        //Teliki Apodeixi***************************************************************************************************
        $outText  .= "\"tbo\" ".$CurrParTameiakiTableNum;
        $outText  .="\r\n";
        
        $ParastTotal = "0";
        $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId' AND isticket='0'";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            $ParastTotal = $row25[1];
        }
        $rs25->free();
        
        $SumOfPaymentsFound = 0;
        $sql30 = "SELECT t1.id, t1.ammount, t1.tips, UPPER(LEFT(t3.ecr_paydevname,20)), t3.ecr_paycode
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_parastatika='$inParId' AND t1.ammount>0
                  ORDER BY t1.id";
        $rs30 = $conn->query($sql30);
        $PaymentAA = 1 ;
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $SumOfPaymentsFound += $row30[1];
            $currPayCode = $row30[4];
            $parlineAmmount = $row30[1];
            $parLinePayDevName = $row30[3];
            
            $outText  .= "\"to";
            $outText  .= $PaymentAA."\"  " ;
            $outText  .= $currPayCode;
            $outText  .=  mb_sprintfOEM("%10.2f", $parlineAmmount);
            $outText  .= " ";
            //$outText  .= $parLinePayDevName;
            
            //$outText .= "\"to".$currPayCode."\" ". mb_sprintfOEM("%10.2f", $parlineAmmount);
            $outText .="\r\n";
            $PaymentAA+=1;
        }
        $rs30->free();
        
        
        
    }
    
    //χχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχχ
    
    
    //$CurrParTableName
    
    
    
    
    /*
     $TicketsVal = 0;
     $TicketsQTY = 0;
     $sql22 = "SELECT UPPER(LEFT(itemname,20)), qty, ABS(price),TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 AND isticket='1' ORDER BY id";
     $rs22 = $conn->query($sql22);
     while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
     $TicketsVal += $row22[2];
     $TicketsQTY += $row22[1];
     
     }
     */
    
    
    
    
    /*
     $outText  .="\r\n";
     //IF Tickets Exist
     if($TicketsVal>0){
     $ParastTotal = $ParastTotal-$TicketsVal;
     
     $outText  .= sprintf("%-6s", "\"dis\"");
     $outText  .= sprintf("%-10.2f", $TicketsVal);
     $outText  .="\r\n";
     }
     
     
     $outText  .= sprintf("%-7s", "\"to1\"");
     $outText  .= "1";
     $outText  .= sprintf("%10.2f", $ParastTotal);
     $outText  .="\r\n";
     
     */
    
    
    
    //$newStr4 = iconv("UTF-8", "CP1253", $outText);
    $newStr4 = $outText;
    
}//end if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜ.INFOCARINA"){
































?>