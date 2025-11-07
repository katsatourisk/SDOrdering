//Copyright Droggitis IT Systems
var  CNFPOSDEV_ARRAY = new Array();
var  CNFPOSDEV_ARRAY_POS ='-1';


var  CNFPOSDEV_VENDORS_ARRAY = [];
var  CNFPOSDEV_POSDEVTYPES_ARRAY = [];

$(document).ready(function(){
	
	$('#CNFPOSDEV_BtnRefresh').unbind("click").click(function(event) {
		    CNFPOSDEV_ARRAY_getJSON();
		});

	
	$('#CNFPOSDEV_BtnAdd').unbind("click").click(function(event) {
		 CNFPOSDEV_ARRAY_AddBtn();
		});
	$('#CNFPOSDEV_BtnEdit').unbind("click").click(function(event) {
		 CNFPOSDEV_ARRAY_EditBtn();
		});
	$('#CNFPOSDEV_BtnDelete').unbind("click").click(function(event) {
		 CNFPOSDEV_ARRAY_DeleteBtn();
		});
	
	$('#CNFPOSDEV_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPOSDEV_PopUpWindow').hide();
		});
	$('#CNFPOSDEV_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPOSDEV_PopUpWindow').hide();
		});	
	
	
	$('#CNFPOSDEV_PUP2_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPOSDEV2_PopUpWindow').hide();
		});
	$('#CNFPOSDEV_PUP2_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPOSDEV2_PopUpWindow').hide();
		});
	
	
	

	$('#CNFPOSDEV_BtnLink').unbind("click").click(function(event) {
		 CNFPOSDEV_LinkToPosDevice();
	});
	
	
	$('#CNFPOSDEV_BtnProviderLink').unbind("click").click(function(event) {
		
		if (confirm('Link Seleccted Device To Provider Link. Proceed?')) {
			CNFPOSDEV_LinkPosDeviceToProvider();
		} else {
		  // Do nothing!
		 // console.log('Thing was not saved to the database.');
		}	
	});
	
	
	$('#CNFPOSDEV_BtnGetTerminalsList').unbind("click").click(function(event) {
		
		if (confirm('Download Terminals List. Proceed?')) {
			CNFPOSDEV_GetEftPosTerminalList();
		} else {
		  // Do nothing!
		 // console.log('Thing was not saved to the database.');
		}
		
		
	});
	
	
	$('#CNFPOSDEV_BtnDevTest').unbind("click").click(function(event) {
		
		if (confirm('Test Devcie Connection. Proceed?')) {
			CNFPOSDEV_PosDevTestButton		} else {
		  // Do nothing!
		 // console.log('Thing was not saved to the database.');
		}

	});
	
	
	
	
	// CNFPOSDEV_init();
});






function  CNFPOSDEV_init(){
	  $.when( CNFPOSDEV_VENDORS_ARRAY_getJSON()).done(function(){
		  $.when( CNFPOSDEV_POSDEVTYPES_ARRAY_getJSON()).done(function(){
			   CNFPOSDEV_ARRAY_getJSON();
		   });  
	   });  
}





function  CNFPOSDEV_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"936_00",jDataArr:{}},
        success:function(data){
        	 CNFPOSDEV_ARRAY =[];
        	 CNFPOSDEV_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	 CNFPOSDEV_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //                                   0               1                             2                                           3                                              4                                                5                                      6                    7   
     $sql10 = "SELECT t1.id, t1.`name`, ifNULL(t1.tid,'NONE'), IFNULL(t1.mid,'NONE'), IFNULL(t1.token,'NONE'), IFNULL(t1.devkey,'NONE'), t1.testmode,t1.isactive,
                                 8                                    9                            10
                t2.id AS vId, t2.`name` AS vName , IFNULL(t1.remarks,''),
                                      11                                                     12 
                t3.id AS podevtypeId, t3.`name` AS posdevtypeName    
            FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_posvendors=t2.id 
            WHERE t1.id>1 AND t2.id>1 
            ORDER BY t1.`name`,t1.id ";

*/

function  CNFPOSDEV_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id=" CNFPOSDEV_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Vendor</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >MID</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >TID</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Token</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Key</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Normal-Test</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n< CNFPOSDEV_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick=" CNFPOSDEV_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][9]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][4]).toString()).substr(0, 50) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSDEV_ARRAY[n][5]).toString()).substr(0, 50) +'</div>';
	            
	            
	               myTempImg ='<IMG SRC="../img/off30.png"></IMG>';
				   if (parseInt( CNFPOSDEV_ARRAY[n][6])=='0'){myTempImg ='<IMG SRC="../img/on30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            
	            
	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt( CNFPOSDEV_ARRAY[n][7])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPOSDEV_Content').html(Div4Html);

	
}


function  CNFPOSDEV_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var  CNFPOSDEV_ARRAYΥ_JQGridLine = '#CNFPOSDEV_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPOSDEV_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$( CNFPOSDEV_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	 CNFPOSDEV_ARRAY_POS = inValint;
	 CNFPOSDEV_ARRAY_ID=  CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][0];
	//alert('Selected POS' +  CNFPOSDEV_ARRAY_POS + '     id: '+  CNFPOSDEV_ARRAY_ID);
}




//***********************************************

function  CNFPOSDEV_VENDORS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"936_10",jDataArr:{}},
        success:function(data){
         CNFPOSDEV_VENDORS_ARRAY =[];
         CNFPOSDEV_VENDORS_ARRAY = data;
         CNFPOSDEV_VENDORS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}






function  CNFPOSDEV_VENDORS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFPOSDEV_PUP_vendor">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i<  CNFPOSDEV_VENDORS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ CNFPOSDEV_VENDORS_ARRAY[i][0]+'">'+ CNFPOSDEV_VENDORS_ARRAY[i][1]+'</option>';
		if( CNFPOSDEV_VENDORS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ CNFPOSDEV_VENDORS_ARRAY[i][0]+'" SELECTED>'+ CNFPOSDEV_VENDORS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	
	//document.getElementById(' CNFPOSDEV_PUP_vendorBox').innerHTML = myHtml;	
	document.getElementById('CNFPOSDEV_PUP_vendorBox').innerHTML = myHtml;

}







//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

//***********************************************

function  CNFPOSDEV_POSDEVTYPES_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"936_20",jDataArr:{}},
      success:function(data){
       CNFPOSDEV_POSDEVTYPES_ARRAY =[];
       CNFPOSDEV_POSDEVTYPES_ARRAY = data;
       CNFPOSDEV_POSDEVTYPES_ARRAY_BuildPOPUPSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}


/*

function  CNFPOSDEV_POSDEVTYPES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id=" CNFPOSDEV_PUP_vendor">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i<  CNFPOSDEV_POSDEVTYPES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][0]+'">'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][1]+'</option>';
		if( CNFPOSDEV_POSDEVTYPES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][0]+'" SELECTED>'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	
	//document.getElementById(' CNFPOSDEV_PUP_vendorBox').innerHTML = myHtml;	
	document.getElementById('CNFPOSDEV_PUP_vendorBox').innerHTML = myHtml;

}
*/

	function CNFPOSDEV_POSDEVTYPES_ARRAY_BuildPOPUPSELECT(inVal){
		var myHtml = '<SELECT id="CNFPOSDEV_PUP_PosDevType">';
		for (var i=0; i<  CNFPOSDEV_POSDEVTYPES_ARRAY.length; i++){
			var myLineHtml ='<option value="'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][0]+'">'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][1]+'</option>';
			if( CNFPOSDEV_POSDEVTYPES_ARRAY[i][0] == inVal){
				myLineHtml ='<option value="'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][0]+'" SELECTED>'+ CNFPOSDEV_POSDEVTYPES_ARRAY[i][1]+'</option>';
			}
			myHtml+=myLineHtml;
		}
		myHtml+='</SELECT>';
		document.getElementById('CNFPOSDEV_PUP_PosDevTypeBox').innerHTML = myHtml;
	}







//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
























function   CNFPOSDEV_ARRAY_AddBtn(){
	$('#CNFPOSDEV_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFPOSDEV_PUP_name').val('');
	 CNFPOSDEV_VENDORS_ARRAY_BuildSELECT('-1');
	$('#CNFPOSDEV_PUP_tid').val('');
	$('#CNFPOSDEV_PUP_mid').val('');
	$('#CNFPOSDEV_PUP_Token').val('');
	$('#CNFPOSDEV_PUP_DevKey').val('');
	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', true);
	$('#CNFPOSDEV_PUP_remarks').val('');
	CNFPOSDEV_POSDEVTYPES_ARRAY_BuildPOPUPSELECT('-1');
	
	
	
	$('#CNFPOSDEV_PopUpWindow').show();
	$('#CNFPOSDEV_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSDEV_ARRAY_SaveNewRecordToDatabase();  $("#CNFPOSDEV_PopUpWindow").hide();});
}





function  CNFPOSDEV_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPOSDEV_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSDEV_PUP_vendor').val() );
	myPostArr[3] = validatefix( $('#CNFPOSDEV_PUP_tid').val() );
	myPostArr[4] = validatefix( $('#CNFPOSDEV_PUP_mid').val() );
	myPostArr[5] = validatefix( $('#CNFPOSDEV_PUP_Token').val() );
	myPostArr[6] = validatefix( $('#CNFPOSDEV_PUP_DevKey').val() );
	myPostArr[7] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[9] = validatefix( $('#CNFPOSDEV_PUP_PosDevType').val() );
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_10",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


/*
 *     //                                   0               1                             2                                           3                                              4                                                5                                      6                    7   
     $sql10 = "SELECT t1.id, t1.`name`, ifNULL(t1.tid,'NONE'), IFNULL(t1.mid,'NONE'), IFNULL(t1.token,'NONE'), IFNULL(t1.devkey,'NONE'), t1.testmode,t1.isactive,
                                 8                                    9                            10
                t2.id AS vId, t2.`name` AS vName , IFNULL(t1.remarks,''),
                                      11                                                     12 
                t3.id AS podevtypeId, t3.`name` AS posdevtypeName    
            FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_posvendors=t2.id 
            WHERE t1.id>1 AND t2.id>1 
            ORDER BY t1.`name`,t1.id ";

*/



function   CNFPOSDEV_ARRAY_EditBtn(){
	$('#CNFPOSDEV_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	
	
	$('#CNFPOSDEV_PUP_name').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][1]);
	 CNFPOSDEV_VENDORS_ARRAY_BuildSELECT( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][8]);
	$('#CNFPOSDEV_PUP_tid').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][2]);
	$('#CNFPOSDEV_PUP_mid').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][3]);
	$('#CNFPOSDEV_PUP_Token').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][4]);
	$('#CNFPOSDEV_PUP_DevKey').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][5]);
	$('#CNFPOSDEV_PUP_remarks').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][10]);
	
	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', false);
	if( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][6]=="0"){	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', true);}
	CNFPOSDEV_POSDEVTYPES_ARRAY_BuildPOPUPSELECT( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][11]);

	$('#CNFPOSDEV_PopUpWindow').show();
	$('#CNFPOSDEV_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSDEV_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPOSDEV_PopUpWindow").hide();});
}


function  CNFPOSDEV_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSDEV_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSDEV_PUP_vendor').val() );
	myPostArr[3] = validatefix( $('#CNFPOSDEV_PUP_tid').val() );
	myPostArr[4] = validatefix( $('#CNFPOSDEV_PUP_mid').val() );
	myPostArr[5] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[6] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[6] = '1';}
	myPostArr[7] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[9] = validatefix( $('#CNFPOSDEV_PUP_PosDevType').val() );
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_20",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function   CNFPOSDEV_ARRAY_DeleteBtn(){
	$('#CNFPOSDEV_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFPOSDEV_PUP_name').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][1]);
	 CNFPOSDEV_VENDORS_ARRAY_BuildSELECT( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][8]);
	$('#CNFPOSDEV_PUP_tid').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][2]);
	$('#CNFPOSDEV_PUP_mid').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][3]);
	$('#CNFPOSDEV_PUP_Token').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][4]);
	$('#CNFPOSDEV_PUP_DevKey').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][5]);
	$('#CNFPOSDEV_PUP_remarks').val( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][10]);
	
	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', false);
	if( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][6]=="0"){	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', true);}
	CNFPOSDEV_POSDEVTYPES_ARRAY_BuildPOPUPSELECT( CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][11]);
	
	$('#CNFPOSDEV_PopUpWindow').show();
	$('#CNFPOSDEV_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSDEV_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPOSDEV_PopUpWindow").hide();});
}


function  CNFPOSDEV_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSDEV_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSDEV_PUP_vendor').val() );
	myPostArr[3] = validatefix( $('#CNFPOSDEV_PUP_tid').val() );
	myPostArr[4] = validatefix( $('#CNFPOSDEV_PUP_mid').val() );
	myPostArr[5] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[6] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[6] = '1';}
	myPostArr[7] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[9] = validatefix( $('#CNFPOSDEV_PUP_PosDevType').val() );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_30",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}





/*
function  CNFPOSDEV_PrintToPOSPrinter(){
	// CNFPOSDEV_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =  CNFPOSDEV_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_50",jDataArr:myPostArr},
        success:function(data){
        	// CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}
*/







function 		 CNFPOSDEV_LinkToPosDevice(){
	
	$('#CNFPOSDEV_PUP2_TopTitle').html('ΑΑΔΕ Link');
	
	
	$('#CNFPOSDEV_PUP2_aadepswd').val('');
	 CNFPOSDEV_VENDORS_ARRAY_BuildSELECT('-1');
	$('#CNFPOSDEV_PUP_tid').val('');
	$('#CNFPOSDEV_PUP_mid').val('');
	$('#CNFPOSDEV_PUP_Token').val('');
	$('#CNFPOSDEV_PUP_DevKey').val('');
	$('#CNFPOSDEV_PUP_TestSlider').prop('checked', true);
	$('#CNFPOSDEV_PUP_remarks').val('');
	
	
	
	$('#CNFPOSDEV2_PopUpWindow').show();
	$('#CNFPOSDEV_PUP2_OkBtn').unbind("click").click(function(event){  CNFPOSDEV_LinkToPosDevice_goAjax();  $("#CNFPOSDEV2_PopUpWindow").hide();});
	
}



function 		 CNFPOSDEV_LinkToPosDevice_goAjax(){
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSDEV_PUP2_aadepswd').val() );

	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_50",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function CNFPOSDEV_GetEftPosTerminalList(){
	
	var CNFPOSDEV_LinkPosDeviceToProviderPOSKEY = 'NONE';
	
	CNFPOSDEV_LinkPosDeviceToProviderPOSKEY =  CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][5];
	
	if(CNFPOSDEV_LinkPosDeviceToProviderPOSKEY=='NONE'){
		alert('No Key On PosDevice! ');
		return;
	}
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_55",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
}








function CNFPOSDEV_LinkPosDeviceToProvider(){
	var CNFPOSDEV_LinkPosDeviceToProviderPOSKEY = 'NONE';
	CNFPOSDEV_LinkPosDeviceToProviderPOSKEY =  CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][5];
	if(CNFPOSDEV_LinkPosDeviceToProviderPOSKEY=='NONE'){
		alert('No Key On PosDevice! ');
		return;
	}
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_60",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
		
}











function CNFPOSDEV_PosDevTestButton(){
	
	var CNFPOSDEV_LinkPosDeviceToProviderPOSKEY = 'NONE';
	
	CNFPOSDEV_LinkPosDeviceToProviderPOSKEY =  CNFPOSDEV_ARRAY[ CNFPOSDEV_ARRAY_POS][5];
	
	if(CNFPOSDEV_LinkPosDeviceToProviderPOSKEY=='NONE'){
		alert('No Key On PosDevice! ');
		return;
	}
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"936_80",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSDEV_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
}













