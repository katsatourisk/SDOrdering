//Copyright Droggitis IT Systems
var ITEMGROUPS_ARRAY = [];
var ITEMGROUPS_ARRAY_POS ='-1';

var ITEMGROUPS_VAT_ARRAY = [];

var ITEMGROUPS_MYDATA_ARRAY = [];


$(document).ready(function(){
	
	$('#ITEMGROUPS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMGROUPS_ARRAY_getJSON();
		});

	
	$('#ITEMGROUPS_BtnAdd').unbind("click").click(function(event) {
		ITEMGROUPS_ARRAY_AddBtn();
		});
	$('#ITEMGROUPS_BtnEdit').unbind("click").click(function(event) {
		ITEMGROUPS_ARRAY_EditBtn();
		});
	$('#ITEMGROUPS_BtnDelete').unbind("click").click(function(event) {
		ITEMGROUPS_ARRAY_DeleteBtn();
		});
	
	$('#ITEMGROUPS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMGROUPS_PopUpWindow').hide();
		});
	$('#ITEMGROUPS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMGROUPS_PopUpWindow').hide();
		});	
	
	//ITEMGROUPS_init();
});



function ITEMGROUPS_init(){
	
	
	 $.when(ITEMGROUPS_VAT_ARRAY_getJSON()).done(function(){
		 $.when(ITEMGROUPS_MYDATA_ARRAY_getJSON()).done(function(){
			 ITEMGROUPS_ARRAY_getJSON();
		   });  
	   });  
	 
	 
}


//*****************************************


function ITEMGROUPS_MYDATA_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"200_30",jDataArr:{}},
      success:function(data){
      ITEMGROUPS_MYDATA_ARRAY =[];
      ITEMGROUPS_MYDATA_ARRAY = data;
      ITEMGROUPS_MYDATA_ARRAY_BuildPOPUPSELECT("1");
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function ITEMGROUPS_MYDATA_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMGROUPS_PUP_MyData">';
	for (var i=0; i< ITEMGROUPS_MYDATA_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMGROUPS_MYDATA_ARRAY[i][0]+'">'+ITEMGROUPS_MYDATA_ARRAY[i][1]+'</option>';
		if(ITEMGROUPS_MYDATA_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMGROUPS_MYDATA_ARRAY[i][0]+'" SELECTED>'+ITEMGROUPS_MYDATA_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMGROUPS_PUP_MyDataBox').innerHTML = myHtml;
	//$( "#ITEMGROUPS_PUP_MYDATABox" ).selectmenu();	
}





//*****************************************


function ITEMGROUPS_VAT_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"200_20",jDataArr:{}},
        success:function(data){
        ITEMGROUPS_VAT_ARRAY =[];
        ITEMGROUPS_VAT_ARRAY = data;
        ITEMGROUPS_VAT_ARRAY_BuildPOPUPSELECT("-1");
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMGROUPS_VAT_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMGROUPS_PUP_Vat">';
	for (var i=0; i< ITEMGROUPS_VAT_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMGROUPS_VAT_ARRAY[i][0]+'">'+ITEMGROUPS_VAT_ARRAY[i][1]+'</option>';
		if(ITEMGROUPS_VAT_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMGROUPS_VAT_ARRAY[i][0]+'" SELECTED>'+ITEMGROUPS_VAT_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMGROUPS_PUP_VatBox').innerHTML = myHtml;
	//$( "#ITEMGROUPS_PUP_VatBox" ).selectmenu();	
}



//*****************************************


function ITEMGROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"200_00",jDataArr:{}},
        success:function(data){
        	ITEMGROUPS_ARRAY =[];
        	ITEMGROUPS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMGROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //             0        1         2       3                    4                 5                                      6    7   8         9         10
    $sql10="SELECT t1.id,t1.`name`,t1.reppr,t1.isactive,t2.id AS vatId, t2.`val` AS vatVal  FROM itemgroups t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id WHERE t1.id>1 ORDER BY t1.reppr,t1.`name`,t1.id;";

*/

function ITEMGROUPS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMGROUPS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Συν.ΦΠΑ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMGROUPS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMGROUPS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMGROUPS_ARRAY[n][5]).toString()).substr(0, 10) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((ITEMGROUPS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(ITEMGROUPS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMGROUPS_Content').html(Div4Html);

	
}


function ITEMGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMGROUPS_ARRAYΥ_JQGridLine = '#ITEMGROUPS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMGROUPS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMGROUPS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMGROUPS_ARRAY_POS = inValint;
	ITEMGROUPS_ARRAY_ID= ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMGROUPS_ARRAY_POS + '     id: '+ ITEMGROUPS_ARRAY_ID);
}







function  ITEMGROUPS_ARRAY_AddBtn(){
	$('#ITEMGROUPS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMGROUPS_PUP_name').val('');
	$('#ITEMGROUPS_PUP_reppr').val('10');
	ITEMGROUPS_VAT_ARRAY_BuildPOPUPSELECT('4');
	ITEMGROUPS_MYDATA_ARRAY_BuildPOPUPSELECT('1');
	$('#ITEMGROUPS_PopUpWindow').show();
	$('#ITEMGROUPS_PUP_OkBtn').unbind("click").click(function(event){ ITEMGROUPS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMGROUPS_PopUpWindow").hide();});
}





function ITEMGROUPS_ARRAY_SaveNewRecordToDatabase(){
	//ITEMGROUPS_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMGROUPS_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#ITEMGROUPS_PUP_Vat').val() );	
	myPostArr[4] = validatefix( $('#ITEMGROUPS_PUP_MyData').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMGROUPS_ARRAY_EditBtn(){
	$('#ITEMGROUPS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#ITEMGROUPS_PUP_name').val(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][1]);
	$('#ITEMGROUPS_PUP_reppr').val(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][2]);
	
	ITEMGROUPS_VAT_ARRAY_BuildPOPUPSELECT(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][4]);
	ITEMGROUPS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][6]);
	
	
	
	// 6
	$('#ITEMGROUPS_PopUpWindow').show();
	$('#ITEMGROUPS_PUP_OkBtn').unbind("click").click(function(event){ ITEMGROUPS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMGROUPS_PopUpWindow").hide();});
}


function ITEMGROUPS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = ITEMGROUPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMGROUPS_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#ITEMGROUPS_PUP_Vat').val() );	
	myPostArr[4] = validatefix( $('#ITEMGROUPS_PUP_MyData').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMGROUPS_ARRAY_DeleteBtn(){
	$('#ITEMGROUPS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#ITEMGROUPS_PUP_name').val(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][1]);
	$('#ITEMGROUPS_PUP_reppr').val(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][2]);
	ITEMGROUPS_VAT_ARRAY_BuildPOPUPSELECT(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][4]);
	ITEMGROUPS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMGROUPS_ARRAY[ITEMGROUPS_ARRAY_POS][6]);
	$('#ITEMGROUPS_PopUpWindow').show();
	$('#ITEMGROUPS_PUP_OkBtn').unbind("click").click(function(event){ ITEMGROUPS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMGROUPS_PopUpWindow").hide();});
}


function ITEMGROUPS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =ITEMGROUPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMGROUPS_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"200_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


