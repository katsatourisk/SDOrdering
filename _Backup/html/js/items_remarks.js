//Copyright Droggitis IT Systems
var ITEMREMARKS_ARRAY = [];
var ITEMREMARKS_ARRAY_POS ='-1';
var ITEMREMARKS_REMCATS_ARRAY = [];

var ITEMREMARKS_MYDATA_ARRAY = [];



$(document).ready(function(){
	//alert('YO!');
	$('#ITEMREMARKS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMREMARKS_ARRAY_getJSON();
		});

	
	$('#ITEMREMARKS_BtnAdd').unbind("click").click(function(event) {
		ITEMREMARKS_ARRAY_AddBtn();
		});
	
	
	
	
	$('#ITEMREMARKS_BtnEdit').unbind("click").click(function(event) {
		ITEMREMARKS_ARRAY_EditBtn();
		});
	$('#ITEMREMARKS_BtnDelete').unbind("click").click(function(event) {
		ITEMREMARKS_ARRAY_DeleteBtn();
		});
	
	$('#ITEMREMARKS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMREMARKS_PopUpWindow').hide();
		});
	$('#ITEMREMARKS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMREMARKS_PopUpWindow').hide();
		});	
	
	//$("#ITEMREMARKS_PUP_color").colorPick();
	
	
	//ITEMREMARKS_init();
});



function ITEMREMARKS_init(){
	  $.when(ITEMREMARKS_REMCATS_ARRAY_getJSON()).done(function(){
		  $.when(ITEMREMARKS_MYDATA_ARRAY_getJSON()).done(function(){
			  ITEMREMARKS_ARRAY_getJSON();
		   });  
	   });  
}




function ITEMREMARKS_ARRAY_getJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMREMARKS_RemCats').val();
	myPostArr[2] = '-1';
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"212_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKS_ARRAY =[];
        	ITEMREMARKS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMREMARKS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}

/*
 *   

   $sql10 = "SELECT t1.id, t1.`name`, t1.`name2`, t1.reppr, t1.isactive, IFNULL(erpcode,id), 
              t2.id AS remcatId, t2.`name` AS remcatName, 
              t3.id AS mydataId, t3.`name` AS mydataName ,
                t1.pricemult  
              FROM remarks t1 LEFT JOIN remarkcats t2 on t1.fk_remarkcats=t2.id LEFT JOIN mydataitemcats t3 ON t1.fk_mydataitemcats=t3.id
              WHERE t1.id >2 ";
    if($remCatFlt!="%"){ $sql10 .=" AND t2.id='$remCatFlt' ";}
    $sql10 .=" ORDER BY t2.reppr, t2.`name`, t1.reppr, t1.`name`";
    
    
    
    
*/

function ITEMREMARKS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMREMARKS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Περιγραφή</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Περιγραφή2</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ERP Code</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ.</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Price Mult</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMREMARKS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMREMARKS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKS_ARRAY[n][10]).toString()).substr(0, 30) +'</div>';
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMREMARKS_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMREMARKS_Content').html(Div4Html);

	
}


function ITEMREMARKS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMREMARKS_ARRAYΥ_JQGridLine = '#ITEMREMARKS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMREMARKS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMREMARKS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMREMARKS_ARRAY_POS = inValint;
	ITEMREMARKS_ARRAY_ID= ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMREMARKS_ARRAY_POS + '     id: '+ ITEMREMARKS_ARRAY_ID);
}





//------------------------------------------------------------------------------------------------------------------------
function ITEMREMARKS_MYDATA_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"200_30",jDataArr:{}},
      success:function(data){
      ITEMREMARKS_MYDATA_ARRAY =[];
      ITEMREMARKS_MYDATA_ARRAY = data;
      ITEMREMARKS_MYDATA_ARRAY_BuildPOPUPSELECT(1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}

function ITEMREMARKS_MYDATA_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMREMARKS_PUP_MyData">';
	for (var i=0; i< ITEMREMARKS_MYDATA_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMREMARKS_MYDATA_ARRAY[i][0]+'">'+ITEMREMARKS_MYDATA_ARRAY[i][1]+'</option>';
		if(ITEMREMARKS_MYDATA_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMREMARKS_MYDATA_ARRAY[i][0]+'" SELECTED>'+ITEMREMARKS_MYDATA_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMREMARKS_PUP_MyDataBox').innerHTML = myHtml;
}



//------------------------------------------------------------------------------------------------------------------------
function ITEMREMARKS_REMCATS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"212_10",jDataArr:{}},
        success:function(data){
        ITEMREMARKS_REMCATS_ARRAY =[];
        ITEMREMARKS_REMCATS_ARRAY = data;
        ITEMREMARKS_REMCATS_ARRAY_BuildSELECT('-1');
        ITEMREMARKS_REMCATS_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMREMARKS_REMCATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMREMARKS_RemCats">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< ITEMREMARKS_REMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMREMARKS_REMCATS_ARRAY[i][0]+'">'+ITEMREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		if(ITEMREMARKS_REMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMREMARKS_REMCATS_ARRAY[i][0]+'" SELECTED>'+ITEMREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMREMARKS_RemCatsBox').innerHTML = myHtml;	
	//$( "#ITEMREMARKS_RemCats" ).selectmenu();
}


function ITEMREMARKS_REMCATS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMREMARKS_PUP_RemCats">';
	//myHtml +='<option value="%">ΟΛΕΣ ΤΑ GROUPS</option>';
	for (var i=0; i< ITEMREMARKS_REMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMREMARKS_REMCATS_ARRAY[i][0]+'">'+ITEMREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		if(ITEMREMARKS_REMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMREMARKS_REMCATS_ARRAY[i][0]+'" SELECTED>'+ITEMREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMREMARKS_PUP_RemCatsBox').innerHTML = myHtml;
	//$( "#ITEMREMARKS_PUP_RemCats" ).selectmenu();

	
}







function  ITEMREMARKS_ARRAY_AddBtn(){
	$('#ITEMREMARKS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMREMARKS_PUP_name').val('');
	$('#ITEMREMARKS_PUP_name2').val('');
	$('#ITEMREMARKS_PUP_reppr').val('10');
	$('#ITEMREMARKS_PUP_erpcode').val('');
	$('#ITEMREMARKS_PUP_pricemult').val('1');
	ITEMREMARKS_REMCATS_ARRAY_BuildPOPUPSELECT('-1');
	
	ITEMREMARKS_MYDATA_ARRAY_BuildPOPUPSELECT('1');
	
	
	$('#ITEMREMARKS_PopUpWindow').show();
	$('#ITEMREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMREMARKS_PopUpWindow").hide();});
}




function ITEMREMARKS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMREMARKS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKS_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#ITEMREMARKS_PUP_reppr').val() );
	myPostArr[4] = validatefix( $('#ITEMREMARKS_PUP_erpcode').val() );
	myPostArr[5] =  $('#ITEMREMARKS_PUP_RemCats').val() ;
	myPostArr[6] =  $('#ITEMREMARKS_PUP_MyData').val() ;
	myPostArr[7] =  $('#ITEMREMARKS_PUP_pricemult').val() ;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"212_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,`name`,name2, reppr,isactive, erpcode, remcatId,remcatName FROM view_remarks WHERE id>1";
*/



function  ITEMREMARKS_ARRAY_EditBtn(){
	$('#ITEMREMARKS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#ITEMREMARKS_PUP_name').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][1]);
	$('#ITEMREMARKS_PUP_name2').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][2]);
	$('#ITEMREMARKS_PUP_reppr').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][3]);
	$('#ITEMREMARKS_PUP_erpcode').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][5]);
	
	$('#ITEMREMARKS_PUP_pricemult').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][10]);
	ITEMREMARKS_REMCATS_ARRAY_BuildPOPUPSELECT(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][6]);
	
	ITEMREMARKS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][8]);
	
	$('#ITEMREMARKS_PopUpWindow').show();
	$('#ITEMREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMREMARKS_PopUpWindow").hide();});
}


function ITEMREMARKS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = ITEMREMARKS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMREMARKS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKS_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#ITEMREMARKS_PUP_reppr').val() );
	myPostArr[4] = validatefix( $('#ITEMREMARKS_PUP_erpcode').val() );
	myPostArr[5] =  $('#ITEMREMARKS_PUP_RemCats').val() ;
	myPostArr[6] =  $('#ITEMREMARKS_PUP_MyData').val() ;
	myPostArr[7] =  $('#ITEMREMARKS_PUP_pricemult').val() ;
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"212_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });	
}




function  ITEMREMARKS_ARRAY_DeleteBtn(){
	$('#ITEMREMARKS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#ITEMREMARKS_PUP_name').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][1]);
	$('#ITEMREMARKS_PUP_name2').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][2]);
	$('#ITEMREMARKS_PUP_reppr').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][3]);
	$('#ITEMREMARKS_PUP_erpcode').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][5]);
	ITEMREMARKS_REMCATS_ARRAY_BuildPOPUPSELECT(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][6]);
	ITEMREMARKS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][8]);
	$('#ITEMREMARKS_PUP_pricemult').val(ITEMREMARKS_ARRAY[ITEMREMARKS_ARRAY_POS][10]);
	
	$('#ITEMREMARKS_PopUpWindow').show();
	$('#ITEMREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMREMARKS_PopUpWindow").hide();});
}


function ITEMREMARKS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = ITEMREMARKS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMREMARKS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKS_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#ITEMREMARKS_PUP_reppr').val() );
	myPostArr[4] = validatefix( $('#ITEMREMARKS_PUP_erpcode').val() );
	myPostArr[5] =  $('#ITEMREMARKS_PUP_RemCats').val() ;
	myPostArr[6] =  $('#ITEMREMARKS_PUP_MyData').val() ;
	myPostArr[7] =  $('#ITEMREMARKS_PUP_pricemult').val() ;
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"212_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


