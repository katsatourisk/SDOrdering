//Copyright Droggitis IT Systems
var REPSTATITEMS_ARRAY =[];

var REPSTATITEMS_GROUPS_ARRAY =[];
var REPSTATITEMS_CATS_ARRAY =[];
/*
REPSTATITEMS_ARRAY =[]

REPSTATITEMS_ARRAY[n] =[]
REPSTATITEMS_ARRAY[n][0] =[]    //TITLE
REPSTATITEMS_ARRAY[n][0][x][0] Type: 0 Titles 1 datatxt
REPSTATITEMS_ARRAY[n][0][x][....]

*/


$(document).ready(function(){
	
	var REPSTATITEMS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPSTATITEMS_DateAsked').val(REPSTATITEMS_currHumanDate);
	$('#REPSTATITEMS_DateTo').val(REPSTATITEMS_currHumanDate);
	
	
	$('#REPSTATITEMS_BtnRefresh').unbind("click").click(function(event) {
		   REPSTATITEMS_ARRAY_getJSON();
		});

	
	$('#REPSTATITEMS_BtnDownload').unbind("click").click(function(event) {
		REPSTATITEMS_CreateCSVExportFile();
		});

	
	
	$('#REPSTATITEMS_BtnPrint').unbind("click").click(function(event) {
		REPSTATITEMS_PrintToPOSPrinter();
	});
	
	
	//$("#REPSTATITEMS_DateAsked").datetimepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat, timeFormat: DatePicker_TimeFormat});
	$("#REPSTATITEMS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSTATITEMS_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	//REPSTATITEMS_init();
});


function REPSTATITEMS_init(){
	$.when(REPSTATITEMS_GROUPS_ARRAY_getJSON()).done(function(){
		  $.when(REPSTATITEMS_CATS_ARRAY_getJSON()).done(function(){
			  REPSTATITEMS_ARRAY_getJSON();
		   }); 
	   }); 
	
	
	
}

///REPSTATITEMS_




//**************************************************************************

function REPSTATITEMS_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"440_10",jDataArr:{}},
      success:function(data){
    	  REPSTATITEMS_GROUPS_ARRAY =[];
    	  REPSTATITEMS_GROUPS_ARRAY = data;
    	  REPSTATITEMS_GROUPS_ARRAY_BuildSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}

/*
SELECT id,`name`,fk_vat,fk_mydataitemcats FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;

*/


function REPSTATITEMS_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REPSTATITEMS_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< REPSTATITEMS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPSTATITEMS_GROUPS_ARRAY[i][0]+'">'+REPSTATITEMS_GROUPS_ARRAY[i][1]+'</option>';
		if(REPSTATITEMS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REPSTATITEMS_GROUPS_ARRAY[i][0]+'" SELECTED>'+REPSTATITEMS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPSTATITEMS_itemgroupsBox').innerHTML = myHtml;	
	

	$('#REPSTATITEMS_itemgroups').change(function() {
		REPSTATITEMS_CATS_ARRAY_getJSON();
	});	
	
}




//-------------------------------------------------------------------------------------------------


function REPSTATITEMS_CATS_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#REPSTATITEMS_itemgroups').val();
	
	//alert('Yo! ITEMS_CATS_ARRAY_getJSON  '); 

	 
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"440_20",jDataArr:myPostArr},
      success:function(data){
    	  REPSTATITEMS_CATS_ARRAY =[];
    	  REPSTATITEMS_CATS_ARRAY = data;
      	//alert('Yo! ITEMS_CATS_ARRAY_getJSON  SUCCESS'); 
    	  REPSTATITEMS_CATS_ARRAY_BuildSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}

//SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 ORDER BY id;




function REPSTATITEMS_CATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REPSTATITEMS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< REPSTATITEMS_CATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPSTATITEMS_CATS_ARRAY[i][0]+'">'+REPSTATITEMS_CATS_ARRAY[i][1]+'</option>';
		if(REPSTATITEMS_CATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REPSTATITEMS_CATS_ARRAY[i][0]+'" SELECTED>'+REPSTATITEMS_CATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPSTATITEMS_itemcatsBox').innerHTML = myHtml;	
	
}











//----------------------------------------------------------------------------------------------------------------------------------------------------------------



function REPSTATITEMS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSTATITEMS_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSTATITEMS_DateTo').val() );
	myPostArr[4] = $('#REPSTATITEMS_itemgroups').val();
	myPostArr[5] = $('#REPSTATITEMS_itemcats').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"440_00",jDataArr:myPostArr},
        success:function(data){
        	REPSTATITEMS_ARRAY =[];
        	REPSTATITEMS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSTATITEMS_ARRAY_BuildGrid();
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

function REPSTATITEMS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPSTATITEMS_Content').html(Div4Html);
	
	
	Div4Html += '<div class="GridDivData" style="top:0px;bottom:0px;">';  
	
	var repBlocksLength =  REPSTATITEMS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		Div4Html +='<div class="GridDivTable" >';
		var currBlockTitle  =  REPSTATITEMS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITEMS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITEMS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITEMS_ARRAY[n][0][3];
		Div4Html +='<div class="GridDivTabletr">';
		if(currBlockTitlePrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+currBlockTitle+'</div>'; }
		if(currBlockTitlePrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+currBlockTitle+'</div>'; }
		Div4Html += '</div>';  //end GridDivTabletr
		Div4Html += '</div>';  //end GridDivTable  Title
		
		
		
		var CurrBlockNumOfColumns = (REPSTATITEMS_ARRAY[n][1]).length;
		Div4Html +='<div class="GridDivTable" >';
		
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockCOLUMNSPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITEMS_ARRAY[n][1][c]+'</div>'; }
				if(currBlockCOLUMNSPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITEMS_ARRAY[n][1][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		
		
		
		
		//Data
		
		
		
		var CurrNumOfDataLines = (REPSTATITEMS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(c==0){
					Div4Html +='<div class="GridDivTabletd" style="text-align:left;">'+REPSTATITEMS_ARRAY[n][2][d][c]+'</div>';
				}else{
				Div4Html +='<div class="GridDivTabletd" >'+REPSTATITEMS_ARRAY[n][2][d][c]+'</div>';
				}
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}

		
		
		//Totals
		if(currBlockTotalsPrType!='0'){
			Div4Html +='<div class="GridDivTabletr">';
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				if(currBlockTotalsPrType=='1'){ Div4Html +='<div class="GGridDivTableth" >'+REPSTATITEMS_ARRAY[n][3][c]+'</div>'; }
				if(currBlockTotalsPrType=='2'){ Div4Html +='<div class="GridDivTabletd" >'+REPSTATITEMS_ARRAY[n][3][c]+'</div>'; }
			}
			Div4Html += '</div>';  //end GridDivTabletr
		}
		
		
		Div4Html += '</div>';  //end GridDivTable
	}
	
	Div4Html += '</div>';  //end GridDivData
	$('#REPSTATITEMS_Content').html(Div4Html);
	
	
}


function REPSTATITEMS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSTATITEMS_ARRAYΥ_JQGridLine = '#REPSTATITEMS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSTATITEMS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSTATITEMS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSTATITEMS_ARRAY_POS = inValint;
	REPSTATITEMS_ARRAY_ID= REPSTATITEMS_ARRAY[REPSTATITEMS_ARRAY_POS][0];
	//alert('Selected POS' + REPSTATITEMS_ARRAY_POS + '     id: '+ REPSTATITEMS_ARRAY_ID);
}






function REPSTATITEMS_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
	var repBlocksLength =  REPSTATITEMS_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPSTATITEMS_ARRAY[n][0][0];
		var currBlockTitlePrType = REPSTATITEMS_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPSTATITEMS_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPSTATITEMS_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPSTATITEMS_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITEMS_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPSTATITEMS_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITEMS_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPSTATITEMS_ARRAY[n][3][c] + "\t";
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





function REPSTATITEMS_PrintToPOSPrinter(){
	//REPSTATITEMS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = REPSTATITEMS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"400_10",jDataArr:myPostArr},
        success:function(data){
        	//REPSTATITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



