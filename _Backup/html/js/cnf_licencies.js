//Copyright Droggitis IT Systems
var CNFLICNC_ARRAY = [];
var CNFLICNC_ARRAY_POS ='-1';


var CNFLICNC_CURRAPP_ARRAY = [];
var CNFLICNC_RENEW_ARRAY = [];




$(document).ready(function(){
	
	$('#CNFLICNC_BtnRefresh').unbind("click").click(function(event) {
		   CNFLICNC_ARRAY_getJSON();
		});

	
	$('#CNFLICNC_BtnAdd').unbind("click").click(function(event) {
		CNFLICNC_ARRAY_AddBtn();
		});
	/*
	$('#CNFLICNC_BtnEdit').unbind("click").click(function(event) {
		CNFLICNC_ARRAY_EditBtn();
		});
	*/
	$('#CNFLICNC_BtnDelete').unbind("click").click(function(event) {
		CNFLICNC_ARRAY_DeleteBtn();
		});
	
	
	$('#CNFLICNC_BtnCloudDown').unbind("click").click(function(event) {
		   $.when(CNFLICNC_ARRAY_CheckLicencesOnLine()).done(function(){
			   
			   $.when(CNFLICNC_RENEW_ARRAY_TakeCareOfData()).done(function(){
					  CNFLICNC_ARRAY_getJSON();
			   }); 
			   
		   });  	
		});
	
	
	$('#CNFLICNC_BtnKeybInput').unbind("click").click(function(event) {
		CNFLICNC_ARRAY_KeybInput();
		});
	
	
	
	$('#CNFLICNC_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFLICNC_PopUpWindow').hide();
		});
	$('#CNFLICNC_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFLICNC_PopUpWindow').hide();
		});	
	
	
	$('#CNFLICNC_PUP_TopCloseID2').unbind("click").click(function(event) {
		$('#CNFLICNC_PopUpWindow2').hide();
		});
	$('#CNFLICNC_PUP_CancelBtn2').unbind("click").click(function(event) {
		$('#CNFLICNC_PopUpWindow2').hide();
		});
	
	
	//CNFLICNC_init();
});


function CNFLICNC_init(){
	/*
	  $.when(CNFLICNC_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFLICNC_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFLICNC_ARRAY_getJSON();
		   });  
	   });  
	  */
	  CNFLICNC_ARRAY_getJSON();
}






function CNFLICNC_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"905_00",jDataArr:myPostArr},
        success:function(data){
        	CNFLICNC_ARRAY =[];
        	CNFLICNC_ARRAY = data[0];
        	CNFLICNC_CURRAPP_ARRAY=[];
        	CNFLICNC_CURRAPP_ARRAY = data[1];
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFLICNC_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //           0    1      2        3     4        5        6        7              8             9
            SELECT id,`name`,serialnum,dttm,currkey,limitdttm, isactive,activationkey,activationdttm,actvaa,isok  FROM licences WHERE id>0 AND isactive=1 ORDER BY `id`

*/

function CNFLICNC_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFLICNC_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Tag</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >SerialNum</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Act Date</div>';
    	   Div4Html +='<div class="GGridDivTableth" >LocalKEY</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Limit Date</div>';
    	   Div4Html +='<div class="GGridDivTableth" >ActKEY</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">OK</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFLICNC_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFLICNC_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFLICNC_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFLICNC_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFLICNC_ARRAY[n][3]).toString()).substr(0, 10) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFLICNC_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFLICNC_ARRAY[n][5]).toString()).substr(0, 10) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFLICNC_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	            
				 myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
					if (parseInt(CNFLICNC_ARRAY[n][6])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
					Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	      
				 myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
					if (parseInt(CNFLICNC_ARRAY[n][10])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
					Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
						
						
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFLICNC_Content').html(Div4Html);

	
}




function CNFLICNC_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFLICNC_ARRAYΥ_JQGridLine = '#CNFLICNC_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFLICNC_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFLICNC_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	
	CNFLICNC_ARRAY_POS = inValint;
	CNFLICNC_ARRAY_ID= CNFLICNC_ARRAY[CNFLICNC_ARRAY_POS][0];
}










function  CNFLICNC_ARRAY_AddBtn(){
	$('#CNFLICNC_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFLICNC_PUP_Name').val('');
	$('#CNFLICNC_PUP_SN').val('');
	//$('#CNFLICNC_PUP_KEY').val('');
	$('#CNFLICNC_PopUpWindow').show();
	$('#CNFLICNC_PUP_OkBtn').unbind("click").click(function(event){ CNFLICNC_ARRAY_SaveNewRecordToDatabase();  $("#CNFLICNC_PopUpWindow").hide();});
}






function CNFLICNC_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFLICNC_PUP_Name').val() );
	myPostArr[2] = validatefix( $('#CNFLICNC_PUP_SN').val() );	
	//myPostArr[3] = validatefix( $('#CNFLICNC_PUP_KEY').val('') );
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"905_10",jDataArr:myPostArr},
        success:function(data){
        	CNFLICNC_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function CNFLICNC_ARRAY_KeybInput(){
	$('#CNFLICNC_PUP_TopTitle2').html('Προσωρινή Ανανέωση');
	$('#CNFLICNC_PUP_NewActCode2').val('');
	$('#CNFLICNC_PUP_SN2').val(((CNFLICNC_ARRAY[0][2]).toString()).substr(0, 30));
	$('#CNFLICNC_PopUpWindow2').show();
	$('#CNFLICNC_PUP_OkBtn2').unbind("click").click(function(event){ CNFLICNC_ARRAY_TemporaryUpdateLicenceToDatabase();  $("#CNFLICNC_PopUpWindow2").hide();});
	
	
}



function CNFLICNC_ARRAY_TemporaryUpdateLicenceToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFLICNC_PUP_SN2').val() );
	myPostArr[2] = validatefix( $('#CNFLICNC_PUP_NewActCode2').val() );	
	//myPostArr[3] = validatefix( $('#CNFLICNC_PUP_KEY').val('') );
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"905_40",jDataArr:myPostArr},
        success:function(data){
        	alert(data[0]);
        	CNFLICNC_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}





/*
 *     //           0    1      2        3     4        5        6        7              8
    $sql10="SELECT id,`name`,serialnum,dttm,currkey,limitdttm,isactive,activationkey ,activationdttm FROM licencies WHERE id>0 ORDER BY `id`;";


*/

function  CNFLICNC_ARRAY_DeleteBtn(){
	$('#CNFLICNC_PUP_TopTitle').html('ΠΡΟΣΟΧΗ!!!  ΔΙΑΓΡΑΦΗ ΑΔΕΙΑΣ ΧΡΗΣΗΣ?');
	$('#CNFLICNC_PUP_Name').val(CNFLICNC_ARRAY[CNFLICNC_ARRAY_POS][1]);
	$('#CNFLICNC_PUP_SN').val(CNFLICNC_ARRAY[CNFLICNC_ARRAY_POS][2]);
	

	$('#CNFLICNC_PopUpWindow').show();
	$('#CNFLICNC_PUP_OkBtn').unbind("click").click(function(event){ CNFLICNC_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFLICNC_PopUpWindow").hide();});
}


function CNFLICNC_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFLICNC_ARRAY_ID;

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"905_30",jDataArr:myPostArr},
        success:function(data){
        	CNFLICNC_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}








function CNFLICNC_ARRAY_CheckLicencesOnLine(){
	var myPostArr= [];	
	myPostArr[0] = "-1";
	
	//alert('CNFLICNC_ARRAY_CheckLicencesOnLine SEND TO SERVER: '+print_r(myPostArr));
	
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"905_60",jDataArr:myPostArr},
        success:function(data){
        	
        	//alert('CNFLICNC_ARRAY_CheckLicencesOnLine RETURNED: '+print_r(data));
        	
        	CNFLICNC_RENEW_ARRAY = [];
        	CNFLICNC_RENEW_ARRAY = data;
        	
        	alert('Activation Server Notes: '+print_r(CNFLICNC_RENEW_ARRAY));

        	
        	
        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Activation Data Error! '+errorThrown);
	    }
    });
	
}









function CNFLICNC_RENEW_ARRAY_TakeCareOfData(){
	
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"905_70",jDataArr:CNFLICNC_RENEW_ARRAY},
        success:function(data){
        	//alert(print_r(data));
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Activation Data Error! '+errorThrown);
	    }
    });
	
	
	
}
















