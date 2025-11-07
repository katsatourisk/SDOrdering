//Copyright Droggitis IT Systems
var CNFPRINTERS_ARRAY = new Array();
var CNFPRINTERS_ARRAY_POS ='-1';

var CNFPRINTERS_TYPES_ARRAY = [];

$(document).ready(function(){
	
	$('#CNFPRINTERS_BtnRefresh').unbind("click").click(function(event) {
		   CNFPRINTERS_ARRAY_getJSON();
		});

	
	$('#CNFPRINTERS_BtnAdd').unbind("click").click(function(event) {
		CNFPRINTERS_ARRAY_AddBtn();
		});
	$('#CNFPRINTERS_BtnEdit').unbind("click").click(function(event) {
		CNFPRINTERS_ARRAY_EditBtn();
		});
	$('#CNFPRINTERS_BtnDelete').unbind("click").click(function(event) {
		CNFPRINTERS_ARRAY_DeleteBtn();
		});
	
	
	
	

	$('#CNFPRINTERS_BtnPrint').unbind("click").click(function(event) {
		    CNFPRINTERS_ARRAY_PrintBtn();
		});
	
	
	
	$('#CNFPRINTERS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPRINTERS_PopUpWindow2').hide();
		});
	$('#CNFPRINTERS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPRINTERS_PopUpWindow2').hide();
		});	
	
	//CNFPRINTERS_init();
});


function CNFPRINTERS_init(){
	
	 $.when(CNFPRINTERS_TYPES_ARRAY_getJSON()).done(function(){
		 CNFPRINTERS_ARRAY_getJSON();
	   });  
	
	
	
}



//CNFPRINTERS_TYPES_ARRAY
function CNFPRINTERS_TYPES_ARRAY_getJSON(){
		return  $.ajax({
	        type:'POST',
	        url:'jresponder.php',
	        dataType: "json",
	        data:{param:"910_10",jDataArr:{}},
	        success:function(data){
	        CNFPRINTERS_TYPES_ARRAY =[];
	        CNFPRINTERS_TYPES_ARRAY = data;
	        CNFPRINTERS_TYPES_ARRAY_BuildPOPUPSELECT(-1);
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	}


	function CNFPRINTERS_TYPES_ARRAY_BuildPOPUPSELECT(inVal){
		var myHtml = '<SELECT id="CNFPRINTERS_PUP_type">';
		for (var i=0; i< CNFPRINTERS_TYPES_ARRAY.length; i++){
			var myLineHtml ='<option value="'+CNFPRINTERS_TYPES_ARRAY[i][0]+'">'+CNFPRINTERS_TYPES_ARRAY[i][1]+'</option>';
			if(CNFPRINTERS_TYPES_ARRAY[i][0] == inVal){
				myLineHtml ='<option value="'+CNFPRINTERS_TYPES_ARRAY[i][0]+'" SELECTED>'+CNFPRINTERS_TYPES_ARRAY[i][1]+'</option>';
			}
			myHtml+=myLineHtml;
		}
		myHtml+='</SELECT>';
		document.getElementById('CNFPRINTERS_PUP_typeBox').innerHTML = myHtml;
	}










function CNFPRINTERS_ARRAY_PrintBtn(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"910_00",jDataArr:myPostArr},
        success:function(data){
        		//NOTHING!!!!!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}










function CNFPRINTERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"910_00all",jDataArr:{}},
        success:function(data){
        	CNFPRINTERS_ARRAY =[];
        	CNFPRINTERS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFPRINTERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          
 *                                               0             1           2            3                  4                  5    
        $sql10 = "SELECT t1.id,t1.`name`,t1.ip,t1.`port`,t1.isactive,t1.is_parast ,
                                         6                                           7                        8                                                      9          
                     t2.id AS typeId, t2.`name` AS typeName, t2.isactive AS type Active, t2.is_parast AS typeParast 
            FROM printers t1 LEFT JOIN printertypes t2 ON t1.fk_printertypes=t2.id   
            WHERE t1.id>1 ORDER BY t1.id";
    
*/

function CNFPRINTERS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFPRINTERS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >IP Adress</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Port Num</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Τύπος</div>'; ;
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Παραστατικά</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >PrinterID</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFPRINTERS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFPRINTERS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPRINTERS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFPRINTERS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFPRINTERS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFPRINTERS_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPRINTERS_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPRINTERS_ARRAY[n][5])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				
				Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPRINTERS_ARRAY[n][0]).toString()).substr(0, 30) +'</div>';
				
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPRINTERS_Content').html(Div4Html);

	
}


function CNFPRINTERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFPRINTERS_ARRAYΥ_JQGridLine = '#CNFPRINTERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPRINTERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFPRINTERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFPRINTERS_ARRAY_POS = inValint;
	CNFPRINTERS_ARRAY_ID= CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][0];
	//alert('Selected POS' + CNFPRINTERS_ARRAY_POS + '     id: '+ CNFPRINTERS_ARRAY_ID);
}







function  CNFPRINTERS_ARRAY_AddBtn(){
	// $("#CNFPRINTERS_PopUpWindow2").css("height", "300px");
	$('#CNFPRINTERS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFPRINTERS_PUP_name').val('');
	$('#CNFPRINTERS_PUP_ip').val('');
	$('#CNFPRINTERS_PUP_port').val('');
	
	 CNFPRINTERS_TYPES_ARRAY_BuildPOPUPSELECT(-1);	
	$('#CNFPRINTERS_PUP_isParastatika').prop('checked', false);
	$('#CNFPRINTERS_PopUpWindow2').show();
	$('#CNFPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFPRINTERS_ARRAY_SaveNewRecordToDatabase();  $("#CNFPRINTERS_PopUpWindow2").hide();});
}





function CNFPRINTERS_ARRAY_SaveNewRecordToDatabase(){
	//CNFPRINTERS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPRINTERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPRINTERS_PUP_ip').val() );	
	myPostArr[3] = validatefix( $('#CNFPRINTERS_PUP_port').val() );
	myPostArr[4] = '0'
		if($('#CNFPRINTERS_PUP_isParastatika').prop("checked")){myPostArr[4] = '1';}
	myPostArr[5] = validatefix( $('#CNFPRINTERS_PUP_type').val() );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"910_10",jDataArr:myPostArr},
        success:function(data){
        	CNFPRINTERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPRINTERS_ARRAY_EditBtn(){
	//alert('Yo!');
	//$("#CNFPRINTERS_PopUpWindow2").css("height", "300px");

	$('#CNFPRINTERS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFPRINTERS_PUP_name').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][1]);
	$('#CNFPRINTERS_PUP_ip').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][2]);
	$('#CNFPRINTERS_PUP_port').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][3]);
	
	 CNFPRINTERS_TYPES_ARRAY_BuildPOPUPSELECT(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][6]);	
	 
	 
	$('#CNFPRINTERS_PUP_isParastatika').prop('checked', false);
	if(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][5]=="1" || CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][9]=="1"){	$('#CNFPRINTERS_PUP_isParastatika').prop('checked', true);}
	
	
	
	$('#CNFPRINTERS_PopUpWindow2').show();
	$('#CNFPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFPRINTERS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPRINTERS_PopUpWindow2").hide();});
}





function CNFPRINTERS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFPRINTERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPRINTERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPRINTERS_PUP_ip').val() );	
	myPostArr[3] = validatefix( $('#CNFPRINTERS_PUP_port').val() );	
	myPostArr[4] = '0'
		if($('#CNFPRINTERS_PUP_isParastatika').prop("checked")){myPostArr[4] = '1';}
	myPostArr[5] =  $('#CNFPRINTERS_PUP_type').val() ;
	
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"910_20",jDataArr:myPostArr},
        success:function(data){
        	CNFPRINTERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPRINTERS_ARRAY_DeleteBtn(){
	$('#CNFPRINTERS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#CNFPRINTERS_PUP_name').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][1]);
	$('#CNFPRINTERS_PUP_ip').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][2]);
	$('#CNFPRINTERS_PUP_port').val(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][3]);
	
	 CNFPRINTERS_TYPES_ARRAY_BuildPOPUPSELECT(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][6]);	
	 
	 
		$('#CNFPRINTERS_PUP_isParastatika').prop('checked', false);
		if(CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][5]=="1" || CNFPRINTERS_ARRAY[CNFPRINTERS_ARRAY_POS][9]=="1"){	$('#CNFPRINTERS_PUP_isParastatika').prop('checked', true);}
		
	
	
	$('#CNFPRINTERS_PopUpWindow2').show();
	$('#CNFPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFPRINTERS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPRINTERS_PopUpWindow2").hide();});
}


function CNFPRINTERS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFPRINTERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPRINTERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPRINTERS_PUP_ip').val() );	
	myPostArr[3] = validatefix( $('#CNFPRINTERS_PUP_port').val() );	
	myPostArr[4] = '0'
		if($('#CNFPRINTERS_PUP_isParastatika').prop("checked")){myPostArr[4] = '1';}
	myPostArr[5] = validatefix( $('#CNFPRINTERS_PUP_type').val() );
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"910_30",jDataArr:myPostArr},
        success:function(data){
        	CNFPRINTERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


