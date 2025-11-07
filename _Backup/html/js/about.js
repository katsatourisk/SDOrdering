//Copyright Droggitis IT Systems


var ABOUT_ARRAY = new Array();
var ABOUT_ARRAY_POS ='-1';


$(document).ready(function(){
	
	var aboutpageHeight = $("#MainArea").height();
	//var newContactDataTop = parseInt(  (aboutpageHeight-276)/2 +  276 + 10 )  ;
	var newContactDataTop = parseInt(  aboutpageHeight-100 )  ;
	var newContactDataTopStr = newContactDataTop.toString()+"px";
	$("#ABOUT_Data").css("top", newContactDataTopStr);
	
	
	
	$('#ABOUT_BtnRefresh').unbind("click").click(function(event) {
		  ABOUT_ARRAY_getJSON();
		});

});



function ABOUT_Init(){
	ABOUT_ARRAY_getJSON();
	
	
}



function ABOUT_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"99_00",jDataArr:{}},
        success:function(data){
        	ABOUT_ARRAY =[];
        	ABOUT_ARRAY = data;
        	ABOUT_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




function ABOUT_ARRAY_BuildGrid(){
	
	
	
	
	$('#ABOUT_installation').html(ABOUT_ARRAY[0]);
	$('#ABOUT_SerialNumber').html(ABOUT_ARRAY[1]);
	$('#ABOUT_Version').html(ABOUT_ARRAY[2]);
	
	if(LITEEDITION==1){
		$('#ABOUT_Edition').html('LiteEdtion');
	}else{
		$('#ABOUT_Edition').html('');
	}
	
	
	
	//$('#ABOUT_LimitDttm').html(ABOUT_ARRAY[4]);
	//$('#ABOUT_MobApp').html(ABOUT_ARRAY[5]);
	//$('#ABOUT_NumOfMobLic').html(ABOUT_ARRAY[3]);
	
	$('#ABOUT_MobAppQRcode').html('');
	
	var ABOUT_MobAppURL = 'https://www.droggitis.com/test/'+ABOUT_ARRAY[5];
	var ABOUT_qrcode = new QRCode("ABOUT_MobAppQRcode", {
	    text: ABOUT_MobAppURL,
	    width: 120,
	    height: 120,
	    colorDark : "#3A3B3C",
	    colorLight : "#E8E8E8",
	    correctLevel : QRCode.CorrectLevel.H
	});

	
	

}

/*
 *  $resultArr = array();
    $resultArr[0] = $ClientName;
    $resultArr[1] = $SerialNum;
    $resultArr[2] = $Version;
    $resultArr[3] = $MaxMobiles;
    $resultArr[4] = $LimitDateTime;
    $resultArr[5] = $MobAppFileName;
 
 */


