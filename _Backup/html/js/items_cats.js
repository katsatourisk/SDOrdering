//Copyright Droggitis IT Systems
var ITEMCATS_ARRAY = [];
var ITEMCATS_ARRAY_POS ='-1';
var ITEMCATS_GROUPS_ARRAY = [];
var ITEMCATS_VAT_ARRAY = [];

var ITEMCATS_MYDATA_ARRAY = [];


$(document).ready(function(){
	//alert('YO!');
	$('#ITEMCATS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMCATS_ARRAY_getJSON();
		});

	
	$('#ITEMCATS_BtnAdd').unbind("click").click(function(event) {
		ITEMCATS_ARRAY_AddBtn();
		});
	
	
	$('#ITEMCATS_BtnAddMany').unbind("click").click(function(event) {
		ITEMCATS_ARRAY_AddBtn();
		});
	
	$('#ITEMCATS_BtnEdit').unbind("click").click(function(event) {
		ITEMCATS_ARRAY_EditBtn();
		});
	$('#ITEMCATS_BtnDelete').unbind("click").click(function(event) {
		ITEMCATS_ARRAY_DeleteBtn();
		});
	
	$('#ITEMCATS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMCATS_PopUpWindow').hide();
		});
	$('#ITEMCATS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMCATS_PopUpWindow').hide();
		});	
	
	//$("#ITEMCATS_PUP_color").colorPick();
	
	
	

	
	
	//ITEMCATS_init();
});



function ITEMCATS_init(){
	  ITEMCATS_COLORS_BuildPOPUPSELECT('-1');
	  
	  $.when(ITEMCATS_VAT_ARRAY_getJSON()).done(function(){
		  $.when(ITEMCATS_MYDATA_ARRAY_getJSON()).done(function(){
			  $.when(ITEMCATS_GROUPS_ARRAY_getJSON()).done(function(){
				  ITEMCATS_ARRAY_getJSON();
			   });  
		   });  
	   });  
}






//*********************************

function ITEMCATS_MYDATA_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"200_30",jDataArr:{}},
      success:function(data){
      ITEMCATS_MYDATA_ARRAY =[];
      ITEMCATS_MYDATA_ARRAY = data;
      ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT("-1");
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMCATS_PUP_MyData">';
	for (var i=0; i< ITEMCATS_MYDATA_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMCATS_MYDATA_ARRAY[i][0]+'">'+ITEMCATS_MYDATA_ARRAY[i][1]+'</option>';
		if(ITEMCATS_MYDATA_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMCATS_MYDATA_ARRAY[i][0]+'" SELECTED>'+ITEMCATS_MYDATA_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMCATS_PUP_MyDataBox').innerHTML = myHtml;
	//$( "#ITEMCATS_PUP_MYDATABox" ).selectmenu();	
}


function getSelectedItemGroupDefaultMYDATAId(){
	var resultMYDATAId = "1";
	var ItemCats_itemgroups_selectedId = $( "#ITEMCATS_PUP_ITEMGROUPS" ).val();
	
	for (var i=0; i< ITEMCATS_GROUPS_ARRAY.length; i++){
		var currRecordMYDATAId=ITEMCATS_GROUPS_ARRAY[i][4];
		if(currRecordMYDATAId==ItemCats_itemgroups_selectedId){
			resultMYDATAId = currRecordMYDATAId;
		}
	}
	return resultMYDATAId;	
}







//*********************************

function ITEMCATS_VAT_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"200_20",jDataArr:{}},
        success:function(data){
        ITEMCATS_VAT_ARRAY =[];
        ITEMCATS_VAT_ARRAY = data;
        ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT("-1");
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMCATS_PUP_Vat">';
	for (var i=0; i< ITEMCATS_VAT_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMCATS_VAT_ARRAY[i][0]+'">'+ITEMCATS_VAT_ARRAY[i][1]+'</option>';
		if(ITEMCATS_VAT_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMCATS_VAT_ARRAY[i][0]+'" SELECTED>'+ITEMCATS_VAT_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMCATS_PUP_VatBox').innerHTML = myHtml;
	//$( "#ITEMCATS_PUP_VatBox" ).selectmenu();	
}


function getSelectedItemGroupDefaultVatId(){
	var resultVatId = "4";
	var ItemCats_itemgroups_selectedId = $( "#ITEMCATS_PUP_ITEMGROUPS" ).val();
	
	for (var i=0; i< ITEMCATS_GROUPS_ARRAY.length; i++){
		var currRecordVatId=ITEMCATS_GROUPS_ARRAY[i][2];
		if(currRecordVatId==ItemCats_itemgroups_selectedId){
			resultVatId = currRecordVatId;
		}
	}
	return resultVatId;	
}





//*************************************



function ITEMCATS_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMCATS_ITEMGROUPS').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"202_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMCATS_ARRAY =[];
        	ITEMCATS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMCATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //           0          1        2          3           4             5     6         7               8         9              10      11
  $sql10="SELECT t1.id, t1.`name`, t1.reppr, t1.isactive, t1.btncolor,   t2.id,t2.`name`,t2.isactive, t1.fk_vat, t1.autoremarks,  t3.id, CONCAT(t3.`name`,' ',t3.val) AS vatName , 
         */

function ITEMCATS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMCATS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ονομασία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Group</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.ΦΠΑ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ.</div>';  
	       Div4Html +='<div class="GGridDivTableth" style="width:100px; min-width:60px;">Χρώμα</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Group ON</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMCATS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMCATS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMCATS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMCATS_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMCATS_ARRAY[n][11]).toString()).substr(0, 30) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMCATS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd" style="width:100px; min-width:60px; padding:4px; background-color:'+ (ITEMCATS_ARRAY[n][4]).toString() +'" ></div>';

	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMCATS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMCATS_ARRAY[n][7])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMCATS_Content').html(Div4Html);
	      
	      ITEMCATS_ARRAY_POS=0;
	      ITEMCATS_ARRAY_ID= ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][0];
	
}


function ITEMCATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMCATS_ARRAYΥ_JQGridLine = '#ITEMCATS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMCATS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMCATS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMCATS_ARRAY_POS = inValint;
	ITEMCATS_ARRAY_ID= ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMCATS_ARRAY_POS + '     id: '+ ITEMCATS_ARRAY_ID);
}




//************************************************

function ITEMCATS_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"202_10",jDataArr:{}},
        success:function(data){
        ITEMCATS_GROUPS_ARRAY =[];
        ITEMCATS_GROUPS_ARRAY = data;
        ITEMCATS_GROUPS_ARRAY_BuildSELECT('-1');
        ITEMCATS_GROUPS_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMCATS_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMCATS_ITEMGROUPS">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< ITEMCATS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMCATS_GROUPS_ARRAY[i][0]+'">'+ITEMCATS_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMCATS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMCATS_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMCATS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMCATS_ITEMGROUPSBox').innerHTML = myHtml;	
	
	
	//$( "#ITEMCATS_ITEMGROUPS" ).selectmenu();
}




function ITEMCATS_GROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMCATS_PUP_ITEMGROUPS">';
	//myHtml +='<option value="%">ΟΛΕΣ ΤΑ GROUPS</option>';
	for (var i=0; i< ITEMCATS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMCATS_GROUPS_ARRAY[i][0]+'">'+ITEMCATS_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMCATS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMCATS_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMCATS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMCATS_PUP_ITEMGROUPSBox').innerHTML = myHtml;

	if(inVal=='-1'){
		ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(ITEMCATS_GROUPS_ARRAY[0][2]);
		ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMCATS_GROUPS_ARRAY[0][3]);
	}
	
	$('#ITEMCATS_PUP_ITEMGROUPS').unbind("change").change(function() {
		var ITEMCATS_GROUPS_ARRAY_NewVal = $( "#ITEMCATS_PUP_ITEMGROUPS" ).val();
		var ITEMCATS_GROUPS_ARRAY_NewPOS = $("#ITEMCATS_PUP_ITEMGROUPS").prop('selectedIndex');
		ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(ITEMCATS_GROUPS_ARRAY[ITEMCATS_GROUPS_ARRAY_NewPOS][2]);
		ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMCATS_GROUPS_ARRAY[ITEMCATS_GROUPS_ARRAY_NewPOS][3]);
	});
	

	
}






















function ITEMCATS_COLORS_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMCATS_PUP_itemCatColorBtn">';
	//myHtml +='<option value="%">ΟΛΕΣ ΤΑ GROUPS</option>';
	for (var i=0; i< BtnColors.length; i++){
		var myLineHtml ='<option value="'+BtnColors[i][0]+'">'+BtnColors[i][1]+'</option>';
		if(BtnColors[i][0] == inVal){
			myLineHtml ='<option value="'+BtnColors[i][0]+'" SELECTED>'+BtnColors[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMCATS_PUP_itemCatColorBtnBox').innerHTML = myHtml;
	$('#ITEMCATS_PUP_itemCatColorBtn').unbind("simplecolorpicker").simplecolorpicker();
	//$( "#ITEMCATS_ITEMGROUPS" ).selectmenu();

	

	
	//$('#ITEMCATS_PUP_parseires').width(160);
	//$('#ITEMCATS_PUP_parseires').css({'width': 160});
	
}






function  ITEMCATS_ARRAY_AddBtn(){
	$('#ITEMCATS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMCATS_PUP_name').val('');
	$('#ITEMCATS_PUP_reppr').val('10');
	ITEMCATS_GROUPS_ARRAY_BuildPOPUPSELECT('-1');
	
		var SelectedGroupDelfaultVatId = getSelectedItemGroupDefaultVatId();
	ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(SelectedGroupDelfaultVatId);
	
	
		var SelectedGroupDelfaultMyDataId = getSelectedItemGroupDefaultMYDATAId();
	ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(SelectedGroupDelfaultMyDataId);
	
	
	
	$('#ITEMCATS_PUP_AutoRemarksOn').prop('checked', false);
	
	ITEMCATS_COLORS_BuildPOPUPSELECT('-1');
	$('#ITEMCATS_PopUpWindow').show();
	$('#ITEMCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMCATS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMCATS_PopUpWindow").hide();});
}




function ITEMCATS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMCATS_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#ITEMCATS_PUP_reppr').val() );
	myPostArr[3] =  $('#ITEMCATS_PUP_ITEMGROUPS').val() ;
	myPostArr[4] =  $('#ITEMCATS_PUP_itemCatColorBtn').val();
	
	myPostArr[5] =  $('#ITEMCATS_PUP_Vat').val();
	myPostArr[6] = '0'
		if($('#ITEMCATS_PUP_AutoRemarksOn').prop("checked")){myPostArr[6] = '1';}
	
	myPostArr[7] =  $('#ITEMCATS_PUP_MyData').val();
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"202_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


/*
      //           0          1        2          3           4             5     6         7               8         9              10      11
 $sql10="SELECT t1.id, t1.`name`, t1.reppr, t1.isactive, t1.btncolor,   t2.id, t2.`name`, t2.isactive, t1.fk_vat, t1.autoremarks,  t3.id, CONCAT(t3.`name`,' ',t3.val) AS vatName , 
        */



function  ITEMCATS_ARRAY_EditBtn(){
	$('#ITEMCATS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#ITEMCATS_PUP_name').val(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][1]);
	$('#ITEMCATS_PUP_reppr').val(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][2]);
	
	ITEMCATS_GROUPS_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][5]);
	
	ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][8]);
	
	ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][12]);
	
	
	$('#ITEMCATS_PUP_AutoRemarksOn').prop('checked', false);
	if(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][9]=="1"){	$('#ITEMCATS_PUP_AutoRemarksOn').prop('checked', true);}
		
	ITEMCATS_COLORS_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][4]);
	$('#ITEMCATS_PopUpWindow').show();
	$('#ITEMCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMCATS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMCATS_PopUpWindow").hide();});
}


function ITEMCATS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = ITEMCATS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMCATS_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#ITEMCATS_PUP_reppr').val() );
	myPostArr[3] =  $('#ITEMCATS_PUP_ITEMGROUPS').val() ;
	myPostArr[4] =  $('#ITEMCATS_PUP_itemCatColorBtn').val();
	

	myPostArr[5] =  $('#ITEMCATS_PUP_Vat').val();
	myPostArr[6] = '0'
		if($('#ITEMCATS_PUP_AutoRemarksOn').prop("checked")){myPostArr[6] = '1';}
	myPostArr[7] =  $('#ITEMCATS_PUP_MyData').val();

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"202_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}






function  ITEMCATS_ARRAY_DeleteBtn(){
	$('#ITEMCATS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#ITEMCATS_PUP_name').val(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][1]);
	$('#ITEMCATS_PUP_reppr').val(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][2]);
	ITEMCATS_GROUPS_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][5]);
	ITEMCATS_COLORS_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][4]);
	
	ITEMCATS_VAT_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][8]);
	ITEMCATS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][12]);
	
	$('#ITEMCATS_PUP_AutoRemarksOn').prop('checked', false);
	if(ITEMCATS_ARRAY[ITEMCATS_ARRAY_POS][9]=="1"){	$('#ITEMCATS_PUP_AutoRemarksOn').prop('checked', true);}
	
	
	$('#ITEMCATS_PopUpWindow').show();
	$('#ITEMCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMCATS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMCATS_PopUpWindow").hide();});
}


function ITEMCATS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = ITEMCATS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMCATS_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#ITEMCATS_PUP_reppr').val() );
	myPostArr[3] =  $('#ITEMCATS_PUP_ITEMGROUPS').val() ;
	myPostArr[4] =  $('#ITEMCATS_PUP_itemCatColorBtn').val();

	myPostArr[5] =  $('#ITEMCATS_PUP_Vat').val();
	myPostArr[6] = '0'
		if($('#ITEMCATS_PUP_AutoRemarksOn').prop("checked")){myPostArr[6] = '1';}
	myPostArr[7] =  $('#ITEMCATS_PUP_MyData').val();
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"202_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


