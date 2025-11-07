//Copyright Droggitis IT Systems


var REPORDERS_ARRAY = new Array();
var REPORDERS_ARRAY_POS ='-1';
var REPORDERS_ARRAY_ACCID ='-2';
var REPORDERS_ARRAY_TBLID ='-2';



var REPORDERS_POSTS_ARRAY = [];
var REPORDERS_TABLES_ARRAY = [];
var REPORDERS_WAITERS_ARRAY = [];


/*
REPORDERS_ARRAY=[]

REPORDERS_ARRAY[n][0] parId
REPORDERS_ARRAY[n][1] pardttm
REPORDERS_ARRAY[n][2] shortname
REPORDERS_ARRAY[n][3] relevant
REPORDERS_ARRAY[n][4] custname
REPORDERS_ARRAY[n][5] tblName
REPORDERS_ARRAY[n][6] waitername
REPORDERS_ARRAY[n][7] Total
REPORDERS_ARRAY[n][8] NOT USED
REPORDERS_ARRAY[n][9] NOT USED 
REPORDERS_ARRAY[n][10] =[]          //parlines

REPORDERS_ARRAY[n][10][x][0]   parline id  
REPORDERS_ARRAY[n][10][x][1]   parline itemname  
REPORDERS_ARRAY[n][10][x][2]   parline qty  
REPORDERS_ARRAY[n][10][x][3]   parline price 
REPORDERS_ARRAY[n][10][x][4]   parline isextra  
REPORDERS_ARRAY[n][10][x][5]   parline fk_orderlines  

*/



$(document).ready(function(){
	
	var REPORDERS_currHumanDate = getCurrentLocalHumanDate();
	$('#REPORDERS_DateAsked').val(REPORDERS_currHumanDate);
	
			
	
	$('#REPORDERS_BtnRefresh').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  REPORDERS_ARRAY_getJSON();
		});

	

	$('#REPORDERS_BtnPrint').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  REPORDERS_ARRAY_PrintBtn();
		});
	
	
	
	/*
	$('#REPORDERS_BtnPrint').unbind("click").click(function(event) {
		//POSNEWINV_ARRAY = REPORDERS_ARRAY;
		//POSNEWVIEW_PASSED_ACCID = REPORDERS_ARRAY[1][REPORDERS_ARRAY_POS][5];
		//POSNEWVIEW_PASSED_ACCNAME = REPORDERS_ARRAY[1][REPORDERS_ARRAY_POS][1];
		//POSNEWVIEW_PASSED_TBLID	= REPORDERS_ARRAY[1][REPORDERS_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		//tab005();
	});
	*/
	
	
	$("#REPORDERS_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	
});




function REPORDERS_Init(){
	 // REPORDERS_DETAIL_ARRAY_ZERO_Init();
	 
	/*
	  $.when(REPORDERS_ARRAY_getJSON()).done(function(){
		    //REPORDERS_WAITERS_ARRAY_getJSON();
	   });  
	  */

	  
		  $.when(REPORDERS_POSTS_ARRAY_getJSON()).done(function(){
			  $.when(REPORDERS_TABLES_ARRAY_getJSON()).done(function(){
				  $.when(REPORDERS_WAITERS_ARRAY_getJSON()).done(function(){
					  REPORDERS_ARRAY_getJSON();
				   }); 
			   });  
			  
		   });  
		  
	
	  
	  
	  
	  
	  
	  
	  /*
	  $.when(REPORDERS_WAITERS_ARRAY_getJSON()).done(function(){
		  REPORDERS_ARRAY_getJSON();
	   });  
	   */
	 
}



function REPORDERS_ARRAY_getJSON(){
	//REPORDERS_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   "%";   //Acc Filter   NOT USED HERE
	myPostArr[2] =   "%";   //Stage Filter
	myPostArr[3] =    convertHumanToMySqlDate( $('#REPORDERS_DateAsked').val() );
	myPostArr[4] =   $('#REPORDERS_posts').val();
	myPostArr[5] =   $('#REPORDERS_tbl').val();
	myPostArr[6] =   $('#REPORDERS_Waiter').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"422_00",jDataArr:myPostArr},
        success:function(data){
        	REPORDERS_ARRAY = data;
    		REPORDERS_ARRAY_POS = 0;
    		REPORDERS_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function REPORDERS_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPORDERS_Content').html(Div4Html)	
	
	var currArrayLenght = REPORDERS_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="REPORDERS_Par_'+n+'" onClick="REPORDERS_SetSelectedGridPos('+n+');" >';  
		
		
		Div4Html += '<div class="DeliveryAccName"  style="top:2px;">'+ REPORDERS_ARRAY[n][2]+'__Τρ:'+ REPORDERS_ARRAY[n][5]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress"  style="top:19px;">'+ REPORDERS_ARRAY[n][1]+'</div>';
		Div4Html += '<div class="DeliveryAccArea"  style="top:36px;">Σχ:'+ REPORDERS_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryLine4"  style="top:53px;">'+ REPORDERS_ARRAY[n][4]+'</div>';
		
		Div4Html += '<div class="DeliveryAccOLinesBox" style="top:74px;">';
		
		var currOrdSize =  (REPORDERS_ARRAY[n][10]).length;
		for (var ord=0; ord< currOrdSize; ord++) {
			Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
			var currOLitemQTY = Math.round(( parseFloat( REPORDERS_ARRAY[n][10][ord][2] ) )*1000)/1000
			Div4Html += '<div class="DeliveryAccOLinesQty">'+  currOLitemQTY+'</div>';
			Div4Html += '<div class="DeliveryAccOLinesItem">'+ REPORDERS_ARRAY[n][10][ord][1]+'</div>';
			Div4Html += '</div>';
		}//end for ord
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(REPORDERS_ARRAY[n][7])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#REPORDERS_Content").append(Div4Html);
	}

	$('#REPORDERS_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){REPORDERS_ARRAY_POS =0;}	
}


function REPORDERS_SetSelectedGridPos(inVal){
	//alert('Yo! '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	REPORDERS_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#REPORDERS_Par_'+inValStr;
	$('#REPORDERS_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');

	//REPORDERS_WAITERS_ARRAY_ID = REPORDERS_ARRAY[1][REPORDERS_ARRAY_POS][10];
}




function REPORDERS_ARRAY_ZeroInit(){
	REPORDERS_ARRAY_POS = 0;
	REPORDERS_ARRAY[0]  =[];
	REPORDERS_ARRAY[0][1] ='0';
	REPORDERS_ARRAY[0][2] ='1024';
	REPORDERS_ARRAY[0][3] ='0';
	REPORDERS_ARRAY[0][4] ='768';

	REPORDERS_ARRAY[1]  =[];
	REPORDERS_ARRAY[1][0]  =[]; //TABLEs

	REPORDERS_ARRAY[1][0][1] = '-2';  //Table Id 
	REPORDERS_ARRAY[1][0][1] = '';  //Table Name 
	REPORDERS_ARRAY[1][0][2]  = ''; // Table xpos 
	REPORDERS_ARRAY[1][0][3]  = ''; // Table ypos 
	REPORDERS_ARRAY[1][0][4]  = '';  //Table icon 
	REPORDERS_ARRAY[1][0][5] = '-2';   //AccId 
	REPORDERS_ARRAY[1][0][6] = '';   //AccName
	REPORDERS_ARRAY[1][0][7] = '';  // AccDttm
	REPORDERS_ARRAY[1][0][8]  = ''; // AccStage
	REPORDERS_ARRAY[1][0][9]  = '-2'; // AccCustomer
	REPORDERS_ARRAY[1][0][10] = '-2'; // AccWaiterId

	 REPORDERS_ARRAY[2] =[]; // equal to REPORDERS_DETAIL_ARRAY[1] 
	 	 
	 REPORDERS_ARRAY[3] =[]; 
	 REPORDERS_ARRAY[3][0] = [] ; 
	 REPORDERS_ARRAY[3][0][0] =[];   //cust delivery data and other notes
	 REPORDERS_ARRAY[3][0][0][0] = '-1';  // cust id 
	 REPORDERS_ARRAY[3][0][0][1] = '';  // cust Name 
	 REPORDERS_ARRAY[3][0][0][2] = '';  // cust address
	 REPORDERS_ARRAY[3][0][0][3] = '';  // cust area
	 REPORDERS_ARRAY[3][0][0][4] = '0.00';  // acc TOTAL 	
	
	
	
}




function REPORDERS_ARRAY_PrintBtn(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   REPORDERS_ARRAY[REPORDERS_ARRAY_POS][0];
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"REPRINT_ORDER",jDataArr:myPostArr},
        success:function(data){
        		//NOTHING!!!!!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}




//------------------------------------------------------------------------------------------------------------


//----------------------
//REPORDERS_POSTS_ARRAY

function REPORDERS_POSTS_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"420_20",jDataArr:{}},
      success:function(data){
      REPORDERS_POSTS_ARRAY =[];
      REPORDERS_POSTS_ARRAY = data;
      REPORDERS_POSTS_ARRAY_BuildSELECT();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function REPORDERS_POSTS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPORDERS_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< REPORDERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPORDERS_POSTS_ARRAY[i][0]+'">'+REPORDERS_POSTS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPORDERS_postsBox').innerHTML = myHtml;	
	//$( "#REPORDERS_Partype" ).selectmenu();
	
	$('#REPORDERS_posts').unbind('change').change(function() {
		REPORDERS_TABLES_ARRAY_getJSON();
		var ITEMS_itemgroups_NewVal = $( "#ITEMS_itemgroups" ).val();
		ITEMS_CATS_ARRAY_getJSON('1',ITEMS_itemgroups_NewVal);
	});
	
	
}


//--------------------



function REPORDERS_TABLES_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#REPORDERS_posts" ).val();
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"420_30",jDataArr:myPostArr},
      success:function(data){
      REPORDERS_TABLES_ARRAY =[];
      REPORDERS_TABLES_ARRAY = data;
      REPORDERS_TABLES_ARRAY_BuildSELECT();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function REPORDERS_TABLES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPORDERS_tbl">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option>';
	for (var i=0; i< REPORDERS_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPORDERS_TABLES_ARRAY[i][0]+'">'+REPORDERS_TABLES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPORDERS_tblBox').innerHTML = myHtml;	
	//$( "#REPORDERS_Partype" ).selectmenu();
}


//REPORDERS_WAITERS_ARRAY_getJSON


//----------------------

function REPORDERS_WAITERS_ARRAY_getJSON(){
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"902_10",jDataArr:{}},
    success:function(data){
    	REPORDERS_WAITERS_ARRAY =[];
    	REPORDERS_WAITERS_ARRAY = data;
    	REPORDERS_WAITERS_ARRAY_BuildSELECT();
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function REPORDERS_WAITERS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPORDERS_Waiter">';
	myHtml +='<option value="%">All  Waiters</option>';
	for (var i=0; i<REPORDERS_WAITERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPORDERS_WAITERS_ARRAY[i][0]+'">'+REPORDERS_WAITERS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPORDERS_WaiterBox').innerHTML = myHtml;	
	//$( "#REPORDERS_Partype" ).selectmenu();
	

	
}





