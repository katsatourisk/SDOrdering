//Copyright Droggitis IT Systems
var CUSTBAL_ARRAY = new Array();
var CUSTBAL_ARRAY_POS ='-1';




$(document).ready(function(){
	
	//alert('YO!');
	
	var CUSTBAL_currHumanDate = getCurrentLocalHumanDate();
	var CUSTBAL_currHumanDateTime = getCurrentLocalHumanDateTime();
	$('#CUSTBAL_DateAsked').val(CUSTBAL_currHumanDate+" 00:00");
	$('#CUSTBAL_DateTo').val(CUSTBAL_currHumanDate+" 23:59");
	
	
	$('#CUSTBAL_BtnRefresh').unbind("click").click(function(event) {
		   CUSTBAL_ARRAY_getJSON();
		});

	

	
	$('#CUSTBAL_BtnDownload').unbind("click").click(function(event) {
		CUSTBAL_CreateCSVExportFile();
		});
	

	$("#CUSTBAL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#CUSTBAL_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

		
	//CUSTBAL_init();
});



function CUSTBAL_init(){
	 CUSTBAL_ARRAY_getJSON();
     
}







function CUSTBAL_ARRAY_getJSON(){
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CUSTBAL_Param').val();
	myPostArr[2] = convertHumanToMySqlDateTime( $('#CUSTBAL_DateAsked').val()+':00' );
	myPostArr[3] = convertHumanToMySqlDateTime( $('#CUSTBAL_DateTo').val()+':00' );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"330_00",jDataArr:myPostArr},
        success:function(data){
        	CUSTBAL_ARRAY =[];
        	CUSTBAL_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CUSTBAL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 
 */

function CUSTBAL_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CUSTBAL_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >id</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πελάτης</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προηγ.Χρέωση</div>';
	       Div4Html +='<div class="GGridDivTableth" >Προηγ.Πίστ.</div>';
	       Div4Html +='<div class="GGridDivTableth" >Χρέωση Περ.</div>';
	       Div4Html +='<div class="GGridDivTableth" >Πίστωση Περ.</div>';
	       Div4Html +='<div class="GGridDivTableth" >Υπόλοιπο Περ.</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Νέο Υπόλοιπο</div>';  



	       
	       //Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CUSTBAL_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CUSTBAL_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][0]).toString()) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][1]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][2]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][3]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][4]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][5]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][6]).toString()) +'</div>';

	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTBAL_ARRAY[n][7]).toString()) +'</div>';

           
	
	            	/*
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CUSTBAL_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CUSTBAL_Content').html(Div4Html);

	
}


function CUSTBAL_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CUSTBAL_ARRAYΥ_JQGridLine = '#CUSTBAL_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CUSTBAL_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CUSTBAL_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CUSTBAL_ARRAY_POS = inValint;
	CUSTBAL_ARRAY_ID= CUSTBAL_ARRAY[CUSTBAL_ARRAY_POS][0];
	//alert('Selected POS' + CUSTBAL_ARRAY_POS + '     id: '+ CUSTBAL_ARRAY_ID);
}



















/*

//                  0       1           2          3         4              5                6
//           7                       8
//          9                 10                    11

$resultArr = array();
$sql10 = "SELECT t1.id,t1.dttm, t1.aitiologia,t1.ammount,t1.remarks,t1.fk_parastatika,t1.fk_paytypes,
            t2.id as custId, t2.`name` AS custName,
            t3.id AS ktId, t3.`name` as ktName, t3.multfactor AS ktFactor 
          FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id LEFT JOIN cust_kintypes t3 ON t1.fk_cust_kintypes=t3.id 
          WHERE dttm>='$askedFromDate' AND dttm  <='$askedToDate' AND t2.id LIKE '$CustFLT' 
            AND t2.isactive=1 AND t3.isactive=1 
          ORDER BY t1.dttm,t1.id";
*/



function CUSTBAL_CreateCSVExportFile(){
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
    
	var repBlocksLength =  CUSTBAL_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var CurrBlockNumOfColumns = (CUSTBAL_ARRAY[n]).length;
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += CUSTBAL_ARRAY[n][c] + "\t";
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




