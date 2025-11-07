//Copyright Droggitis IT Systems
var REPSRVTIME_ARRAY = [];
var REPSRVTIME_ARRAY_POS ='-1';



var REPSRVTIME_DETAIL_ARRAY = [];


var REPSRVTIME_MinVal = 0;
var REPSRVTIME_MaxVal = 0;



$(document).ready(function(){
	//alert('YO!');
	

	var REPSRVTIME_currHumanDate = getCurrentLocalHumanDate();
	var REPSRVTIME_BeginOfMonthHumanDate =  getLocalHumanDate_BeginOfMonth();
	$('#REPSRVTIME_DateAsked').val(REPSRVTIME_BeginOfMonthHumanDate);
	$('#REPSRVTIME_DateTo').val(REPSRVTIME_currHumanDate);
	
	
	
	
	$('#REPSRVTIME_BtnRefresh').unbind("click").click(function(event) {
		   REPSRVTIME_ARRAY_getJSON();
		});

	
	
	$('#REPSRVTIME_BtnEdit').unbind("click").click(function(event) {
		REPSRVTIME_DETAIL_ARRAY_getJSON();
		});
	
	
	
	$('#REPSRVTIME_BtnStats').unbind("click").click(function(event) {
		REPSRVTIME_ARRAY_REPSRVTIME_BtnStats();
		});
	
	
	
	/*
	
	$('#REPSRVTIME_BtnAdd').unbind("click").click(function(event) {
		REPSRVTIME_ARRAY_AddBtn();
		});
	
	
	$('#REPSRVTIME_BtnAddMany').unbind("click").click(function(event) {
		REPSRVTIME_ARRAY_AddBtn();
		});
	
	$('#REPSRVTIME_BtnEdit').unbind("click").click(function(event) {
		REPSRVTIME_ARRAY_EditBtn();
		});
	$('#REPSRVTIME_BtnDelete').unbind("click").click(function(event) {
		REPSRVTIME_ARRAY_DeleteBtn();
		});
	*/
	
	
	
	
	$('#REPSRVTIME_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#REPSRVTIME_PopUpWindow').hide();
		});
	$('#REPSRVTIME_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#REPSRVTIME_PopUpWindow').hide();
		});	
	
	
	$("#REPSRVTIME_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSRVTIME_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

});



function REPSRVTIME_init(){
	  REPSRVTIME_ARRAY_getJSON();
}







//*********************************************************************************



function REPSRVTIME_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	//myPostArr[1] = $('#REPSRVTIME_Status').val();+
	myPostArr[1] = '0';
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSRVTIME_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSRVTIME_DateTo').val() );
	
	
	var MinSearch = $('#REPSRVTIME_MinInSearch').val();
	var MaxSearch =  $('#REPSRVTIME_MaxInSearch').val();
	
	if(MinSearch==''){MinSearch='0';}
	if(MaxSearch==''){MaxSearch='9999';}
	MinSearch = parseInt(MinSearch);
	MaxSearch = parseInt(MaxSearch);
	
	myPostArr[4] = MinSearch;
	myPostArr[5] = MaxSearch;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"450_00",jDataArr:myPostArr},
        success:function(data){
        	REPSRVTIME_ARRAY =[];
        	REPSRVTIME_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSRVTIME_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
                                              0            1               2                             3                                  4            5                              6                           7                                  8                                                         9


/*
    $resultArr = array();
    $sql10 = "SELECT t1.id , t1.dttm , 
                (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) AS PayDttm ,
                TIMESTAMPDIFF(MINUTE, t1.dttm, (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) )  AS totalminutes ,
                '0' AS AVGtime, '0' AS AVGDiff  , t1.`name` AS accName 
                FROM accounts t1 
                WHERE t1.dttm>='$Fromdttm' AND t1.dttm <'$ToDttm' AND (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) IS NOT NULL 
                ORDER BY t1.dttm        ";

;
 */



function REPSRVTIME_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="REPSRVTIME_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Τραπέζι</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Από</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Έως</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Διάρκεια (min)</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >M.O</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Διαφορά</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Min</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Max</div>'; 
		       
	      // Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">ΟΚ</div>';
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<REPSRVTIME_ARRAY.length;n++){
	    	   
	    	   REPSRVTIME_MinVal = REPSRVTIME_ARRAY[n][7];
	    	   REPSRVTIME_MaxVal = REPSRVTIME_ARRAY[n][8];
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="REPSRVTIME_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPSRVTIME_ARRAY[n][6]).toString()).substr(0, 20) +'</div>'; 
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPSRVTIME_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPSRVTIME_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSRVTIME_ARRAY[n][3]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSRVTIME_ARRAY[n][4]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSRVTIME_ARRAY[n][5]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSRVTIME_ARRAY[n][7]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSRVTIME_ARRAY[n][8]).toString() +'</div>';

	            
	            /*
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(REPSRVTIME_ARRAY[n][3])=='6'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#REPSRVTIME_Content').html(Div4Html);

	
}



function REPSRVTIME_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSRVTIME_ARRAYΥ_JQGridLine = '#REPSRVTIME_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSRVTIME_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSRVTIME_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSRVTIME_ARRAY_POS = inValint;
	REPSRVTIME_ARRAY_ID= REPSRVTIME_ARRAY[REPSRVTIME_ARRAY_POS][0];
	//alert('Selected POS' + REPSRVTIME_ARRAY_POS + '     id: '+ REPSRVTIME_ARRAY_ID);
}









function REPSRVTIME_ARRAY_REPSRVTIME_BtnStats(){
	 $('#REPSRVTIME_PopUpWindowContents').html("<div></div>");
	 $("#REPSRVTIME_PopUpWindowContents").css({"top": "50px", "bottom": "50px","left": "5px","right": "5px"});
	 $('#REPSRVTIME_PopUpWindow').show();
	 
	 var DataSeriesSlotsSTR = $('#REPSRVTIME_Slot').val();
	 var DataSeriesSlots =   parseInt(DataSeriesSlotsSTR);
	 var currDataSeriesTitle = "Num Of Tables";

	 
	//DATA PART ?????????????????????????
	 var statsData = [];
	 var statsRecord = [];
	 var xAxisLabels = [];
	 
	 statsRecord.push(currDataSeriesTitle);
	 
	 
	 REPSRVTIME_MaxVal = parseInt(REPSRVTIME_MaxVal);
	 REPSRVTIME_MinVal = parseInt(REPSRVTIME_MinVal);
	 
	 var GraphMaxValue = REPSRVTIME_MaxVal + DataSeriesSlots; 
	 
	// alert('GraphMaxValue:'+GraphMaxValue + '      DataSeriesSlots:'+DataSeriesSlots + '        REPSRVTIME_ARRAY.length: '+REPSRVTIME_ARRAY.length)
	 
	 
	 
	 for(var x=0;     x<GraphMaxValue ;  x += DataSeriesSlots){
		 var currColumnMin = x;
		 var currColumnMax = x+DataSeriesSlots;
		 var currXlabel = currColumnMax.toString();
		 

		 var currColunNumOfTables = 0;
		 for(var yy=0;yy<REPSRVTIME_ARRAY.length;yy++){
			 var currTableTimeLasted = REPSRVTIME_ARRAY[yy][3]; 
			 if(currTableTimeLasted>=currColumnMin && currTableTimeLasted<currColumnMax ){
				 currColunNumOfTables += 1;
			 	}
		 }
		 
		 statsRecord.push(currColunNumOfTables);
		 xAxisLabels.push(currXlabel);
	 }
	 
	 
	 statsData.push(statsRecord);
	 
	 
	 
	 
	 
	 
	 /*
	 
	 //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
	 if(DataSeriesSlots=='0'){
		 statsData = [];
		 statsRecord = [];
		 xAxisLabels = []
		 statsRecord.push(currDataSeriesTitle);
		 for(var yy=0;yy<REPSRVTIME_ARRAY[3].length;yy++){
			 statsRecord.push(REPSRVTIME_ARRAY[6][yy]);
			 var currXlabel = ((REPSRVTIME_ARRAY[3][yy][1]).toString()).substr(0,15);
			 xAxisLabels.push(currXlabel);
		 }
		 statsData.push(statsRecord);
	 }
	 
	 */
	 
	 
	 
	 

	 var maxDataVal = GraphMaxValue;
	 var numOfXcells =xAxisLabels.length;
	 if(numOfXcells<1){numOfXcells=1;}
	 
	 var DivHeight = $('#REPSRVTIME_PopUpWindowContents').width();
	 var DivWidth = $('#REPSRVTIME_PopUpWindowContents').height();
	 var mybarWidth =  (DivWidth / numOfXcells)*0.7 ;
	 var mybarOffset = mybarWidth*0.2;
	 mybarWidth = parseInt(mybarWidth);
	 mybarOffset = parseInt(mybarOffset);
	 if(mybarWidth>100){mybarWidth=100;}
	 if(mybarOffset>30){mybarOffset=30;}
	 if(mybarWidth<5){mybarWidth=5;}
	 if(mybarOffset<2){mybarOffset=2;}

	 
	 //alert('mybarWidth:'+mybarWidth+'    mybarOffset:'+mybarOffset + '   maxDataVal:'+maxDataVal+'   w:'+DivWidth+'  h:'+DivHeight);
	 
	
	// alert(print_r(statsData))
	// alert(print_r(xAxisLabels));
	 
	 var chart = null;
	 var chart = c3.generate({
		 	bindto: '#REPSRVTIME_PopUpWindowContents',
		    data: {
		        columns:  statsData,
		        type: 'bar'
		    },
		    axis:{
	        	x: {
	        		 type: 'category',
	        		 categories: xAxisLabels,
	        		 tick: {
	        	            rotate: -45,
	        	            multiline: false
	        	        },
	        	        height: 60
	        	}
	        },
		    bar: {
		        width: {
		            ratio: 0.5 // this makes bar width 50% of length between ticks
		            // or
			        //width: 100 // this makes bar width 100px
		        }
		        // or
		        //width: 100 // this makes bar width 100px
		    }
		});
	 
	
	 
	
	
	
}










function REPSRVTIME_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
    
    //Titles
    var CurrDocTitle = REPSRVTIME_ARRAY[0];
    csv += CurrDocTitle + "\t";
	csv +="\r\n";
	
	csv +="\r\n";
	
	
	//Conditions
	
	var ycol=0;
	for(var cond=0;cond< REPSRVTIME_ARRAY[1].length;cond++){
		csv += REPSRVTIME_ARRAY[1][cond][0] + ":"+"\t";
		csv += REPSRVTIME_ARRAY[1][cond][1] + "\t";
		if(ycol%2==0){csv +="\r\n";}
		ycol+=1;
	}
	csv +="\r\n";
	csv +="\r\n";
	csv +="\r\n";
	
	
	//XLabels
	csv += ((REPSRVTIME_ARRAY[2][0]).toString()).substr(0,6)+' / '+((REPSRVTIME_ARRAY[2][1]).toString()).substr(0, 6) + "\t";
	
	 for(var x=0;x<REPSRVTIME_ARRAY[4].length;x++){
		csv += ((REPSRVTIME_ARRAY[4][x][1]).toString()).substr(0,8) + "\t";
	}
	//csv +="TOTALS"+ "\t";
	csv +="TOTALS" ;
	csv +="\r\n";
	
	
	
	
	//YLines  LAbel+Data+Linetotals
	
	var currCellVal=0;
	for(var y=0;y<REPSRVTIME_ARRAY[3].length;y++){
		csv += ((REPSRVTIME_ARRAY[3][y][1]).toString()).substr(0,15) + "\t";
		for(var x=0;x<REPSRVTIME_ARRAY[4].length;x++){
			currCellVal = ((REPSRVTIME_ARRAY[5][y][x]).toString()).substr(0,12);
			/*
			if(isNumeric(currCellVal)){
				currCellVal = parseFloat(currCellVal).toFixed(2)
				currCellVal = currCellVal.replace(/\./g, ',')
			}
			*/
			csv += currCellVal + "\t";			
		}//end for c
		csv += ((REPSRVTIME_ARRAY[6][y]).toString()).substr(0,10);
		csv +="\r\n";
	}//end for ln
	
	
	
	//And Columns Totals ----------
	csv +="TOTALS"+ "\t";
	var currGrantTotal=0;
	for(var x=0;x<REPSRVTIME_ARRAY[4].length;x++){
	   currCellVal = ((REPSRVTIME_ARRAY[7][x]).toString()).substr(0,12);
	   currGrantTotal+=parseFloat(REPSRVTIME_ARRAY[7][x]);
	   /*
	   if(isNumeric(currCellVal)){
			currCellVal = parseFloat(currCellVal).toFixed(2)
			currCellVal = currCellVal.replace(/\./g, ',')
		}
		*/
	   csv += currCellVal + "\t";
    }
	csv += currGrantTotal + "\t";
	csv +="\r\n";
	csv +="\r\n";
	csv +="\r\n";
	
		
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "TourSystemData.csv");
	document.body.appendChild(link);
    link.click(); 
    
}









