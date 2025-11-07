//Copyright Droggitis IT Systems
var CNFIHOSTLOG_ARRAY = new Array();
//var CNFIHOSTLOG_WAITERS_ARRAY =[];

/*
CNFIHOSTLOG_ARRAY =[]

CNFIHOSTLOG_ARRAY[n] =[]
CNFIHOSTLOG_ARRAY[n][0] =[]    //TITLE
CNFIHOSTLOG_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
CNFIHOSTLOG_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var CNFIHOSTLOG_currHumanDate = getCurrentLocalHumanDate();
	var CNFIHOSTLOG_currHumanDateTime = getCurrentLocalHumanDateTime();
	var CNFIHOSTLOG_currHumanDateTimeFrom =getCurrentLocalHumanDateTimeMinusGivenMinutes(30);
	
	//$('#CNFIHOSTLOG_DateAsked').val(CNFIHOSTLOG_currHumanDate);
	//$('#CNFIHOSTLOG_DateTo').val(CNFIHOSTLOG_currHumanDate);
	
	$('#CNFIHOSTLOG_DateAsked').val(CNFIHOSTLOG_currHumanDateTimeFrom);
	$('#CNFIHOSTLOG_DateTo').val(CNFIHOSTLOG_currHumanDate+" 23:59");
	
	
	$('#CNFIHOSTLOG_BtnRefresh').unbind("click").click(function(event) {
		   CNFIHOSTLOG_ARRAY_getJSON();
		});

	
	$('#CNFIHOSTLOG_BtnDownload').unbind("click").click(function(event) {
		CNFIHOSTLOG_CreateCSVExportFile();
		});

	
	
	$('#CNFIHOSTLOG_BtnSelectAll').unbind("click").click(function(event) {
		CNFIHOSTLOG_BtnSelectALL();
	});
	
	$('#CNFIHOSTLOG_BtnSelectNone').unbind("click").click(function(event) {
		CNFIHOSTLOG_BtnSelectNONE();
	});
	
	
	$('#CNFIHOSTLOG_BtnResendSelected').unbind("click").click(function(event) {
		CNFIHOSTLOG_ResendSelected();
	});
	
	
	
	//$("#CNFIHOSTLOG_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	//$("#CNFIHOSTLOG_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#CNFIHOSTLOG_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	$("#CNFIHOSTLOG_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CNFIHOSTLOG_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	
	
	//CNFIHOSTLOG_init();
});



function CNFIHOSTLOG_init(){
	CNFIHOSTLOG_currHumanDate = getCurrentLocalHumanDate();
	CNFIHOSTLOG_currHumanDateTime = getCurrentLocalHumanDateTime();
	CNFIHOSTLOG_currHumanDateTimeFrom =getCurrentLocalHumanDateTimeMinusGivenMinutes(30);
	$('#CNFIHOSTLOG_DateAsked').val(CNFIHOSTLOG_currHumanDateTimeFrom);
	$('#CNFIHOSTLOG_DateTo').val(CNFIHOSTLOG_currHumanDate+" 23:59");
}




function CNFIHOSTLOG_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFIHOSTLOG_Status').val()
	myPostArr[2] = convertHumanToMySqlDateTime( $('#CNFIHOSTLOG_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDateTime( $('#CNFIHOSTLOG_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"942_00",jDataArr:myPostArr},
        success:function(data){
        	CNFIHOSTLOG_ARRAY =[];
        	CNFIHOSTLOG_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFIHOSTLOG_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}


/*
 *  $sql10 = "SELECT id, dttm, transactionid,tblname, status, retries, errorcode, errordescr   
              FROM ihostlog 
              WHERE dttm>='$FromDttm' AND dttm <='$ToDttm' AND status LIKE '$statusFilter' 
              ORDER BY dttm DESC LIMIT 1000";
    
 */


function CNFIHOSTLOG_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημνία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >TransactionId</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τραπέζι</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Status</div>';
	       Div4Html +='<div class="GGridDivTableth" >Retries</div>';
	       Div4Html +='<div class="GGridDivTableth" >Errorcode</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFIHOSTLOG_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFIHOSTLOG_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFIHOSTLOG_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFIHOSTLOG_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFIHOSTLOG_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
		            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CNFIHOSTLOG_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>'; 
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFIHOSTLOG_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFIHOSTLOG_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFIHOSTLOG_Content').html(Div4Html);

	
}


function CNFIHOSTLOG_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFIHOSTLOG_ARRAYΥ_JQGridLine = '#CNFIHOSTLOG_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFIHOSTLOG_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFIHOSTLOG_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFIHOSTLOG_ARRAY_POS = inValint;
	CNFIHOSTLOG_ARRAY_ID= CNFIHOSTLOG_ARRAY[CNFIHOSTLOG_ARRAY_POS][0];
	//alert('Selected POS' + CNFIHOSTLOG_ARRAY_POS + '     id: '+ CNFIHOSTLOG_ARRAY_ID);
}






function CNFIHOSTLOG_BtnSelectALL(){
	$('#CNFIHOSTLOG_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$('#CNFIHOSTLOG_Content  .GridDivTabletrData').addClass("GridDivTabletrSelected");
}



function CNFIHOSTLOG_BtnSelectNONE(){
	$('#CNFIHOSTLOG_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
}









/*
 *  $sql10 = "SELECT id, dttm, transactionid,tblname, `status`, retries, errorcode, errordescr   
              FROM ihost_log 
              WHERE dttm>='$FromDttm' AND dttm <='$ToDttm' AND `status` LIKE '$statusFilter' 
              ORDER BY dttm DESC LIMIT 1000";
 */



function CNFIHOSTLOG_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  CNFIHOSTLOG_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var CurrBlockNumOfColumns = (CNFIHOSTLOG_ARRAY[n][1]).length;
		for(var c=0;c<CurrBlockNumOfColumns;c++){
			csv += CNFIHOSTLOG_ARRAY[n][2][d][c] + "\t";
		}
		csv +="\r\n";
		
	}
	
	csv +="\r\n";
    
	//alert(csv);
        
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSystemGen3Data.csv");
	document.body.appendChild(link);
    link.click(); 
    
}





function CNFIHOSTLOG_ResendSelected(){
	var myPostArr =[];
	
	var CNFIHOSTLOG_ARRAYlength = CNFIHOSTLOG_ARRAY.length ; 
	for(var n=0;n<CNFIHOSTLOG_ARRAYlength;n++){
		inValint = parseInt(n);
		inValStr = n.toString();
		var CNFIHOSTLOG_ARRAYΥ_JQGridLine = '#CNFIHOSTLOG_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
		
		if(  $(CNFIHOSTLOG_ARRAYΥ_JQGridLine).hasClass('GridDivTabletrSelected')){
			myPostArr.push(CNFIHOSTLOG_ARRAY[n][0]);
    	}//end if 

	}
	
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"942_10",jDataArr:myPostArr},
        success:function(data){
        	
        // POSNEWINV_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
	
	
	
	
}




