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

var VALIDATIONARRAY =[];
var INTERVAL_OKTOGO =0;



$(document).ready(function(){
	
	 
	$('#loginUserName').html(LOGIN_UNAME);
	
	$('#loginUserName').unbind("click").click(function(event) { LoginWindow(); 		});
	$('#loginIcon').unbind("click").click(function(event) { LoginWindow(); 		});
	
    $('#menuIcon').unbind("click").click(function(event){ 		$("#MenuContainer").toggle();    });
    $('#Logo').unbind("click").click(function(event){ 		$("#MenuContainer").toggle();    });
    

    tab99();
    
    /*
    $.when(RSystemValidateData_getJSON() ).done(function(){
		RSYSTEM_PostValidate();
	    RSYSTEM_ValidationPopup();
	 });
    */
    
});	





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
	
}



function submitUserNamePassword(){
	
	var typedUname =  validatefix($('#myLoginPopUpWindow_username').val());
	var typedPswd =  validatefix($('#myLoginPopUpWindow_password').val());
	//alert(typedUname + '    pswd:'+typedPswd);
	
	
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



function tab10(){JOBNAME='eMenu';  displayMenuSelection('init_eMenu');}
function tab20(){JOBNAME='Μεταφράσεις';  displayMenuSelection('init_translations');}
function tab90(){JOBNAME='Ρυρμίσεις';  displayMenuSelection('init_settings');}
function tab99(){JOBNAME='Περί του Προγράμματος';  displayMenuSelection('about');}



function tab900(){JOBNAME='Γενικές Παράμετροι';  displaySubMenuSelection('cnf_general'); CNFGENERAL_Init();}
function tab902(){JOBNAME='Χρήστες';  displaySubMenuSelection('cnf_users'); CNFUSERS_init();}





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




