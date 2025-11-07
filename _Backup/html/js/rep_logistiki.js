//Copyright Droggitis IT Systems
var REPLOGIST_ARRAY = new Array();


/*
REPLOGIST_ARRAY =[]

REPLOGIST_ARRAY[n] =[]
REPLOGIST_ARRAY[n][0] =[]    //TITLE
REPLOGIST_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPLOGIST_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPLOGIST_currHumanDate = getCurrentLocalHumanDate();
	$('#REPLOGIST_DateAsked').val(REPLOGIST_currHumanDate);
	$('#REPLOGIST_DateTo').val(REPLOGIST_currHumanDate);
	
	
	$('#REPLOGIST_BtnRefresh').unbind("click").click(function(event) {
		   REPLOGIST_ARRAY_getJSON();
		});

	
	$('#REPLOGIST_BtnDownload').unbind("click").click(function(event) {
		REPLOGIST_CreateCSVExportFile();
		});

	
	
	$('#REPLOGIST_BtnPrint').unbind("click").click(function(event) {
		REPLOGIST_PrintToPOSPrinter();
	});
	
	
	//$("#REPLOGIST_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPLOGIST_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPLOGIST_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPLOGIST_init();
});


function REPLOGIST_init(){
	REPLOGIST_ARRAY_getJSON();
}






function REPLOGIST_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPLOGIST_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPLOGIST_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"410_00",jDataArr:myPostArr},
        success:function(data){
        	REPLOGIST_ARRAY =[];
        	REPLOGIST_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPLOGIST_ARRAY_BuildGrid();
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

function REPLOGIST_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPLOGIST_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPLOGIST_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPLOGIST_ARRAY[n][0][0];
		var currBlockTitlePrType = REPLOGIST_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPLOGIST_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPLOGIST_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPLOGIST_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPLOGIST_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPLOGIST_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPLOGIST_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPLOGIST_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPLOGIST_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPLOGIST_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPLOGIST_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPLOGIST_Content').html(Div4Html);
	
	
}


function REPLOGIST_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPLOGIST_ARRAYΥ_JQGridLine = '#REPLOGIST_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPLOGIST_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPLOGIST_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPLOGIST_ARRAY_POS = inValint;
	REPLOGIST_ARRAY_ID= REPLOGIST_ARRAY[REPLOGIST_ARRAY_POS][0];
	//alert('Selected POS' + REPLOGIST_ARRAY_POS + '     id: '+ REPLOGIST_ARRAY_ID);
}






function REPLOGIST_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPLOGIST_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPLOGIST_ARRAY[n][0][0];
		var currBlockTitlePrType = REPLOGIST_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPLOGIST_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPLOGIST_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPLOGIST_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPLOGIST_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPLOGIST_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPLOGIST_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPLOGIST_ARRAY[n][3][c] + "\t";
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





function REPLOGIST_PrintToPOSPrinter(){
	//REPLOGIST_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPLOGIST_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPLOGIST_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



