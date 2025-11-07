//Copyright Droggitis IT Systems
var REPCHKALL_ARRAY = [];
var REPCHKALL_ARRAY_POS ='-1';


/*
 * 
REPCHKALL_ARRAY[n]      //Acc  ARRAY 
REPCHKALL_ARRAY[n][0]   //AccId

REPCHKALL_ARRAY[n][1]    //Acc DETAIL DATA ARR
REPCHKALL_ARRAY[n][1][0]     //   Name
REPCHKALL_ARRAY[n][1][1]     //   Dttm
REPCHKALL_ARRAY[n][1][2]     //   Stage
REPCHKALL_ARRAY[n][1][3]     //   CustId
REPCHKALL_ARRAY[n][1][4]     //   CustName
REPCHKALL_ARRAY[n][1][5]     //   TblId
REPCHKALL_ARRAY[n][1][6]     //   TblName
REPCHKALL_ARRAY[n][1][7]     //   remarks
REPCHKALL_ARRAY[n][1][8]     //   sum charged
REPCHKALL_ARRAY[n][1][9]     //   sum payed
REPCHKALL_ARRAY[n][1][10]     //   '0'

REPCHKALL_ARRAY[n][2]    //Orders ARRAY
REPCHKALL_ARRAY[n][2][x]    //Order ARRAY
REPCHKALL_ARRAY[n][2][x][0]    //id
REPCHKALL_ARRAY[n][2][x][1]    //dttm
REPCHKALL_ARRAY[n][2][x][2]    //stage
REPCHKALL_ARRAY[n][2][x][3]    //waiterId
REPCHKALL_ARRAY[n][2][x][4]    //waiterName
REPCHKALL_ARRAY[n][2][x][5]    //Sum
REPCHKALL_ARRAY[n][2][x][6]    //NOT USED
REPCHKALL_ARRAY[n][2][x][7]    //NOT USED
REPCHKALL_ARRAY[n][2][x][8]    //NOT USED
REPCHKALL_ARRAY[n][2][x][9]    //NOT USED
REPCHKALL_ARRAY[n][2][x][10]    //   ORDELINES ARRAY

REPCHKALL_ARRAY[n][2][x][10][y]    //   ORDELINE ARRAY
REPCHKALL_ARRAY[n][2][x][10][y][0]    //id 
REPCHKALL_ARRAY[n][2][x][10][y]1]    //itemId
REPCHKALL_ARRAY[n][2][x][10][y][2]    //itemName
REPCHKALL_ARRAY[n][2][x][10][y][3]    //qty
REPCHKALL_ARRAY[n][2][x][10][y][4]    //price
REPCHKALL_ARRAY[n][2][x][10][y][5]    //stage
REPCHKALL_ARRAY[n][2][x][10][y][6]    //priceListId
REPCHKALL_ARRAY[n][2][x][10][y][7]    //priceList Name
REPCHKALL_ARRAY[n][2][x][10][y][8]    //sum
REPCHKALL_ARRAY[n][2][x][10][y][9]    //NOT USED
REPCHKALL_ARRAY[n][2][x][10][y][10]    //NOT USED
REPCHKALL_ARRAY[n][2][x][10][y][11]    //  OLREMARKS ARRAY

REPCHKALL_ARRAY[n][2][x][10][y][11] [z]       //  OLREMARK ARRAY
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][0]   //  id 
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][1]   //  name
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][2]   //  remarkId
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][3]   //  remark Name
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][4]   //  qty
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][5]   //  price
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][6]   //  remarkMultId
REPCHKALL_ARRAY[n][2][x][10][y][11] [z][7]   //  remarkMultName



REPCHKALL_ARRAY[n][3]    //PARASTATIKA  ARRAY

REPCHKALL_ARRAY[n][3] [x]    //PARASTATIKO  ARRAY
REPCHKALL_ARRAY[n][3] [x] [0]   // Par Id
REPCHKALL_ARRAY[n][3] [x] [1]   //  dttm
REPCHKALL_ARRAY[n][3] [x] [2]   //  seira Id
REPCHKALL_ARRAY[n][3] [x] [3]   //  Seira Name
REPCHKALL_ARRAY[n][3] [x] [4]   //   parnum
REPCHKALL_ARRAY[n][3] [x] [5]   //   relevant
REPCHKALL_ARRAY[n][3] [x] [6]   //   relevant par Ids
REPCHKALL_ARRAY[n][3] [x] [7]   //   fk_accounts
REPCHKALL_ARRAY[n][3] [x] [8]   //   order ids
REPCHKALL_ARRAY[n][3] [x] [9]   //   WaiterName
REPCHKALL_ARRAY[n][3] [x] [10]   //   isCanceled
REPCHKALL_ARRAY[n][3] [x] [11]   // TblName
REPCHKALL_ARRAY[n][3] [x] [12]   // Sum
REPCHKALL_ARRAY[n][3] [x] [13]   // CUSTOMER Name
REPCHKALL_ARRAY[n][3] [x] [14]   // NOT USED
REPCHKALL_ARRAY[n][3] [x] [15]   //  PARLINES ARAY


REPCHKALL_ARRAY[n][3] [x] [15] [y]  //  PARLINE ARAY
REPCHKALL_ARRAY[n][3] [x] [15] [y][0]   //id
REPCHKALL_ARRAY[n][3] [x] [15] [y][1]   //itemname
REPCHKALL_ARRAY[n][3] [x] [15] [y][2]   //qty
REPCHKALL_ARRAY[n][3] [x] [15] [y][3]   //price
REPCHKALL_ARRAY[n][3] [x] [15] [y][4]   //fk_vat
REPCHKALL_ARRAY[n][3] [x] [15] [y][5]   //valval
REPCHKALL_ARRAY[n][3] [x] [15] [y][6]   //vat ammount
REPCHKALL_ARRAY[n][3] [x] [15] [y][7]   //fk_orderlines
REPCHKALL_ARRAY[n][3] [x] [15] [y][8]   //cashdep
REPCHKALL_ARRAY[n][3] [x] [15] [y][9]   //isTicket
REPCHKALL_ARRAY[n][3] [x] [15] [y][10]   //fk_items


REPCHKALL_ARRAY[n][4]    //PAYMENTS  ARRAY

REPCHKALL_ARRAY[n][4] [x]    //PAYMENT  ARRAY
REPCHKALL_ARRAY[n][4] [x][0]    //id
REPCHKALL_ARRAY[n][4] [x][1]    //dttm
REPCHKALL_ARRAY[n][4] [x][2]    //witerId
REPCHKALL_ARRAY[n][4] [x][3]    //waiterName
REPCHKALL_ARRAY[n][4] [x][4]    //ordeLine Ids
REPCHKALL_ARRAY[n][4] [x][5]    //custId
REPCHKALL_ARRAY[n][4] [x][6]    //custName
REPCHKALL_ARRAY[n][4] [x][7]    //Sum
REPCHKALL_ARRAY[n][4] [x][8]    //NOT USED
REPCHKALL_ARRAY[n][4] [x][9]    //NOT USED
REPCHKALL_ARRAY[n][4] [x][10]    //PAYMENTLINEs  ARRAY

REPCHKALL_ARRAY[n][4] [x][10][y]    //PAYMENTLINE ARRAY
REPCHKALL_ARRAY[n][4] [x][10][y][0]    //id
REPCHKALL_ARRAY[n][4] [x][10][y][1]    //ammont
REPCHKALL_ARRAY[n][4] [x][10][y][2]    //paytype Id
REPCHKALL_ARRAY[n][4] [x][10][y][3]    //paytypeName

  
  
 REPCHKALL_ARRAY[n][5]    //SYSTEM NOTES  ARRAY

 REPCHKALL_ARRAY[n][5][x]    //SYSTEM NOTE  ARRAY
 REPCHKALL_ARRAY[n][5][x][0]   //id  
REPCHKALL_ARRAY[n][5][x][1]   //dttm  
 REPCHKALL_ARRAY[n][5][x][2]   //text  
 
 
 
 
 
 
 
   


 
 
 
 
 * 
 */





var REPCHKALL_DETAIL_ARRAY = [];






$(document).ready(function(){
	//alert('YO!');
	

	var REPCHKALL_currHumanDate = getCurrentLocalHumanDate();
//	var REPCHKALL_BeginOfMonthHumanDate =  getLocalHumanDate_BeginOfMonth();
	$('#REPCHKALL_DateAsked').val(REPCHKALL_currHumanDate);
//	$('#REPCHKALL_DateTo').val(REPCHKALL_currHumanDate);
	
	
	
	
	$('#REPCHKALL_BtnRefresh').unbind("click").click(function(event) {
		   REPCHKALL_ARRAY_getJSON();
		});

	
	
	
	
	
	
	
	
	/*
	
	$('#REPCHKALL_BtnAdd').unbind("click").click(function(event) {
		REPCHKALL_ARRAY_AddBtn();
		});
	
	
	$('#REPCHKALL_BtnAddMany').unbind("click").click(function(event) {
		REPCHKALL_ARRAY_AddBtn();
		});
	
	$('#REPCHKALL_BtnEdit').unbind("click").click(function(event) {
		REPCHKALL_ARRAY_EditBtn();
		});
	$('#REPCHKALL_BtnDelete').unbind("click").click(function(event) {
		REPCHKALL_ARRAY_DeleteBtn();
		});
	
	
	
	
	$('#REPCHKALL_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#REPCHKALL_PopUpWindow').hide();
		});
	$('#REPCHKALL_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#REPCHKALL_PopUpWindow').hide();
		});	
	*/
	
	$("#REPCHKALL_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
//	$("#REPCHKALL_DateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	

});



function REPCHKALL_init(){
	
	
	
	  REPCHKALL_ARRAY_getJSON();
}






//*********************************************************************************



function REPCHKALL_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = convertHumanToMySqlDate( $('#REPCHKALL_DateAsked').val() );
	//myPostArr[1] = $('#REPCHKALL_Status').val();
	//myPostArr[2] = convertHumanToMySqlDate( $('#REPCHKALL_DateAsked').val() );
	//myPostArr[3] = convertHumanToMySqlDate( $('#REPCHKALL_DateTo').val() );
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"470_00",jDataArr:myPostArr},
        success:function(data){
        	REPCHKALL_ARRAY =[];
        	REPCHKALL_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REPCHKALL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}



function REPCHKALL_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="REPCHKALL_GridDivData" style="top:0px;bottom:50px;">';  

	   Div4Html +='<div class="GridDivTable" >';
	   
	   
	   
	   
	   for(var n=0;n<REPCHKALL_ARRAY.length;n++){
		   //Account Section   
		   Div4Html +='<div class="GridDivTabletr">';
		   Div4Html +='<div class="GGridDivTableth" >Account</div>'; 
		   Div4Html +='<div class="GGridDivTableth" ></div>'; 
		   Div4Html +='<div class="GGridDivTableth" ></div>'; 
		   Div4Html +='<div class="GGridDivTableth" >DateTime</div>'; 
		   Div4Html +='<div class="GGridDivTableth" >AccName</div>'; 
		   Div4Html +='<div class="GGridDivTableth" >Stage</div>';
		   Div4Html +='<div class="GGridDivTableth" >Customer</div>';
		   Div4Html +='<div class="GGridDivTableth" >Sum</div>';
		   Div4Html +='<div class="GGridDivTableth" >Remarks</div>';
		   Div4Html += '</div>';  //end tr
		   
		   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
		   
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][0] +'</div>';
		   
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
		   
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPCHKALL_ARRAY[n][1][1]).toString()).substr(0, 30) +'</div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][1][0] +'</div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][1][2] +'</div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][1][4] +'</div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][1][8] +'</div>';
		   Div4Html +='<div class="GridDivTabletd"  style="text-align:center; font-size: 12px; " >'+ ((REPCHKALL_ARRAY[n][1][7]).toString()).substr(0, 150) +'</div>';
		   Div4Html += '</div>';  //end tr
		   
		   
		   
		   //OK Orders 
		   for(var ord=0;ord<REPCHKALL_ARRAY[n][2].length;ord++){
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Order</div>'; 
			   Div4Html +='<div class="GGridDivTableth" ></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >DateTime</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Waiter</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Stage</div>';
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html +='<div class="GGridDivTableth" >sum</div>';
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html += '</div>';  //end tr
			   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][0] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPCHKALL_ARRAY[n][2][ord][1]).toString()).substr(0, 30) +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][4] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][2] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][5] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html += '</div>';  //end tr
			   
			   //OrderLines 
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" ></div>'; 
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >OrdLine</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >ItemName</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >PriceList</div>';
			   Div4Html +='<div class="GGridDivTableth" >stage</div>';
			   Div4Html +='<div class="GGridDivTableth" >Qty</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Price</div>';
			    Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html += '</div>';  //end tr

			   for(var oln=0;oln<REPCHKALL_ARRAY[n][2][ord][10].length;oln++){
				   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][0] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][2] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][7] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][5] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][3] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][4] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html += '</div>';  //end tr
				   
				   //OLRemarks
				   for(var olrem=0;olrem<REPCHKALL_ARRAY[n][2][ord][10][oln][11].length;olrem++){
					   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >*'+REPCHKALL_ARRAY[n][2][ord][10][oln][11][olrem][0] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][11][olrem][1] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][7] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][5] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][11][olrem][4] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][2][ord][10][oln][11][olrem][5] +'</div>';
					   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
					   Div4Html += '</div>';  //end tr
				   }

			   }//end for oln

		   }//end for ord
		   
		   
		   //OK PARASTATIKA   ----------------------------------------------------------------------
		   for(var p=0;p<REPCHKALL_ARRAY[n][3].length;p++){

			   //PArast Section   
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Par</div>'; 
			   Div4Html +='<div class="GGridDivTableth" ></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >DateTime</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Waiter</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Num</div>';
			   Div4Html +='<div class="GGridDivTableth" >Customer</div>';
			   Div4Html +='<div class="GGridDivTableth" >sum</div>';
			   Div4Html +='<div class="GGridDivTableth" >Relevant</div>';
			   Div4Html += '</div>';  //end tr
			   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][0] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPCHKALL_ARRAY[n][3][p][1]).toString()).substr(0, 30) +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][9] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][3] +'-'+REPCHKALL_ARRAY[n][3][p][4]+ '</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][13] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][12] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"   style="text-align:center; font-size: 12px; ">'+REPCHKALL_ARRAY[n][3][p][5] +'</div>';
			   Div4Html += '</div>';  //end tr
			   
			   
			   
			   //ParLines 
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" ></div>'; 
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >ParLine</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >ItemName</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >TMHMA</div>';
			   Div4Html +='<div class="GGridDivTableth" >ΦΠΑ</div>';
			   Div4Html +='<div class="GGridDivTableth" >Qty</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Price</div>';
			    Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html += '</div>';  //end tr
			   for(var pln=0;pln<REPCHKALL_ARRAY[n][3][p][15].length;pln++){
				   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][0] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][1] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][8] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][5] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][2] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][3][p][15][pln][3] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html += '</div>';  //end tr
			   }//end for pln
		   }//end for p
		   
		   
		   
		   
		   
		//OK PAYMENTS -----------------------------------------------------------------------------------------------------
		   for(var pm=0;pm<REPCHKALL_ARRAY[n][4].length;pm++){
			   
		
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Pay</div>'; 
			   Div4Html +='<div class="GGridDivTableth" ></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >DateTime</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Waiter</div>'; 
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html +='<div class="GGridDivTableth" >Customer</div>';
			   Div4Html +='<div class="GGridDivTableth" >sum</div>';
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html += '</div>';  //end tr
			   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][0] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateTime((REPCHKALL_ARRAY[n][4][pm][1]).toString()).substr(0, 30) +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][3] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][6] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][7] +'</div>';
			   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
			   Div4Html += '</div>';  //end tr
			   
			   
			   
			   //PayLines 
			   Div4Html +='<div class="GridDivTabletr">';
			   Div4Html +='<div class="GridDivTabletd" ></div>'; 
			   Div4Html +='<div class="GridDivTabletd" >-\></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >PayLine</div>'; 
			   Div4Html +='<div class="GGridDivTableth" >PayType</div>'; 
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html +='<div class="GGridDivTableth" ></div>'; 
			   Div4Html +='<div class="GGridDivTableth" >Ammount</div>';
			    Div4Html +='<div class="GGridDivTableth" ></div>';
			   Div4Html += '</div>';  //end tr
			   for(var pmln=0;pmln<REPCHKALL_ARRAY[n][4][pm][10].length;pmln++){
				   Div4Html +='<div class="GridDivTabletr  GridDivTabletrData" >';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][10][pmln][0] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][10][pmln][3] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+REPCHKALL_ARRAY[n][4][pm][10][pmln][1] +'</div>';
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>'
				   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" ></div>';
				   Div4Html += '</div>';  //end tr
			   }//end for pmln
		   }//end for pm
		   
		   
			   
			   
			   //---------------------------------------
			   
			   
		
		   
		   
		   
		   
		   
		   
		   
	   }//end for n
	   
	   Div4Html += '</div>';  //end table
	   
	   
       Div4Html += '</div>';
       Div4Html += '</div>';
	   
	   
	   
	      $('#REPCHKALL_Content').html(Div4Html);

	
}

/*

function REPCHKALL_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REPCHKALL_ARRAYΥ_JQGridLine = '#REPCHKALL_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REPCHKALL_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REPCHKALL_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REPCHKALL_ARRAY_POS = inValint;
	REPCHKALL_ARRAY_ID= REPCHKALL_ARRAY[REPCHKALL_ARRAY_POS][0];
	//alert('Selected POS' + REPCHKALL_ARRAY_POS + '     id: '+ REPCHKALL_ARRAY_ID);
}
*/





function REPCHKALL_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
    
    for(var n=0;n<REPCHKALL_ARRAY.length;n++){
    	csv += "ACCOUNT:" +  "\t" +REPCHKALL_ARRAY[n][0] +  "\t";
    	csv +="\r\n";
    	 for(var a=0;a<REPCHKALL_ARRAY[1].length;a++){
    		 csv += REPCHKALL_ARRAY[1][a];
    		 csv +=  "\t";
    	 }
    	
    
    	 
    	
    	
    }//end for n
    
    
	csv +="\r\n";
    
    /*
    
	var repBlocksLength =  REPCHKALL_ARRAY.length;
	for(var n=0;n<repBlocksLength;n++){
		
		var currBlockTitle  =  REPCHKALL_ARRAY[n][0][0];
		var currBlockTitlePrType = REPCHKALL_ARRAY[n][0][1];
		var currBlockCOLUMNSPrType = REPCHKALL_ARRAY[n][0][2];
		var currBlockTotalsPrType = REPCHKALL_ARRAY[n][0][3];
		csv += currBlockTitle + "\t";
		csv +="\r\n";
		
		var CurrBlockNumOfColumns = (REPCHKALL_ARRAY[n][1]).length;
				
		//Column Titles
		if(currBlockCOLUMNSPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPCHKALL_ARRAY[n][1][c] + "\t";
			}
			csv +="\r\n";
		}
		
				
		//Data
		var CurrNumOfDataLines = (REPCHKALL_ARRAY[n][2]).length;
		for(var d=0;d<CurrNumOfDataLines;d++){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPCHKALL_ARRAY[n][2][d][c] + "\t";
			}
			csv +="\r\n";
		}

		//Totals
		if(currBlockTotalsPrType!='0'){
			for(var c=0;c<CurrBlockNumOfColumns;c++){
				csv += REPCHKALL_ARRAY[n][3][c] + "\t";
			}
			csv +="\r\n";
		}
		
		
		csv +="\r\n";
	}
	
	csv +="\r\n";
    */
	//alert(csv);
        
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSystemGen3Data.csv");
	document.body.appendChild(link);
    link.click(); 
    
}



