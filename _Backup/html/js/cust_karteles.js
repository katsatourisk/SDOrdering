//Copyright Droggitis IT Systems
var CUSTKRTL_ARRAY = new Array();
var CUSTKRTL_ARRAY_POS ='-1';



$(document).ready(function(){
	
	//alert('YO!');
	
	var CUSTKRTL_currHumanDate = getCurrentLocalHumanDate();
	var CUSTKRTL_currHumanDateTime = getCurrentLocalHumanDateTime();
	$('#CUSTKRTL_DateAsked').val(CUSTKRTL_currHumanDate+" 00:00");
	$('#CUSTKRTL_DateTo').val(CUSTKRTL_currHumanDate+" 23:59");
	
	
	$('#CUSTKRTL_BtnRefresh').unbind("click").click(function(event) {
		   CUSTKRTL_ARRAY_getJSON();
		});


	
	
	$('#CUSTKRTL_BtnDownload').unbind("click").click(function(event) {
		CUSTKRTL_CreateCSVExportFile();
		});

	
	
	$('#CUSTKRTL_BtnPrint').unbind("click").click(function(event) {
		   CUSTKRTL_PrintToPOSprinter();
		});
	
	
	
	
	$('#CUSTKRTL_BtnSearch').unbind("click").click(function(event) {
		var CUSTKRTL_custFLT = validatefix(  $('#CUSTKRTL_CustFilter').val()  );
		if(CUSTKRTL_custFLT==''){
			var myHtml = '<SELECT id="CUSTKRTL_Customers">';
			myHtml +='<option value="%">ΟΛΟΙ ΟΙ ΠΕΛΑΤΕΣ</option>';
			myHtml+='</SELECT>';
			document.getElementById('CUSTKRTL_CustomersBox').innerHTML = myHtml;	
		}else{
		    CUSTKRTL_CUST_ARRAY_getJSON();
		}
		});

	
	$('#CUSTKRTL_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CUSTKRTL_PopUpWindow').hide();
		});
	$('#CUSTKRTL_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CUSTKRTL_PopUpWindow').hide();
		});	
		
	//$("#CUSTKRTL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#CUSTKRTL_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

	$("#CUSTKRTL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CUSTKRTL_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
		
	//CUSTKRTL_init();
});



function CUSTKRTL_init(){
	 CUSTKRTL_ARRAY_getJSON();   
}







function CUSTKRTL_ARRAY_getJSON(){
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CUSTKRTL_Customers').val();
	myPostArr[2] = convertHumanToMySqlDateTime( $('#CUSTKRTL_DateAsked').val()+':00' );
	myPostArr[3] = convertHumanToMySqlDateTime( $('#CUSTKRTL_DateTo').val()+':00' );
	
	
	if($('#CUSTKRTL_Customers').val() != '-1'){	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"340_00",jDataArr:myPostArr},
        success:function(data){
        	CUSTKRTL_ARRAY =[];
        	CUSTKRTL_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CUSTKRTL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	}//end if
}

/*                   0           1       2             3           4 
   
    $sql20 = "SELECT t1.id, t1.dttm,t2.`name`,t1.aitiologia, t1.ammount*t2.multfactor 
               FROM  cust_kiniseis t1 LEFT JOIN cut_kintypes t2 ON t1.fk_cust_kintypes=t2.id 
               WHERE t1.fk_customers='$currCustId' AND t1.dttm>='$askedFromDate' AND t1.dttm<='$askedToDate'  
               ORDER BY dttm;";
 */

function CUSTKRTL_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CUSTKRTL_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημερομηνία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κίνηση</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Αιτιολογία</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Ποσό</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Υπόλοιπο</div>';  



	       
	       //Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CUSTKRTL_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CUSTKRTL_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((CUSTKRTL_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKRTL_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKRTL_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKRTL_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTKRTL_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';

	            	/*
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CUSTKRTL_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CUSTKRTL_Content').html(Div4Html);

	
}


function CUSTKRTL_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CUSTKRTL_ARRAYΥ_JQGridLine = '#CUSTKRTL_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CUSTKRTL_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CUSTKRTL_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CUSTKRTL_ARRAY_POS = inValint;
	CUSTKRTL_ARRAY_ID= CUSTKRTL_ARRAY[CUSTKRTL_ARRAY_POS][0];
	//alert('Selected POS' + CUSTKRTL_ARRAY_POS + '     id: '+ CUSTKRTL_ARRAY_ID);
}





//================================================================
//CUSTKRTL_CUST_ARRAY


function CUSTKRTL_CUST_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix(  $('#CUSTKRTL_CustFilter').val()  );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"320_20",jDataArr:myPostArr},
        success:function(data){
        CUSTKRTL_CUST_ARRAY =[];
        CUSTKRTL_CUST_ARRAY = data;
        CUSTKRTL_CUST_ARRAY_BuildSELECT('-1');
        //CUSTKRTL_CUST_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function CUSTKRTL_CUST_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CUSTKRTL_Customers">';
	//myHtml +='<option value="%">ΟΛΟΙ ΟΙ ΠΕΛΑΤΕΣ</option>';
	for (var i=0; i< CUSTKRTL_CUST_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTKRTL_CUST_ARRAY[i][0]+'">'+CUSTKRTL_CUST_ARRAY[i][2]+'</option>';
		if(CUSTKRTL_CUST_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTKRTL_CUST_ARRAY[i][0]+'" SELECTED>'+CUSTKRTL_CUST_ARRAY[i][2]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTKRTL_CustomersBox').innerHTML = myHtml;	
	//$( "#CUSTKRTL_Customers" ).selectmenu();
}




function CUSTKRTL_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 /*
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    csv += '' + "\t";
    */
    
	var repBlocksLength =  CUSTKRTL_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var CurrBlockNumOfColumns = (CUSTKRTL_ARRAY[n]).length;
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += CUSTKRTL_ARRAY[n][c] + "\t";
			}
		csv +="\r\n";			
		
	}

	csv +="\r\n";		
	
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSystemGenCustData.csv");
	document.body.appendChild(link);
    link.click(); 
    
}








function CUSTKRTL_PrintToPOSprinter(){
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CUSTKRTL_Customers').val();
	myPostArr[2] = convertHumanToMySqlDateTime( $('#CUSTKRTL_DateAsked').val()+':00' );
	myPostArr[3] = convertHumanToMySqlDateTime( $('#CUSTKRTL_DateTo').val()+':00' );
	
	
	if($('#CUSTKRTL_Customers').val() != '-1'){	
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"340_10",jDataArr:myPostArr},
        success:function(data){
        	//DO SOMETHING
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	}//end if
	
	
	
}


