//Copyright Droggitis IT Systems


var SLTIMOL_ARRAY = [];
var SLTIMOL_ARRAY_POS ='-1';
var SLTIMOL_ARRAY_ACCID ='-2';
var SLTIMOL_ARRAY_TBLID ='-2';




var SLTIMOL_PARTYPES_ARRAY = [];
var SLTIMOL_POSTS_ARRAY = [];
var SLTIMOL_TABLES_ARRAY = [];


var SLTIMOL_CUSTOMERS_ARRAY = [];

/*
SLTIMOL_ARRAY=[]

SLTIMOL_ARRAY[n][0] parId
SLTIMOL_ARRAY[n][1] pardttm
SLTIMOL_ARRAY[n][2] shortname
SLTIMOL_ARRAY[n][3] relevant
SLTIMOL_ARRAY[n][4] custname
SLTIMOL_ARRAY[n][5] tblName
SLTIMOL_ARRAY[n][6] waitername
SLTIMOL_ARRAY[n][7] Total
SLTIMOL_ARRAY[n][8] NOT USED
SLTIMOL_ARRAY[n][9] NOT USED 
SLTIMOL_ARRAY[n][10] =[]          //parlines

SLTIMOL_ARRAY[n][10][x][0]   parline id  
SLTIMOL_ARRAY[n][10][x][1]   parline itemname  
SLTIMOL_ARRAY[n][10][x][2]   parline qty  
SLTIMOL_ARRAY[n][10][x][3]   parline price 
SLTIMOL_ARRAY[n][10][x][4]   parline isextra  
SLTIMOL_ARRAY[n][10][x][5]   parline fk_orderlines  

*/



$(document).ready(function(){
	
	var SLTIMOL_currHumanDate = getCurrentLocalHumanDate();
	$('#SLTIMOL_DateAsked').val(SLTIMOL_currHumanDate);
	$('#SLTIMOL_ToDateAsked').val(SLTIMOL_currHumanDate);
			
	
	$('#SLTIMOL_BtnRefresh').unbind("click").click(function(event) {
		 // SLTIMOL_Init();
		  SLTIMOL_ARRAY_getJSON();
		});

	

	$('#SLTIMOL_BtnPrint').unbind("click").click(function(event) {
		 
		var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  
		  SLTIMOL_ARRAY_PrintBtn();
		});
	
	
	
	/*
	$('#SLTIMOL_BtnPrint').unbind("click").click(function(event) {
		//POSNEWINV_ARRAY = SLTIMOL_ARRAY;
		//POSNEWVIEW_PASSED_ACCID = SLTIMOL_ARRAY[1][SLTIMOL_ARRAY_POS][5];
		//POSNEWVIEW_PASSED_ACCNAME = SLTIMOL_ARRAY[1][SLTIMOL_ARRAY_POS][1];
		//POSNEWVIEW_PASSED_TBLID	= SLTIMOL_ARRAY[1][SLTIMOL_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		//tab005();
	});
	*/
	
	
	$("#SLTIMOL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#SLTIMOL_ToDateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	
});




function SLTIMOL_Init(){
	 // SLTIMOL_DETAIL_ARRAY_ZERO_Init();
	//SLTIMOL_POSTS_ARRAY_getJSON()
	// SLTIMOL_TABLES_ARRAY_getJSON()
	 
	
	  $.when(SLTIMOL_PARTYPES_ARRAY_getJSON()).done(function(){
		  $.when(SLTIMOL_POSTS_ARRAY_getJSON()).done(function(){
			  $.when(SLTIMOL_TABLES_ARRAY_getJSON()).done(function(){
				  $.when(SLTIMOL_CUSTOMERS_ARRAY_getJSON()).done(function(){
					    SLTIMOL_ARRAY_getJSON();
				   });  
			   });  
			  
		   });  
		  
	   });  
	  

	  
	  /*
	  $.when(SLTIMOL_WAITERS_ARRAY_getJSON()).done(function(){
		  SLTIMOL_ARRAY_getJSON();
	   });  
	   */
	 
}

//---------------------------------------------------------------------------------------------------------------------




function SLTIMOL_CUSTOMERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"105_40",jDataArr:{}},
        success:function(data){
        SLTIMOL_CUSTOMERS_ARRAY =[];
        SLTIMOL_CUSTOMERS_ARRAY = data;
        SLTIMOL_CUSTOMERS_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function SLTIMOL_CUSTOMERS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SLTIMOL_Customer" style="width:240px;">';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΑΡΑΣΤΑΤΙΚΑ</option>';
	for (var i=0; i< SLTIMOL_CUSTOMERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLTIMOL_CUSTOMERS_ARRAY[i][0]+'">'+SLTIMOL_CUSTOMERS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLTIMOL_CustomerBox').innerHTML = myHtml;	
	//$( "#SLTIMOL_Partype" ).selectmenu();
}






//-----------------------------------------------------------------------------------------------------------------
function SLTIMOL_PARTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"105_10",jDataArr:{}},
        success:function(data){
        SLTIMOL_PARTYPES_ARRAY =[];
        SLTIMOL_PARTYPES_ARRAY = data;
        SLTIMOL_PARTYPES_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SLTIMOL_PARTYPES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SLTIMOL_Partype" >';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΑΡΑΣΤΑΤΙΚΑ</option>';
	for (var i=0; i< SLTIMOL_PARTYPES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLTIMOL_PARTYPES_ARRAY[i][0]+'">'+SLTIMOL_PARTYPES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLTIMOL_PartypeBox').innerHTML = myHtml;	
	//$( "#SLTIMOL_Partype" ).selectmenu();
}



//----------------------
//SLTIMOL_POSTS_ARRAY

function SLTIMOL_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"105_20",jDataArr:{}},
        success:function(data){
        SLTIMOL_POSTS_ARRAY =[];
        SLTIMOL_POSTS_ARRAY = data;
        SLTIMOL_POSTS_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SLTIMOL_POSTS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SLTIMOL_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< SLTIMOL_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLTIMOL_POSTS_ARRAY[i][0]+'">'+SLTIMOL_POSTS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLTIMOL_postsBox').innerHTML = myHtml;	
	//$( "#SLTIMOL_Partype" ).selectmenu();
	
	$('#SLTIMOL_posts').unbind('change').change(function() {
		SLTIMOL_TABLES_ARRAY_getJSON();
		var ITEMS_itemgroups_NewVal = $( "#ITEMS_itemgroups" ).val();
		ITEMS_CATS_ARRAY_getJSON('1',ITEMS_itemgroups_NewVal);
	});
	
	
}


//--------------------



function SLTIMOL_TABLES_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#SLTIMOL_posts" ).val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"105_30",jDataArr:myPostArr},
        success:function(data){
        SLTIMOL_TABLES_ARRAY =[];
        SLTIMOL_TABLES_ARRAY = data;
        SLTIMOL_TABLES_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SLTIMOL_TABLES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="SLTIMOL_tbl">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option>';
	for (var i=0; i< SLTIMOL_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLTIMOL_TABLES_ARRAY[i][0]+'">'+SLTIMOL_TABLES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLTIMOL_tblBox').innerHTML = myHtml;	
	//$( "#SLTIMOL_Partype" ).selectmenu();
}




//---------------------









function SLTIMOL_ARRAY_getJSON(){
	//SLTIMOL_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =  $( "#SLTIMOL_Partype" ).val();    //παρτυπε
	myPostArr[2] =   "3";   //Stage Filter
	myPostArr[3] =    convertHumanToMySqlDate( $('#SLTIMOL_DateAsked').val() );
	myPostArr[4] =   $( "#SLTIMOL_posts" ).val();   
	myPostArr[5] =   $( "#SLTIMOL_tbl" ).val();   
	myPostArr[6] =    convertHumanToMySqlDate( $('#SLTIMOL_ToDateAsked').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"105_00",jDataArr:myPostArr},
        success:function(data){
        	SLTIMOL_ARRAY = data;
    		SLTIMOL_ARRAY_POS = 0;
    		SLTIMOL_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function SLTIMOL_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#SLTIMOL_Content').html(Div4Html)	
	
	var currArrayLenght = SLTIMOL_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="SLTIMOL_Par_'+n+'" onClick="SLTIMOL_SetSelectedGridPos('+n+');" >';  
		
		
		Div4Html += '<div class="DeliveryAccName"  style="top:2px;">'+ SLTIMOL_ARRAY[n][2]+'__Τρ:'+ SLTIMOL_ARRAY[n][5]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress" style="top:19px;">'+ SLTIMOL_ARRAY[n][1]+'</div>';
		Div4Html += '<div class="DeliveryAccArea" style="top:36px;">Σχ:'+ SLTIMOL_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryLine4" style="top:53px;">'+ SLTIMOL_ARRAY[n][4]+'</div>';
		
		Div4Html += '<div class="DeliveryAccOLinesBox" style="top:74px;">';
		
		var currOrdSize =  (SLTIMOL_ARRAY[n][10]).length;
		for (var ord=0; ord< currOrdSize; ord++) {
			Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
			var currOLitemQTY = Math.round(( parseFloat( SLTIMOL_ARRAY[n][10][ord][2] ) )*1000)/1000
			Div4Html += '<div class="DeliveryAccOLinesQty">'+  currOLitemQTY+'</div>';
			Div4Html += '<div class="DeliveryAccOLinesItem">'+ SLTIMOL_ARRAY[n][10][ord][1]+'</div>';
			Div4Html += '</div>';
		}//end for ord
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(SLTIMOL_ARRAY[n][7])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#SLTIMOL_Content").append(Div4Html);
	}

	$('#SLTIMOL_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){SLTIMOL_ARRAY_POS =0;}	
}


function SLTIMOL_SetSelectedGridPos(inVal){
	//alert('Selected Arr! '+inVal);
	//alert(print_r(SLTIMOL_ARRAY));
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SLTIMOL_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#SLTIMOL_Par_'+inValStr;
	$('#SLTIMOL_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');

	//SLTIMOL_WAITERS_ARRAY_ID = SLTIMOL_ARRAY[1][SLTIMOL_ARRAY_POS][10];
}




function SLTIMOL_ARRAY_ZeroInit(){
	SLTIMOL_ARRAY_POS = 0;
	SLTIMOL_ARRAY[0]  =[];
	SLTIMOL_ARRAY[0][1] ='0';
	SLTIMOL_ARRAY[0][2] ='1024';
	SLTIMOL_ARRAY[0][3] ='0';
	SLTIMOL_ARRAY[0][4] ='768';

	SLTIMOL_ARRAY[1]  =[];
	SLTIMOL_ARRAY[1][0]  =[]; //TABLEs

	SLTIMOL_ARRAY[1][0][1] = '-2';  //Table Id 
	SLTIMOL_ARRAY[1][0][1] = '';  //Table Name 
	SLTIMOL_ARRAY[1][0][2]  = ''; // Table xpos 
	SLTIMOL_ARRAY[1][0][3]  = ''; // Table ypos 
	SLTIMOL_ARRAY[1][0][4]  = '';  //Table icon 
	SLTIMOL_ARRAY[1][0][5] = '-2';   //AccId 
	SLTIMOL_ARRAY[1][0][6] = '';   //AccName
	SLTIMOL_ARRAY[1][0][7] = '';  // AccDttm
	SLTIMOL_ARRAY[1][0][8]  = ''; // AccStage
	SLTIMOL_ARRAY[1][0][9]  = '-2'; // AccCustomer
	SLTIMOL_ARRAY[1][0][10] = '-2'; // AccWaiterId

	 SLTIMOL_ARRAY[2] =[]; // equal to SLTIMOL_DETAIL_ARRAY[1] 
	 	 
	 SLTIMOL_ARRAY[3] =[]; 
	 SLTIMOL_ARRAY[3][0] = [] ; 
	 SLTIMOL_ARRAY[3][0][0] =[];   //cust delivery data and other notes
	 SLTIMOL_ARRAY[3][0][0][0] = '-1';  // cust id 
	 SLTIMOL_ARRAY[3][0][0][1] = '';  // cust Name 
	 SLTIMOL_ARRAY[3][0][0][2] = '';  // cust address
	 SLTIMOL_ARRAY[3][0][0][3] = '';  // cust area
	 SLTIMOL_ARRAY[3][0][0][4] = '0.00';  // acc TOTAL 	
	
	
	
}




function SLTIMOL_ARRAY_PrintBtn(){
	
	var CurrChosenAction =  $('#SLTIMOL_Action').val();
	
	if(CurrChosenAction=='0'){
		alert('No Action Selected!')
	}else{
		//-------------
		
		if (confirm('Προσοχή!!! Θα πιστωθεί  η επιλεγμένη Απόδειξη και θα  εκδοθεί Τιμολόγιο!')) {
			SLTIMOL_ARRAY_OkBtnGoJSON()
		} else {
		  // Do nothing!
		 // console.log('Thing was not saved to the database.');
		}
		
		
		
		//----------------
	}//end else
	
	
	
	
}



function SLTIMOL_ARRAY_OkBtnGoJSON(){

	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   SLTIMOL_ARRAY[SLTIMOL_ARRAY_POS][0];
	myPostArr[2] =  $('#SLTIMOL_Customer').val();
	myPostArr[3] =  $('#SLTIMOL_APLtoCancel').val();
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"105_00",jDataArr:myPostArr},
        success:function(data){
        		//NOTHING!!!!!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}








