//Copyright Droggitis IT Systems
var CNFIMPORTGEN2_ARRAY = new Array();
var CNFIMPORTGEN2_ARRAY_POS ='-1';



$(document).ready(function(){
	/*
	$('#CNFIMPORTGEN2_BtnRefresh').unbind("click").click(function(event) {
		   CNFIMPORTGEN2_ARRAY_getJSON();
		});

	*/
	$('#CNFIMPORTGEN2_BtnDataImport').unbind("click").click(function(event) {
		CNFIMPORTGEN2_ARRAY_dataImportBtn();
	});
	
	$('#CNFIMPORTGEN2_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFIMPORTGEN2_PopUpWindow').hide();
		});
	$('#CNFIMPORTGEN2_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFIMPORTGEN2_PopUpWindow').hide();
		});	
	
	//CNFIMPORTGEN2_init();
});


function CNFIMPORTGEN2_init(){
	/*
}
	  $.when(CNFIMPORTGEN2_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFIMPORTGEN2_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFIMPORTGEN2_ARRAY_getJSON();
		   });  
	   });  
	   */
}







function  CNFIMPORTGEN2_ARRAY_dataImportBtn(){
	$('#CNFIMPORTGEN2_PUP_TopTitle').html('Data Import');
	$('#CNFIMPORTGEN2_PUP_Dbname').val('RSystem_OLD');
	$('#CNFIMPORTGEN2_PUP_pswd').val('');
	$('#CNFIMPORTGEN2_PopUpWindow').show();
	$('#CNFIMPORTGEN2_PUP_OkBtn').unbind("click").click(function(event){ CNFIMPORTGEN2_ARRAY_GoImportToDatabase();  $("#CNFIMPORTGEN2_PopUpWindow").hide();});
}





function CNFIMPORTGEN2_ARRAY_GoImportToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFIMPORTGEN2_PUP_Dbname').val() );

    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	
	
	var OkToGo =1;
	if($('#CNFIMPORTGEN2_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#CNFIMPORTGEN2_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"990_10",jDataArr:myPostArr},
		        success:function(data){
		        	alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}



