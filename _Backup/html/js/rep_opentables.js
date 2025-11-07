//Copyright Droggitis IT Systems
var REPOPENTBL_ARRAY = new Array();


/*
REPOPENTBL_ARRAY =[]

REPOPENTBL_ARRAY[n] =[]
REPOPENTBL_ARRAY[n][0] =[]    //TITLE
REPOPENTBL_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPOPENTBL_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPOPENTBL_currHumanDate = getCurrentLocalHumanDate();
	$('#REPOPENTBL_DateAsked').val(REPOPENTBL_currHumanDate);
	
	
	
	$('#REPOPENTBL_BtnRefresh').unbind("click").click(function(event) {
		   REPOPENTBL_ARRAY_getJSON();
		});

	
	$('#REPOPENTBL_BtnDownload').unbind("click").click(function(event) {
		REPOPENTBL_CreateCSVExportFile();
		});

	
	
	$('#REPOPENTBL_BtnPrint').unbind("click").click(function(event) {
		REPOPENTBL_PrintToPOSPrinter();
	});
	
	
	//$("#REPOPENTBL_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPOPENTBL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	//REPOPENTBL_init();
});


function REPOPENTBL_init(){
	REPOPENTBL_ARRAY_getJSON();
}






function REPOPENTBL_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPOPENTBL_DateAsked').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"404_00",jDataArr:myPostArr},
        success:function(data){
        	REPOPENTBL_ARRAY =[];
        	REPOPENTBL_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPOPENTBL_ARRAY_BuildGrid();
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

function REPOPENTBL_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPOPENTBL_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPOPENTBL_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPOPENTBL_ARRAY[n][0][0];
		var currBlockTitlePrType = REPOPENTBL_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPOPENTBL_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPOPENTBL_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPOPENTBL_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPOPENTBL_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPOPENTBL_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPOPENTBL_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPOPENTBL_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPOPENTBL_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPOPENTBL_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPOPENTBL_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPOPENTBL_Content').html(Div4Html);
	
	
}


function REPOPENTBL_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPOPENTBL_ARRAYΥ_JQGridLine = '#REPOPENTBL_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPOPENTBL_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPOPENTBL_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPOPENTBL_ARRAY_POS = inValint;
	REPOPENTBL_ARRAY_ID= REPOPENTBL_ARRAY[REPOPENTBL_ARRAY_POS][0];
	//alert('Selected POS' + REPOPENTBL_ARRAY_POS + '     id: '+ REPOPENTBL_ARRAY_ID);
}






function REPOPENTBL_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPOPENTBL_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPOPENTBL_ARRAY[n][0][0];
		var currBlockTitlePrType = REPOPENTBL_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPOPENTBL_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPOPENTBL_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPOPENTBL_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPOPENTBL_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPOPENTBL_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPOPENTBL_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPOPENTBL_ARRAY[n][3][c] + "\t";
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





function REPOPENTBL_PrintToPOSPrinter(){
	//REPOPENTBL_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPOPENTBL_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPOPENTBL_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



