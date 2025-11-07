//Copyright Droggitis IT Systems

var GRID_SORT_BY_COL = -1;
var GRID_SORT_ACCDESC = 2;

var DatePicker_DateFormat = 'dd-mm-yy';
var DatePicker_TimeFormat = 'HH:mm';
var DatePicker_DateTimeFormat = 'dd-mm-yy HH:mm';

var DTFORMAT = 'DD-MM-YYYY';
var JOBNAME = 'RSystem';

var RSYSTEM_REQUEST = "NOREQUEST";
var RSYSTEM_REQUEST_DATA="";


var MASTERSRVURL = 'swcontrol.droggitis.com';
var INSTALLATION = "1"


var VALIDATIONARRAY =[];
var INTERVAL_OKTOGO =0;


var RSYSTEM_CLICKTIME = 0;
var RSYSTEM_CLICKDIFF=1000;
var  RSYSTEM_GLOBALDATA =[];

var POSNEW_PASSED_ACCNAME = '..';

/*
 * 	
    	 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
 */


var BtnColors = [['#F0F0F0','Default'],	['#cc3300','Red'],['#cc6600','Red2'],['#cc9900','Red3'], ['#00FF00','Green'],['#00e600','Green2'],['#33ff33','Green3'],['#b3ffb3','Green4'],
['#0000FF','Blue'],['#00bfff','Blue2'],['#00ffff','Blue3'],['#e6e6ff','Blue4'],	['#FFFF00','Yellow'],['#ffff99','Yellow2'],['#ffffe6','Yellow3'],
['#FF6600','Orange'],['#FF99FF','Pink'],['#E8E8E8','Light Grey'],	['#FFFFFF','White'],['#a6872b','Brown']];

//var LOGIN_UNAME='GUEST';
//var USER_ID='1';


const setTheme = theme => document.documentElement.className = theme;

function adjustCurrentCssTheeme(){
	setTheme(CURRCSSTHEEME);
}



$(document).ready(function(){
	//setTheme = theme => document.documentElement.className = theme;
	//setTheme(CURRCSSTHEEME);
	
	//const setTheme = theme => document.documentElement.className = theme;
	adjustCurrentCssTheeme();
	
	
	
	RSYSTEM_CLICKTIME = new Date().getTime();
	 
	 
	//alert('CURRUSERLEVEL: '+CURRUSERLEVEL);
	
	/*
	 $("*").dblclick(function(e){
		    e.preventDefault();
		  });
	 */
	
	// $('*').off('dblclick');
	 
	$('#loginUserName').html(LOGIN_UNAME);
	
	$('#loginUserName').unbind("click").click(function(event) { LoginWindow(); 		});
	$('#loginIcon').unbind("click").click(function(event) { LoginWindow(); 		});
	
    $('#menuIcon').unbind("click").click(function(event){ 		$("#MenuContainer").toggle();    });
    $('#Logo').unbind("click").click(function(event){ 		$("#MenuContainer").toggle();    });
    

    tab99();
    
    if(CURRUSERLEVEL!='0'){
	    $.when(RSystemValidateData_getJSON() ).done(function(){
	    	if(INSTALLATION=='1'){
				RSYSTEM_PostValidate();
			    RSYSTEM_ValidationPopup();
	    	}
		 });
	}
    
    //alert('LITEEDITION:'+LITEEDITION);
    if(LITEEDITION==1){
	   	 $('.MenuContainer').css("height","450px");    	
	   }else { $('.MenuContainer').css("height","530px");    	 } 
   
    /*
     *     if(LITEEDITION==1){
	   	 $('.MenuContainer').css("height","360px");    	
	   }else { $('.MenuContainer').css("height","530px");    	 } 
     */
    
  
    
    $('#JobName').unbind("click").click(function(event){ 		testCrossDomainDataSync();   });
    
    
    //  alert('LITEEDITION:'+LITEEDITION + '      ');
    //alert(LOGIN_UNAME);
   // FireBaseInit();
    
});	






function testCrossDomainDataSync(){
	//alert('testCrossDomainDataSync  ' + MASTERSRVURL+'    ');


	var myPostArr= new Array();	
	myPostArr[0] = 'TEST00';
	myPostArr[1] = 'TEST01';
	myPostArr[2] = 'TEST02';
	
	if(MASTERSRVURL!='0.0.0.0'){
		//---------------------------
		var currServURL = 'http://'+MASTERSRVURL+'/jcommander.php';
		
		return  $.ajax({
	        type:'POST',
	        crossDomain: true,
	        url:currServURL,
	        dataType: "json",
	        data:{param:"TEST",jDataArr:myPostArr},
	        success:function(data){
	        	 	//Do Something
	        	   // alert('testCrossDomainDataSync  Success!  ' + print_r(data));
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Master Data Error!');
		    }
	    });
		//---------------------------
	}
	
	
	
	
}










function RSystemValidateData_getJSON(){
	//alert('CURRUSERLEVEL:'+CURRUSERLEVEL);
	if(CURRUSERLEVEL>0){	SALES1_DETAIL_ARRAY_ZERO_Init();  }
	
	var myPostArr= new Array();	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"0010",jDataArr:myPostArr},
        success:function(data){
        		VALIDATIONARRAY =[];
        		VALIDATIONARRAY = data;      
        		MASTERSRVURL = VALIDATIONARRAY[4];
        		INSTALLATION = VALIDATIONARRAY[7];
        		
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function RSYSTEM_PostValidate(){
	//SEND DATA TO RSYSTEM_DROGGITIS
}




function RSYSTEM_ValidationPopup(){
	

	var currDaysLeft = parseInt(VALIDATIONARRAY[2]);
	var doLock = parseInt(VALIDATIONARRAY[1]);
	
	//alert('TECHLOG_ValidationPopup  currDaysLeft:'+currDaysLeft+'      doLock:'+doLock);
	//CURRUSERLEVEL
	
	
	if(CURRUSERLEVEL>=0){
		if(currDaysLeft<15 && currDaysLeft>=0 && doLock==0){
			//alert('TECHLOG_ValidationPopup01');
			var currCustomerMessage = 'Οι κωδικοί σας λήγουν σε '+VALIDATIONARRAY[2]+' ημέρες.'
			$('#VALIDATE_PUP_MSG').val(currCustomerMessage);
			$("#VALIDATE_PopUpWindow").show();
			$('#VALIDATE_PUP_CancelBtn').unbind("click").click(function(event){  $("#VALIDATE_PopUpWindow").hide();  });
			$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){   $("#VALIDATE_PopUpWindow").hide(); });
	
		}
		
		
		if(currDaysLeft<0 && doLock==0){
			//alert('TECHLOG_ValidationPopup02');
			var currCustomerMessage = 'Οι κωδικοί σας έχουν λήξει.'
				$('#VALIDATE_PUP_MSG').val(currCustomerMessage);
				$("#VALIDATE_PopUpWindow").show();
				$('#VALIDATE_PUP_CancelBtn').unbind("click").click(function(event){	$("#VALIDATE_PopUpWindow").hide(); 	});
				$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  $("#VALIDATE_PopUpWindow").hide();   submitLogout(); });
				
				setTimeout( function(){ 
					 submitLogout();
				  }  , 300000 );
				
				
				
		}
		
		
		
		if(doLock==1){
			//alert('TECHLOG_ValidationPopup03');
			var currCustomerMessage = 'ΚΛΕΙΔΩΜΕΝΗ ΕΦΑΡΜΟΓΗ - ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΕ ΔΙΑΧΕΙΡΙΣΤΗ.'
				$('#VALIDATE_PUP_MSG').val(currCustomerMessage);
				$("#VALIDATE_PopUpWindow").show();
				$('#VALIDATE_PUP_CancelBtn').unbind("click").click(function(event){	$("#VALIDATE_PopUpWindow").hide(); 	});
				$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  $("#VALIDATE_PopUpWindow").hide();   submitLogout();});
				//$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  window.location.href = 'validationcodes.php';  });
	
				setTimeout( function(){ 
					 submitLogout();
				  }  , 3000 );
		}
	
	}
	
	
	/*
	var currDaysLeft = parseInt(VALIDATIONARRAY[2]);
	
	if(currDaysLeft<15){
		var currCustomerMessage = 'Οι κωδικοί σας λήγουν σε '+VALIDATIONARRAY[2]+' ημέρες.'
		$('#VALIDATE_PUP_MSG').val(currCustomerMessage);
		$("#VALIDATE_PopUpWindow").show();
		$('#VALIDATE_PUP_CancelBtn').unbind("click").click(function(event){  $("#VALIDATE_PopUpWindow").hide();  });
		$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){   $("#VALIDATE_PopUpWindow").hide(); });
		//$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  window.location.href = 'validationcodes.php';  });

	}
	
	
	if(currDaysLeft<0){
		var currCustomerMessage = 'Οι κωδικοί σας έχουν λήξει.'
			$('#VALIDATE_PUP_MSG').val(currCustomerMessage);
			$("#VALIDATE_PopUpWindow").show();
			$('#VALIDATE_PUP_CancelBtn').unbind("click").click(function(event){	$("#VALIDATE_PopUpWindow").hide(); 	});
			$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  $("#VALIDATE_PopUpWindow").hide();  });
			//$('#VALIDATE_PUP_OkBtn').unbind("click").click(function(event){  window.location.href = 'validationcodes.php';  });

			
			setTimeout( function(){ 
				 submitLogout();
			  }  , 6000 );
	}
	*/
	
	
	
}








function LoginWindow(){
	//alert('Yo! ' + LOGIN_UNAME);
	$("#myLoginPopUpWindow_username").val('');
	$("#myLoginPopUpWindow_password").val('');
	if(LOGIN_UNAME=='GUEST'){
		$("#myLogoutPopUpWindow").hide();
		$("#myLoginPopUpWindow").show();
		$('#myLoginPopUpWindow_CancelBtn').unbind("click").click(function(event) { 		$("#myLoginPopUpWindow").hide();		});
		$('#myLoginPopUpWindow_OkBtn').unbind("click").click(function(event) { 	 submitUserNamePassword();   $("#myLoginPopUpWindow").show();	 	});
	}else{
		$("#myLoginPopUpWindow").hide();
		$("#myLogoutPopUpWindow").show();
		$('#myLogoutPopUpWindow_CancelBtn').unbind("click").click(function(event) { 		$("#myLogoutPopUpWindow").hide();		});
		$('#myLogoutPopUpWindow_OkBtn').unbind("click").click(function(event) { 	 submitLogout();   $("#myLogoutPopUpWindow").hide();	 	});

	}
	
	
	
	
	/*
	if(LOGIN_UNAME=='GUEST'){
		//$("#myLogoutPopUpWindow").css("visibility","hidden");
		//$("#myLoginPopUpWindow").css("visibility","visible");
		$("#myLogoutPopUpWindow").hide();
		$("#myLoginPopUpWindow").show();
		$('#myLoginPopUpWindow_CancelBtn').unbind("click").click(function(event) { 		$("#myLoginPopUpWindow").hide();		});
		$('#myLoginPopUpWindow_OkBtn').unbind("click").click(function(event) { 	 submitUserNamePassword();   $("#myLoginPopUpWindow").show();	 	});
	}else{
		//$("#myLoginPopUpWindow").css("visibility","hidden");
		//$("#myLogoutPopUpWindow").css("visibility","visible");
		$("#myLoginPopUpWindow").hide();
		$("#myLogoutPopUpWindow").show();
		$('#myLogoutPopUpWindow_CancelBtn').unbind("click").click(function(event) { 	
			$("#myLogoutPopUpWindow")).hide();			
		});
		$('#myLogoutPopUpWindow_OkBtn').unbind("click").click(function(event) { submitLogout(); 	$("#myLogoutPopUpWindow")).hide();		 });
	}
	*/
	
	
}




function submitUserNamePassword(){
	
	
	//alert('AutoLoginQ '+AUTOLOGIN+'   uuname:' +AUTOLOGINUSER+'     pswd:'+ AUTOLOGINPSWD );
	
	var typedUname =  validatefix($('#myLoginPopUpWindow_username').val());
	var typedPswd =  validatefix($('#myLoginPopUpWindow_password').val());
	//alert(typedUname + '    pswd:'+typedPswd);
	if(AUTOLOGIN=='1' && typedUname==''  &&  typedPswd==''){
		//alert('AUTO ON!!!!');
		typedUname = AUTOLOGINUSER;
		typedPswd = AUTOLOGINPSWD;
	}
	
	var myform = document.createElement("form");
	myform.setAttribute("method", "POST");
	myform.setAttribute("action", "index.php");
    var hiddenField1 = document.createElement("input");   hiddenField1.setAttribute("type", "hidden");
    hiddenField1.setAttribute("name", "username");  hiddenField1.setAttribute("value", typedUname);
    myform.appendChild(hiddenField1);
    var hiddenField2 = document.createElement("input");   hiddenField2.setAttribute("type", "hidden");
    hiddenField2.setAttribute("name", "pswd");  hiddenField2.setAttribute("value", typedPswd);
    myform.appendChild(hiddenField2);
    document.body.appendChild(myform); 
    myform.submit();	
}



function submitLogout(){
	var typedUname =  'guest';
	var typedPswd =  'guest';
	var form = document.createElement("form");
	form.setAttribute("method", "POST");
	form.setAttribute("action", "index.php");
    var hiddenField1 = document.createElement("input");   hiddenField1.setAttribute("type", "hidden");
    hiddenField1.setAttribute("name", "username");  hiddenField1.setAttribute("value", typedUname);
    form.appendChild(hiddenField1);
    var hiddenField2 = document.createElement("input");   hiddenField2.setAttribute("type", "hidden");
    hiddenField2.setAttribute("name", "pswd");  hiddenField2.setAttribute("value", typedPswd);
    form.appendChild(hiddenField2);
    document.body.appendChild(form); 
    form.submit();	
}




function tab10(){JOBNAME='Πωλήσεις';  displayMenuSelection('init_sales');}
function tab20(){JOBNAME='Είδη';  displayMenuSelection('init_items');}
function tab30(){JOBNAME='Πελάτες';  displayMenuSelection('init_customers');}
function tab40(){JOBNAME='Reports';  displayMenuSelection('init_reports');}
function tab90(){JOBNAME='Ρυθμίσεις';  displayMenuSelection('init_settings');}

//function tab99(){JOBNAME='Περί του Προγράμματος';  displayMenuSelection('about'); ABOUT_Init();}
function tab99(){JOBNAME='Περί του Προγράμματος';  displaySubMenuSelection('about'); ABOUT_Init();}



function tab100(){JOBNAME='Πωλήσεις Εντός';  displaySubMenuSelection('sales_inside');  RSYSTEM_REQUEST == "NOREQUEST";   SALES1_Init();}
function tab102(){JOBNAME='Delivery';  displaySubMenuSelection('sales_delivery'); SALES2_Init();}
function tab103(){JOBNAME='TakeAway';  displaySubMenuSelection('sales_takeaway'); SALES3_Init();}
function tab105(){JOBNAME='Τιμολόγιο Από ΑΠΛ';  displaySubMenuSelection('sales_timologio'); SLTIMOL_Init();}

//function tab110(){JOBNAME='Πληρωμές Τραπεζιών';  displaySubMenuSelection('sales_payments'); SALESPAY_Init();}
function tab112(){JOBNAME='Πληρωμές Παραστατικών';  displaySubMenuSelection('sales_parpayments'); SALESPARPAY_Init();}

function tab114(){JOBNAME='POS Payments';  displaySubMenuSelection('sales_pospayments'); SLSPOSPAY_init();}



function tab116(){JOBNAME='Εκκρεμή Δελτία Παραγγελίας (Πάροχος)';  displaySubMenuSelection('sales_pendingdap'); SLSPENDING_init();}



function tab120(){JOBNAME='Κλείσιμο Ημέρας';  displaySubMenuSelection('sales_closeday'); }



function tab130(){JOBNAME='Ακυρωτικά - Πιστωτικά';  displaySubMenuSelection('sales_canclelations'); SALESCANCEL_Init();}



function tab140(){JOBNAME='Waiter Calls';  displaySubMenuSelection('sales_waitercalls'); SLWCALLS_Init();}


function tab150(){JOBNAME='Cloud Connector';  displaySubMenuSelection('sales_cloudconnector'); SLCLOUDCONN_init();}

function tab180(){JOBNAME='MyData - Πάροχος';  displaySubMenuSelection('sales_mydata'); SLSMYDATA_init();}





function tab001(){JOBNAME='Νέα Παραγγελία';  displayPOSDivSelection('pos_new'); POSNEW_Init(); }
function tab001_02(){JOBNAME='Delivery';  displayPOSDivSelection('pos_delivery'); POSDLVR_Init(); }
function tab001_03(){JOBNAME='TakeAway..';  displayPOSDivSelection('pos_newTakeaway'); POSTAKAW_Init(); }

function tab002(){JOBNAME='Extas Γραμμής Παραγγελίας';  displayPOSDivSelection('pos_newremarks');POSNEWREMARKS_Init(); }
function tab003(){JOBNAME='Έκδοση  Προσωρινών Παραστατικών';  displayPOSDivSelection('pos_newinvoice'); POSNEWINV_Init();}
function tab004(){JOBNAME='Κλείσιμο  Λογαριασμού - Πληρωμές';  displayPOSDivSelection('pos_newpay'); POSNEWPAY_Init();}



function tab005(){JOBNAME='Εικόνα Λογαριασμού';  displayPOSDivSelection('pos_newview'); POSNEWVIEW_Init();}
function tab006(){JOBNAME='Μεταφορά Τραπεζιού';  displayPOSDivSelection('pos_newtblmove'); POSNEWTBLMV_Init();}
function tab007(){JOBNAME='Αποστολή Note';  displayPOSDivPOPUPSelection('pos_newmsg'); POSNEWMSG_init(); }
function tab008(){JOBNAME='Έκδοση Εκκρ.Προσωριών';  displayPOSDivPOPUPSelection('pos_newreceiptall'); POSNEWRCPTALL_init(); }
function tab008a(){JOBNAME='Εξόφληση Εκκρ.Τελικών Αποδ.(Μ)';  displayPOSDivPOPUPSelection('pos_newpayall'); POSNEWPAYALL_init(); }
function tab008b(){JOBNAME='Αλλαγή Σερβιτόρου';  displayPOSDivPOPUPSelection('pos_newchgwaiter'); POSNEWCHWTR_init(); }
//function tab008c(){JOBNAME='Εξόφληση';  displayPOSDivPOPUPSelection('pos_newpoppay'); POSNEWPOPPAY_init(); }
function tab008d(){JOBNAME='Λογαρ. χωρίς Τραπέζι';  displayPOSDivPOPUPSelection('pos_newnotblacc'); POSNEWNOTBLACC_init(); }







function tab200(){JOBNAME='Groups Ειδών';  displaySubMenuSelection('items_groups'); ITEMGROUPS_init();}
function tab202(){JOBNAME='Κατηγορίες Ειδών';  displaySubMenuSelection('items_cats');ITEMCATS_init();}
function tab204(){JOBNAME='Είδη';  displaySubMenuSelection('items_items'); ITEMS_init();}
function tab210(){JOBNAME='Κατηγορίες Remarks';  displaySubMenuSelection('items_remarkcats');ITEMREMARKCATS_init();}
function tab212(){JOBNAME='Remarks';  displaySubMenuSelection('items_remarks');ITEMREMARKS_init();}
function tab214(){JOBNAME='Remarks σε Είδη';  displaySubMenuSelection('items_itemremarks'); ITEMSCONREMARKS_init();}
function tab220(){JOBNAME='Tιμοκατάλογοι';  displaySubMenuSelection('items_pricelists');ITEMPRICELISTS_init();}
function tab222(){JOBNAME='Τιμές Ειδών';  displaySubMenuSelection('items_itemprices'); ITEMPRICES_init();}
function tab224(){JOBNAME='Τιμές Remarks';  displaySubMenuSelection('items_remarkprices');REMARKPRICES_init();}
function tab230(){JOBNAME='Μερίδες';  displaySubMenuSelection('items_portions'); ITEMPORTIONS_init();}



function tab300(){JOBNAME='Πελάτες';  displaySubMenuSelection('cust_data'); CUSTDATA_init();}
function tab310(){JOBNAME='Εισερχ.Κλήσεις';  displaySubMenuSelection('cust_phonecalls');}
function tab320(){JOBNAME='Κινήσεις Πελατών';  displaySubMenuSelection('cust_kiniseis');CUSTKIN_init();}
function tab330(){JOBNAME='Υπόλοιπα Πελατών';  displaySubMenuSelection('cust_balances');}
function tab340(){JOBNAME='Καρτέλες Πελατών';  displaySubMenuSelection('cust_karteles');}



function tab400(){JOBNAME='Z Report';  displaySubMenuSelection('rep_zreport');}
function tab402(){JOBNAME='Κλείσιμο Σερβιτόρων';  displaySubMenuSelection('rep_waiters'); REPWAITERS_init();}
function tab404(){JOBNAME='Ανοιχτά Τραπέζια';  displaySubMenuSelection('rep_opentables');}
function tab410(){JOBNAME='Λογιστική Κατάσταση';  displaySubMenuSelection('rep_logistiki');}
function tab412(){JOBNAME='Λογιστική Κατάσταση (Συνοπτική)';  displaySubMenuSelection('rep_logistiki2');}


function tab420(){JOBNAME='Εκδ.Παραστατικά';  displaySubMenuSelection('rep_parastatika'); REPPARASTL_Init();}
function tab422(){JOBNAME='Παραγγελίες';  displaySubMenuSelection('rep_orders'); REPORDERS_Init();  }

function tab430(){JOBNAME='Export Data';  displaySubMenuSelection('rep_exportdata'); }


function tab440(){JOBNAME='Στατιστικά Ειδών';  displaySubMenuSelection('rep_statitems');  REPSTATITEMS_init();}
//function tab440(){JOBNAME='Στατιστικά Ειδών';  displaySubMenuSelection('rep_statitems');}
function tab442(){JOBNAME='Στατιστικά Πελατών';  displaySubMenuSelection('rep_statcustomers');}
function tab444(){JOBNAME='Στατιστικά Τραπεζιών';  displaySubMenuSelection('rep_stattables');}
function tab446(){JOBNAME='Στατιστ.Ειδών ανά Σερβιτόρο';  displaySubMenuSelection('rep_statwitems');REPSTATITWS_init();}

function tab448(){JOBNAME='Στατιστ.Ειδών ανά Πελάτη';  displaySubMenuSelection('rep_statcustitems');REPSTATITCUST_init();}

function tab450(){JOBNAME='Χρόνοι Παραμονής';  displaySubMenuSelection('rep_srvtime');REPSTATITCUST_init();}
function tab452(){JOBNAME='Πωλήσεις Ανά Ώρα';  displaySubMenuSelection('rep_salesperhour');REPSTATITCUST_init();}



function tab470(){JOBNAME='Κατ.Ελέγχου.';  displaySubMenuSelection('rep_checkall');REPCHKALL_init();}



function tab480(){JOBNAME='MyData Report.';  displaySubMenuSelection('rep_mydata');REPMYDATA_init();}
















function tab900(){JOBNAME='Γενικές Παράμετροι';  displaySubMenuSelection('cnf_general'); CNFGENERAL_Init();}
function tab902(){JOBNAME='Χρήστες';  displaySubMenuSelection('cnf_users'); CNFUSERS_init();}

function tab905(){JOBNAME='Άδειες Χρήσης';  displaySubMenuSelection('cnf_licencies'); CNFLICNC_init();}

function tab910(){JOBNAME='Εκτυπωτές';  displaySubMenuSelection('cnf_printers'); CNFPRINTERS_init();}
function tab912(){JOBNAME='Εκτυπώσεις Κουζίνας';  displaySubMenuSelection('cnf_print_kitchen'); CNFKITCHENPRINTERS_init();}
function tab913(){JOBNAME='Extra Εκτυπ. Κουζίνας';  displaySubMenuSelection('cnf_print_kitchen2'); CNFKITCHENPRN2_init();}

function tab914(){JOBNAME='Εκτυπώσεις Παραστατικών';  displaySubMenuSelection('cnf_print_parast'); CNFPARASTPRINTERS_init();}
function tab920(){JOBNAME='Πόστα';  displaySubMenuSelection('cnf_rest_posts');  CNFRESTPOSTS_init();}
function tab922(){JOBNAME='Τραπέζια';  displaySubMenuSelection('cnf_rest_tables'); CNFRESTTABLES_init();}
function tab924(){JOBNAME='Πλάνο Τραπεζιών';  displaySubMenuSelection('cnf_rest_plan'); CNFRESTPLAN_Init();}
function tab930(){JOBNAME='Σερβιτόροι';  displaySubMenuSelection('cnf_rest_waiters'); CNFRESTWAITERS_init();}


function tab931(){JOBNAME='Συντελεστές ΦΠΑ';  displaySubMenuSelection('cnf_vat'); CNFVAT_init();}

function tab932(){JOBNAME='Τμήματα Ταμεικών';  displaySubMenuSelection('cnf_tameiakideps'); CNFTAMDEPS_init();}

function tab934(){JOBNAME='Τρόποι Πληρωμής';  displaySubMenuSelection('cnf_paytypes'); CNF_PAYTYPES_init();}
function tab936(){JOBNAME='Συσκευές POS';  displaySubMenuSelection('cnf_posdevices');  CNFPOSDEV_init();}
function tab938(){JOBNAME=' POS Vendors';  displaySubMenuSelection('cnf_posvendors');  CNFPOSVEND_init();}




function tab940(){JOBNAME='Data Sync';  displaySubMenuSelection('cnf_datasync'); }
function tab942(){JOBNAME='iHost Logs';  displaySubMenuSelection('cnf_ihostlogs'); CNFIHOSTLOG_init();}

function tab950(){JOBNAME='Groups Παραστατικών';  displaySubMenuSelection('cnf_pargroups'); CNFPARGROUPS_init();}
function tab952(){JOBNAME='Τύποι Παραστατικών';  displaySubMenuSelection('cnf_partypes'); CNFPARTYPES_init();}
function tab954(){JOBNAME='Σειρές Παραστατικών';  displaySubMenuSelection('cnf_parseires'); CNFPARSEIRES_init();}


function tab980(){JOBNAME='RSystem3-Cloud Update';  displaySubMenuSelection('cnf_rs3cloudupd'); }


function tab990(){JOBNAME='RSystem2 data import';  displaySubMenuSelection('cnf_import_rsystemg2'); }


function tab992(){JOBNAME='Backup Database';  displaySubMenuSelection('cnf_backupdatabase');CNFBACKUP_init(); }


function tab998(){JOBNAME='Stress Test';  displaySubMenuSelection('cnf_stresstest'); SNFSTRESS_init(); }

function tab999(){JOBNAME='Γενική Διαγραφή Δεδομένων';  displaySubMenuSelection('cnf_delldata'); CNFDELDATA_init();}







function displayMenuSelection(inDiv){
	INTERVAL_OKTOGO = 0;
	$("#MenuContainer").hide();
	$('#JobName').html(JOBNAME);
	$('.MainPrgdiv').hide();
	$('.POSDiv').hide();
	//$('.subMenuItem').hide();
	$(".PopUpWindow").hide();
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).show();
	//document.getElementById(inDiv).style.visibility='visible';	
}



function displaySubMenuSelection(inDiv){
	INTERVAL_OKTOGO = 0;
	//$("#MenuContainer").hide(); 
	$('#JobName').html(JOBNAME);
	$('.MainPrgSubdiv').hide();
	$('.POSDiv').hide();
	$(".PopUpWindow").hide();
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).show();
	//document.getElementById(inDiv).style.visibility='visible';	
}




function displayPOSDivSelection(inDiv){
	INTERVAL_OKTOGO = 0;
	$('#JobName').html(JOBNAME);
	$('.POSDiv').hide();
	//$(".PopUpWindow").hide();   
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).show();
	//document.getElementById(inDiv).style.visibility='visible';	
}




function displayPOSDivPOPUPSelection(inDiv){
	INTERVAL_OKTOGO = 0;
	$('#JobName').html(JOBNAME);
	//$('.POSDiv').hide();
	//$(".PopUpWindow").hide();   
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).show();
	//document.getElementById(inDiv).style.visibility='visible';	
}





/*
 * 
function displayMenuSelection(inDiv){
	$("#MenuContainer").hide();
	$('#JobName').html(JOBNAME);
	$('.MainPrgdiv').css("visibility","hidden");
	$('.POSDiv').css("visibility","hidden");
	//$('.subMenuItem').css("visibility","hidden");
	$(".PopUpWindow").hide();
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).css("visibility","visible");
	//document.getElementById(inDiv).style.visibility='visible';	
}



function displaySubMenuSelection(inDiv){
	//$("#MenuContainer").css("visibility","hidden"); 
	$('#JobName').html(JOBNAME);
	$('.MainPrgSubdiv').css("visibility","hidden");
	$(".PopUpWindow").hide();
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).css("visibility","visible");
	//document.getElementById(inDiv).style.visibility='visible';	
}




function displayPOSDivSelection(inDiv){
	$('#JobName').html(JOBNAME);
	$('.POSDiv').css("visibility","hidden");
	//$(".PopUpWindow").css("visibility","hidden");   
	var jqinDiv = '#'+inDiv;
	$(jqinDiv).css("visibility","visible");
	//document.getElementById(inDiv).style.visibility='visible';	
}

 */


















function validatefix(inUserInput){
	inUserInput = inUserInput + ' ';
	if(inUserInput==''){inUserInput=' ';} 
	var inStr = inUserInput.toString();
	inStr = inStr.trim();
	//inStr += ' ';
	// var cleanString = inStr.replace(/[\|&;\$%@"<>\(\)\+,]/g, "");
	var cleanString = inStr.replace(/[\|&;\$%@"'/<>\(\)\+,]/g, "");
	//var cleanString = inStr.replace(/[\|&;\$%"<>\(\)\+?=,]/g, " ");
	
	//alert ('pvalidatefix from->' + inUserInput + '    to->' + cleanString);
	return cleanString;	
}



function validatefixNum(inUserInput){
	inUserInput = inUserInput + ' ';
	if(inUserInput==''){inUserInput=' ';} 
	var inStr = inUserInput.toString();
	inStr = inStr.trim();
	//var cleanString = inStr.replace(/[\|&;\$%"<>\(\)\+?=,]/g, ".");
	var cleanString = inStr.replace(/[\|&;\$%@"'/<>\(\)\+,]/g, ".");
	var num1 = Number(cleanString);
	if (num1 == 'NaN'){num1='0';}
	if (isNaN(num1)){num1='0';}
	return num1;	
}





function validatefix2(inUserInput){
	inUserInput = inUserInput + ' ';
	if(inUserInput==''){inUserInput=' ';} 
	var inStr = inUserInput.toString();
	inStr = $.trim(inStr);
	var cleanString = inStr.replace(/[\|&;\$"<>\(\)\+?=,]/g, " ");
	//alert ('pvalidatefix from->' + inUserInput + '    to->' + cleanString);
	return cleanString;	
}


//-----------------SORT Function ------------------------------------------



var sort_by = function(field, reverse, primer){
	  

	   var key = primer ? 
	       function(x) {return primer(x[field])} : 
	       function(x) {return x[field]};

	   reverse = [-1, 1][+!!reverse];

	   return function (a, b) {
	       return a = key(a), b = key(b), reverse * ((a > b) - (b > a));
	     } 

}





function myGridSortingAcc(a,b) {
a = a[GRID_SORT_BY_COL];
b = b[GRID_SORT_BY_COL];
return a == b ? 0 : (a < b ? -1 : 1);
}


function myGridSortingDesc(a,b) {
a = a[GRID_SORT_BY_COL];
b = b[GRID_SORT_BY_COL];
return a == b ? 0 : (a < b ? 1 : -1);
}




function getArrayPOSoutOfId(inArray,inID){
	var myResult = -1;
	for (var i=0; i< inArray.length; i++){
		if(inID == inArray[i][0]){myResult = i;}
	} 
	return myResult;
}


















//------------------------ DATE FUNCTIONS --------------------------------------


function getCurrentLocalHumanDate(){
	var resultdttm= getCurrentLocalMySqlDateTime();
	resultdttm = convertMySQLtoHumanDate(resultdttm);
	return resultdttm;
}


function getCurrentLocalHumanDateTime(){
	var resultdttm= getCurrentLocalMySqlDateTime();
	resultdttm = convertMySQLtoHumanDateTime(resultdttm);
	return resultdttm;
}

function getCurrentLocalHumanTime(){
	var resultdttm= getCurrentLocalMySqlDateTime();
	resultdttm = convertMySQLtoHumanTime(resultdttm);
	return resultdttm;
}



function getCurrentLocalHumanDateTimeMinusGivenMinutes(inVal){
	var resultdttm= getCurrentLocalMySqlDateTimeMinusGivenMinutes(inVal);
	resultdttm = convertMySQLtoHumanDateTime(resultdttm);
	return resultdttm;
}


function dateCompare(d1, d2){
    const date1 = new Date(d1);
    const date2 = new Date(d2);
    
    
    
}

function sleep(milliseconds) {
	  var start = new Date().getTime();
	  for (var i = 0; i < 1e7; i++) {
	    if ((new Date().getTime() - start) > milliseconds){
	      break;
	    }
	  }
	}



function getCurrentLocalMySqlDateTime(){
	var months = new Array(13);
	months[0]  = "01";	months[1]  = "02";	months[2]  = "03";	months[3]  = "04";	months[4]  = "05";	months[5]  = "06";	
	months[6]  = "07";	months[7]  = "08";	months[8]  = "09";	months[9]  = "10";	months[10] = "11";	months[11] = "12";
	var myDate;
	var currentTime = new Date();
	 var myDD = ('0' + currentTime.getDate().toString()).slice(-2);
		var myMonthNum = currentTime.getMonth();
		var myMM = ('0' +months[myMonthNum].toString()).slice(-2);
		var myYYYY = currentTime.getFullYear();
	 myDate = myYYYY+ '-'+  myMM + '-'+ myDD; 
	 var myTime;
		//var currentTime = new Date();
	 var myHH = ('0' +currentTime.getHours().toString()).slice(-2);
		var myMM = ('0' +currentTime.getMinutes().toString()).slice(-2);
		var mySS = ('0' +currentTime.getSeconds().toString()).slice(-2);
	 myTime = myHH + ':'+ myMM + ':' + mySS;
	 var myDateTime;
	 myDateTime = myDate +' '+myTime;
	 return myDateTime;
}




function getCurrentLocalMySqlDateTimeMinusGivenMinutes(inVal){
	var months = new Array(13);
	months[0]  = "01";	months[1]  = "02";	months[2]  = "03";	months[3]  = "04";	months[4]  = "05";	months[5]  = "06";	
	months[6]  = "07";	months[7]  = "08";	months[8]  = "09";	months[9]  = "10";	months[10] = "11";	months[11] = "12";
	var myDate;
	var currentTime = new Date();
	var newTime = new Date(currentTime.getTime() - inVal*60000);
	
	 var myDD = ('0' + newTime.getDate().toString()).slice(-2);
		var myMonthNum = newTime.getMonth();
		var myMM = ('0' +months[myMonthNum].toString()).slice(-2);
		var myYYYY = newTime.getFullYear();
	 myDate = myYYYY+ '-'+  myMM + '-'+ myDD; 
	 var myTime;
		//var currentTime = new Date();
	 var myHH = ('0' +newTime.getHours().toString()).slice(-2);
		var myMM = ('0' +newTime.getMinutes().toString()).slice(-2);
		var mySS = ('0' +newTime.getSeconds().toString()).slice(-2);
	 myTime = myHH + ':'+ myMM + ':' + mySS;
	 var myDateTime;
	 myDateTime = myDate +' '+myTime;
	 return myDateTime;
}








function convertMySQLtoHumanDate(inVal){
	//check ok
	inVal = inVal.toString();
	
	var localHumanFormat = DTFORMAT;
	var myYear = inVal.substr(0,4);
	var myMonth =  inVal.substr(5,2);
	var myDate =  inVal.substr(8,2);
	
	localHumanFormat = localHumanFormat.replace('YYYY',myYear);
	localHumanFormat = localHumanFormat.replace('MM',myMonth);
	localHumanFormat = localHumanFormat.replace('DD',myDate);
	localHumanFormat = localHumanFormat.replace(' hh:mm:ss','');
	return localHumanFormat;	
}


function convertMySQLtoHumanDateTime(inVal){
	//check ok
	inVal = inVal.toString() + "0000000000000000000000";
	//var MySQLDateTimeFormat ='YYYY-MM-DD hh:mm:ss';
	
	
	var localHumanDttm = "";
	var myYear = inVal.substr(0,4);
	var myMonth =  inVal.substr(5,2);
	var myDate =  inVal.substr(8,2);
	var myTm = inVal.substr(11,5);
	
	localHumanDttm = myDate + '-' + myMonth + '-'+myYear + ' '+myTm;
	return localHumanDttm;	
}






function convertMySQLtoHumanTime(inVal){
	//check ok
	inVal = inVal.toString() + "0000000000000000000000";
	//var MySQLDateTimeFormat ='YYYY-MM-DD hh:mm:ss';
	
	
	var localHumanDttm = "";
	var myYear = inVal.substr(0,4);
	var myMonth =  inVal.substr(5,2);
	var myDate =  inVal.substr(8,2);
	var myTm = inVal.substr(11,5);
	
	localHumanDttm = myDate + '-' + myMonth + '-'+myYear + ' '+myTm;
	return myTm;	
}



function convertMySQLtoHumanTimHhMm(inVal){
	//check ok
	inVal = inVal.toString();
	
	var localHumanFormatHHMM = 'HH:MM';;
	var myTime = inVal.substr(11,2);
	var myMinutes =  inVal.substr(14,2);
	// 2025-02-15 14:35:00
	// 01234567890123456
	
	
	//localHumanFormat = localHumanFormat.replace('YYYY',myYear);
	localHumanFormatHHMM = localHumanFormatHHMM.replace('HH',myTime);
	localHumanFormatHHMM = localHumanFormatHHMM.replace('MM',myMinutes);
	return localHumanFormatHHMM;	
}



function convertMySQLtoHumanDateDDMM(inVal){
	//check ok
	inVal = inVal.toString();
	
	var localHumanFormatDDMM = 'DD-MM';;
	var myYear = inVal.substr(0,4);
	var myMonth =  inVal.substr(5,2);
	var myDate =  inVal.substr(8,2);
	
	//localHumanFormat = localHumanFormat.replace('YYYY',myYear);
	localHumanFormatDDMM = localHumanFormatDDMM.replace('MM',myMonth);
	localHumanFormatDDMM = localHumanFormatDDMM.replace('DD',myDate);
	localHumanFormatDDMM = localHumanFormatDDMM.replace(' hh:mm:ss','');
	return localHumanFormatDDMM;	
}





function convertHumanToMySqlDateTime(inVal){
	inVal = inVal.toString();
	var localHumanFormat = "DD-MM-YYYY hh:mm:ss";
	//alert ('DTFORMAT->'+DTFORMAT);
	var MySQLDateTimeFormat ='YYYY-MM-DD hh:mm:ss';
	
	var YearPos = localHumanFormat.search('YYYY');
	var MonthPos = localHumanFormat.search('MM');
	var DatePos = localHumanFormat.search('DD');
	var HourPos = localHumanFormat.search('hh');
	var MinPos = localHumanFormat.search('mm');
	var SecPos = localHumanFormat.search('ss');
	
	var myYear = inVal.substr(YearPos,4);
	var myMonth =  inVal.substr(MonthPos,2);
	var myDate =  inVal.substr(DatePos,2);
	var myHour =  inVal.substr(HourPos,2);
	var myMinute =  inVal.substr(MinPos,2);
	var mySecond =  inVal.substr(SecPos,2);
	
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('YYYY',myYear);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('MM',myMonth);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('DD',myDate);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('hh',myHour);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('mm',myMinute);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('ss',mySecond);
	
	return MySQLDateTimeFormat;
	
}



function convertHumanToMySqlDate(inVal){
	inVal = inVal.toString();
	var localHumanFormat = "DD-MM-YYYY";
	var MySQLDateTimeFormat ='YYYY-MM-DD';
	
	var YearPos = localHumanFormat.search('YYYY');
	var MonthPos = localHumanFormat.search('MM');
	var DatePos = localHumanFormat.search('DD');

	var myYear = inVal.substr(YearPos,4);
	var myMonth =  inVal.substr(MonthPos,2);
	var myDate =  inVal.substr(DatePos,2);

	
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('YYYY',myYear);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('MM',myMonth);
	MySQLDateTimeFormat = MySQLDateTimeFormat.replace('DD',myDate);
	
	return MySQLDateTimeFormat;
	
}


function getLocalHumanDate_BeginOfYear(){
	var resultdttm= getLocalMySqlDateTime_BeginOfYear();
	resultdttm = convertMySQLtoHumanDate(resultdttm);
	return resultdttm;
}


function getLocalMySqlDateTime_BeginOfYear(){
	var myDate;
	var currentTime = new Date();
	var myYYYY = currentTime.getFullYear();
	var myDateTime = myYYYY+ '-01-01 00:00:00'; 
	return myDateTime;
}



function getLocalHumanDate_EndOfYear(){
	var resultdttm= getLocalMySqlDateTime_EndOfYear();
	resultdttm = convertMySQLtoHumanDate(resultdttm);
	return resultdttm;
}


function getLocalMySqlDateTime_EndOfYear(){
	var myDate;
	var currentTime = new Date();
	var myYYYY = currentTime.getFullYear();
	var myDateTime = myYYYY+ '-12-31 23:59:59'; 
	return myDateTime;
}




function getLocalHumanDate_BeginOfMonth(){
	var resultdttm= getLocalMySqlDateTime_BeginOfMonth();
	resultdttm = convertMySQLtoHumanDate(resultdttm);
	return resultdttm;
}


function getLocalMySqlDateTime_BeginOfMonth(){
	var months = new Array(13);
	months[0]  = "01";	months[1]  = "02";	months[2]  = "03";	months[3]  = "04";	months[4]  = "05";	months[5]  = "06";	
	months[6]  = "07";	months[7]  = "08";	months[8]  = "09";	months[9]  = "10";	months[10] = "11";	months[11] = "12";
	var myDate;
	var currentTime = new Date();
	var myMonthNum = currentTime.getMonth();
	var myMM = ('0' +months[myMonthNum].toString()).slice(-2);
	var myYYYY = currentTime.getFullYear();
	var myDateTime = myYYYY+'-'+myMM+'-01 00:00:00'; 
	return myDateTime;
}



function zuluToMySQLLocal(zulu) {
	  const d = new Date(zulu);
	  const pad = (n) => n.toString().padStart(2, "0");
	  return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())} ` +
	         `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
	}



//------------------------ OTHER FUNCTIONS --------------------------------------

function print_r(arr,level) {
	var dumped_text = "";
	if(!level) level = 0;

	//The padding given at the beginning of the line.
	var level_padding = "";
	for(var j=0;j<level+1;j++) level_padding += "    ";

	if(typeof(arr) == 'object') { //Array/Hashes/Objects 
	    for(var item in arr) {
	        var value = arr[item];

	        if(typeof(value) == 'object') { //If it is an array,
	            dumped_text += level_padding + "'" + item + "' ...\n";
	            dumped_text += print_r(value,level+1);
	        } else {
	            dumped_text += level_padding + "'" + item + "' => \"" + value + "\"\n";
	        }
	    }
	} else { //Stings/Chars/Numbers etc.
	    dumped_text = "===>"+arr+"<===("+typeof(arr)+")";
	}
	return dumped_text;
	}




function sleep_ms(ms = 0) {
	  return new Promise(resolve => setTimeout(resolve, ms));
	}



// RSYSTEM JS OBJECTS

/*
var person = {
	    firstName: "John",
	    lastName : "Doe",
	    id       : 5566,
	    fullName : function() {
	        return this.firstName + " " + this.lastName;
	    }
	};
*/


/*
var olRemark = {
		id: '-1',
		name: '',
		qty: '0',
		price:'0.00',
		multId: '-1',
		multName:''	
};


var olRemarks = {
		data: array(olRemark)
};


var OrderLine = {
		id: '-1',
		itemId : '-1',
		itemName: '',
		qty: '0',
		price: '0',
		stage: '-1',
		srvorderId:'-1',
		srvorderName: '',
		notused1: '',
		notused2: '',
		OLRemarks: new olRemarks()	
};


var OrderLines = {
		data: array(OrderLine)
};


var Order = {
		id: '-1',
		dttm: '----/--/-- --:--:--',
		stage: '-1',
		waiterId: '-1',
		waiterName: '',
		notused1:'',
		notused2:'',
		orderlines: new OrderLines()
};
*/




