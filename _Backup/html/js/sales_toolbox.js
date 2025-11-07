//SALES TOOLBOX SET



var TLBX_DETAIL_ARRAY=[];

function checkIfMsgisOK(inArr){
	var resultInt =1;
	var myMsgTitle = inArr[1];
	var myMsgBody = inArr[2];
	
	
	if(myMsgTitle.length<3){resultInt =0;}
	if(myMsgBody.length<1){resultInt =0;}
	
	//*****************************************************************
	if(myMsgTitle=="11"||myMsgTitle=="99"){
		resultInt =0;
		//crossDomain: true,
		sendOFFlineDataToMasterServer();
	}
	//*****************************************************************
	return resultInt;
}






//********************************
function  sendOFFlineDataToMasterServer(){
	TLBX_DETAIL_ARRAY =[]
	TLBX_DETAIL_ARRAY = SALES1_DETAIL_ARRAY; 
	
	var currAccId =  TLBX_DETAIL_ARRAY[0][0];
	var currAccStage =  TLBX_DETAIL_ARRAY[0][2];

	if(currAccStage=="1"){
		 $.when(sendOFFlineDataToMasterServer_GoJSON()).done(function(){
			 markAccAsSent_GoJson(currAccId);
		 });  
	}
	 	
}






function sendOFFlineDataToMasterServer_GoJSON(){
	var myOrderLinesArr = [];
	var CurrOLArr = [];
	
	//alert(print_r(TLBX_DETAIL_ARRAY));
	
	var TLBX_currNumOfOrders =  (TLBX_DETAIL_ARRAY[1]).length;
	var currOrder0Data = [];
	currOrder0Data = TLBX_DETAIL_ARRAY[1][0];
	//alert("currNumOfOrders:"+TLBX_currNumOfOrders);
	
	
	
	
	var TLBX_currNumOfOrderlines = 0;
	
	for(var ord=0; ord<TLBX_currNumOfOrders; ord++){
		//alert("ord:"+ord);
		TLBX_currNumOfOrderlines = (TLBX_DETAIL_ARRAY[1][ord][7]).length;
		//alert("ord:"+ord+"  OLs:"+ TLBX_currNumOfOrderlines);
		for(var ol=0; ol<TLBX_currNumOfOrderlines; ol++){
			CurrOLArr = [];
			CurrOLArr[10] = [];
			CurrOLArr = TLBX_DETAIL_ARRAY[1][ord][7][ol];
			
			//alert("ord:"+ord+" ol:"+ol+"    data:"+print_r(CurrOLArr));
			myOrderLinesArr.push(CurrOLArr);
			
			
		}//end for ol
	}//end for ord
	
	
	
	
	var DataToSendArr = [];
	DataToSendArr = TLBX_DETAIL_ARRAY;
	DataToSendArr[0][0] = '-6';
	DataToSendArr[1] = [];
	DataToSendArr[1][0] =currOrder0Data;
	DataToSendArr[1][0][7] = [];
	DataToSendArr[1][0][7] = myOrderLinesArr;
	
	
	//alert(print_r(DataToSendArr));
	//        url:'http://192.168.1.240/jdatain.php',

	var currServURL = 'http://'+MASTERSRVURL+'/jdatain.php';
	
	
	//var currServURL = 'http://192.168.1.242/jdatain.php'
	
	
	return  $.ajax({
        type:'POST',
        crossDomain: true,
        url:currServURL,
        dataType: "json",
        data:{param:"001_10",jDataArr:DataToSendArr},
        success:function(data){
        	// alert('Ajax sendOFFlineDataToMasterServer_GoJSON  OK!');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	         alert('Ajax Data Error!');
	    }
    });	
}










function markAccAsSent_GoJson($inAccId){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $inAccId );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_50",jDataArr:myPostArr},
        success:function(data){
        	//something
        	//tab100();
        	$('#pos_newmsg').hide();
        	  SALES1_ARRAY_getJSON();
    		  INTERVAL_OKTOGO = 1;
        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





//********************************.


















