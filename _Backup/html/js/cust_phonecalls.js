//Copyright Droggitis IT Systems
var CUSTCALLS_ARRAY = new Array();
var CUSTCALLS_ARRAY_POS ='-1';
var CUSTCALLS_GROUPS_ARRAY = new Array();


$(document).ready(function(){
	//alert('YO!');
	

	var CUSTCALLS_currHumanDate = getCurrentLocalHumanDate();
	$('#CUSTCALLS_DateAsked').val(CUSTCALLS_currHumanDate);
	$('#CUSTCALLS_DateTo').val(CUSTCALLS_currHumanDate);
	
	
	
	
	$('#CUSTCALLS_BtnRefresh').unbind("click").click(function(event) {
		   CUSTCALLS_ARRAY_getJSON();
		});

	
	$('#CUSTCALLS_BtnAdd').unbind("click").click(function(event) {
		CUSTCALLS_ARRAY_AddBtn();
		});
	
	
	$('#CUSTCALLS_BtnAddMany').unbind("click").click(function(event) {
		CUSTCALLS_ARRAY_AddBtn();
		});
	
	$('#CUSTCALLS_BtnEdit').unbind("click").click(function(event) {
		CUSTCALLS_ARRAY_EditBtn();
		});
	$('#CUSTCALLS_BtnDelete').unbind("click").click(function(event) {
		CUSTCALLS_ARRAY_DeleteBtn();
		});
	
	$('#CUSTCALLS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CUSTCALLS_PopUpWindow').hide();
		});
	$('#CUSTCALLS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CUSTCALLS_PopUpWindow').hide();
		});	
	
	//$("#CUSTCALLS_PUP_color").colorPick();
	
	$("#CUSTCALLS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CUSTCALLS_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	

	
	
	//CUSTCALLS_init();
});



function CUSTCALLS_init(){
	  CUSTCALLS_ARRAY_getJSON();
}





function CUSTCALLS_ARRAY_getJSON(){
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CUSTCALLS_Status').val();
	myPostArr[2] = convertHumanToMySqlDate( $('#CUSTCALLS_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#CUSTCALLS_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"310_00",jDataArr:myPostArr},
        success:function(data){
        	CUSTCALLS_ARRAY =[];
        	CUSTCALLS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CUSTCALLS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //             0    1     2     3      4         5     6    7   
    $sql10 = "SELECT id,dttm, caller, ispicked, 'UNKNOWN' FROM rings WHERE ispicked LIKE '$StatusFLT' AND dttm>'$Fromdttm' AND dttm<='$ToDttm' order by dttm DESC";
*/

function CUSTCALLS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CUSTCALLS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημνία-Ώρα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Αριθμός</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πελάτης</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Απαντήθηκε</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CUSTCALLS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CUSTCALLS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTCALLS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTCALLS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CUSTCALLS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CUSTCALLS_Content').html(Div4Html);

	
}


function CUSTCALLS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CUSTCALLS_ARRAYΥ_JQGridLine = '#CUSTCALLS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CUSTCALLS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CUSTCALLS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CUSTCALLS_ARRAY_POS = inValint;
	CUSTCALLS_ARRAY_ID= CUSTCALLS_ARRAY[CUSTCALLS_ARRAY_POS][0];
	//alert('Selected POS' + CUSTCALLS_ARRAY_POS + '     id: '+ CUSTCALLS_ARRAY_ID);
}





