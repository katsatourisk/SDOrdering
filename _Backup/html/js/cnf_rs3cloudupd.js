//Copyright Droggitis IT Systems
var CNFCLOUDUPD_ARRAY = [];
var CNFCLOUDUPD_ARRAY_POS ='-1';


var CNFCLOUDUPD_CUST_ARRAY = [];
var CNFCLOUDUPD_CUSTKIN_ARRAY = [];

/*
 * CNFCLOUDUPD_ARRAY
 
 CNFCLOUDUPD_ARRAY[0] = LocalCustomersData Arr
 CNFCLOUDUPD_ARRAY[1] = LocalCustomersKiniseis Arr
 CNFCLOUDUPD_ARRAY[2] = LocalParastatika Arr
 CNFCLOUDUPD_ARRAY[3] = LocalParlines Arr

 */



$(document).ready(function(){
	/*
	$('#CNFCLOUDUPD_BtnRefresh').unbind("click").click(function(event) {
		   CNFCLOUDUPD_ARRAY_getJSON();
		});

	*/
	$('#CNFCLOUDUPD_BtnCloudUp').unbind("click").click(function(event) {
		CNFCLOUDUPD_ARRAY_dataUpBtn();
	});
	
	/*
	$('#CNFCLOUDUPD_BtnCloudDown').unbind("click").click(function(event) {
		CNFCLOUDUPD_ARRAY_dataDownBtn();
	});
	*/
	
	$('#CNFCLOUDUPD_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFCLOUDUPD_PopUpWindow').hide();
		});
	$('#CNFCLOUDUPD_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFCLOUDUPD_PopUpWindow').hide();
		});	
	
	//CNFCLOUDUPD_init();
});


function CNFCLOUDUPD_init(){
	/*
}
	  $.when(CNFCLOUDUPD_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFCLOUDUPD_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFCLOUDUPD_ARRAY_getJSON();
		   });  
	   });  
	   */
}





function  CNFCLOUDUPD_ARRAY_dataUpBtn(){
	$('#CNFCLOUDUPD_PUP_TopTitle').html('Data Sync');
	$('#CNFCLOUDUPD_PUP_pswd').val('');
	$('#CNFCLOUDUPD_PopUpWindow').show();
	$('#CNFCLOUDUPD_PUP_OkBtn').unbind("click").click(function(event){
		//if(validatefixNum( $('#CNFCLOUDUPD_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}
		var TypedPswd = validatefixNum( $('#CNFCLOUDUPD_PUP_pswd').val());
		var areYouSure =  $('#CNFCLOUDUPD_PUP_sure').val();
		if(TypedPswd=='978777' && areYouSure=='1'){
			CNFCLOUDUPD_UpdateRs3CloudData();
		  //CNFCLOUDUPD_ARRAY_GoSyncDataToMaster(); 
		  $("#CNFCLOUDUPD_PopUpWindow").hide();
		}else{
			 alert('Λάθος Κωδικός!   pswd:'+TypedPswd+'  sure:'+areYouSure);
		}
	});
}






function CNFCLOUDUPD_UpdateRs3CloudData(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"980_10",jDataArr:myPostArr},
        success:function(data){
        	CNFCLOUDUPD_CUST_ARRAY =[];
        	CNFCLOUDUPD_CUST_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}


















/*



function CNFCLOUDUPD_ARRAY_GoSyncDataToMaster(){
	 if(MASTERSRVURL!='0.0.0.0'){
	  $.when(CNFCLOUDUPD_CUST_ARRAY_getJSON()).done(function(){
		  $.when(CNFCLOUDUPD_CUST_ARRAY_SyncUpJSON()).done(function(){
			  $.when(CNFCLOUDUPD_CUST_ARRAY_UpdateLocalJSON()).done(function(){
				  
				 
				  $.when(CNFCLOUDUPD_CUSTKIN_ARRAY_getJSON()).done(function(){
					  $.when(CNFCLOUDUPD_CUSTKIN_ARRAY_SyncUpJSON()).done(function(){
						  $.when(CNFCLOUDUPD_CUSTKIN_ARRAY_UpdateLocalJSON()).done(function(){
							 // CNFCLOUDUPD_ARRAY_getJSON();
						  });
					   });
				   });
				  
				  
				  
				 // CNFCLOUDUPD_CUST_ARRAY_UpdateLocalJSON();
			  });
		   });
	   });
	 }//end if
	
}





function CNFCLOUDUPD_CUST_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"940_00",jDataArr:myPostArr},
        success:function(data){
        	CNFCLOUDUPD_CUST_ARRAY =[];
        	CNFCLOUDUPD_CUST_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function CNFCLOUDUPD_CUST_ARRAY_SyncUpJSON(){
		var currServURL = 'http://'+MASTERSRVURL+'/syncExtData.php';
		
		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"SyncUpCustomersData",jDataArr:CNFCLOUDUPD_CUST_ARRAY},
	        success:function(data){
	        	CNFCLOUDUPD_CUST_ARRAY =[];
	        	CNFCLOUDUPD_CUST_ARRAY = data;
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Master Data Error!');
		    }
	    });
}






function CNFCLOUDUPD_CUST_ARRAY_UpdateLocalJSON(){
	
		return $.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"940_10",jDataArr:CNFCLOUDUPD_CUST_ARRAY},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
}









//*******************************


function CNFCLOUDUPD_CUSTKIN_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"940_10",jDataArr:myPostArr},
        success:function(data){
        	CNFCLOUDUPD_CUSTKIN_ARRAY =[];
        	CNFCLOUDUPD_CUSTKIN_ARRAY = data;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function CNFCLOUDUPD_CUSTKIN_ARRAY_SyncUpJSON(){
		var currServURL = 'http://'+MASTERSRVURL+'/syncExtData.php';
	   // alert('Go JSON 2'+currServURL);

		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"SyncUpCustKiniseisData",jDataArr:CNFCLOUDUPD_CUSTKIN_ARRAY},
	        success:function(data){
	        	CNFCLOUDUPD_CUSTKIN_ARRAY =[];
	        	CNFCLOUDUPD_CUSTKIN_ARRAY = data;
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Master Data Error!');
		    }
	    });
}






function CNFCLOUDUPD_CUSTKIN_ARRAY_UpdateLocalJSON(){
	
	     return $.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"940_12",jDataArr:CNFCLOUDUPD_CUSTKIN_ARRAY},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
}

*/






