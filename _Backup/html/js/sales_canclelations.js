//Copyright Droggitis IT Systems


var SALESCANCEL_ARRAY = new Array();
var SALESCANCEL_ARRAY_POS ='-1';
var SALESCANCEL_ARRAY_ACCID ='-2';
var SALESCANCEL_ARRAY_TBLID ='-2';


var SALESCANCEL_ParSeires_ARRAY = [];
var SALESCANCEL_POSTS_ARRAY = [];
var SALESCANCEL_TABLES_ARRAY = [];






/*
SALESCANCEL_ARRAY=[]

SALESCANCEL_ARRAY[n][0] parId
SALESCANCEL_ARRAY[n][1] pardttm
SALESCANCEL_ARRAY[n][2] shortname
SALESCANCEL_ARRAY[n][3] relevant
SALESCANCEL_ARRAY[n][4] custname
SALESCANCEL_ARRAY[n][5] tblName
SALESCANCEL_ARRAY[n][6] waitername
SALESCANCEL_ARRAY[n][7] Total
SALESCANCEL_ARRAY[n][8] NOT USED
SALESCANCEL_ARRAY[n][9] NOT USED 
SALESCANCEL_ARRAY[n][10] =[]          //parlines

SALESCANCEL_ARRAY[n][10][x][0]   parline id  
SALESCANCEL_ARRAY[n][10][x][1]   parline itemname  
SALESCANCEL_ARRAY[n][10][x][2]   parline qty  
SALESCANCEL_ARRAY[n][10][x][3]   parline price 
SALESCANCEL_ARRAY[n][10][x][4]   parline isextra  
SALESCANCEL_ARRAY[n][10][x][5]   parline fk_orderlines  

*/



$(document).ready(function(){
	
	var SALESCANCEL_currHumanDate = getCurrentLocalHumanDate();
	$('#SALESCANCEL_DateAsked').val(SALESCANCEL_currHumanDate);
	$('#SALESCANCEL_ToDateAsked').val(SALESCANCEL_currHumanDate);
			
	
	$('#SALESCANCEL_BtnRefresh').unbind("click").click(function(event) {
		  SALESCANCEL_ARRAY_getJSON();
		});

	
	$('#SALESCANCEL_BtnTrash').dblclick(false);

	$('#SALESCANCEL_BtnTrash').unbind("click").click(function(event) {
		
		var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  
		  SALESCANCEL_ARRAY_TrashBtn();
		});
	
	
	
	/*
	$('#SALESCANCEL_BtnPrint').unbind("click").click(function(event) {
		//POSNEWINV_ARRAY = SALESCANCEL_ARRAY;
		//POSNEWVIEW_PASSED_ACCID = SALESCANCEL_ARRAY[1][SALESCANCEL_ARRAY_POS][5];
		//POSNEWVIEW_PASSED_ACCNAME = SALESCANCEL_ARRAY[1][SALESCANCEL_ARRAY_POS][1];
		//POSNEWVIEW_PASSED_TBLID	= SALESCANCEL_ARRAY[1][SALESCANCEL_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		//tab005();
	});
	*/
	
	
	$("#SALESCANCEL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#SALESCANCEL_ToDateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	
});




function SALESCANCEL_Init(){
	
	
	
	  $.when(SALESCANCEL_ParSeires_ARRAY_getJSON()).done(function(){
		  $.when(SALESCANCEL_POSTS_ARRAY_getJSON()).done(function(){
			  $.when(SALESCANCEL_TABLES_ARRAY_getJSON()).done(function(){
					  SALESCANCEL_ARRAY_getJSON();
				   });  
			   });  
			  
		   });  

}





//-----------------------------------------------------------------------------------------------------------------
function SALESCANCEL_ParSeires_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =    convertHumanToMySqlDate( $('#SALESCANCEL_DateAsked').val() );
	myPostArr[2] =    convertHumanToMySqlDate( $('#SALESCANCEL_ToDateAsked').val() );
		
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"130_10",jDataArr:{}},
      success:function(data){
      SALESCANCEL_ParSeires_ARRAY =[];
      SALESCANCEL_ParSeires_ARRAY = data;
      SALESCANCEL_ParSeires_ARRAY_BuildSELECT();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function SALESCANCEL_ParSeires_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SALESCANCEL_ParSeira" >';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΑΡΑΣΤΑΤΙΚΑ</option>';
	for (var i=0; i< SALESCANCEL_ParSeires_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESCANCEL_ParSeires_ARRAY[i][0]+'">'+SALESCANCEL_ParSeires_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESCANCEL_ParSeiraBox').innerHTML = myHtml;	
	//$( "#SALESCANCEL_ParSeira" ).selectmenu();
}



//----------------------
//SALESCANCEL_POSTS_ARRAY

function SALESCANCEL_POSTS_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"105_20",jDataArr:{}},
      success:function(data){
      SALESCANCEL_POSTS_ARRAY =[];
      SALESCANCEL_POSTS_ARRAY = data;
      SALESCANCEL_POSTS_ARRAY_BuildSELECT();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function SALESCANCEL_POSTS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SALESCANCEL_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< SALESCANCEL_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESCANCEL_POSTS_ARRAY[i][0]+'">'+SALESCANCEL_POSTS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESCANCEL_postsBox').innerHTML = myHtml;	
	//$( "#SALESCANCEL_ParSeira" ).selectmenu();
	
	$('#SALESCANCEL_posts').unbind('change').change(function() {
		SALESCANCEL_TABLES_ARRAY_getJSON();
		var ITEMS_itemgroups_NewVal = $( "#ITEMS_itemgroups" ).val();
		ITEMS_CATS_ARRAY_getJSON('1',ITEMS_itemgroups_NewVal);
	});
	
	
}


//--------------------



function SALESCANCEL_TABLES_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#SALESCANCEL_posts" ).val();
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"105_30",jDataArr:myPostArr},
      success:function(data){
      SALESCANCEL_TABLES_ARRAY =[];
      SALESCANCEL_TABLES_ARRAY = data;
      SALESCANCEL_TABLES_ARRAY_BuildSELECT();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function SALESCANCEL_TABLES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SALESCANCEL_tbl">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option>';
	for (var i=0; i< SALESCANCEL_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESCANCEL_TABLES_ARRAY[i][0]+'">'+SALESCANCEL_TABLES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESCANCEL_tblBox').innerHTML = myHtml;	
	//$( "#SALESCANCEL_ParSeira" ).selectmenu();
}




//---------------------






function SALESCANCEL_ARRAY_getJSON(){
	//SALESCANCEL_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =    convertHumanToMySqlDate( $('#SALESCANCEL_DateAsked').val() );
	myPostArr[2] =    convertHumanToMySqlDate( $('#SALESCANCEL_ToDateAsked').val() );
	myPostArr[3] =   $( "#SALESCANCEL_posts" ).val();   
	myPostArr[4] =   $( "#SALESCANCEL_tbl" ).val();   
	myPostArr[5] =   $( "#SALESCANCEL_ParSeira" ).val();   
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"130_00",jDataArr:myPostArr},
        success:function(data){
        	SALESCANCEL_ARRAY = data;
    		SALESCANCEL_ARRAY_POS = 0;
    		SALESCANCEL_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function SALESCANCEL_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#SALESCANCEL_Content').html(Div4Html)	
	
	var currArrayLenght = SALESCANCEL_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="SALESCANCEL_Par_'+n+'" onClick="SALESCANCEL_SetSelectedGridPos('+n+');" >';  
		
		
		Div4Html += '<div class="DeliveryAccName"   style="top:2px;">'+ SALESCANCEL_ARRAY[n][2]+'__Τρ:'+ SALESCANCEL_ARRAY[n][5]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress" style="top:19px;">'+ SALESCANCEL_ARRAY[n][1]+'</div>';
		Div4Html += '<div class="DeliveryAccArea"  style="top:36px;">Σχ:'+ SALESCANCEL_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryLine4"  style="top:53px;">'+ SALESCANCEL_ARRAY[n][4]+'</div>';
		
		Div4Html += '<div class="DeliveryAccOLinesBox" style="top:74px;">';
		
		var currOrdSize =  (SALESCANCEL_ARRAY[n][10]).length;
		for (var ord=0; ord< currOrdSize; ord++) {
			Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
			var currOLitemQTY = Math.round(( parseFloat( SALESCANCEL_ARRAY[n][10][ord][2] ) )*1000)/1000
			Div4Html += '<div class="DeliveryAccOLinesQty">'+  currOLitemQTY+'</div>';
			Div4Html += '<div class="DeliveryAccOLinesItem">'+ SALESCANCEL_ARRAY[n][10][ord][1]+'</div>';
			Div4Html += '</div>';
		}//end for ord
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(SALESCANCEL_ARRAY[n][7])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#SALESCANCEL_Content").append(Div4Html);
	}

	$('#SALESCANCEL_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){SALESCANCEL_ARRAY_POS =0;}	
}


function SALESCANCEL_SetSelectedGridPos(inVal){
	//alert('Yo! '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALESCANCEL_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#SALESCANCEL_Par_'+inValStr;
	$('#SALESCANCEL_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');

	SALESCANCEL_WAITERS_ARRAY_ID = SALESCANCEL_ARRAY[1][SALESCANCEL_ARRAY_POS][10];
}




function SALESCANCEL_ARRAY_ZeroInit(){
	SALESCANCEL_ARRAY_POS = 0;
	SALESCANCEL_ARRAY[0]  =[];
	SALESCANCEL_ARRAY[0][1] ='0';
	SALESCANCEL_ARRAY[0][2] ='1024';
	SALESCANCEL_ARRAY[0][3] ='0';
	SALESCANCEL_ARRAY[0][4] ='768';

	SALESCANCEL_ARRAY[1]  =[];
	SALESCANCEL_ARRAY[1][0]  =[]; //TABLEs

	SALESCANCEL_ARRAY[1][0][1] = '-2';  //Table Id 
	SALESCANCEL_ARRAY[1][0][1] = '';  //Table Name 
	SALESCANCEL_ARRAY[1][0][2]  = ''; // Table xpos 
	SALESCANCEL_ARRAY[1][0][3]  = ''; // Table ypos 
	SALESCANCEL_ARRAY[1][0][4]  = '';  //Table icon 
	SALESCANCEL_ARRAY[1][0][5] = '-2';   //AccId 
	SALESCANCEL_ARRAY[1][0][6] = '';   //AccName
	SALESCANCEL_ARRAY[1][0][7] = '';  // AccDttm
	SALESCANCEL_ARRAY[1][0][8]  = ''; // AccStage
	SALESCANCEL_ARRAY[1][0][9]  = '-2'; // AccCustomer
	SALESCANCEL_ARRAY[1][0][10] = '-2'; // AccWaiterId

	 SALESCANCEL_ARRAY[2] =[]; // equal to SALESCANCEL_DETAIL_ARRAY[1] 
	 	 
	 SALESCANCEL_ARRAY[3] =[]; 
	 SALESCANCEL_ARRAY[3][0] = [] ; 
	 SALESCANCEL_ARRAY[3][0][0] =[];   //cust delivery data and other notes
	 SALESCANCEL_ARRAY[3][0][0][0] = '-1';  // cust id 
	 SALESCANCEL_ARRAY[3][0][0][1] = '';  // cust Name 
	 SALESCANCEL_ARRAY[3][0][0][2] = '';  // cust address
	 SALESCANCEL_ARRAY[3][0][0][3] = '';  // cust area
	 SALESCANCEL_ARRAY[3][0][0][4] = '0.00';  // acc TOTAL 	
	
	
	
}












function SALESCANCEL_ARRAY_TrashBtn(){
	
    var CurrChosenAction =  $('#SALESCANCEL_Action').val();
	
	if(CurrChosenAction=='0'){
		alert('No Action Selected!')
	}else{
		//-------------
		
		if (confirm('Θα Εκδοθεί Ακυρωτικό-Πιστωτικό για το επιλεγμένο παραστατικό. Προχωρήστε με ΠΡΟΣΟΧΗ!!!!')) {
			SALESCANCEL_ARRAY_OKgotoJSON();
		} else {
		  // Do nothing!
		 // console.log('Thing was not saved to the database.');
		}
		
		
		//----------------
	}//end else
	
	
}







function SALESCANCEL_ARRAY_OKgotoJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   SALESCANCEL_ARRAY[SALESCANCEL_ARRAY_POS][0];
	myPostArr[2] =  $('#SALESCANCEL_APLtoCancel').val();
	
	
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_94",jDataArr:myPostArr},
        success:function(data){
        		//NOTHING!!!!!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}










