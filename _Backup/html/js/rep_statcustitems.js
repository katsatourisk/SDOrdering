//Copyright Droggitis IT Systems
var REPSTATITCUST_ARRAY =[];
var REPSTATITCUST_CUSRTOMERS_ARRAY =[];

/*
REPSTATITCUST_ARRAY =[]

REPSTATITCUST_ARRAY[n] =[]
REPSTATITCUST_ARRAY[n][0] =[]    //TITLE
REPSTATITCUST_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPSTATITCUST_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPSTATITCUST_currHumanDate = getCurrentLocalHumanDate();
	$('#REPSTATITCUST_DateAsked').val(REPSTATITCUST_currHumanDate);
	$('#REPSTATITCUST_DateTo').val(REPSTATITCUST_currHumanDate);
	
	
	$('#REPSTATITCUST_BtnRefresh').unbind("click").click(function(event) {
		   REPSTATITCUST_ARRAY_getJSON();
		});

	
	$('#REPSTATITCUST_BtnDownload').unbind("click").click(function(event) {
		REPSTATITCUST_CreateCSVExportFile();
		});

	
	
	$('#REPSTATITCUST_BtnPrint').unbind("click").click(function(event) {
		REPSTATITCUST_PrintToPOSPrinter();
	});
	
	
	//$("#REPSTATITCUST_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPSTATITCUST_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSTATITCUST_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPSTATITCUST_init();
});


function REPSTATITCUST_init(){
	REPSTATITCUST_CUSRTOMERS_ARRAY_getJSON();
}




function REPSTATITCUST_CUSRTOMERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"448_10",jDataArr:{}},
        success:function(data){
        REPSTATITCUST_CUSRTOMERS_ARRAY =[];
        REPSTATITCUST_CUSRTOMERS_ARRAY = data;
        REPSTATITCUST_CUSRTOMERS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPSTATITCUST_CUSRTOMERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REPSTATITCUST_customers">';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< REPSTATITCUST_CUSRTOMERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPSTATITCUST_CUSRTOMERS_ARRAY[i][0]+'">'+REPSTATITCUST_CUSRTOMERS_ARRAY[i][1]+'</option>';
		if(REPSTATITCUST_CUSRTOMERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REPSTATITCUST_CUSRTOMERS_ARRAY[i][0]+'" SELECTED>'+REPSTATITCUST_CUSRTOMERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPSTATITCUST_customersBox').innerHTML = myHtml;	
	//$( "#REPSTATITCUST_customers" ).selectmenu();
}








function REPSTATITCUST_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSTATITCUST_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSTATITCUST_DateTo').val() );
	myPostArr[4] =  $('#REPSTATITCUST_customers').val()
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"448_00",jDataArr:myPostArr},
        success:function(data){
        	REPSTATITCUST_ARRAY =[];
        	REPSTATITCUST_ARRAY = data;
        	REPSTATITCUST_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //              0    1     2    3       4   5     6    7   8         9         10
        $sql10="SELECT id,`name`,ip,address,isactive FROM printers WHERE id>1 ORDER BY `id`;";

*/

function REPSTATITCUST_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPSTATITCUST_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPSTATITCUST_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPSTATITCUST_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITCUST_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITCUST_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITCUST_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPSTATITCUST_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITCUST_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITCUST_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPSTATITCUST_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPSTATITCUST_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPSTATITCUST_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITCUST_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITCUST_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPSTATITCUST_Content').html(Div4Html);
	
	
}


function REPSTATITCUST_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSTATITCUST_ARRAYΥ_JQGridLine = '#REPSTATITCUST_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSTATITCUST_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSTATITCUST_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSTATITCUST_ARRAY_POS = inValint;
	REPSTATITCUST_ARRAY_ID= REPSTATITCUST_ARRAY[REPSTATITCUST_ARRAY_POS][0];
	//alert('Selected POS' + REPSTATITCUST_ARRAY_POS + '     id: '+ REPSTATITCUST_ARRAY_ID);
}






function REPSTATITCUST_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPSTATITCUST_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPSTATITCUST_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITCUST_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITCUST_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITCUST_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPSTATITCUST_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITCUST_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPSTATITCUST_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITCUST_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITCUST_ARRAY[n][3][c] + "\t";
			}
			csv +="\r\n";
		}
		
		
		csv +="\r\n";
	}
	
	csv +="\r\n";
    
	//alert(csv);
        
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSystemGen3Data.csv");
	document.body.appendChild(link);
    link.click(); 
    
}





function REPSTATITCUST_PrintToPOSPrinter(){
	/*
	//REPSTATITCUST_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPSTATITCUST_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPSTATITCUST_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
	    
    });
    
    */
	
}



