//Copyright Droggitis IT Systems
var REPZREPORTS_ARRAY = new Array();


/*
REPZREPORTS_ARRAY =[]

REPZREPORTS_ARRAY[n] =[]
REPZREPORTS_ARRAY[n][0] =[]    //TITLE
REPZREPORTS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPZREPORTS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPZREPORTS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPZREPORTS_DateAsked').val(REPZREPORTS_currHumanDate);
	
	
	
	$('#REPZREPORTS_BtnRefresh').unbind("click").click(function(event) {
		   REPZREPORTS_ARRAY_getJSON();
		});

	
	$('#REPZREPORTS_BtnDownload').unbind("click").click(function(event) {
		REPZREPORTS_CreateCSVExportFile();
		});

	
	
	$('#REPZREPORTS_BtnPrint').unbind("click").click(function(event) {
		REPZREPORTS_PrintToPOSPrinter();
	});
	
	
	//$("#REPZREPORTS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPZREPORTS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	//REPZREPORTS_init();
});


function REPZREPORTS_init(){
	REPZREPORTS_ARRAY_getJSON();
}






function REPZREPORTS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPZREPORTS_DateAsked').val() );
	
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"400_00",jDataArr:myPostArr},
        success:function(data){
        	REPZREPORTS_ARRAY =[];
        	REPZREPORTS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPZREPORTS_ARRAY_BuildGrid();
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

function REPZREPORTS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPZREPORTS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPZREPORTS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPZREPORTS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPZREPORTS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPZREPORTS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPZREPORTS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPZREPORTS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPZREPORTS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPZREPORTS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPZREPORTS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPZREPORTS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPZREPORTS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPZREPORTS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPZREPORTS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPZREPORTS_Content').html(Div4Html);
	
	
}


function REPZREPORTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPZREPORTS_ARRAYΥ_JQGridLine = '#REPZREPORTS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPZREPORTS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPZREPORTS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPZREPORTS_ARRAY_POS = inValint;
	REPZREPORTS_ARRAY_ID= REPZREPORTS_ARRAY[REPZREPORTS_ARRAY_POS][0];
	//alert('Selected POS' + REPZREPORTS_ARRAY_POS + '     id: '+ REPZREPORTS_ARRAY_ID);
}






function REPZREPORTS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPZREPORTS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPZREPORTS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPZREPORTS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPZREPORTS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPZREPORTS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPZREPORTS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPZREPORTS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPZREPORTS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPZREPORTS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPZREPORTS_ARRAY[n][3][c] + "\t";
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





function REPZREPORTS_PrintToPOSPrinter(){
	
	
//	$("<form method=post action='print_rep_zreport.php'></form>").appendTo(" body").submit();
	
	//REPZREPORTS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPZREPORTS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPZREPORTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
}



