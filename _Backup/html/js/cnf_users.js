//Copyright Droggitis IT Systems
var CNFUSERS_ARRAY = new Array();
var CNFUSERS_ARRAY_POS ='-1';
var CNFUSERS_WAITERS_ARRAY = new Array();
var CNFUSERS_PARGROUPS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFUSERS_BtnRefresh').unbind("click").click(function(event) {
		   CNFUSERS_ARRAY_getJSON();
		});

	
	$('#CNFUSERS_BtnAdd').unbind("click").click(function(event) {
		CNFUSERS_ARRAY_AddBtn();
		});
	$('#CNFUSERS_BtnEdit').unbind("click").click(function(event) {
		CNFUSERS_ARRAY_EditBtn();
		});
	$('#CNFUSERS_BtnDelete').unbind("click").click(function(event) {
		CNFUSERS_ARRAY_DeleteBtn();
		});
	
	$('#CNFUSERS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFUSERS_PopUpWindow').hide();
		});
	$('#CNFUSERS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFUSERS_PopUpWindow').hide();
		});	
	
	//CNFUSERS_init();
});


function CNFUSERS_init(){
	  $.when(CNFUSERS_WAITERS_ARRAY_getJSON()).done(function(){
		  $.when(CNFUSERS_PARGROUPS_ARRAY_getJSON()).done(function(){
			  CNFUSERS_ARRAY_getJSON();
		   });  
	   });  
}






function CNFUSERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_00",jDataArr:{}},
        success:function(data){
        	CNFUSERS_ARRAY =[];
        	CNFUSERS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFUSERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //            0             1                    2                 3                     4                      5                               6                                 7                                         8                   9                            10
SELECT   t1.id, t1.`name`, t1.uname , t1.pswd, t1.ulevel, t2.id AS wId,t2.`name` AS wName, t3.id AS pgId, t3.`name` AS pgName, t1.isactive, t1.groupfilter  

*/

function CNFUSERS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFUSERS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Username</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Password</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Σερβιτόρος</div>';
           Div4Html +='<div class="GGridDivTableth" >group Παραστ.</div>'	;   
       	   Div4Html +='<div class="GGridDivTableth" >ItemGroups</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFUSERS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFUSERS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFUSERS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFUSERS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFUSERS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFUSERS_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFUSERS_ARRAY[n][8]).toString()).substr(0, 30) +'</div>';
	               var currItemGroups= ((CNFUSERS_ARRAY[n][10]).toString()).substr(0, 30) ;
	               if(currItemGroups=='%'){currItemGroups='ALL';}
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+currItemGroups +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFUSERS_ARRAY[n][9])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            
	            /* 
	            Div4Html +='<div class="GridDivTabletd" style="text-align:center;" >'+  parseFloat(CNFUSERS_ARRAY[n][2]).toFixed(2) +'</div>';
	            Div4Html +='<div class="GridDivTabletd" style="text-align:center;" >'+  parseFloat(CNFUSERS_ARRAY[n][3]).toFixed(2) +'</div>';

	            var myTempImg ='<IMG SRC="../SensorWeb/img/off30.png"></IMG>';
				if (parseInt(CNFUSERS_ARRAY[n][9])=='1'){myTempImg ='<IMG SRC="../SensorWeb/img/on30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:80px; text-align:center;" >'+ myTempImg +'</div>';
	            
	            myTempImg ='<IMG SRC="../SensorWeb/img/no30.png"></IMG>';
				if (parseInt(CNFUSERS_ARRAY[n][10])=='1'){myTempImg ='<IMG SRC="../SensorWeb/img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:80px; text-align:center;" >'+ myTempImg +'</div>';
				   */
	            
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFUSERS_Content').html(Div4Html);

	
}


function CNFUSERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFUSERS_ARRAYΥ_JQGridLine = '#CNFUSERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFUSERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFUSERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	
	/*
	if($(CNFUSERS_ARRAYΥ_JQGridLine).hasClass( "GridDivTabletrSelected" )){   
		$(CNFUSERS_ARRAYΥ_JQGridLine).removeClass("GridDivTabletrSelected");  
		}else{
			$(CNFUSERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
		}
	*/
	
	
	CNFUSERS_ARRAY_POS = inValint;
	CNFUSERS_ARRAY_ID= CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][0];
	//alert('Selected POS' + CNFUSERS_ARRAY_POS + '     id: '+ CNFUSERS_ARRAY_ID);
}










function CNFUSERS_WAITERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_11",jDataArr:{}},
        success:function(data){
        CNFUSERS_WAITERS_ARRAY =[];
        CNFUSERS_WAITERS_ARRAY = data;
        CNFUSERS_WAITERS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFUSERS_WAITERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFUSERS_PUP_waiter">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFUSERS_WAITERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFUSERS_WAITERS_ARRAY[i][0]+'">'+CNFUSERS_WAITERS_ARRAY[i][1]+'</option>';
		if(CNFUSERS_WAITERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFUSERS_WAITERS_ARRAY[i][0]+'" SELECTED>'+CNFUSERS_WAITERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFUSERS_PUP_waiterBox').innerHTML = myHtml;	

	$( function() {
		$( "#CNFUSERS_PUP_waiter" ).selectmenu();
	  } );
}






function CNFUSERS_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_20",jDataArr:{}},
        success:function(data){
        CNFUSERS_PARGROUPS_ARRAY =[];
        CNFUSERS_PARGROUPS_ARRAY = data;
        CNFUSERS_PARGROUPS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFUSERS_PARGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFUSERS_PUP_pargroup">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFUSERS_PARGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFUSERS_PARGROUPS_ARRAY[i][0]+'">'+CNFUSERS_PARGROUPS_ARRAY[i][1]+'</option>';
		if(CNFUSERS_PARGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFUSERS_PARGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFUSERS_PARGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFUSERS_PUP_pargroupBox').innerHTML = myHtml;	

	$( function() {
		$( "#CNFUSERS_PUP_pargroup" ).selectmenu();
	  } );
}














function  CNFUSERS_ARRAY_AddBtn(){
	$('#CNFUSERS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFUSERS_PUP_name').val('');
	$('#CNFUSERS_PUP_uname').val('');
	$('#CNFUSERS_PUP_pswd').val('');
	$('#CNFUSERS_PUP_level').val('');
	CNFUSERS_WAITERS_ARRAY_BuildSELECT('-1');
	CNFUSERS_PARGROUPS_ARRAY_BuildSELECT('-1');
	$('#CNFUSERS_PopUpWindow').show();
	$('#CNFUSERS_PUP_OkBtn').unbind("click").click(function(event){ CNFUSERS_ARRAY_SaveNewRecordToDatabase();  $("#CNFUSERS_PopUpWindow").hide();});
}





function CNFUSERS_ARRAY_SaveNewRecordToDatabase(){
	//CNFUSERS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFUSERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFUSERS_PUP_uname').val() );	
	myPostArr[3] = validatefix( $('#CNFUSERS_PUP_pswd').val() );
	myPostArr[4] = validatefixNum( $('#CNFUSERS_PUP_level').val() );
	myPostArr[5] = validatefixNum( $('#CNFUSERS_PUP_waiter').val() );	
	myPostArr[6] = validatefixNum( $('#CNFUSERS_PUP_pargroup').val() );		
    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"902_10",jDataArr:myPostArr},
        success:function(data){
        	CNFUSERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


/*
 *     //              0    1     2    3       4   5     6    7   8         9         10
              S ELECT id,`name`,uname,pswd,ulevel, wId,wName,pgId, pgName, isactive, groupfilter FROM view_users ORDER BY `id` 

*/



function  CNFUSERS_ARRAY_EditBtn(){
	$('#CNFUSERS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFUSERS_PUP_name').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][1]);
	$('#CNFUSERS_PUP_uname').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][2]);
	$('#CNFUSERS_PUP_pswd').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][3]);
	$('#CNFUSERS_PUP_level').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][4]);
	CNFUSERS_WAITERS_ARRAY_BuildSELECT(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][5]);
	CNFUSERS_PARGROUPS_ARRAY_BuildSELECT(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][7]);
	$('#CNFUSERS_PopUpWindow').show();
	$('#CNFUSERS_PUP_OkBtn').unbind("click").click(function(event){ CNFUSERS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFUSERS_PopUpWindow").hide();});
}


function CNFUSERS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFUSERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFUSERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFUSERS_PUP_uname').val() );	
	myPostArr[3] = validatefix( $('#CNFUSERS_PUP_pswd').val() );
	myPostArr[4] = validatefixNum( $('#CNFUSERS_PUP_level').val() );
	myPostArr[5] = validatefixNum( $('#CNFUSERS_PUP_waiter').val() );	
	myPostArr[6] = validatefixNum( $('#CNFUSERS_PUP_pargroup').val() );		
    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"902_20",jDataArr:myPostArr},
        success:function(data){
        	CNFUSERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFUSERS_ARRAY_DeleteBtn(){
	$('#CNFUSERS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFUSERS_PUP_name').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][1]);
	$('#CNFUSERS_PUP_uname').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][2]);
	$('#CNFUSERS_PUP_pswd').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][3]);
	$('#CNFUSERS_PUP_level').val(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][4]);
	CNFUSERS_WAITERS_ARRAY_BuildSELECT(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][5]);
	CNFUSERS_PARGROUPS_ARRAY_BuildSELECT(CNFUSERS_ARRAY[CNFUSERS_ARRAY_POS][7]);
	$('#CNFUSERS_PopUpWindow').show();
	$('#CNFUSERS_PUP_OkBtn').unbind("click").click(function(event){ CNFUSERS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFUSERS_PopUpWindow").hide();});
}


function CNFUSERS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFUSERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFUSERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFUSERS_PUP_uname').val() );	
	myPostArr[3] = validatefix( $('#CNFUSERS_PUP_pswd').val() );
	myPostArr[4] = validatefixNum( $('#CNFUSERS_PUP_level').val() );
	myPostArr[5] = validatefixNum( $('#CNFUSERS_PUP_waiter').val() );	
	myPostArr[6] = validatefixNum( $('#CNFUSERS_PUP_pargroup').val() );	
    //	myPostArr[1] = convertHumanToMySqlDateTime( validatefix( $('#KIN_KINISEIS_PUP_Date').val() )   );	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"902_30",jDataArr:myPostArr},
        success:function(data){
        	CNFUSERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


