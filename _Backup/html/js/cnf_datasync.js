//Copyright Droggitis IT Systems
var CNFDATASYNC_ARRAY = [];
var CNFDATASYNC_ARRAY_POS ='-1';


var CNFDATASYNC_CUST_ARRAY = [];
var CNFDATASYNC_CUSTKIN_ARRAY = [];

/*
 * CNFDATASYNC_ARRAY
 
 CNFDATASYNC_ARRAY[0] = LocalCustomersData Arr
 CNFDATASYNC_ARRAY[1] = LocalCustomersKiniseis Arr
 CNFDATASYNC_ARRAY[2] = LocalParastatika Arr
 CNFDATASYNC_ARRAY[3] = LocalParlines Arr

 */



$(document).ready(function(){
	/*
	$('#CNFDATASYNC_BtnRefresh').unbind("click").click(function(event) {
		   CNFDATASYNC_ARRAY_getJSON();
		});

	*/
	$('#CNFDATASYNC_BtnCloudUp').unbind("click").click(function(event) {
		CNFDATASYNC_ARRAY_dataUpBtn();
	});
	
	$('#CNFDATASYNC_BtnCloudDown').unbind("click").click(function(event) {
		CNFDATASYNC_ARRAY_dataDownBtn();
	});
	
	
	$('#CNFDATASYNC_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFDATASYNC_PopUpWindow').hide();
		});
	$('#CNFDATASYNC_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFDATASYNC_PopUpWindow').hide();
		});	
	
	//CNFDATASYNC_init();
});


function CNFDATASYNC_init(){
	/*
}
	  $.when(CNFDATASYNC_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFDATASYNC_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFDATASYNC_ARRAY_getJSON();
		   });  
	   });  
	   */
}





function  CNFDATASYNC_ARRAY_dataUpBtn(){
	$('#CNFDATASYNC_PUP_TopTitle').html('Data Sync');
	$('#CNFDATASYNC_PUP_pswd').val('');
	$('#CNFDATASYNC_PopUpWindow').show();
	$('#CNFDATASYNC_PUP_OkBtn').unbind("click").click(function(event){
		//if(validatefixNum( $('#CNFDATASYNC_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}
		var TypedPswd = validatefixNum( $('#CNFDATASYNC_PUP_pswd').val());
		var areYouSure =  $('#CNFDATASYNC_PUP_sure').val();
		if(TypedPswd=='123456' && areYouSure=='1'){
		  CNFDATASYNC_ARRAY_GoSyncDataToMaster(); 
		  $("#CNFDATASYNC_PopUpWindow").hide();
		}else{
			 alert('Λάθος Κωδικός!   pswd:'+TypedPswd+'  sure:'+areYouSure);
		}
	});
}






function CNFDATASYNC_ARRAY_GoSyncDataToMaster(){
	 if(MASTERSRVURL!='0.0.0.0'){
	  $.when(CNFDATASYNC_CUST_ARRAY_getJSON()).done(function(){
		  $.when(CNFDATASYNC_CUST_ARRAY_SyncUpJSON()).done(function(){
			  $.when(CNFDATASYNC_CUST_ARRAY_UpdateLocalJSON()).done(function(){
				  
				 
				  $.when(CNFDATASYNC_CUSTKIN_ARRAY_getJSON()).done(function(){
					  $.when(CNFDATASYNC_CUSTKIN_ARRAY_SyncUpJSON()).done(function(){
						  $.when(CNFDATASYNC_CUSTKIN_ARRAY_UpdateLocalJSON()).done(function(){
							 // CNFDATASYNC_ARRAY_getJSON();
						  });
					   });
				   });
				  
				  
				  
				 // CNFDATASYNC_CUST_ARRAY_UpdateLocalJSON();
			  });
		   });
	   });
	 }//end if
	
}


//CNFDATASYNC_CUSTKIN_ARRAY


//CNFDATASYNC_ARRAY_getJSON();
/*
 * var CNFDATASYNC_CUST_ARRAY = [];
var CNFDATASYNC_CUSTKIN_ARRAY = [];
 */




function CNFDATASYNC_CUST_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"940_00",jDataArr:myPostArr},
        success:function(data){
        	CNFDATASYNC_CUST_ARRAY =[];
        	CNFDATASYNC_CUST_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function CNFDATASYNC_CUST_ARRAY_SyncUpJSON(){
		var currServURL = 'http://'+MASTERSRVURL+'/syncExtData.php';
		
		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"SyncUpCustomersData",jDataArr:CNFDATASYNC_CUST_ARRAY},
	        success:function(data){
	        	CNFDATASYNC_CUST_ARRAY =[];
	        	CNFDATASYNC_CUST_ARRAY = data;
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Master Data Error!');
		    }
	    });
}






function CNFDATASYNC_CUST_ARRAY_UpdateLocalJSON(){
	
		return $.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"940_10",jDataArr:CNFDATASYNC_CUST_ARRAY},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
}









//*******************************


function CNFDATASYNC_CUSTKIN_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"940_10",jDataArr:myPostArr},
        success:function(data){
        	CNFDATASYNC_CUSTKIN_ARRAY =[];
        	CNFDATASYNC_CUSTKIN_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function CNFDATASYNC_CUSTKIN_ARRAY_SyncUpJSON(){
		var currServURL = 'http://'+MASTERSRVURL+'/syncExtData.php';
	   // alert('Go JSON 2'+currServURL);

		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"SyncUpCustKiniseisData",jDataArr:CNFDATASYNC_CUSTKIN_ARRAY},
	        success:function(data){
	        	CNFDATASYNC_CUSTKIN_ARRAY =[];
	        	CNFDATASYNC_CUSTKIN_ARRAY = data;
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Master Data Error!');
		    }
	    });
}






function CNFDATASYNC_CUSTKIN_ARRAY_UpdateLocalJSON(){
	
	     return $.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"940_12",jDataArr:CNFDATASYNC_CUSTKIN_ARRAY},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
}










//*******************************



function CNFDATASYNC_ARRAY_dataDownBtn(){
	
	$('#CNFDATASYNC_PUP_TopTitle').html('Data Sync Down');
	$('#CNFDATASYNC_PUP_pswd').val('');
	$('#CNFDATASYNC_PopUpWindow').show();
	$('#CNFDATASYNC_PUP_OkBtn').unbind("click").click(function(event){
		//if(validatefixNum( $('#CNFDATASYNC_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}
		var TypedPswd = validatefixNum( $('#CNFDATASYNC_PUP_pswd').val());
		var areYouSure =  $('#CNFDATASYNC_PUP_sure').val();
		if(TypedPswd=='123123' && areYouSure=='1'){
			CNFDATASYNC_ARRAY_GoSyncDataFromMaster(); 
		  $("#CNFDATASYNC_PopUpWindow").hide();
		}else{
			 alert('Λάθος Κωδικός!   pswd:'+TypedPswd+'  sure:'+areYouSure);
		}
	});
	
	
}


function CNFDATASYNC_ARRAY_GoSyncDataFromMaster(){
	
	 $.when(CNFDATASYNC_ARRAY_GoSyncDataFromMasterSTEP1()).done(function(){
		 CNFDATASYNC_ARRAY_GoSyncDataFromMasterSTEP2();
	  });
	
	
}




function CNFDATASYNC_ARRAY_GoSyncDataFromMasterSTEP1(){
	var currServURL = 'http://'+MASTERSRVURL+'/syncExtData.php';
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        crossDomain: true,
        url:currServURL,
        dataType: "json",
        data:{param:"SyncDownMasterTablesData",jDataArr:myPostArr},
        success:function(data){
        	CNFDATASYNC_ARRAY =[];
        	CNFDATASYNC_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Master Data Error!');
	    }
    });
	
}



function CNFDATASYNC_ARRAY_GoSyncDataFromMasterSTEP2(){
	
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"940_80",jDataArr:CNFDATASYNC_ARRAY},
        success:function(data){
        	//ITEMGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}






