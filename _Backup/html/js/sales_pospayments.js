//Copyright Droggitis IT Systems
var SLSPOSPAY_ARRAY = [];
var SLSPOSPAY_ARRAY_POS ='-1';

var SLSPOSPAY_CLICKTIME = new Date().getTime();


var SLSPOSPAY_UPLOAD_ARRAY = [];
var SLSPOSPAY_UPLOAD_FORMATEDARRAY = [];


var SLSPOSPAY_UPLOAD_PARIDS_ARRAY = [];


var SLSPOSPAY_Waiters_ARRAY = [];
//var SLSPOSPAY_Series_ARRAY = [];
var SLSPOSPAY_Paytypes_ARRAY = [];
var SLSPOSPAY_TABLES_ARRAY = [];


var SLSPOSPAY_CurrHumanDate = '2022-01-01';
var SLSPOSPAY_CurrHumanEndOfYear = '2022-01-01';



$(document).ready(function(){
	
	
	
	$('#SLSPOSPAY_BtnRefresh').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		   SLSPOSPAY_ARRAY_getJSON();
		});

	
	
	$('#SLSPOSPAY_BtnNewSignature').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  var myText = 'ΠΡΟΣΟΧΗ !!!  Δημιουργία Νέας Εντολής-Υπογραφής Είσπραξής?      '
			  myText += ' POS Device: '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][6]+ '       ';
			  myText += ' Τραπέζι: '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][13]+ '       ';
			  myText += ' Ποσό:  '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][1]+ '         ';
		      myText += ' Να χρησιμοποιείται μόνο σε περίπτωση αποτυχίας λήψης της εντολής από το POS.      ';
			if (confirm(myText)) {
				SLSPOSPAY_BtnUploadMydata();
			}		  
		});
	
		
	
	
	
	
	$('#SLSPOSPAY_BtnDownload').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SLSPOSPAY_BtnPrintParastatika();
		});
	
	
	$('#SLSPOSPAY_BtnpRrint').unbind("click").click(function(event) {
		SLSPOSPAY_CreateCSVExportFile();
		});
	
	
	
	
	$('#SLSPOSPAY_BtnViewDetails').unbind("click").click(function(event) {
		
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  var myText = 'Έλεγχος Κατατασης Πληρωμής POS        '
			  myText += ' POS Device: '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][6]+ '       ';
			  myText += ' Τραπέζι: '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][13]+ '       ';
			  myText += ' Ποσό:  '+SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][1]+ '         ';
			if (confirm(myText)) {
				SLSPOSPAY_ARRAY_ViewRecordDetailsBtn();
			}		  
			
		});
	
	
	
	//SLSPOSPAY_UpdateAllPendingParast
	$('#SLSPOSPAY_UpdateAllPendingParast').unbind("click").click(function(event) {
		
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  var myText = 'ΠΡΟΣΟΧΗ: Θα γίνει Ενημέρωση των Παραστατικών  για τις εκκρεμείς υπογραφές πληρώμης.  Μπορεί να διαρκέσει μερικά λεπτά. Συνέχεια?  '
			if (confirm(myText)) {
				SLSPOSPAY_ARRAY_UpdatePaymentSignaturesOfParastatika();
			}		  
			
		});
	
	
	
	

	$('#SLSPOSPAY_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#SLSPOSPAY_PopUpWindow').hide();
		});
	$('#SLSPOSPAY_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#SLSPOSPAY_PopUpWindow').hide();
		});	
	
	
	
	
	$('#SLSPOSPAY_BtnSelectAll').unbind("click").click(function(event) {
	    $('#SLSPOSPAY_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
		$('#SLSPOSPAY_GridDivData  .GridDivTabletrData').addClass("GridDivTabletrSelected");
	});
	
	
	$('#SLSPOSPAY_SelectNone').unbind("click").click(function(event) {
		$('#SLSPOSPAY_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	});




	$("#SLSPOSPAY_IssueDateFrom").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#SLSPOSPAY_IssueDateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#SLSPOSPAY_GoDateFrom").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#SLSPOSPAY_GoDateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	
	$('#SLSPOSPAY_IssueDateFrom').change(function(event) {
		var NewTypedDate = $('#SLSPOSPAY_IssueDateFrom').val();
		$('#SLSPOSPAY_IssueDateTo').val(NewTypedDate);
		});



	
	//SLSPOSPAY_init();
});





function SLSPOSPAY_init(){
	
	SLSPOSPAY_CurrHumanDate =  getCurrentLocalHumanDate();
	SLSPOSPAY_CurrHumanEndOfYear = getLocalHumanDate_EndOfYear();
	
	SLSPOSPAY_CurrHumanBeginOfMonth = getLocalHumanDate_BeginOfMonth();
	
	$('#SLSPOSPAY_IssueDateFrom').val(SLSPOSPAY_CurrHumanDate);
	$('#SLSPOSPAY_IssueDateTo').val(SLSPOSPAY_CurrHumanDate);
	//$('#SLSPOSPAY_GoDateFrom').val(SLSPOSPAY_CurrHumanDate);
	//$('#SLSPOSPAY_GoDateTo').val(SLSPOSPAY_CurrHumanEndOfYear);
	
	

	 $.when(SLSPOSPAY_Waiters_ARRAY_getJSON()).done(function(){
				  $.when(SLSPOSPAY_TABLES_ARRAY_getJSON()).done(function(){
					  $.when(SLSPOSPAY_Paytypes_ARRAY_getJSON()).done(function(){
						  SLSPOSPAY_ARRAY_getJSON(); 
					   });
				   });
			   });
  
}


//SLSPOSPAY_Paytypes_ARRAY_getJSON
//var SLSPOSPAY_TABLES_ARRAY = [];


//*********************************************************

function SLSPOSPAY_TABLES_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	
	return  $.ajax({		
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"114_20",jDataArr:myPostArr},
      success:function(data){
      SLSPOSPAY_TABLES_ARRAY =[];
      SLSPOSPAY_TABLES_ARRAY = data;
      SLSPOSPAY_TABLES_ARRAY_BuildSELECT(-1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function SLSPOSPAY_TABLES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSPOSPAY_Table">';
	myHtml +='<option value="%">Τραπ. (ΟΛΑ)</option>';
	for (var i=0; i< SLSPOSPAY_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSPOSPAY_TABLES_ARRAY[i][0]+'">'+SLSPOSPAY_TABLES_ARRAY[i][1]+'</option>';
		if(SLSPOSPAY_TABLES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSPOSPAY_TABLES_ARRAY[i][0]+'" SELECTED>'+SLSPOSPAY_TABLES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSPOSPAY_TableBox').innerHTML = myHtml;	


}





//************************************************

function SLSPOSPAY_Waiters_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	
	return  $.ajax({		
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"114_10",jDataArr:myPostArr},
      success:function(data){
      SLSPOSPAY_Waiters_ARRAY =[];
      SLSPOSPAY_Waiters_ARRAY = data;
      SLSPOSPAY_Waiters_ARRAY_BuildSELECT(-1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function SLSPOSPAY_Waiters_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSPOSPAY_Waiter">';
	myHtml +='<option value="%">Σερβιτόροι  (ΟΛΟΙ)</option>';
	for (var i=0; i< SLSPOSPAY_Waiters_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSPOSPAY_Waiters_ARRAY[i][0]+'">'+SLSPOSPAY_Waiters_ARRAY[i][1]+'</option>';
		if(SLSPOSPAY_Waiters_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSPOSPAY_Waiters_ARRAY[i][0]+'" SELECTED>'+SLSPOSPAY_Waiters_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSPOSPAY_WaiterBox').innerHTML = myHtml;	


}



//-----------------------



function SLSPOSPAY_Paytypes_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';


	return  $.ajax({
		type:'POST',
		url:'jresponder.php',
		dataType: "json",
		data:{param:"114_30",jDataArr:myPostArr},
		success:function(data){
		SLSPOSPAY_Paytypes_ARRAY =[];
		SLSPOSPAY_Paytypes_ARRAY = data;
		SLSPOSPAY_Paytypes_ARRAY_BuildSELECT(-1);
		},
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SLSPOSPAY_Paytypes_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSPOSPAY_Paytype">';
	myHtml +='<option value="%">All Paytypes</option>';
	for (var i=0; i< SLSPOSPAY_Paytypes_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSPOSPAY_Paytypes_ARRAY[i][0]+'">'+SLSPOSPAY_Paytypes_ARRAY[i][1]+'</option>';
		if(SLSPOSPAY_Paytypes_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSPOSPAY_Paytypes_ARRAY[i][0]+'" SELECTED>'+SLSPOSPAY_Paytypes_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSPOSPAY_PaytypeBox').innerHTML = myHtml;	
	
	
	$('#SLSPOSPAY_Paytype').change(function(event) {
		  $.when(SLSPOSPAY_Series_ARRAY_getJSON()).done(function(){
			  SLSPOSPAY_ARRAY_getJSON(); 
		   }); 
		});
	
	
	
	
	
	
}





//---------------------------------------------------------------------------



function SLSPOSPAY_ARRAY_getJSON(){
	
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	myPostArr[2] = validatefix( $('#SLSPOSPAY_Waiter').val() );
	myPostArr[3] = validatefix( $('#SLSPOSPAY_Table').val() );
	myPostArr[4] = validatefix( $('#SLSPOSPAY_CommandStatus').val() );
	myPostArr[5] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateFrom').val()+' 00:00:00' );
	myPostArr[6] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateTo').val()+' 23:59:59' );
	myPostArr[7] = validatefix( $('#SLSPOSPAY_Paytype').val() );

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"114_00",jDataArr:myPostArr},
        success:function(data){
        	SLSPOSPAY_ARRAY =[];
        	SLSPOSPAY_ARRAY = data;
        	SLSPOSPAY_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




/*
 * 
                      
 *     //   
 *     
                                             0               1                             2                                                       3                                 4                                                 5                                        6                                                  7                                                                                             8                                                      9       
    $sql10 = "SELECT  t1.id, t1.ammount, t1.psign,                       t2.id AS pmId, t2.dttm AS pmDttm,                       t3.id AS ptId, t2.`name` AS ptName,                       t4.is AS parId, CONCAT(t7.shortname,'-',t4.parnum) AS parNum, t4.mydatamark AS parMark,
                                       10                                11                                                          12                                    13                                14                          15
                    t5.id AS wId, t5.`name` AS wName,                                t6.id AS tblId, t6.`name` AS tblName   ,     t1.aadestatus  , t1.aadetransactionid 

              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id  
                LEFT JOIN parastatika t4 ON t2.fk_parastatika=t4.id  LEFT JOIN waiters t5 ON t4.fk_waiters=t5.id 
                LEFT JOIN `tables` t6 ON t4.fk_tables=t6.id  LEFT JOIN parseires t7 ON t4.fk_parseires=t7.id 
              WHERE t1.id>1  AND t2.id>1 AND t3.cashcardcredit=2 t2.dttm>='$RestBeginDate' AND t2.dttm<='$RestEndDttm' 
                    AND t3.isactive=1 AND t5.isactive=1 AND  t6.isactive=1  
             ";
    
*/




function SLSPOSPAY_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SLSPOSPAY_GridDivData" >';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημερ.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Ώρα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τρ.Πληρ.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Τραπ.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Σερβιτόρος</div>';
	       Div4Html +='<div class="GGridDivTableth" >Ποσό</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Σχετ</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >PaySignature</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >TransactionId.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Status</div>';
	       //Div4Html +='<div class="GGridDivTableth" >Remarks</div>';
	       //Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">MyDataOK</div>'; 
	       Div4Html += '</div>';  //end tr 
	       for(var n=0;n<SLSPOSPAY_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SLSPOSPAY_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateDDMM(SLSPOSPAY_ARRAY[n][4]) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanTimHhMm(SLSPOSPAY_ARRAY[n][4]) +'</div>';
	           // Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLSPOSPAY_ARRAY[n][10]).toString()).substr(0, 15) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSPOSPAY_ARRAY[n][6]).toString() +'</div>';
	            
	            
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSPOSPAY_ARRAY[n][13]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSPOSPAY_ARRAY[n][11]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ parseFloat(SLSPOSPAY_ARRAY[n][1]).toFixed(2) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;font-size: 14px;" >'+ (SLSPOSPAY_ARRAY[n][8]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;font-size: 10px;" >'+ (SLSPOSPAY_ARRAY[n][2]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSPOSPAY_ARRAY[n][15]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;font-size: 14px;" >'+ (SLSPOSPAY_ARRAY[n][14]).toString() +'</div>';
	         /*
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(SLSPOSPAY_ARRAY[n][5])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
			*/
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SLSPOSPAY_Content').html(Div4Html);
}





function SLSPOSPAY_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	var SLSPOSPAY_ARRAYΥ_JQGridLine = '#SLSPOSPAY_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	
	if($(SLSPOSPAY_ARRAYΥ_JQGridLine).hasClass( "GridDivTabletrSelected" )){   
		$(SLSPOSPAY_ARRAYΥ_JQGridLine).removeClass("GridDivTabletrSelected");  
		}else{
			$(SLSPOSPAY_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
		}
	
	//$('#SLSPOSPAY_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	//$(SLSPOSPAY_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	SLSPOSPAY_ARRAY_POS = inValint;
	
	SLSPOSPAY_ARRAY_ID= SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][0];
	//alert('selid:' + RSYSTEM_TCKID);
}


















function SLSPOSPAY_BtnUploadMydata(){
	SLSPOSPAY_UPLOAD_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = SLSPOSPAY_ARRAY_ID
	myPostArr[2] = validatefix( USER_ID );
	
	return $.ajax({
        type:'POST',
        url:  'jdatain.php',
        dataType: "json",
        data:{param:"600_10",jDataArr:myPostArr},
        success:function(data){
        	//SLSPOSPAY_ARRAY_getJSON();
        	//alert("Up Step1 OK!");
        	//alert("Data Sent To Server,  Please WaitUp a couple of seconds");
        	//sleep(2000);    
        	SLSPOSPAY_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}





function SLSPOSPAY_ARRAY_UpdatePaymentSignaturesOfParastatika(){	
    for(var n=0;n<SLSPOSPAY_ARRAY.length;n++){
    	var currStatus = 'NONE';
    	currStatus = SLSPOSPAY_ARRAY[n][14]; 
    	//alert('Loop:'+n+'    Status:'+currStatus);
    	if(currStatus!='success'  &&  currStatus!='canceled' ){
    		    SLSPOSPAY_ARRAY_POS = n;
    			SLSPOSPAY_ARRAY_ID =   SLSPOSPAY_ARRAY[SLSPOSPAY_ARRAY_POS][0];
    			SLSPOSPAY_ARRAY_ViewRecordDetailsBtn();
    			if(n>50){return false;}
    	}
    	
    }
}









function SLSPOSPAY_ARRAY_ViewRecordDetailsBtn(){
	SLSPOSPAY_UPLOAD_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = SLSPOSPAY_ARRAY_ID
	myPostArr[2] = validatefix( USER_ID );
	
	return $.ajax({
        type:'POST',
        url:  'jdatain.php',
        dataType: "json",
        data:{param:"600_20",jDataArr:myPostArr},
        success:function(data){
        	//SLSPOSPAY_ARRAY_getJSON();
        	//alert("Up Step1 OK!");
        	//alert("Data Sent To Server,  Please WaitUp a couple of seconds");
        	//sleep(2000);    
        	SLSPOSPAY_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}









function SLSPOSPAY_BtnPrintParastatika(){
	SLSPOSPAY_UPLOAD_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	$('#SLSPOSPAY_Content  .GridDivTabletrData').each(function () {		
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< SLSPOSPAY_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
				 currSelectedArrSize+=1;
				 SLSPOSPAY_UPLOAD_PARIDS_ARRAY.push(SLSPOSPAY_ARRAY[currIndex][0]);
			 }
		 }
			 
	});
	
		
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = SLSPOSPAY_UPLOAD_PARIDS_ARRAY
	myPostArr[2] = validatefix( USER_ID );
	
	//var debubData = print_r(myPostArr);
	//alert('SLSPOSPAY_BtnPrintParastatika    '+SLSPOSPAY_BtnPrintParastatika);
	
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"114_40",jDataArr:myPostArr},
        success:function(data){
        	//SLSPOSPAY_ARRAY_getJSON();

        	SLSPOSPAY_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}






















function SLSPOSPAY_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
    
    //Titles
    var CurrDocTitle = SLSPOSPAY_ARRAY[0][0][1];
    
    
    csv += 'Ημνία' + "\t";
    csv += 'Υποκ' + "\t";
    csv += 'Τύπος' + "\t";
    csv += 'Αρ' + "\t";
    csv += 'Ποσό' + "\t";
    csv += 'Σχετικό' + "\t";
    csv += 'ΜΑΡΚ' + "\t";
    csv += 'Σχ.ΜΑΡΚ' + "\t";
    csv += 'Remarks' + "\t";
    csv += 'mydataOK' + "\t";
    
    
    
    
	csv +="\r\n";
	
	
	/*                     0      1         2            3          4         5                                              6                                     7                            
	    $sql10 = "SELECT t1.id, t1.dttm, t1.parnum, t1.relparid, t1.relpar, t1.mydataok, IFNULL(t1.mydatamark,'NONE') AS mydatamark, IFNULL(t1.mydatarelmark,'') AS mydatarelmark,
	                                           8
	                IFNULL(t1.remarks,'') AS remarks ,
	                             9                10                                 11 
	                t2.id AS slpId, t2.`name` AS slpName, t2.ypokatastimacode AS slpypokcode,
	                            13                   13                               14                              15                          16 
	                t3.id AS compId, t3.`name` AS compName, t3.mydatauname AS compMydatausername, t3.mydatapswd AS compMydataPswd, t3.afm AS compAFM,
	                             17                 18                     19 
	                t4.id AS parsId, t4.`name` AS parsName , t4.seira AS parsSeira,
	                           20                       21                22
	                t5.id AS custId, t5.`name` AS custName, t5.afm AS custAFM   
	                           23                    24                   25                           26                                  27                  
	                  '0' AS parAmmount , t6.id AS ptId, t6.shortcode AS ptShortcode , t6.mydata AS parMydata, t6.mydataxarakt AS porMyDataXarakt  ,  
	                         28                 29                30 
	                   t1.mydatauid , t1.mydataremarks  ,  ARRAY parlines  , 
	                 FROM parastatika t1 LEFT JOIN salepoints t2 ON t1.fk_salepoints=t2.id  LEFT JOIN companies t3 ON t2.fk_companies=t3.id   
	                    LEFT JOIN parseires t4 ON t1.fk_parseires=t4.id  LEFT JOIN customers t5 ON t1.fk_customers=t5.id  
	*/
	
	var currCellVal=0;
	for(var ln=0;ln< SLSPOSPAY_ARRAY.length;ln++){
		 csv += SLSPOSPAY_ARRAY[ln][1] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][10] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][19] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][2] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][23] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][3] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][6] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][7] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][8] + "\t";
		 csv += SLSPOSPAY_ARRAY[ln][5] + "\t";
		csv +="\r\n";
	}//end for ln
	
	/*
	for(var tot=1;tot< SLSPOSPAY_ARRAY[1].length;tot++){
		currCellVal =  SLSPOSPAY_ARRAY[3][tot] ;
		if(isNumeric(currCellVal)){
			currCellVal = parseFloat(currCellVal).toFixed(2)
			currCellVal = currCellVal.replace(/\./g, ',')
		}
		if(currCellVal=='NONE'){
			currCellVal ='';
		}
		csv += currCellVal + "\t";
	}
	csv +="\r\n";
*/
	
	
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSYSTEMData.csv");
	document.body.appendChild(link);
    link.click(); 
    
}















//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33
//##################################################################################33







/*
 * 
 * 
	$('#SLSPOSPAY_BtnDelete').unbind("click").click(function(event) {
		//SLSPOSPAY_ARRAY_ViewRecordDetailsBtn();
			var CurrClickTimeStamp = new Date().getTime();
			if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
			if (confirm('ΠΡΟΣΟΧΗ !!!  ΑΚΥΡΩΣΗ ΕΠΙΛΕΓΜΕΝΩΝ ΠΑΡΑΣΤΑΤΙΚΩΝ ΑΠΟ ΤΟ mydata ?')) {
				SLSPOSPAY_ARRAY_MyDataCANCELParastatika();
			} 
		});
	
	
	
	//SLSPOSPAY_BtnRefactor
	
	$('#SLSPOSPAY_BtnRefactor').unbind("click").click(function(event) {
			var CurrClickTimeStamp = new Date().getTime();
			if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
			if (confirm(' ReUpdate  mydata Fields From Database For Selected Period?  (Technicians ONLY - Pending Invoices only!)')) {
				//SLSPOSPAY_ARRAY_MyDataCANCELParastatika();
				SLSPOSPAY_ARRAY_MyDataRefactorPendingParastatika();
			} 
		});
	
 * 
	$('#SLSPOSPAY_BtnpRrint').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SLSPOSPAY_BtnPrintParastatika();
		});
	
	
	









 * 
 * 
 */






function SLSPOSPAY_ARRAY_MyDataCANCELParastatika(){
	SLSPOSPAY_CANCEL_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	$('#SLSPOSPAY_Content  .GridDivTabletrData').each(function () {		
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< SLSPOSPAY_ARRAY.length && currIndex>=0 && currSelectedArrSize<MYDATA_MAXRECORDS){
				 currSelectedArrSize+=1;
				 SLSPOSPAY_CANCEL_PARIDS_ARRAY.push(SLSPOSPAY_ARRAY[currIndex][0]);
			 }
		 }
			 
	});
	
	//alert(print_r(SLSPOSPAY_CANCEL_PARIDS_ARRAY));
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SLSPOSPAY_Waiter').val() );
	myPostArr[2] = SLSPOSPAY_CANCEL_PARIDS_ARRAY
	myPostArr[3] = validatefix( USER_ID );
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"114_30",jDataArr:myPostArr},
        success:function(data){
        	//SLSPOSPAY_ARRAY_getJSON();
        	alert("Up Step1 OK!");
        	SLSPOSPAY_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}








function SLSPOSPAY_ARRAY_MyDataRefactorPendingParastatika(){
	SLSPOSPAY_UPLOAD_PARIDS_ARRAY = [];
		
		var currIndex=0; 
		var currSelectedArrSize = 0;
		
		$('#SLSPOSPAY_Content  .GridDivTabletrData').each(function () {		
			 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
				 currIndex=$( this ).index()-1;
				 if(currIndex< SLSPOSPAY_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
					 currSelectedArrSize+=1;
					 SLSPOSPAY_UPLOAD_PARIDS_ARRAY.push(SLSPOSPAY_ARRAY[currIndex][0]);
				 }
			 }
		});
		
		var myPostArr= [];
		myPostArr[0] = '-1';
		myPostArr[1] = validatefix( USER_ID );
		myPostArr[2] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateFrom').val()+' 00:00:00' );
		myPostArr[3] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateTo').val()+' 23:59:59' );
		myPostArr[4] = SLSPOSPAY_UPLOAD_PARIDS_ARRAY
		
		
		
		return $.ajax({
	        type:'POST',
	        url:'mydata.php',
	        dataType: "json",
	        data:{param:"114_40",jDataArr: myPostArr },
	        success:function(data){
	        	SLSPOSPAY_ARRAY_getJSON(); 
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
		
	
	
	
}






//************************************************








//************************************************

function SLSPOSPAY_Series_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SLSPOSPAY_Waiter').val() );
	myPostArr[2]= validatefix( $('#SLSPOSPAY_Paytype').val() );
	myPostArr[3] = validatefix( USER_ID );
	
	
	
	return  $.ajax({
		  type:'POST',
		  url:'jresponder.php',
		  dataType: "json",
		  data:{param:"114_30",jDataArr:{}},
		  success:function(data){
		  SLSPOSPAY_Series_ARRAY =[];
		  SLSPOSPAY_Series_ARRAY = data;
		  SLSPOSPAY_Series_ARRAY_BuildSELECT(-1);
		  },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		});

}




function SLSPOSPAY_Series_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSPOSPAY_Series">';
	myHtml +='<option value="%">Σειρές Παρ (ΟΛΕΣ)</option>';
	for (var i=0; i< SLSPOSPAY_Series_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSPOSPAY_Series_ARRAY[i][0]+'">'+SLSPOSPAY_Series_ARRAY[i][1]+'</option>';
		if(SLSPOSPAY_Series_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSPOSPAY_Series_ARRAY[i][0]+'" SELECTED>'+SLSPOSPAY_Series_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSPOSPAY_SeriesBox').innerHTML = myHtml;	
}




