//Copyright Droggitis IT Systems
var ITEMS_ARRAY =[];
var ITEMS_ARRAY_POS ='-1';
var ITEMS_GROUPS_ARRAY =[];
var ITEMS_CATS_ARRAY =[];
var ITEMS_CATS_ARRAY2 =[];
var ITEMS_CATS_ARRAY2_POS =0;


var ITEMS_SRVORDER_ARRAY =[];

var ITEMS_MYDATA_ARRAY =[];

var ITEMS_VAT_ARRAY =[];

var ITEMS_REMARKCATS_ARRAY =[];
var ITEMS_LANGS_ARRAY =[];

var ITEMS_PRICELISTS_ARRAY =[];
var ITEMS_PRINTERS_ARRAY =[];
var ITEMS_REMARKS_ARRAY =[];
var ITEMS_REMARKPRCES_ARRAY =[];

var ITEMS_QRCODE_ARRAY =[];

var ITEMS_ECRDEPS_ARRAY =[];

$(document).ready(function(){
	//alert('YO!');
	$('#ITEMS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMS_ARRAY_getJSON();
		});

	
	$('#ITEMS_BtnAdd').unbind("click").click(function(event) {
		//ITEMS_ARRAY_PopUpWndTabsFunctionality_NoTabs();
		ITEMS_ARRAY_PopUpWndTabsAjaxDataAndFunctionality();
		ITEMS_ARRAY_AddBtn();
		});
	
	/*
	$('#ITEMS_BtnAddMany').unbind("click").click(function(event) {
		ITEMS_ARRAY_PopUpWndTabsFunctionality();
		ITEMS_ARRAY_AddBtn();
		});
	*/
	$('#ITEMS_BtnEdit').unbind("click").click(function(event) {
	   	ITEMS_ARRAY_PopUpWndTabsAjaxDataAndFunctionality();
	  	ITEMS_ARRAY_EditBtn();
		});
	
	$('#ITEMS_BtnDelete').unbind("click").click(function(event) {
		ITEMS_ARRAY_PopUpWndTabsAjaxDataAndFunctionality();
		ITEMS_ARRAY_DeleteBtn();
		});
	
	
	
	$('#ITEMS_BtnCarbonCopy').unbind("click").click(function(event) {
		ITEMS_ARRAY_PopUpWndTabsAjaxDataAndFunctionality();
		ITEMS_ARRAY_CarbonCopyBtn();
		});
	
	
	$('#ITEMS_BtnPause').unbind("click").click(function(event) {
		ITEMS_ARRAY_PauseBtn_ToDataBase();
		});
	
	
	$('#ITEMS_BtnPlay').unbind("click").click(function(event) {
		ITEMS_ARRAY_PlayBtn_ToDataBase();
		});
	
	
	$('#ITEMS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMS_PopUpWindow').hide();
		});
	$('#ITEMS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMS_PopUpWindow').hide();
		});	
	
	//$("#ITEMS_PUP_color").colorPick();
	
	
	

	
	//$('#ITEMS_PopUpWindow').show();
	//ITEMS_init();
});


/*
function ITEMS_init(){
	  ITEMS_COLORS_BuildPOPUPSELECT('-1');
	  
	  $.when(ITEMS_GROUPS_ARRAY_getJSON()).done(function(){
		  $.when(ITEMS_CATS_ARRAY_getJSON('1','%')).done(function(){
			  $.when(ITEMS_SRVORDER_ARRAY_getJSON()).done(function(){
				  $.when(ITEMS_MYDATA_ARRAY_getJSON()).done(function(){
					  $.when(ITEMS_MM_ARRAY_getJSON()).done(function(){
						  ITEMS_ARRAY_getJSON();
					   }); 
				   }); 
			   }); 
		  }); 
	   });  
}


ITEMS_VAT_ARRAY_getJSON
*/




function ITEMS_init(){
	  ITEMS_COLORS_BuildPOPUPSELECT('-1');
	  
	  $.when(ITEMS_MYDATA_ARRAY_getJSON()).done(function(){
		  $.when(ITEMS_ECRDEPS_ARRAY_getJSON()).done(function(){
			  $.when(ITEMS_MM_ARRAY_getJSON()).done(function(){
				  $.when(ITEMS_GROUPS_ARRAY_getJSON()).done(function(){
					  $.when(ITEMS_CATS_ARRAY_getJSON()).done(function(){
						  $.when(ITEMS_CATS_ARRAY2_getJSON()).done(function(){
							  $.when(ITEMS_SRVORDER_ARRAY_getJSON()).done(function(){
								  $.when(ITEMS_VAT_ARRAY_getJSON()).done(function(){
									  $.when(ITEMS_REMARKCATS_ARRAY_getJSON()).done(function(){
										  $.when(ITEMS_PRICELISTS_ARRAY_getJSON()).done(function(){
											  $.when(ITEMS_LANGS_ARRAY_getJSON()).done(function(){
												  ITEMS_ARRAY_getJSON();
											  }); 
										   }); 
									   }); 
								   }); 
							   }); 
						   }); 
					   }); 
				   }); 
			  }); 
		   });  
	  }); 
}





function ITEMS_ARRAY_getJSON(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMS_itemgroups').val();
	myPostArr[2] = $('#ITEMS_itemcats').val();
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"204_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY =[];
        	ITEMS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //         
 *                                            0             1               2                3               4                                  5                                                             6                   7  
  $sql10 = "SELECT  t1.id,t1.`name`,t1.name2,t1.reppr,t1.isactive,IFNULL(t1.btncolor,'#eeeeec'),IFNULL(t1.longname,''),t1.erpcode,
                                               8                                        9 
                            t2.Id AS catId, t2.`name`AS catName,
                                             10                                                11     
                            t3.id AS srvId, t3.`name` AS srvName, 
                                      12                      13
                            t1.isforsale,  t1.tocloud  ,
                                                     14                                         15                                     16                                         17                                                                        18 
                            t5.id AS mydataId, t5.`name` AS mydataName , t6.id AS mmId, t6.`name` AS mmName , t2.fk_mydataitemcats AS catUsualMydata,
                                   19   (OLD)
                            t1.cashdep  .
                                             20                                               21
                             t4.id AS groupId , t4.`name` AS groupName  ,
                                                                                   22                                                                                  
                             t6.multsremarks AS mmMultsRems ,                   
                                                                             [23]                           [24]                                   [25]               26
                            IFNULL(t2.fk_vat,'3') AS vatId , 'NONE' AS temp1, 'NONE' AS temp2   , 'pricesarr' AS temp3 ,
                                                      [27]                                     [28]  
                            t7.id AS tamdepId,  t7.`name` AS tamdepName     
                                        
                                        
                             
              FROM  items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id LEFT JOIN itemgroups t4 ON t2.fk_itemgroups=t4.id 
                    LEFT JOIN mydataitemcats t5 ON t1.fk_mydataitemcats=t5.id  LEFT JOIN  mm t6 ON t1.fk_mm=t6.id   
              WHERE t1.id>1 AND t2.id>1 AND t4.id>1 ";
*
*/

function ITEMS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ονομασία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Ονομασία2</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Προτ.Εκτ.</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Σειρά Σερβ.</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τμήμα Ταμ.</div>'; 
	       Div4Html +='<div class="GGridDivTableth" style="width:100px; min-width:40px;">Χρώμα</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Sale</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">ToCloud</div>';

	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][9]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][11]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[n][28]).toString()).substr(0, 10) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd" style="width:100px; min-width:40px; padding:4px; background-color:'+ (ITEMS_ARRAY[n][5]).toString() +'" ></div>';
	            	myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMS_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				
				myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
            	if (parseInt(ITEMS_ARRAY[n][12])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
			Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
						
			myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	        	if (parseInt(ITEMS_ARRAY[n][13])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
			Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
		
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMS_Content').html(Div4Html);
	      
	  	ITEMS_ARRAY_POS = 0;
	  	if(ITEMS_ARRAY.length>0){
		   ITEMS_ARRAY_ID= ITEMS_ARRAY[ITEMS_ARRAY_POS][0];
	  	}
}


function ITEMS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMS_ARRAYΥ_JQGridLine = '#ITEMS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMS_ARRAY_POS = inValint;
	ITEMS_ARRAY_ID= ITEMS_ARRAY[ITEMS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMS_ARRAY_POS + '     id: '+ ITEMS_ARRAY_ID);
}








//**************************************************************************

function ITEMS_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"202_10",jDataArr:{}},
        success:function(data){
        ITEMS_GROUPS_ARRAY =[];
        ITEMS_GROUPS_ARRAY = data;
        ITEMS_GROUPS_ARRAY_BuildSELECT('-1');
        ITEMS_GROUPS_ARRAY_BuildPOPUPSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}

/*
SELECT id,`name`,fk_vat,fk_mydataitemcats FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;

 */


function ITEMS_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_GROUPS_ARRAY[i][0]+'">'+ITEMS_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_itemgroupsBox').innerHTML = myHtml;	
	
	//$('#ITEMS_itemgroups').ubind("change").change(function() {
	$('#ITEMS_itemgroups').change(function() {
		ITEMS_CATS_ARRAY_getJSON();
	});	
	
}



//function ITEMS_CATS_ARRAY2_BuildPOPUPSELECT('-1');


function ITEMS_GROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_PUPitemgroups">';
	//myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_GROUPS_ARRAY[i][0]+'">'+ITEMS_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUPitemgroupsBox').innerHTML = myHtml;
	
	$('#ITEMS_PUPitemgroups').change(function() {
		ITEMS_CATS_ARRAY2_getJSON();
	});	
	
	
}
















//-------------------------------------------------------------------------------------------------


function ITEMS_CATS_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMS_itemgroups').val();
	
	//alert('Yo! ITEMS_CATS_ARRAY_getJSON  '); 

	 
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"204_05",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_CATS_ARRAY =[];
        	ITEMS_CATS_ARRAY = data;
        	//alert('Yo! ITEMS_CATS_ARRAY_getJSON  SUCCESS'); 
        	ITEMS_CATS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}

// SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 ORDER BY id;




function ITEMS_CATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMS_CATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_CATS_ARRAY[i][0]+'">'+ITEMS_CATS_ARRAY[i][1]+'</option>';
		if(ITEMS_CATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_CATS_ARRAY[i][0]+'" SELECTED>'+ITEMS_CATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_itemcatsBox').innerHTML = myHtml;	
	
}







//-------------------------------------------------------------------------------------------------

function ITEMS_CATS_ARRAY2_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMS_PUPitemgroups').val();

	//alert('ITEMS_CATS_ARRAY2_getJSON');
	
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"204_05",jDataArr:myPostArr},
      success:function(data){
      	ITEMS_CATS_ARRAY2 =[];
      	ITEMS_CATS_ARRAY2 = data;
      	
    	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}

//SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 ORDER BY id;





function ITEMS_CATS_ARRAY2_BuildPOPUPSELECT(inVal){
	
	
	ITEMS_CATS_ARRAY2_POS = 0;

	var myHtml = '<SELECT id="ITEMS_PUP_itemCats">';
	//myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMS_CATS_ARRAY2.length; i++){
		var myLineHtml ='<option value="'+ITEMS_CATS_ARRAY2[i][0]+'">'+ITEMS_CATS_ARRAY2[i][1]+'</option>';
		if(ITEMS_CATS_ARRAY2[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_CATS_ARRAY2[i][0]+'" SELECTED>'+ITEMS_CATS_ARRAY2[i][1]+'</option>';
			ITEMS_CATS_ARRAY2_POS = i;
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_itemCatsBox').innerHTML = myHtml;
	
   //  alert('Inval - InvalInt -arrsize : '+inVal + '    '+inValINT  + '      '+ ITEMS_CATS_ARRAY2.length);
	
	var MyDataSelId = ITEMS_CATS_ARRAY2[ITEMS_CATS_ARRAY2_POS][3];
	
	var MyDataIndex = 0;
	for (var d=0;d< ITEMS_MYDATA_ARRAY.length;d++){
		var currRecId = ITEMS_MYDATA_ARRAY[d][0];
		if(MyDataSelId==currRecId){ MyDataIndex=d;     }
		
	}
	
	
	ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(MyDataIndex);
	
		
	$('#ITEMS_PUP_itemCats').change(function() {
		var ITEMS_GROUPS_ARRAY_NewVal = $( "#ITEMS_PUPitemgroups" ).val();
		var ITEMS_GROUPS_ARRAY_NewPOS = $("#ITEMS_PUPitemgroups").prop('selectedIndex');
		ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMS_CATS_ARRAY2[ITEMS_GROUPS_ARRAY_NewPOS][3]);
	});
	
	//$( "#ITEMS_PUP_itemcats" ).selectmenu();
	
}







function getSelectedItemCatIDFromIndex(inVal){
	var resultID = "1";
	
	for (var i=0; i< ITEMS_CATS_ARRAY2.length; i++){
		var currRecord=ITEMS_CATS_ARRAY2[i][0];
		if(currRecordMYDATAId==ItemCats_itemgroups_selectedId){
			resultMYDATAId = currRecordMYDATAId;
		}
	}
	return resultMYDATAId;	
}








/*
 * var ITEMS_GROUPS_ARRAY =[];
var ITEMS_CATS_ARRAY =[];
var ITEMS_SRVORDER_ARRAY =[];

 */






//ITEMS_MM_ARRAY_getJSON----------------------------------------------------------------------------



function ITEMS_MM_ARRAY_getJSON(){
return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"204_20",jDataArr:{}},
    success:function(data){
    ITEMS_MM_ARRAY =[];
    ITEMS_MM_ARRAY = data;
    ITEMS_MM_ARRAY_BuildPOPUPSELECT('-1');
    },
    error: function( jqXhr, textStatus, errorThrown ){
        alert('Ajax Data Error!');
    }
});

}




function ITEMS_MM_ARRAY_BuildPOPUPSELECT(inVal){
var myHtml = '<SELECT id="ITEMS_PUP_MM">';
//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
for (var i=0; i< ITEMS_MM_ARRAY.length; i++){
	var myLineHtml ='<option value="'+ITEMS_MM_ARRAY[i][0]+'">'+ITEMS_MM_ARRAY[i][1]+'</option>';
	if(ITEMS_MM_ARRAY[i][0] == inVal){
		myLineHtml ='<option value="'+ITEMS_MM_ARRAY[i][0]+'" SELECTED>'+ITEMS_MM_ARRAY[i][1]+'</option>';
	}
	myHtml+=myLineHtml;
}
myHtml+='</SELECT>';
document.getElementById('ITEMS_PUP_MMBox').innerHTML = myHtml;	

//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}




//  ITEMS_MYDATA_ARRAY_getJSON----------------------------------------------------------------------------



function ITEMS_MYDATA_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"200_30",jDataArr:{}},
        success:function(data){
        ITEMS_MYDATA_ARRAY =[];
        ITEMS_MYDATA_ARRAY = data;
        ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_PUP_MyDataCat">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMS_MYDATA_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_MYDATA_ARRAY[i][0]+'">'+ITEMS_MYDATA_ARRAY[i][1]+'</option>';
		if(ITEMS_MYDATA_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_MYDATA_ARRAY[i][0]+'" SELECTED>'+ITEMS_MYDATA_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_MyDataCatBox').innerHTML = myHtml;	

	//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}






//*******


//ITEMS_ECRDEPS_ARRAY_getJSON----------------------------------------------------------------------------



function ITEMS_ECRDEPS_ARRAY_getJSON(){
return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"200_40",jDataArr:{}},
    success:function(data){
    ITEMS_ECRDEPS_ARRAY =[];
    ITEMS_ECRDEPS_ARRAY = data;
    ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT('-1');
    },
    error: function( jqXhr, textStatus, errorThrown ){
        alert('Ajax Data Error!');
    }
});

}




function ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT(inVal){
//	alert('Index:'+inVal);
	//alert('Index:'+inVal+'       id:'+ITEMS_ECRDEPS_ARRAY[inVal][0]+'      Descr: '+ITEMS_ECRDEPS_ARRAY[inVal][1] );
var myHtml = '<SELECT id="ITEMS_PUP_EcrDep">';
//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
for (var i=0; i< ITEMS_ECRDEPS_ARRAY.length; i++){
	var myLineHtml ='<option value="'+ITEMS_ECRDEPS_ARRAY[i][0]+'">'+ITEMS_ECRDEPS_ARRAY[i][1]+'</option>';
	if(ITEMS_ECRDEPS_ARRAY[i][0] == inVal){
		myLineHtml ='<option value="'+ITEMS_ECRDEPS_ARRAY[i][0]+'" SELECTED>'+ITEMS_ECRDEPS_ARRAY[i][1]+'</option>';
	}
	myHtml+=myLineHtml;
}
myHtml+='</SELECT>';
document.getElementById('ITEMS_PUP_EcrDepBox').innerHTML = myHtml;	

//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}







function ITEMS_ECRDEPS_ARRAY_BuildTabPOPUPSELECT( inVal , inDivName ){
	
	var myHtml = '<SELECT id="'+inDivName+'"  class="PopUpWndFormLineSELECT"  style="max-width:130px; text-align:center;">';
	for (var i=0; i< ITEMS_ECRDEPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_ECRDEPS_ARRAY[i][0]+'">'+ITEMS_ECRDEPS_ARRAY[i][1]+'</option>';
		if(ITEMS_ECRDEPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_ECRDEPS_ARRAY[i][0]+'" SELECTED>'+ITEMS_ECRDEPS_ARRAY[i][1]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	return myHtml; 
}




//******


//++++++++++++++++++++++++++++++++++++++++++++++++++++++




function ITEMS_SRVORDER_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"204_10",jDataArr:{}},
        success:function(data){
        ITEMS_SRVORDER_ARRAY =[];
        ITEMS_SRVORDER_ARRAY = data;
        ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_PUP_itemSrvPr">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMS_SRVORDER_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_SRVORDER_ARRAY[i][0]+'">'+ITEMS_SRVORDER_ARRAY[i][1]+'</option>';
		if(ITEMS_SRVORDER_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_SRVORDER_ARRAY[i][0]+'" SELECTED>'+ITEMS_SRVORDER_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_itemSrvPrBox').innerHTML = myHtml;	

	//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}




//++++++++++++++++++++++++++++++++++++++++++++++++++++++




function ITEMS_VAT_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"204_30",jDataArr:{}},
      success:function(data){
      ITEMS_VAT_ARRAY =[];
      ITEMS_VAT_ARRAY = data;
     // ITEMS_VAT_ARRAY_BuildPOPUPSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function ITEMS_VAT_ARRAY_BuildPOPUPSELECT( inVal , inDivName ){
	
	var myHtml = '<SELECT id="'+inDivName+'"  class="PopUpWndFormLineSELECT"  style="max-width:130px; text-align:center;">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMS_VAT_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_VAT_ARRAY[i][0]+'">'+ITEMS_VAT_ARRAY[i][2]+'</option>';
		if(ITEMS_VAT_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_VAT_ARRAY[i][0]+'" SELECTED>'+ITEMS_VAT_ARRAY[i][2]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	return myHtml; 
	//document.getElementById('ITEMS_PUP_itemSrvPrBox').innerHTML = myHtml;	

	//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}






//++++++++++++++++++++++++++++++++++++++++++++++++++++++




function ITEMS_LANGS_ARRAY_getJSON(){
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"204_60",jDataArr:{}},
    success:function(data){
    ITEMS_LANGS_ARRAY =[];
    ITEMS_LANGS_ARRAY = data;
    ITEMS_LANGS_ARRAY_BuildPOPUPSELECT('-1');
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}




function ITEMS_LANGS_ARRAY_BuildPOPUPSELECT( inVal ){
	
	var myHtml = '<SELECT id="ITEMS_PUP_Tab06QrCodeLang"  style="max-width:130px;text-align:center;">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMS_LANGS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_LANGS_ARRAY[i][0]+'">'+ITEMS_LANGS_ARRAY[i][1]+'</option>';
		if(ITEMS_LANGS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_LANGS_ARRAY[i][0]+'" SELECTED>'+ITEMS_LANGS_ARRAY[i][1]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_Tab06QrCodeLangBox').innerHTML = myHtml;	

	//$("#ITEMS_PUP_itemSrvPr").selectmenu();	
}





//++++++++++++++++++++++++++++++++++++++++++++++++++++++




function ITEMS_REMARKCATS_ARRAY_getJSON(){
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"204_35",jDataArr:{}},
    success:function(data){
    ITEMS_REMARKCATS_ARRAY =[];
    ITEMS_REMARKCATS_ARRAY = data;
    ITEMS_REMARKCATS_ARRAY_BuildPOPUPSELECT('-1');
    ITEMS_REMARKCATS_ARRAY_BuildPOPUPSELECTTab05('-1');
   // ITEMS_REMARKCATS_ARRAY_BuildPOPUPSELECT('-1');
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});
 
}




function ITEMS_REMARKCATS_ARRAY_BuildPOPUPSELECT( inVal ){
	
	var myHtml = '<SELECT id="ITEMS_PUP_TAB04_RemCats"  style="max-width:130px;text-align:center;">';
	myHtml +='<option value="%">All Categories</option>';
	for (var i=0; i< ITEMS_REMARKCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_REMARKCATS_ARRAY[i][0]+'">'+ITEMS_REMARKCATS_ARRAY[i][1]+'</option>';
		if(ITEMS_REMARKCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_REMARKCATS_ARRAY[i][0]+'" SELECTED>'+ITEMS_REMARKCATS_ARRAY[i][1]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_TAB04_RemCatsBox').innerHTML = myHtml;	
	
	
	$('#ITEMS_PUP_TAB04_RemCats').unbind("change").change(function() {
		 $.when(ITEMS_REMARKS_ARRAY_getJSON()).done(function(){
			 ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab();
		   }); 
	});
	
}


function ITEMS_REMARKCATS_ARRAY_BuildPOPUPSELECTTab05( inVal ){
	
	var myHtml = '<SELECT id="ITEMS_PUP_TAB05_RemCats"  style="max-width:130px;text-align:center;">';
	myHtml +='<option value="%">All Categories</option>';
	for (var i=0; i< ITEMS_REMARKCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_REMARKCATS_ARRAY[i][0]+'">'+ITEMS_REMARKCATS_ARRAY[i][1]+'</option>';
		if(ITEMS_REMARKCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_REMARKCATS_ARRAY[i][0]+'" SELECTED>'+ITEMS_REMARKCATS_ARRAY[i][1]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_TAB05_RemCatsBox').innerHTML = myHtml;	
	
	/*
	$('#ITEMS_PUP_TAB05_RemCats').unbind("change").change(function() {
		 $.when(ITEMS_REMARKS_ARRAY_getJSON()).done(function(){
			 ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab();
		   }); 
	});
	*/
	
}





//++++++++++++++++++++++++++++++++++++++++++++++++++++++




function ITEMS_PRICELISTS_ARRAY_getJSON(){
	return  $.ajax({
  type:'POST',
  url:'jresponder.php',
  dataType: "json",
  data:{param:"204_50",jDataArr:{}},
  success:function(data){
  ITEMS_PRICELISTS_ARRAY =[];
  ITEMS_PRICELISTS_ARRAY = data;
  ITEMS_PRICELISTS_ARRAY_BuildPOPUPSELECT('-1');
 // ITEMS_PRICELISTS_ARRAY_BuildPOPUPSELECT('-1');
  },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}






function ITEMS_PRICELISTS_ARRAY_BuildPOPUPSELECT( inVal ){
	
	var myHtml = '<SELECT id="ITEMS_PUP_TAB05_RemPrlists"  style="max-width:130px;text-align:center;">';
	//myHtml +='<option value="%">All Categories</option>';
	for (var i=0; i< ITEMS_PRICELISTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_PRICELISTS_ARRAY[i][0]+'">'+ITEMS_PRICELISTS_ARRAY[i][1]+'</option>';
		if(ITEMS_PRICELISTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_PRICELISTS_ARRAY[i][0]+'" SELECTED>'+ITEMS_PRICELISTS_ARRAY[i][1]+'%</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_TAB05_RemPrlistsBox').innerHTML = myHtml;	
	
	
	/*
	$('#ITEMS_PUP_TAB04_RemCats').unbind("change").change(function() {
		 $.when(ITEMS_REMARKS_ARRAY_getJSON()).done(function(){
			 ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab();
		   }); 
	});
	*/
	
}









//++++++++++++++++++++++++++++++++++++++++++++++++++++++++

function ITEMS_COLORS_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_PUP_itemCatColorBtn">';
	//myHtml +='<option value="%">ΟΛΕΣ ΤΑ GROUPS</option>';
	for (var i=0; i< BtnColors.length; i++){
		var myLineHtml ='<option value="'+BtnColors[i][0]+'">'+BtnColors[i][1]+'</option>';
		if(BtnColors[i][0] == inVal){
			myLineHtml ='<option value="'+BtnColors[i][0]+'" SELECTED>'+BtnColors[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_PUP_itemCatColorBtnBox').innerHTML = myHtml;
	$('#ITEMS_PUP_itemCatColorBtn').unbind("simplecolorpicker").simplecolorpicker();
	//$( "#ITEMS_itemgroups" ).selectmenu();

	

	
	//$('#ITEMS_PUP_parseires').width(160);
	//$('#ITEMS_PUP_parseires').css({'width': 160});
	
}








function  ITEMS_ARRAY_AddBtn(){
	$('#ITEMS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMS_PUP_name').val('');
	$('#ITEMS_PUP_name2').val('');
	$('#ITEMS_PUP_reppr').val('10');
	$('#ITEMS_PUP_erpcode').val('');
	$('#ITEMS_PUP_Knotes').val('');
	//$('#ITEMS_PUP_cashdep').val('0');

	ITEMS_GROUPS_ARRAY_BuildPOPUPSELECT('-1');
	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT('-1');
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT('-1');
	ITEMS_COLORS_BuildPOPUPSELECT('-1');
	ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT('-1');
	ITEMS_MM_ARRAY_BuildPOPUPSELECT('-1');
	$('#ITEMS_PUP_toCloud').prop('checked', false);
	
	ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT('1');
	
		
	//ITEMS_CATS_ARRAY2_BuildPOPUPSELECT('-1');
	//ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][18]);
	//ITEMS_MM_ARRAY_BuildPOPUPSELECT('1');
	
	
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT('-1');
	ITEMS_COLORS_BuildPOPUPSELECT('-1');
	
	
	$('#ITEMS_PUP_toCloud').prop('checked', true);
	$('#ITEMS_PopUpWindow').show();
	$('#ITEMS_PUP_OkBtn').unbind("click").click(function(event){ ITEMS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMS_PopUpWindow").hide();});
}




function ITEMS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMS_PUP_name2').val() );
	myPostArr[3] =  $('#ITEMS_PUP_itemCats').val() ;
	myPostArr[4] =  $('#ITEMS_PUP_itemSrvPr').val() ;
	myPostArr[5] = validatefixNum( $('#ITEMS_PUP_reppr').val() );
	myPostArr[6] = validatefix( $('#ITEMS_PUP_erpcode').val() );
	myPostArr[7] = validatefix( $('#ITEMS_PUP_Knotes').val() );
	myPostArr[8] =  $('#ITEMS_PUP_itemCatColorBtn').val();
	
	myPostArr[9] = '0';
	if($('#ITEMS_PUP_toCloud').prop("checked")){myPostArr[9] = '1';}
	
	myPostArr[10] =  $('#ITEMS_PUP_MyDataCat').val();
	myPostArr[11] =  $('#ITEMS_PUP_MM').val();
	myPostArr[12] =  $('#ITEMS_PUP_EcrDep').val();
	
	myPostArr[13]  = 'NOTUSED';
	myPostArr[14]  = 'NOTUSED';
	
	myPostArr[15]  = []; // ItemPrices
	myPostArr[16]  = []; // Item Printers
	myPostArr[17]  = [];
	myPostArr[18]   = []; // Remarks
	myPostArr[19]  = []; // QRCODE 
	

	
	myPostArr[15] = ITEMS_ARRAY[ITEMS_ARRAY_POS][26];
	myPostArr[16] = ITEMS_ARRAY_GetItemPrintersTabsData();
	
	myPostArr[17] = ITEMS_REMARKPRCES_GetTabsData(); // Remark Prices 
	myPostArr[18] = ITEMS_ARRAY_GetItemRemarksTabsData(); // Remarks 
	myPostArr[19][0] = 'NONE';
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}










function  ITEMS_ARRAY_EditBtn(){
	$('#ITEMS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#ITEMS_PUP_name').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	$('#ITEMS_PUP_name2').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][2]);
	$('#ITEMS_PUP_reppr').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][3]);
	$('#ITEMS_PUP_erpcode').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][7]);
	$('#ITEMS_PUP_Knotes').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][6]);

	ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][27]);
	ITEMS_GROUPS_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][20]);
	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][8]);
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][10]);
	ITEMS_COLORS_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][5]);
	ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][14]);
	ITEMS_MM_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][16]);
	$('#ITEMS_PUP_toCloud').prop('checked', false);
	if(ITEMS_ARRAY[ITEMS_ARRAY_POS][13]=="1"){	$('#ITEMS_PUP_toCloud').prop('checked', true);}
	
	$('#ITEMS_PopUpWindow').show();
	$('#ITEMS_PUP_OkBtn').unbind("click").click(function(event){ ITEMS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMS_PopUpWindow").hide();});
}





function ITEMS_ARRAY_SaveEditedRecordToDatabase(){
	
	ITEMS_ARRAY_GetItemPricesTabsData();
	
	var myPostArrITM=[];	
	myPostArrITM[0] = ITEMS_ARRAY_ID;
	myPostArrITM[1] = validatefix( $('#ITEMS_PUP_name').val() );
	myPostArrITM[2] = validatefix( $('#ITEMS_PUP_name2').val() );
	myPostArrITM[3] =  $('#ITEMS_PUP_itemCats').val() ;
	myPostArrITM[4] =  $('#ITEMS_PUP_itemSrvPr').val() ;
	myPostArrITM[5] = validatefixNum( $('#ITEMS_PUP_reppr').val() );
	myPostArrITM[6] = validatefix( $('#ITEMS_PUP_erpcode').val() );
	myPostArrITM[7] = validatefix( $('#ITEMS_PUP_Knotes').val() );
	myPostArrITM[8] =  $('#ITEMS_PUP_itemCatColorBtn').val();

	myPostArrITM[9] = '0';
	if($('#ITEMS_PUP_toCloud').prop("checked")){myPostArrITM[9] = '1';}
	
	myPostArrITM[10] =  $('#ITEMS_PUP_MyDataCat').val();
	myPostArrITM[11] =  $('#ITEMS_PUP_MM').val();
	myPostArrITM[12] =  $('#ITEMS_PUP_EcrDep').val();
	
	myPostArrITM[13]  = 'NOTUSED';
	myPostArrITM[14]  = 'NOTUSED';

	myPostArrITM[15]  = []; // ItemPrices
	myPostArrITM[16]  = []; // Item Printers
	myPostArrITM[17]  = [];
	myPostArrITM[18]   = []; // Remarks
	myPostArrITM[19]  = []; // QRCODE 
	
	
	ITEMS_Itemprices_UpdateTabsData();
	myPostArrITM[15] = ITEMS_ARRAY[ITEMS_ARRAY_POS][26];
	
	myPostArrITM[16] = ITEMS_ARRAY_GetItemPrintersTabsData();
	
	myPostArrITM[17] = ITEMS_REMARKPRCES_GetTabsData(); // Remark Prices 
	myPostArrITM[18] = ITEMS_ARRAY_GetItemRemarksTabsData(); // Remarks 
	myPostArrITM[19][0] = 'NONE';
	
	
	//alert(print_r(myPostArrITM[17]));
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_20",jDataArr:myPostArrITM},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMS_ARRAY_DeleteBtn(){
	$('#ITEMS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#ITEMS_PUP_name').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	$('#ITEMS_PUP_name2').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][2]);
	$('#ITEMS_PUP_reppr').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][3]);
	$('#ITEMS_PUP_erpcode').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][7]);
	$('#ITEMS_PUP_Knotes').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][6]);
	//$('#ITEMS_PUP_cashdep').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][28]);
	ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][27]);
	
	ITEMS_GROUPS_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][20]);
	
	
	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][8]);
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][10]);
	ITEMS_COLORS_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][5]);
	
	ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][14]);
	ITEMS_MM_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][16]);
	
	
	$('#ITEMS_PUP_toCloud').prop('checked', false);
	if(ITEMS_ARRAY[ITEMS_ARRAY_POS][13]=="1"){	$('#ITEMS_PUP_toCloud').prop('checked', true);}
	
	
	$('#ITEMS_PopUpWindow').show();
	$('#ITEMS_PUP_OkBtn').unbind("click").click(function(event){ ITEMS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMS_PopUpWindow").hide();});
}


function ITEMS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr=[];	
	myPostArr[0] =ITEMS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMS_PUP_name2').val() );
	myPostArr[3] =  $('#ITEMS_PUP_itemCats').val() ;
	myPostArr[4] =  $('#ITEMS_PUP_itemSrvPr').val() ;
	myPostArr[5] = validatefixNum( $('#ITEMS_PUP_reppr').val() );
	myPostArr[6] = validatefix( $('#ITEMS_PUP_erpcode').val() );
	myPostArr[7] = validatefix( $('#ITEMS_PUP_Knotes').val() );
	myPostArr[8] =  $('#ITEMS_PUP_itemCatColorBtn').val();

	myPostArr[9] = '0';
	if($('#ITEMS_PUP_toCloud').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] =  $('#ITEMS_PUP_MyDataCat').val();
	myPostArr[11] =  $('#ITEMS_PUP_MM').val();
	myPostArr[12] =  $('#ITEMS_PUP_EcrDep').val();
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMS_ARRAY_CarbonCopyBtn(){
	$('#ITEMS_PUP_TopTitle').html('Carbon Copy');

	$('#ITEMS_PUP_name').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	$('#ITEMS_PUP_name2').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][2]);
	if(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]==ITEMS_ARRAY[ITEMS_ARRAY_POS][2]){ $('#ITEMS_PUP_name2').val('');  }
	$('#ITEMS_PUP_reppr').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][3]);
	$('#ITEMS_PUP_erpcode').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][7]);
	$('#ITEMS_PUP_Knotes').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][6]);
	//$('#ITEMS_PUP_cashdep').val(ITEMS_ARRAY[ITEMS_ARRAY_POS][28]);
	ITEMS_ECRDEPS_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][27]);
	ITEMS_GROUPS_ARRAY_BuildSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][20]);
	
	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][8]);
	
	
	
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][10]);
	ITEMS_COLORS_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][5]);
	
	ITEMS_MYDATA_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][14]);
	ITEMS_MM_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][16]);
	$('#ITEMS_PUP_toCloud').prop('checked', false);
	if(ITEMS_ARRAY[ITEMS_ARRAY_POS][13]=="1"){	$('#ITEMS_PUP_toCloud').prop('checked', true);}


	
	
	/*
	ITEMS_CATS_ARRAY2_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][8]);
	ITEMS_SRVORDER_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][11]);
	ITEMS_COLORS_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][5]);
	*/

	$('#ITEMS_PopUpWindow').show();
	$('#ITEMS_PUP_OkBtn').unbind("click").click(function(event){ ITEMS_ARRAY_CarbonCopyRecordToDatabase();  $("#ITEMS_PopUpWindow").hide();});
}






function ITEMS_ARRAY_CarbonCopyRecordToDatabase(){
	var myPostArr=[];	
	myPostArr[0] =ITEMS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMS_PUP_name2').val() );
	myPostArr[3] =  $('#ITEMS_PUP_itemCats').val() ;
	myPostArr[4] =  $('#ITEMS_PUP_itemSrvPr').val() ;
	myPostArr[5] = validatefixNum( $('#ITEMS_PUP_reppr').val() );
	myPostArr[6] = validatefix( $('#ITEMS_PUP_erpcode').val() );
	myPostArr[7] = validatefix( $('#ITEMS_PUP_Knotes').val() );
	myPostArr[8] =  $('#ITEMS_PUP_itemCatColorBtn').val();
	myPostArr[9] = '0';
	if($('#ITEMS_PUP_toCloud').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] =  $('#ITEMS_PUP_MyDataCat').val();
	myPostArr[11] =  $('#ITEMS_PUP_MM').val();
	myPostArr[12] =  $('#ITEMS_PUP_EcrDep').val();
	myPostArr[13] =  ITEMS_ARRAY_ID;
	
	myPostArr[14]  = 'NOTUSED';

	myPostArr[15]  = []; // ItemPrices
	myPostArr[16]  = []; // Item Printers
	myPostArr[17]  = [];
	myPostArr[18]   = []; // Remarks
	myPostArr[19]  = []; // QRCODE 
	
	
	myPostArr[15] = ITEMS_ARRAY[ITEMS_ARRAY_POS][26];
	myPostArr[16] = ITEMS_ARRAY_GetItemPrintersTabsData();
	
	myPostArr[17] = ITEMS_REMARKPRCES_GetTabsData(); // Remark Prices 
	myPostArr[18] = ITEMS_ARRAY_GetItemRemarksTabsData(); // Remarks 
	myPostArr[19] [0]= 'NONE';
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_40",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}








function  ITEMS_ARRAY_PauseBtn_ToDataBase(){
	var myPostArr=[];	
	myPostArr[0] =ITEMS_ARRAY_ID;
	myPostArr[1] = 'PAUSE';
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_50",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}



function  ITEMS_ARRAY_PlayBtn_ToDataBase(){
	var myPostArr=[];	
	myPostArr[0] =ITEMS_ARRAY_ID;
	myPostArr[1] = 'PAUSE';
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"204_60",jDataArr:myPostArr},
        success:function(data){
        	ITEMS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}










//#################################################################################################
//#################################################################################################
//#################################################################################################


function ITEMS_ARRAY_GetItemPricesTabsData(){
	//var ITEMS_ARR_TabITemPricesData = [];
	 for(var p=0; p<ITEMS_ARRAY[ITEMS_ARRAY_POS][26].length; p++){
		 //ItemPrice
		 var currItemPriceJQdiv = '#ITEMS_PUP_Tab02PricesPriceVal_'+p;
		 var UrerPrice = validatefixNum( $(currItemPriceJQdiv).val() );     //price
		 ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][5] = UrerPrice;
		 
		 var currItemVatJQdiv = '#ITEMS_PUP_Tab02PricesVatSelect_'+p;
		 var UserVatId =  $(currItemVatJQdiv).val();                    //fk_vat
		 ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][3] = UserVatId;
	 }
}
























//-------------------------------------------------------------------------------------------------


function ITEMS_PRINTERS_ARRAY_getJSON(inItemId){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = inItemId;
	
	ITEMS_PRINTERS_ARRAY =[];
	//alert('Yo! ITEMS_PRINTERS_ARRAY_getJSON  '); 
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"204_40",jDataArr:myPostArr},
      success:function(data){
      	ITEMS_PRINTERS_ARRAY =[];
      	ITEMS_PRINTERS_ARRAY = data;
      //	ITEMS_PRINTERS_ARRAY_BuildSELECT('-1');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}






function ITEMS_ARRAY_GetItemPrintersTabsData(){
	var myPostArr= [];	
	
	$('#ITEMS_PUP_Tab03Printers_Body  .PopUpWndItemBlock').each(function () {
			var currIndex=$( this ).index();
			//alert('currIndex:' + currIndex);
			var currRecord=[];
			currRecord[0]= ITEMS_PRINTERS_ARRAY[currIndex][0];        //conId    
			currRecord[1]= ITEMS_PRINTERS_ARRAY[currIndex][1];        // PrinterId
			currRecord[2]= '0';        // isSelected
			var currIndexSTR = currIndex.toString();
			var currJQDiv = '#ITEMS_PUP_Tab03Printers'+currIndexSTR;
			if(  $(currJQDiv).hasClass("PopUpWndItemBlockSELECTED") ){
				currRecord[2]= '1';  
			}
			myPostArr.push(currRecord); 
	  });
	return myPostArr;
}







//SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 ORDER BY id;



/*
function ITEMS_PRINTERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMS_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_PRINTERS_ARRAY[i][0]+'">'+ITEMS_PRINTERS_ARRAY[i][1]+'</option>';
		if(ITEMS_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_PRINTERS_ARRAY[i][0]+'" SELECTED>'+ITEMS_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_itemcatsBox').innerHTML = myHtml;	
	
}
*/




function ITEMS_REMARKS_ARRAY_getJSON(inItemId){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = inItemId;
	myPostArr[2] = $('#ITEMS_PUP_TAB04_RemCats').val();
	
	//alert('Yo! ITEMS_REMARKS_ARRAY_getJSON  '); 

	 
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"204_45",jDataArr:myPostArr},
    success:function(data){
    	ITEMS_REMARKS_ARRAY =[];
    	ITEMS_REMARKS_ARRAY = data;
    	//alert('Yo! ITEMS_REMARKS_ARRAY_getJSON  SUCCESS'); 
    	//ITEMS_REMARKS_ARRAY_BuildSELECT('-1');
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});
}



function ITEMS_ARRAY_GetItemRemarksTabsData(){
	var myPostArr= [];	
	
	$('#ITEMS_PUP_Tab04Remarks_Body  .PopUpWndItemBlockSmall').each(function () {
			var currIndex=$( this ).index();
			var currRecord=[];
			currRecord[0]= ITEMS_REMARKS_ARRAY[currIndex][0];        //conId    
			currRecord[1]= ITEMS_REMARKS_ARRAY[currIndex][1];        // RemId
			currRecord[2]= $('#ITEMS_PUP_TAB04_RemCats').val();        // RemCatId
			currRecord[3]= '0';        // isSelected
			var currIndexSTR = currIndex.toString();
			var currJQDiv = '#ITEMS_PUP_Tab04Remarks'+currIndexSTR;
			if(  $(currJQDiv).hasClass("PopUpWndItemBlockSmallSELECTED") ){
				currRecord[3]= '1';  
			}
			myPostArr.push(currRecord); 
	  });
	return myPostArr;
}






//SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 ORDER BY id;



/*
function ITEMS_REMARKS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMS_REMARKS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMS_REMARKS_ARRAY[i][0]+'">'+ITEMS_REMARKS_ARRAY[i][1]+'</option>';
		if(ITEMS_REMARKS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMS_REMARKS_ARRAY[i][0]+'" SELECTED>'+ITEMS_REMARKS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMS_itemcatsBox').innerHTML = myHtml;	
	
}
*/



function ITEMS_REMARKPRCES_ARRAY_getJSON(inItemId){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = inItemId;
	myPostArr[2] = $('#ITEMS_PUP_TAB05_RemCats').val();
	myPostArr[3] = $('#ITEMS_PUP_TAB05_RemPrlists').val();

	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"204_55",jDataArr:myPostArr},
    success:function(data){
    	ITEMS_REMARKPRCES_ARRAY =[];
    	ITEMS_REMARKPRCES_ARRAY = data;
    	//alert('Yo! ITEMS_REMARKPRCES_ARRAY_getJSON  SUCCESS'); 
    	//ITEMS_REMARKPRCES_ARRAY_BuildSELECT('-1');
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});
}





function ITEMS_REMARKPRCES_GetTabsData(){
	
	var myPostArr05=[]; 
	
	$('#ITEMS_PUP_Tab05RemarkPrices_Body  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index()-1;
		//  alert('currIndex:' + currIndex);
		var currRecord=[];
		currRecord[0]= ITEMS_REMARKPRCES_ARRAY[currIndex][0];        //remprices Id
		currRecord[1]= ITEMS_REMARKPRCES_ARRAY[currIndex][1];        // RemId
		currRecord[2]=$('#ITEMS_PUP_TAB05_RemCats').val();   //RemCatId
		currRecord[3]=$('#ITEMS_PUP_TAB05_RemPrlists').val();   //PrListId
		
		var jqPrMultDivId = '#ITEMS_PUP_Tab05RemarkPrices_PrMult_'+currIndex+'';
		currRecord[4]= validatefixNum($(jqPrMultDivId).val());                    //priceMult
		
		var jqPriceInputId = '#ITEMS_PUP_Tab05RemarkPrices_Price_'+currIndex+'';
		currRecord[5]= validatefixNum( $(jqPriceInputId).val() ); //price
		currRecord[6] = 'END_'+currIndex;
		
		myPostArr05.push(currRecord);
		
         //alert('currIndex:' + currIndex  +'    mult:'+ currRecord[4] +'      price: '+  currRecord[5]   );
	});
	
	
	//alert(print_r(myPostArr05));
	
	
	return myPostArr05;
}












function ITEMS_Itemprices_UpdateTabsData(){
	
	
	$('#ITEMS_PUP_Tab02Prices_Body  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index()-1;
		
		
		var jqItemPrice = '#ITEMS_PUP_Tab02PricesPriceVal_'+currIndex+'';
		var jqItemVatId = '#ITEMS_PUP_Tab02PricesVatSelect_'+currIndex+'';
		var jqItemTamDepId = '#ITEMS_PUP_Tab02PricesTamDepsSelect_'+currIndex+'';
		
		ITEMS_ARRAY[ITEMS_ARRAY_POS][26][currIndex][3] = validatefix( $(jqItemVatId).val() ); //vat
		ITEMS_ARRAY[ITEMS_ARRAY_POS][26][currIndex][5] = validatefixNum( $(jqItemPrice).val() ); //price
		ITEMS_ARRAY[ITEMS_ARRAY_POS][26][currIndex][6] = validatefix( $(jqItemTamDepId).val() ); //tamdep
		
	
	});
	//alert(print_r(myPostArr26));

}










/*
function ITEMS_ARRAY_GetItemRemarkPricesTabsData(){
	$('#ITEMS_PUP_Tab05RemarkPrices_Body  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		var currRecord=[];
		currRecord[0]= ITEMS_REMARKPRCES_ARRAY[currIndex][0];        //remarkprices   id 
		currRecord[1]= ITEMS_REMARKPRCES_ARRAY[currIndex][1];        // remarkd
		currRecord[2]= ITEMS_REMARKPRCES_ARRAY[currIndex][2];       //itemId  
		currRecord[3]=  ITEMS_REMARKPRCES_ARRAY[currIndex][2];     //remcatId   
		currRecord[4]= ITEMS_REMARKPRCES_ARRAY[currIndex][6];       //pricelist id   
		currRecord[5]=  ITEMS_REMARKPRCES_ARRAY[currIndex][2];  
		currRecord[5]=  ITEMS_REMARKPRCES_ARRAY[currIndex][2];  
		
		currRecord[2]=  $('#ITEMPRICES_pricelists').val();    //fk_pricelists
		  var jqPriceInputId = '#ITEMPRICES_PriceInput'+currIndex+'';
		currRecord[3]= validatefixNum( $(jqPriceInputId).val() ); //price
		  var jqVatSelectId = '#ITEMPRICES_VatVal_'+currIndex+'';
		currRecord[4]= $(jqVatSelectId).val();                    //fk_vat
		myPostArr.push(currRecord); 
		
		
		//if( ITEMS_REMARKPRCES_ARRAY[currIndex][1]=='812'){alert('812 is on thew list!');}
	});
	
	
	
}

*/








function ITEMS_QRCODE_ARRAY_getJSON(inItemId){
		var myPostArr=[];	
		myPostArr[0] = '-1';
		myPostArr[1] = inItemId;
		myPostArr[2] = $('#ITEMS_PUP_Tab06QrCodeLang').val();
	
		return  $.ajax({
	    type:'POST',
	    url:'jresponder.php',
	    dataType: "json",
	    data:{param:"204_65",jDataArr:myPostArr},
	    success:function(data){
	    	ITEMS_QRCODE_ARRAY =[];
	    	ITEMS_QRCODE_ARRAY = data;
	    	//alert('Yo! ITEMS_QRCODE_ARRAY_getJSON  SUCCESS'); 
	    	//ITEMS_QRCODE_ARRAY_BuildSELECT('-1');
	    },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	});
}





//----------------------------------------------------------------------------------------------------------------------------

function  ITEMS_ARRAY_PopUpWndTabsAjaxDataAndFunctionality(InTask){
	var inItemId = '1';
	if(ITEMS_ARRAY.length>0){
		 inItemId = ITEMS_ARRAY[ITEMS_ARRAY_POS][0];
	}
	$.when(ITEMS_PRINTERS_ARRAY_getJSON(inItemId)).done(function(){
		  $.when(ITEMS_REMARKS_ARRAY_getJSON(inItemId)).done(function(){
			  $.when(ITEMS_REMARKPRCES_ARRAY_getJSON(inItemId)).done(function(){
				  $.when(ITEMS_QRCODE_ARRAY_getJSON(inItemId)).done(function(){
					  ITEMS_ARRAY_PopUpWndTabsFunctionality();
				   }); 
			   }); 
		   }); 
	   }); 
	
}




function  ITEMS_ARRAY_PopUpWndTabsFunctionality_NoTabs(){
	$('#ITEMS_PopUpWindow .PopUpWndContents').hide();
	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
	$('#ITEMS_PUP_TabBtnItem').addClass( "PopUpWndTabSelected" );
    $("#ITEMS_PUP_Tab01Item").show();
}





function  ITEMS_ARRAY_PopUpWndTabsFunctionality(){
	$('#ITEMS_PopUpWindow .PopUpWndContents').hide();
	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
	
	ITEMS_ARRAY_PopUpWndTabs_BuildPricesTab();   
	ITEMS_ARRAY_PopUpWndTabs_BuildprintersTab();   
	ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab();   
	ITEMS_ARRAY_PopUpWndTabs_BuildRemarkPricesTab();   
	ITEMS_ARRAY_PopUpWndTabs_BuildQRCodeTab();   
	
	$('#ITEMS_PUP_TabBtnItem').addClass( "PopUpWndTabSelected" );
    $("#ITEMS_PUP_Tab01Item").show();
	 
    $('#ITEMS_PUP_TabBtnItem').unbind("click").click(function(event){  
    		$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();    
    		$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    		$('#ITEMS_PUP_TabBtnItem').addClass( "PopUpWndTabSelected" );
    		$("#ITEMS_PUP_Tab01Item").show();
    		});
    
    $('#ITEMS_PUP_TabBtnPrices').unbind("click").click(function(event){ 
    	$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();  
    	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    	$('#ITEMS_PUP_TabBtnPrices').addClass( "PopUpWndTabSelected" );
    	ITEMS_ARRAY_PopUpWndTabs_BuildPricesTab();   
    	$("#ITEMS_PUP_Tab02Prices").show();
    	});

    
    $('#ITEMS_PUP_TabBtnPrinters').unbind("click").click(function(event){ 
    	$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();  
    	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    	$('#ITEMS_PUP_TabBtnPrinters').addClass( "PopUpWndTabSelected" );
    	ITEMS_ARRAY_PopUpWndTabs_BuildprintersTab();   
    	$("#ITEMS_PUP_Tab03Printers").show();
    	});


    $('#ITEMS_PUP_TabBtnRemarks').unbind("click").click(function(event){ 
    	$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();  
    	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    	$('#ITEMS_PUP_TabBtnRemarks').addClass( "PopUpWndTabSelected" );
    	ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab();   
    	$("#ITEMS_PUP_Tab04Remarks").show();
    	});

    
    $('#ITEMS_PUP_TabBtnRemarkPrices').unbind("click").click(function(event){ 
    	$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();  
    	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    	$('#ITEMS_PUP_TabBtnRemarkPrices').addClass( "PopUpWndTabSelected" );
    	ITEMS_ARRAY_PopUpWndTabs_BuildRemarkPricesTab();   
    	$("#ITEMS_PUP_Tab05RemarkPrices").show();
    	});

    $('#ITEMS_PUP_TabBtnQR').unbind("click").click(function(event){ 
    	$('#ITEMS_PopUpWindow  .PopUpWndContents').hide();  
    	$('#ITEMS_PopUpWindow  .PopUpWndTabsArea .PopUpWndTab').removeClass("PopUpWndTabSelected");
    	$('#ITEMS_PUP_TabBtnQR').addClass( "PopUpWndTabSelected" );
    	 ITEMS_ARRAY_PopUpWndTabs_BuildQRCodeTab();
    	$("#ITEMS_PUP_Tab06QrCode").show();
    	});

    
    
    //$('#ITEMS_PUP_TabBtnItem').unbind("click").click(function(event){  $('#ITEMS_PopUpWindow.PopUpWndContents').hide();     $("#ITEMS_PUP_Tab01Item").show();});
  //  $('#ITEMS_PUP_TabBtnItem').unbind("click").click(function(event){  $('#ITEMS_PopUpWindow.PopUpWndContents').hide();     $("#ITEMS_PUP_Tab01Item").show();});
     //$('#ITEMS_PUP_TabBtnItem').unbind("click").click(function(event){  $('#ITEMS_PopUpWindow.PopUpWndContents').hide();     $("#ITEMS_PUP_Tab01Item").show();});

}



//ITEMS_ARRAY_POS             ITEMS_ARRAY[ITEMS_ARRAY_POS][20]

function  ITEMS_ARRAY_PopUpWndTabs_BuildPricesTab(){
	  $('#ITEMS_PUP_Tab02Prices_Title').html(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	   var DivTabHtml = '';
	   DivTabHtml += '<div class="GridDivData" id="ITEMS_GridDivTabPricesData" style="top:0px;bottom:50px;">';  
	   DivTabHtml +='<div class="GridDivTable" >';
	   DivTabHtml	  +='<div class="GridDivTabletr">';
	   DivTabHtml +='<div class="GGridDivTableth" >Pricelist</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >Τιμή</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >Τμήμα Τ.</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >ΦΠΑ</div>'; 
	   DivTabHtml += '</div>';
	   
	   
	   for(var p=0; p<ITEMS_ARRAY[ITEMS_ARRAY_POS][26].length; p++){
		   DivTabHtml +='<div class="GridDivTabletr  GridDivTabletrData">';
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][4]).toString()).substr(0, 30) +'</div>';
		   
		 
		//    Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat((ITEMPRICES_ARRAY[n][5]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
		 //   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][5]).toString()).substr(0, 30) +'</div>';
		   
		   ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][5]= ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][5].replace(/,/g, '.') 
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center; max-width:100px;" >';
		   DivTabHtml +='<input type="number" class="GridDivTableInput"  id="ITEMS_PUP_Tab02PricesPriceVal_'+p+'"      value="'+ parseFloat((ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][5]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
		   DivTabHtml += '</div>';  //td
		   
		   
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center; " >';
		   var currSelectDepsName = 'ITEMS_PUP_Tab02PricesTamDepsSelect_'+p+'';
		   DivTabHtml += ITEMS_ECRDEPS_ARRAY_BuildTabPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][6] , currSelectDepsName);  
		   DivTabHtml +=  '</div>';  //SelectBox
		   
		   
		   
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center; " >';
		   var currSelectName = 'ITEMS_PUP_Tab02PricesVatSelect_'+p+'';
		   DivTabHtml += ITEMS_VAT_ARRAY_BuildPOPUPSELECT(ITEMS_ARRAY[ITEMS_ARRAY_POS][26][p][3] , currSelectName);  
		   DivTabHtml +=  '</div>';  //SelectBox
		   
		   
		   
		   
		   
		   
		   DivTabHtml += '</div>';  //tr
	   }
	   DivTabHtml += '</div>';  //table
	   DivTabHtml += '</div>';  //end GridDivData
	   
	   document.getElementById('ITEMS_PUP_Tab02Prices_Body').innerHTML = DivTabHtml;
	   
	   
	   
	
}




function ITEMS_ARRAY_PopUpWndTabs_BuildprintersTab(){
	  $('#ITEMS_PUP_Tab03Printers_Title').html(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	  var DivTabHtml = '';
	  for(var p=0; p<ITEMS_PRINTERS_ARRAY.length; p++){
		  
		  
		  //		  DivTabHtml += '<div class="PopUpWndItemBlock"  id="ITEMS_PUP_Tab03Printers'+n+'"   onClick="POSNEW_ITEMS_ARRAY_SetSelectedGridPos('+n+');"  style="background-color:'+POSNEW_ITEMS_ARRAY[n][2]+'">';
		  if(ITEMS_PRINTERS_ARRAY[p][4]=='0'){
			  DivTabHtml += '<div class="PopUpWndItemBlock"  id="ITEMS_PUP_Tab03Printers'+p+'"   onClick="ITEMS_PUP_Tab03Printers_SetSelectedGridPos('+p+');"   >';
		  }else{
			  DivTabHtml += '<div class="PopUpWndItemBlock PopUpWndItemBlockSELECTED"  id="ITEMS_PUP_Tab03Printers'+p+'"   onClick="ITEMS_PUP_Tab03Printers_SetSelectedGridPos('+p+');"   >';
		  }
		  
		  DivTabHtml += '<a>'+ITEMS_PRINTERS_ARRAY[p][2]+'</a>';
		  DivTabHtml += '</div>';  //table
	  }
	  document.getElementById('ITEMS_PUP_Tab03Printers_Body').innerHTML = DivTabHtml;
	  
	  
		$('#ITEMS_PUP_TAB03_SelectAll').unbind("click").click(function(event) {
			   for(var p=0; p<ITEMS_PRINTERS_ARRAY.length; p++){
				   inValStr = p.toString();
				   var ITEMS_PUP_Tab03Printers_JQGridLine = '#ITEMS_PUP_Tab03Printers_Body  .PopUpWndItemBlock:eq('+ inValStr +')'; 
				   $(ITEMS_PUP_Tab03Printers_JQGridLine).addClass("PopUpWndItemBlockSELECTED");
			   }
			});
		
		$('#ITEMS_PUP_TAB03_SelectNone').unbind("click").click(function(event) {
			   for(var p=0; p<ITEMS_PRINTERS_ARRAY.length; p++){
				   inValStr = p.toString();
				   var ITEMS_PUP_Tab03Printers_JQGridLine = '#ITEMS_PUP_Tab03Printers_Body  .PopUpWndItemBlock:eq('+ inValStr +')'; 
				   $(ITEMS_PUP_Tab03Printers_JQGridLine).removeClass("PopUpWndItemBlockSELECTED");
			   }
			});
		
	
	  
	  /*
	   for(var p=0; p<ITEMS_PRINTERS_ARRAY.length; p++){
		   if(ITEMS_PRINTERS_ARRAY[p][4]=='1'){
		   inValStr = p.toString();
		   var ITEMS_PUP_Tab03Printers_JQGridLine = '#ITEMS_PUP_Tab03Printers_Body  .PopUpWndItemBlock:eq('+ inValStr +')'; 
		   $(ITEMS_PUP_Tab03Printers_JQGridLine).addClass("PopUpWndItemBlockSELECTED");
		   }
		   
	   }
	   */
	  
}



function ITEMS_PUP_Tab03Printers_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	var ITEMS_PUP_Tab03Printers_JQGridLine = '#ITEMS_PUP_Tab03Printers_Body  .PopUpWndItemBlock:eq('+ inValStr +')'; 
	
	if(  $(ITEMS_PUP_Tab03Printers_JQGridLine).hasClass("PopUpWndItemBlockSELECTED") ){
	      $(ITEMS_PUP_Tab03Printers_JQGridLine).removeClass("PopUpWndItemBlockSELECTED");
	}else{
		 $(ITEMS_PUP_Tab03Printers_JQGridLine).addClass("PopUpWndItemBlockSELECTED");
	}
}
















function ITEMS_ARRAY_PopUpWndTabs_BuildRemarksTab(){
	  $('#ITEMS_PUP_Tab04Remarks_Title').html(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	  
	  var DivTabHtml = '';
	  for(var p=0; p<ITEMS_REMARKS_ARRAY.length; p++){
		  
		  if(ITEMS_REMARKS_ARRAY[p][8]=='0'){
			  DivTabHtml += '<div class="PopUpWndItemBlockSmall"  id="ITEMS_PUP_Tab04Remarks'+p+'"   onClick="ITEMS_PUP_Tab04Remarks_SetSelectedGridPos('+p+');"   >';
		  }else{
			  DivTabHtml += '<div class="PopUpWndItemBlockSmall PopUpWndItemBlockSmallSELECTED"  id="ITEMS_PUP_Tab04Remarks'+p+'"   onClick="ITEMS_PUP_Tab04Remarks_SetSelectedGridPos('+p+');"   >';
		  }
		 //var currRemName =   '['  +  ( ITEMS_REMARKS_ARRAY[p][6]).substring(0, 8) +']-' + ITEMS_REMARKS_ARRAY[p][3]
		 DivTabHtml += '<a style="font-size:9px;" >['+ ( ITEMS_REMARKS_ARRAY[p][6]).substring(0,10)+']</a></br>' + '<a>'+ ITEMS_REMARKS_ARRAY[p][3]+'</a>';
		  //DivTabHtml +=  '<a>'+ ITEMS_REMARKS_ARRAY[p][3]+'</a>';
		  DivTabHtml += '</div>';  
	  }
	  document.getElementById('ITEMS_PUP_Tab04Remarks_Body').innerHTML = DivTabHtml;
	  
	  
		$('#ITEMS_PUP_TAB04_SelectAll').unbind("click").click(function(event) {
			   for(var p=0; p<ITEMS_REMARKS_ARRAY.length; p++){
				   inValStr = p.toString();
				   var ITEMS_PUP_Tab04Remarks_JQGridLine = '#ITEMS_PUP_Tab04Remarks_Body  .PopUpWndItemBlockSmall:eq('+ inValStr +')'; 
				   $(ITEMS_PUP_Tab04Remarks_JQGridLine).addClass("PopUpWndItemBlockSmallSELECTED");
			   }
			});
		
		$('#ITEMS_PUP_TAB04_SelectNone').unbind("click").click(function(event) {
			   for(var p=0; p<ITEMS_REMARKS_ARRAY.length; p++){
				   inValStr = p.toString();
				   var ITEMS_PUP_Tab04Remarks_JQGridLine = '#ITEMS_PUP_Tab04Remarks_Body  .PopUpWndItemBlockSmall:eq('+ inValStr +')'; 
				   $(ITEMS_PUP_Tab04Remarks_JQGridLine).removeClass("PopUpWndItemBlockSmallSELECTED");
			   }
			});
		
	
}




function ITEMS_PUP_Tab04Remarks_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	var ITEMS_PUP_Tab04Remarks_JQGridLine = '#ITEMS_PUP_Tab04Remarks_Body  .PopUpWndItemBlockSmall:eq('+ inValStr +')'; 
	
	if(  $(ITEMS_PUP_Tab04Remarks_JQGridLine).hasClass("PopUpWndItemBlockSmallSELECTED") ){
	      $(ITEMS_PUP_Tab04Remarks_JQGridLine).removeClass("PopUpWndItemBlockSmallSELECTED");
	}else{
		 $(ITEMS_PUP_Tab04Remarks_JQGridLine).addClass("PopUpWndItemBlockSmallSELECTED");
	}
}








function  ITEMS_ARRAY_PopUpWndTabs_BuildRemarkPricesTab(){
	  $('#ITEMS_PUP_Tab02Prices_Title').html(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	   var DivTabHtml = '';
	   DivTabHtml += '<div class="GridDivData" id="ITEMS_GridDivTabPricesData" style="top:0px;bottom:50px;">';  
	   DivTabHtml +='<div class="GridDivTable" >';
	   DivTabHtml	  +='<div class="GridDivTabletr">';
	   DivTabHtml +='<div class="GGridDivTableth" >Remark</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >Categ</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >PriceMult</div>'; 
	   DivTabHtml +='<div class="GGridDivTableth" >Τιμή</div>'; 
	   
	   DivTabHtml += '</div>';
	   
	   
	   for(var p=0; p<ITEMS_REMARKPRCES_ARRAY.length; p++){
		   DivTabHtml +='<div class="GridDivTabletr  GridDivTabletrData">';
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_REMARKPRCES_ARRAY[p][3]).toString()).substr(0, 30) +'</div>';
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center;" >['+ ((ITEMS_REMARKPRCES_ARRAY[p][5]).toString()).substr(0, 10) +']</div>';
		 
		//    Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat((ITEMPRICES_ARRAY[n][5]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
		 //   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMS_REMARKPRCES_ARRAY[p][5]).toString()).substr(0, 30) +'</div>';

		   ITEMS_REMARKPRCES_ARRAY[p][7]= ITEMS_REMARKPRCES_ARRAY[p][7].replace(/,/g, '.') 
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center; max-width:100px;" >';
		   DivTabHtml +='<input type="number" class="GridDivTableInput"   id="ITEMS_PUP_Tab05RemarkPrices_PrMult_'+p+'"     value="'+ parseFloat((ITEMS_REMARKPRCES_ARRAY[p][7]).toString()).toFixed(2)+'"  min="0" max="50"></input>';
		   DivTabHtml += '</div>';  //td
		   
		   ITEMS_REMARKPRCES_ARRAY[p][8]= ITEMS_REMARKPRCES_ARRAY[p][8].replace(/,/g, '.') 
		   DivTabHtml +='<div class="GridDivTabletd"  style="text-align:center; max-width:100px;" >';
		   DivTabHtml +='<input type="number" class="GridDivTableInput"    id="ITEMS_PUP_Tab05RemarkPrices_Price_'+p+'"    value="'+ parseFloat((ITEMS_REMARKPRCES_ARRAY[p][8]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
		   DivTabHtml += '</div>';  //td
   
		   DivTabHtml += '</div>';  //tr
	   }
	   DivTabHtml += '</div>';  //table
	   DivTabHtml += '</div>';  //end GridDivData
	   
	   document.getElementById('ITEMS_PUP_Tab05RemarkPrices_Body').innerHTML = DivTabHtml;
	   
	
}








function ITEMS_ARRAY_PopUpWndTabs_BuildQRCodeTab(){
	  $('#ITEMS_PUP_Tab06QrCode_Title').html(ITEMS_ARRAY[ITEMS_ARRAY_POS][1]);
	  
	  $('#ITEMS_PUP_Tab06QrCodeName').val(ITEMS_QRCODE_ARRAY[3]);
	  $('#ITEMS_PUP_Tab06QrCodeDetails').val(ITEMS_QRCODE_ARRAY[4]);
	  
		$('#ITEMS_PUP_Tab06QrCodeQrCodeON').prop('checked', false);
		if(ITEMS_QRCODE_ARRAY[5]=="1"){	$('#ITEMS_PUP_Tab06QrCodeQrCodeON').prop('checked', true);}
	  
}












