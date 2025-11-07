//Copyright Droggitis IT Systems
var REPSTATITWS_ARRAY = new Array();
var REPSTATITWS_WAITERS_ARRAY =[];

/*
REPSTATITWS_ARRAY =[]

REPSTATITWS_ARRAY[n] =[]
REPSTATITWS_ARRAY[n][0] =[]    //TITLE
REPSTATITWS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPSTATITWS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPSTATITWS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPSTATITWS_DateAsked').val(REPSTATITWS_currHumanDate);
	$('#REPSTATITWS_DateTo').val(REPSTATITWS_currHumanDate);
	
	
	$('#REPSTATITWS_BtnRefresh').unbind("click").click(function(event) {
		   REPSTATITWS_ARRAY_getJSON();
		});

	
	$('#REPSTATITWS_BtnDownload').unbind("click").click(function(event) {
		REPSTATITWS_CreateCSVExportFile();
		});

	
	
	$('#REPSTATITWS_BtnPrint').unbind("click").click(function(event) {
		REPSTATITWS_PrintToPOSPrinter();
	});
	
	
	//$("#REPSTATITWS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPSTATITWS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSTATITWS_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPSTATITWS_init();
});


function REPSTATITWS_init(){
	REPSTATITWS_WAITERS_ARRAY_getJSON();
}




function REPSTATITWS_WAITERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_10",jDataArr:{}},
        success:function(data){
        REPSTATITWS_WAITERS_ARRAY =[];
        REPSTATITWS_WAITERS_ARRAY = data;
        REPSTATITWS_WAITERS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPSTATITWS_WAITERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REPSTATITWS_waiters">';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< REPSTATITWS_WAITERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPSTATITWS_WAITERS_ARRAY[i][0]+'">'+REPSTATITWS_WAITERS_ARRAY[i][1]+'</option>';
		if(REPSTATITWS_WAITERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REPSTATITWS_WAITERS_ARRAY[i][0]+'" SELECTED>'+REPSTATITWS_WAITERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPSTATITWS_waitersBox').innerHTML = myHtml;	
	//$( "#REPSTATITWS_waiters" ).selectmenu();
}








function REPSTATITWS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSTATITWS_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSTATITWS_DateTo').val() );
	myPostArr[4] =  $('#REPSTATITWS_waiters').val()
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"446_00",jDataArr:myPostArr},
        success:function(data){
        	REPSTATITWS_ARRAY =[];
        	REPSTATITWS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSTATITWS_ARRAY_BuildGrid();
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

function REPSTATITWS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPSTATITWS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPSTATITWS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPSTATITWS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITWS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITWS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITWS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPSTATITWS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITWS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITWS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPSTATITWS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPSTATITWS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPSTATITWS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITWS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITWS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPSTATITWS_Content').html(Div4Html);
	
	
}


function REPSTATITWS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSTATITWS_ARRAYΥ_JQGridLine = '#REPSTATITWS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSTATITWS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSTATITWS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSTATITWS_ARRAY_POS = inValint;
	REPSTATITWS_ARRAY_ID= REPSTATITWS_ARRAY[REPSTATITWS_ARRAY_POS][0];
	//alert('Selected POS' + REPSTATITWS_ARRAY_POS + '     id: '+ REPSTATITWS_ARRAY_ID);
}






function REPSTATITWS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPSTATITWS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPSTATITWS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITWS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITWS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITWS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPSTATITWS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITWS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPSTATITWS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITWS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITWS_ARRAY[n][3][c] + "\t";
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





function REPSTATITWS_PrintToPOSPrinter(){
	/*
	//REPSTATITWS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPSTATITWS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPSTATITWS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
	    
    });
    
    */
	
}



