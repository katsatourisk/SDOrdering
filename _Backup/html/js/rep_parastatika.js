//Copyright Droggitis IT Systems


var REPPARASTL_ARRAY = [];
var REPPARASTL_ARRAY_POS ='-1';
var REPPARASTL_ARRAY_ACCID ='-2';
var REPPARASTL_ARRAY_TBLID ='-2';




var REPPARASTL_PARTYPES_ARRAY = [];
var REPPARASTL_POSTS_ARRAY = [];
var REPPARASTL_TABLES_ARRAY = [];


/*
REPPARASTL_ARRAY=[]

REPPARASTL_ARRAY[n][0] parId
REPPARASTL_ARRAY[n][1] pardttm
REPPARASTL_ARRAY[n][2] shortname
REPPARASTL_ARRAY[n][3] relevant
REPPARASTL_ARRAY[n][4] custname
REPPARASTL_ARRAY[n][5] tblName
REPPARASTL_ARRAY[n][6] waitername
REPPARASTL_ARRAY[n][7] Total
REPPARASTL_ARRAY[n][8] NOT USED
REPPARASTL_ARRAY[n][9] NOT USED 
REPPARASTL_ARRAY[n][10] =[]          //parlines

REPPARASTL_ARRAY[n][10][x][0]   parline id  
REPPARASTL_ARRAY[n][10][x][1]   parline itemname  
REPPARASTL_ARRAY[n][10][x][2]   parline qty  
REPPARASTL_ARRAY[n][10][x][3]   parline price 
REPPARASTL_ARRAY[n][10][x][4]   parline isextra  
REPPARASTL_ARRAY[n][10][x][5]   parline fk_orderlines  

*/



$(document).ready(function(){
	
	var REPPARASTL_currHumanDate = getCurrentLocalHumanDate();
	$('#REPPARASTL_DateAsked').val(REPPARASTL_currHumanDate);
	$('#REPPARASTL_ToDateAsked').val(REPPARASTL_currHumanDate);
			
	
	$('#REPPARASTL_BtnRefresh').unbind("click").click(function(event) {
		 // REPPARASTL_Init();
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  REPPARASTL_ARRAY_getJSON();
		});

	

	$('#REPPARASTL_BtnPrint').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  REPPARASTL_ARRAY_PrintBtn();
		});
	
	
	
	/*
	$('#REPPARASTL_BtnPrint').unbind("click").click(function(event) {
		//POSNEWINV_ARRAY = REPPARASTL_ARRAY;
		//POSNEWVIEW_PASSED_ACCID = REPPARASTL_ARRAY[1][REPPARASTL_ARRAY_POS][5];
		//POSNEWVIEW_PASSED_ACCNAME = REPPARASTL_ARRAY[1][REPPARASTL_ARRAY_POS][1];
		//POSNEWVIEW_PASSED_TBLID	= REPPARASTL_ARRAY[1][REPPARASTL_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		//tab005();
	});
	*/
	
	
	$("#REPPARASTL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
	
});




function REPPARASTL_Init(){
	 // REPPARASTL_DETAIL_ARRAY_ZERO_Init();
	//REPPARASTL_POSTS_ARRAY_getJSON()
	// REPPARASTL_TABLES_ARRAY_getJSON()
	 
	
	  $.when(REPPARASTL_PARTYPES_ARRAY_getJSON()).done(function(){
		  $.when(REPPARASTL_POSTS_ARRAY_getJSON()).done(function(){
			  $.when(REPPARASTL_TABLES_ARRAY_getJSON()).done(function(){
				    REPPARASTL_ARRAY_getJSON();
			   });  
			  
		   });  
		  
	   });  
	  

	  
	  /*
	  $.when(REPPARASTL_WAITERS_ARRAY_getJSON()).done(function(){
		  REPPARASTL_ARRAY_getJSON();
	   });  
	   */
	 
}


function REPPARASTL_PARTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"420_10",jDataArr:{}},
        success:function(data){
        REPPARASTL_PARTYPES_ARRAY =[];
        REPPARASTL_PARTYPES_ARRAY = data;
        REPPARASTL_PARTYPES_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPPARASTL_PARTYPES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPPARASTL_Partype">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΑΡΑΣΤΑΤΙΚΑ</option>';
	for (var i=0; i< REPPARASTL_PARTYPES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPPARASTL_PARTYPES_ARRAY[i][0]+'">'+REPPARASTL_PARTYPES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPPARASTL_PartypeBox').innerHTML = myHtml;	
	//$( "#REPPARASTL_Partype" ).selectmenu();
}



//----------------------
//REPPARASTL_POSTS_ARRAY

function REPPARASTL_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"420_20",jDataArr:{}},
        success:function(data){
        REPPARASTL_POSTS_ARRAY =[];
        REPPARASTL_POSTS_ARRAY = data;
        REPPARASTL_POSTS_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPPARASTL_POSTS_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPPARASTL_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< REPPARASTL_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPPARASTL_POSTS_ARRAY[i][0]+'">'+REPPARASTL_POSTS_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPPARASTL_postsBox').innerHTML = myHtml;	
	//$( "#REPPARASTL_Partype" ).selectmenu();
	
	$('#REPPARASTL_posts').unbind('change').change(function() {
		REPPARASTL_TABLES_ARRAY_getJSON();
		var ITEMS_itemgroups_NewVal = $( "#ITEMS_itemgroups" ).val();
		ITEMS_CATS_ARRAY_getJSON('1',ITEMS_itemgroups_NewVal);
	});
	
	
}


//--------------------



function REPPARASTL_TABLES_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#REPPARASTL_posts" ).val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"420_30",jDataArr:myPostArr},
        success:function(data){
        REPPARASTL_TABLES_ARRAY =[];
        REPPARASTL_TABLES_ARRAY = data;
        REPPARASTL_TABLES_ARRAY_BuildSELECT();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function REPPARASTL_TABLES_ARRAY_BuildSELECT(){
	var myHtml = '<SELECT id="REPPARASTL_tbl">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option>';
	for (var i=0; i< REPPARASTL_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REPPARASTL_TABLES_ARRAY[i][0]+'">'+REPPARASTL_TABLES_ARRAY[i][1]+'</option>';
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REPPARASTL_tblBox').innerHTML = myHtml;	
	//$( "#REPPARASTL_Partype" ).selectmenu();
}




//---------------------









function REPPARASTL_ARRAY_getJSON(){
	//REPPARASTL_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =  $( "#REPPARASTL_Partype" ).val();    //παρτυπε
	myPostArr[2] =   "%";   //Stage Filter
	myPostArr[3] =    convertHumanToMySqlDate( $('#REPPARASTL_DateAsked').val() );
	myPostArr[4] =   $( "#REPPARASTL_posts" ).val();   
	myPostArr[5] =   $( "#REPPARASTL_tbl" ).val();   
	myPostArr[6] =    convertHumanToMySqlDate( $('#REPPARASTL_ToDateAsked').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"420_00",jDataArr:myPostArr},
        success:function(data){
        	REPPARASTL_ARRAY = data;
    		REPPARASTL_ARRAY_POS = 0;
    		REPPARASTL_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function REPPARASTL_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#REPPARASTL_Content').html(Div4Html)	
	
	var currArrayLenght = REPPARASTL_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="REPPARASTL_Par_'+n+'" onClick="REPPARASTL_SetSelectedGridPos('+n+');" >';  
		
		
		Div4Html += '<div class="DeliveryAccName"  style="top:2px;">'+ REPPARASTL_ARRAY[n][2]+'__Τρ:'+ REPPARASTL_ARRAY[n][5]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress" style="top:19px;">'+ REPPARASTL_ARRAY[n][1]+'</div>';
		Div4Html += '<div class="DeliveryAccArea" style="top:36px;">Σχ:'+ REPPARASTL_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryLine4" style="top:53px;">'+ REPPARASTL_ARRAY[n][4]+'</div>';
		
		Div4Html += '<div class="DeliveryAccOLinesBox" style="top:74px;">';
		
		var currOrdSize =  (REPPARASTL_ARRAY[n][10]).length;
		for (var ord=0; ord< currOrdSize; ord++) {
			Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
			var currOLitemQTY = Math.round(( parseFloat( REPPARASTL_ARRAY[n][10][ord][2] ) )*1000)/1000
			Div4Html += '<div class="DeliveryAccOLinesQty">'+  currOLitemQTY+'</div>';
			Div4Html += '<div class="DeliveryAccOLinesItem">'+ REPPARASTL_ARRAY[n][10][ord][1]+'</div>';
			Div4Html += '</div>';
		}//end for ord
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(REPPARASTL_ARRAY[n][7])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#REPPARASTL_Content").append(Div4Html);
	}

	$('#REPPARASTL_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){REPPARASTL_ARRAY_POS =0;}	
}


function REPPARASTL_SetSelectedGridPos(inVal){
	//alert('Selected Arr! '+inVal);
	//alert(print_r(REPPARASTL_ARRAY));
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	REPPARASTL_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#REPPARASTL_Par_'+inValStr;
	$('#REPPARASTL_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');

	//REPPARASTL_WAITERS_ARRAY_ID = REPPARASTL_ARRAY[1][REPPARASTL_ARRAY_POS][10];
}




function REPPARASTL_ARRAY_ZeroInit(){
	REPPARASTL_ARRAY_POS = 0;
	REPPARASTL_ARRAY[0]  =[];
	REPPARASTL_ARRAY[0][1] ='0';
	REPPARASTL_ARRAY[0][2] ='1024';
	REPPARASTL_ARRAY[0][3] ='0';
	REPPARASTL_ARRAY[0][4] ='768';

	REPPARASTL_ARRAY[1]  =[];
	REPPARASTL_ARRAY[1][0]  =[]; //TABLEs

	REPPARASTL_ARRAY[1][0][1] = '-2';  //Table Id 
	REPPARASTL_ARRAY[1][0][1] = '';  //Table Name 
	REPPARASTL_ARRAY[1][0][2]  = ''; // Table xpos 
	REPPARASTL_ARRAY[1][0][3]  = ''; // Table ypos 
	REPPARASTL_ARRAY[1][0][4]  = '';  //Table icon 
	REPPARASTL_ARRAY[1][0][5] = '-2';   //AccId 
	REPPARASTL_ARRAY[1][0][6] = '';   //AccName
	REPPARASTL_ARRAY[1][0][7] = '';  // AccDttm
	REPPARASTL_ARRAY[1][0][8]  = ''; // AccStage
	REPPARASTL_ARRAY[1][0][9]  = '-2'; // AccCustomer
	REPPARASTL_ARRAY[1][0][10] = '-2'; // AccWaiterId

	 REPPARASTL_ARRAY[2] =[]; // equal to REPPARASTL_DETAIL_ARRAY[1] 
	 	 
	 REPPARASTL_ARRAY[3] =[]; 
	 REPPARASTL_ARRAY[3][0] = [] ; 
	 REPPARASTL_ARRAY[3][0][0] =[];   //cust delivery data and other notes
	 REPPARASTL_ARRAY[3][0][0][0] = '-1';  // cust id 
	 REPPARASTL_ARRAY[3][0][0][1] = '';  // cust Name 
	 REPPARASTL_ARRAY[3][0][0][2] = '';  // cust address
	 REPPARASTL_ARRAY[3][0][0][3] = '';  // cust area
	 REPPARASTL_ARRAY[3][0][0][4] = '0.00';  // acc TOTAL 	
	
	
	
}




function REPPARASTL_ARRAY_PrintBtn(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   REPPARASTL_ARRAY[REPPARASTL_ARRAY_POS][0];
	myPostArr[2] =  $('#REPPARASTL_TargetPr').val();
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"420_00",jDataArr:myPostArr},
        success:function(data){
        		//NOTHING!!!!!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}









