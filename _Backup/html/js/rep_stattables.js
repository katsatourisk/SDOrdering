//Copyright Droggitis IT Systems
var REPSTATTBLS_ARRAY = new Array();


/*
REPSTATTBLS_ARRAY =[]

REPSTATTBLS_ARRAY[n] =[]
REPSTATTBLS_ARRAY[n][0] =[]    //TITLE
REPSTATTBLS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPSTATTBLS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPSTATTBLS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPSTATTBLS_DateAsked').val(REPSTATTBLS_currHumanDate);
	$('#REPSTATTBLS_DateTo').val(REPSTATTBLS_currHumanDate);
	
	
	$('#REPSTATTBLS_BtnRefresh').unbind("click").click(function(event) {
		   REPSTATTBLS_ARRAY_getJSON();
		});

	
	$('#REPSTATTBLS_BtnDownload').unbind("click").click(function(event) {
		REPSTATTBLS_CreateCSVExportFile();
		});

	
	
	$('#REPSTATTBLS_BtnPrint').unbind("click").click(function(event) {
		REPSTATTBLS_PrintToPOSPrinter();
	});
	
	
	//$("#REPSTATTBLS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPSTATTBLS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSTATTBLS_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPSTATTBLS_init();
});


function REPSTATTBLS_init(){
	REPSTATTBLS_ARRAY_getJSON();
}






function REPSTATTBLS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSTATTBLS_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSTATTBLS_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"444_00",jDataArr:myPostArr},
        success:function(data){
        	REPSTATTBLS_ARRAY =[];
        	REPSTATTBLS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSTATTBLS_ARRAY_BuildGrid();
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

function REPSTATTBLS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPSTATTBLS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPSTATTBLS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPSTATTBLS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATTBLS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATTBLS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATTBLS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPSTATTBLS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATTBLS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATTBLS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPSTATTBLS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPSTATTBLS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPSTATTBLS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATTBLS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATTBLS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPSTATTBLS_Content').html(Div4Html);
	
	
}


function REPSTATTBLS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSTATTBLS_ARRAYΥ_JQGridLine = '#REPSTATTBLS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSTATTBLS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSTATTBLS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSTATTBLS_ARRAY_POS = inValint;
	REPSTATTBLS_ARRAY_ID= REPSTATTBLS_ARRAY[REPSTATTBLS_ARRAY_POS][0];
	//alert('Selected POS' + REPSTATTBLS_ARRAY_POS + '     id: '+ REPSTATTBLS_ARRAY_ID);
}






function REPSTATTBLS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPSTATTBLS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPSTATTBLS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATTBLS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATTBLS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATTBLS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPSTATTBLS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATTBLS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPSTATTBLS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATTBLS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATTBLS_ARRAY[n][3][c] + "\t";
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





function REPSTATTBLS_PrintToPOSPrinter(){
	
	/*
	//REPSTATTBLS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPSTATTBLS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"442_10",jDataArr:myPostArr},
        success:function(data){
        	//REPSTATTBLS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
    
    */
	
}



