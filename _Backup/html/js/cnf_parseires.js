//Copyright Droggitis IT Systems
var CNFPARSEIRES_ARRAY = [];
var CNFPARSEIRES_ARRAY_POS ='-1';

var CNFPARSEIRES_GROUPS_ARRAY = [];

var CNFPARSEIRES_TYPE_ARRAY = [];


$(document).ready(function(){
	
	$('#CNFPARSEIRES_BtnRefresh').unbind("click").click(function(event) {
		   CNFPARSEIRES_ARRAY_getJSON();
		});

	
	$('#CNFPARSEIRES_BtnAdd').unbind("click").click(function(event) {
		CNFPARSEIRES_ARRAY_AddBtn();
		});
	$('#CNFPARSEIRES_BtnEdit').unbind("click").click(function(event) {
		CNFPARSEIRES_ARRAY_EditBtn();
		});
	$('#CNFPARSEIRES_BtnDelete').unbind("click").click(function(event) {
		CNFPARSEIRES_ARRAY_DeleteBtn();
		});
	
	$('#CNFPARSEIRES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPARSEIRES_PopUpWindow').hide();
		});
	$('#CNFPARSEIRES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPARSEIRES_PopUpWindow').hide();
		});	
	
	//CNFPARSEIRES_init();
});



function CNFPARSEIRES_init(){
	
	
	 $.when(CNFPARSEIRES_GROUPS_ARRAY_getJSON()).done(function(){
		 $.when(CNFPARSEIRES_TYPE_ARRAY_getJSON()).done(function(){
			 CNFPARSEIRES_ARRAY_getJSON();
		   });  
	   });  
	 
	 
}


//*****************************************


function CNFPARSEIRES_TYPE_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"954_20",jDataArr:{}},
      success:function(data){
      CNFPARSEIRES_TYPE_ARRAY =[];
      CNFPARSEIRES_TYPE_ARRAY = data;
      CNFPARSEIRES_TYPE_ARRAY_BuildPOPUPSELECT("1");
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function CNFPARSEIRES_TYPE_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARSEIRES_PUP_ParType">';
	for (var i=0; i< CNFPARSEIRES_TYPE_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARSEIRES_TYPE_ARRAY[i][0]+'">'+CNFPARSEIRES_TYPE_ARRAY[i][1]+'</option>';
		if(CNFPARSEIRES_TYPE_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARSEIRES_TYPE_ARRAY[i][0]+'" SELECTED>'+CNFPARSEIRES_TYPE_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARSEIRES_PUP_ParTypeBox').innerHTML = myHtml;
}





//*****************************************


function CNFPARSEIRES_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"954_10",jDataArr:{}},
        success:function(data){
        CNFPARSEIRES_GROUPS_ARRAY =[];
        CNFPARSEIRES_GROUPS_ARRAY = data;
        
        CNFPARSEIRES_GROUPS_ARRAY_BuildSELECT("-1");
        CNFPARSEIRES_GROUPS_ARRAY_BuildPOPUPSELECT("-1");
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}





function  CNFPARSEIRES_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARSEIRES_groups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i<  CNFPARSEIRES_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ CNFPARSEIRES_GROUPS_ARRAY[i][0]+'">'+ CNFPARSEIRES_GROUPS_ARRAY[i][1]+'</option>';
		if( CNFPARSEIRES_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ CNFPARSEIRES_GROUPS_ARRAY[i][0]+'" SELECTED>'+ CNFPARSEIRES_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARSEIRES_groupsBox').innerHTML = myHtml;	

}








function CNFPARSEIRES_GROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARSEIRES_PUP_ParGroup">';
	for (var i=0; i< CNFPARSEIRES_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARSEIRES_GROUPS_ARRAY[i][0]+'">'+CNFPARSEIRES_GROUPS_ARRAY[i][1]+'</option>';
		if(CNFPARSEIRES_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARSEIRES_GROUPS_ARRAY[i][0]+'" SELECTED>'+CNFPARSEIRES_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARSEIRES_PUP_ParGroupBox').innerHTML = myHtml;
	//$( "#CNFPARSEIRES_PUP_VatBox" ).selectmenu();	
}









//*****************************************


function CNFPARSEIRES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"954_00",jDataArr:{}},
        success:function(data){
        	CNFPARSEIRES_ARRAY =[];
        	CNFPARSEIRES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFPARSEIRES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 * 
 *                                         0              1                2                    3                                      4                               5              6
  $sql10 = "SELECT  t1.id, t1.`name`, t1.isactive, t1.lastnum, IFNULL(t1.erpcode,'0'), t1.seirastr, t1.shortname ,
                                      7                                          8
                t2.id AS groupId, t2.`name` AS groupName,
                                       9                                     10   
                t3.id AS typeId,  t3.`name` AS typeName   ,
                    11                           12
                t1.directmydata, t1.paroxos 
              FROM parseires t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id LEFT JOIN partypes t3 ON t1.fk_partypes=t3.id  
              WHERE t1.isactive='1' AND t2.isactive='1' AND t3.isactive='1'  ";
*/

function CNFPARSEIRES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFPARSEIRES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Group</div>';
	       Div4Html +='<div class="GGridDivTableth" >Τύπος</div>';
	       Div4Html +='<div class="GGridDivTableth" >Συντόμευση</div>';
	       Div4Html +='<div class="GGridDivTableth" >Λεκτ.Σειράς</div>';
	       Div4Html +='<div class="GGridDivTableth" >Τελ.Αριθμ.</div>';
	       Div4Html +='<div class="GGridDivTableth" >ErpCode</div>';
	       Div4Html +='<div class="GGridDivTableth" >MYDATA</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFPARSEIRES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFPARSEIRES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][8]).toString()).substr(0, 15) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][10]).toString()).substr(0, 15) +'</div>';
	            
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][6]).toString()).substr(0, 15) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][5]).toString()).substr(0, 15) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][3]).toString()).substr(0, 15) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARSEIRES_ARRAY[n][4]).toString()).substr(0, 15) +'</div>';

	            var mydataParoxosStatus="ΧΩΡΙΣ";
	            if( CNFPARSEIRES_ARRAY[n][11] == '1'){ mydataParoxosStatus="MyData"; }
	            if( CNFPARSEIRES_ARRAY[n][12] == '1'){ mydataParoxosStatus="Πάροχος"; }
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+mydataParoxosStatus +'</div>';
	            
	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARSEIRES_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPARSEIRES_Content').html(Div4Html);

	
}


function CNFPARSEIRES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFPARSEIRES_ARRAYΥ_JQGridLine = '#CNFPARSEIRES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPARSEIRES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFPARSEIRES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFPARSEIRES_ARRAY_POS = inValint;
	CNFPARSEIRES_ARRAY_ID= CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][0];
	//alert('Selected POS' + CNFPARSEIRES_ARRAY_POS + '     id: '+ CNFPARSEIRES_ARRAY_ID);
}







function  CNFPARSEIRES_ARRAY_AddBtn(){
	$('#CNFPARSEIRES_PUP_TopTitle').html('Νέα Εγγραφή');
	
	$('#CNFPARSEIRES_PUP_name').val('');
	$('#CNFPARSEIRES_PUP_ShortName').val('');
	$('#CNFPARSEIRES_PUP_lastnum').val('0');
	$('#CNFPARSEIRES_PUP_Seira').val('ΑΝΕΥ');
	$('#CNFPARSEIRES_PUP_erpcode').val('0');
	
	$('#CNFPARSEIRES_PUP_MydataParoxos').val('0');
	
	CNFPARSEIRES_GROUPS_ARRAY_BuildPOPUPSELECT('-1');
	CNFPARSEIRES_TYPE_ARRAY_BuildPOPUPSELECT('-1');
	
	$('#CNFPARSEIRES_PopUpWindow').show();
	$('#CNFPARSEIRES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARSEIRES_ARRAY_SaveNewRecordToDatabase();  $("#CNFPARSEIRES_PopUpWindow").hide();});
}





function CNFPARSEIRES_ARRAY_SaveNewRecordToDatabase(){
	//CNFPARSEIRES_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPARSEIRES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARSEIRES_PUP_ParGroup').val() );	
	myPostArr[3] = validatefix( $('#CNFPARSEIRES_PUP_ParType').val() );	
	myPostArr[4] = validatefix( $('#CNFPARSEIRES_PUP_ShortName').val() );	
	myPostArr[5] = validatefix( $('#CNFPARSEIRES_PUP_lastnum').val() );	
	myPostArr[6] = validatefix( $('#CNFPARSEIRES_PUP_Seira').val() );	
	myPostArr[7] = validatefix( $('#CNFPARSEIRES_PUP_erpcode').val() );	
	myPostArr[8] = validatefix( $('#CNFPARSEIRES_PUP_MydataParoxos').val() );	

	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"954_10",jDataArr:myPostArr},
        success:function(data){
        	CNFPARSEIRES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 * 
 *                                         0              1                2                    3                                      4                               5              6
  $sql10 = "SELECT  t1.id, t1.`name`, t1.isactive, t1.lastnum, IFNULL(t1.erpcode,'0'), t1.seirastr, t1.shortname ,
                                      7                                          8
                t2.id AS groupId, t2.`name` AS groupName,
                                       9                                     10   
                t3.id AS typeId,  t3.`name` AS typeName   
              FROM parseires t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id LEFT JOIN partypes t3 ON t1.fk_partypes=t3.id  
              WHERE t1.isactive='1' AND t2.isactive='1' AND t3.isactive='1'  ";
*/




function  CNFPARSEIRES_ARRAY_EditBtn(){
	$('#CNFPARSEIRES_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	
	$('#CNFPARSEIRES_PUP_name').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][1]);
	$('#CNFPARSEIRES_PUP_ShortName').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][6]);
	$('#CNFPARSEIRES_PUP_lastnum').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][3]);
	$('#CNFPARSEIRES_PUP_Seira').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][5]);
	$('#CNFPARSEIRES_PUP_erpcode').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][4]);
	
	CNFPARSEIRES_GROUPS_ARRAY_BuildPOPUPSELECT(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][7]);
	CNFPARSEIRES_TYPE_ARRAY_BuildPOPUPSELECT(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][9]);
	
	var MyDataParoxosVal = '0';
	if(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][11]=='1'){MyDataParoxosVal = '1';}
	if(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][12]=='1'){MyDataParoxosVal = '2';}
	$('#CNFPARSEIRES_PUP_MydataParoxos').val(MyDataParoxosVal);

	$('#CNFPARSEIRES_PopUpWindow').show();
	$('#CNFPARSEIRES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARSEIRES_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPARSEIRES_PopUpWindow").hide();});
}


function CNFPARSEIRES_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = CNFPARSEIRES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARSEIRES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARSEIRES_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#CNFPARSEIRES_PUP_Vat').val() );	
	myPostArr[4] = validatefix( $('#CNFPARSEIRES_PUP_MyData').val() );	
	myPostArr[5] = validatefix( $('#CNFPARSEIRES_PUP_lastnum').val() );	
	myPostArr[6] = validatefix( $('#CNFPARSEIRES_PUP_Seira').val() );	
	myPostArr[7] = validatefix( $('#CNFPARSEIRES_PUP_erpcode').val() );	
	myPostArr[8] = validatefix( $('#CNFPARSEIRES_PUP_MydataParoxos').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"954_20",jDataArr:myPostArr},
        success:function(data){
        	CNFPARSEIRES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPARSEIRES_ARRAY_DeleteBtn(){
	$('#CNFPARSEIRES_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFPARSEIRES_PUP_name').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][1]);
	$('#CNFPARSEIRES_PUP_ShortName').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][6]);
	$('#CNFPARSEIRES_PUP_lastnum').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][3]);
	$('#CNFPARSEIRES_PUP_Seira').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][5]);
	$('#CNFPARSEIRES_PUP_erpcode').val(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][4]);
	
	CNFPARSEIRES_GROUPS_ARRAY_BuildPOPUPSELECT(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][7]);
	CNFPARSEIRES_TYPE_ARRAY_BuildPOPUPSELECT(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][9]);
	
	var MyDataParoxosVal = '0';
	if(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][11]=='1'){MyDataParoxosVal = '1';}
	if(CNFPARSEIRES_ARRAY[CNFPARSEIRES_ARRAY_POS][12]=='1'){MyDataParoxosVal = '2';}
	$('#CNFPARSEIRES_PUP_MydataParoxos').val(MyDataParoxosVal);
	
	
	$('#CNFPARSEIRES_PopUpWindow').show();
	$('#CNFPARSEIRES_PUP_OkBtn').unbind("click").click(function(event){ CNFPARSEIRES_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPARSEIRES_PopUpWindow").hide();});
}


function CNFPARSEIRES_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =CNFPARSEIRES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARSEIRES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARSEIRES_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"954_30",jDataArr:myPostArr},
        success:function(data){
        	CNFPARSEIRES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


