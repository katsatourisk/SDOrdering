//Copyright Droggitis IT Systems
var SNFSTRESS_ARRAY = new Array();
var SNFSTRESS_ARRAY_POS ='-1';



$(document).ready(function(){
	/*
	$('#SNFSTRESS_BtnRefresh').unbind("click").click(function(event) {
		   SNFSTRESS_ARRAY_getJSON();
		});

	*/
	$('#SNFSTRESS_BtnDataImport').unbind("click").click(function(event) {
		SNFSTRESS_ARRAY_dataImportBtn();
	});
	
	$('#SNFSTRESS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#SNFSTRESS_PopUpWindow').hide();
		});
	$('#SNFSTRESS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#SNFSTRESS_PopUpWindow').hide();
		});	
	
	//SNFSTRESS_init();
});


function SNFSTRESS_init(){
	/*
}
	  $.when(SNFSTRESS_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(SNFSTRESS_PARGROUPS_ARRAY_getJSON()).done(function(){
			  SNFSTRESS_ARRAY_getJSON();
		   });  
	   });  
	   */
}







function  SNFSTRESS_ARRAY_dataImportBtn(){
	$('#SNFSTRESS_PUP_TopTitle').html('Stress Test - DANGER!!!');
	$('#SNFSTRESS_PUP_Dbname').val('RSystem_OLD');
	$('#SNFSTRESS_PUP_pswd').val('');
	$('#SNFSTRESS_PopUpWindow').show();
	$('#SNFSTRESS_PUP_OkBtn').unbind("click").click(function(event){ SNFSTRESS_ARRAY_Go();  $("#SNFSTRESS_PopUpWindow").hide();});
}





function SNFSTRESS_ARRAY_Go(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SNFSTRESS_PUP_NumOfOrders').val() );
	myPostArr[2] = validatefix( $('#SNFSTRESS_PUP_MinOrderLines').val() );
	myPostArr[3] = validatefix( $('#SNFSTRESS_PUP_MaxOrderLines').val() );
	myPostArr[4] = validatefix( $('#SNFSTRESS_PUP_MaxRemarkLines').val() );
	myPostArr[5] = validatefix( $('#SNFSTRESS_PUP_SleepVal').val() );
	myPostArr[6] = validatefix( $('#SNFSTRESS_PUP_WhatToDo').val() );


    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	
	
	var OkToGo =1;
	if($('#SNFSTRESS_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#SNFSTRESS_PUP_pswd').val() )!='123412341234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"998_10",jDataArr:myPostArr},
		        success:function(data){
		        	SNFSTRESS_ARRAY = [];
		        	SNFSTRESS_ARRAY = data;
		        	//alert("RESULTS: "+ print_r(SNFSTRESS_ARRAY));
		        	SNFSTRESS_ARRAY_CommitOrdersToRSystem();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}







function SNFSTRESS_ARRAY_CommitOrdersToRSystem(){
	   var SNFSTRESS_ARRAYLength = SNFSTRESS_ARRAY.length;
       for(var n=0;n<SNFSTRESS_ARRAYLength;n++){
    	   var myPostArr=[];	
    	   myPostArr = SNFSTRESS_ARRAY[n];
    	   
    	   
    	  // alert(print_r(myPostArr));
    	  sleep_ms(50);
					$.ajax({
				        type:'POST',
				        url:'jdatain.php',
				        dataType: "json",
				        data:{param:"001_10",jDataArr:myPostArr},
				        success:function(data){
				        	//alert("RESULTS: "+ print_r(data));
				        },
					    error: function( jqXhr, textStatus, errorThrown ){
					        alert('Stress Test Command Ajax Data Error!');
					    }
				    });
  
       }
}

