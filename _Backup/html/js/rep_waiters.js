//Copyright Droggitis IT Systems
var REPWAITERS_ARRAY = [];

var REPWAITERS_WAITERS_ARRAY = [];



/*
REPWAITERS_ARRAY =[]

REPWAITERS_ARRAY[n] =[]
REPWAITERS_ARRAY[n][0] =[]    //TITLE
REPWAITERS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPWAITERS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPWAITERS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPWAITERS_DateAsked').val(REPWAITERS_currHumanDate);
	
	
	
	$('#REPWAITERS_BtnRefresh').unbind("click").click(function(event) {
		   REPWAITERS_ARRAY_getJSON();
		});

	
	$('#REPWAITERS_BtnDownload').unbind("click").click(function(event) {
		REPWAITERS_CreateCSVExportFile();
		});

	
	
	$('#REPWAITERS_BtnPrint').unbind("click").click(function(event) {
		REPWAITERS_PrintToPOSPrinter();
	});
	
	
	//$("#REPWAITERS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPWAITERS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	//REPWAITERS_init();
});



function REPWAITERS_init(){
	
	  $.when(REPWAITERS_WAITERS_ARRAY_getJSON()).done(function(){
		  //REPWAITERS_ARRAY_getJSON();
	   });  
	
}




function REPWAITERS_WAITERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_10",jDataArr:{}},
        success:function(data){
        REPWAITERS_WAITERS_ARRAY =[];
        REPWAITERS_WAITERS_ARRAY = data;
        REPWAITERS_WAITERS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPWAITERS_WAITERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REPWAITERS_waiters">';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< REPWAITERS_WAITERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPWAITERS_WAITERS_ARRAY[i][0]+'">'+REPWAITERS_WAITERS_ARRAY[i][1]+'</option>';
		if(REPWAITERS_WAITERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REPWAITERS_WAITERS_ARRAY[i][0]+'" SELECTED>'+REPWAITERS_WAITERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPWAITERS_waitersBox').innerHTML = myHtml;	
	//$( "#REPWAITERS_waiters" ).selectmenu();
}







function REPWAITERS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPWAITERS_DateAsked').val() );
	myPostArr[3] = $( "#REPWAITERS_waiters" ).val();
		
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"402_00",jDataArr:myPostArr},
        success:function(data){
        	REPWAITERS_ARRAY =[];
        	REPWAITERS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPWAITERS_ARRAY_BuildGrid();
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

function REPWAITERS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPWAITERS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPWAITERS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPWAITERS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPWAITERS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPWAITERS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPWAITERS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPWAITERS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPWAITERS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPWAITERS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPWAITERS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPWAITERS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPWAITERS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPWAITERS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPWAITERS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPWAITERS_Content').html(Div4Html);
	
	
}


function REPWAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPWAITERS_ARRAYΥ_JQGridLine = '#REPWAITERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPWAITERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPWAITERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPWAITERS_ARRAY_POS = inValint;
	REPWAITERS_ARRAY_ID= REPWAITERS_ARRAY[REPWAITERS_ARRAY_POS][0];
	//alert('Selected POS' + REPWAITERS_ARRAY_POS + '     id: '+ REPWAITERS_ARRAY_ID);
}






function REPWAITERS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPWAITERS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPWAITERS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPWAITERS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPWAITERS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPWAITERS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPWAITERS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPWAITERS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPWAITERS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPWAITERS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPWAITERS_ARRAY[n][3][c] + "\t";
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





function REPWAITERS_PrintToPOSPrinter(){
	//REPWAITERS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPWAITERS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPWAITERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



