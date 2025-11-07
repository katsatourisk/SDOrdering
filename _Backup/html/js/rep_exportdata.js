//Copyright Droggitis IT Systems
var REPEXPRTDATA_ARRAY = new Array();


/*
REPEXPRTDATA_ARRAY =[]

REPEXPRTDATA_ARRAY[n] =[]
REPEXPRTDATA_ARRAY[n][0] =[]    //TITLE
REPEXPRTDATA_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPEXPRTDATA_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPEXPRTDATA_currHumanDate = getCurrentLocalHumanDate();
	$('#REPEXPRTDATA_DateAsked').val(REPEXPRTDATA_currHumanDate);
	//$('#REPEXPRTDATA_DateTo').val(REPEXPRTDATA_currHumanDate);
	
	
	$('#REPEXPRTDATA_BtnRefresh').unbind("click").click(function(event) {
		   REPEXPRTDATA_ARRAY_getJSON();
		});

	
	$('#REPEXPRTDATA_BtnDownload').unbind("click").click(function(event) {
		REPEXPRTDATA_CreateCSVExportFile();
		});

	
	
	$('#REPEXPRTDATA_BtnPrint').unbind("click").click(function(event) {
		REPEXPRTDATA_PrintToPOSPrinter();
	});
	
	
	//$("#REPEXPRTDATA_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPEXPRTDATA_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#REPEXPRTDATA_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPEXPRTDATA_init();
});


function REPEXPRTDATA_init(){
	REPEXPRTDATA_ARRAY_getJSON();
}






function REPEXPRTDATA_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPEXPRTDATA_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPEXPRTDATA_DateAsked').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"430_00",jDataArr:myPostArr},
        success:function(data){
        	REPEXPRTDATA_ARRAY =[];
        	REPEXPRTDATA_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPEXPRTDATA_ARRAY_BuildGrid();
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

function REPEXPRTDATA_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPEXPRTDATA_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPEXPRTDATA_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPEXPRTDATA_ARRAY[n][0][0];
		var currBlockTitlePrType = REPEXPRTDATA_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPEXPRTDATA_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPEXPRTDATA_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPEXPRTDATA_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPEXPRTDATA_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPEXPRTDATA_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPEXPRTDATA_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPEXPRTDATA_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPEXPRTDATA_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPEXPRTDATA_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPEXPRTDATA_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPEXPRTDATA_Content').html(Div4Html);
	
	
}


function REPEXPRTDATA_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPEXPRTDATA_ARRAYΥ_JQGridLine = '#REPEXPRTDATA_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPEXPRTDATA_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPEXPRTDATA_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPEXPRTDATA_ARRAY_POS = inValint;
	REPEXPRTDATA_ARRAY_ID= REPEXPRTDATA_ARRAY[REPEXPRTDATA_ARRAY_POS][0];
	//alert('Selected POS' + REPEXPRTDATA_ARRAY_POS + '     id: '+ REPEXPRTDATA_ARRAY_ID);
}






function REPEXPRTDATA_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPEXPRTDATA_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPEXPRTDATA_ARRAY[n][0][0];
		var currBlockTitlePrType = REPEXPRTDATA_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPEXPRTDATA_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPEXPRTDATA_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPEXPRTDATA_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPEXPRTDATA_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPEXPRTDATA_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPEXPRTDATA_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPEXPRTDATA_ARRAY[n][3][c] + "\t";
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





function REPEXPRTDATA_PrintToPOSPrinter(){
	//REPEXPRTDATA_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPEXPRTDATA_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPEXPRTDATA_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



