//Copyright Droggitis IT Systems
var CNFTAMDEPS_ARRAY = new Array();
var CNFTAMDEPS_ARRAY_POS ='-1';

var CNFTAMDEPS_VAT_ARRAY = [];

$(document).ready(function(){
	
	$('#CNFTAMDEPS_BtnRefresh').unbind("click").click(function(event) {
		   CNFTAMDEPS_ARRAY_getJSON();
		});

	
	$('#CNFTAMDEPS_BtnAdd').unbind("click").click(function(event) {
		CNFTAMDEPS_ARRAY_AddBtn();
		});
	$('#CNFTAMDEPS_BtnEdit').unbind("click").click(function(event) {
		CNFTAMDEPS_ARRAY_EditBtn();
		});
	$('#CNFTAMDEPS_BtnDelete').unbind("click").click(function(event) {
		CNFTAMDEPS_ARRAY_DeleteBtn();
		});
	
	
	
	$('#CNFTAMDEPS_BtnFixFix').unbind("click").click(function(event) {
		CNFTAMDEPS_ARRAY_FixVatButton();
		});
	

	
	$('#CNFTAMDEPS_BtnPrint').unbind("click").click(function(event) {
		    CNFTAMDEPS_ARRAY_PrintBtn();
		});
	
	
	
	$('#CNFTAMDEPS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFTAMDEPS_PopUpWindow2').hide();
		});
	$('#CNFTAMDEPS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFTAMDEPS_PopUpWindow2').hide();
		});	
	
	//CNFTAMDEPS_init();
});


function CNFTAMDEPS_init(){
	
	 $.when(CNFTAMDEPS_VAT_ARRAY_getJSON()).done(function(){
		 CNFTAMDEPS_ARRAY_getJSON();
	   });  
	
	
	
}



//CNFTAMDEPS_VAT_ARRAY
function CNFTAMDEPS_VAT_ARRAY_getJSON(){
		return  $.ajax({
	        type:'POST',
	        url:'jresponder.php',
	        dataType: "json",
	        data:{param:"932_10",jDataArr:{}},
	        success:function(data){
	        CNFTAMDEPS_VAT_ARRAY =[];
	        CNFTAMDEPS_VAT_ARRAY = data;
	        CNFTAMDEPS_VAT_ARRAY_BuildPOPUPSELECT(-1);
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	}


	function CNFTAMDEPS_VAT_ARRAY_BuildPOPUPSELECT(inVal){
		var myHtml = '<SELECT id="CNFTAMDEPS_PUP_vat">';
		for (var i=0; i< CNFTAMDEPS_VAT_ARRAY.length; i++){
			var myLineHtml ='<option value="'+CNFTAMDEPS_VAT_ARRAY[i][0]+'">'+CNFTAMDEPS_VAT_ARRAY[i][1]+'</option>';
			if(CNFTAMDEPS_VAT_ARRAY[i][0] == inVal){
				myLineHtml ='<option value="'+CNFTAMDEPS_VAT_ARRAY[i][0]+'" SELECTED>'+CNFTAMDEPS_VAT_ARRAY[i][1]+'</option>';
			}
			myHtml+=myLineHtml;
		}
		myHtml+='</SELECT>';
		document.getElementById('CNFTAMDEPS_PUP_vatBox').innerHTML = myHtml;
	}











function CNFTAMDEPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"932_00",jDataArr:{}},
        success:function(data){
        	CNFTAMDEPS_ARRAY =[];
        	CNFTAMDEPS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFTAMDEPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          
                                             0              1                 2                3
    $sql10 = "SELECT t1.id,t1.`name`,t1.depno,t1.isactive,
                                   4                                                                               5
              t2.id AS vatId, CONCAT(t2.`name`,' (',t2.val,')') AS vatName 
              FROM tameiakideps t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id  
              ORDER BY t1.depno,t1.id";
*/

function CNFTAMDEPS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFTAMDEPS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Αρ.Τμήματος</div>';
    	   Div4Html +='<div class="GGridDivTableth" >ΦΠΑ</div>';
    	   Div4Html +='<div class="GGridDivTableth" >id</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFTAMDEPS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFTAMDEPS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFTAMDEPS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFTAMDEPS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFTAMDEPS_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFTAMDEPS_ARRAY[n][0]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFTAMDEPS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFTAMDEPS_Content').html(Div4Html);

	
}


function CNFTAMDEPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFTAMDEPS_ARRAYΥ_JQGridLine = '#CNFTAMDEPS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFTAMDEPS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFTAMDEPS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFTAMDEPS_ARRAY_POS = inValint;
	CNFTAMDEPS_ARRAY_ID= CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][0];
	//alert('Selected POS' + CNFTAMDEPS_ARRAY_POS + '     id: '+ CNFTAMDEPS_ARRAY_ID);
}







function  CNFTAMDEPS_ARRAY_AddBtn(){
	// $("#CNFTAMDEPS_PopUpWindow2").css("height", "300px");
	$('#CNFTAMDEPS_PUP_TopTitle').html('Νέα Εγγραφή');

	$('#CNFTAMDEPS_PUP_name').val('');
	$('#CNFTAMDEPS_PUP_DepNo').val('1');
	 CNFTAMDEPS_VAT_ARRAY_BuildPOPUPSELECT(-1);	
		 
	$('#CNFTAMDEPS_PopUpWindow2').show();
	$('#CNFTAMDEPS_PUP_OkBtn').unbind("click").click(function(event){ CNFTAMDEPS_ARRAY_SaveNewRecordToDatabase();  $("#CNFTAMDEPS_PopUpWindow2").hide();});
}





function CNFTAMDEPS_ARRAY_SaveNewRecordToDatabase(){
	//CNFTAMDEPS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFTAMDEPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFTAMDEPS_PUP_DepNo').val() );	
	myPostArr[3] = validatefix( $('#CNFTAMDEPS_PUP_vat').val() );	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"932_10",jDataArr:myPostArr},
        success:function(data){
        	CNFTAMDEPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFTAMDEPS_ARRAY_EditBtn(){
	//alert('Yo!');
	//$("#CNFTAMDEPS_PopUpWindow2").css("height", "300px");

	$('#CNFTAMDEPS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFTAMDEPS_PUP_name').val(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][1]);
	$('#CNFTAMDEPS_PUP_DepNo').val(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][2]);
	 CNFTAMDEPS_VAT_ARRAY_BuildPOPUPSELECT(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][4]);	
	 
	$('#CNFTAMDEPS_PopUpWindow2').show();
	$('#CNFTAMDEPS_PUP_OkBtn').unbind("click").click(function(event){ CNFTAMDEPS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFTAMDEPS_PopUpWindow2").hide();});
}





function CNFTAMDEPS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFTAMDEPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFTAMDEPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFTAMDEPS_PUP_DepNo').val() );	
	myPostArr[3] = validatefix( $('#CNFTAMDEPS_PUP_vat').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"932_20",jDataArr:myPostArr},
        success:function(data){
        	CNFTAMDEPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFTAMDEPS_ARRAY_DeleteBtn(){
	$('#CNFTAMDEPS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#CNFTAMDEPS_PUP_name').val(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][1]);
	$('#CNFTAMDEPS_PUP_DepNo').val(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][2]);
	 CNFTAMDEPS_VAT_ARRAY_BuildPOPUPSELECT(CNFTAMDEPS_ARRAY[CNFTAMDEPS_ARRAY_POS][4]);	
	 	
	
	$('#CNFTAMDEPS_PopUpWindow2').show();
	$('#CNFTAMDEPS_PUP_OkBtn').unbind("click").click(function(event){ CNFTAMDEPS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFTAMDEPS_PopUpWindow2").hide();});
}


function CNFTAMDEPS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFTAMDEPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFTAMDEPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFTAMDEPS_PUP_DepNo').val() );	
	myPostArr[3] = validatefix( $('#CNFTAMDEPS_PUP_vat').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"932_30",jDataArr:myPostArr},
        success:function(data){
        	CNFTAMDEPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}






//CNFTAMDEPS_ARRAY_FixVatButton

function  CNFTAMDEPS_ARRAY_FixVatButton(){
	
	
	if (confirm('ΠΡΟΣΟΧΗ!  Μαζική διόρθωση  ΦΠΑ στα είδη βάσει τμημάτων ταμειακής? ')) {
		  // Save it!
		  //console.log('Thing was saved to the database.');
		
			var myPostArr= new Array();	
			
			$.ajax({
		        type:'POST',
		        url:'jcommander.php',
		        dataType: "json",
		        data:{param:"932_40",jDataArr:myPostArr},
		        success:function(data){
		        	CNFTAMDEPS_ARRAY_getJSON();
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









