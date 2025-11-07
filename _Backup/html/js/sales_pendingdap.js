//Copyright Droggitis IT Systems
var SLSPENDING_ARRAY = [];
var SLSPENDING_ARRAY_POS ='-1';


var SLSPENDING_TABLES_ARRAY = [];

var SLSPENDING_COMPANYAFM= '000000000';
var SLSPENDING_COMPANYBRANCH= '0';
var SLSPENDING_PAROXOSID = '1';
var SLSPENDING_PAROXOSKEY= 'Bearer NONE';





//var SLSPENDING_GROUPS_ARRAY = [];
//var SLSPENDING_VAT_ARRAY = [];

//var SLSPENDING_MYDATA_ARRAY = [];


$(document).ready(function(){
	//alert('YO!');
	$('#SLSPENDING_BtnRefresh').unbind("click").click(function(event) {
			  $.when(SLSPENDING_DownloadDataFromParoxo()).done(function(){
			         SLSPENDING_ARRAY_getJSON();
		      }); 
		});

	
	
	
	
	$('#SLSPENDING_BtnIssueSelected').unbind("click").click(function(event) {
		var CurrClickTimeStamp = new Date().getTime();
		if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		var typedPassword = validatefix( $('#SLSPENDING_Password').val() );
		if(typedPassword!='123412341234'){
			alert('Issue Pending  -   Invalid Password !');
		}else{
			
			var msgText = 'ΠΡΟΣΟΧΗ!!!   Κλείσιμο-Έκδοση Εκκρεμών Δελτίων Παραγγελίας  στον Πάροχο.  Προχωρήστε ΜΟΝΟ αν δεν υπάρχει άλλος τρόπος να κλείσουν.    Συνέχεια?';
			
			if (confirm(msgText)) {
				SLSPENDING_ARRAY_IssuePendingDeltia();
			} 

			
		}//end else
		


	});
	
	
	
	/*
	$('#SLSPENDING_TrashSelected').unbind("click").click(function(event) {
		var CurrClickTimeStamp = new Date().getTime();
		if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		var typedPassword = validatefix( $('#SLSPENDING_Password').val() );
		if(typedPassword!='123412341234'){
			alert('CANCEL SELECTED - Invalid Password !');
		}else{
			
			var msgText = 'ΠΡΟΣΟΧΗ!!!   Ακύρωση Εκκρεμών Δελτίων Παραγγελίας  στον Πάροχο.  Προχωρήστε ΜΟΝΟ αν δεν υπάρχει άλλος τρόπος να κλείσουν.    Συνέχεια?';
			
			if (confirm(msgText)) {
				SLSPENDING_ARRAY_IssuePendingDeltia();
			} 
			
		}//end else

	});
	
	*/
	
	
	
	/*
	
	$('#SLSPENDING_BtnSelectAll').unbind("click").click(function(event) {
	    $('#SLSPENDING_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
		$('#SLSPENDING_GridDivData  .GridDivTabletrData').addClass("GridDivTabletrSelected");
	});
	
	
	$('#SLSPENDING_SelectNone').unbind("click").click(function(event) {
		$('#SLSPENDING_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
		
	});

*/
	
	
	
	
	/*
	$('#SLSPENDING_BtnAdd').unbind("click").click(function(event) {
		SLSPENDING_ARRAY_AddBtn();
		});
	
	
	$('#SLSPENDING_BtnAddMany').unbind("click").click(function(event) {
		SLSPENDING_ARRAY_AddBtn();
		});
	
	$('#SLSPENDING_BtnEdit').unbind("click").click(function(event) {
		SLSPENDING_ARRAY_EditBtn();
		});
	$('#SLSPENDING_BtnDelete').unbind("click").click(function(event) {
		SLSPENDING_ARRAY_DeleteBtn();
		});
	
	$('#SLSPENDING_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#SLSPENDING_PopUpWindow').hide();
		});
	$('#SLSPENDING_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#SLSPENDING_PopUpWindow').hide();
		});	
	
	*/
	//$("#SLSPENDING_PUP_color").colorPick();
	
	
	

	
	
	//SLSPENDING_init();
});





function SLSPENDING_init(){
	$('#SLSPENDING_Password').val('');
	
	
	  $.when(SLSPENDING_TABLES_ARRAY_getJSON()).done(function(){
		  $.when(SLSPENDING_DownloadDataFromParoxo()).done(function(){
		         SLSPENDING_ARRAY_getJSON();
	      });  
	   });  
}


//*************************************************

/*



*/


//*********************************************************

function SLSPENDING_TABLES_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	
	return  $.ajax({		
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"180_40",jDataArr:myPostArr},
    success:function(data){
    SLSPENDING_TABLES_ARRAY =[];
    SLSPENDING_TABLES_ARRAY = data;
    SLSPENDING_TABLES_ARRAY_BuildSELECT(-1);
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}




function SLSPENDING_TABLES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSPENDING_Table">';
	myHtml +='<option value="%">Τραπ. (ΟΛΑ)</option>';
	for (var i=0; i< SLSPENDING_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSPENDING_TABLES_ARRAY[i][0]+'">'+SLSPENDING_TABLES_ARRAY[i][1]+'</option>';
		if(SLSPENDING_TABLES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSPENDING_TABLES_ARRAY[i][0]+'" SELECTED>'+SLSPENDING_TABLES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSPENDING_TableBox').innerHTML = myHtml;	

	//$('#SLSPENDING_PArType').unbind("change").change(function(event) {
	$('#SLSPENDING_Table').change(function(event) {
			  SLSPENDING_ARRAY_getJSON(); 
	});

}





function SLSPENDING_DownloadDataFromParoxo(){
	
	//return true;
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SLSPENDING_Table').val();
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"850_10",jDataArr:myPostArr},
        success:function(data){
        	SLSPENDING_ARRAY =[];
        	SLSPENDING_ARRAY = data;
       	   //var debugdata = print_r(data);
           //alert(debugdata);
        	//SLSPENDING_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}







function SLSPENDING_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SLSPENDING_Table').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"116_00",jDataArr:myPostArr},
        success:function(data){
        	SLSPENDING_ARRAY =[];
        	SLSPENDING_ARRAY = data;
       	  // var debugdata = print_r(data);
          // alert(debugdata);
        	SLSPENDING_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




function SLSPENDING_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SLSPENDING_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Τραπέζι</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Ημνία</div>';
	       Div4Html +='<div class="GGridDivTableth" >MARK</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Ποσό</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       var currTblName = 'NOTABLE';
	       
	       
	       
	       for(var n=0; n<SLSPENDING_ARRAY.length;  n++){
	    	   currTblName =  ((SLSPENDING_ARRAY[n]['table']).toString()).substr(0, 30) ;
	    	   
	            for(var p=0;p<SLSPENDING_ARRAY[n]['invoices'].length;p++){
	            	
	            	 Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SLSPENDING_ARRAY_SetSelectedGridPos('+n+');">';
  	 	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ currTblName +'</div>';
	            	
  	 	            
  	 	               var  currParastDttm = zuluToMySQLLocal(SLSPENDING_ARRAY[n]['invoices'][p]['issue_date']) ;
	            	   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ currParastDttm +'</div>';
	            	  // Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLSPENDING_ARRAY[n]['invoices'][p]['issue_date']).toString()).substr(0, 30) +'</div>';
	            	   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLSPENDING_ARRAY[n]['invoices'][p]['mark']).toString()).substr(0, 30) +'</div>';
	            	
	            	   var currTotal =0;
	            	   for(var i=0;   i<SLSPENDING_ARRAY[n]['invoices'][p]['items'].length;   i++){
	            		   currTotal +=  parseFloat( SLSPENDING_ARRAY[n]['invoices'][p]['items'][i]['value']);
	            	     }
	            	
	            	   Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+currTotal.toFixed(2) +'</div>';
	            	    Div4Html += '</div>';  //end tr
	            }//end for p
	            
	        
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SLSPENDING_Content').html(Div4Html);
	      
	      SLSPENDING_ARRAY_POS=0;
	      SLSPENDING_ARRAY_ID= SLSPENDING_ARRAY[SLSPENDING_ARRAY_POS][0];
	
}

//  	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat((ITEMPRICES_ARRAY[n][5]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';



function SLSPENDING_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var SLSPENDING_ARRAYΥ_JQGridLine = '#SLSPENDING_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#SLSPENDING_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(SLSPENDING_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	SLSPENDING_ARRAY_POS = inValint;
	SLSPENDING_ARRAY_ID= SLSPENDING_ARRAY[SLSPENDING_ARRAY_POS][0];
	//alert('Selected POS' + SLSPENDING_ARRAY_POS + '     id: '+ SLSPENDING_ARRAY_ID);
}
















function SLSPENDING_ARRAY_IssuePendingDeltia(){
	SLSPENDING_UPLOAD_PARIDS_ARRAY = [];
		
		var currIndex=0; 
		var currSelectedArrSize = 0;
		
		$('#SLSPENDING_Content  .GridDivTabletrData').each(function () {		
			 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
				 currIndex=$( this ).index()-1;
				 if(currIndex< SLSPENDING_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
					 currSelectedArrSize+=1;
					 SLSPENDING_UPLOAD_PARIDS_ARRAY.push(SLSPENDING_ARRAY[currIndex][0]);
				 }
			 }
		});
		
		var myPostArr= [];
		myPostArr[0] = '-1';
		myPostArr[1] = validatefix( USER_ID );
		myPostArr[2] = convertHumanToMySqlDateTime( $('#SLSPENDING_IssueDateFrom').val()+' 00:00:00' );
		myPostArr[3] = convertHumanToMySqlDateTime( $('#SLSPENDING_IssueDateTo').val()+' 23:59:59' );
		myPostArr[4] = SLSPENDING_UPLOAD_PARIDS_ARRAY
		
		
		
		return $.ajax({
	        type:'POST',
	        url:'mydata.php',
	        dataType: "json",
	        data:{param:"180_40",jDataArr: myPostArr },
	        success:function(data){
	        	SLSPENDING_ARRAY_getJSON(); 
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
		
	
	
	
}














