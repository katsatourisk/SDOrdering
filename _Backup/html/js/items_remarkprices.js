//Copyright Droggitis IT Systems
var REMARKPRICES_ARRAY = new Array();
var REMARKPRICES_ARRAY_POS ='-1';
var REMARKPRICES_CATEG_ARRAY = new Array();
var REMARKPRICES_PRLIST_ARRAY = new Array();



$(document).ready(function(){
	//alert('YO!');
	$('#REMARKPRICES_BtnRefresh').unbind("click").click(function(event) {
		   REMARKPRICES_ARRAY_getJSON();
		});


	$('#REMARKPRICES_BtnEdit').unbind("click").click(function(event) {
		REMARKPRICES_ARRAY_EditBtn();
		});
	
	$('#REMARKPRICES_BtnSave').unbind("click").click(function(event) {
		REMARKPRICES_ARRAY_SaveBtn();
		});
	
	
	
	$('#REMARKPRICES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#REMARKPRICES_PopUpWindow').hide();
		});
	$('#REMARKPRICES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#REMARKPRICES_PopUpWindow').hide();
		});	

});



function REMARKPRICES_init(){
	  
	  $.when(REMARKPRICES_CATEG_ARRAY_getJSON()).done(function(){
			  $.when(REMARKPRICES_PRLIST_ARRAY_getJSON()).done(function(){
				  REMARKPRICES_ARRAY_getJSON();
			   }); 
		  }); 
}





function REMARKPRICES_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#REMARKPRICES_remcats').val();
	myPostArr[2] = $('#REMARKPRICES_pricelists').val();
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"224_00",jDataArr:myPostArr},
        success:function(data){
        	REMARKPRICES_ARRAY =[];
        	REMARKPRICES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	REMARKPRICES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *                   0   1     2        3     4              5                     6                    7              8    
    $sql10="SELECT '-1',id,`name`,remcatId,remcatName,'0' AS Price,'$prListId' AS prlId,'UDEFINED' AS prlName,'0' AS normalPrice FROM view_remarks

 */


function REMARKPRICES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="REMARKPRICES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Remark</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τιμή</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >PriceMult</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τιμοκ.</div>'; 

	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<REMARKPRICES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="REMARKPRICES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REMARKPRICES_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REMARKPRICES_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="REMARKPRICES_PriceInput'+n+'" value="'+ parseFloat(REMARKPRICES_ARRAY[n][5]).toFixed(2)+'"  min="0" max="5000"></input>';
	            	Div4Html +='</div>';
	            	
	            	
		          
	            	  Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	    	          Div4Html +='<input type="number" class="GridDivTableInput"  id="REMARKPRICES_PriceMultInput'+n+'" value="'+ parseFloat(REMARKPRICES_ARRAY[n][9]).toFixed(2)+'"  min="0" max="99" readonly></input>';
	    	          Div4Html +='</div>'; 	
	    	          
	    	          
	            
	            /*
	          Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	          Div4Html +='<input type="number" class="GridDivTableInput"  id="REMARKPRICES_PriceMultInput'+n+'" value="'+ parseFloat(REMARKPRICES_ARRAY[n][9]).toFixed(2)+'"  min="0" max="99"></input>';
	          Div4Html +='</div>'; 	
	         */
	            
	            
	            /*
	             * 	            Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="REMARKPRICES_PriceInput'+n+'" value="'+ parseFloat(REMARKPRICES_ARRAY[n][5]).toFixed(2)+'" onblur="REMARKPRICES_ARRAY_changeArrPrice('+n+');" min="0" max="5000"></input>';
	            	Div4Html +='</div>';
	             */

	            	
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((REMARKPRICES_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	      
	            	
	         
				
				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#REMARKPRICES_Content').html(Div4Html);
	     
}


//		       var currPrice = parseFloat(PARTIMES_ITEMS_ARRAY[n][6]).toFixed(2);


function REMARKPRICES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var REMARKPRICES_ARRAYΥ_JQGridLine = '#REMARKPRICES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#REMARKPRICES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(REMARKPRICES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	REMARKPRICES_ARRAY_POS = inValint;
	REMARKPRICES_ARRAY_ID= REMARKPRICES_ARRAY[REMARKPRICES_ARRAY_POS][0];
	//alert('Selected POS' + REMARKPRICES_ARRAY_POS + '     id: '+ REMARKPRICES_ARRAY_ID);
}








function REMARKPRICES_CATEG_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"224_10",jDataArr:{}},
        success:function(data){
        REMARKPRICES_CATEG_ARRAY =[];
        REMARKPRICES_CATEG_ARRAY = data;
        REMARKPRICES_CATEG_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function REMARKPRICES_CATEG_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REMARKPRICES_remcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< REMARKPRICES_CATEG_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REMARKPRICES_CATEG_ARRAY[i][0]+'">'+REMARKPRICES_CATEG_ARRAY[i][1]+'</option>';
		if(REMARKPRICES_CATEG_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REMARKPRICES_CATEG_ARRAY[i][0]+'" SELECTED>'+REMARKPRICES_CATEG_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REMARKPRICES_remcatsBox').innerHTML = myHtml;	

	//$( "#REMARKPRICES_parseires" ).selectmenu();
	//$( "#REMARKPRICES_parseires" ).selectmenu( "option", "width", 180 );
	
	$('#REMARKPRICES_remcats').change(function() {
		REMARKPRICES_ARRAY_getJSON();
	});	
	
}




function REMARKPRICES_PRLIST_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"222_10",jDataArr:{}},
        success:function(data){
        REMARKPRICES_PRLIST_ARRAY =[];
        REMARKPRICES_PRLIST_ARRAY = data;
        REMARKPRICES_PRLIST_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function REMARKPRICES_PRLIST_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="REMARKPRICES_pricelists">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< REMARKPRICES_PRLIST_ARRAY.length; i++){
		var myLineHtml ='<option value="'+REMARKPRICES_PRLIST_ARRAY[i][0]+'">'+REMARKPRICES_PRLIST_ARRAY[i][1]+'</option>';
		if(REMARKPRICES_PRLIST_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+REMARKPRICES_PRLIST_ARRAY[i][0]+'" SELECTED>'+REMARKPRICES_PRLIST_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('REMARKPRICES_pricelistsBox').innerHTML = myHtml;	

	$('#REMARKPRICES_pricelists').change(function() {
		REMARKPRICES_ARRAY_getJSON();
	});	
	
	
	//$("#REMARKPRICES_PUP_itemSrvPr").selectmenu();	
	
}





function REMARKPRICES_ARRAY_SaveBtn(){
	var myPostArr= new Array();	
	
	$('#REMARKPRICES_GridDivData  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		var currRecord=[];
		currRecord[0]= REMARKPRICES_ARRAY[currIndex][0];   //conId
		currRecord[1]= REMARKPRICES_ARRAY[currIndex][1];   //remId
		currRecord[2]=  $('#REMARKPRICES_pricelists').val();   //pricelistid
		  var jqPriceInputId = '#REMARKPRICES_PriceInput'+currIndex+'';
		currRecord[3]= validatefixNum( $(jqPriceInputId).val() ); //price
 	    var jqPriceMultInputId = '#REMARKPRICES_PriceMultInput'+currIndex+'';
 	    var currRemrkPriceMult =  validatefixNum( $(jqPriceMultInputId).val() ); 
 	    if(currRemrkPriceMult!=1){currRecord[3]='0';} 
	    // currRecord[4]= validatefixNum( $(jqPriceMultInputId).val() ); //priceMult
		myPostArr.push(currRecord); 
	});
	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"224_10",jDataArr:myPostArr},
        success:function(data){
        	REMARKPRICES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}





/* 
 *                                       0   1     2                 3                    4                         5                                         6              7                                 8    
    $sql10="SELECT '-1',id,`name`,remcatId,remcatName,'0' AS Price,'$prListId' AS prlId,'UDEFINED' AS prlName,'0' AS normalPrice FROM view_remarks

 */



function  REMARKPRICES_ARRAY_EditBtn(){
	$('#REMARKPRICES_PUP_TopTitle').html('Αλλαγή Τιμών');
	$('#REMARKPRICES_PUP_changeVal').val('0') ;
	$('#REMARKPRICES_PopUpWindow').show();
	$('#REMARKPRICES_PUP_OkBtn').unbind("click").click(function(event){ REMARKPRICES_ARRAY_EditBtnCommit();  $("#REMARKPRICES_PopUpWindow").hide();});
}



function REMARKPRICES_ARRAY_EditBtnCommit(){
	
	var REMARKPRICES_PUP_HowToChange= $('#REMARKPRICES_PUP_howToChange').val();
	var REMARKPRICES_PUP_ChangeVal= validatefixNum( $('#REMARKPRICES_PUP_changeVal').val()  );
	var REMARKPRICES_PUP_ChangeOnWhat= $('#REMARKPRICES_PUP_OnWhat').val();
	
	$('#REMARKPRICES_GridDivData  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		
		
		
		
		var beginPrice= REMARKPRICES_ARRAY[currIndex][5];
		if(REMARKPRICES_PUP_ChangeOnWhat=='1'){beginPrice= REMARKPRICES_ARRAY[currIndex][8]; }
		if(REMARKPRICES_PUP_ChangeOnWhat=='2'){beginPrice= REMARKPRICES_ARRAY[currIndex][10]; }
		if(REMARKPRICES_PUP_ChangeOnWhat=='3'){beginPrice= REMARKPRICES_ARRAY[currIndex][11]; }
		
		
		
		var newPrice = parseFloat( beginPrice*(100+REMARKPRICES_PUP_ChangeVal)/100).toFixed(2);
		if(REMARKPRICES_PUP_HowToChange=='1'){ newPrice = parseFloat(beginPrice + REMARKPRICES_PUP_ChangeVal  ).toFixed(2)  }
		
		var jqPriceInputId = '#REMARKPRICES_PriceInput'+currIndex+'';
		$(jqPriceInputId).val(newPrice) 
		
	});
	
}


