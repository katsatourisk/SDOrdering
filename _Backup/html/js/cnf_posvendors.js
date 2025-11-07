//Copyright Droggitis IT Systems
var  CNFPOSVEND_ARRAY = new Array();
var  CNFPOSVEND_ARRAY_POS ='-1';




$(document).ready(function(){
	
	$('#CNFPOSVEND_BtnRefresh').unbind("click").click(function(event) {
		    CNFPOSVEND_ARRAY_getJSON();
		});

	
	$('#CNFPOSVEND_BtnAdd').unbind("click").click(function(event) {
		 CNFPOSVEND_ARRAY_AddBtn();
		});
	$('#CNFPOSVEND_BtnEdit').unbind("click").click(function(event) {
		 CNFPOSVEND_ARRAY_EditBtn();
		});
	$('#CNFPOSVEND_BtnDelete').unbind("click").click(function(event) {
		 CNFPOSVEND_ARRAY_DeleteBtn();
		});
	
	$('#CNFPOSVEND_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPOSVEND_PopUpWindow').hide();
		});
	$('#CNFPOSVEND_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPOSVEND_PopUpWindow').hide();
		});	
	
	
	$('#CNFPOSVEND_PUP2_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPOSVEND2_PopUpWindow').hide();
		});
	$('#CNFPOSVEND_PUP2_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPOSVEND2_PopUpWindow').hide();
		});
	
	
	
	

	
	
	
	$('#CNFPOSVEND_BtnRegisterCompany').unbind("click").click(function(event) {
		
		var currDialogText =CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][1]+ '     Register Company to CloudPosDriver - Are You Sure?';
		if(CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][7] == 'NONE'){
				if(confirm(currDialogText)){
					CNFPOSVEND_RegisterCompany_goAjax();
			    }
			    else{
			        return false;
			    }
		}else{
			alert('Company Seems to be Registered.')
		}
	});
	
	
	
	
	
	
	$('#CNFPOSVEND_BtnUnRegisterCompany').unbind("click").click(function(event) {
		
		var currDialogText =CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][1]+ '    DELETE Compay Registration From CloudPosDriver - Are You Sure?';
		if(CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][7] != 'NONE'){
			if(confirm(currDialogText)){
				CNFPOSVEND_UnRegisterCompany_goAjax();
		    }
		    else{
		        return false;
		    }
	}else{
		alert('Company Seems NOT to be Registered.')
	}
		
	});
	
	
	
	
	
	$('#CNFPOSVEND_BtnResetAPItoken').unbind("click").click(function(event) {
		
		var currDialogText =CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][1]+ '    CloudPosDriver Reset API Token  -  Are You Sure?';
	
		if(confirm(currDialogText)){
			CNFPOSVEND_ResetCompToken();
	    }
	    else{
	        return false;
	    }
		
		
		 
	});
	
	/*
	$('#CNFPOSVEND_BtnGetTerminalsList').unbind("click").click(function(event) {
		CNFPOSVEND_GetEftPosTerminalList();
	});
	*/
	
	$('#CNFPOSVEND_BtnCompLoginTest').unbind("click").click(function(event) {
		
		if(confirm(" Company Login Test - Are You Sure?")){
			CNFPOSVEND_PosDevCompLoginTest();

	    }
	    else{
	        return false;
	    }
	});	
		
		
		
		$('#CNFPOSVEND_BtnCompViewPosTerminals').unbind("click").click(function(event) {
			
			if(confirm(" View Available POS Terminals - Are You Sure?")){
				CNFPOSVEND_PosDevViewAvailablePOSTerminals();
				//CNFPOSVEND_PosDevViewAvailablePOSTerminalsTEST();


		    }
		    else{
		        return false;
		    }
			
		});	
	
	
	
	
	
	// CNFPOSVEND_init();
});






function  CNFPOSVEND_init(){
	  CNFPOSVEND_ARRAY_getJSON();
}





function  CNFPOSVEND_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"938_00",jDataArr:{}},
        success:function(data){
        	 CNFPOSVEND_ARRAY =[];
        	 CNFPOSVEND_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	 CNFPOSVEND_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //                              0          1      2     3                 4         5                       6                                 7                                                      8
    $sql10 = "SELECT id,`name`,url,testurl,isactive,remarks,aqcuirerid,IFNULL(vendortoken,'NONE'),IFNULL(vendorpswd,'NONE') FROM posvendors WHERE id>1 ORDER BY id ";
       

*/

function  CNFPOSVEND_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id=" CNFPOSVEND_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >URL</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Test URL</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >AqcuirerID</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Token</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n< CNFPOSVEND_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick=" CNFPOSVEND_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSVEND_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSVEND_ARRAY[n][2]).toString()).substr(0, 40) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSVEND_ARRAY[n][3]).toString()).substr(0, 40) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (( CNFPOSVEND_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center; font-size:11px;" >'+ (( CNFPOSVEND_ARRAY[n][7]).toString()).substr(0, 50) +'</div>';
            
	            /*
	               myTempImg ='<IMG SRC="../img/off30.png"></IMG>';
				   if (parseInt( CNFPOSVEND_ARRAY[n][4])=='0'){myTempImg ='<IMG SRC="../img/on30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            */
	            
	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt( CNFPOSVEND_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPOSVEND_Content').html(Div4Html);

	      if( CNFPOSVEND_ARRAY.length>0){
	    	  CNFPOSVEND_ARRAY_POS=0;
	      }
	      
	
}


function  CNFPOSVEND_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var  CNFPOSVEND_ARRAYΥ_JQGridLine = '#CNFPOSVEND_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPOSVEND_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$( CNFPOSVEND_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	 CNFPOSVEND_ARRAY_POS = inValint;
	 CNFPOSVEND_ARRAY_ID=  CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][0];
	//alert('Selected POS' +  CNFPOSVEND_ARRAY_POS + '     id: '+  CNFPOSVEND_ARRAY_ID);
}







function   CNFPOSVEND_ARRAY_AddBtn(){
	$('#CNFPOSVEND_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFPOSVEND_PUP_name').val('');
	$('#CNFPOSVEND_PUP_url').val('');
	$('#CNFPOSVEND_PUP_testurl').val('');
	$('#CNFPOSVEND_PUP_acquirerId').val('');
	$('#CNFPOSVEND_PUP_Token').val('');
	$('#CNFPOSVEND_PUP_DevKey').val('');
	$('#CNFPOSVEND_PUP_remarks').val('');
	
	
	
	$('#CNFPOSVEND_PopUpWindow').show();
	$('#CNFPOSVEND_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSVEND_ARRAY_SaveNewRecordToDatabase();  $("#CNFPOSVEND_PopUpWindow").hide();});
}





function  CNFPOSVEND_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSVEND_PUP_url').val() );
	myPostArr[3] = validatefix( $('#CNFPOSVEND_PUP_testurl').val() );
	myPostArr[4] = validatefix( $('#CNFPOSVEND_PUP_acquirerId').val() );
	myPostArr[5] = validatefix( $('#CNFPOSVEND_PUP_Token').val() );
	myPostArr[6] = validatefix( $('#CNFPOSVEND_PUP_DevKey').val() );
	myPostArr[7] = validatefix( $('#CNFPOSVEND_PUP_remarks').val() );
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_10",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 *     //                              0          1      2     3                 4         5                       6                                 7                                                      8                                                       9
    $sql10 = "SELECT id,`name`,url,testurl,isactive,remarks,aqcuirerid,IFNULL(vendortoken,'NONE'),IFNULL(vendorpswd,'NONE'),IFNULL(sysmsg,'NONE') FROM posvendors WHERE id>1 ORDER BY id ";
       
	$('#CNFPOSVEND_PUP_name').val('');
	$('#CNFPOSVEND_PUP_url').val('');
	$('#CNFPOSVEND_PUP_testurl').val('');
	$('#CNFPOSVEND_PUP_acquirerId').val('');
	$('#CNFPOSVEND_PUP_Token').val('');
	$('#CNFPOSVEND_PUP_DevKey').val('');
	$('#CNFPOSVEND_PUP_remarks').val('');
	
	
*/


function   CNFPOSVEND_ARRAY_EditBtn(){
	$('#CNFPOSVEND_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	
	$('#CNFPOSVEND_PUP_name').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][1]);
	$('#CNFPOSVEND_PUP_url').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][2]);
	$('#CNFPOSVEND_PUP_testurl').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][3]);
	$('#CNFPOSVEND_PUP_acquirerId').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][6]);
	$('#CNFPOSVEND_PUP_Token').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][7]);
	$('#CNFPOSVEND_PUP_DevKey').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][8]);
	$('#CNFPOSVEND_PUP_remarks').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][5]);
	
	

	$('#CNFPOSVEND_PopUpWindow').show();
	$('#CNFPOSVEND_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSVEND_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPOSVEND_PopUpWindow").hide();});
}


function  CNFPOSVEND_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSVEND_PUP_url').val() );
	myPostArr[3] = validatefix( $('#CNFPOSVEND_PUP_testurl').val() );
	myPostArr[4] = validatefix( $('#CNFPOSVEND_PUP_acquirerId').val() );
	myPostArr[5] = validatefix( $('#CNFPOSVEND_PUP_Token').val() );
	myPostArr[6] = validatefix( $('#CNFPOSVEND_PUP_DevKey').val() );
	myPostArr[7] = validatefix( $('#CNFPOSVEND_PUP_remarks').val() );
	
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_20",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function   CNFPOSVEND_ARRAY_DeleteBtn(){
	$('#CNFPOSVEND_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	
	$('#CNFPOSVEND_PUP_name').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][1]);
	$('#CNFPOSVEND_PUP_url').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][2]);
	$('#CNFPOSVEND_PUP_testurl').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][3]);
	$('#CNFPOSVEND_PUP_acquirerId').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][6]);
	$('#CNFPOSVEND_PUP_Token').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][7]);
	$('#CNFPOSVEND_PUP_DevKey').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][8]);
	$('#CNFPOSVEND_PUP_remarks').val( CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][5]);
	
	$('#CNFPOSVEND_PopUpWindow').show();
	$('#CNFPOSVEND_PUP_OkBtn').unbind("click").click(function(event){  CNFPOSVEND_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPOSVEND_PopUpWindow").hide();});
}


function  CNFPOSVEND_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSVEND_PUP_url').val() );
	myPostArr[3] = validatefix( $('#CNFPOSVEND_PUP_testurl').val() );
	myPostArr[4] = validatefix( $('#CNFPOSVEND_PUP_acquirerId').val() );
	myPostArr[5] = validatefix( $('#CNFPOSVEND_PUP_Token').val() );
	myPostArr[6] = validatefix( $('#CNFPOSVEND_PUP_DevKey').val() );
	myPostArr[7] = validatefix( $('#CNFPOSVEND_PUP_remarks').val() );
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_30",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}





/*
function  CNFPOSVEND_PrintToPOSPrinter(){
	// CNFPOSVEND_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =  CNFPOSVEND_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_50",jDataArr:myPostArr},
        success:function(data){
        	// CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}
*/






/*
function 		 CNFPOSVEND_RegisterCompany(){
	
	$('#CNFPOSVEND_PUP2_TopTitle').html('RegisterCompany');
	
	
	$('#CNFPOSVEND_PUP2_aadepswd').val('');
	 CNFPOSVEND_VENDORS_ARRAY_BuildSELECT('-1');
	$('#CNFPOSVEND_PUP_tid').val('');
	$('#CNFPOSVEND_PUP_mid').val('');
	$('#CNFPOSVEND_PUP_Token').val('');
	$('#CNFPOSVEND_PUP_DevKey').val('');
	$('#CNFPOSVEND_PUP_TestSlider').prop('checked', true);
	$('#CNFPOSVEND_PUP_remarks').val('');
	
	
	
	$('#CNFPOSVEND2_PopUpWindow').show();
	$('#CNFPOSVEND_PUP2_OkBtn').unbind("click").click(function(event){  CNFPOSVEND_RegisterCompany_goAjax();  $("#CNFPOSVEND2_PopUpWindow").hide();});
	
}
*/




function 		 CNFPOSVEND_RegisterCompany_goAjax(){
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	//myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP2_aadepswd').val() );

	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_50",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function 		 CNFPOSVEND_UnRegisterCompany_goAjax(){
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	//myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP2_aadepswd').val() );

	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_52",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function CNFPOSVEND_GetEftPosTerminalList(){
	
	var CNFPOSVEND_ResetCompTokenPOSKEY = 'NONE';
	
	CNFPOSVEND_ResetCompTokenPOSKEY =  CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][5];
	
	if(CNFPOSVEND_ResetCompTokenPOSKEY=='NONE'){
		alert('No Key On PosDevice! ');
		return;
	}
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_55",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
}








function CNFPOSVEND_ResetCompToken(){
	
		
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_55",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
		
}





function CNFPOSVEND_PosDevCompLoginTest(){
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_60",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        	 alert('Message:  '   + CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][9]);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}











/*
function CNFPOSVEND_PosDevCompLoginTest(){
	
	var CNFPOSVEND_CloudPOSCompToken = 'BEARER '+CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][7];

	 const url = new URL( "https://billing-dev.businesscloud.gr/api/v2/terminals");
	
		const headers = {
		    "Authorization": CNFPOSVEND_CloudPOSCompToken,
		    "Content-Type": "application/json",
		    "Accept": "application/json",
		};
	
		fetch(url, {
		    method: "GET",
		    headers,
		}).then(response => {
		    if (!response.ok) {
		        //throw new Error("Network response was not ok " + response.statusText);
		    	alert("Network response was not ok " + response.statusText);
		      }
		      alert(response.json());
		      return response.json(); // parse JSON
		      
		    })
		    .then(data => {
		      //console.log("Received data:", data);
		      //alert(data);
		    })
		    .catch(error => {
		      //console.error("Fetch error:", error);
		    	alert("Fetch error:");
		    });

}
*/





function CNFPOSVEND_PosDevViewAvailablePOSTerminals(){
	
	var myPostArr= new Array();	
	myPostArr[0] =  CNFPOSVEND_ARRAY_ID;
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"938_65",jDataArr:myPostArr},
        success:function(data){
        	 CNFPOSVEND_ARRAY_getJSON();
        	 alert('Message:  '   + CNFPOSVEND_ARRAY[ CNFPOSVEND_ARRAY_POS][9]);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}








function CNFPOSVEND_PosDevCompLoginTestJSTEST(){
	
	const url = new URL("https://billing-dev.businesscloud.gr/api/v2/login");

		const headers = {
		    "Authorization": "Bearer 72|oT6EqRbKfZMCUowhiSfjJcdYx4uZrFGdqi5ZK7CO220206b2",
		    "Content-Type": "application/json",
		    "Accept": "application/json",
		};

		fetch(url, {
		    method: "POST",
		    headers,
		}).then(response => response.json());
	
}



function CNFPOSVEND_PosDevViewAvailablePOSTerminalsTEST(){
	
	const url = new URL("https://billing-dev.businesscloud.gr/api/v2/terminals");

		const headers = {
		    "Authorization":  "Bearer 72|oT6EqRbKfZMCUowhiSfjJcdYx4uZrFGdqi5ZK7CO220206b2",
		    "Content-Type": "application/json",
		    "Accept": "application/json",
		};

		fetch(url, {
		    method: "GET",
		    headers,
		}).then(response => response.json());
		
		
}





