//Copyright Droggitis IT Systems
var CNFBACKUP_ARRAY = new Array();
var CNFBACKUP_ARRAY_POS ='-1';




var CNFBACKUP_Result =  "ERROR";
var CNFBACKUP_FileName = "NONE";
var CNFBACKUP_ServerIP = "NONE";


$(document).ready(function(){
	/*
	$('#CNFBACKUP_BtnRefresh').unbind("click").click(function(event) {
		   CNFBACKUP_ARRAY_getJSON();
		});

	*/
	$('#CNFBACKUP_BtnBackup').unbind("click").click(function(event) {
		CNFBACKUP_ARRAY_dataBackupBtn();
	});
	
	$('#CNFBACKUP_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFBACKUP_PopUpWindow').hide();
		});
	$('#CNFBACKUP_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFBACKUP_PopUpWindow').hide();
		});	
	
	
	
	$('#CNFBACKUP_PUP_TopCloseID2').unbind("click").click(function(event) {
		$('#CNFBACKUP_PopUpWindow2').hide();
		});
	
	$('#CNFBACKUP_PUP_OkBtn2').unbind("click").click(function(event) {
		$('#CNFBACKUP_PopUpWindow2').hide();
		});
	
	
	//CNFBACKUP_init();
});


function CNFBACKUP_init(){
	/*
}
	  $.when(CNFBACKUP_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFBACKUP_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFBACKUP_ARRAY_getJSON();
		   });  
	   });  
	   */
}







function  CNFBACKUP_ARRAY_dataBackupBtn(){
	$('#CNFBACKUP_PUP_TopTitle').html('Data Backup');
	$('#CNFBACKUP_PUP_Dbname').val('RSystem3');
	$('#CNFBACKUP_PUP_pswd').val('');
	$('#CNFBACKUP_PopUpWindow').show();
	$('#CNFBACKUP_PUP_OkBtn').unbind("click").click(function(event){ CNFBACKUP_ARRAY_GoBackupDatabase();  $("#CNFBACKUP_PopUpWindow").hide();});
}







function CNFBACKUP_ARRAY_GoBackupDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFBACKUP_PUP_Dbname').val() );
	

    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	
	
	var OkToGo =1;
	if($('#CNFBACKUP_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#CNFBACKUP_PUP_pswd').val() )!='12341234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	
	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"992_10",jDataArr:myPostArr},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        	CNFBACKUP_Result = data[0];
		        	CNFBACKUP_FileName = data[1];
		        	CNFBACKUP_ServerIP = data[2];
		        	CNFBACKUP_ARRAY_DownloadLinkWindow();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}



function CNFBACKUP_ARRAY_DownloadLinkWindow(){
	var CNFBACKUP_DownloadURL = 'http://'+CNFBACKUP_ServerIP+'/'+CNFBACKUP_FileName;
	$('#CNFBACKUP_BtnDownloadBackup').unbind("click").click(function(e) {
	    e.preventDefault();  //stop the browser from following
	    window.location.href =CNFBACKUP_DownloadURL;
	});
	$('#CNFBACKUP_PopUpWindow2').show();
}


