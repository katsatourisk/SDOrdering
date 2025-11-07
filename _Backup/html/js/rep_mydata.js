//Copyright Droggitis IT Systems
var REPMYDATA_ARRAY = [];
var REPMYDATA_ARRAY_POS ='-1';



var REPMYDATA_DETAIL_ARRAY = [];






$(document).ready(function(){
	//alert('YO!');
	

	var REPMYDATA_currHumanDate = getCurrentLocalHumanDate();
	var REPMYDATA_BeginOfMonthHumanDate =  getLocalHumanDate_BeginOfMonth();
	$('#REPMYDATA_DateAsked').val(REPMYDATA_BeginOfMonthHumanDate);
	$('#REPMYDATA_DateTo').val(REPMYDATA_currHumanDate);
	
	
	
	
	$('#REPMYDATA_BtnRefresh').unbind("click").click(function(event) {
		   REPMYDATA_ARRAY_getJSON();
		});

	
	
	$('#REPMYDATA_BtnEdit').unbind("click").click(function(event) {
		REPMYDATA_DETAIL_ARRAY_getJSON();
		});
	
	
	
	
	
	
	
	/*
	
	$('#REPMYDATA_BtnAdd').unbind("click").click(function(event) {
		REPMYDATA_ARRAY_AddBtn();
		});
	
	
	$('#REPMYDATA_BtnAddMany').unbind("click").click(function(event) {
		REPMYDATA_ARRAY_AddBtn();
		});
	
	$('#REPMYDATA_BtnEdit').unbind("click").click(function(event) {
		REPMYDATA_ARRAY_EditBtn();
		});
	$('#REPMYDATA_BtnDelete').unbind("click").click(function(event) {
		REPMYDATA_ARRAY_DeleteBtn();
		});
	*/
	
	
	
	
	$('#REPMYDATA_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#REPMYDATA_PopUpWindow').hide();
		});
	$('#REPMYDATA_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#REPMYDATA_PopUpWindow').hide();
		});	
	
	
	$("#REPMYDATA_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPMYDATA_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

});



function REPMYDATA_init(){
	  REPMYDATA_ARRAY_getJSON();
}



//********************************************************************************


function REPMYDATA_DETAIL_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = REPMYDATA_ARRAY_ID;
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"480_10",jDataArr:myPostArr},
        success:function(data){
        	REPMYDATA_DETAIL_ARRAY =[];
        	REPMYDATA_DETAIL_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPMYDATA_DETAIL_ARRAY_BuildPopUp();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function REPMYDATA_DETAIL_ARRAY_BuildPopUp(){
	
	document.getElementById('REPMYDATA_PUP_PopUpWindowDataContents').innerHTML = '';
	
	var currHTML =  '<table>';
	currHTML += '<tr>';
	for (var i=0; i< REPMYDATA_DETAIL_ARRAY[0].length; i++){
		currHTML += '<td>';
		currHTML +=REPMYDATA_DETAIL_ARRAY[0][i];
		currHTML += '</td>';		
	}
	
	currHTML += '</tr>';
	currHTML += '</table>';
	
	currHTML =  '<table>';
	for (var x=0; x< REPMYDATA_DETAIL_ARRAY[1].length; x++){
		currHTML += '<tr>';
		for (var y=0; y< REPMYDATA_DETAIL_ARRAY[1][x].length; y++){
			currHTML += '<td>';
			currHTML +=REPMYDATA_DETAIL_ARRAY[1][x][y];
			currHTML += '</td>';		
		}
		
		currHTML += '</tr>';
	}
	currHTML += '</table>';
	
	document.getElementById('REPMYDATA_PUP_PopUpWindowDataContents').innerHTML = currHTML;
	$('#REPMYDATA_PopUpWindow').show();
	
}
















//*********************************************************************************



function REPMYDATA_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#REPMYDATA_Status').val();
	myPostArr[2] = convertHumanToMySqlDate( $('#REPMYDATA_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPMYDATA_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"480_00",jDataArr:myPostArr},
        success:function(data){
        	REPMYDATA_ARRAY =[];
        	REPMYDATA_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPMYDATA_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
                                              0            1               2                             3                                  4            5                              6                           7                                  8                                                         9
     $sql10 = "SELECT t1.id, t1.dttm, t1.shortname, t1.cust_name, t1.cust_afm, t1.mydatatype, t1.mydataok, t1.mydatamark, t1.mydatarelativemark, IFNULL(t1.mydataremarks,'-'),
                                                                                                                                                      10 
              (SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id) AS parSum   
              FROM  parastatika t1 
              WHERE  t1.mydata=1  AND t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm' ";
 */

function REPMYDATA_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="REPMYDATA_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημνία-Ώρα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Αριθμός</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πελάτης</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Αξία</div>';  
	       Div4Html +='<div class="GGridDivTableth" >ΑΦΜ</div>';
	       Div4Html +='<div class="GGridDivTableth" >MyData code</div>';  
	       Div4Html +='<div class="GGridDivTableth" >ΜΑΡΚ</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Παρατηρήσεις</div>';  
	       
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">ΟΚ</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<REPMYDATA_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="REPMYDATA_ARRAY_SetSelectedGridPos('+n+');">';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPMYDATA_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][2]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][10]).toString()).substr(0, 15) +'</div>';
	            
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][4]).toString()).substr(0, 14) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][5]).toString()).substr(0, 6) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][7]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPMYDATA_ARRAY[n][9]).toString()).substr(0, 30) +'</div>';
	            
	            
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(REPMYDATA_ARRAY[n][3])=='6'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#REPMYDATA_Content').html(Div4Html);

	
}


function REPMYDATA_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPMYDATA_ARRAYΥ_JQGridLine = '#REPMYDATA_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPMYDATA_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPMYDATA_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPMYDATA_ARRAY_POS = inValint;
	REPMYDATA_ARRAY_ID= REPMYDATA_ARRAY[REPMYDATA_ARRAY_POS][0];
	//alert('Selected POS' + REPMYDATA_ARRAY_POS + '     id: '+ REPMYDATA_ARRAY_ID);
}





