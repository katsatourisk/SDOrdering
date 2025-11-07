//Copyright Droggitis IT Systems
var POSNEWPOPPAY_ARRAY = new Array();
var POSNEWPOPPAY_ARRAY_POS ='-1';


var POSNEWPOPPAY_ARRAY_PASSED_AccId = '-1';
var POSNEWPOPPAY_ARRAY_PASSED_Total = '0';

var  POSNEWPOPPAY_CashDiv ="";
var  POSNEWPOPPAY_CardDiv ="";
var  POSNEWPOPPAY_CreditDiv ="";



$(document).ready(function(){
	
	$('#POSNEWPOPPAY_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#pos_newpoppay').hide();
		
		});
	$('#POSNEWPOPPAY_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#pos_newpoppay').hide();
		});	
	
	$('#POSNEWPOPPAY_PUP_OkBtn').dblclick(false);
	$('#POSNEWPOPPAY_PUP_OkBtn').unbind("click").click(function(event) {
		POSNEWPOPPAY_ARRAY_OKBtn();
		});	
	
	
	$('#POSNEWPOPPAY_BtnPayCash').unbind("click").click(function(event) {
		POSNEWPOPPAY_BtnCash();
	});
	$('#POSNEWPOPPAY_BtnPayCard').unbind("click").click(function(event) {
		POSNEWPOPPAY_BtnCard();
	});
	$('#POSNEWPOPPAY_BtnPayCredit').unbind("click").click(function(event) {
		POSNEWPOPPAY_BtnCredit();
	});
	
	

});



function POSNEWPOPPAY_init(){
	POSNEWPOPPAY_ARRAY_getJSON();
	
	//POSNEWPOPPAY_PRINTERS_ARRAY_getJSON();
	//$('#POSNEWPOPPAY_PopUpWindow').show();
	/*
	  $.when(POSNEWPOPPAY_PRINTERS_ARRAY_getJSON()).done(function(){
		  POSNEWPOPPAY_ARRAY_getJSON();
	   });  
	   */
}




function POSNEWPOPPAY_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        POSNEWPOPPAY_ARRAY =[];
        POSNEWPOPPAY_ARRAY = data;
        POSNEWPOPPAY_ARRAY_POS = 0; 
        
        POSNEWPOPPAY_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}






function POSNEWPOPPAY_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWPOPPAY_PUP_PopUpWindowDataContents').html(DivHtml);
	
		
	DivHtml = '';
	var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="PopUpWindowFormLine">';
		DivHtml += '<div class="PopUpWindowFormLineTitle">'+POSNEWPOPPAY_ARRAY[n][1]+'</div>';
		DivHtml += '<div class="PopUpWindowFormLineInputBorder"><input type="text" class="POSNEWPOPPAY_input" id="POSNEWPOPPAY_input'+n+'" value="0.00" style="text-align:center;"/></div>';
		DivHtml += '</div>';
	}	
	
	DivHtml += '<div class="PopUpWindowFormLine" style="height:30px;">';
	DivHtml += '</div>';
	
	
	DivHtml += '<div class="PopUpWindowFormLine">';
	DivHtml += '<div class="PopUpWindowFormLineTitle">Έλαβα:</div>';
	DivHtml += '<div class="PopUpWindowFormLineInputBorder"><input type="text" class="POSNEWPOPPAY_input"  id="POSNEWPOPPAY_inputGOT" value="0.00" style="text-align:center;"/></div>';
	DivHtml += '</div>';
	DivHtml += '<div class="PopUpWindowFormLine">';
	DivHtml += '<div class="PopUpWindowFormLineTitle">Ρέστα:</div>';
	DivHtml += '<div class="PopUpWindowFormLineInputBorder"><input type="text"   id="POSNEWPOPPAY_inputRESTA" value="0.00" style="text-align:center;" readonly/></div>';
	DivHtml += '</div>';
	
	$('#POSNEWPOPPAY_PUP_PopUpWindowDataContents').html(DivHtml);
	
	$('#POSNEWPOPPAY_PUP_PopUpWindowDataContents .POSNEWPOPPAY_input').unbind("keyboard").keyboard({ layout : 'num' });
	//$('#POSNEWPOPPAY_inputGOT').unbind("keyboard").keyboard({ layout : 'num' });
	

	for (var n=0; n< currArrayLenght; n++) {
		if(POSNEWPOPPAY_ARRAY[n][2]=='1' && POSNEWPOPPAY_CashDiv==''){POSNEWPOPPAY_CashDiv = '#POSNEWPOPPAY_input'+n;}
		if(POSNEWPOPPAY_ARRAY[n][2]=='2' && POSNEWPOPPAY_CardDiv==''){POSNEWPOPPAY_CardDiv = '#POSNEWPOPPAY_input'+n;}
		if(POSNEWPOPPAY_ARRAY[n][2]=='3' && POSNEWPOPPAY_CreditDiv==''){POSNEWPOPPAY_CreditDiv = '#POSNEWPOPPAY_input'+n;}
	}
	
	 $(POSNEWPOPPAY_CashDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	 $('#POSNEWPOPPAY_inputGOT').val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	
	
	POSNEW_takecareOfNumericFields();
}





function POSNEWPOPPAY_BtnCash(){
	var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
	$(POSNEWPOPPAY_CashDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	$('#POSNEWPOPPAY_inputGOT').val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	$('#POSNEWPOPPAY_inputRESTA').val('0.00');
}


function POSNEWPOPPAY_BtnCard(){
	var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
	$(POSNEWPOPPAY_CardDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	$('#POSNEWPOPPAY_inputGOT').val('0.00');
	$('#POSNEWPOPPAY_inputRESTA').val('0.00');
}


function POSNEWPOPPAY_BtnCredit(){
	var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
	$(POSNEWPOPPAY_CreditDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total);
	$('#POSNEWPOPPAY_inputGOT').val('0.00');
	$('#POSNEWPOPPAY_inputRESTA').val('0.00');
}






function POSNEW_takecareOfNumericFields(){
	
	$(POSNEWPOPPAY_CashDiv).unbind('blur').blur(function(event) {
		var typedCash = validatefixNum(   $(POSNEWPOPPAY_CashDiv).val()  );
		if(typedCash>POSNEWPOPPAY_ARRAY_PASSED_Total){typedCash=POSNEWPOPPAY_ARRAY_PASSED_Total;  $(POSNEWPOPPAY_CashDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total); }
		typedCash=typedCash.toFixed(2);
		var newCardValue = POSNEWPOPPAY_ARRAY_PASSED_Total-typedCash;
		newCardValue = newCardValue.toFixed(2);
		
		var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
		
		$(POSNEWPOPPAY_CashDiv).val(typedCash);
		$(POSNEWPOPPAY_CardDiv).val(newCardValue);
		$('#POSNEWPOPPAY_inputGOT').val(typedCash);
		$('#POSNEWPOPPAY_inputRESTA').val('0.00');
	});
	
	$(POSNEWPOPPAY_CardDiv).unbind('blur').blur(function(event) {
		var typedCard = validatefixNum(   $(POSNEWPOPPAY_CardDiv).val()  );
		if(typedCard>POSNEWPOPPAY_ARRAY_PASSED_Total){typedCard=POSNEWPOPPAY_ARRAY_PASSED_Total;  $(POSNEWPOPPAY_CardDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total); }
		typedCard=typedCard.toFixed(2);
		var newCashValue = POSNEWPOPPAY_ARRAY_PASSED_Total-typedCard;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
		
		$(POSNEWPOPPAY_CashDiv).val(newCashValue);
		$(POSNEWPOPPAY_CardDiv).val(typedCard);
		$('#POSNEWPOPPAY_inputGOT').val(newCashValue);
		$('#POSNEWPOPPAY_inputRESTA').val('0.00');
	});

	
	$(POSNEWPOPPAY_CreditDiv).unbind('blur').blur(function(event) {
		var typedCredit = validatefixNum(   $(POSNEWPOPPAY_CreditDiv).val()  );
		if(typedCredit>POSNEWPOPPAY_ARRAY_PASSED_Total){typedCredit=POSNEWPOPPAY_ARRAY_PASSED_Total;  $(POSNEWPOPPAY_CreditDiv).val(POSNEWPOPPAY_ARRAY_PASSED_Total); }
		typedCredit=typedCredit.toFixed(2);
		var newCashValue = POSNEWPOPPAY_ARRAY_PASSED_Total-typedCredit;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPOPPAY_input'+n;  $(currJQ).val('0.00');		}
		$(POSNEWPOPPAY_CreditDiv).val(typedCredit);
		$('#POSNEWPOPPAY_inputGOT').val(newCashValue);
		$('#POSNEWPOPPAY_inputRESTA').val('0.00');
	});
	
	
	$('#POSNEWPOPPAY_inputGOT').unbind('blur').blur(function(event) {
		var typedGOT = validatefixNum(   $('#POSNEWPOPPAY_inputGOT').val()  );
		var typedCash = validatefixNum(   $(POSNEWPOPPAY_CashDiv).val()  );
		if(typedGOT<typedCash){typedGOT=typedCash;  $('#POSNEWPOPPAY_inputGOT').val(typedCash); }
		var newRestaVal = typedGOT - typedCash ;
		newRestaVal = newRestaVal.toFixed(2);
		$('#POSNEWPOPPAY_inputRESTA').val(newRestaVal);
	});
	
}






function POSNEWPOPPAY_ARRAY_OKBtn(){
	
	var okToGo=1;
	var currtypedNumbers = 0;
	var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQ = '#POSNEWPOPPAY_input'+n;
		currtypedNumbers += parseFloat($(currJQ).val());
	}
	
	if(parseFloat(currtypedNumbers) != parseFloat(POSNEWPOPPAY_ARRAY_PASSED_Total)) {okToGo=0;  alert('Check Pay Values!!! '+ currtypedNumbers + '  t:'+POSNEWPOPPAY_ARRAY_PASSED_Total);}
	
	
	if(okToGo==1){
			var myPostArr= [];
			myPostArr[0] = '-1';
			myPostArr[1] = POSNEWPOPPAY_ARRAY_PASSED_AccId;
			myPostArr[2] = POSNEWPOPPAY_ARRAY_PASSED_Total;
			myPostArr[3] =[];
			var currArrayLenght = POSNEWPOPPAY_ARRAY.length;
			for (var n=0; n< currArrayLenght; n++) {
				myPostArr[3][n]=[];
				myPostArr[3][n][0] = POSNEWPOPPAY_ARRAY[n][0];
				myPostArr[3][n][1] = POSNEWPOPPAY_ARRAY[n][1];
				myPostArr[3][n][2] = POSNEWPOPPAY_ARRAY[n][2];
				var currJQ = '#POSNEWPOPPAY_input'+n;
				currtypedNumbers = parseFloat($(currJQ).val());
				myPostArr[3][n][3] = currtypedNumbers;

			}
			
		
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_33",jDataArr:myPostArr},
		        success:function(data){
		        	$('#pos_newpoppay').hide();
		        	POSNEW_Init();
		        // POSNEWPOPPAY_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}//end if ok
}































