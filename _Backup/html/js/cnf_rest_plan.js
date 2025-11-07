//Copyright Droggitis IT Systems


var CNFRESTPLAN_ARRAY = new Array();
var CNFRESTPLAN_ARRAY_POS ='-1';
var CNFRESTPLAN_ARRAY_SELID ='-1';


var CNFRESTPLAN_ARRAY_DBnums = new Array();
var CNFRESTPLAN_PlanWidth = "1024";
var CNFRESTPLAN_PlanHeight = "768";




$(document).ready(function(){
	
	$('#CNFRESTPLAN_BtnRefresh').unbind("click").click(function(event) {
		  CNFRESTPLAN_ARRAY_getJSON();
		});

	
	$('#CNFRESTPLAN_BtnSave').unbind("click").click(function(event) {
		CNFRESTPLAN_ARRAY_SaveToDatabase();
		});
	
	
	$('#CNFRESTPLAN_BtnTable').unbind("click").click(function(event) {
		var JQcurrTblid = '#'+CNFRESTPLAN_ARRAY_SELID;
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background','url(../img/table.png)');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-size','50px 50px');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-repeat','no-repeat');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-position','top center');
		});
	$('#CNFRESTPLAN_BtnStand').unbind("click").click(function(event) {
		var JQcurrTblid = '#'+CNFRESTPLAN_ARRAY_SELID;
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background','url(../img/stand.png)');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-size','50px 50px');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-repeat','no-repeat');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-position','top center');
		});
	$('#CNFRESTPLAN_BtnSunbed').unbind("click").click(function(event) {
		var JQcurrTblid = '#'+CNFRESTPLAN_ARRAY_SELID;
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background','url(../img/sunbed.png)');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-size','50px 50px');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-repeat','no-repeat');
		$("#CNFRESTPLAN_Content").find(JQcurrTblid).css('background-position','top center');
		});
	
});

/*
background:url(../img/table.png); background-size:50px 50px;background-repeat:no-repeat;background-position: top center;}

*/

function CNFRESTPLAN_Init(){	
	CNFRESTPLAN_ARRAY_getJSON();
}




function CNFRESTPLAN_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"924_00",jDataArr:{}},
        success:function(data){
        	CNFRESTPLAN_ARRAY_DBnums =[]
        	CNFRESTPLAN_ARRAY_DBnums = data[0];
        	CNFRESTPLAN_ARRAY =[];
        	CNFRESTPLAN_ARRAY = data[1];
        	CNFRESTPLAN_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function CNFRESTPLAN_ARRAY_BuildGrid(){
	
	var Div4Html = '';
	$('#CNFRESTPLAN_Content').html(Div4Html);
	
	CNFRESTPLAN_PlanWidth = $('#CNFRESTPLAN_Content').width();
	CNFRESTPLAN_PlanHeight = $('#CNFRESTPLAN_Content').height();
	
	var CNFRESTPLAN_PlanTempXpos = 50;
	var CNFRESTPLAN_PlanTempYpos = parseInt(CNFRESTPLAN_PlanHeight/2);
	var CNFRESTPLAN_TablesPerRow = parseInt(CNFRESTPLAN_PlanWidth/70 - 50);

	//document.getElementById('CNFRESTPLAN_Content').innerHTML = '';
	//myHtml = '';
	
	
	
	var currArrayLenght = CNFRESTPLAN_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		var currX = (parseInt(CNFRESTPLAN_ARRAY[n][3])) ;
		var currY = (parseInt(CNFRESTPLAN_ARRAY[n][4]));
		if(currX<0){
			 currX = CNFRESTPLAN_PlanTempXpos; 
			 CNFRESTPLAN_PlanTempXpos = CNFRESTPLAN_PlanTempXpos+70;
			 if(CNFRESTPLAN_PlanTempXpos> (CNFRESTPLAN_PlanWidth-50)){
				 CNFRESTPLAN_PlanTempXpos = 50;
				 CNFRESTPLAN_PlanTempYpos += 60;
				 }			 		 
			 currY = CNFRESTPLAN_PlanTempYpos;
		}
		
		var currTblId = CNFRESTPLAN_ARRAY[n][0];
		var currTblName = CNFRESTPLAN_ARRAY[n][1]+'</br>('+CNFRESTPLAN_ARRAY[n][5].substr(0,6)+')';
		var currTblDivId = 'Tbl_'+currTblId.toString() ;
		var JQcurrTblDivId = '#' + currTblDivId;
		var currTblXPos = currX.toString();
		var currTblYPos = currY.toString();	
		var currTblDivHtml = '<div class="planTbl" id="'+currTblDivId+'" style="top:'+currTblYPos+'px; left:'+currTblXPos+'px;  background:url(../img/'+CNFRESTPLAN_ARRAY[n][2]+'); ';
		currTblDivHtml += ' background-size:50px 50px; background-repeat:no-repeat;background-position: top center;" '
		currTblDivHtml +=	' onclick="CNFRESTPLAN_SetSelectedGridPos('+n+');"><a>'+currTblName+'</a></div>';
		//alert('currTblDivHtml  '+currTblDivHtml);
		$("#CNFRESTPLAN_Content").append(currTblDivHtml);
	}
	
	
	$("#CNFRESTPLAN_Content .planTbl").draggable();
	
}




function CNFRESTPLAN_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	CNFRESTPLAN_ARRAY_POS = inValint;
	CNFRESTPLAN_ARRAY_ID= CNFRESTPLAN_ARRAY[CNFRESTPLAN_ARRAY_POS][0];
	CNFRESTPLAN_ARRAY_SELID =  'Tbl_'+CNFRESTPLAN_ARRAY_ID ;
}






function CNFRESTPLAN_ARRAY_SaveToDatabase(){
	
	var myPostArr= new Array();	

	
	$('#CNFRESTPLAN_Content').children('.planTbl').each(function() {
		var currTblDataArr = new Array();
		currTblDataArr[0]= ($(this).attr('id')).substr(4);
		currTblDataArr[1]=  $(this).position().left;
		currTblDataArr[2]=  $(this).position().top;
		var bg = $(this).css('background-image');
        bg = bg.replace('url(','').replace(')','');
        var imgNameBeginPos = bg.lastIndexOf("/") + 1; 
        var imgName = bg.substr(imgNameBeginPos);  
        var currTblImage =imgName.slice(0,-1);
        currTblDataArr[3]=  currTblImage;
        //alert('Table id->'+currTblDataArr[0]+'    x->'+ currTblDataArr[1] +'   y->'+currTblDataArr[2]+'   currTblImage->'+currTblImage);
        myPostArr.push(currTblDataArr); 
	});
	
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"924_20",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTPLAN_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

