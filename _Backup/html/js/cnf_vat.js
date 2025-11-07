//Copyright Droggitis IT Systems
var CNFVAT_ARRAY = new Array();
var CNFVAT_ARRAY_POS ='-1';

var CNFVAT_TAMDEPS_ARRAY = [];

$(document).ready(function(){
	
	$('#CNFVAT_BtnRefresh').unbind("click").click(function(event) {
		   CNFVAT_ARRAY_getJSON();
		});

	/*
	$('#CNFVAT_BtnAdd').unbind("click").click(function(event) {
		CNFVAT_ARRAY_AddBtn();
		});
	*/
	
	
	$('#CNFVAT_BtnEdit').unbind("click").click(function(event) {
		CNFVAT_ARRAY_EditBtn();
		});
	$('#CNFVAT_BtnDelete').unbind("click").click(function(event) {
		CNFVAT_ARRAY_DeleteBtn();
		});
	
	
	/*
	$('#CNFVAT_BtnFixFix').unbind("click").click(function(event) {
		CNFVAT_ARRAY_FixVatButton();
		});
	
     */
	
	
	
	$('#CNFVAT_BtnPrint').unbind("click").click(function(event) {
		    CNFVAT_ARRAY_PrintBtn();
		});
	
	
	
	$('#CNFVAT_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFVAT_PopUpWindow2').hide();
		});
	$('#CNFVAT_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFVAT_PopUpWindow2').hide();
		});	
	
	//CNFVAT_init();
});


function CNFVAT_init(){
	
	 $.when(CNFVAT_TAMDEPS_ARRAY_getJSON()).done(function(){
		 CNFVAT_ARRAY_getJSON();
	   });  
	
	
	
}



//CNFVAT_TAMDEPS_ARRAY
function CNFVAT_TAMDEPS_ARRAY_getJSON(){
		return  $.ajax({
	        type:'POST',
	        url:'jresponder.php',
	        dataType: "json",
	        data:{param:"931_10",jDataArr:{}},
	        success:function(data){
	        CNFVAT_TAMDEPS_ARRAY =[];
	        CNFVAT_TAMDEPS_ARRAY = data;
	        CNFVAT_TAMDEPS_ARRAY_BuildPOPUPSELECT(-1);
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	}


	function CNFVAT_TAMDEPS_ARRAY_BuildPOPUPSELECT(inVal){
		var myHtml = '<SELECT id="CNFVAT_PUP_tamdeps">';
		for (var i=0; i< CNFVAT_TAMDEPS_ARRAY.length; i++){
			var myLineHtml ='<option value="'+CNFVAT_TAMDEPS_ARRAY[i][0]+'">'+CNFVAT_TAMDEPS_ARRAY[i][1]+'</option>';
			if(CNFVAT_TAMDEPS_ARRAY[i][0] == inVal){
				myLineHtml ='<option value="'+CNFVAT_TAMDEPS_ARRAY[i][0]+'" SELECTED>'+CNFVAT_TAMDEPS_ARRAY[i][1]+'</option>';
			}
			myHtml+=myLineHtml;
		}
		myHtml+='</SELECT>';
		document.getElementById('CNFVAT_PUP_tamdepsBox').innerHTML = myHtml;
	}











function CNFVAT_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"931_00",jDataArr:{}},
        success:function(data){
        	CNFVAT_ARRAY =[];
        	CNFVAT_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFVAT_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *                                           0             1                2                  3                   4                    5                            6                           7
    $sql10 = "SELECT t1.id, t1.`name`, t1.val, t1.erpcode,t1.vatclass, t1.mydatacat, t1.vatexceptioncat, t1.isactive 
                                             8                                    9    
                       t2.id AS tdId , t2.`name` AS tdName  
              FROM vat t1 LEFT JOIN tameiakideps t2 ON t1.fk_tameiakideps=t2.id 
              WHERE t1.id>0 
              ORDER BY t1.id";
*/

function CNFVAT_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFVAT_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Ποσοστό</div>';
	       Div4Html +='<div class="GGridDivTableth" >Class</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Τμ.Ταμειακής</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFVAT_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFVAT_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFVAT_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFVAT_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFVAT_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFVAT_ARRAY[n][9]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFVAT_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFVAT_Content').html(Div4Html);

	
}


function CNFVAT_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFVAT_ARRAYΥ_JQGridLine = '#CNFVAT_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFVAT_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFVAT_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFVAT_ARRAY_POS = inValint;
	CNFVAT_ARRAY_ID= CNFVAT_ARRAY[CNFVAT_ARRAY_POS][0];
	//alert('Selected POS' + CNFVAT_ARRAY_POS + '     id: '+ CNFVAT_ARRAY_ID);
}







function  CNFVAT_ARRAY_AddBtn(){
	// $("#CNFVAT_PopUpWindow2").css("height", "300px");
	$('#CNFVAT_PUP_TopTitle').html('Νέα Εγγραφή');

	$('#CNFVAT_PUP_name').val('');
	$('#CNFVAT_PUP_DepNo').val('1');
	 CNFVAT_TAMDEPS_ARRAY_BuildPOPUPSELECT(-1);	
		 
	$('#CNFVAT_PopUpWindow2').show();
	$('#CNFVAT_PUP_OkBtn').unbind("click").click(function(event){ CNFVAT_ARRAY_SaveNewRecordToDatabase();  $("#CNFVAT_PopUpWindow2").hide();});
}





function CNFVAT_ARRAY_SaveNewRecordToDatabase(){
	//CNFVAT_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFVAT_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFVAT_PUP_DepNo').val() );	
	myPostArr[3] = validatefix( $('#CNFVAT_PUP_vat').val() );	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"931_10",jDataArr:myPostArr},
        success:function(data){
        	CNFVAT_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}






/*
 *                                           0             1                2                  3                   4                    5                            6                           7
    $sql10 = "SELECT t1.id, t1.`name`, t1.val, t1.erpcode,t1.vatclass, t1.mydatacat, t1.vatexceptioncat, t1.isactive 
                                             8                                    9    
                       t2.id AS tdId , t2.`name` AS tdName  
              FROM vat t1 LEFT JOIN tameiakideps t2 ON t1.fk_tameiakideps=t2.id 
              WHERE t1.id>0 
              ORDER BY t1.id";
*/



function  CNFVAT_ARRAY_EditBtn(){
	//alert('Yo!');
	//$("#CNFVAT_PopUpWindow2").css("height", "300px");

	$('#CNFVAT_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFVAT_PUP_name').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][1]);
	$('#CNFVAT_PUP_vatval').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][2]);
	$('#CNFVAT_PUP_erpcode').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][3]);
	$('#CNFVAT_PUP_vatclass').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][4]);
	$('#CNFVAT_PUP_mydatacat').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][5]);
	$('#CNFVAT_PUP_vatexccat').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][6]);
	 CNFVAT_TAMDEPS_ARRAY_BuildPOPUPSELECT(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][8]);	
	 
	$('#CNFVAT_PopUpWindow2').show();
	$('#CNFVAT_PUP_OkBtn').unbind("click").click(function(event){ CNFVAT_ARRAY_SaveEditedRecordToDatabase();  $("#CNFVAT_PopUpWindow2").hide();});
}




function CNFVAT_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFVAT_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFVAT_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFVAT_PUP_vatval').val() );	
	myPostArr[3] = validatefix( $('#CNFVAT_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFVAT_PUP_vatclass').val() );	
	myPostArr[5] = validatefix( $('#CNFVAT_PUP_mydatacat').val() );	
	myPostArr[6] = validatefix( $('#CNFVAT_PUP_vatexccat').val() );	
	myPostArr[7] = validatefix( $('#CNFVAT_PUP_tamdeps').val() );	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"931_20",jDataArr:myPostArr},
        success:function(data){
        	CNFVAT_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFVAT_ARRAY_DeleteBtn(){
	$('#CNFVAT_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#CNFVAT_PUP_name').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][1]);
	$('#CNFVAT_PUP_vatval').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][2]);
	$('#CNFVAT_PUP_erpcode').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][3]);
	$('#CNFVAT_PUP_vatclass').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][4]);
	$('#CNFVAT_PUP_mydatacat').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][5]);
	$('#CNFVAT_PUP_vatexccat').val(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][6]);
	 CNFVAT_TAMDEPS_ARRAY_BuildPOPUPSELECT(CNFVAT_ARRAY[CNFVAT_ARRAY_POS][8]);	
	 
	
	$('#CNFVAT_PopUpWindow2').show();
	$('#CNFVAT_PUP_OkBtn').unbind("click").click(function(event){ CNFVAT_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFVAT_PopUpWindow2").hide();});
}


function CNFVAT_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFVAT_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFVAT_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFVAT_PUP_DepNo').val() );	
	myPostArr[3] = validatefix( $('#CNFVAT_PUP_vat').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"931_30",jDataArr:myPostArr},
        success:function(data){
        	CNFVAT_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




/*

//CNFVAT_ARRAY_FixVatButton

function  CNFVAT_ARRAY_FixVatButton(){
	
	
	if (confirm('ΠΡΟΣΟΧΗ!  Μαζική διόρθωση  ΦΠΑ στα είδη βάσει τμημάτων ταμειακής? ')) {
		  // Save it!
		  //console.log('Thing was saved to the database.');
		
			var myPostArr= new Array();	
			
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"931_40",jDataArr:myPostArr},
		        success:function(data){
		        	CNFVAT_ARRAY_getJSON();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
			
		} else {
		  // Do nothing!
		  //console.log('Thing was not saved to the database.');
		}
	
	
	
}
*/







