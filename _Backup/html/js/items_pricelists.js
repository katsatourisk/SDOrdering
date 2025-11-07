//Copyright Droggitis IT Systems
var ITEMPRICELISTS_ARRAY = new Array();
var ITEMPRICELISTS_ARRAY_POS ='-1';



$(document).ready(function(){
	
	$('#ITEMPRICELISTS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMPRICELISTS_ARRAY_getJSON();
		});

	
	$('#ITEMPRICELISTS_BtnAdd').unbind("click").click(function(event) {
		ITEMPRICELISTS_ARRAY_AddBtn();
		});
	$('#ITEMPRICELISTS_BtnEdit').unbind("click").click(function(event) {
		ITEMPRICELISTS_ARRAY_EditBtn();
		});
	$('#ITEMPRICELISTS_BtnDelete').unbind("click").click(function(event) {
		ITEMPRICELISTS_ARRAY_DeleteBtn();
		});
	
	$('#ITEMPRICELISTS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMPRICELISTS_PopUpWindow').hide();
		});
	$('#ITEMPRICELISTS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMPRICELISTS_PopUpWindow').hide();
		});	
	
	
	
	
	$('#ITEMPRICELISTS_BtnFixPrices').unbind("click").click(function(event) {
		ITEMPRICELISTS_ARRAY_FixPricesBtn();
		});
	
	
	$('#ITEMPRICELISTS_BtnMainPricesToAll').unbind("click").click(function(event) {
		ITEMPRICELISTS_BtnMainPricesToAllBtn();
		});
	
	
	
	
	//ITEMPRICELISTS_init();
});



function ITEMPRICELISTS_init(){
	ITEMPRICELISTS_ARRAY_getJSON();
	/*
	  $.when(ITEMPRICELISTS_WAITERS_ARRAY_getJSON()).done(function(){
		  ITEMPRICELISTS_PARGROUPS_ARRAY_getJSON();
	   });  
	   */
}






function ITEMPRICELISTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"220_00",jDataArr:{}},
        success:function(data){
        	ITEMPRICELISTS_ARRAY =[];
        	ITEMPRICELISTS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMPRICELISTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          0    1       2        3                4                  
    $sql10="SELECT id,`name`,isactive,tomobiles,IFNULL(erpcode,' ') FROM pricelists WHERE id>3 ORDER BY id;";


*/

function ITEMPRICELISTS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMPRICELISTS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" style="min-width:60px;">To Mobiles</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMPRICELISTS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMPRICELISTS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPRICELISTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            if (parseInt(ITEMPRICELISTS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';

	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(ITEMPRICELISTS_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMPRICELISTS_Content').html(Div4Html);

	
}


function ITEMPRICELISTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMPRICELISTS_ARRAYΥ_JQGridLine = '#ITEMPRICELISTS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMPRICELISTS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMPRICELISTS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMPRICELISTS_ARRAY_POS = inValint;
	ITEMPRICELISTS_ARRAY_ID= ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMPRICELISTS_ARRAY_POS + '     id: '+ ITEMPRICELISTS_ARRAY_ID);
}







function  ITEMPRICELISTS_ARRAY_AddBtn(){
	$('#ITEMPRICELISTS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMPRICELISTS_PUP_name').val('');
	$('#ITEMPRICELISTS_PUP_erpCode').val('10');
	$('#ITEMPRICELISTS_PUP_ToMobiles').prop('checked', true);
	
	
	$('#ITEMPRICELISTS_PopUpWindow').show();
	$('#ITEMPRICELISTS_PUP_OkBtn').unbind("click").click(function(event){ ITEMPRICELISTS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMPRICELISTS_PopUpWindow").hide();});
}





function ITEMPRICELISTS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMPRICELISTS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMPRICELISTS_PUP_erpCode').val() );
	myPostArr[3] = '0'
		if($('#ITEMPRICELISTS_PUP_ToMobiles').prop("checked")){myPostArr[3] = '1';}
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"220_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICELISTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 *     //          0    1       2        3                4                  
    $sql10="SELECT id,`name`,isactive,tomobiles,IFNULL(erpcode,' ') FROM pricelists WHERE id>3 ORDER BY id;";


*/


function  ITEMPRICELISTS_ARRAY_EditBtn(){
	$('#ITEMPRICELISTS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#ITEMPRICELISTS_PUP_name').val(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][1]);
	$('#ITEMPRICELISTS_PUP_erpCode').val(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][4]);
	$('#ITEMPRICELISTS_PUP_ToMobiles').prop('checked', false);
	if(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][3]=="1"){	$('#ITEMPRICELISTS_PUP_ToMobiles').prop('checked', true);}
	
	
		
	$('#ITEMPRICELISTS_PopUpWindow').show();
	$('#ITEMPRICELISTS_PUP_OkBtn').unbind("click").click(function(event){ ITEMPRICELISTS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMPRICELISTS_PopUpWindow").hide();});
}


function ITEMPRICELISTS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][0];
	myPostArr[1] = validatefix( $('#ITEMPRICELISTS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMPRICELISTS_PUP_erpCode').val() );
	myPostArr[3] = '0'
		if($('#ITEMPRICELISTS_PUP_ToMobiles').prop("checked")){myPostArr[3] = '1';}
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"220_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICELISTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMPRICELISTS_ARRAY_DeleteBtn(){
	$('#ITEMPRICELISTS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	$('#ITEMPRICELISTS_PUP_name').val(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][1]);
	$('#ITEMPRICELISTS_PUP_erpCode').val(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][4]);
	$('#ITEMPRICELISTS_PUP_ToMobiles').prop('checked', false);
	if(ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][3]=="1"){	$('#ITEMPRICELISTS_PUP_ToMobiles').prop('checked', true);}
	
	$('#ITEMPRICELISTS_PopUpWindow').show();
	$('#ITEMPRICELISTS_PUP_OkBtn').unbind("click").click(function(event){ ITEMPRICELISTS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMPRICELISTS_PopUpWindow").hide();});
}


function ITEMPRICELISTS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =ITEMPRICELISTS_ARRAY[ITEMPRICELISTS_ARRAY_POS][0];
	myPostArr[1] = validatefix( $('#ITEMPRICELISTS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMPRICELISTS_PUP_erpCode').val() );
	myPostArr[3] = '0'
		if($('#ITEMPRICELISTS_PUP_ToMobiles').prop("checked")){myPostArr[3] = '1';}
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"220_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICELISTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function ITEMPRICELISTS_ARRAY_FixPricesBtn(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"220_50",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICELISTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}



function ITEMPRICELISTS_BtnMainPricesToAllBtn(){
	//$('#ITEMPRICELISTSn2_PUP_TopTitle').html('DELETE DATA');
	$('#ITEMPRICELISTSn2_PUP_pswd').val('');
	$('#ITEMPRICELISTSn2_PopUpWindow').show();
	$('#ITEMPRICELISTSn2_PUP_OkBtn').unbind("click").click(function(event){ ITEMPRICELISTSn2_ARRAY_GoAllMainPriceListPricesToAll();  $("#ITEMPRICELISTSn2_PopUpWindow").hide();});
	
}



function ITEMPRICELISTSn2_ARRAY_GoAllMainPriceListPricesToAll(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';

	
	var OkToGo =1;
	if($('#ITEMPRICELISTSn2_PUP_sure').val()=='0'){OkToGo =0;}
	if(validatefixNum( $('#ITEMPRICELISTSn2_PUP_pswd').val() )!='1234'){OkToGo =0; alert('Λάθος Κωδικός!');}

	if(OkToGo ==1){
		
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"220_60",jDataArr:myPostArr},
		        success:function(data){
		        	//alert("RESULTS: "+ print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}
	
}


