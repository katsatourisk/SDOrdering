//Copyright Droggitis IT Systems
var CNF_PAYTYPES_ARRAY = [];
var CNF_PAYTYPES_ARRAY_POS ='-1';


var CNF_PAYTYPES_PAYDEVS_ARRAY = [];




$(document).ready(function(){
	
	$('#CNF_PAYTYPES_BtnRefresh').unbind("click").click(function(event) {
		   CNF_PAYTYPES_ARRAY_getJSON();
		});

	
	$('#CNF_PAYTYPES_BtnAdd').unbind("click").click(function(event) {
		CNF_PAYTYPES_ARRAY_AddBtn();
		});
	$('#CNF_PAYTYPES_BtnEdit').unbind("click").click(function(event) {
		CNF_PAYTYPES_ARRAY_EditBtn();
		});
	$('#CNF_PAYTYPES_BtnDelete').unbind("click").click(function(event) {
		CNF_PAYTYPES_ARRAY_DeleteBtn();
		});
	
	$('#CNF_PAYTYPES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNF_PAYTYPES_PopUpWindow').hide();
		});
	$('#CNF_PAYTYPES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNF_PAYTYPES_PopUpWindow').hide();
		});	
	
	//CNF_PAYTYPES_init();
});



function CNF_PAYTYPES_init(){
	

	 $.when(CNF_PAYTYPES_PAYDEVS_ARRAY_getJSON()).done(function(){
		 CNF_PAYTYPES_ARRAY_getJSON();
	   });  
	 
}








//CNF_PAYTYPES_PAYDEVS_ARRAY
function CNF_PAYTYPES_PAYDEVS_ARRAY_getJSON(){
		return  $.ajax({
	        type:'POST',
	        url:'jresponder.php',
	        dataType: "json",
	        data:{param:"934_10",jDataArr:{}},
	        success:function(data){
	        CNF_PAYTYPES_PAYDEVS_ARRAY =[];
	        CNF_PAYTYPES_PAYDEVS_ARRAY = data;
	        CNF_PAYTYPES_PAYDEVS_ARRAY_BuildPOPUPSELECT(-1);
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	}


	function CNF_PAYTYPES_PAYDEVS_ARRAY_BuildPOPUPSELECT(inVal){
		var myHtml = '<SELECT id="CNF_PAYTYPES_PUP_paydev">';
		for (var i=0; i< CNF_PAYTYPES_PAYDEVS_ARRAY.length; i++){
			var myLineHtml ='<option value="'+CNF_PAYTYPES_PAYDEVS_ARRAY[i][0]+'">'+CNF_PAYTYPES_PAYDEVS_ARRAY[i][1]+'</option>';
			if(CNF_PAYTYPES_PAYDEVS_ARRAY[i][0] == inVal){
				myLineHtml ='<option value="'+CNF_PAYTYPES_PAYDEVS_ARRAY[i][0]+'" SELECTED>'+CNF_PAYTYPES_PAYDEVS_ARRAY[i][1]+'</option>';
			}
			myHtml+=myLineHtml;
		}
		myHtml+='</SELECT>';
		document.getElementById('CNF_PAYTYPES_PUP_paydevBox').innerHTML = myHtml;
	}


	
	
	
//*****************************************


function CNF_PAYTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"934_00",jDataArr:{}},
        success:function(data){
        	CNF_PAYTYPES_ARRAY =[];
        	CNF_PAYTYPES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNF_PAYTYPES_ARRAY_BuildGrid();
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
               
                                                               0           1                 2                     3                 4                  5                          6                          7 
                   $sql10 = "SELECT  t1.id,t1.`name`,t1.isactive,t1.erpcode,t1.mydata,t1.reppr, t1.ecr_paycode, t1.ecr_paydevname ,
                                       8                                          9
                       t2.id AS pdId, t2.`name` AS pdName 
                FROM  paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id  
                WHERE t1.id>1 
                ORDER BY t1.reppr,t1.`name`,t1.id ";
                
                
 */

function CNF_PAYTYPES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNF_PAYTYPES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ERP Code</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ECR PayCode</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ECR PayDev</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ</div>';
	       Div4Html +='<div class="GGridDivTableth" >PayDev</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNF_PAYTYPES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNF_PAYTYPES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_PAYTYPES_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_PAYTYPES_ARRAY[n][3]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_PAYTYPES_ARRAY[n][6]).toString()).substr(0, 20) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_PAYTYPES_ARRAY[n][7]).toString()).substr(0, 20) +'</div>';
	            
	            
	            /*
	            var CNF_PAYTYPES_ActionStr = "Άμεση Εντολή";
	            if(CNF_PAYTYPES_ARRAY[n][6]=='0') {   CNF_PAYTYPES_ActionStr = "Φόρτωση στο POS";  }
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ CNF_PAYTYPES_ActionStr +'</div>';
	           */
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNF_PAYTYPES_ARRAY[n][5]).toString()).substr(0, 10) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNF_PAYTYPES_ARRAY[n][9]).toString()).substr(0, 20) +'</div>';

	            
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNF_PAYTYPES_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNF_PAYTYPES_Content').html(Div4Html);

	
}


function CNF_PAYTYPES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNF_PAYTYPES_ARRAYΥ_JQGridLine = '#CNF_PAYTYPES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNF_PAYTYPES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNF_PAYTYPES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNF_PAYTYPES_ARRAY_POS = inValint;
	CNF_PAYTYPES_ARRAY_ID= CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][0];
	//alert('Selected POS' + CNF_PAYTYPES_ARRAY_POS + '     id: '+ CNF_PAYTYPES_ARRAY_ID);
}










function  CNF_PAYTYPES_ARRAY_AddBtn(){
	$('#CNF_PAYTYPES_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNF_PAYTYPES_PUP_name').val('');
	$('#CNF_PAYTYPES_PUP_erpcode').val('7100');
	$('#CNF_PAYTYPES_PUP_mydata').val('7');
	$('#CNF_PAYTYPES_PUP_reppr').val('10');
	$('#CNF_PAYTYPES_PUP_ecrpaycode').val('2');
	$('#CNF_PAYTYPES_PUP_ecrpaydevname').val('ΚΑΡΤΑ-1');
	CNF_PAYTYPES_PAYDEVS_ARRAY_BuildPOPUPSELECT('-1');
	
	$('#CNF_PAYTYPES_PopUpWindow').show();
	$('#CNF_PAYTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNF_PAYTYPES_ARRAY_SaveNewRecordToDatabase();  $("#CNF_PAYTYPES_PopUpWindow").hide();});
}





function CNF_PAYTYPES_ARRAY_SaveNewRecordToDatabase(){
	//CNF_PAYTYPES_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNF_PAYTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_PAYTYPES_PUP_erpcode').val() );	
	myPostArr[3] = validatefix( $('#CNF_PAYTYPES_PUP_mydata').val() );	
	myPostArr[4] = validatefix( $('#CNF_PAYTYPES_PUP_reppr').val() );	
	myPostArr[5] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaycode').val() );	
	myPostArr[6] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaydevname').val() );	
	myPostArr[7] = validatefix( $('#CNF_PAYTYPES_PUP_paydev').val() );	
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_10",jDataArr:myPostArr},
        success:function(data){
        	CNF_PAYTYPES_ARRAY_getJSON();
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




function  CNF_PAYTYPES_ARRAY_EditBtn(){
	$('#CNF_PAYTYPES_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNF_PAYTYPES_PUP_name').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][1]);
	$('#CNF_PAYTYPES_PUP_erpcode').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][3]);
	$('#CNF_PAYTYPES_PUP_mydata').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][4]);
	$('#CNF_PAYTYPES_PUP_reppr').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][5]);
	$('#CNF_PAYTYPES_PUP_ecrpaycode').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][6]);
	$('#CNF_PAYTYPES_PUP_ecrpaydevname').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][7]);
	CNF_PAYTYPES_PAYDEVS_ARRAY_BuildPOPUPSELECT(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][8]);
	
	
	
	
	// 6
	$('#CNF_PAYTYPES_PopUpWindow').show();
	$('#CNF_PAYTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNF_PAYTYPES_ARRAY_SaveEditedRecordToDatabase();  $("#CNF_PAYTYPES_PopUpWindow").hide();});
}


function CNF_PAYTYPES_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = CNF_PAYTYPES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNF_PAYTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_PAYTYPES_PUP_erpcode').val() );	
	myPostArr[3] = validatefix( $('#CNF_PAYTYPES_PUP_mydata').val() );	
	myPostArr[4] = validatefix( $('#CNF_PAYTYPES_PUP_reppr').val() );	
	myPostArr[5] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaycode').val() );	
	myPostArr[6] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaydevname').val() );	
	myPostArr[7] = validatefix( $('#CNF_PAYTYPES_PUP_paydev').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_20",jDataArr:myPostArr},
        success:function(data){
        	CNF_PAYTYPES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNF_PAYTYPES_ARRAY_DeleteBtn(){
	$('#CNF_PAYTYPES_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNF_PAYTYPES_PUP_name').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][1]);
	$('#CNF_PAYTYPES_PUP_erpcode').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][3]);
	$('#CNF_PAYTYPES_PUP_mydata').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][4]);
	$('#CNF_PAYTYPES_PUP_reppr').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][5]);
	$('#CNF_PAYTYPES_PUP_ecrpaycode').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][6]);
	$('#CNF_PAYTYPES_PUP_ecrpaydevname').val(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][7]);
	CNF_PAYTYPES_PAYDEVS_ARRAY_BuildPOPUPSELECT(CNF_PAYTYPES_ARRAY[CNF_PAYTYPES_ARRAY_POS][8]);
	$('#CNF_PAYTYPES_PopUpWindow').show();
	$('#CNF_PAYTYPES_PUP_OkBtn').unbind("click").click(function(event){ CNF_PAYTYPES_ARRAY_SaveDeletedRecordToDatabase();  $("#CNF_PAYTYPES_PopUpWindow").hide();});
}


function CNF_PAYTYPES_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =CNF_PAYTYPES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNF_PAYTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_PAYTYPES_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"934_30",jDataArr:myPostArr},
        success:function(data){
        	CNF_PAYTYPES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


