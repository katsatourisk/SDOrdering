//Copyright Droggitis IT Systems
var REPSTATCUSTS_ARRAY = new Array();


/*
REPSTATCUSTS_ARRAY =[]

REPSTATCUSTS_ARRAY[n] =[]
REPSTATCUSTS_ARRAY[n][0] =[]    //TITLE
REPSTATCUSTS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPSTATCUSTS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPSTATCUSTS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPSTATCUSTS_DateAsked').val(REPSTATCUSTS_currHumanDate);
	$('#REPSTATCUSTS_DateTo').val(REPSTATCUSTS_currHumanDate);
	
	
	$('#REPSTATCUSTS_BtnRefresh').unbind("click").click(function(event) {
		   REPSTATCUSTS_ARRAY_getJSON();
		});

	
	$('#REPSTATCUSTS_BtnDownload').unbind("click").click(function(event) {
		REPSTATCUSTS_CreateCSVExportFile();
		});

	
	
	$('#REPSTATCUSTS_BtnPrint').unbind("click").click(function(event) {
		REPSTATCUSTS_PrintToPOSPrinter();
	});
	
	
	//$("#REPSTATCUSTS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPSTATCUSTS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSTATCUSTS_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPSTATCUSTS_init();
});


function REPSTATCUSTS_init(){
	REPSTATCUSTS_ARRAY_getJSON();
}






function REPSTATCUSTS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSTATCUSTS_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSTATCUSTS_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"442_00",jDataArr:myPostArr},
        success:function(data){
        	REPSTATCUSTS_ARRAY =[];
        	REPSTATCUSTS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSTATCUSTS_ARRAY_BuildGrid();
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

function REPSTATCUSTS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPSTATCUSTS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPSTATCUSTS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPSTATCUSTS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATCUSTS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATCUSTS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATCUSTS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPSTATCUSTS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATCUSTS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATCUSTS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPSTATCUSTS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPSTATCUSTS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPSTATCUSTS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATCUSTS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATCUSTS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPSTATCUSTS_Content').html(Div4Html);
	
	
}


function REPSTATCUSTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSTATCUSTS_ARRAYΥ_JQGridLine = '#REPSTATCUSTS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSTATCUSTS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSTATCUSTS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSTATCUSTS_ARRAY_POS = inValint;
	REPSTATCUSTS_ARRAY_ID= REPSTATCUSTS_ARRAY[REPSTATCUSTS_ARRAY_POS][0];
	//alert('Selected POS' + REPSTATCUSTS_ARRAY_POS + '     id: '+ REPSTATCUSTS_ARRAY_ID);
}






function REPSTATCUSTS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPSTATCUSTS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPSTATCUSTS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATCUSTS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATCUSTS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATCUSTS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPSTATCUSTS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATCUSTS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPSTATCUSTS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATCUSTS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATCUSTS_ARRAY[n][3][c] + "\t";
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





function REPSTATCUSTS_PrintToPOSPrinter(){
	
	/*
	//REPSTATCUSTS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPSTATCUSTS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"442_10",jDataArr:myPostArr},
        success:function(data){
        	//REPSTATCUSTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
    
    */
	
}



