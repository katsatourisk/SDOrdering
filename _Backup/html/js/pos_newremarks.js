//Copyright Droggitis IT Systems

var POSNEWREMARKS_ARRAY = new Array();
var POSNEWREMARKS_ARRAY_POS ='-1';


var POSNEWREMARKS_MULTS_ARRAY = new Array();

var POSNEWREMARKS_CATS_ARRAY = new Array();
var POSNEWREMARKS_REMARKS_ARRAY = new Array();
//var POSNEWREMARKS_EXTRAS_ARRAY = new Array();

var POSNEWREMARKS_MULTS_ARRAY_POS ='-1';
var POSNEWREMARKS_CATS_ARRAY_POS ='-1';
var POSNEWREMARKS_REMARKS_ARRAY_POS ='-1';


$(document).ready(function(){
	
	
	$('#POSNEWREMARKS_CancelBtn').unbind("click").click(function(event) {
		
		
		
		if(RSYSTEM_REQUEST == 'GET_REMARK_FOR_TAKEAWAY'){
			JOBNAME='Νέα Παραγγελία-TakeAway';  
			$('#JobName').html(JOBNAME);
		}else if( RSYSTEM_REQUEST =='GET_REMARK_FOR_DELIVERY' ){
			JOBNAME='Νέα Παραγγελία-Delivery';  
			$('#JobName').html(JOBNAME);
		}else{
			JOBNAME='Νέα Παραγγελία';  
			$('#JobName').html(JOBNAME);
		}
		   RSYSTEM_REQUEST = 'NONE';
			$('#pos_newremarks').hide();

		});
	
	
	$('#POSNEWREMARKS_OkBtn').dblclick(false);

	$('#POSNEWREMARKS_OkBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
		
		POSNEWREMARKS_ARRAY_FixPrices()
		JOBNAME='Νέα Παραγγελία';  
		$('#JobName').html(JOBNAME);
		
		
		if(RSYSTEM_REQUEST == 'GET_REMARK_FOR_TAKEAWAY'){
			RSYSTEM_REQUEST = 'NONE';
			SALES3_ARRAY[1][0][7] [SALES3_ARRAY_POS][10] = POSNEWREMARKS_ARRAY;
			SALES3_ARRAY_BuildGrid();
		}else if( RSYSTEM_REQUEST =='GET_REMARK_FOR_DELIVERY' ){
			 RSYSTEM_REQUEST = 'NONE';
			 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10] = POSNEWREMARKS_ARRAY;
			 POSDLVR_ARRAY_BuildGrid();
		}else{
			RSYSTEM_REQUEST = 'NONE';
			 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10] = POSNEWREMARKS_ARRAY;
			 POSNEW_ARRAY_BuildGrid();
		}
		
		
		
		 
	
		 $('#pos_newremarks').hide();
		 //$('#pos_newremarks').css("visibility","hidden");
		 //$('#pos_new').css("visibility","visible");
		 //$("#pos_newremarks").hide();
		 // $("#pos_new").show(); 
	});
	
	
	$('#POSNEWREMARKS_BtnTrash').unbind("click").click(function(event) {
		POSNEWREMARKS_ARRAY_BtnTrash();
	});
	
	
	$('#POSNEWREMARKS_BtnFreeText').unbind("click").click(function(event) {
		POSNEWREMARKS_BtnFreeText();
	});
	
	$('#POSNEWREMARKS_PUP_remark').unbind("keyboard").keyboard({ layout: 'greek-qwerty' });
	//$('#POSNEWREMARKS_PUP_remark').keyboard({ layout: 'greek-qwerty' });
	
	
});




function POSNEWREMARKS_Init(){
	
	if(RSYSTEM_REQUEST == "GET_REMARK_FOR_TAKEAWAY"){
		POSNEW_ARRAY = [];
		POSNEW_ARRAY = 	SALES3_ARRAY[1][0]; 
		POSNEW_ARRAY_POS = SALES3_ARRAY_POS;
		POSNEW_PRICELISTS_ARRAY = [];
		POSNEW_PRICELISTS_ARRAY = SALES3_PRICELISTS_ARRAY;
		POSNEW_PRICELISTS_ARRAY_POS = SALES3_PRICELISTS_ARRAY_POS;
	}
	
	
	if(RSYSTEM_REQUEST == "GET_REMARK_FOR_DELIVERY"){
		POSNEW_ARRAY = [];
		POSNEW_ARRAY = 	POSDLVR_ARRAY; 
		POSNEW_ARRAY_POS = POSDLVR_ARRAY_POS;
		POSNEW_PRICELISTS_ARRAY = [];
		POSNEW_PRICELISTS_ARRAY = POSDLVR_PRICELISTS_ARRAY;
		POSNEW_PRICELISTS_ARRAY_POS = POSDLVR_PRICELISTS_ARRAY_POS;
	}
	
	
	JOBNAME='Extas Γραμμής Παραγγελίας';  
	$('#JobName').html(JOBNAME);
	var POSNEWREMARKS_itemDescr = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3] + " x    "+ POSNEW_ARRAY[7][POSNEW_ARRAY_POS][2];
	 $("#POSNEWREMARKS_TopDivRemDescr").html('<a>'+POSNEWREMARKS_itemDescr+'</a>');   
	 POSNEWREMARKS_ARRAY_ZERO_Init();
			  $.when(POSNEWREMARKS_MULTS_ARRAY_getJSON()).done(function(){
					  $.when(POSNEWREMARKS_CATS_ARRAY_getJSON()).done(function(){
						  $.when(POSNEWREMARKS_REMARKS_ARRAY_getJSON()).done(function(){
							  POSNEWREMARKS_ARRAY_BuildGrid();
					}); 
			  });  
	   });  
}


function POSNEWREMARKS_MULTS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"002_20",jDataArr:{}},
        success:function(data){
        POSNEWREMARKS_MULTS_ARRAY =[];
        POSNEWREMARKS_MULTS_ARRAY = data;
        POSNEWREMARKS_MULTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


/*   POSNEWREMARKS_MULTS_ARRAY
 *                  0        1          2                  3             
 * SELECT id,`name`,multqty,multprice  FROM remarkmults ORDER BY reppr,id;
 */

function POSNEWREMARKS_MULTS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWREMARKS_TopDivRemMults').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = POSNEWREMARKS_MULTS_ARRAY.length;
	if(currArrayLenght>0){POSNEWREMARKS_MULTS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSNEWREMARKS_MULTS_Btn'+n+'"   onClick="POSNEWREMARKS_MULTS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEWREMARKS_MULTS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEWREMARKS_TopDivRemMults').html(DivHtml);
	if(currArrayLenght>0){
		POSNEWREMARKS_MULTS_ARRAY_POS=0;
		POSNEWREMARKS_MULTS_ARRAY_SetSelectedGridPos(POSNEWREMARKS_MULTS_ARRAY_POS);
	}
}



function POSNEWREMARKS_MULTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWREMARKS_MULTS_ARRAY_POS = inValint;
	var POSNEWREMARKS_WAITERS_JQBtn = '#POSNEWREMARKS_MULTS_Btn'+ inValStr; 
	$('#POSNEWREMARKS_TopDivRemMults  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSNEWREMARKS_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
}






function POSNEWREMARKS_CATS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"002_30",jDataArr:{}},
        success:function(data){
         POSNEWREMARKS_CATS_ARRAY =[];
         POSNEWREMARKS_CATS_ARRAY = data;
         POSNEWREMARKS_CATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



function  POSNEWREMARKS_CATS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWREMARKS_TopDivRemCategs').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  POSNEWREMARKS_CATS_ARRAY.length;
	if(currArrayLenght>0){ POSNEWREMARKS_CATS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSNEWREMARKS_CATS_'+n+'"  onClick="POSNEWREMARKS_CATS_ARRAY_SetSelectedGridPos('+n+');" >';
		DivHtml += '<a>'+ POSNEWREMARKS_CATS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEWREMARKS_TopDivRemCategs').html(DivHtml);
}



function  POSNEWREMARKS_CATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWREMARKS_CATS_ARRAY_POS = inValint;
	POSNEWREMARKS_REMARKS_ARRAY_getJSON();
}









function POSNEWREMARKS_REMARKS_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWREMARKS_CATS_ARRAY[POSNEWREMARKS_CATS_ARRAY_POS][0];
	myPostArr[2] = POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0];
	//myPostArr[3] = POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][0];
	myPostArr[3] = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][1];
	
	
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"002_10",jDataArr:myPostArr},
        success:function(data){
         POSNEWREMARKS_REMARKS_ARRAY =[];
         POSNEWREMARKS_REMARKS_ARRAY = data;
         POSNEWREMARKS_REMARKS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}


/*
 * POSNEWREMARKS_REMARKS_ARRAY
 * 
  *                                                           0                                           1                                                           2                                    3                                 4                                        5              
     $sql10  = "SELECT t2.id AS remId, t2.`name` AS remName, IFNULL(t3.`price`,'-1') AS remPrice , t4.id AS mmId, t4.`name` AS mmName  , t2.pricemult     
        FROM con_items_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN remarkprices t3 ON t1.fk_remarks=t3.fk_remarks  
              LEFT JOIN mm t4 ON t2.fk_mm=t4.id  
        WHERE t2.isactive=1 AND t3.fk_pricelists='$selPriceListId' AND t1.fk_items='$selItemId' ";
        
 */



function  POSNEWREMARKS_REMARKS_ARRAY_BuildGrid(){
	
	var DivHtml = '';
	$('#POSNEWREMARKS_RemarksDiv').html(DivHtml);
	
	DivHtml = '';
	var POSNEWREMARKS_REMARKS_ARRAYLenght =  POSNEWREMARKS_REMARKS_ARRAY.length;
	if(POSNEWREMARKS_REMARKS_ARRAYLenght>0){ POSNEWREMARKS_REMARKS_ARRAY_POS=0;}
	for (var n=0; n< POSNEWREMARKS_REMARKS_ARRAYLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSNEWREMARKS_REMARKS_'+n+'"   onClick="POSNEWREMARKS_REMARKS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+ POSNEWREMARKS_REMARKS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEWREMARKS_RemarksDiv').html(DivHtml);
	//alert(DivHtml);
}








function  POSNEWREMARKS_REMARKS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWREMARKS_REMARKS_ARRAY_POS = inValint;
	 
	 var currRemOrderLine = [];
	 currRemOrderLine[0] =  '-1';
	 currRemOrderLine[1] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][1]   +' '+ POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][1];
	 
	 
	 
	 if( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11]=='1'){
		 currRemOrderLine[2] =  POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3];
		 currRemOrderLine[8] =  POSNEW_ARRAY[7][POSNEW_ARRAY_POS][9];
	 }else{
		 currRemOrderLine[2] = '1';
		 currRemOrderLine[8] = '1';
	 }
	 
	
	  if(POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][4]=='0'){
	    	 currRemOrderLine[2] = '1'
	    }
	  
	//  alert( 'item name:' +   POSNEW_ARRAY[7][POSNEW_ARRAY_POS][2]+'   CurrMMmults: '+ POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11] );
	
	    
	   
	 //-----------------------------------------------------------------------------------------------------------------------------
	  
	  
	 var currRemLnPrice = parseFloat( POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][2] );
	 var currRemLnQty = parseFloat(currRemOrderLine[2]);
	 var currRemLnPriceMult = parseFloat(POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][5]);
	 var currRemMultPriceMult = POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][3];
	 
	 
	// currRemLnPrice = currRemLnPrice* parseFloat( POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][3] );
	 if( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11]=='1'){
		 currRemLnPrice = currRemLnPrice * currRemLnQty * currRemMultPriceMult;
	 }
	 
	 

	 if(currRemLnPriceMult!=1){
		 currRemLnPrice = (parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]) * currRemLnPriceMult -  parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]) ) * currRemLnQty;
		// alert('currRemLnPrice:'+currRemLnPrice);
	 }
	 
	 
	 
	 /*
	 if(POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][5]!='1'){
		 currRemLnPrice = parseFloat( POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][3] )*parseFloat(POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][5]) * parseFloat( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3] );
	 }
	 */

	 currRemLnPrice = currRemLnPrice.toFixed(2);
	 currRemOrderLine[3] =  currRemLnPrice;
	 
	 
	 
	 //----------------------------------------------------------------------------------------------------------

	 currRemOrderLine[4] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][0];
	 currRemOrderLine[5] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][1];	
	 currRemOrderLine[6] =  POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][0];	
	 
	  currRemOrderLine[7] =  POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][3];	
	  currRemOrderLine[8] =  POSNEW_ARRAY[7][POSNEW_ARRAY_POS][9];
	  currRemOrderLine[9] =  POSNEWREMARKS_REMARKS_ARRAY[POSNEWREMARKS_REMARKS_ARRAY_POS][5];  //pricemult

	 POSNEWREMARKS_ARRAY.push(currRemOrderLine);
	 
	 var POSNEWREMARKS_ARRAY_LinesLength = POSNEWREMARKS_ARRAY.length;
	 POSNEWREMARKS_ARRAY_POS = POSNEWREMARKS_ARRAY_LinesLength-1;
	 POSNEWREMARKS_ARRAY_SetSelectedGridPos(POSNEWREMARKS_ARRAY_POS);
	 POSNEWREMARKS_ARRAY_BuildGrid();
}









function POSNEWREMARKS_ARRAY_BuildGrid(){

	   var DivHtml = '';

       DivHtml +='<div class="POSDivTable" id="POSNEWREMARKS_ARRAY_POSDivTable">';
       
     
       var POSNEWREMARKS_ARRAY_LinesLength = POSNEWREMARKS_ARRAY.length;
       for(var n=0;n<POSNEWREMARKS_ARRAY_LinesLength;n++){
    	   
            DivHtml +='<div id="POSNEWREMARKS_DivOrderlines_Line'+n+'"  class="POSDivTabletr"  onclick="POSNEWREMARKS_ARRAY_SetSelectedGridPos('+n+');">';
            //DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" >'+ ((POSNEWREMARKS_ARRAY[n][3]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((POSNEWREMARKS_ARRAY[n][1]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((POSNEWREMARKS_ARRAY[n][3]).toString()) +'</div>';
            DivHtml += '</div>';  //end tr
            
            
  
              
        }//end for n
	     DivHtml += '</div>';  //end table
   
	   
	   
	   $('#POSNEWREMARKS_DivRemarklines').html(DivHtml);
	   POSNEWREMARKS_ARRAY_SetSelectedGridPos(POSNEWREMARKS_ARRAY_POS);

	   
	   POSNEWREMARKS_ARRAY_CalculateTotal();
}





function POSNEWREMARKS_ARRAY_SetSelectedGridPos(inVal){
	//alert('Yo! POSNEWREMARKS_ARRAY_POS:'+inVal)
	inValint = parseInt(inVal);
	if(inValint>=0){
		inValStr = inVal.toString();
		POSNEWREMARKS_ARRAY_POS = inValint;
	
		var JQcurrSelTblDivId = '#POSNEWREMARKS_DivOrderlines_Line'+inValStr;
		$('#POSNEWREMARKS_ARRAY_POSDivTable .POSDivTabletr').removeClass("POSDivTabletrSelected");
		$(JQcurrSelTblDivId).addClass('POSDivTabletrSelected');
	}
}




function POSNEWREMARKS_ARRAY_ZERO_Init(){
	POSNEWREMARKS_ARRAY = []
	try { POSNEWREMARKS_ARRAY= POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10] ; 
		}catch(err) {
		 //DO NOTHING
		}
}








function POSNEWREMARKS_ARRAY_CalculateTotal(){
	var currTotal =0;
	currTotal += parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]);
	

	var currRemLsArrLenght = POSNEWREMARKS_ARRAY.length;
	for (var remln=0; remln< currRemLsArrLenght; remln++) {
		currTotal += parseFloat(POSNEWREMARKS_ARRAY[remln][3] );
		//currTotal +=  (   parseFloat(POSNEWREMARKS_ARRAY[remln][3] )    *    parseFloat(POSNEWREMARKS_ARRAY[remln][9] )  );
	}
	currTotal = currTotal.toFixed(2);
	$('#POSNEWREMARKS_TopDivTotalsNum').html(currTotal);
}










function POSNEWREMARKS_ARRAY_CalculateTotal_PROBLEM(){
	var currTotal =0;
	
	var CurrItemPrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]);
	CurrItemPrice = CurrItemPrice.toFixed(2);
	
		
	$('#POSNEWREMARKS_TopDivTotalsNum').html(CurrItemPrice);

	var currRemLsArrLenght = POSNEWREMARKS_ARRAY.length;
	var currItemLineRemarksPrice =0;
	
	
	
	//First Find If Multiplier Exists  //CALCULATE ONLY ONE PRICE MULT
	//var genPriceMult=1;
	var genPriceMultFOUND=0;
	
	for (var remln=0; remln< currRemLsArrLenght; remln++) {
		var currPriceMult = POSNEWREMARKS_ARRAY[remln][9] ;
		var  currRemarkPrice=0; 
		
		
		
		if(currPriceMult!='1' && genPriceMultFOUND==0 ){
			//   alert('MULTIPLIER FOUND!!!!     currPriceMult: '+currPriceMult);
			//genPriceMult = currPriceMult;
			currRemarkPrice = parseFloat(CurrItemPrice) * parseFloat(currPriceMult) - parseFloat(CurrItemPrice) ;
			currRemarkPrice = currRemarkPrice.toFixed(2);
			POSNEWREMARKS_ARRAY[remln][3] = currRemarkPrice;
			//alert('PriceMult Found :'+genPriceMult + '   currRemarkPrice: ' +currRemarkPrice);
			//POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4] = CurrItemPrice;
			genPriceMultFOUND=1;
			//CurrItemPrice = CurrItemPrice.toFixed(2);
			//$('#POSNEWREMARKS_TopDivTotalsNum').html(CurrItemPrice);
		}
		
		
		if(currPriceMult!=='1'){
			currRemarkPrice =  parseFloat(POSNEWREMARKS_ARRAY[remln][3] );
			currItemLineRemarksPrice += currRemarkPrice;
		}
		
	}
	
		
	
		
	/*
	for (var remln=0; remln< currRemLsArrLenght; remln++) {
		currItemLineRemarksPrice += parseFloat(POSNEWREMARKS_ARRAY[remln][3] );
	}
	*/
	
	
	
	
	
	//alert(CurrItemPrice+' + ' +currItemLineRemarksPrice + ' = ' + currTotal );
	
// 	var currTotal  = genPriceMult *  parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]);
	
	/*
	for (var remln=0; remln< currRemLsArrLenght; remln++) {
		var currRemPrice= parseFloat(POSNEWREMARKS_ARRAY[remln][3] );
		var currRemPriceMult= parseFloat(POSNEWREMARKS_ARRAY[remln][9] );
		if(currRemPrice>=0){
			currTotal +=currRemPrice;
		}
	}
	
	
	currTotal = currItemTotal+currRemarksTotal;
	*/
	
	//alert('CurrItemPrice:  '+CurrItemPrice);
	//alert('currItemLineRemarksPrice:  '+currItemLineRemarksPrice);
	
	
	
	currTotal  = parseFloat(CurrItemPrice) + parseFloat(currItemLineRemarksPrice); 
	//alert(CurrItemPrice+' + ' +currItemLineRemarksPrice + ' = ' + currTotal );
	currTotal = parseFloat(currTotal).toFixed(2);
	$('#POSNEWREMARKS_TopDivTotalsNum').html(currTotal);
}
















function POSNEWREMARKS_ARRAY_FixPrices(){
	var currRemLsArrLenght = POSNEWREMARKS_ARRAY.length;
	var genPriceMult=1;
	for (var remln=0; remln< currRemLsArrLenght; remln++) {
		genPriceMult = genPriceMult*parseFloat(POSNEWREMARKS_ARRAY[remln][9] )
	}
	
	if(genPriceMult!=1){
		var currItemPrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]);
		
		
	}
	
	
	
}


















function POSNEWREMARKS_ARRAY_BtnTrash(){
		POSNEWREMARKS_ARRAY.splice(POSNEWREMARKS_ARRAY_POS,1);
	
	 var POSNEWREMARKS_ARRAY_LinesLength = POSNEWREMARKS_ARRAY.length;
	 POSNEWREMARKS_ARRAY_POS = POSNEWREMARKS_ARRAY_LinesLength-1;
	 POSNEWREMARKS_ARRAY_SetSelectedGridPos(POSNEWREMARKS_ARRAY_POS);
	 
	POSNEWREMARKS_ARRAY_BuildGrid();
}




function  POSNEWREMARKS_BtnFreeText(){
	$('#POSNEWREMARKS_PUP_TopTitle').html('Remarks - Extras');
	$('#POSNEWREMARKS_PUP_remark').val('');


	$('#POSNEWREMARKS_PopUpWindow').show();
	$('#POSNEWREMARKS_PUP_CancelBtn').unbind("click").click(function(event){ $("#POSNEWREMARKS_PopUpWindow").hide();});
	$('#POSNEWREMARKS_PUP_TopCloseID').unbind("click").click(function(event){ $("#POSNEWREMARKS_PopUpWindow").hide();});
	$('#POSNEWREMARKS_PUP_OkBtn').unbind("click").click(function(event){ POSNEWREMARKS_BtnFreeText_AddToArray();  $("#POSNEWREMARKS_PopUpWindow").hide();});

}



function POSNEWREMARKS_BtnFreeText_AddToArray(){
	var typedRemark = validatefix( $('#POSNEWREMARKS_PUP_remark').val() );
	var strlengt = typedRemark.length;
	if(strlengt<3){alert("Μικρή Περιγραφή");
	}else{
		 var currOrderLine = [];
		 currOrderLine[0] =  '1';
		 currOrderLine[1] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][1]   +' '+ typedRemark;
		 
		 if( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11]=='1'){
			 currOrderLine[2] =  POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3];
			 currOrderLine[8] =  POSNEW_ARRAY[7][POSNEW_ARRAY_POS][9];
		 }else{
			 currOrderLine[2] = '1';
			 currOrderLine[8] = '1';
		 }
				 
		 currOrderLine[3] =  '0';
		 currOrderLine[4] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][0];
		 currOrderLine[5] =  POSNEWREMARKS_MULTS_ARRAY[POSNEWREMARKS_MULTS_ARRAY_POS][1];	
		 currOrderLine[6] =  '1';
		 currOrderLine[7] =  '0';
		 currOrderLine[8] =  '1';
		 currOrderLine[9] =  '1';
		 POSNEWREMARKS_ARRAY.push(currOrderLine);
		 
		 var POSNEWREMARKS_ARRAY_LinesLength = POSNEWREMARKS_ARRAY.length;
		 POSNEWREMARKS_ARRAY_POS = POSNEWREMARKS_ARRAY_LinesLength-1;
		 POSNEWREMARKS_ARRAY_SetSelectedGridPos(POSNEWREMARKS_ARRAY_POS);
		 POSNEWREMARKS_ARRAY_BuildGrid();
	}
	
}





