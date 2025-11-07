//Copyright Droggitis IT Systems


var SLWCALLS_ARRAY =[];
var SLWCALLS_ARRAY_POS ='-1';

var SLWCALLS_status_ARRAY = [];

$(document).ready(function(){
	
	var SLWCALLS_currHumanDate = getCurrentLocalHumanDate();
	$('#SLWCALLS_DateAsked').val(SLWCALLS_currHumanDate);
	
	
	$('#SLWCALLS_BtnRefresh').unbind("click").click(function(event) {
		  SLWCALLS_ARRAY_getJSON();
		});

	$('#SLWCALLS_BtnEdit').unbind("click").click(function(event) {
				SLWCALLS_BtnEdit();
		});

	$("#SLWCALLS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

});




function SLWCALLS_Init(){
	
	  $.when(SLWCALLS_status_ARRAY_getJSON()).done(function(){
			  SLWCALLS_ARRAY_getJSON();
	   });  
	 
}





function SLWCALLS_ARRAY_getJSON(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SLWCALLS_status').val();
	myPostArr[2] =    convertHumanToMySqlDate( $('#SLWCALLS_DateAsked').val() );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"140_00",jDataArr:myPostArr},
        success:function(data){
        	SLWCALLS_ARRAY =[];
        
        		SLWCALLS_ARRAY = data;
        		SLWCALLS_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



/*
 *                                          0           1             2                        3                    4             
 *  $sql10 = "SELECT t1.id,t1.dttm, t1.msg, t1.isdelivered, t1.deliverydttm,
 *                                         5                                              6
                        t2.id AS wcpostId, t2.`name` AS wcpostName, 
                                         7                                     8
                        t3.id AS wId, t3.`name` AS wname,
                                            9                                              10  
                        t4.id AS statusId, t4.`name` AS statusName       
              FROM wcalls t1 LEFT JOIN wcallposts t2 ON t1.fk_wcallposts=t2.id LEFT JOIN waiters t3 ON t1.fk_waiters=t3.id   
                LEFT JOIN wcallstatus t4 ON t1.fk_wcalstatus=t4.id   
              WHERE DATE(t1.dttm) = '$DateAsked'  AND fk_tables=1 ";
    if($statusAsked!="%"){ $sql10 .= " AND t4.id='$statusAsked'"; }
    $sql10 .= " ORDER BY t1.dttm DESC";
    
 */




function SLWCALLS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SLWCALLS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ώρα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Από</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Σερβιτόρος</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Μήνυμα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Status</div>'; ;
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Παραδοση</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Ώρα Παραδ</div>'; ;
	      // Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<SLWCALLS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SLWCALLS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][1]).toString()).substr(11, 5) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][8]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][10]).toString()).substr(0, 30) +'</div>';
	            
	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(SLWCALLS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            
				 Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][4]).toString()).substr(11, 5) +'</div>';
				 
				 
				 /*
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][4]).toString()).substr(10, 5) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLWCALLS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            */
	            
	            /*
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(SLWCALLS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	       	       */
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SLWCALLS_Content').html(Div4Html);

	
}


function SLWCALLS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var SLWCALLS_ARRAYΥ_JQGridLine = '#SLWCALLS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#SLWCALLS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(SLWCALLS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	SLWCALLS_ARRAY_POS = inValint;
	SLWCALLS_ARRAY_ID= SLWCALLS_ARRAY[SLWCALLS_ARRAY_POS][0];
	//alert('Selected POS' + SLWCALLS_ARRAY_POS + '     id: '+ SLWCALLS_ARRAY_ID);
}








function SLWCALLS_status_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"140_10",jDataArr:{}},
        success:function(data){
        SLWCALLS_status_ARRAY =[];
        SLWCALLS_status_ARRAY = data;
        SLWCALLS_status_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SLWCALLS_status_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLWCALLS_status">';
	myHtml +='<option value="%">Any Status </option>';
	for (var i=0; i< SLWCALLS_status_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLWCALLS_status_ARRAY[i][0]+'">'+SLWCALLS_status_ARRAY[i][1]+'</option>';
		if(SLWCALLS_status_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLWCALLS_status_ARRAY[i][0]+'" SELECTED>'+SLWCALLS_status_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLWCALLS_statusBox').innerHTML = myHtml;	
}





