//Copyright Droggitis IT Systems


var SALESPARPAY_ARRAY =[];
var SALESPARPAY_ARRAY_POS ='-1';

var SALESPARPAY_paytype_ARRAY =[];
var SALESPARPAY_paytype_ARRAY_POS = -1;
var SALESPARPAY_PAYTYPES_ARRAY =[];

var SALESPARPAY_PAYTYPES_CashDiv=''   ; 
//var SALESPARPAY_PAYTYPES_CardDiv=''  ;
var SALESPARPAY_PAYTYPES_CreditDiv=''  ;



var SALESPARPAY_ParSeira_ARRAY = [];
var SALESPARPAY_paytype_ARRAY = [];
var SALESPARPAY_TABLES_ARRAY = [];




/*
 *     //                 0        1      2         3       4            5                                                                                         6   
    //               7           8                                9        10
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , 
                t1.ol_ids , t1.fk_waiters, t2.fk_customers AS accCustId , t1.dttm 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$Fromdttm' AND  t1.dttm<='$ToDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm,t1.id;";
    
 * 
 * 
 * 
SALESPARPAY_ARRAY =[]
SALESPARPAY_ARRAY[n][0]  //payid
SALESPARPAY_ARRAY[n][1]  //accIdid
SALESPARPAY_ARRAY[n][2]  //accName
SALESPARPAY_ARRAY[n][3]  //dttm
SALESPARPAY_ARRAY[n][4]  //tblName
SALESPARPAY_ARRAY[n][5]  //Sxetika Parastatika
SALESPARPAY_ARRAY[n][6]  //Total
SALESPARPAY_ARRAY[n][7]  //OlIds
SALESPARPAY_ARRAY[n][8]   //wid
SALESPARPAY_ARRAY[n][9]   //Custid
SALESPARPAY_ARRAY[n][10]   //Dttm
SALESPARPAY_ARRAY[n][11] = []   //ANALYSI   based on paytypes
SALESPARPAY_ARRAY[n][11][x][0]   //payLineId
SALESPARPAY_ARRAY[n][11][x][1]   //paytypeId
SALESPARPAY_ARRAY[n][11][x][2]   //paytypeName
SALESPARPAY_ARRAY[n][11][x][3]   //paytypePoso

 */


$(document).ready(function(){
	
	var SALESPARPAY_currHumanDate = getCurrentLocalHumanDate();
	$('#SALESPARPAY_DateAsked').val(SALESPARPAY_currHumanDate);
	$('#SALESPARPAY_ToDateAsked').val(SALESPARPAY_currHumanDate);
	
	
	$('#SALESPARPAY_BtnRefresh').unbind("click").click(function(event) {
		
		  SALESPARPAY_ARRAY_getJSON();
		});

	$('#SALESPARPAY_BtnEdit').unbind("click").click(function(event) {
				SALESPARPAY_BtnEdit();
		});
	
	/*
	$('#SALESPARPAY_BtnPrint').unbind("click").click(function(event) {
		//Print
	});
	
	*/
	
	
	
	
	$('#SALESPARPAY_PUP_BtnPayCash').unbind("click").click(function(event) {
		SALESPARPAY_PAYTYPES_BtnCash();
	});
	$('#SALESPARPAY_PUP_BtnPayCard').unbind("click").click(function(event) {
		SALESPARPAY_PAYTYPES_BtnCard();
	});
	$('#SALESPARPAY_PUP_BtnPayCredit').unbind("click").click(function(event) {
		SALESPARPAY_PAYTYPES_BtnCredit();
	});
	
	
	
	$('#SALESPARPAY_PUP_PayTypesTopCloseID').unbind("click").click(function(event) {
		$('#SALESPARPAY_PopUpWindow').hide();
		});	
	
	
	$('#SALESPARPAY_PUP_PayTypesCancelBtn').unbind("click").click(function(event) {
		$('#SALESPARPAY_PopUpWindow').hide();
		});	
	
	
	
	
	$('#SALESPARPAY_PUP_PayTypesOkBtn').dblclick(false);
	$('#SALESPARPAY_PUP_PayTypesOkBtn').unbind("click").click(function(event) {
		SALESPARPAY_ARRAY_OKBtn();
		$('#SALESPARPAY_PopUpWindow').hide();
		});	
	
	$("#SALESPARPAY_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#SALESPARPAY_ToDateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
});




function SALESPARPAY_Init(){
	
	$('#SALESPARPAY_minval').val("0");
	$('#SALESPARPAY_maxval').val("9999");
	  $.when(SALESPARPAY_ParSeira_ARRAY_getJSON()).done(function(){
			  $.when(SALESPARPAY_TABLES_ARRAY_getJSON()).done(function(){
					  SALESPARPAY_ARRAY_getJSON();
				   });  
			  
		   });  
	  
  
	 
}

//--------------------------------------------------------------------------------------------------------



//-----------------------------------------------------------------------------------------------------------------
function SALESPARPAY_ParSeira_ARRAY_getJSON(){
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"130_10",jDataArr:{}},
    success:function(data){
    SALESPARPAY_ParSeira_ARRAY =[];
    SALESPARPAY_ParSeira_ARRAY = data;
    SALESPARPAY_ParSeira_ARRAY_BuildSELECT();
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SALESPARPAY_ParSeira_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SALESPARPAY_ParSeira" >';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΑΡΑΣΤΑΤΙΚΑ</option>';
	for (var i=0; i< SALESPARPAY_ParSeira_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESPARPAY_ParSeira_ARRAY[i][0]+'">'+SALESPARPAY_ParSeira_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESPARPAY_ParSeiraBox').innerHTML = myHtml;	
	//$( "#SALESPARPAY_ParSeira" ).selectmenu();
}



//--------------------



function SALESPARPAY_TABLES_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#SALESPARPAY_paytype" ).val();
	
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"105_30",jDataArr:myPostArr},
    success:function(data){
    SALESPARPAY_TABLES_ARRAY =[];
    SALESPARPAY_TABLES_ARRAY = data;
    SALESPARPAY_TABLES_ARRAY_BuildSELECT();
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SALESPARPAY_TABLES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SALESPARPAY_tbl">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option>';
	for (var i=0; i< SALESPARPAY_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESPARPAY_TABLES_ARRAY[i][0]+'">'+SALESPARPAY_TABLES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESPARPAY_tblBox').innerHTML = myHtml;	
	//$( "#SALESPARPAY_ParSeira" ).selectmenu();
}




//---------------------




//-----------------------------------------------------------------------------------------------------
/*
 *   //                 0        1      2         3       4            5                                                                                         6     7           8
    //                  9
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , t1.ol_ids , t1.fk_waiters, 
                t2.fk_customers AS accCustId 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm;";
    
 */




function SALESPARPAY_ARRAY_getJSON(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = '-1';
	//myPostArr[1] = $('#SALESPARPAY_paytype').val();
	myPostArr[2] =    convertHumanToMySqlDate( $('#SALESPARPAY_DateAsked').val() );
	myPostArr[3] =    convertHumanToMySqlDate( $('#SALESPARPAY_DateAsked').val() );
	myPostArr[4] = $('#SALESPARPAY_ParSeira').val();
	myPostArr[5] = $('#SALESPARPAY_tbl').val();
	//myPostArr[6] = validatefixNum($('#SALESPARPAY_tbl').val());
	//myPostArr[7] = validatefixNum($('#SALESPARPAY_tbl').val());
	
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"112_00",jDataArr:myPostArr},
        success:function(data){
        	SALESPARPAY_ARRAY =[];
        
        		SALESPARPAY_ARRAY = data;
        		SALESPARPAY_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function SALESPARPAY_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#SALESPARPAY_Content').html(Div4Html)	
	
	var currArrayLenght = SALESPARPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="SALESPARPAY_Acc_'+n+'" onClick="SALESPARPAY_SetSelectedGridPos('+n+');"  style="height:200px;" >';  
		Div4Html += '<div class="DeliveryAccName" style="top:2px">Payment:'+ SALESPARPAY_ARRAY[n][2]+'</div>';
		Div4Html += '<div class="DeliveryAccName">C:  '+ SALESPARPAY_ARRAY[n][7]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress">'+ SALESPARPAY_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryAccArea">W: '+ SALESPARPAY_ARRAY[n][8]+'</div>';
		Div4Html += '<div class="DeliveryLine4" >T: '+ SALESPARPAY_ARRAY[n][4]+'</div>';
		
		
		Div4Html += '<div class="DeliveryAccOLinesBox">';
		
		var currArrSize =  SALESPARPAY_ARRAY[n][11].length;
		
		
		
		for (var x=0; x< currArrSize; x++) {
			if( SALESPARPAY_ARRAY[n][11][x][3]!=0){
				Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
				Div4Html += '<div class="DeliveryAccOLinesItem" style="left:2px; width:100px;">'+ ((SALESPARPAY_ARRAY[n][11][x][2]).toString()).substr(0, 20)+'</div>';
				Div4Html += '<div class="DeliveryAccOLinesItem" style="left:105px; right:5px;">'+ SALESPARPAY_ARRAY[n][11][x][3]+'</div>';
				Div4Html += '</div>';
			}

		}//end for ord
		
		
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(SALESPARPAY_ARRAY[n][6])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#SALESPARPAY_Content").append(Div4Html);
	}
	

	$('#SALESPARPAY_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){SALESPARPAY_ARRAY_POS =0;}	
}



function SALESPARPAY_SetSelectedGridPos(inVal){
	//alert('Yo! '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALESPARPAY_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#SALESPARPAY_Acc_'+inValStr;
	$('#SALESPARPAY_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');	
}





/*
function SALESPARPAY_paytype_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        SALESPARPAY_paytype_ARRAY =[];
        SALESPARPAY_paytype_ARRAY = data;
        SALESPARPAY_paytype_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SALESPARPAY_paytype_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SALESPARPAY_paytype">';
	myHtml +='<option value="%">All </option>';
	for (var i=0; i< SALESPARPAY_paytype_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESPARPAY_paytype_ARRAY[i][0]+'">'+SALESPARPAY_paytype_ARRAY[i][1]+'</option>';
		if(SALESPARPAY_paytype_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SALESPARPAY_paytype_ARRAY[i][0]+'" SELECTED>'+SALESPARPAY_paytype_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESPARPAY_paytypeBox').innerHTML = myHtml;	
	//$( "#SALESPARPAY_PUP_posts" ).selectmenu();

}
*/





//**************************************************************************************************


//  $sql10="SELECT id,`name`,cashcardcredit,'0' FROM paytypes WHERE isactive=1 ORDER BY id;";


function SALESPARPAY_PAYTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        SALESPARPAY_PAYTYPES_ARRAY =[];
        SALESPARPAY_PAYTYPES_ARRAY = data;
        SALESPARPAY_PAYTYPES_ARRAY_POS = 0; 
        
        SALESPARPAY_PAYTYPES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function SALESPARPAY_PAYTYPES_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALESPARPAY_PopUpWindowContents').html(DivHtml);
	
		
	DivHtml = '';
	var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="PopUpWindowFormLine">';
		DivHtml += '<div class="PopUpWindowFormLineTitle">'+SALESPARPAY_PAYTYPES_ARRAY[n][1]+'</div>';
		DivHtml += '<div class="PopUpWindowFormLineInputBorder"><input type="text" class="SALESPARPAY_PAYTYPES_input" id="SALESPARPAY_PAYTYPES_input'+n+'" value="0.00" style="text-align:center;"/></div>';
		DivHtml += '</div>';
	}	
	
	
	
	$('#SALESPARPAY_PopUpWindowContents').html(DivHtml);
	
	$('.SALESPARPAY_PAYTYPES_input').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALESPARPAY_PAYTYPES_inputGOT').unbind("keyboard").keyboard({ layout : 'num' });
	

	for (var n=0; n< currArrayLenght; n++) {
		if(SALESPARPAY_PAYTYPES_ARRAY[n][2]=='1' && SALESPARPAY_PAYTYPES_CashDiv==''){SALESPARPAY_PAYTYPES_CashDiv = '#SALESPARPAY_PAYTYPES_input'+n;}
		if(SALESPARPAY_PAYTYPES_ARRAY[n][2]=='2' && SALESPARPAY_PAYTYPES_CardDiv==''){SALESPARPAY_PAYTYPES_CardDiv = '#SALESPARPAY_PAYTYPES_input'+n;}
		if(SALESPARPAY_PAYTYPES_ARRAY[n][2]=='3' && SALESPARPAY_PAYTYPES_CreditDiv==''){SALESPARPAY_PAYTYPES_CreditDiv = '#SALESPARPAY_PAYTYPES_input'+n;}
	}
	
	
	SALESPARPAY_takecareOfNumericFields();
	

}



function SALESPARPAY_BtnEdit(){
	
	  var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SALESPARPAY_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Τύπος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Ποσό</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       var currArrayLenght = (SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11]).length;
	   	for (var n=0; n< currArrayLenght; n++) {
	   		//Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SALESPARPAY_ARRAY_SetSelectedGridPos('+n+');">';
	   		Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
	   		Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][2]).toString()).substr(0, 30) +'</div>';
	   		
		   	 Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
		     	 SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][3] =   (SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][3]).replace(/,/g, '.') ;
		     	Div4Html +='<input type="number" class="GridDivTableInput"  id="SALESPARPAY_PriceInput'+n+'" onblur="SALESPARPAY_PopUp_TakeCareOfNumericFields()"  value="'+ parseFloat((SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][3]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
	     	Div4Html +='</div>';

	   		
	   	 Div4Html += '</div>';  //end tr
        }
	     Div4Html += '</div>';  //end table
	     
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SALESPARPAY_PopUpWindowContents').html(Div4Html);
	      
	       	       
	
	
	
	//***********************************************************
	$('#SALESPARPAY_PopUpWindowContents .SALESPARPAY_PAYTYPES_input').val('0.00');
	
	var currArrayLenght = (SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11]).length;
	for (var n=0; n< currArrayLenght; n++) {
		var CurrJQ = '#SALESPARPAY_PAYTYPES_input'+n;
		$(CurrJQ).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][3]);
	}

	$(SALESPARPAY_PopUpWindow).show();	
}






function SALESPARPAY_PopUp_TakeCareOfNumericFields(){
	var currPayTotal =   parseFloat(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]);
	
	var runningSubTotal =0;
	var prevLineSubTotal = 0;
	var TotalReached = 0;
	var NewEditedTotal = 0;
    var currArrayLenght = (SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11]).length;
	 	for (var n=0; n< currArrayLenght; n++) {
	 		var currAmmount =  parseFloat(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][11][n][3]);
	 		runningSubTotal = runningSubTotal +currAmmount;
	 		var JQcurrInpuId = '#SALESPARPAY_PriceInput'+n+''; 
	 		
	 		if(TotalReached==1){
	 			$(JQcurrInpuId).val('0');
	 		}

	 		if(runningSubTotal>currPayTotal && TotalReached==0){
	 			TotalReached=1;
	 			var currBallance = currPayTotal-prevLineSubTotal;
	 			var currValue = parseFloat((currBallance).toString()).toFixed(2);
	 			$(JQcurrInpuId).val(currValue);
	 		}
	 		
	 		var NEWcurrAmmount = parseFloat($(JQcurrInpuId).val());
	 		NewEditedTotal = NewEditedTotal + NEWcurrAmmount;
	 		prevLineSubTotal = runningSubTotal;
	}
	
	if(currPayTotal>NewEditedTotal){
		var CurrDiff = parseFloat(currPayTotal) -parseFloat( NewEditedTotal);
		var currCash =  parseFloat($( '#SALESPARPAY_PriceInput0').val());
		var NewCashAmmount= currCash+CurrDiff;
		var NewCashAmmountSTR = parseFloat((NewCashAmmount).toString()).toFixed(2);
		$( '#SALESPARPAY_PriceInput0').val(NewCashAmmountSTR);
	}

}











/*
 *   //                 0        1      2         3       4            5                                                                                         6     7           8
    //                  9
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , t1.ol_ids , t1.fk_waiters, 
                t2.fk_customers AS accCustId 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm;";
    
 */



function SALESPARPAY_ARRAY_OKBtn(){
	
	var okToGo=1;
	var currtypedNumbers = 0;
	var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;
		currtypedNumbers = currtypedNumbers +  parseFloat($(currJQ).val());
	}
	//alert('currtypedNumbers:'+currtypedNumbers+'    SALESPARPAY_ARRAY:'+ parseFloat(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]));
	
	if(parseFloat(currtypedNumbers) != parseFloat(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6])) {okToGo=0;  alert('Check Pay Values!!! ');}
	
	
	if(okToGo==1){
			var myPostArr= [];
			myPostArr[0] = '-2';
			myPostArr[1] = SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][1];   //accId
			myPostArr[2] = SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6];   //Total
			myPostArr[3] =[];                                         //Lines Arr
			var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
			for (var n=0; n< currArrayLenght; n++) {
				myPostArr[3][n]=[];
				myPostArr[3][n][0] = SALESPARPAY_PAYTYPES_ARRAY[n][0];
				myPostArr[3][n][1] = SALESPARPAY_PAYTYPES_ARRAY[n][1];
				myPostArr[3][n][2] = SALESPARPAY_PAYTYPES_ARRAY[n][2];
				var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;
				currtypedNumbers = parseFloat($(currJQ).val());
				myPostArr[3][n][3] = currtypedNumbers;
			}
			myPostArr[4] = [];
			myPostArr[4] =SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS]  ;
			myPostArr[5] = USER_ID;
			
			
			
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_34",jDataArr:myPostArr},
		        success:function(data){
		        	$('#SALESPARPAY_PopUpWindow').hide();
		        	SALESPARPAY_Init();
		        // SALESPARPAY_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}//end if ok
}






function SALESPARPAY_takecareOfNumericFields(){
	
	$(SALESPARPAY_PAYTYPES_CashDiv).unbind('blur').blur(function(event) {
		var typedCash = validatefixNum(   $(SALESPARPAY_PAYTYPES_CashDiv).val()  );
		if(typedCash>SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]){typedCash=SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6];  $(SALESPARPAY_PAYTYPES_CashDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]); }
		typedCash=typedCash.toFixed(2);
		var newCardValue = SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]-typedCash;
		newCardValue = newCardValue.toFixed(2);
		
		var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(SALESPARPAY_PAYTYPES_CashDiv).val(typedCash);
		$(SALESPARPAY_PAYTYPES_CardDiv).val(newCardValue);
	   //	$('#SALESPARPAY_PAYTYPES_inputGOT').val(typedCash);
		//$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	$(SALESPARPAY_PAYTYPES_CardDiv).unbind('blur').blur(function(event) {
		var typedCard = validatefixNum(   $(SALESPARPAY_PAYTYPES_CardDiv).val()  );
		if(typedCard>SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]){typedCard=SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6];  $(SALESPARPAY_PAYTYPES_CardDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]); }
		typedCard=typedCard.toFixed(2);
		var newCashValue = SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]-typedCard;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(SALESPARPAY_PAYTYPES_CashDiv).val(newCashValue);
		$(SALESPARPAY_PAYTYPES_CardDiv).val(typedCard);
		//$('#SALESPARPAY_PAYTYPES_inputGOT').val(newCashValue);
		//$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
	});

	
	$(SALESPARPAY_PAYTYPES_CreditDiv).unbind('blur').blur(function(event) {
		var typedCredit = validatefixNum(   $(SALESPARPAY_PAYTYPES_CreditDiv).val()  );
		if(typedCredit>SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]){typedCredit=SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6];  $(SALESPARPAY_PAYTYPES_CreditDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]); }
		typedCredit=typedCredit.toFixed(2);
		var newCashValue = SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]-typedCredit;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		$(SALESPARPAY_PAYTYPES_CreditDiv).val(typedCredit);
		$('#SALESPARPAY_PAYTYPES_inputGOT').val(newCashValue);
		$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	/*
	$('#SALESPARPAY_PAYTYPES_inputGOT').unbind('blur').blur(function(event) {
		var typedGOT = validatefixNum(   $('#SALESPARPAY_PAYTYPES_inputGOT').val()  );
		var typedCash = validatefixNum(   $(SALESPARPAY_PAYTYPES_CashDiv).val()  );
		if(typedGOT<typedCash){typedGOT=typedCash;  $('#SALESPARPAY_PAYTYPES_inputGOT').val(typedCash); }
		var newRestaVal = typedGOT - typedCash ;
		newRestaVal = newRestaVal.toFixed(2);
		$('#SALESPARPAY_PAYTYPES_inputRESTA').val(newRestaVal);
	});
	*/
	
}




function SALESPARPAY_PAYTYPES_BtnCash(){
	var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPARPAY_PAYTYPES_CashDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]);
	//$('#SALESPARPAY_PAYTYPES_inputGOT').val(SALESPARPAY_PAYTYPES_ARRAY_PASSED_Total);
	//$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
}


function SALESPARPAY_PAYTYPES_BtnCard(){
	var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPARPAY_PAYTYPES_CardDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]);
	//$('#SALESPARPAY_PAYTYPES_inputGOT').val('0.00');
	//$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
}


function SALESPARPAY_PAYTYPES_BtnCredit(){
	var currArrayLenght = SALESPARPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPARPAY_PAYTYPES_CreditDiv).val(SALESPARPAY_ARRAY[SALESPARPAY_ARRAY_POS][6]);
	//$('#SALESPARPAY_PAYTYPES_inputGOT').val('0.00');
	//$('#SALESPARPAY_PAYTYPES_inputRESTA').val('0.00');
}









/*
function SALESPARPAY_PAYTYPESARRAY_OkBtnGoJSON(){
	
	var okToGo=1;
	var currtypedNumbers = 0;
	var currArrayLenght = SALESPARPAYPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQ = '#SALESPARPAYPAY_PAYTYPES_input'+n;
		currtypedNumbers += parseFloat($(currJQ).val());
	}
	
	if(parseFloat(currtypedNumbers) != parseFloat(SALESPARPAYPAY_ARRAY_currTOTAL)) {okToGo=0;  alert('Check Pay Values!!! '+ currtypedNumbers + '  t:'+SALESPARPAYPAY_ARRAY_currTOTAL);}
	
	
	if(okToGo==1){
			var myPostArr= [];	
			myPostArr[0] = SALESPARPAYPAY_ARRAY[0];
			
			myPostArr[1] = [];
			var SALESPARPAYPAY_ARRAY_OrdersLength = SALESPARPAYPAY_ARRAY[1].length;
			for(var ord=0; ord<SALESPARPAYPAY_ARRAY_OrdersLength; ord++){
				myPostArr[1][ord]=[];
				myPostArr[1][ord][0] = SALESPARPAYPAY_ARRAY[1][ord][0];
				myPostArr[1][ord][1] = SALESPARPAYPAY_ARRAY[1][ord][1];
				myPostArr[1][ord][2] = SALESPARPAYPAY_ARRAY[1][ord][2];
				myPostArr[1][ord][3] = SALESPARPAYPAY_ARRAY[1][ord][3];
				myPostArr[1][ord][4] = SALESPARPAYPAY_ARRAY[1][ord][4];
				myPostArr[1][ord][5] = SALESPARPAYPAY_ARRAY[1][ord][5];
				myPostArr[1][ord][6] = SALESPARPAYPAY_ARRAY[1][ord][6];
				myPostArr[1][ord][7] =[];
		    	var OrdStr= ord.toString();
		    	var SALESPARPAYPAY_ARRAY_CurrOrderOLsLentgh = SALESPARPAYPAY_ARRAY[1][ord][7].length;
		    	for(var ol=0; ol<SALESPARPAYPAY_ARRAY_CurrOrderOLsLentgh; ol++){
		    		var OLStr = ol.toString();
		    		var JQcurrSelTblDivId = '#SALESPARPAYPAY_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
		    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
		    			(myPostArr[1][ord][7]).push(SALESPARPAYPAY_ARRAY[1][ord][7][ol]);
		        	}//end if 
		
		    	}//end for ol
		    }//end for ord	
			myPostArr[2] = USER_ID;
		
			var currArrayLenght = SALESPARPAYPAY_PAYTYPES_ARRAY.length;
			for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPARPAYPAY_PAYTYPES_input'+n;  SALESPARPAYPAY_PAYTYPES_ARRAY[n][3]=  $(currJQ).val();		}
			
			myPostArr[3] = SALESPARPAYPAY_PAYTYPES_ARRAY;
			
			
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_30",jDataArr:myPostArr},
		        success:function(data){
		        	
		        // SALESPARPAYPAY_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}//end if ok
}

*/
