//Copyright Droggitis IT Systems
var CLOSEDAY_ARRAY = new Array();
var CLOSEDAY_ARRAY_POS ='-1';



$(document).ready(function(){
	/*
	$('#CLOSEDAY_BtnRefresh').unbind("click").click(function(event) {
		   CLOSEDAY_ARRAY_getJSON();
		});

	*/
	$('#CLOSEDAY_BtnDataImport').unbind("click").click(function(event) {
		CLOSEDAY_ARRAY_dataImportBtn();
	});
	
	$('#CLOSEDAY_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CLOSEDAY_PopUpWindow').hide();
		});
	$('#CLOSEDAY_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CLOSEDAY_PopUpWindow').hide();
		});	
	
	//CLOSEDAY_init();
});


function CLOSEDAY_init(){
	/*
}
	  $.when(CLOSEDAY_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CLOSEDAY_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CLOSEDAY_ARRAY_getJSON();
		   });  
	   });  
	   */
}




function  CLOSEDAY_ARRAY_dataImportBtn(){
	//$('#CLOSEDAY_PUP_TopTitle').html('Data Import');
	//$('#CLOSEDAY_PUP_Dbname').val('RSystem_OLD');
	$('#CLOSEDAY_PUP_pswd').val('');
	$('#CLOSEDAY_PopUpWindow').show();
	$('#CLOSEDAY_PUP_OkBtn').unbind("click").click(function(event){ CLOSEDAY_ARRAY_GoToDatabase();  $("#CLOSEDAY_PopUpWindow").hide();});
}





function CLOSEDAY_ARRAY_GoToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	//myPostArr[1] = validatefix( $('#CLOSEDAY_PUP_Dbname').val() );

    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	
	
	var OkToGo =1;
	if($('#CLOSEDAY_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#CLOSEDAY_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"120_30",jDataArr:myPostArr},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}



