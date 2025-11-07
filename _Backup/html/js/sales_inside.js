//Copyright Droggitis IT Systems


var SALES1_ARRAY = [];
var SALES1_ARRAY_POS ='-1';

var SALES1_POSTS_ARRAY = [];
var SALES1_DETAIL_ARRAY = [];


var SALES1_STATS_ARRAY = [];
var SALES1_ITEMGROUPS_ARRAY = [];

var SALES1_xDiff = 0;
var SALES1_yDiff = 0;



/*   DO NOT DELETE!!!!!!!
 * 
------- OVERVIEW ---------------------------------------------
SALES1_ARRAY
SALES1_ARRAY[1][n]  - >  Table   Data 
SALES1_ARRAY[2][n]  - >  SALES1_DETAIL_ARRAY[1] 
SALES1_ARRAY[3][n]  ->   cust delivery data and other notes
SALES1_ARRAY[4][n]  ->   acc delay data and other notes
SALES1_ARRAY[5]  -> USERID
      DEPRICIATED -->>>>>>   SALES1_ARRAY[6]   -> POSNEW_PASSED_CUSTOMERID*    ???????????????
  
 * 


SALES1_DETAIL_ARRAY         array()
SALES1_DETAIL_ARRAY[0]     array() //GENERAL INFO
SALES1_DETAIL_ARRAY[1]        array() //Orders         ALSO REFERED LATER   AS       POSNEW_ARRAY*
SALES1_DETAIL_ARRAY[1][x][7]  array() // Orderlines           
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r]  Orderline Remarks
SALES1_DETAIL_ARRAY[2]              array() //Custom Requests            
SALES1_DETAIL_ARRAY[2][0]        POSNEWINV_PARGROUPS_ARRAY_ID        
SALES1_DETAIL_ARRAY[3]  = []  //PAYMENTS ARRAY
 
 
 
* 
* 
//====================================================================== 
SALES1_ARRAY[0]  //GENELAR SALE1 INFO
SALES1_ARRAY[0][1] min xpos
SALES1_ARRAY[0][2] max xpos
SALES1_ARRAY[0][3] min ypos
SALES1_ARRAY[0][4] max ypos



SALES1_ARRAY[1][n]  //TABLEs

SALES1_ARRAY[1][n][1]  Table Id 
SALES1_ARRAY[1][n][1]  Table Name 
SALES1_ARRAY[1][n][2]  Table xpos 
SALES1_ARRAY[1][n][3]  Table ypos 
SALES1_ARRAY[1][n][4]  Table icon 
SALES1_ARRAY[1][n][5]  AccId
SALES1_ARRAY[1][n][6]  AccName
SALES1_ARRAY[1][n][7]  AccDttm
SALES1_ARRAY[1][n][8]  AccStage
SALES1_ARRAY[1][n][9]  AccCustomer
SALES1_ARRAY[1][n][10] AccWaiterId
SALES1_ARRAY[1][n][11] AccNotes


SALES1_ARRAY[1][n][12] AccIsToPayCash
SALES1_ARRAY[1][n][13] AccIsToPayCard
SALES1_ARRAY[1][n][14] AccIsAlreadyPayed
SALES1_ARRAY[1][n][15] AccUserChosenParGroupId  default 0


 SALES1_ARRAY[2][n]     ====>>>>>       equal to SALES1_DETAIL_ARRAY[1] 
 
 
 
>>>> ONLY FOR DELIVERY!!! >>>> 
 
 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n]     cust delivery data and other notes
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][0]  cust id 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][1]  cust Name 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][2]  cust address
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][3]  cust area
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][4]  isFutureOrder 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3[n][5]  pickedByCustomer
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][6]  begindttm
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][7]  FutureOrder Seconds To Begin
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[3][n][8]  acc TOTAL 



>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n]     acc delay data and other notes
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n][0]  acc id 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n][1]  acc delay seconds 
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n][2]  acc yellow
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n][3]  acc orange
>>>> ONLY FOR DELIVERY!!! >>>>  SALES1_ARRAY[4][n][4]  acc red 



 SALES1_ARRAY[5]   //USERID
 DEPRICIATED -->>>>>>  SALES1_ARRAY[6]   //POSNEW_PASSED_CUSTOMERID


 
 
 
 
 
 


 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
//################################################################################
//  THIS GOES INT JDATAIN 01_10   AND 001_30  etc


SALES1_DETAIL_ARRAY         array()
SALES1_DETAIL_ARRAY[0]     array() //GENERAL INFO
SALES1_DETAIL_ARRAY[0][0] AccId
SALES1_DETAIL_ARRAY[0][1] AccName
SALES1_DETAIL_ARRAY[0][2] AccStage
SALES1_DETAIL_ARRAY[0][3] AccDttm
SALES1_DETAIL_ARRAY[0][4] TblId
SALES1_DETAIL_ARRAY[0][5] chargeWaiterId
SALES1_DETAIL_ARRAY[0][6] AccTotal
SALES1_DETAIL_ARRAY[0][7] AccBalance
SALES1_DETAIL_ARRAY[0][8] CustId
SALES1_DETAIL_ARRAY[0][9] CustName
SALES1_DETAIL_ARRAY[0][10] UserTypedNotes
SALES1_DETAIL_ARRAY[0][11] POSNEW_isFututeDttm
SALES1_DETAIL_ARRAY[0][12] POSNEW_PickeByCustomer
SALES1_DETAIL_ARRAY[0][13] POSNEW_FututeDttm
SALES1_DETAIL_ARRAY[0][14] //WAITERID
SALES1_DETAIL_ARRAY[0][15]    -->>  UserId 2023-08-21

//################################################################################
SALES1_DETAIL_ARRAY[1]        array() //Orders               
//...................................................................................................................ALSO REFERED LATER   AS       POSNEW_ARRAY


SALES1_DETAIL_ARRAY[1][x][0]  orderId                             
SALES1_DETAIL_ARRAY[1][x][1]  orderDttm
SALES1_DETAIL_ARRAY[1][x][2]  orderStage
SALES1_DETAIL_ARRAY[1][x][3]  orderWaiterId
SALES1_DETAIL_ARRAY[1][x][4]  orderWaiterName
SALES1_DETAIL_ARRAY[1][x][5]  NULL  
SALES1_DETAIL_ARRAY[1][x][6]  NULL


SALES1_DETAIL_ARRAY[1][x][7]  array() // Orderlines                                               
SALES1_DETAIL_ARRAY[1][x][7][ol][0]   ordlnId
SALES1_DETAIL_ARRAY[1][x][7][ol][1]   ordln itemId
SALES1_DETAIL_ARRAY[1][x][7][ol][2]   ordln itemName
SALES1_DETAIL_ARRAY[1][x][7][ol][3]   ordln qty
SALES1_DETAIL_ARRAY[1][x][7][ol][4]   ordln price
SALES1_DETAIL_ARRAY[1][x][7][ol][5]   ordln stage
SALES1_DETAIL_ARRAY[1][x][7][ol][6]   ordln srvOrderId
SALES1_DETAIL_ARRAY[1][x][7][ol][7]   ordln srvOrderName
SALES1_DETAIL_ARRAY[1][x][7][ol][8]   pricelist Id
SALES1_DETAIL_ARRAY[1][x][7][ol][9]   mmid                                                               <<NEW
SALES1_DETAIL_ARRAY[1][x][7][ol][10]   array() // Orderline Remarks
SALES1_DETAIL_ARRAY[1][x][7][ol][11]   mm_mults_remarks                                 <<NEW





SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][0]  con Id
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][1]  con Name
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][2]  con qty
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][3]  con Price
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][4]  con fk_RemarkMult
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][5]  con fk_RemarkMult NAME
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][6]  con fk_Remarks ID
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][7]  price of qty=1
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][8]  mmid                                                               <<NEW
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][9]  pricemult                                                               <<NEW



SALES1_DETAIL_ARRAY[1][x][8]  
SALES1_DETAIL_ARRAY[1][x][9]  CUST ID


SALES1_DETAIL_ARRAY[2]              array() //Custom Requests            
SALES1_DETAIL_ARRAY[2][0]        POSNEWINV_PARGROUPS_ARRAY_ID        //Asked    From User 



SALES1_DETAIL_ARRAY[3]  = []  //PAYMENTS ARRAY
SALES1_DETAIL_ARRAY[3][n][0]    //type id
SALES1_DETAIL_ARRAY[3][n][1]    //type name
SALES1_DETAIL_ARRAY[3][n][2]    // ammount
SALES1_DETAIL_ARRAY[3][n][3]    //tips 
SALES1_DETAIL_ARRAY[3][n][5]    // pay waiter id
SALES1_DETAIL_ARRAY[3][n][6]    // pay waitername
  





STAGES:
1-order    2-tem,p apodeixi      3-final apodeixi     4-delivered         7-pistotiko ekptosis      8- pistotiko epistrofis      9-akyrotiko



 */





$(document).ready(function(){
	INTERVAL_OKTOGO = 1;
	
	
	$('#SALES1_BtnRefresh').dblclick(false);

	$('#SALES1_BtnRefresh').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SALES1_ARRAY_getJSON();
		  INTERVAL_OKTOGO = 1;
		});

	
	

	
	

	$('#SALES1_BtnAdd').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			POSNEW_PASSED_ACCID = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
			POSNEW_PASSED_ACCNAME = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
			POSNEW_PASSED_TBLID	= SALES1_ARRAY[1][SALES1_ARRAY_POS][0];
			POSNEW_PASSED_SALESMODE = '1';
			//alert('POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
			tab001();
		});
	
	
	$('#SALES1_BtnReceipt').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		//POSNEWINV_ARRAY = SALES1_ARRAY;
		POSNEWINV_PASSED_ACCID = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
		POSNEWINV_PASSED_ACCNAME = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
		POSNEWINV_PASSED_TBLID	= SALES1_ARRAY[1][SALES1_ARRAY_POS][0];
		POSNEWINV_PASSED_SALESMODE = '1';
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		tab003();
	});
	
	$('#SALES1_BtnPayment').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		//POSNEWINV_ARRAY = SALES1_ARRAY;
		POSNEWPAY_PASSED_ACCID = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
		POSNEWPAY_PASSED_ACCNAME = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
		POSNEWPAY_PASSED_TBLID	= SALES1_ARRAY[1][SALES1_ARRAY_POS][0];
		POSNEWPAY_PASSED_SALESMODE = '1';
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		
		if(TAMEIAKH_CONNECTED==1 && SALES1_DETAIL_ARRAY[0][2]==2){
			 tab004();
		}
		
		if(TAMEIAKH_CONNECTED==1 && SALES1_DETAIL_ARRAY[0][2]!=2){
			 alert('Παρακαλώ Εκδώστε Τα Εκκρεμή Προσωρικά Παραστατικα!')
		}
		
		
		if(TAMEIAKH_CONNECTED==0){
			 tab004();
		}
		

	});
	
	
	$('#SALES1_BtnPrint').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		//POSNEWINV_ARRAY = SALES1_ARRAY;
		POSNEWVIEW_PASSED_ACCID = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
		POSNEWVIEW_PASSED_ACCNAME = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
		POSNEWVIEW_PASSED_TBLID	= SALES1_ARRAY[1][SALES1_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		tab005();
	});
	
	
	
	
	/*
	$('#SALES1_BtnCustomer').unbind("click").click(function(event) {
		$("#sales_inside").hide(); 	
		RSYSTEM_REQUEST = "POSSALES1_SELECTCUSTOMER";
		tab300();
	});
	*/
	
	
	
	

	$('#SALES1_BtnNoTblAccount').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		//$("#sales_inside").hide(); 	
		//RSYSTEM_REQUEST = "POSSALES1_SELECTCUSTOMER";
		tab008d();
	});
	
	
	
	
	
	$('#SALES1_BtnMoveTbl').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		//POSNEWINV_ARRAY = SALES1_ARRAY;
		POSNEWTBLMV_PASSED_ACCID = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
		POSNEWTBLMV_PASSED_ACCNAME = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
		POSNEWTBLMV_PASSED_TBLID	= SALES1_ARRAY[1][SALES1_ARRAY_POS][0];
		//alert('003 POSNEW_PASSED_ACCID: '+ POSNEW_PASSED_ACCID+'    POSNEW_PASSED_TBLID:'+POSNEW_PASSED_TBLID);
		//alert('Yo!');
		tab006();
	});
	
	
	
	$('#SALES1_BtnNote').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		tab007();
	});
	
	$('#SALES1_BtnReceiptall').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		tab008();
	});
	
	$('#SALES1_BtnPayAll').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		tab008a();
	});
	
	$('#SALES1_ChangeWaiter').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		tab008b();
	});
	
	

	$('#SALES1_BtnStats').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		INTERVAL_OKTOGO = 0;
		SALES1_ITEMGROUPS_ARRAY_getJSON();
		/*
		 $.when(SALES1_ITEMGROUPS_ARRAY_getJSON()).done(function(){
			 SALES1_STATS_ARRAY_getJSON();
		   });  
		  INTERVAL_OKTOGO = 1;
		  */
	});
	
	
	
	$('#SALES1_Content').unbind("click").click(function(event) {
		$("#MenuContainer").hide(); 
	});
	
	
	
	
	 setInterval(SALES1_RefreshInterval, 120000);
	
	
	
});



function SALES1_RefreshInterval(){
	if(INTERVAL_OKTOGO==1){SALES1_ARRAY_getJSON();}
}




function SALES1_Init(){
	
	//alert('SALES1_Init');
	
	  SALES1_DETAIL_ARRAY_ZERO_Init();
	  INTERVAL_OKTOGO = 1;
	  
	  $.when(SALES1_POSTS_ARRAY_getJSON()).done(function(){
		  SALES1_ARRAY_getJSON();
	   });  
	  

	  
	  if(RSYSTEM_REQUEST == "POSSALES1_SELECTCUSTOMER"){
		  SALES1_ARRAY[1][SALES1_ARRAY_POS][9] = RSYSTEM_REQUEST_DATA;
		  //POSNEWINV_ARRAY[0][8] = RSYSTEM_REQUEST_DATA;
		  RSYSTEM_REQUEST = "NOREQUEST";
		  RSYSTEM_REQUEST_DATA="";
		  SALES1_ARRAY_JSONsetCustomerToDatabase();
	  }//end if
	  
	  
}






function SALES1_ARRAY_getJSON(){
	
	
	//alert ('SALES1_ARRAY_getJSON  100_00');
	
	SALES1_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SALES1_posts').val();
	myPostArr[2] = 'INSIDE';
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_00",jDataArr:myPostArr},
        success:function(data){
        		SALES1_ARRAY =[];
        		SALES1_ARRAY = data;
        		SALES1_ARRAY_POS = 0;
        		SALES1_DETAIL_ARRAY_DisplayTotalsData();
        		SALES1_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function SALES1_ARRAY_BuildGrid(){
	SALES1_xDiff = parseInt( SALES1_ARRAY[0][0] );
	SALES1_yDiff = parseInt( SALES1_ARRAY[0][2] );
	var SALES1_PlanWidth = "1024";
	var SALES1_PlanHeight = "768";
	SALES1_PlanWidth = $('#SALES1_Content').width();
	SALES1_PlanHeight = $('#SALES1_Content').height();
	
	
	var Div6Html = '';
	$('#SALES1_Content').html(Div6Html);
	
	
	var currArrayLenght = SALES1_ARRAY[1].length;
	for (var n=0; n< currArrayLenght; n++) {
		var currX = parseInt(SALES1_ARRAY[1][n][2]) - SALES1_xDiff ;
		var currY = parseInt(SALES1_ARRAY[1][n][3]) - SALES1_yDiff;
			
		var currTblDivId = 'SALES1_Tbl_'+n;
		var currTblName = SALES1_ARRAY[1][n][1];
		var currTblXPos = currX.toString();
		var currTblYPos = currY.toString();	
		var currTblDivHtml = '<div class="planTbl ';
		if(SALES1_ARRAY[1][n][0]=="-1") {  currTblDivHtml += ' planTblDraggable ';}
		if(SALES1_ARRAY[1][n][8]=="1") {  currTblDivHtml += ' planTblStage1 ';}
		if(SALES1_ARRAY[1][n][8]=="2") {  currTblDivHtml += ' planTblStage2 ';}
		

		currTblDivHtml += '" id="'+currTblDivId+'" style="top:'+currTblYPos+'px; left:'+currTblXPos+'px;  background-image:url(../img/'+SALES1_ARRAY[1][n][4]+'); ';
		currTblDivHtml += ' background-size:50px 50px; background-repeat:no-repeat; background-position: top center;" '
		currTblDivHtml +=	' onClick="SALES1_SetSelectedGridPos('+n+');"><a>'+currTblName+'</a></div>';
		
		//alert('currTblDivHtml  '+currTblDivHtml);
		
		$("#SALES1_Content").append(currTblDivHtml);
	}
	
	//$("#SALES1_Content .planTbl").draggable();
	//$("#SALES1_Content .planTblDraggable").draggable();
	
	
	
	$("#SALES1_Content .planTblDraggable").draggable({  
		 stop: function(event, ui) {
			 
		 var accountNSTR =   $(this).attr('id');
		 var accountN = parseInt(accountNSTR.substr(11,30).trim());
		 
		 var accId = SALES1_ARRAY[1][accountN][5];
		
		 
		 
		 var accXpos =  $(this).position().left;
		 var accYpos =   $(this).position().top;
		 
		 //alert('accId:'+accId + '    xpos:'+accXpos +'  ypos'+accYpos);
			 
			 
			var myPostArr= new Array();	
			myPostArr[0] =  accId;
			myPostArr[1] = accXpos + SALES1_xDiff;
			myPostArr[2] = accYpos + SALES1_yDiff;
			return  $.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"922_40",jDataArr:myPostArr},
		        success:function(data){
		        	//POSNEWINV_ARRAY_ZERO_Init();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
			 
		 }
	});
	
	
	SALES1_SetSelectedGridPos('-1');

	
}







function SALES1_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	if(inValStr=="-1"){
				SALES1_DETAIL_ARRAY_ZERO_Init();
				$('#SALES1_SelTblAnalysis').html('');
				SALES1_DETAIL_ARRAY_DisplayTotalsData();
	}else{
				SALES1_ARRAY_POS = inValint;
				var JQcurrSelTblDivId = '#SALES1_Tbl_'+inValStr;
				$('#SALES1_Content .planTbl').removeClass("planTblSelected");
				$(JQcurrSelTblDivId).addClass('planTblSelected');
				var currTblName = SALES1_ARRAY[1][SALES1_ARRAY_POS][1];
				$('#SALES1_SelTblName').html(currTblName);
			
				if(SALES1_ARRAY[1][SALES1_ARRAY_POS][5]!="-1"  ){
			
					SALES1_DETAIL_ARRAY_getJSON();
				}else{
					SALES1_DETAIL_ARRAY_ZERO_Init();
					$('#SALES1_SelTblAnalysis').html('');
					//SALES1_DETAIL_ARRAY_BuildGrid();
					SALES1_DETAIL_ARRAY_DisplayTotalsData();
				}
	}
	
}







function SALES1_POSTS_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = 'INSIDE';
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:myPostArr},
        success:function(data){
        SALES1_POSTS_ARRAY =[];
        SALES1_POSTS_ARRAY = data;
        SALES1_POSTS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SALES1_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SALES1_posts">';
	myHtml +='<option value="%">All Posts</option>';
	for (var i=0; i< SALES1_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALES1_POSTS_ARRAY[i][0]+'">'+SALES1_POSTS_ARRAY[i][1]+'</option>';
		if(SALES1_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SALES1_POSTS_ARRAY[i][0]+'" SELECTED>'+SALES1_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALES1_postsBox').innerHTML = myHtml;	
	//$( "#SALES1_PUP_posts" ).selectmenu();

}





function SALES1_DETAIL_ARRAY_getJSON(){
	
	SALES1_DETAIL_ARRAY_ZERO_Init();
	//SALES1_DETAIL_ARRAY_DisplayTotalsData();
	
	// currOrderLine[8] =  '';

	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
	myPostArr[2] =   "%";   //Stage Filter
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10",jDataArr:myPostArr},
        success:function(data){
        	SALES1_DETAIL_ARRAY_ZERO_Init();
        	
        	//alert('100_10  data.length'+data.length);
        	
        	if(data.length>0){
        		SALES1_DETAIL_ARRAY = data;
        	}
        	
        	//SALES1_DETAIL_ARRAY_DisplayTotalsData();
        	SALES1_DETAIL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function SALES1_DETAIL_ARRAY_DisplayTotalsData(){
	//$('#SALES1_SelTblName').html(SALES1_ARRAY[1][SALES1_ARRAY_POS][2]);
	var SALES1_SelTbltotal =  SALES1_DETAIL_ARRAY[0][6] ;
	if(SALES1_SelTbltotal<0){SALES1_SelTbltotal=0;}
	var SALES1_SelTbltotalBalance = SALES1_DETAIL_ARRAY[0][7] ;
	if(SALES1_SelTbltotalBalance<0){SALES1_SelTbltotalBalance=0;}
	
	
	$('#SALES1_SelTbltotal').html(  parseFloat(SALES1_SelTbltotal).toFixed(2).toString());
	$('#SALES1_SelTbltotalBeginTime').html((SALES1_DETAIL_ARRAY[0][3]).toString().substr(11,5));
	$('#SALES1_SelTbltotalBalance').html(  parseFloat(SALES1_SelTbltotalBalance).toFixed(2).toString());
	//$('#SALES1_SelTblAnalysis').html('');
	//TO DO ITEMS LIST
}






function SALES1_DETAIL_ARRAY_BuildGrid(){
	SALES1_DETAIL_ARRAY_DisplayTotalsData();
	
	//$('#SALES1_SelTbltotal').html(  parseFloat(SALES1_DETAIL_ARRAY[0][6]).toFixed(2).toString());
	//$('#SALES1_SelTbltotalBalance').html(  parseFloat(SALES1_DETAIL_ARRAY[0][7]).toFixed(2).toString());
	//$('#SALES1_SelTbltotalBeginTime').html((SALES1_DETAIL_ARRAY[0][3]).toString().substr(11,5));
	
	var DivHtml = '';
    DivHtml +='<div class="DETAILDivTable" style="min-width:120px;">';
    DivHtml += '</div>';  //end table
    
    var SALES1_DETAIL_ARRAY_OrdersLength = SALES1_DETAIL_ARRAY[1].length;
    for(var ord=0; ord<SALES1_DETAIL_ARRAY_OrdersLength; ord++){
        DivHtml +='<div class="DETAILDivTabletr" style="background-color:#404040 ; color:#EBF5FF;">';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left; " >'+ (SALES1_DETAIL_ARRAY[1][ord][1]).toString().substr(11,5) +'</div>';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:rigth;" >'+ (SALES1_DETAIL_ARRAY[1][ord][4]).toString() +'</div>';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:rigth;" ></div>';
        DivHtml += '</div>';  //end tr
        
        var SALES1_DETAIL_ARRAY_CurrOrderOLsLentgh = SALES1_DETAIL_ARRAY[1][ord][7].length;
        for(var ol=0; ol<SALES1_DETAIL_ARRAY_CurrOrderOLsLentgh; ol++){
        	
        	 //alert(print_r(SALES1_DETAIL_ARRAY[1][ord][7][ol]));
        	
        	 var currStage =  SALES1_DETAIL_ARRAY[1][ord][7][ol][5];
        	 if(currStage=='1'){   DivHtml +='<div class="DETAILDivTabletr">';  }
        	 if(currStage=='2'){   DivHtml +='<div class="DETAILDivTabletrStage2">';  }
        	 if(currStage=='3'){   DivHtml +='<div class="DETAILDivTabletrStage3">';  }

        	 var currOLitemQTY = Math.round(( parseFloat( SALES1_DETAIL_ARRAY[1][ord][7][ol][3] ) )*1000)/1000
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:center;" >'+ currOLitemQTY.toString() +'</div>';
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left;" >'+((SALES1_DETAIL_ARRAY[1][ord][7][ol][2]).toString()) +'</div>';
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:right;" >'+((SALES1_DETAIL_ARRAY[1][ord][7][ol][4]).toString()) +'</div>';
        	 DivHtml += '</div>';  //end tr
        	 
        	 var SALES1_DETAIL_ARRAY_CurrOrderREMOLsLentgh = SALES1_DETAIL_ARRAY[1][ord][7][ol][10].length;
        	 for(var remln=0; remln<SALES1_DETAIL_ARRAY_CurrOrderREMOLsLentgh; remln++){
 	            DivHtml +='<div class="DETAILDivTabletr" >';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:center;" > </div>';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left;" >'+((SALES1_DETAIL_ARRAY[1][ord][7][ol][10][remln][1]).toString()) +'</div>';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:right;" >'+((SALES1_DETAIL_ARRAY[1][ord][7][ol][10][remln][3]).toString()) +'</div>';
	            DivHtml += '</div>';  //end tr
        	 }//end for remln
        	
        }//end for ol
        
    }//end for ord
	   
	   
	$('#SALES1_SelTblAnalysis').html(DivHtml);
	   
}







function SALES1_DETAIL_ARRAY_ZERO_Init(){
	SALES1_DETAIL_ARRAY_POS=0;
	SALES1_DETAIL_ARRAY  = [];
	SALES1_DETAIL_ARRAY[0] =[]  //    array() //GENERAL INFO
	SALES1_DETAIL_ARRAY[0][0] ='-1'; //AccId
	SALES1_DETAIL_ARRAY[0][1] ='NONE'; //AccName
	SALES1_DETAIL_ARRAY[0][2] ='0';   //AccStage
	SALES1_DETAIL_ARRAY[0][3] ='----/--/-- --:--:--';   //AccDttm
	SALES1_DETAIL_ARRAY[0][4] ='-1'  //TblId
	SALES1_DETAIL_ARRAY[0][5] ='-1'  //chargeWaiterName
	SALES1_DETAIL_ARRAY[0][6] = '0.00'  ; //AccTotal
	SALES1_DETAIL_ARRAY[0][7] = '0.00'  ; //Acc Balance
	SALES1_DETAIL_ARRAY[0][8] = '-1'  ; //custId
	SALES1_DETAIL_ARRAY[0][9] = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ'  ; //custName
	//SALES1_DETAIL_ARRAY[0][10] = '1'  ; //AccWaiterId
	//SALES1_DETAIL_ARRAY[0][11] = '.'  ; //AccUserTypedNotes
	
	
	SALES1_DETAIL_ARRAY[1]   =[] //    array() //Orders
	SALES1_DETAIL_ARRAY[1][0]   =[] 
	SALES1_DETAIL_ARRAY[1][0][0] = '-1';  //orderId
	SALES1_DETAIL_ARRAY[1][0][1] ='----/--/-- --:--:--'; //orderDttm
	SALES1_DETAIL_ARRAY[1][0][2] ='-1';   // orderStage
	SALES1_DETAIL_ARRAY[1][0][3] ='-1'; // orderWaiterId
	SALES1_DETAIL_ARRAY[1][0][4] ='NONE'; //orderWaiterName
	SALES1_DETAIL_ARRAY[1][0][5] =''; //NULL
	SALES1_DETAIL_ARRAY[1][0][6] =''; //NULL

	SALES1_DETAIL_ARRAY[1][0][7] =[];     
	SALES1_DETAIL_ARRAY[1][0][7][0] =[]; // array() // Orderlines
	SALES1_DETAIL_ARRAY[1][0][7][0][0] = '-1';   //ordlnId
	SALES1_DETAIL_ARRAY[1][0][7][0][1] = '-1';  // ordln itemId
	SALES1_DETAIL_ARRAY[1][0][7][0][2] = '';  //ordln itemName
	SALES1_DETAIL_ARRAY[1][0][7][0][3] = '0'; //ordln qty
	SALES1_DETAIL_ARRAY[1][0][7][0][4] = '0.00'; // ordln price
	SALES1_DETAIL_ARRAY[1][0][7][0][5] = '-1';  //ordln stage
	SALES1_DETAIL_ARRAY[1][0][7][0][6] = '-1';  //ordln srvOrderId
	SALES1_DETAIL_ARRAY[1][0][7][0][7] = '';  //ordln srvOrderName
	SALES1_DETAIL_ARRAY[1][0][7][0][8] = '1'; // PricelistId
	SALES1_DETAIL_ARRAY[1][0][7][0][9] = '1'; // mmid
	
	SALES1_DETAIL_ARRAY[1][0][7][0][10] =[] ;  //  array() // Orderline Remarks
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0] =[] 
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][0] = '-1'; //con Id
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][1] = '';  //con Name
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][2] ='0'; //con qty
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][3] ='0.00'; //con Price
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][4] = '-1';  //con fk_RemarkMult
	SALES1_DETAIL_ARRAY[1][0][7][0][10][0][5] = '';   //con fk_RemarkMult NAME
	
	SALES1_DETAIL_ARRAY[1][0][7][0][11] = '1'; // mm milts remarks

	SALES1_DETAIL_ARRAY[2] =[]  //    array() //CUSTOM REQ
	SALES1_DETAIL_ARRAY[2][0] = '0' ;   //SEL_PARGROUP - PRESELECTED HERE
	
	SALES1_DETAIL_ARRAY[3] =[]  //   PAYMENTS ARRAY
	SALES1_DETAIL_ARRAY[0][0] = '1';      //id
	SALES1_DETAIL_ARRAY[0][1] = 'ΜΕΤΡΗΤΑ';      //name
	SALES1_DETAIL_ARRAY[0][2] = '0';      //ποσο
	SALES1_DETAIL_ARRAY[0][3] = '0';      //tip
	
}






function SALES1_ARRAY_JSONsetCustomerToDatabase(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
	myPostArr[2] = SALES1_ARRAY[1][SALES1_ARRAY_POS][9];
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_30",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWINV_ARRAY_ZERO_Init();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}






//ITEMS STATS ON SCREEN ------------------------------------------------------------

function SALES1_ITEMGROUPS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"200_00",jDataArr:{}},
        success:function(data){
        	SALES1_ITEMGROUPS_ARRAY =[];
        	SALES1_ITEMGROUPS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	SALES1_ITEMGROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function SALES1_ITEMGROUPS_ARRAY_BuildGrid(){
	//var myHtml3 = '<div class="PopUpWindowFormLine">';
	 //myHtml3 += '<div class="PopUpWindowFormLineTitle">Group:</div>'; 
	 //myHtml3 += '<div class="PopUpWindowContentsFormFieldSELECT" id="SALES1_ITEMGROUPS_ARRAY_SELECTBox">';
	var myHtml3 = '<SELECT id="SALES1_ITEMGROUPS_ARRAY_SELECT">';
	 myHtml3 +='<option value="%">Όλα τα Groups</option>';
	for (var i=0; i< SALES1_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALES1_ITEMGROUPS_ARRAY[i][0]+'">'+SALES1_ITEMGROUPS_ARRAY[i][1]+'</option>';
		/*
		if(POSNEWCHWTR_WAITERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWCHWTR_WAITERS_ARRAY[i][0]+'" SELECTED>'+POSNEWCHWTR_WAITERS_ARRAY[i][1]+'</option>';
		}
		*/
		myHtml3+=myLineHtml;
	}
	myHtml3+='</SELECT>';
	//myHtml3+='</div>';
	//myHtml3+='</div>';
	
	
	//document.getElementById('SALES1_PopUpWindowDataContents').innerHTML = myHtml3;
	$('#SALES1_ITEMGROUPS_ARRAY_SELECTBox').html(myHtml3);
	
	//$( "#SALES1_ITEMGROUPS_ARRAY_SELECT").selectmenu();
	$('#SALES1_PopUpGeneralWindow').show();

	//$('#POSNEWCHWTR_PUP_parseires').width(160);
	//$('#POSNEWCHWTR_PUP_parseires').css({'width': 160});
	
	
	$('#SALES1_PopUpWindowDataTopClose').unbind("click").click(function(event) {
		$('#SALES1_PopUpGeneralWindow').hide();
		});
	$('#SALES1_PopUpGeneralWindowBtnCancel').unbind("click").click(function(event) {
		$('#SALES1_PopUpGeneralWindow').hide();
		});	
	
	$('#SALES1_PopUpGeneralWindowBtnOK').unbind("click").click(function(event) {
		$('#SALES1_PopUpGeneralWindow').hide();
		SALES1_STATS_ARRAY_getJSON();
		});	

}


function SALES1_STATS_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SALES1_ITEMGROUPS_ARRAY_SELECT').val();
	//myPostArr[2] = $('#ITEMS_itemcats').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_50",jDataArr:myPostArr},
        success:function(data){
        	SALES1_STATS_ARRAY =[];
        	SALES1_STATS_ARRAY = data;
        	SALES1_STATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}







function SALES1_STATS_ARRAY_BuildGrid(){
	
	//var Div8Html = '';
	//$('#SALES1_Content').html(Div8Html);
	
	
	var currArrayLenght = SALES1_STATS_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		var currTblArrId = SALES1_STATS_ARRAY[n][0];
		var currTblDivId = 'SALES1_Tbl_'+n;
		var currTblDivIdJQ = '#'+currTblDivId
		var currTblName = SALES1_STATS_ARRAY[n][1];
		var currTblDivHtml = '<div class="planTblstatsdata">';
		currTblDivHtml += '<div style="background:green; color:white;">'+ SALES1_STATS_ARRAY[n][2]+'</div>';  
		currTblDivHtml += '<div style="background:red;color:white;">'+ SALES1_STATS_ARRAY[n][3]+'</div>';  
		currTblDivHtml += '<div style="background:black;color:white;">'+ SALES1_STATS_ARRAY[n][4] +'</div>';  

		//currTblDivHtml += SALES1_STATS_ARRAY[n][2]+"-"+SALES1_STATS_ARRAY[n][3]+"-"+SALES1_STATS_ARRAY[n][4];
		currTblDivHtml += '</div>';
		if(currTblArrId=='99999'){
			//alert("Other Table!!!1");
			var SALES1_PlanWidth2 = $('#SALES1_Content').width() - 100;
			var SALES1_PlanHeight2 = $('#SALES1_Content').height()-100;
			var currTblXPos2 = SALES1_PlanWidth2.toString();
			var currTblYPos2 = SALES1_PlanHeight2.toString();	
			var currTblDivHtml2 = '<div class="planTbl planTblDraggable';
			currTblDivHtml2 += '" id="'+currTblDivId+'" style="top:'+currTblYPos2+'px; left:'+currTblXPos2+'px;  background-image:url(../img/person.png"); ';
			currTblDivHtml2 += ' background-size:50px 50px; background-repeat:no-repeat; background-position: top center;" '
			currTblDivHtml2 +=	'" ><a>OTHER</a></div>';
			//alert('currTblDivHtml  '+currTblDivHtml);
			$("#SALES1_Content").append(currTblDivHtml2);
		}

		$(currTblDivIdJQ).append(currTblDivHtml);
		
		
		
		
	}
	
	//$("#SALES1_Content .planTbl").draggable();
	//$("#SALES1_Content .planTblDraggable").draggable();

}















