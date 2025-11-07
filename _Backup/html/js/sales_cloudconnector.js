//Copyright Droggitis IT Systems
var SLCLOUDCONN_ARRAY = [];
var SLCLOUDCONN_ARRAY_POS ='-1';

var SLCLOUDCONN_COUNTUP_TIME=0;
var SLCLOUDCONN_TimeOutEvent;


var SLCLOUDCONNREPLY_ARRAY = [];




/*
 * 
 SLCLOUDCONN_ARRAY = []

SLCLOUDCONN_ARRAY[0]  -[]
SLCLOUDCONN_ARRAY[0][n][0]   //  order id
SLCLOUDCONN_ARRAY[0][n][1]   //  dttm
SLCLOUDCONN_ARRAY[0][n][2]   //  remarks
SLCLOUDCONN_ARRAY[0][n][3]   //  fk_customers
SLCLOUDCONN_ARRAY[0][n][4]   //  ispayed
SLCLOUDCONN_ARRAY[0][n][5]   //  gpslat
SLCLOUDCONN_ARRAY[0][n][6]   //  gpslng
SLCLOUDCONN_ARRAY[0][n][7]   //  ftr01
SLCLOUDCONN_ARRAY[0][n][8]   //  ftr02
SLCLOUDCONN_ARRAY[0][n][9]   //  [] orderlines
SLCLOUDCONN_ARRAY[0][n][9][ln][0]  orderline id
SLCLOUDCONN_ARRAY[0][n][9][ln][1]  item extid
SLCLOUDCONN_ARRAY[0][n][9][ln][2]  qty
SLCLOUDCONN_ARRAY[0][n][9][ln][3]  price
SLCLOUDCONN_ARRAY[0][n][9][ln][4]  remarks
SLCLOUDCONN_ARRAY[0][n][9][ln][5]  item id
SLCLOUDCONN_ARRAY[0][n][9][ln][6]  ftr01
SLCLOUDCONN_ARRAY[0][n][9][ln][7] //[]  orderline remarks
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][0]  con_id
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][1]  rem ext id
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][2]  multextid
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][3]  price
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][4]  `name`
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][5]  rem id
SLCLOUDCONN_ARRAY[0][n][9][ln][7][lnr][6]  mult id

SLCLOUDCONN_ARRAY[1]  // new customers
SLCLOUDCONN_ARRAY[1][c][0]   id
SLCLOUDCONN_ARRAY[1][c][1]   `name`
SLCLOUDCONN_ARRAY[1][c][2]   delivremarks
SLCLOUDCONN_ARRAY[1][c][3]   address
SLCLOUDCONN_ARRAY[1][c][4]   area
SLCLOUDCONN_ARRAY[1][c][5]   city
SLCLOUDCONN_ARRAY[1][c][6]   floor
SLCLOUDCONN_ARRAY[1][c][7]   ringname
SLCLOUDCONN_ARRAY[1][c][8]   passcode
SLCLOUDCONN_ARRAY[1][c][9]   remarks
SLCLOUDCONN_ARRAY[1][c][10]   afm
SLCLOUDCONN_ARRAY[1][c][11]   doy
SLCLOUDCONN_ARRAY[1][c][12]   email


SLCLOUDCONN_ARRAY[2]  //  //new cust phones
SLCLOUDCONN_ARRAY[2][p][0]   id
SLCLOUDCONN_ARRAY[2][p][1]   phone
SLCLOUDCONN_ARRAY[2][p][2]   cust extid
SLCLOUDCONN_ARRAY[2][p][3]   cust id




SLCLOUDCONN_ARRAY[3]  //Total




-------------------------------------------------

SLCLOUDCONNREPLY_ARRAY  []

SLCLOUDCONNREPLY_ARRAY[0]  []
SLCLOUDCONNREPLY_ARRAY[0][n][0]   inOrderId  (from cloud)
SLCLOUDCONNREPLY_ARRAY[0][n][1]   order Id  (Created RSystem)

SLCLOUDCONNREPLY_ARRAY[1]  []
SLCLOUDCONNREPLY_ARRAY[1][c][0]  in cust Id   From Cloud
SLCLOUDCONNREPLY_ARRAY[1][c][1]  RSystem Cust Id

SLCLOUDCONNREPLY_ARRAY[2]  []
SLCLOUDCONNREPLY_ARRAY[2][p][0]  in phone Id   From Cloud
SLCLOUDCONNREPLY_ARRAY[21][p][1]  RSystem phone Id








 */




$(document).ready(function(){
	
	$('#SLCLOUDCONN_BtnRefresh').unbind("click").click(function(event) {
			try{	clearTimeout(SLCLOUDCONN_TimeOutEvent);
			}catch(err) {
			  //document.getElementById("demo").innerHTML = err.message;
			}
			SLCLOUDCONN_COUNTUP_TIME=95;
			SLCLOUDCONN_AdvanceProgressBar();
		});

	
	$('#SLCLOUDCONN_BtnStop').unbind("click").click(function(event) {
		try{	clearTimeout(SLCLOUDCONN_TimeOutEvent);
		}catch(err) {
		  //document.getElementById("demo").innerHTML = err.message;
		}
		SLCLOUDCONN_COUNTUP_TIME=0;
	});
	
	
	
	
	
	
	/*
	$('#SLCLOUDCONN_BtnAdd').unbind("click").click(function(event) {
		SLCLOUDCONN_ARRAY_AddBtn();
		});
	$('#SLCLOUDCONN_BtnEdit').unbind("click").click(function(event) {
		SLCLOUDCONN_ARRAY_EditBtn();
		});
	$('#SLCLOUDCONN_BtnDelete').unbind("click").click(function(event) {
		SLCLOUDCONN_ARRAY_DeleteBtn();
		});
	
	$('#SLCLOUDCONN_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#SLCLOUDCONN_PopUpWindow').hide();
		});
	$('#SLCLOUDCONN_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#SLCLOUDCONN_PopUpWindow').hide();
		});	
	
	*/
	
	
	//SLCLOUDCONN_init();
});










function SLCLOUDCONN_init(){
	SLCLOUDCONN_COUNTUP_TIME=0;
	try{	clearTimeout(SLCLOUDCONN_TimeOutEvent);
	}catch(err) {
	  //document.getElementById("demo").innerHTML = err.message;
	}
	SLCLOUDCONN_AdvanceProgressBar();
}






function SLCLOUDCONN_AdvanceProgressBar(){
	SLCLOUDCONN_COUNTUP_TIME = SLCLOUDCONN_COUNTUP_TIME+5;
	var StrWidth = SLCLOUDCONN_COUNTUP_TIME+'%';	
	$("#SLCLOUDCONN_ProgressBarTime").css("width", StrWidth);
	$("#SLCLOUDCONN_ProgressBarTime").html(SLCLOUDCONN_COUNTUP_TIME);
	if(SLCLOUDCONN_COUNTUP_TIME>95){
		SLCLOUDCONN_GetDataFromCloud();
	}
	SLCLOUDCONN_TimeOutEvent = setTimeout(SLCLOUDCONN_AdvanceProgressBar, 5000);
}




function SLCLOUDCONN_GetDataFromCloud(){
	 $.when(SLCLOUDCONN_ARRAY_getJSON()).done(function(){
		 $.when(SLCLOUDCONN_ARRAY_proceedJSONdata()).done(function(){
			 $.when(SLCLOUDCONN_ARRAY_ReplyToServerJSONdata()).done(function(){
				 SLCLOUDCONN_COUNTUP_TIME=0;
			  });  
		  });  
	  });  
	
}










/*

function SLCLOUDCONN_GoOnCountDown(){
	
	SLCLOUDCONN_COUNTUP_TIME = SLCLOUDCONN_COUNTUP_TIME+5;
	
	var StrWidth = SLCLOUDCONN_COUNTUP_TIME+'%';	
	$("#SLCLOUDCONN_ProgressBarTime").css("width", StrWidth);
	$("#SLCLOUDCONN_ProgressBarTime").html(SLCLOUDCONN_COUNTUP_TIME);
	
	
	if(SLCLOUDCONN_COUNTUP_TIME>95){
		SLCLOUDCONN_COUNTDOWN_OKTOGO=0;
		clearInterval(SLCLOUDCONN_Interval);
		//SLCLOUDCONN_ARRAY_ReplyToServerJSONdata
		
		 $.when(SLCLOUDCONN_ARRAY_getJSON()).done(function(){
			 $.when(SLCLOUDCONN_ARRAY_proceedJSONdata()).done(function(){
				 $.when(SLCLOUDCONN_ARRAY_ReplyToServerJSONdata()).done(function(){
					 SLCLOUDCONN_COUNTDOWN_GO=1;
					 SLCLOUDCONN_COUNTUP_TIME=0;
					 SLCLOUDCONN_GoOnCountDown();
				  });  
			  });  
		  });  	
		 
		 
	}

	clearInterval(SLCLOUDCONN_Interval);
	if(SLCLOUDCONN_COUNTDOWN_OKTOGO==1){
	  SLCLOUDCONN_Interval = setInterval(SLCLOUDCONN_GoOnCountDown, 5000);
	}
}
*/




//*****************************************


function SLCLOUDCONN_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"150_00",jDataArr:{}},
        success:function(data){
        	SLCLOUDCONN_ARRAY =[];
        	SLCLOUDCONN_ARRAY = data;
       	    //var debugdata = print_r(data);
       	   // alert('150_00 data: '+ debugdata);
        	//SLCLOUDCONN_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}



/*
function SLCLOUDCONN_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SLCLOUDCONN_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Συν.ΦΠΑ</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Προ.Εκτ</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<SLCLOUDCONN_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SLCLOUDCONN_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLCLOUDCONN_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLCLOUDCONN_ARRAY[n][5]).toString()).substr(0, 10) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((SLCLOUDCONN_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(SLCLOUDCONN_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SLCLOUDCONN_Content').html(Div4Html);

	
}


function SLCLOUDCONN_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var SLCLOUDCONN_ARRAYΥ_JQGridLine = '#SLCLOUDCONN_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#SLCLOUDCONN_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(SLCLOUDCONN_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	SLCLOUDCONN_ARRAY_POS = inValint;
	SLCLOUDCONN_ARRAY_ID= SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][0];
	//alert('Selected POS' + SLCLOUDCONN_ARRAY_POS + '     id: '+ SLCLOUDCONN_ARRAY_ID);
}

*/






function SLCLOUDCONN_ARRAY_proceedJSONdata(){

	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"150_10",jDataArr:SLCLOUDCONN_ARRAY},
        success:function(data1){
        	SLCLOUDCONNREPLY_ARRAY = [];
        	SLCLOUDCONNREPLY_ARRAY = data1;
       	    //var debugdata2 = print_r(SLCLOUDCONNREPLY_ARRAY);
       	    //alert('SLCLOUDCONNREPLY_ARRAY: '.debugdata2);
        	//SLCLOUDCONN_ARRAY_ReplyToServerJSONdata();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}







function SLCLOUDCONN_ARRAY_ReplyToServerJSONdata(){

	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"150_50",jDataArr:SLCLOUDCONNREPLY_ARRAY},
        success:function(data){
        	//SLCLOUDCONNREPLY_ARRAY =[];
        	//SLCLOUDCONNREPLY_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	//SLCLOUDCONN_COUNTDOWN_GO=1;
        	//SLCLOUDCONN_COUNTUP_TIME=100;
        	//SLCLOUDCONN_GoOnCountDown();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}







/*

function  SLCLOUDCONN_ARRAY_AddBtn(){
	$('#SLCLOUDCONN_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#SLCLOUDCONN_PUP_name').val('');
	$('#SLCLOUDCONN_PUP_reppr').val('10');
	SLCLOUDCONN_VAT_ARRAY_BuildPOPUPSELECT('4');
	$('#SLCLOUDCONN_PopUpWindow').show();
	$('#SLCLOUDCONN_PUP_OkBtn').unbind("click").click(function(event){ SLCLOUDCONN_ARRAY_SaveNewRecordToDatabase();  $("#SLCLOUDCONN_PopUpWindow").hide();});
}





function SLCLOUDCONN_ARRAY_SaveNewRecordToDatabase(){
	//SLCLOUDCONN_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SLCLOUDCONN_PUP_name').val() );
	myPostArr[2] = validatefix( $('#SLCLOUDCONN_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#SLCLOUDCONN_PUP_Vat').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_10",jDataArr:myPostArr},
        success:function(data){
        	SLCLOUDCONN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  SLCLOUDCONN_ARRAY_EditBtn(){
	$('#SLCLOUDCONN_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#SLCLOUDCONN_PUP_name').val(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][1]);
	$('#SLCLOUDCONN_PUP_reppr').val(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][2]);
	
	SLCLOUDCONN_VAT_ARRAY_BuildPOPUPSELECT(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][4]);
	
	$('#SLCLOUDCONN_PopUpWindow').show();
	$('#SLCLOUDCONN_PUP_OkBtn').unbind("click").click(function(event){ SLCLOUDCONN_ARRAY_SaveEditedRecordToDatabase();  $("#SLCLOUDCONN_PopUpWindow").hide();});
}


function SLCLOUDCONN_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = SLCLOUDCONN_ARRAY_ID;
	myPostArr[1] = validatefix( $('#SLCLOUDCONN_PUP_name').val() );
	myPostArr[2] = validatefix( $('#SLCLOUDCONN_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#SLCLOUDCONN_PUP_Vat').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_20",jDataArr:myPostArr},
        success:function(data){
        	SLCLOUDCONN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  SLCLOUDCONN_ARRAY_DeleteBtn(){
	$('#SLCLOUDCONN_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#SLCLOUDCONN_PUP_name').val(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][1]);
	$('#SLCLOUDCONN_PUP_reppr').val(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][2]);
	SLCLOUDCONN_VAT_ARRAY_BuildPOPUPSELECT(SLCLOUDCONN_ARRAY[SLCLOUDCONN_ARRAY_POS][4]);
	$('#SLCLOUDCONN_PopUpWindow').show();
	$('#SLCLOUDCONN_PUP_OkBtn').unbind("click").click(function(event){ SLCLOUDCONN_ARRAY_SaveDeletedRecordToDatabase();  $("#SLCLOUDCONN_PopUpWindow").hide();});
}


function SLCLOUDCONN_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =SLCLOUDCONN_ARRAY_ID;
	myPostArr[1] = validatefix( $('#SLCLOUDCONN_PUP_name').val() );
	myPostArr[2] = validatefix( $('#SLCLOUDCONN_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_30",jDataArr:myPostArr},
        success:function(data){
        	SLCLOUDCONN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

*/
