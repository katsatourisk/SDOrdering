//Copyright Droggitis IT Systems
var CNFDELDATA_ARRAY = new Array();
var CNFDELDATA_ARRAY_POS ='-1';



$(document).ready(function(){
	/*
	$('#CNFDELDATA_BtnRefresh').unbind("click").click(function(event) {
		   CNFDELDATA_ARRAY_getJSON();
		});

	*/
	$('#CNFDELDATA_BtnDelete').unbind("click").click(function(event) {
		CNFDELDATA_ARRAY_delDataBtn();
	});
	
	$('#CNFDELDATA_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFDELDATA_PopUpWindow').hide();
		});
	$('#CNFDELDATA_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFDELDATA_PopUpWindow').hide();
		});	
	
	//CNFDELDATA_init();
});


function CNFDELDATA_init(){
	$('#CNFDELDATA_PUP_pswd').val('');
	/*
}
	  $.when(CNFDELDATA_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFDELDATA_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFDELDATA_ARRAY_getJSON();
		   });  
	   });  
	   */
}







function  CNFDELDATA_ARRAY_delDataBtn(){
	$('#CNFDELDATA_PUP_TopTitle').html('DELETE DATA');
	$('#CNFDELDATA_PUP_pswd').val('');
	$('#CNFDELDATA_PopUpWindow').show();
	$('#CNFDELDATA_PUP_OkBtn').unbind("click").click(function(event){ CNFDELDATA_ARRAY_GoDeleteAllData();  $("#CNFDELDATA_PopUpWindow").hide();});
}





function CNFDELDATA_ARRAY_GoDeleteAllData(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	
	var OkToGo =1;
	if($('#CNFDELDATA_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#CNFDELDATA_PUP_pswd').val() )!='123412341234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"999_30",jDataArr:myPostArr},
		        success:function(data){
		        	alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}



