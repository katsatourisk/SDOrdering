//Copyright Droggitis IT Systems
var CUSTDATA_ARRAY = new Array();
var CUSTDATA_ARRAY_POS ='-1';
var CUSTDATA_ARRAY_SIZE = 0;


var CUSTDATA_ARRAY_INSRTID='-1';


var CUSTDATA_CATEG_ARRAY = [];

var CUSTDATA_SELCUST_PHONES_ARRAY = [];

var CUSTDATA_RINGS_ARRAY = [];

var CUSTDATA_NEWCUSTOMERINSERTED = 0;
var CUSTDATA_SEARCHEDPHONENUM = "";
var CUSTDATA_DETAIL_ARRAY = [];





$(document).ready(function(){
	//alert('YO!');
	
	

	
	$('#CUSTDATA_BtnRefresh').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		   CUSTDATA_ARRAY_getJSON();
		});

	
	
	
	$('#CUSTDATA_BtnAdd').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_AddBtn();
		});
	
	
	
	
	$('#CUSTDATA_BtnEdit').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_EditBtn();
		});
	
	
	
	$('#CUSTDATA_BtnDelete').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_DeleteBtn();
		});
	
	
	
	
	$('#CUSTDATA_BtnPhoneList').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_PhoneList_getAjax('0');
		});
	
	
	$('#CUSTDATA_BtnPhonePicked').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_PhoneList_getAjax('1');
		});
	
	
	$('#CUSTDATA_BtnPhoneLast').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_ARRAY_PhoneLast_getAjax();
		});
	
	$('#CUSTDATA_BtnCustomerHistory').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_BtnCustomerHistory_getAjax();
		});
	
	
	
	
	$('#CUSTDATA_PUP_newPhoneAddBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CUSTDATA_PhonesAddRecord();
		});
	
	$('#CUSTDATA_PUP_TopCloseID').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		$('#CUSTDATA_PopUpWindow').hide();
		});
	$('#CUSTDATA_PUP_CancelBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		$('#CUSTDATA_PopUpWindow').hide();
		});	
	
	
	
	
	
	$('#CUSTDATA_BtnDownloadDataFromAFM').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		CCUSTDATA_BtnDownloadDataFromAFM();;
		});
	

	
	//$("#CUSTDATA_PUP_color").colorPick();
	
	//$('#CUSTDATA_RecRecors').val(NUMOFLISTLINES);
	//$('#CUSTDATA_RecPage').val('1');

	
	
	
/*
	$('#CUSTDATA_BtnGotoFirst').unbind("click").click(function(event) {
		$('#CUSTDATA_RecPage').val('1');
	});
	
	$('#CUSTDATA_BtngotoLast').unbind("click").click(function(event) {
		var PageSizeVal =  validatefixNum( $('#CUSTDATA_RecRecors').val() );
		if(PageSizeVal<1){ 	$('#CUSTDATA_RecRecors').val(NUMOFLISTLINES);  PageSizeVal=NUMOFLISTLINES;  }
		var LastPageNum = parseInt(CUSTDATA_ARRAY_SIZE/PageSizeVal+1);
		$('#CUSTDATA_RecPage').val(LastPageNum);
	});
	
	
	$('#CUSTDATA_BtnGotoNext').unbind("click").click(function(event) {
		var PageSizeVal =  validatefixNum( $('#CUSTDATA_RecRecors').val() );
		if(PageSizeVal<1){	$('#CUSTDATA_RecRecors').val(NUMOFLISTLINES);		PageSizeVal=NUMOFLISTLINES;		}
		var LastPageNum = parseInt(CUSTDATA_ARRAY_SIZE/PageSizeVal+1);
		var currPageNum = validatefixNum( $('#CUSTDATA_RecPage').val() );
		//alert('PageSizeVal:'+PageSizeVal+'   CUSTDATA_ARRAY_SIZE:'+CUSTDATA_ARRAY_SIZE+'   LastPageNum:'+LastPageNum + '   currPageNum:'+currPageNum);
		if(currPageNum<1){ 	currPageNum=1; 		$('#CUSTDATA_RecPage').val('1'); 		}
		if(currPageNum>=LastPageNum){ 	currPageNum=LastPageNum;  $('#CUSTDATA_RecPage').val(currPageNum); }
		if(currPageNum>=1 && currPageNum<LastPageNum){ 		var NewPageNum=currPageNum+1; 		$('#CUSTDATA_RecPage').val(NewPageNum); 		}
	});
	
	
	
	$('#CUSTDATA_BtnGotoPrev').unbind("click").click(function(event) {
		var PageSizeVal =  validatefixNum( $('#CUSTDATA_RecRecors').val() );
		if(PageSizeVal<1){	$('#CUSTDATA_RecRecors').val('30');		PageSizeVal=30;		}
		var LastPageNum = parseInt(CUSTDATA_ARRAY_SIZE/PageSizeVal+1);
		var currPageNum = validatefixNum( $('#CUSTDATA_RecPage').val() );
		if(currPageNum<1){ 	currPageNum=1; 		$('#CUSTDATA_RecPage').val('1'); 		}
		if(currPageNum>=LastPageNum){ 	currPageNum=LastPageNum; $('#CUSTDATA_RecPage').val(LastPageNum); }
		if(currPageNum>1 && currPageNum<=LastPageNum){ 		var NewPageNum=currPageNum-1; 		$('#CUSTDATA_RecPage').val(NewPageNum); 		}
	});
	
	*/

	
	
	
});




function CUSTDATA_init(){
	    
	
	 // alert('RSYSTEM_REQUEST:  '+RSYSTEM_REQUEST);
	
	
	  $.when(CUSTDATA_CATEG_ARRAY_getJSON()).done(function(){
		  CUSTDATA_ARRAY_getJSON();
	   });  
	  
	  
	  
	  //RSYSTEM 115 CHECK OK
	  if(RSYSTEM_REQUEST == "POSSALES2_SELECTCUSTOMER_ForDeliveryFromPosDelivery"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  var CurrClickTimeStamp = new Date().getTime();
			  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#pos_delivery").show();		
			  	//tab003();
				});
		  
		  
		  
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			  var CurrClickTimeStamp = new Date().getTime();
			  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
				POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
			  	$("#cust_data").hide();
			  	$("#pos_delivery").show();
			     //	tab102();
				});
	  }//end if   POSSALES2_SELECTCUSTOMER_ForDeliveryFromPosDelivery
	  
	  
	  
	  
	  //RSYSTEM 115 CHECK PENDING
	  if(RSYSTEM_REQUEST == "POSSALES2_CHANGECUSTOMER_ForDeliveryFromSalesDelivery"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	//$("#sales_delivery").show();
			  	tab102();
				});
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	RSYSTEM_REQUEST_DATA = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
			  	$("#cust_data").hide();
			  	//$("#sales_delivery").show();
			  	tab102();
				});
	  }//end if
	  
	  
	  
	  
	  
	  
	  
	  
	  	  
	  if(RSYSTEM_REQUEST == "POSCUSTDATA_SELECTCUSTOMER_FromNewOrder"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#pos_new").show();
			  	tab003();
				});
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			   
			    POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
				//$("#POSNEWPAY_BtnCustomerBottom").html(POSNEW_PASSED_CUSTOMERNAME);
			
				
				
			  	RSYSTEM_REQUEST_DATA = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
			  	
			  	$("#cust_data").hide();
			  	$("#pos_new").show();
			      //	tab001();
				});
	  }//end if
	  
	  
	  
	  
	  
	  if(RSYSTEM_REQUEST == "POSNEWINV_SELECTCUSTOMER"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#pos_newinvoice").show();
			  	tab003();
				});
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	RSYSTEM_REQUEST_DATA = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
			  	$("#cust_data").hide();
			    POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEWINV_DivCustName").html('<a>'+POSNEW_PASSED_CUSTOMERNAME+'</a>');
			  	$("#pos_newinvoice").show();
			  	tab003();
				});
	  }//end if
	  
	  
	  
	  
	  
	  
	  if(RSYSTEM_REQUEST == "POSCUSTDATA_SELECTCUSTOMER"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#sales_inside").show();
			  	tab003();
				});
		  
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	RSYSTEM_REQUEST_DATA = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
			  	$("#cust_data").hide();
			  	$("#sales_inside").show();
			  	tab100();
			  	
			  	
			  	
				});
	  }//end if
	  
	  
	  
	  
	  
	  
	  
/*
	  
	  if(RSYSTEM_REQUEST == "POSSALES2_SELECTCUSTOMER_InsideOrder"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#sales_delivery").show();
			  	if(POSNEW_PASSED_SALESMODE != '2'){  	tab003();  }
			  	
				});
		  
		  
		  
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	
				POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
				
							
			  	$("#cust_data").hide();
			  	$("#pos_new").show();
			  	//tab102();
				});
	  }//end if
	  
	  */
	  
	  
	  

	  
	  

	  
	  
	  
	  if(RSYSTEM_REQUEST == "POSSALES2_SELECTCUSTOMER_InsidePay"){
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#pos_newpay").show();
			  	if(POSNEW_PASSED_SALESMODE != '2'){  	tab003();  }
			  	
				});
		  
		  
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	
				POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
				
				RSYSTEM_REQUEST_DATA = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];

			  	$("#cust_data").hide();
			  	tab004();
				});
	  }//end if
	  
	  
	  
	  
	  
	  
	  
	  if(RSYSTEM_REQUEST == 'POSSALES3_SELECTCUSTOMER_InsideOrder'){
		  //alert('RSYSTEM_REQUEST:  '+RSYSTEM_REQUEST);
		  $('#CUSTDATA_Content').css("bottom:",'60px;');
		  $('#CUSTDATA_BottomControls').show();
		  
		  
		  $('#CUSTDATA_CancelBtn').unbind("click").click(function(event) {
			  $('#CUSTDATA_BottomControls').hide();
			  $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	$("#cust_data").hide();
			  	$("#sales_takeaway").show();
			  	
			  	//if(POSNEW_PASSED_SALESMODE != '2'){  	tab003();  }
			  	
				});
		  
		  
		  
		  $('#CUSTDATA_OkBtn').unbind("click").click(function(event) {
			  
			  //
			  
			  
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
			  	
			   /*
				POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
				*/
							  
				 //SALES3_ARRAY[1][SALES3_ARRAY_POS][9] = RSYSTEM_REQUEST_DATA;
				 //SALES3_ARRAY[3][0][0][0] = RSYSTEM_REQUEST_DATA;
				// SALES3_CUSTOMERID  = POSNEW_PASSED_CUSTOMERID;
				// SALES3_CUSTOMERNAME =POSNEW_PASSED_CUSTOMERNAME;
			   
			   
				 //SALES3_CUSTOMERID  = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				// SALES3_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				 
				 
				 SALES3_CUSTOMERID  = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				 SALES3_CUSTOMERNAME =CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];;
				 
				 $("#SALES3_ChosenCustomerName").html(SALES3_CUSTOMERNAME);
				 
				 
				// alert('CustId:'+SALES3_CUSTOMERID + '      CustName:'+ SALES3_CUSTOMERNAME );
				  
				  //POSNEWINV_ARRAY[0][8] = RSYSTEM_REQUEST_DATA;
				 // RSYSTEM_REQUEST = "NOREQUEST";
				 // RSYSTEM_REQUEST_DATA="";
				 // SALES3_ARRAY_JSONsetCustomerToDatabase();

			  	$("#cust_data").hide();
			  	//$("#pos_new").show();
			  	$("#sales_takeaway").show();
			  	//tab103();
				});
	  }//end if
	  
	  
	  
	  
	  
}








function CUSTDATA_ARRAY_getJSON(){
	var mySearchFlt = validatefix( $('#CUSTDATA_SearchFilter').val() );
	if(mySearchFlt.length>0){ $('#CUSTDATA_RecPage').val('1')}
	
	var myPostArr = new Array();
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CUSTDATA_SearchFilter').val() );
	myPostArr[2] = $('#CUSTDATA_custcat').val();
	myPostArr[3] = $('#CUSTDATA_Active').val();
	myPostArr[4] = $('#CUSTDATA_Hotel').val();
	
	
	//myPostArr[3] = validatefixNum( $('#CUSTDATA_RecRecors').val());
	//myPostArr[4] = validatefixNum( $('#CUSTDATA_RecPage').val());
	
	if(CUSTDATA_SEARCHEDPHONENUM != validatefix( $('#CUSTDATA_SearchFilter').val() )){
		CUSTDATA_SEARCHEDPHONENUM = "";
	}
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_00",jDataArr:myPostArr},
        success:function(data){
        	CUSTDATA_ARRAY =[];
        	CUSTDATA_ARRAY = data;
        	
        	try {
        		CUSTDATA_ARRAY_SIZE = data[0][8];
        		}
        		catch(error) {
        			CUSTDATA_ARRAY_SIZE = 0 ;
        			$('#CUSTDATA_SearchFilter').val('');
        			
        		}
        	CUSTDATA_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





/*
 * 
                                            0                        1                                             2                 3                                   4                              5                                        6 
   $sql10 = "SELECT t1.id,IFNULL(t1.`name`,IFNULL(t1.person,'')), t1.isactive,IFNULL(t1.remarks,' '),t1.fk_customertypes,'' AS catName,
                                             7                                    8                                           9                                      10   
                IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''),
                                         11                        12                                13                               14                                                 15                                  16                   17      
                IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.deliveryremarks,''), IFNULL(t1.floor,''),IFNULL(t1.ringname,'') , 'xxx' ,
                                               18                                              19                   20                        21               22
               IFNULL(t1.`tomobiles`,'0')  , IFNULL(t1.extId,'0'), t1.countrycode, t1.ypokat  , t1.tk 
              FROM customers t1 WHERE t1.id>1 
              ";   
*/




function CUSTDATA_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CUSTDATA_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Επωνυμία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Επαφή</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Οδός</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Περιοχή</div>';  
	       Div4Html +='<div class="GGridDivTableth" >Τηλέφωνα</div>';
	       Div4Html +='<div class="GGridDivTableth" >Delivery Rem</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">toMobs</div>';
	       Div4Html +='<div class="GGridDivTableth" >ID</div>';  

	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CUSTDATA_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CUSTDATA_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][6]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][8]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][9]).toString()).substr(0, 20) +'</div>';
	               var CUSTDATA_PhoneStr = '';
	               for(var t=0;t< (CUSTDATA_ARRAY[n][23]).length;t++){
	            	   if(CUSTDATA_ARRAY[n][23][t][0]!="-99"){
	            		   CUSTDATA_PhoneStr+=CUSTDATA_ARRAY[n][23][t][1]+' ';
	            	   } 
	               }
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (CUSTDATA_PhoneStr).substr(0, 22) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][13]).toString()).substr(0, 30) +'</div>';

	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(CUSTDATA_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				
				 myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CUSTDATA_ARRAY[n][17])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CUSTDATA_ARRAY[n][0]).toString()).substr(0, 30) +'</div>';

				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CUSTDATA_Content').html(Div4Html);
	      
	      
	      if(CUSTDATA_ARRAY.length>0){
	         CUSTDATA_ARRAY_SetSelectedGridPos(0);
	      }
	      
	      
	     
	      //if new phone searced open new customer with phone already in
	  //    if(CUSTDATA_ARRAY.length==0 && CUSTDATA_SEARCHEDPHONENUM!=""){
	    	  
	    	 // alert('NEW CUSTOMER Phone: '+CUSTDATA_SEARCHEDPHONENUM);
	    	  
	      if(CUSTDATA_ARRAY.length==0 && CUSTDATA_SEARCHEDPHONENUM!=""){
	    	  CUSTDATA_ARRAY_AddBtn();
	    	  $('#CUSTDATA_PUP_name').val(CUSTDATA_SEARCHEDPHONENUM);
	    	    
	      }
	    	
	    if(CUSTDATA_SEARCHEDPHONENUM!=''){ 
	    	 CUSTDATA_SEARCHEDPHONENUM='00000'; 
	    	  CUSTDATA_SELCUST_PHONES_ARRAY = [["-1",CUSTDATA_SEARCHEDPHONENUM]];
	    	  build_CUSTDATA_PhonesBox();
		    }
	      
	      
	      
	      
	      if(CUSTDATA_NEWCUSTOMERINSERTED==1 && POSNEW_PASSED_SALESMODE == '2'){
	    	  CUSTDATA_NEWCUSTOMERINSERTED=0;
	    	  
	    	   // PRESS OK BUTTON  GO DIRECTLY TO NEW DELIVERY ORDER
			   $('#CUSTDATA_BottomControls').hide();
			   $('#CUSTDATA_Content').css("bottom:",'0px;');
				POSNEW_PASSED_CUSTOMERID = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
				POSNEW_PASSED_CUSTOMERNAME = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1];
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
			  	$("#cust_data").hide();
			  	$("#pos_new").show();
	      }

}






function CUSTDATA_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	$('#CUSTDATA_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	if(inVal>=0){
		var CUSTDATA_ARRAYΥ_JQGridLine = '#CUSTDATA_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
		$(CUSTDATA_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	}
	CUSTDATA_ARRAY_POS = inValint;
	

	//CUSTDATA_SELCUST_PHONES_ARRAY = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][19];
	CUSTDATA_SELCUST_PHONES_ARRAY =[];
	
	if(inVal>=0){
		if(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][19].length>0){
			CUSTDATA_SELCUST_PHONES_ARRAY = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][19];
		}
	}
	
	
	
	//alert('CUSTDATA_ARRAY_POS:'+CUSTDATA_ARRAY_POS+'     Customer: '+CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1]);
	
	//CUSTDATA_ARRAY_ID= CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
	//alert('Selected POS' + CUSTDATA_ARRAY_POS + '     id: '+ CUSTDATA_ARRAY_ID);
}






function CUSTDATA_CATEG_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_10",jDataArr:{}},
        success:function(data){
        CUSTDATA_CATEG_ARRAY =[];
        CUSTDATA_CATEG_ARRAY = data;
        CUSTDATA_CATEG_ARRAY_BuildSELECT('-1');
        CUSTDATA_CATEG_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CUSTDATA_CATEG_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CUSTDATA_custcat">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< CUSTDATA_CATEG_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTDATA_CATEG_ARRAY[i][0]+'">'+CUSTDATA_CATEG_ARRAY[i][1]+'</option>';
		if(CUSTDATA_CATEG_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTDATA_CATEG_ARRAY[i][0]+'" SELECTED>'+CUSTDATA_CATEG_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTDATA_custcatBox').innerHTML = myHtml;	
	//$( "#CUSTDATA_custcat" ).selectmenu();
}


function CUSTDATA_CATEG_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CUSTDATA_PUP_custcat">';
	//myHtml +='<option value="%">ΟΛΕΣ ΤΑ GROUPS</option>';
	for (var i=0; i< CUSTDATA_CATEG_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CUSTDATA_CATEG_ARRAY[i][0]+'">'+CUSTDATA_CATEG_ARRAY[i][1]+'</option>';
		if(CUSTDATA_CATEG_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CUSTDATA_CATEG_ARRAY[i][0]+'" SELECTED>'+CUSTDATA_CATEG_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CUSTDATA_PUP_custcatBox').innerHTML = myHtml;
	//$( "#CUSTDATA_PUP_custcat" ).selectmenu();

	

	
	//$('#CUSTDATA_PUP_parseires').width(160);
	//$('#CUSTDATA_PUP_parseires').css({'width': 160});
	
}






function  CUSTDATA_ARRAY_AddBtn(){
	$('#CUSTDATA_PUP_TopTitle').html('Νέα Εγγραφή');
	CUSTDATA_ARRAY_SetSelectedGridPos((-1));
	$('#CUSTDATA_PUP_name').val('');
	CUSTDATA_CATEG_ARRAY_BuildPOPUPSELECT('-1');
	$('#CUSTDATA_PUP_profession').val('');
	$('#CUSTDATA_PUP_contact').val('');
	$('#CUSTDATA_PUP_address').val('');
	$('#CUSTDATA_PUP_area').val('');
	$('#CUSTDATA_PUP_city').val('');
	$('#CUSTDATA_PUP_afm').val('');
	$('#CUSTDATA_PUP_doy').val('');
	$('#CUSTDATA_PUP_remarks').val('');
	$('#ITEMS_PUP_DeliveryNotes').val('');
		CUSTDATA_SELCUST_PHONES_ARRAY = [];
	build_CUSTDATA_PhonesBox();
	$('#CUSTDATA_PUP_floor').val('');
	$('#CUSTDATA_PUP_ringname').val('');
	$('#CUSTDATA_PUP_NewPhone').val('');
	
	$('#CUSTDATA_PUP_countrycode').val('GR');
	$('#CUSTDATA_PUP_branch').val('0');
	$('#CUSTDATA_PUP_taxkod').val('29100');
	
	
	$('#CUSTDATA_PUP_toMobiles').prop('checked', false);
	

	$('#CUSTDATA_PopUpWindow').show();

	$('#CUSTDATA_PUP_OkBtn').unbind("click").click(function(event){ CUSTDATA_ARRAY_SaveNewRecordToDatabase();  $("#CUSTDATA_PopUpWindow").hide();});
}





function CUSTDATA_ARRAY_SaveNewRecordToDatabase(){
	var CUSTDATA_InsId = '-1';
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CUSTDATA_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CUSTDATA_PUP_custcat').val() );
	myPostArr[3] = validatefix( $('#CUSTDATA_PUP_profession').val() );
	myPostArr[4] = validatefix( $('#CUSTDATA_PUP_contact').val() );
	myPostArr[5] = validatefix( $('#CUSTDATA_PUP_address').val() );
	myPostArr[6] = validatefix( $('#CUSTDATA_PUP_area').val() );
	myPostArr[7] = validatefix( $('#CUSTDATA_PUP_city').val() );
	myPostArr[8] = validatefix( $('#CUSTDATA_PUP_afm').val() );
	myPostArr[9] = validatefix( $('#CUSTDATA_PUP_doy').val() );
	myPostArr[10] = validatefix( $('#CUSTDATA_PUP_remarks').val() );
	myPostArr[11] = validatefix( $('#ITEMS_PUP_DeliveryNotes').val() );
	myPostArr[12] = validatefix( $('#CUSTDATA_PUP_floor').val() );
	myPostArr[13] = validatefix( $('#CUSTDATA_PUP_ringname').val() );
	myPostArr[14] =  '-1';   //NOUSE YET
	myPostArr[15] = '0';
	if($('#CUSTDATA_PUP_toMobiles').prop("checked")){myPostArr[15] = '1';}
	myPostArr[16] =  '-1'; 
	myPostArr[17] = validatefix( $('#CUSTDATA_PUP_countrycode').val() );
	myPostArr[18] = validatefix( $('#CUSTDATA_PUP_branch').val() );
	myPostArr[19] = validatefix( $('#CUSTDATA_PUP_taxkod').val() );
	myPostArr[20] = []
	myPostArr[20] = CUSTDATA_SELCUST_PHONES_ARRAY;

	
	$.when(CUSTDATA_ARRAY_SaveNewRecordToDatabaseStep1(myPostArr)).done(function(){
		myPostArr[16] = CUSTDATA_ARRAY_INSRTID;
		$.when(CUSTDATA_NewRecord_SyncToMasterSrv(myPostArr)).done(function(){
			   CUSTDATA_ARRAY_getJSON();
		   });  
	   });  

}




function CUSTDATA_ARRAY_SaveNewRecordToDatabaseStep1(inPostArr){
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"300_10",jDataArr:inPostArr},
        success:function(data){
        	CUSTDATA_NEWCUSTOMERINSERTED = 1;
        	var mySearchFilter = ($('#CUSTDATA_PUP_name').val()).substr(0, 8); 
        	$('#CUSTDATA_SearchFilter').val(mySearchFilter);
        	
        	CUSTDATA_ARRAY_INSRTID = data[1];
        	//alert('Customer in Db Ok!  '+print_r(data) );
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	    	CUSTDATA_ARRAY_INSRTID ='-1';
	        alert('Ajax Data Error!');
	    }
    });
	//---------------
}









function CUSTDATA_NewRecord_SyncToMasterSrv(inPostArr){

	/*
	try {
		alert('HereWeGo!!!' + MASTERSRVURL+'    id:'+CUSTDATA_ARRAY_INSRTID+'   size:'+  inPostArr.length);
		
		
		
		if(MASTERSRVURL!='0.0.0.0'){
			var currServURL = 'http://'+MASTERSRVURL+'/jcommander.php';
			return  $.ajax({
		        type:'POST',
		        crossDomain: true,
		        url:currServURL,
		        dataType: "json",
		        data:{param:"300_10",jDataArr:inPostArr},
		        success:function(data){
		        	 	//Do Something
		        	    //alert('testCrossDomainDataSync  Success!  ' + print_r(data));
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        //  alert('Ajax Master Data Error!');
			    }
		    });
			
		}else{
			return true;
		}
		
		}
		catch(err) {
		  //Do Nothing
		}
	
*/
		
}





/*
 * 
                                            0                        1                                             2                 3                                   4                              5                                        6 
   $sql10 = "SELECT t1.id,IFNULL(t1.`name`,IFNULL(t1.person,'')), t1.isactive,IFNULL(t1.remarks,' '),t1.fk_customertypes,'' AS catName,
                                             7                                    8                                           9                                      10   
                IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''),
                                         11                        12                                13                               14                                                 15                                  16                   17      
                IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.deliveryremarks,''), IFNULL(t1.floor,''),IFNULL(t1.ringname,'') , 'xxx' ,
                                               18                                              19                   20                        21               22
               IFNULL(t1.`tomobiles`,'0')  , IFNULL(t1.extId,'0'), t1.countrycode, t1.ypokat  , t1.tk 
              FROM customers t1 WHERE t1.id>0 
              ";   
*/



function  CUSTDATA_ARRAY_EditBtn(){
	$('#CUSTDATA_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CUSTDATA_PUP_name').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1]);
	CUSTDATA_CATEG_ARRAY_BuildPOPUPSELECT(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][4]);
	$('#CUSTDATA_PUP_profession').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][7]);
	$('#CUSTDATA_PUP_contact').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6]);
	$('#CUSTDATA_PUP_address').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][8]);
	$('#CUSTDATA_PUP_area').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][9]);
	$('#CUSTDATA_PUP_city').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][10]);
	$('#CUSTDATA_PUP_afm').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][11]);
	$('#CUSTDATA_PUP_doy').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][12]);
	$('#CUSTDATA_PUP_remarks').val('');
	$('#ITEMS_PUP_DeliveryNotes').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][13]);

	$('#CUSTDATA_PUP_floor').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][14]);
	$('#CUSTDATA_PUP_ringname').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][15]);
	$('#CUSTDATA_PUP_NewPhone').val('');
	
	$('#CUSTDATA_PUP_countrycode').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][19]);
	$('#CUSTDATA_PUP_branch').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][20]);
	$('#CUSTDATA_PUP_taxkod').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][21]);	
	$('#CUSTDATA_PUP_toMobiles').prop('checked', false);
	if(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][17]=="1"){	$('#CUSTDATA_PUP_toMobiles').prop('checked', true);}

	build_CUSTDATA_PhonesBox();
	
	$('#CUSTDATA_PopUpWindow').show();
	$('#CUSTDATA_PUP_OkBtn').unbind("click").click(function(event){ CUSTDATA_ARRAY_SaveEditedRecordToDatabase();  $("#CUSTDATA_PopUpWindow").hide();});
}







function CUSTDATA_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
	myPostArr[1] = validatefix( $('#CUSTDATA_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CUSTDATA_PUP_custcat').val() );
	myPostArr[3] = validatefix( $('#CUSTDATA_PUP_profession').val() );
	myPostArr[4] = validatefix( $('#CUSTDATA_PUP_contact').val() );
	myPostArr[5] = validatefix( $('#CUSTDATA_PUP_address').val() );
	myPostArr[6] = validatefix( $('#CUSTDATA_PUP_area').val() );
	myPostArr[7] = validatefix( $('#CUSTDATA_PUP_city').val() );
	myPostArr[8] = validatefix( $('#CUSTDATA_PUP_afm').val() );
	myPostArr[9] = validatefix( $('#CUSTDATA_PUP_doy').val() );
	myPostArr[10] = validatefix( $('#CUSTDATA_PUP_remarks').val() );
	myPostArr[11] = validatefix( $('#ITEMS_PUP_DeliveryNotes').val() );
	myPostArr[12] = validatefix( $('#CUSTDATA_PUP_floor').val() );
	myPostArr[13] = validatefix( $('#CUSTDATA_PUP_ringname').val() );
	myPostArr[14] =  '-1'; 
	myPostArr[15] = '0';
	if($('#CUSTDATA_PUP_toMobiles').prop("checked")){myPostArr[15] = '1';}
	myPostArr[16] =  '-1'; 
	myPostArr[17] = validatefix( $('#CUSTDATA_PUP_countrycode').val() );
	myPostArr[18] = validatefix( $('#CUSTDATA_PUP_branch').val() );
	myPostArr[19] = validatefix( $('#CUSTDATA_PUP_taxkod').val() );
	myPostArr[20] = []
	myPostArr[20] = CUSTDATA_SELCUST_PHONES_ARRAY;
	


	$.when(CUSTDATA_ARRAY_SaveEditedRecordToDatabaseSTEP1(myPostArr)).done(function(){
		//myPostArr[0] = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][18];
		$.when(CUSTDATA_EditRecord_SyncToMasterSrv(myPostArr)).done(function(){
			   CUSTDATA_ARRAY_getJSON();
		   });  
	   });  
	
	
	
}



function CUSTDATA_ARRAY_SaveEditedRecordToDatabaseSTEP1(inPostArr){
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"300_20",jDataArr:inPostArr},
        success:function(data){
        	//nothing!
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


function CUSTDATA_EditRecord_SyncToMasterSrv(inPostArr){
	
	/*
	try {
		if(MASTERSRVURL!='0.0.0.0'){
			var currServURL = 'http://'+MASTERSRVURL+'/jcommander.php';
				
			return  $.ajax({
		        type:'POST',
		        crossDomain: true,
		        url:currServURL,
		        dataType: "json",
		        data:{param:"300_20",jDataArr:inPostArr},
		        success:function(data){
		        		//Do Something
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			    	// alert('Ajax Master Data Error!');
			    }
		    });
			//---------------------------
		}else{
			return true;
		}
		}
		catch(error) {
		//DO NOTHING
			
		}
	*/
	
	
	
	
}













function  CUSTDATA_ARRAY_DeleteBtn(){
	$('#CUSTDATA_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CUSTDATA_PUP_name').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][1]);
	CUSTDATA_CATEG_ARRAY_BuildPOPUPSELECT(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][4]);
	$('#CUSTDATA_PUP_profession').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][2]);
	$('#CUSTDATA_PUP_contact').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][1]);
	$('#CUSTDATA_PUP_address').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][3]);
	$('#CUSTDATA_PUP_area').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][4]);
	$('#CUSTDATA_PUP_city').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][5]);
	$('#CUSTDATA_PUP_afm').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][6]);
	$('#CUSTDATA_PUP_doy').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][7]);
	$('#CUSTDATA_PUP_remarks').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][3]);
	$('#ITEMS_PUP_DeliveryNotes').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][8]);
	build_CUSTDATA_PhonesBox();
	$('#CUSTDATA_PUP_floor').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][9]);
	$('#CUSTDATA_PUP_ringname').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][6][10]);
	$('#CUSTDATA_PUP_NewPhone').val('');
	$('#CUSTDATA_PUP_toMobiles').prop('checked', false);
	if(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][17]=="1"){	$('#CUSTDATA_PUP_toMobiles').prop('checked', true);}
	
	
	$('#CUSTDATA_PUP_countrycode').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][19]);
	$('#CUSTDATA_PUP_branch').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][20]);
	$('#CUSTDATA_PUP_taxkod').val(CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][21]);
	
	
	$('#CUSTDATA_PopUpWindow').show();
	$('#CUSTDATA_PUP_OkBtn').unbind("click").click(function(event){ CUSTDATA_ARRAY_SaveDeletedRecordToDatabase();  $("#CUSTDATA_PopUpWindow").hide();});
}





function CUSTDATA_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
	myPostArr[1] = validatefix( $('#CUSTDATA_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#CUSTDATA_PUP_reppr').val() );
	myPostArr[3] =  $('#CUSTDATA_PUP_itemGroups').val() ;
	myPostArr[4] =  $('#CUSTDATA_PUP_itemCatColorBtn').val();
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"300_30",jDataArr:myPostArr},
        success:function(data){
                	
        	CUSTDATA_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	CUSTDATA_DELETERecord_SyncToMasterSrv(myPostArr);
	
	
}




function CUSTDATA_DELETERecord_SyncToMasterSrv(inArray){
	
	/*
	if(MASTERSRVURL!='0.0.0.0'){
		
		inArray[0] = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][18];
		//---------------------------
		var currServURL = 'http://'+MASTERSRVURL+'/jcommander.php';
	
		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"300_30",jDataArr:inArray},
	        success:function(data){
	        		//Do Something
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		    	 alert('Ajax Master Data Error!');
		    }
	    });
		//---------------------------
	}
	*/
}









function build_CUSTDATA_PhonesBox(){
	$('#CUSTDATA_PUP_NewPhone').val('');
	

	if(CUSTDATA_ARRAY_POS>=0){
		CUSTDATA_SELCUST_PHONES_ARRAY = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][23];
		}else{
			//CUSTDATA_SELCUST_PHONES_ARRAY = [["-99",'00']];	
		}

	//alert(print_r(CUSTDATA_SELCUST_PHONES_ARRAY));
	
	
	var resultHtml5='';
	
	 for(var t=0;t< CUSTDATA_SELCUST_PHONES_ARRAY.length;t++){
		 
		 if(CUSTDATA_SELCUST_PHONES_ARRAY[t][0]!="-99"){
			 resultHtml5+= '<div class="PopUpWindowFormLineListRecordsBoxDataBox" >';
			 resultHtml5+=  '<div class="PopUpWindowFormLineListRecordsBoxDataField">'+CUSTDATA_SELCUST_PHONES_ARRAY[t][1]+'</div>';
			 resultHtml5+=  '<div class="PopUpWindowFormLineListInputBoxBtnTrash"  onclick="CUSTDATA_PhonesRemoveRecord('+t+');"     ></div>';
			 resultHtml5+=  '</div>';
		 }//end if
      }	//end for
	 
	// alert(resultHtml5);
	 
	 $('#CUSTDATA_PUP_PopUpWindowFormLineListRecordsBox').html(resultHtml5) 

}







function CUSTDATA_PhonesRemoveRecord(inPhoneIdx){
	(CUSTDATA_SELCUST_PHONES_ARRAY).splice(inPhoneIdx, 1);
	build_CUSTDATA_PhonesBox();
}



function CUSTDATA_PhonesAddRecord(){
	var mynewPhone = validatefixNum( $('#CUSTDATA_PUP_NewPhone').val() );
	var okToGo=1;
	if(mynewPhone.length<10){	alert('Λάθος Αριθμός Τηλέφωνου!'); okToGo=0;	}
	var PhoneExists = 0;
	for(var t=0;t< (CUSTDATA_SELCUST_PHONES_ARRAY).length;t++){
		if(CUSTDATA_SELCUST_PHONES_ARRAY[t][1] == mynewPhone){alert('Υπάρχει ήδη!'); okToGo=0;	}
	}
	
	var CustomersThaPhoneExists = "";
	var CurrCustId = '-1';
	if(CUSTDATA_ARRAY_POS>=0){	CurrCustId = CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];	}//end if
	
	var myPostArr= new Array();	
	myPostArr[0] = CurrCustId;
	myPostArr[1] = mynewPhone;
	$.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_20",jDataArr:myPostArr},
        success:function(data){
        PhoneExists = data[0];
        if(PhoneExists=='1'){
        	CustomersThaPhoneExists = data[1];
        	alert('Το Τηλέφωνο υπάρχει ήδη! Πελάτης: '+CustomersThaPhoneExists);
        }
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
	if(okToGo==1){
		var currRecord = [];
		currRecord[0]='-1';
		currRecord[1]=mynewPhone;
		(CUSTDATA_SELCUST_PHONES_ARRAY).push(currRecord); 
		build_CUSTDATA_PhonesBox();
	}
}











function CUSTDATA_ARRAY_PhoneLast_getAjax(){
	 $('#CUSTDATA_SearchFilter').val('');

	var myPostArr = new Array();
	myPostArr[0] = '-1';
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_30",jDataArr:myPostArr},
        success:function(data){
        	var myCaller = data[2];
        	var myCallerPhone =  myCaller.substr(0,10);
        	$('#CUSTDATA_SearchFilter').val(myCallerPhone);
        	CUSTDATA_SEARCHEDPHONENUM = myCallerPhone;
        	CUSTDATA_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}







function CUSTDATA_ARRAY_PhoneList_getAjax(inStatus){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = inStatus;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_40",jDataArr:myPostArr},
        success:function(data){
        	CUSTDATA_RINGS_ARRAY =[];
        	CUSTDATA_RINGS_ARRAY = data;
        	CUSTDATA_RINGS_ARRAY_POS = 0; 
	        
        	CUSTDATA_RINGS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

	
}




function CUSTDATA_RINGS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = CUSTDATA_RINGS_ARRAY.length;
	
	
	if(currArrayLenght>0){CUSTDATA_RINGS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="TopSelectionContainerBlock" id="CUSTDATA_RINGS_Btn'+n+'"   onClick="CUSTDATA_RINGS_ARRAY_SetSelectedGridPos('+n+');"  style="width:500px;">';
		DivHtml += '<a style="width:485px;">'+CUSTDATA_RINGS_ARRAY[n][2]+'</a></div>';
	}	
	$('#CUSTDATA_PUP_TopSELECTWindow').html(DivHtml);
	
	$('#CUSTDATA_PUP_TopSELECTWindow').css("width","520px");
	
	var newDivHeight = (currArrayLenght+1)*50+10;
	if(newDivHeight>600){newDivHeight=600;}
	var newDivHeightPX = newDivHeight + 'px';
	$('#CUSTDATA_PUP_TopSELECTWindow').css("height",newDivHeight);
	$('#CUSTDATA_PUP_TopSELECTWindow').toggle() 
	
	
	
}



function  CUSTDATA_RINGS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	CUSTDATA_RINGS_ARRAY_POS = inValint;
	var myCaller = CUSTDATA_RINGS_ARRAY[CUSTDATA_RINGS_ARRAY_POS][2];
	var myCallerPhone =  myCaller.substr(0,10);
	$('#CUSTDATA_SearchFilter').val(myCallerPhone);
	CUSTDATA_SEARCHEDPHONENUM = myCallerPhone;
	
	$('#CUSTDATA_PUP_TopSELECTWindow').toggle() 
	CUSTDATA_ARRAY_getJSON();
}












function CUSTDATA_BtnCustomerHistory_getAjax(){

	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   CUSTDATA_ARRAY[CUSTDATA_ARRAY_POS][0];
	myPostArr[2] =   "%";   //Stage Filter
	CUSTDATA_DETAIL_ARRAY_ZERO_Init();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_50",jDataArr:myPostArr},
        success:function(data){
        	CUSTDATA_DETAIL_ARRAY_ZERO_Init();
        	if(data.length>0){
        		CUSTDATA_DETAIL_ARRAY = data;
        	}
        	
        	//CUSTDATA_DETAIL_ARRAY_DisplayTotalsData();
        	CUSTDATA_DETAIL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function CUSTDATA_DETAIL_ARRAY_BuildGrid(){
	
	
	var DivHtml = '';
    DivHtml +='<div class="DETAILDivTable" style="min-width:120px;">';
    DivHtml += '</div>';  //end table
    
    var CUSTDATA_DETAIL_ARRAY_OrdersLength = CUSTDATA_DETAIL_ARRAY[1].length;
    for(var ord=0; ord<CUSTDATA_DETAIL_ARRAY_OrdersLength; ord++){
        DivHtml +='<div class="DETAILDivTabletr" style="background-color:#404040 ; color:#EBF5FF;">';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left; " >'+ (CUSTDATA_DETAIL_ARRAY[1][ord][1]).toString().substr(5,11) +'</div>';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:rigth;" >'+ (CUSTDATA_DETAIL_ARRAY[1][ord][4]).toString() +'</div>';
        DivHtml +='<div class="DETAILDivTabletd"  style="text-align:rigth;" ></div>';
        DivHtml += '</div>';  //end tr
        
        var CUSTDATA_DETAIL_ARRAY_CurrOrderOLsLentgh = CUSTDATA_DETAIL_ARRAY[1][ord][7].length;
        for(var ol=0; ol<CUSTDATA_DETAIL_ARRAY_CurrOrderOLsLentgh; ol++){
        	 var currStage =  CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][5];
        	 if(currStage=='1'){   DivHtml +='<div class="DETAILDivTabletr">';  }
        	 if(currStage=='2'){   DivHtml +='<div class="DETAILDivTabletrStage2">';  }
        	 if(currStage=='3'){   DivHtml +='<div class="DETAILDivTabletrStage3">';  }

        	 var currOLitemQTY = Math.round(( parseFloat( CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][3] ) )*1000)/1000
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:center;" >'+ currOLitemQTY.toString() +'</div>';
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left;" >'+((CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][2]).toString()) +'</div>';
             DivHtml +='<div class="DETAILDivTabletd"  style="text-align:right;" >'+((CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][4]).toString()) +'</div>';
        	 DivHtml += '</div>';  //end tr
        	 
        	 var CUSTDATA_DETAIL_ARRAY_CurrOrderREMOLsLentgh = CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][10].length;
        	 for(var remln=0; remln<CUSTDATA_DETAIL_ARRAY_CurrOrderREMOLsLentgh; remln++){
 	            DivHtml +='<div class="DETAILDivTabletr" >';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:center;" > </div>';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:left;" >'+((CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][10][remln][1]).toString()) +'</div>';
	            DivHtml +='<div class="DETAILDivTabletd"  style="text-align:right;" >'+((CUSTDATA_DETAIL_ARRAY[1][ord][7][ol][10][remln][3]).toString()) +'</div>';
	            DivHtml += '</div>';  //end tr
        	 }//end for remln
        	
        }//end for ol
        
    }//end for ord
	   
	   
	//$('#CUSTDATA_SelTblAnalysis').html(DivHtml);
	
	$('#CUSTDATA_PUP_TopSELECTWindow').css("width","220px");
	$('#CUSTDATA_PUP_TopSELECTWindow').css("height","500px");
	$('#CUSTDATA_PUP_TopSELECTWindow').html(DivHtml);
	$('#CUSTDATA_PUP_TopSELECTWindow').toggle() ;
	   
}








function CUSTDATA_DETAIL_ARRAY_ZERO_Init(){
	CUSTDATA_DETAIL_ARRAY_POS=0;
	CUSTDATA_DETAIL_ARRAY  = [];
	CUSTDATA_DETAIL_ARRAY[0] =[]  //    array() //GENERAL INFO
	CUSTDATA_DETAIL_ARRAY[0][0] ='-1'; //AccId
	CUSTDATA_DETAIL_ARRAY[0][1] ='NONE'; //AccName
	CUSTDATA_DETAIL_ARRAY[0][2] ='0';   //AccStage
	CUSTDATA_DETAIL_ARRAY[0][3] ='----/--/-- --:--:--';   //AccDttm
	CUSTDATA_DETAIL_ARRAY[0][4] ='-1'  //TblId
	CUSTDATA_DETAIL_ARRAY[0][5] ='-1'  //chargeWaiterName
	CUSTDATA_DETAIL_ARRAY[0][6] = '0.00'  ; //AccTotal
	CUSTDATA_DETAIL_ARRAY[0][7] = '0.00'  ; //Acc Balance
	CUSTDATA_DETAIL_ARRAY[0][8] = '-1'  ; //custId

	CUSTDATA_DETAIL_ARRAY[1]   =[] //    array() //Orders
	CUSTDATA_DETAIL_ARRAY[1][0]   =[] 
	CUSTDATA_DETAIL_ARRAY[1][0][0] = '-1';  //orderId
	CUSTDATA_DETAIL_ARRAY[1][0][1] ='----/--/-- --:--:--'; //orderDttm
	CUSTDATA_DETAIL_ARRAY[1][0][2] ='-1';   // orderStage
	CUSTDATA_DETAIL_ARRAY[1][0][3] ='-1'; // orderWaiterId
	CUSTDATA_DETAIL_ARRAY[1][0][4] ='NONE'; //orderWaiterName
	CUSTDATA_DETAIL_ARRAY[1][0][5] =''; //NULL
	CUSTDATA_DETAIL_ARRAY[1][0][6] =''; //NULL

	CUSTDATA_DETAIL_ARRAY[1][0][7] =[];     
	CUSTDATA_DETAIL_ARRAY[1][0][7][0] =[]; // array() // Orderlines
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][0] = '-1';   //ordlnId
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][1] = '-1';  // ordln itemId
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][2] = '';  //ordln itemName
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][3] = '0'; //ordln qty
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][4] = '0.00'; // ordln price
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][5] = '-1';  //ordln stage
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][6] = '-1';  //ordln srvOrderId
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][7] = '';  //ordln srvOrderName
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][8] = '1'; // PricelistId
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][9] = ''; // NULL
	
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10] =[] ;  //  array() // Orderline Remarks
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0] =[] 
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][0] = '-1'; //con Id
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][1] = '';  //con Name
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][2] ='0'; //con qty
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][3] ='0.00'; //con Price
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][4] = '-1';  //con fk_RemarkMult
	CUSTDATA_DETAIL_ARRAY[1][0][7][0][10][0][5] = '';   //con fk_RemarkMult NAME

}










function CCUSTDATA_BtnDownloadDataFromAFM(){
	
	var currAFMtyped = validatefixNum( $('#CUSTDATA_PUP_afm').val() );
	//                                 39482602                                    039482602
	if(currAFMtyped <999999 || currAFMtyped>999999999){
		alert('Λάθος στο ΑΦΜ !');
		return;
	}
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   currAFMtyped;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"300_80",jDataArr:myPostArr},
        success:function(data){
        	CUSTDATA_DETAIL_ARRAY_ZERO_Init();
        	if(data.length>0){
        		CUSTDATA_DETAIL_ARRAY = data;
        	}
        	
        	//CUSTDATA_DETAIL_ARRAY_DisplayTotalsData();
        	CUSTDATA_DETAIL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
}

