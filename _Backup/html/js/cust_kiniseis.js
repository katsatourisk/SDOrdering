//Copyright Droggitis IT Systems
var CUSTKIN_ARRAY = new Array();
var CUSTKIN_ARRAY_POS ='-1';


var CUSTKIN_KTYPES_ARRAY = new Array();
var CUSTKIN_CUST_ARRAY = new Array();
var CUSTKIN_PUP_CUST_ARRAY = new Array();


var CUSTKIN_ARRAY_SortAcs = true;

$(document).ready(function(){
	
	//alert('YO!');
	
	var CUSTKIN_currHumanDate = getCurrentLocalHumanDate();
	var CUSTKIN_currHumanDateTime = getCurrentLocalHumanDateTime();
	
	var CUSTKIN_BeginOfMonthDate = getLocalHumanDate_BeginOfMonth();
	
	$('#CUSTKIN_DateAsked').val(CUSTKIN_BeginOfMonthDate+" 00:00");
	$('#CUSTKIN_DateTo').val(CUSTKIN_currHumanDate+" 23:59");
	$('#CUSTKIN_PUP_Dttm').val(CUSTKIN_currHumanDateTime);
	
	
	$('#CUSTKIN_BtnRefresh').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		   CUSTKIN_ARRAY_getJSON();
		});

	
	$('#CUSTKIN_BtnAdd').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_ARRAY_AddBtn();
		});
	
	$('#CUSTKIN_BtnEdit').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_ARRAY_EditBtn();
		});
	$('#CUSTKIN_BtnDelete').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_ARRAY_DeleteBtn();
		});
	

	
	
	$('#CUSTKIN_BtnDownload').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_CreateCSVExportFile();
		});
	
	
	$('#CUSTKIN_BtnCloudUp').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_SendToMasterServer();
		});
	
	
	
	$('#CUSTKIN_BtnClowdDown').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTKIN_GetFromMasterSever();
		});
	
	
	
	$('#CUSTKIN_BtnSearch').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		var CUSTKIN_custFLT = validatefix(  $('#CUSTKIN_CustFilter').val()  );
		if(CUSTKIN_custFLT==''){
			var myHtml = '<SELECT id="CUSTKIN_Customers">';
			myHtml +='<option value="%">ΟΛΟΙ ΟΙ ΠΕΛΑΤΕΣ</option>';
			myHtml+='</SELECT>';
			document.getElementById('CUSTKIN_CustomersBox').innerHTML = myHtml;	
		}else{
		    CUSTKIN_CUST_ARRAY_getJSON();
		}
		});
	
	
	
	$('#CUSTKIN_PUP_BtnSearch').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		var CUSTKIN_custFLT = validatefix(  $('#CUSTKIN_PUP_SeacrhCust').val()  );
		if(CUSTKIN_custFLT==''){
			CUSTKIN_KTYPES_ARRAY_Build_EMPTY_POPUPSELECT();
		}else{
			CUSTKIN_PUP_CUST_ARRAY_getJSON();
		}
		});
	
	
	
	
	
	$('#CUSTKIN_PUP_ClearAllBtn').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  var pup_Dttm =  getCurrentLocalHumanDateTime();
			$('#CUSTKIN_PUP_Dttm').val(pup_Dttm);
			CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT('-1');
			CUSTKIN_PUP_CUST_ARRAY_Build_EMPTY_POPUPSELECT();
			$('#CUSTKIN_PUP_aitiologia').val('');
			$('#CUSTKIN_PUP_ammount').val('0');
		
		});
	
	
	
	
	
	
	$('#CUSTKIN_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CUSTKIN_PopUpWindow').hide();
		});
	$('#CUSTKIN_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CUSTKIN_PopUpWindow').hide();
		});	
		
	//$("#CUSTKIN_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#CUSTKIN_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

	$("#CUSTKIN_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CUSTKIN_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CUSTKIN_PUP_Dttm").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	// 	$("#KINSAL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	//CUSTKIN_init();
});



function CUSTKIN_init(){
	
	  $.when(CUSTKIN_KTYPES_ARRAY_getJSON()).done(function(){
		  CUSTKIN_ARRAY_getJSON();
	   });
	     
}







function CUSTKIN_ARRAY_getJSON(){
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CUSTKIN_Customers').val();
	myPostArr[2] = convertHumanToMySqlDateTime( $('#CUSTKIN_DateAsked').val()+':00' );
	myPostArr[3] = convertHumanToMySqlDateTime( $('#CUSTKIN_DateTo').val()+':00' );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"320_00",jDataArr:myPostArr},
        success:function(data){
        	CUSTKIN_ARRAY =[];
        	CUSTKIN_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CUSTKIN_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *   //                  0       1           2          3         4              5                6
    //           7                       8
    //          9                 10                    11
    
    $resultArr = array();
    $sql10 = "SELECT t1.id,t1.dttm, t1.aitiologia,t1.ammount,t1.remarks,t1.fk_parastatika,t1.fk_paytypes,
                t2.id as custId, t2.`name` AS custName,
                t3.id AS ktId, t3.`name` as ktName, t3.multfactor AS ktFactor 
              FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id LEFT JOIN cust_kintypes t3 ON t1.fk_kintypes=t3.id 
              WHERE dttm>='$askedFromDate' AND dttm  <='$askedToDate' AND t2.id LIKE '$CustFLT' 
                AND t2.isactive=1 AND t3.isactive=1 
              ORDER BY t1.dttm,t1.id";
 */



//CUSTKIN_ARRA_SetClickedTableth

function CUSTKIN_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CUSTKIN_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" onclick="CUSTKIN_ARRA_SetClickedTableth(1,2);">Ημερομηνία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" onclick="CUSTKIN_ARRA_SetClickedTableth(8,2);">Πελάτης</div>'; 
	       Div4Html +='<div class="GGridDivTableth" onclick="CUSTKIN_ARRA_SetClickedTableth(10,2);">Κίνηση</div>';
	       Div4Html +='<div class="GGridDivTableth" onclick="CUSTKIN_ARRA_SetClickedTableth(3,1);">Ποσό</div>';  
	       Div4Html +='<div class="GGridDivTableth" onclick="CUSTKIN_ARRA_SetClickedTableth(2,2);">Αιτιολογία</div>';  



	       
	       //Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CUSTKIN_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CUSTKIN_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((CUSTKIN_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKIN_ARRAY[n][8]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKIN_ARRAY[n][10]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKIN_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKIN_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            	/*
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CUSTKIN_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CUSTKIN_Content').html(Div4Html);

	
}


function CUSTKIN_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CUSTKIN_ARRAYΥ_JQGridLine = '#CUSTKIN_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CUSTKIN_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CUSTKIN_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CUSTKIN_ARRAY_POS = inValint;
	CUSTKIN_ARRAY_ID= CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][0];
	//alert('Selected POS' + CUSTKIN_ARRAY_POS + '     id: '+ CUSTKIN_ARRAY_ID);
}



function CUSTKIN_ARRA_SetClickedTableth(index,type){
	//index->array index  type->1 number 2 Alphanumerical 
	//  CUSTKIN_ARRAY_SortAcs
	var temp_CUSTKIN_ARRAY_SortAcs = false;
	if (CUSTKIN_ARRAY_SortAcs == true){temp_CUSTKIN_ARRAY_SortAcs = false;}
	if (CUSTKIN_ARRAY_SortAcs == false){temp_CUSTKIN_ARRAY_SortAcs = true;}
	
	if(type==1){ CUSTKIN_ARRAY.sort(sort_by(index, temp_CUSTKIN_ARRAY_SortAcs, parseInt)); }	
	if(type==2){ CUSTKIN_ARRAY.sort(sort_by(index, temp_CUSTKIN_ARRAY_SortAcs, function(a){return a.toUpperCase();})); }

	CUSTKIN_ARRAY_SortAcs = temp_CUSTKIN_ARRAY_SortAcs;
	CUSTKIN_ARRAY_BuildGrid();
}





//================================================================
//CUSTKIN_CUST_ARRAY


function CUSTKIN_CUST_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix(  $('#CUSTKIN_CustFilter').val()  );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"320_20",jDataArr:myPostArr},
        success:function(data){
        CUSTKIN_CUST_ARRAY =[];
        CUSTKIN_CUST_ARRAY = data;
        CUSTKIN_CUST_ARRAY_BuildSELECT('-1');
        //CUSTKIN_CUST_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function CUSTKIN_CUST_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CUSTKIN_Customers">';
	myHtml +='<option value="%">ΟΛΟΙ ΟΙ ΠΕΛΑΤΕΣ</option>';
	for (var i=0; i< CUSTKIN_CUST_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTKIN_CUST_ARRAY[i][0]+'">'+CUSTKIN_CUST_ARRAY[i][2]+'</option>';
		if(CUSTKIN_CUST_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTKIN_CUST_ARRAY[i][0]+'" SELECTED>'+CUSTKIN_CUST_ARRAY[i][2]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_CustomersBox').innerHTML = myHtml;	
	//$( "#CUSTKIN_Customers" ).selectmenu();
}







//----------------------------------------------------------------


//================================================================
//CUSTKIN_PUP_CUST_ARRAY


function CUSTKIN_PUP_CUST_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix(  $('#CUSTKIN_PUP_SeacrhCust').val()  );
	
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"320_20",jDataArr:myPostArr},
      success:function(data){
      CUSTKIN_PUP_CUST_ARRAY =[];
      CUSTKIN_PUP_CUST_ARRAY = data;
      CUSTKIN_PUP_CUST_ARRAY_BuildPOPUPSELECT(-1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}


function CUSTKIN_PUP_CUST_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CUSTKIN_PUP_Customer">';
	for (var i=0; i< CUSTKIN_PUP_CUST_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTKIN_PUP_CUST_ARRAY[i][0]+'">'+CUSTKIN_PUP_CUST_ARRAY[i][1]+'</option>';
		if(CUSTKIN_PUP_CUST_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTKIN_PUP_CUST_ARRAY[i][0]+'" SELECTED>'+CUSTKIN_PUP_CUST_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_PUP_CustomerBox').innerHTML = myHtml;
	$( "#CUSTKIN_PUP_Customer" ).selectmenu();

		
	//$('#CUSTKIN_PUP_parseires').width(160);
	//$('#CUSTKIN_PUP_parseires').css({'width': 160});
	
}




function CUSTKIN_PUP_CUST_ARRAY_Build_EMPTY_POPUPSELECT(){
	var myHtml = '<SELECT id="CUSTKIN_PUP_Customer">';
	myHtml +='<option value="-1">Select Customer</option>';
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_PUP_CustomerBox').innerHTML = myHtml;
	$( "#CUSTKIN_PUP_Customer" ).selectmenu();
	$( "#CUSTKIN_PUP_SeacrhCust" ).val('');
}




function CUSTKIN_PUP_CUST_ARRAY_Build_CUSTOM_POPUPSELECT(inId,inName){
	var myHtml = '<SELECT id="CUSTKIN_PUP_Customer">';
	myHtml +='<option value="'+inId+'">'+inName+'</option>';
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_PUP_CustomerBox').innerHTML = myHtml;
	$( "#CUSTKIN_PUP_Customer" ).selectmenu();
}



//----------------------------------------------------------------





function CUSTKIN_KTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"320_10",jDataArr:{}},
        success:function(data){
        CUSTKIN_KTYPES_ARRAY =[];
        CUSTKIN_KTYPES_ARRAY = data;
        //CUSTKIN_KTYPES_ARRAY_BuildSELECT('-1');
        CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CUSTKIN_PUP_kinType">';
	//myHtml +='<option value="%">ΟΛΕΣ </option>';
	for (var i=0; i< CUSTKIN_KTYPES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTKIN_KTYPES_ARRAY[i][0]+'">'+CUSTKIN_KTYPES_ARRAY[i][1]+'</option>';
		if(CUSTKIN_KTYPES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTKIN_KTYPES_ARRAY[i][0]+'" SELECTED>'+CUSTKIN_KTYPES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_PUP_kinTypeBox').innerHTML = myHtml;
	$( "#CUSTKIN_PUP_kinType" ).selectmenu();

		
	//$('#CUSTKIN_PUP_parseires').width(160);
	//$('#CUSTKIN_PUP_parseires').css({'width': 160});
	
}



/*
function CUSTKIN_KTYPES_ARRAY_Build_EMPTY_POPUPSELECT(){
	var myHtml = '<SELECT id="CUSTKIN_PUP_kinType">';
	myHtml +='<option value="-1">Επιλέξτε Πελάτη</option>';
	myHtml+='</SELECT>';
	document.getElementById('CUSTKIN_PUP_kinTypeBox').innerHTML = myHtml;
	$( "#CUSTKIN_PUP_kinType" ).selectmenu();
}
*/









function  CUSTKIN_ARRAY_AddBtn(){
	
	var pup_Dttm =  getCurrentLocalHumanDateTime();
	$('#CUSTKIN_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CUSTKIN_PUP_Dttm').val(pup_Dttm);
	CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT('-1');
	//CUSTKIN_PUP_CUST_ARRAY_Build_EMPTY_POPUPSELECT();
	$('#CUSTKIN_PUP_aitiologia').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][8]);
	$('#CUSTKIN_PUP_ammount').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][3]);
	
	
	var searchCustFlt = 'id:'+CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][7];
	 $('#CUSTKIN_PUP_SeacrhCust').val(searchCustFlt);
	 CUSTKIN_PUP_CUST_ARRAY_getJSON(); 
	

	$('#CUSTKIN_PopUpWindow').show();
	$('#CUSTKIN_PUP_OkBtn').unbind("click").click(function(event){ CUSTKIN_ARRAY_SaveNewRecordToDatabase();  $("#CUSTKIN_PopUpWindow").hide();});
}




function CUSTKIN_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = convertHumanToMySqlDateTime( $('#CUSTKIN_PUP_Dttm').val()+':00' );
	myPostArr[2] =  $('#CUSTKIN_PUP_kinType').val() ;
	myPostArr[3] =  $('#CUSTKIN_PUP_Customer').val() ;
	myPostArr[4] = validatefix( $('#CUSTKIN_PUP_aitiologia').val() );
	myPostArr[5] = validatefixNum( $('#CUSTKIN_PUP_ammount').val() );
	myPostArr[6] = USER_ID;

	var $ok=1;
	if($('#CUSTKIN_PUP_Customer').val()=='-1'){$ok=0;alert('No Customer!');}
	if(validatefixNum( $('#CUSTKIN_PUP_ammount').val() )=='0'){$ok=0;alert('No Ammount!');}

	if($ok==1){
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"320_10",jDataArr:myPostArr},
        success:function(data){
        	CUSTKIN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	}//end if ok=1
	
}





function  CUSTKIN_ARRAY_EditBtn(){
	$('#CUSTKIN_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#CUSTKIN_PUP_Dttm').val(  convertMySQLtoHumanDateTime((CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][1]).toString()) );
	CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][9]);
	CUSTKIN_PUP_CUST_ARRAY_Build_CUSTOM_POPUPSELECT(  CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][7] , CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][8]  );
	$('#CUSTKIN_PUP_aitiologia').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][2]);
	$('#CUSTKIN_PUP_ammount').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][3]);
	$('#CUSTKIN_PopUpWindow').show();
	$('#CUSTKIN_PUP_OkBtn').unbind("click").click(function(event){ CUSTKIN_ARRAY_SaveEditedRecordToDatabase();  $("#CUSTKIN_PopUpWindow").hide();});
}


function CUSTKIN_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CUSTKIN_ARRAY_ID;
	myPostArr[1] = convertHumanToMySqlDateTime( $('#CUSTKIN_PUP_Dttm').val()+':00' );
	myPostArr[2] =  $('#CUSTKIN_PUP_kinType').val() ;
	myPostArr[3] =  $('#CUSTKIN_PUP_Customer').val() ;
	myPostArr[4] = validatefix( $('#CUSTKIN_PUP_aitiologia').val() );
	myPostArr[5] = validatefixNum( $('#CUSTKIN_PUP_ammount').val() );
	myPostArr[6] = USER_ID;


	var $ok=1;
	if($('#CUSTKIN_PUP_Customer').val()=='-1'){$ok=0;alert('No Customer!');}
	if(validatefixNum( $('#CUSTKIN_PUP_ammount').val() )=='0'){$ok=0;alert('No Ammount!');}

	
	if($ok==1){
		$.ajax({
	        type:'POST',
	        url:'jcommander.php',
	        dataType: "json",
	        data:{param:"320_20",jDataArr:myPostArr},
	        success:function(data){
	        	CUSTKIN_ARRAY_getJSON();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
	}
	
}








function  CUSTKIN_ARRAY_DeleteBtn(){
	$('#CUSTKIN_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	
	$('#CUSTKIN_PUP_Dttm').val(  convertMySQLtoHumanDateTime((CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][1]).toString()) );
	CUSTKIN_KTYPES_ARRAY_BuildPOPUPSELECT(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][9]);
	CUSTKIN_KTYPES_ARRAY_Build_CUSTOM_POPUPSELECT(  CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][7] , CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][8]  );
	$('#CUSTKIN_PUP_aitiologia').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][2]);
	$('#CUSTKIN_PUP_ammount').val(CUSTKIN_ARRAY[CUSTKIN_ARRAY_POS][3]);
	
	$('#CUSTKIN_PopUpWindow').show();
	$('#CUSTKIN_PUP_OkBtn').unbind("click").click(function(event){ CUSTKIN_ARRAY_SaveDeletedRecordToDatabase();  $("#CUSTKIN_PopUpWindow").hide();});
}


function CUSTKIN_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CUSTKIN_ARRAY_ID;
	myPostArr[1] = convertHumanToMySqlDateTime( $('#CUSTKIN_PUP_Dttm').val()+':00' );
	myPostArr[2] =  $('#CUSTKIN_PUP_kinType').val() ;
	myPostArr[3] =  $('#CUSTKIN_PUP_Customer').val() ;
	myPostArr[4] = validatefix( $('#CUSTKIN_PUP_aitiologia').val() );
	myPostArr[5] = validatefixNum( $('#CUSTKIN_PUP_ammount').val() );
	myPostArr[6] = USER_ID;


	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"320_30",jDataArr:myPostArr},
        success:function(data){
        	CUSTKIN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}













/*

//                  0       1           2          3         4              5                6
//           7                       8
//          9                 10                    11

$resultArr = array();
$sql10 = "SELECT t1.id,t1.dttm, t1.aitiologia,t1.ammount,t1.remarks,t1.fk_parastatika,t1.fk_paytypes,
            t2.id as custId, t2.`name` AS custName,
            t3.id AS ktId, t3.`name` as ktName, t3.multfactor AS ktFactor 
          FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id LEFT JOIN cust_kintypes t3 ON t1.fk_cust_kintypes=t3.id 
          WHERE dttm>='$askedFromDate' AND dttm  <='$askedToDate' AND t2.id LIKE '$CustFLT' 
            AND t2.isactive=1 AND t3.isactive=1 
          ORDER BY t1.dttm,t1.id";
*/



function CUSTKIN_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 /*
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    */
    
	var repBlocksLength =  CUSTKIN_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var CurrBlockNumOfColumns = (CUSTKIN_ARRAY[n]).length;
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += CUSTKIN_ARRAY[n][c] + "\t";
			}
		csv +="\r\n";			
		
	}

	csv +="\r\n";		
	
	
	
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSystemGenCustData.csv");
	document.body.appendChild(link);
    link.click(); 
    
}






//*****************************

/*
function CUSTKIN_SendToMasterServer(){
	if(MASTERSRVURL!=''){
		
		
	}//end if masterserver
	
	
}

function CUSTKIN_GetFromMasterSever(){}

*/
