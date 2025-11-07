//Copyright Droggitis IT Systems
var CNF_POSDEVS_ARRAY = [];
var CNF_POSDEVS_ARRAY_POS ='-1';



$(document).ready(function(){
	
	$('#CNF_POSDEVS_BtnRefresh').unbind("click").click(function(event) {
		   CNF_POSDEVS_ARRAY_getJSON();
		});

	
	$('#CNF_POSDEVS_BtnAdd').unbind("click").click(function(event) {
		CNF_POSDEVS_ARRAY_AddBtn();
		});
	$('#CNF_POSDEVS_BtnEdit').unbind("click").click(function(event) {
		CNF_POSDEVS_ARRAY_EditBtn();
		});
	$('#CNF_POSDEVS_BtnDelete').unbind("click").click(function(event) {
		CNF_POSDEVS_ARRAY_DeleteBtn();
		});
	
	$('#CNF_POSDEVS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNF_POSDEVS_PopUpWindow').hide();
		});
	$('#CNF_POSDEVS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNF_POSDEVS_PopUpWindow').hide();
		});	
	
	//CNF_POSDEVS_init();
});



function CNF_POSDEVS_init(){
	
	CNF_POSDEVS_ARRAY_getJSON();
	 
}



//*****************************************


function CNF_POSDEVS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"934_00",jDataArr:{}},
        success:function(data){
        	CNF_POSDEVS_ARRAY =[];
        	CNF_POSDEVS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNF_POSDEVS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *                                                0      1            2                3              4          5            6                          7
 *       $sql10 = "SELECT id,`name`,isactive,erpcode,mydata,reppr, ecr_paycode, ecr_paydevname 
               FROM paytypes WHERE cashcardcredit=2 ORDER BY reppr,`name`,id ";
 */

function CNF_POSDEVS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNF_POSDEVS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ERP Code</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ECR PayCode</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ECR PayDev</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNF_POSDEVS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNF_POSDEVS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_POSDEVS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_POSDEVS_ARRAY[n][3]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_POSDEVS_ARRAY[n][6]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_POSDEVS_ARRAY[n][7]).toString()).substr(0, 20) +'</div>';
	            
	            /*
	            var CNF_POSDEVS_ActionStr = "Άμεση Εντολή";
	            if(CNF_POSDEVS_ARRAY[n][6]=='0') {   CNF_POSDEVS_ActionStr = "Φόρτωση στο POS";  }
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ CNF_POSDEVS_ActionStr +'</div>';
	           */
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNF_POSDEVS_ARRAY[n][5]).toString()).substr(0, 10) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNF_POSDEVS_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNF_POSDEVS_Content').html(Div4Html);

	
}


function CNF_POSDEVS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNF_POSDEVS_ARRAYΥ_JQGridLine = '#CNF_POSDEVS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNF_POSDEVS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNF_POSDEVS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNF_POSDEVS_ARRAY_POS = inValint;
	CNF_POSDEVS_ARRAY_ID= CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][0];
	//alert('Selected POS' + CNF_POSDEVS_ARRAY_POS + '     id: '+ CNF_POSDEVS_ARRAY_ID);
}










function  CNF_POSDEVS_ARRAY_AddBtn(){
	$('#CNF_POSDEVS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNF_POSDEVS_PUP_name').val('');
	$('#CNF_POSDEVS_PUP_erpcode').val('7100');
	$('#CNF_POSDEVS_PUP_mydata').val('7');
	$('#CNF_POSDEVS_PUP_reppr').val('10');
	$('#CNF_POSDEVS_PUP_ecrpaycode').val('2');
	$('#CNF_POSDEVS_PUP_ecrpaydevname').val('ΚΑΡΤΑ-1');
	
	$('#CNF_POSDEVS_PopUpWindow').show();
	$('#CNF_POSDEVS_PUP_OkBtn').unbind("click").click(function(event){ CNF_POSDEVS_ARRAY_SaveNewRecordToDatabase();  $("#CNF_POSDEVS_PopUpWindow").hide();});
}





function CNF_POSDEVS_ARRAY_SaveNewRecordToDatabase(){
	//CNF_POSDEVS_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNF_POSDEVS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_POSDEVS_PUP_erpcode').val() );	
	myPostArr[3] = validatefix( $('#CNF_POSDEVS_PUP_mydata').val() );	
	myPostArr[4] = validatefix( $('#CNF_POSDEVS_PUP_reppr').val() );	
	myPostArr[5] = validatefix( $('#CNF_POSDEVS_PUP_ecrpaycode').val() );	
	myPostArr[6] = validatefix( $('#CNF_POSDEVS_PUP_ecrpaydevname').val() );	
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_10",jDataArr:myPostArr},
        success:function(data){
        	CNF_POSDEVS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



/*
 *                                         0      1            2                3              4          5            6
 *   $sql10 = "SELECT id,`name`,isactive,erpcode,mydata,reppr, isdirect 
               FROM paytypes WHERE cashcardcredit=2 ORDER BY reppr,`name`,id ";
 */




function  CNF_POSDEVS_ARRAY_EditBtn(){
	$('#CNF_POSDEVS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNF_POSDEVS_PUP_name').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][1]);
	$('#CNF_POSDEVS_PUP_erpcode').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][3]);
	$('#CNF_POSDEVS_PUP_mydata').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][4]);
	$('#CNF_POSDEVS_PUP_reppr').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][5]);
	$('#CNF_POSDEVS_PUP_ecrpaycode').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][6]);
	$('#CNF_POSDEVS_PUP_ecrpaydevname').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][7]);
	
	
	
	
	// 6
	$('#CNF_POSDEVS_PopUpWindow').show();
	$('#CNF_POSDEVS_PUP_OkBtn').unbind("click").click(function(event){ CNF_POSDEVS_ARRAY_SaveEditedRecordToDatabase();  $("#CNF_POSDEVS_PopUpWindow").hide();});
}


function CNF_POSDEVS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = CNF_POSDEVS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNF_POSDEVS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_POSDEVS_PUP_reppr').val() );	
	myPostArr[3] = validatefix( $('#CNF_POSDEVS_PUP_Vat').val() );	
	myPostArr[4] = validatefix( $('#CNF_POSDEVS_PUP_MyData').val() );	
	myPostArr[5] = validatefix( $('#CNF_POSDEVS_PUP_ecrpaycode').val() );	
	myPostArr[6] = validatefix( $('#CNF_POSDEVS_PUP_ecrpaydevname').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_20",jDataArr:myPostArr},
        success:function(data){
        	CNF_POSDEVS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNF_POSDEVS_ARRAY_DeleteBtn(){
	$('#CNF_POSDEVS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNF_POSDEVS_PUP_name').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][1]);
	$('#CNF_POSDEVS_PUP_erpcode').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][3]);
	$('#CNF_POSDEVS_PUP_mydata').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][4]);
	$('#CNF_POSDEVS_PUP_reppr').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][5]);
	$('#CNF_POSDEVS_PUP_ecrpaycode').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][6]);
	$('#CNF_POSDEVS_PUP_ecrpaydevname').val(CNF_POSDEVS_ARRAY[CNF_POSDEVS_ARRAY_POS][7]);
	$('#CNF_POSDEVS_PopUpWindow').show();
	$('#CNF_POSDEVS_PUP_OkBtn').unbind("click").click(function(event){ CNF_POSDEVS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNF_POSDEVS_PopUpWindow").hide();});
}


function CNF_POSDEVS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =CNF_POSDEVS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNF_POSDEVS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_POSDEVS_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_30",jDataArr:myPostArr},
        success:function(data){
        	CNF_POSDEVS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


