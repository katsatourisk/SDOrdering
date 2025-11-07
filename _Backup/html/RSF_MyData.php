<?php



//------mydata send -------------------------------------------------------------------------------------------------------------------------------------


function createZeroMydataInvoiceRecordArray(){
    $InvoiceArrRecord = array();
    $InvoiceArrRecord["rsystemdata"] = array();
    $InvoiceArrRecord["issuer"] = array();
    $InvoiceArrRecord["counterpart"] = array();
    $InvoiceArrRecord["invoiceHeader"] = array();
    //$InvoiceArrRecord["paymentMethods"] = array();
    
    
    //$InvoiceArrRecord["invoiceDetails"] = array();
    $InvoiceArrRecord["invoiceDetailsCONTAINER"] = array();
    
    
    $InvoiceArrRecord["invoiceSummary"] = array();
    
    
    $InvoiceArrRecord["rsystemdata"] =   [
        "parastId" =>"0",
        "compId" =>"0",
        "custId" =>"0",
        "accId" =>"0",
        "relparId" =>"0",
        "parseiraId" =>"0",
        "counterparton" =>"0",
        "relevation" =>"0",
        "multfactor" =>"1",
        "relativemark" =>"NONE"
    ];
    
    
    $InvoiceArrRecord["issuer"] = [
        "vatNumber" => "000000000",
        "country" => "GR",
        "branch" => "0"
    ];
    
    
    $InvoiceArrRecord["counterpart"] = [
        "vatNumber" => "000000000",
        "country" => "GR",
        "branch" => "0",
        "address" => ["postalCode"=>"29100","city"=>"ZAKYNTHOS"]
    ];
    
    
    $InvoiceArrRecord["invoiceHeader"] = [
        "series" => "ΑΝΕΥ",
        "aa" => "0",
        "issueDate" => "2000-01-01",
        "invoiceType" => "0",
        "currency" => "EUR"
    ];
    
    
    
    /*
     $InvoiceArrRecord["invoiceSummary"] = [
     "totalNetValue" => "0",
     "totalVatAmount" => "0",
     "totalWithheldAmount" => "0",
     "totalFeesAmount" => "0",
     "totalStampDutyAmount" => "0",
     "totalOtherTaxesAmount" => "0",
     "totalDeductionsAmount" => "0",
     "totalGrossValue" => "0",
     "incomeClassification"=>[
     "classificationType" =>"E3_561_003",
     "classificationCategory" =>"category1_3"
     
     ]
     ];
     */
    
    
    $InvoiceArrRecord["invoiceSummary"] = [
        "totalNetValue" => "0",
        "totalVatAmount" => "0",
        "totalWithheldAmount" => "0",
        "totalFeesAmount" => "0",
        "totalStampDutyAmount" => "0",
        "totalOtherTaxesAmount" => "0",
        "totalDeductionsAmount" => "0",
        "totalGrossValue" => "0"
    ];
    
    
    
    return $InvoiceArrRecord;
    
}


/*
 *
 *             "icls:classificationType" =>"category1_3",
 "icls:classificationCategor
 *  $InvoicesArray[$p]["invoiceSummary"]["incomeClassification"] =  [
 "icls:classificationType" =>"category1_3",
 "icls:classificationCategory" =>"E3_561_003",
 "icls:amount" =>$currInvTotalAxia
 ];
 */








function MyDataArray_to_xml($MyDataArray, &$xml_DataString) {
    
    // $InvoicesDoc =  $xml_DataString->addChild("InvoicesDoc");
    //$currDttm = getCurrentMysqlDateTime();
    
    error_log("RFunctions MyData To XML GO!--------------",0);
    
    $MyDataArraySize = sizeof($MyDataArray);
    for ($p=0; $p< $MyDataArraySize; $p++){
        $invoice = $xml_DataString->addChild("invoice");
        
        
        
        
        
        
        //----issuer
        $issuer = $invoice->addChild("issuer");
        foreach($MyDataArray[$p]["issuer"] as $key => $value) {
            $issuer->addChild("$key",htmlspecialchars("$value"));
        }
        
        
        
        //couterpart----------------------------
        
        if($MyDataArray[$p]["rsystemdata"]["counterparton"]=="1"){
            $counterpart = $invoice->addChild("counterpart");
            foreach($MyDataArray[$p]["counterpart"] as $key => $value) {
                if($key=="address"){
                    $counterpartAddress =  $counterpart->addChild("address");
                    foreach($MyDataArray[$p]["counterpart"]["address"] as $key2 => $value2) {
                        $counterpartAddress->addChild("$key2",htmlspecialchars("$value2"));
                    }
                }else{
                    $counterpart->addChild("$key",htmlspecialchars("$value"));
                }
            }
            
        }
        
        
        
        //----invoiceHeader
        $invoiceHeader = $invoice->addChild("invoiceHeader");
        foreach($MyDataArray[$p]["invoiceHeader"] as $key => $value) {
            $invoiceHeader->addChild("$key",htmlspecialchars("$value"));
        }
        
        
        
        //$paymentMethods  BEGIN --------------------------
        $paymentMethods = $invoice->addChild("paymentMethods");
        $MyDataArraySizePayMethods = sizeof($MyDataArray[$p]["paymentMethods"]);
        if($MyDataArraySizePayMethods==1){
            $paymentMethodDetailsXML = $paymentMethods->addChild("paymentMethodDetails");
            $currPaymentMethodDetailsArr = $MyDataArray[$p]["paymentMethods"]["paymentMethodDetails"];
            foreach($currPaymentMethodDetailsArr as $key4 => $value4) {
                $paymentMethodDetailsXML->addChild("$key4",htmlspecialchars("$value4"));
            }
        }else{
            for ($pln=0; $pln< $MyDataArraySizePayMethods; $pln++){
                $currPaymentMethodDetailsArr = $MyDataArray[$p]["paymentMethods"][$pln];
                
                $paymentMethodDetailsXML = $paymentMethods->addChild("paymentMethodDetails");
                foreach($currPaymentMethodDetailsArr as $key4 => $value4) {
                    $paymentMethodDetailsXML->addChild("$key4",htmlspecialchars("$value4"));
                }
            }
        }//end else
        
        //$paymentMethods  END --------------------------
        
        
        
        
        
        //---------invoiceDetails-------------------------------------------------------------------------
        //$invoiceDetails = $invoice->addChild("invoiceDetails");
        /*
         $MyDataInvDetailsLinesArrSize = sizeof($MyDataArray[$p]["invoiceDetails"]);
         for ($dt=0; $dt< $MyDataInvDetailsLinesArrSize; $dt++){
         $currDetailLineArr = $MyDataArray[$p]["invoiceDetails"][$dt];
         foreach($currDetailLineArr as $key10 => $value10) {
         if($key10 == "incomeClassification"){
         $invoiceDetailsLineClassificationXML = $invoiceDetails->addChild("incomeClassification");
         foreach($currDetailLineArr["incomeClassification"] as $key6 => $value6) {
         $invoiceDetailsLineClassificationXML->addChild("xmlns:icls:$key6",htmlspecialchars("$value6"));
         }
         
         }else{
         $invoiceDetails->addChild("$key10",htmlspecialchars("$value10"));
         }
         }
         }
         */
        
        $MyDatainvoiceDetailsCONTAINERArrSize = sizeof($MyDataArray[$p]["invoiceDetailsCONTAINER"]);
        for ($parline=0; $parline< $MyDatainvoiceDetailsCONTAINERArrSize; $parline++){
            $invoiceLineDetails = $invoice->addChild("invoiceDetails");
            // $invoice = $xml_DataString->addChild("invoice");
            
            
            $currDetailLineArr = $MyDataArray[$p]["invoiceDetailsCONTAINER"][$parline]["invoiceDetails"];
            
            foreach($currDetailLineArr as $key10 => $value10) {
                if($key10 == "incomeClassification"){
                    //--------
                    $invoiceDetailsLineClassificationXML = $invoiceLineDetails->addChild("incomeClassification");
                    foreach($currDetailLineArr["incomeClassification"] as $key6 => $value6) {
                        $invoiceDetailsLineClassificationXML->addChild("xmlns:icls:$key6",htmlspecialchars("$value6"));
                    }
                    //------------------
                }else{
                    $invoiceLineDetails->addChild("$key10",htmlspecialchars("$value10"));
                }
                
            }//end for each
            
            
        }//end for $parline
        
        
        
        
        //---------invoiceSummary---------------------------------------------------------------------
        $invoiceSummary = $invoice->addChild("invoiceSummary");
        $currArrIndex = 0;
        foreach($MyDataArray[$p]["invoiceSummary"] as $key => $value) {
            if($key == "incomeClassificationCONTAINER"){
                //************************************************************
                $incomeClassificationCONTAINERArrSize = sizeof($MyDataArray[$p]["invoiceSummary"]["incomeClassificationCONTAINER"]);
                for ($i=0; $i< $incomeClassificationCONTAINERArrSize; $i++){
                    $invoiceSummaryincomeClassificationRecord = $invoiceSummary->addChild("incomeClassification");
                    foreach($MyDataArray[$p]["invoiceSummary"]["incomeClassificationCONTAINER"][$i] as $key5 => $value5) {
                        $invoiceSummaryincomeClassificationRecord->addChild("xmlns:icls:$key5",htmlspecialchars("$value5"));
                    }//end foreach
                    
                }//end for i
                //************************************************************
            }else{
                $invoiceSummary->addChild("$key",htmlspecialchars("$value"));
            }//end else
            $currArrIndex += 1;
            
        }//end for each
        
        
        
        /*
         *   $invoiceSummary = $invoice->addChild("invoiceSummary");
         foreach($MyDataArray[$p]["invoiceSummary"] as $key => $value) {
         
         if($key == "incomeClassification"){
         
         $invoiceSummaryincomeClassification = $invoiceSummary->addChild("incomeClassification");
         foreach($MyDataArray[$p]["invoiceSummary"]["incomeClassification"] as $key5 => $value5) {
         $invoiceSummaryincomeClassification->addChild("xmlns:icls:$key5",htmlspecialchars("$value5"));
         }
         
         }else{
         $invoiceSummary->addChild("$key",htmlspecialchars("$value"));
         }
         }
         
         */
        
        
        
    }//end for p
    
    
    
}





?>