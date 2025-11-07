//Copyright Droggitis IT Systems
var CNFPARTYPES_ARRAY = [];
var CNFPARTYPES_ARRAY_POS ='-1';

var CNFPARTYPES_VAT_ARRAY = [];

var CNFPARTYPES_MYDATA_ARRAY = [];


$(document).ready(function(){
	
	$('#CNFPARTYPES_BtnRefresh').unbind("click").click(function(event) {
		   CNFPARTYPES_ARRAY_getJSON();
		});

	
	$('#CNFPARTYPES_BtnAdd').unbind("click").click(function(event) {
		CNFPARTYPES_ARRAY_AddBtn();
		});
	$('#CNFPARTYPES_BtnEdit').unbind("click").click(function(event) {
		CNFPARTYPES_ARRAY_EditBtn();
		});
	$('#CNFPARTYPES_BtnDelete').unbind("click").click(function(event) {
		CNFPARTYPES_ARRAY_DeleteBtn();
		});
	
	$('#CNFPARTYPES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPARTYPES_PopUpWindow').hide();
		});
	$('#CNFPARTYPES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPARTYPES_PopUpWindow').hide();
		});	
	
	//CNFPARTYPES_init();
});



function CNFPARTYPES_init(){
	 CNFPARTYPES_ARRAY_getJSON();
}




function CNFPARTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"952_00",jDataArr:{}},
        success:function(data){
        	CNFPARTYPES_ARRAY =[];
        	CNFPARTYPES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFPARTYPES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //                               0        1            2                 3                     4                 5            6             7                  8                      9              10               11                      12            
    $sql10 = "SELECT id,`name`,isactive, salesjournal, valmult,isinvoice,erpcode,stage,eafdssparcode,is_tameiaki,mydata,mydatatype, mydataXarakt FROM partypes ORDER BY id";

*/

function CNFPARTYPES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFPARTYPES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Stage</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ErpCode</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ΕΑΦΔΣΣ Code</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >MyData Code</div>'; 
	       
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Journal</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Invoice</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Ταμειακή</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">MyData</div>'; 

	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFPARTYPES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFPARTYPES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARTYPES_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARTYPES_ARRAY[n][7]).toString()).substr(0, 10) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARTYPES_ARRAY[n][6]).toString()).substr(0, 15) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARTYPES_ARRAY[n][8]).toString()).substr(0, 10) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARTYPES_ARRAY[n][11]).toString()).substr(0, 10) +'</div>';
	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARTYPES_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARTYPES_ARRAY[n][5])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARTYPES_ARRAY[n][9])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARTYPES_ARRAY[n][10])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            
	       
	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARTYPES_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPARTYPES_Content').html(Div4Html);

	
}


function CNFPARTYPES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFPARTYPES_ARRAYΥ_JQGridLine = '#CNFPARTYPES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPARTYPES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFPARTYPES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFPARTYPES_ARRAY_POS = inValint;
	CNFPARTYPES_ARRAY_ID= CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][0];
	//alert('Selected POS' + CNFPARTYPES_ARRAY_POS + '     id: '+ CNFPARTYPES_ARRAY_ID);
}







function  CNFPARTYPES_ARRAY_AddBtn(){
	$('#CNFPARTYPES_PUP_TopTitle').html('Νέα Εγγραφή');
	
	$('#CNFPARTYPES_PUP_name').val('');
	$('#CNFPARTYPES_PUP_Stage').val('1');
	$('#CNFPARTYPES_PUP_erpcode').val('0');
	$('#CNFPARTYPES_PUP_ValMult').val('1');
	$('#CNFPARTYPES_PUP_EafdssCode').val('0');
	$('#CNFPARTYPES_PUP_MyDataCode').val('0');
	$('#CNFPARTYPES_PUP_MyDataXarakt').val('0');

	$('#CNFPARTYPES_PUP_isTameiaki').prop('checked', false);
	$('#CNFPARTYPES_PUP_SalesIsMyData').prop('checked', false);
	$('#CNFPARTYPES_PUP_SalesJournal').prop('checked', true);
	$('#CNFPARTYPES_PUP_SalesIsInvoice').prop('checked', false);
	
	
	$('#CNFPARTYPES_PopUpWindow').show();
	$('#CNFPARTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARTYPES_ARRAY_SaveNewRecordToDatabase();  $("#CNFPARTYPES_PopUpWindow").hide();});
}





function CNFPARTYPES_ARRAY_SaveNewRecordToDatabase(){
	//CNFPARTYPES_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPARTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARTYPES_PUP_Stage').val() );	
	myPostArr[3] = validatefix( $('#CNFPARTYPES_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFPARTYPES_PUP_ValMult').val() );	
	myPostArr[5] = validatefix( $('#CNFPARTYPES_PUP_EafdssCode').val() );	
	myPostArr[6] = validatefix( $('#CNFPARTYPES_PUP_MyDataCode').val() );	
	
	myPostArr[7] = '0';
	if($('#CNFPARTYPES_PUP_isTameiaki').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsMyData').prop("checked")){myPostArr[8] = '1';}
	myPostArr[9] = '0';
	if($('#CNFPARTYPES_PUP_SalesJournal').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsInvoice').prop("checked")){myPostArr[10] = '1';}
	myPostArr[11] = validatefix( $('#CNFPARTYPES_PUP_MyDataXarakt').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"952_10",jDataArr:myPostArr},
        success:function(data){
        	CNFPARTYPES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 *     //                               0        1            2                 3                     4                 5            6             7                  8                      9              10               11                           
    $sql10 = "SELECT id,`name`,isactive, salesjournal, valmult,isinvoice,erpcode,stage,eafdssparcode,is_tameiaki,mydata,mydatatype FROM partypes ORDER BY id";

*/

function  CNFPARTYPES_ARRAY_EditBtn(){
	$('#CNFPARTYPES_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	
	$('#CNFPARTYPES_PUP_name').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][1]);
	$('#CNFPARTYPES_PUP_Stage').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][7]);
	$('#CNFPARTYPES_PUP_erpcode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][6]);
	$('#CNFPARTYPES_PUP_ValMult').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][4]);
	$('#CNFPARTYPES_PUP_EafdssCode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][8]);
	$('#CNFPARTYPES_PUP_MyDataCode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][11]);
	$('#CNFPARTYPES_PUP_MyDataXarakt').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][12]);
	
	$('#CNFPARTYPES_PUP_isTameiaki').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][9]=="1"){	$('#CNFPARTYPES_PUP_isTameiaki').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesIsMyData').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][10]=="1"){	$('#CNFPARTYPES_PUP_SalesIsMyData').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesJournal').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][3]=="1"){	$('#CNFPARTYPES_PUP_SalesJournal').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesIsInvoice').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][5]=="1"){	$('#CNFPARTYPES_PUP_SalesIsInvoice').prop('checked', true);}
	
	
	
	// 6
	$('#CNFPARTYPES_PopUpWindow').show();
	$('#CNFPARTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARTYPES_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPARTYPES_PopUpWindow").hide();});
}


function CNFPARTYPES_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = CNFPARTYPES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARTYPES_PUP_Stage').val() );	
	myPostArr[3] = validatefix( $('#CNFPARTYPES_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFPARTYPES_PUP_ValMult').val() );	
	myPostArr[5] = validatefix( $('#CNFPARTYPES_PUP_EafdssCode').val() );	
	myPostArr[6] = validatefix( $('#CNFPARTYPES_PUP_MyDataCode').val() );	
	
	myPostArr[7] = '0';
	if($('#CNFPARTYPES_PUP_isTameiaki').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsMyData').prop("checked")){myPostArr[8] = '1';}
	myPostArr[9] = '0';
	if($('#CNFPARTYPES_PUP_SalesJournal').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsInvoice').prop("checked")){myPostArr[10] = '1';}
	
	myPostArr[11] = validatefix( $('#CNFPARTYPES_PUP_MyDataXarakt').val() );	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"952_20",jDataArr:myPostArr},
        success:function(data){
        	CNFPARTYPES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPARTYPES_ARRAY_DeleteBtn(){
	$('#CNFPARTYPES_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFPARTYPES_PUP_name').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][1]);
	$('#CNFPARTYPES_PUP_Stage').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][7]);
	$('#CNFPARTYPES_PUP_erpcode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][6]);
	$('#CNFPARTYPES_PUP_ValMult').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][4]);
	$('#CNFPARTYPES_PUP_EafdssCode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][8]);
	$('#CNFPARTYPES_PUP_MyDataCode').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][11]);
	$('#CNFPARTYPES_PUP_MyDataXarakt').val(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][12]);
	
	
	$('#CNFPARTYPES_PUP_isTameiaki').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][9]=="1"){	$('#CNFPARTYPES_PUP_isTameiaki').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesIsMyData').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][10]=="1"){	$('#CNFPARTYPES_PUP_SalesIsMyData').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesJournal').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][3]=="1"){	$('#CNFPARTYPES_PUP_SalesJournal').prop('checked', true);}
	$('#CNFPARTYPES_PUP_SalesIsInvoice').prop('checked', false);
	if(CNFPARTYPES_ARRAY[CNFPARTYPES_ARRAY_POS][5]=="1"){	$('#CNFPARTYPES_PUP_SalesIsInvoice').prop('checked', true);}
	
	
	
	$('#CNFPARTYPES_PopUpWindow').show();
	$('#CNFPARTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARTYPES_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPARTYPES_PopUpWindow").hide();});
}


function CNFPARTYPES_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =CNFPARTYPES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARTYPES_PUP_Stage').val() );	
	myPostArr[3] = validatefix( $('#CNFPARTYPES_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFPARTYPES_PUP_ValMult').val() );	
	myPostArr[5] = validatefix( $('#CNFPARTYPES_PUP_EafdssCode').val() );	
	myPostArr[6] = validatefix( $('#CNFPARTYPES_PUP_MyDataCode').val() );	
	
	myPostArr[7] = '0';
	if($('#CNFPARTYPES_PUP_isTameiaki').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsMyData').prop("checked")){myPostArr[8] = '1';}
	myPostArr[9] = '0';
	if($('#CNFPARTYPES_PUP_SalesJournal').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsInvoice').prop("checked")){myPostArr[10] = '1';}
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"952_30",jDataArr:myPostArr},
        success:function(data){
        	CNFPARTYPES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


