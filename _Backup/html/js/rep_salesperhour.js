//Copyright Droggitis IT Systems
var REPSLPERH_ARRAY = [];
var REPSLPERH_ARRAY_POS ='-1';



var REPSLPERH_DETAIL_ARRAY = [];


var REPSLPERH_MinVal = 0;
var REPSLPERH_MaxVal = 0;



$(document).ready(function(){
	//alert('YO!');
	

	var REPSLPERH_currHumanDate = getCurrentLocalHumanDate();
	var REPSLPERH_BeginOfMonthHumanDate =  getLocalHumanDate_BeginOfMonth();
	$('#REPSLPERH_DateAsked').val(REPSLPERH_BeginOfMonthHumanDate);
	$('#REPSLPERH_DateTo').val(REPSLPERH_currHumanDate);
	
	
	
	
	$('#REPSLPERH_BtnRefresh').unbind("click").click(function(event) {
		   REPSLPERH_ARRAY_getJSON();
		});

	
	$('#REPSLPERH_BtnStats').unbind("click").click(function(event) {
		REPSLPERH_ARRAY_REPSLPERH_BtnStats();
		});
	
	
	
	/*
	
	$('#REPSLPERH_BtnAdd').unbind("click").click(function(event) {
		REPSLPERH_ARRAY_AddBtn();
		});
	
	
	$('#REPSLPERH_BtnAddMany').unbind("click").click(function(event) {
		REPSLPERH_ARRAY_AddBtn();
		});
	
	$('#REPSLPERH_BtnEdit').unbind("click").click(function(event) {
		REPSLPERH_ARRAY_EditBtn();
		});
	$('#REPSLPERH_BtnDelete').unbind("click").click(function(event) {
		REPSLPERH_ARRAY_DeleteBtn();
		});
	*/
	
	
	
	
	$('#REPSLPERH_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#REPSLPERH_PopUpWindow').hide();
		});
	$('#REPSLPERH_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#REPSLPERH_PopUpWindow').hide();
		});	
	
	
	$("#REPSLPERH_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#REPSLPERH_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

});



function REPSLPERH_init(){
	  REPSLPERH_ARRAY_getJSON();
}







//*********************************************************************************



function REPSLPERH_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#REPSLPERH_ValType').val();
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSLPERH_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSLPERH_DateTo').val() );
	myPostArr[4] = $('#REPSLPERH_Groups').val();;
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"452_00",jDataArr:myPostArr},
        success:function(data){
        	REPSLPERH_ARRAY =[];
        	REPSLPERH_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPSLPERH_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




/*
                                              0            1               2                             3                                  4            5                              6                           7                                  8                                                         9


/*
 $ItemGroups = array('ITEMS','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','ID');
 */



function REPSLPERH_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="REPSLPERH_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Group</div>'; 
	       
	       var currHourVal=5;
	       var xAxisLabels = ['5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','0','1','2','3','4' ];
	       
	       for(var m=0;m<24;m++){
	    	   currHourVal=xAxisLabels[m];
	    	   currHourValSTR =currHourVal.toString();
	    	   Div4Html +='<div class="GGridDivTableth" >'+currHourValSTR+'</div>'; 
	    	   currHourVal = currHourVal+1;
	    	   
	       }
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<REPSLPERH_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="REPSLPERH_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REPSLPERH_ARRAY[n][0]).toString()).substr(0, 20) +'</div>'; 
	            
	            
	            //var currRowIndx=1;
	            
	            for(var m=1;m<24;m++){
	            	Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (REPSLPERH_ARRAY[n][m]).toString() +'</div>';
	 	    	    if(  parseInt(REPSLPERH_ARRAY[n][m])>parseInt(REPSLPERH_MaxVal)) { REPSLPERH_MaxVal =REPSLPERH_ARRAY[n][m] ;}
	 	    	  // currRowIndx = currRowIndx+1;
	 	       }
	            
	            /*
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(REPSLPERH_ARRAY[n][3])=='6'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#REPSLPERH_Content').html(Div4Html);

	
}



function REPSLPERH_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPSLPERH_ARRAYΥ_JQGridLine = '#REPSLPERH_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPSLPERH_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPSLPERH_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPSLPERH_ARRAY_POS = inValint;
	REPSLPERH_ARRAY_ID= REPSLPERH_ARRAY[REPSLPERH_ARRAY_POS][0];
	//alert('Selected POS' + REPSLPERH_ARRAY_POS + '     id: '+ REPSLPERH_ARRAY_ID);
}









function REPSLPERH_ARRAY_REPSLPERH_BtnStats(){
	 $('#REPSLPERH_PopUpWindowContents').html("<div></div>");
	 $("#REPSLPERH_PopUpWindowContents").css({"top": "50px", "bottom": "50px","left": "5px","right": "5px"});
	 $('#REPSLPERH_PopUpWindow').show();
	 
	 //var DataSeriesSlotsSTR = $('#REPSLPERH_Slot').val();
	 //var DataSeriesSlots =   parseInt(DataSeriesSlotsSTR);

	//DATA PART ?????????????????????????
	 var statsData = [];
	 var statsRecord = [];	 
	 var xAxisLabels = ['5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','0','1','2','3','4' ];
	 currDataSeriesTitle = "Πωλήσεις Ανά Ώρα";
	 
	 
	 
	   for(var n=0;n<REPSLPERH_ARRAY.length;n++){
		   statsData.push(REPSLPERH_ARRAY[n]);
	    }
	 
	 
	 
	 REPSLPERH_MaxVal = parseInt(REPSLPERH_MaxVal);
	 REPSLPERH_MinVal = parseInt(REPSLPERH_MinVal);
	 
	
	 	 

	 var maxDataVal = REPSLPERH_MaxVal;
	 var numOfXcells =xAxisLabels.length;
	 if(numOfXcells<1){numOfXcells=1;}
	 
	 var DivHeight = $('#REPSLPERH_PopUpWindowContents').width();
	 var DivWidth = $('#REPSLPERH_PopUpWindowContents').height();
	 var mybarWidth =  (DivWidth / numOfXcells)*0.7 ;
	 var mybarOffset = mybarWidth*0.2;
	 mybarWidth = parseInt(mybarWidth);
	 mybarOffset = parseInt(mybarOffset);
	 if(mybarWidth>100){mybarWidth=100;}
	 if(mybarOffset>30){mybarOffset=30;}
	 if(mybarWidth<5){mybarWidth=5;}
	 if(mybarOffset<2){mybarOffset=2;}

	 
	//alert('mybarWidth:'+mybarWidth+'    mybarOffset:'+mybarOffset + '   maxDataVal:'+maxDataVal+'   w:'+DivWidth+'  h:'+DivHeight);
	 
	
	 //alert(print_r(statsData))
	// alert(print_r(xAxisLabels));
	 
	 var chart = null;
	 var chart = c3.generate({
		 	bindto: '#REPSLPERH_PopUpWindowContents',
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














































function REPSLPERH_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
    
    //Titles
    var CurrDocTitle = REPSLPERH_ARRAY[0];
    csv += CurrDocTitle + "\t";
	csv +="\r\n";
	
	csv +="\r\n";
	
	
	//Conditions
	
	var ycol=0;
	for(var cond=0;cond< REPSLPERH_ARRAY[1].length;cond++){
		csv += REPSLPERH_ARRAY[1][cond][0] + ":"+"\t";
		csv += REPSLPERH_ARRAY[1][cond][1] + "\t";
		if(ycol%2==0){csv +="\r\n";}
		ycol+=1;
	}
	csv +="\r\n";
	csv +="\r\n";
	csv +="\r\n";
	
	
	//XLabels
	csv += ((REPSLPERH_ARRAY[2][0]).toString()).substr(0,6)+' / '+((REPSLPERH_ARRAY[2][1]).toString()).substr(0, 6) + "\t";
	
	 for(var x=0;x<REPSLPERH_ARRAY[4].length;x++){
		csv += ((REPSLPERH_ARRAY[4][x][1]).toString()).substr(0,8) + "\t";
	}
	//csv +="TOTALS"+ "\t";
	csv +="TOTALS" ;
	csv +="\r\n";
	
	
	
	
	//YLines  LAbel+Data+Linetotals
	
	var currCellVal=0;
	for(var y=0;y<REPSLPERH_ARRAY[3].length;y++){
		csv += ((REPSLPERH_ARRAY[3][y][1]).toString()).substr(0,15) + "\t";
		for(var x=0;x<REPSLPERH_ARRAY[4].length;x++){
			currCellVal = ((REPSLPERH_ARRAY[5][y][x]).toString()).substr(0,12);
			/*
			if(isNumeric(currCellVal)){
				currCellVal = parseFloat(currCellVal).toFixed(2)
				currCellVal = currCellVal.replace(/\./g, ',')
			}
			*/
			csv += currCellVal + "\t";			
		}//end for c
		csv += ((REPSLPERH_ARRAY[6][y]).toString()).substr(0,10);
		csv +="\r\n";
	}//end for ln
	
	
	
	//And Columns Totals ----------
	csv +="TOTALS"+ "\t";
	var currGrantTotal=0;
	for(var x=0;x<REPSLPERH_ARRAY[4].length;x++){
	   currCellVal = ((REPSLPERH_ARRAY[7][x]).toString()).substr(0,12);
	   currGrantTotal+=parseFloat(REPSLPERH_ARRAY[7][x]);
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









