//Copyright Droggitis IT Systems
var SLSMYDATA_ARRAY = [];
var SLSMYDATA_ARRAY_POS ='-1';

var SLSMYDATA_CLICKTIME = new Date().getTime();


var SLSMYDATA_UPLOAD_ARRAY = [];
var SLSMYDATA_UPLOAD_FORMATEDARRAY = [];


var SLSMYDATA_UPLOAD_PARIDS_ARRAY = [];


var SLSMYDATA_PARTYPES_ARRAY = [];
var SLSMYDATA_Series_ARRAY = [];
var SLSMYDATA_PARGROUPS_ARRAY = [];
var SLSMYDATA_TABLES_ARRAY = [];


var SLSMYDATA_CurrHumanDate = '2022-01-01';
var SLSMYDATA_CurrHumanEndOfYear = '2022-01-01';



$(document).ready(function(){
	
	
	
	$('#SLSMYDATA_BtnRefresh').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		   SLSMYDATA_ARRAY_getJSON();
		});

	
	$('#SLSMYDATA_BtnUploadData').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SLSMYDATA_BtnUploadMydata();
		});
	
	
	$('#SLSMYDATA_BtnDelete').unbind("click").click(function(event) {
		//SLSMYDATA_ARRAY_ViewRecordDetailsBtn();
			var CurrClickTimeStamp = new Date().getTime();
			if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
			if (confirm('ΠΡΟΣΟΧΗ !!!  ΑΚΥΡΩΣΗ ΕΠΙΛΕΓΜΕΝΩΝ ΠΑΡΑΣΤΑΤΙΚΩΝ ΑΠΟ ΤΟ mydata ?')) {
				SLSMYDATA_ARRAY_MyDataCANCELParastatika();
			} 
		});
	
	
	
	//SLSMYDATA_BtnRefactor
	
	$('#SLSMYDATA_BtnRefactor').unbind("click").click(function(event) {
			var CurrClickTimeStamp = new Date().getTime();
			if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
			if (confirm(' ReUpdate  mydata Fields From Database For Selected Period?  (Technicians ONLY - Pending Invoices only!)')) {
				//SLSMYDATA_ARRAY_MyDataCANCELParastatika();
				SLSMYDATA_ARRAY_MyDataRefactorPendingParastatika();
			} 
		});
	
	
	
	
	$('#SLSMYDATA_BtnViewDetails').unbind("click").click(function(event) {
		SLSMYDATA_ARRAY_ViewRecordDetailsBtn();
		 
		});
	

	
	
	$('#SLSMYDATA_BtnpRrint').unbind("click").click(function(event) {
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SLSMYDATA_BtnPrintParastatika();
		});
	
	
	

	

	$('#SLSMYDATA_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#SLSMYDATA_PopUpWindow').hide();
		});
	$('#SLSMYDATA_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#SLSMYDATA_PopUpWindow').hide();
		});	
	
	
	$('#SLSMYDATA_BtnSelectAll').unbind("click").click(function(event) {
	    $('#SLSMYDATA_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
		$('#SLSMYDATA_GridDivData  .GridDivTabletrData').addClass("GridDivTabletrSelected");
	});
	
	
	$('#SLSMYDATA_SelectNone').unbind("click").click(function(event) {
		$('#SLSMYDATA_GridDivData  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	});




	$("#SLSMYDATA_IssueDateFrom").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$("#SLSMYDATA_IssueDateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#SLSMYDATA_GoDateFrom").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	//$("#SLSMYDATA_GoDateTo").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	
	
	$('#SLSMYDATA_IssueDateFrom').change(function(event) {
		var NewTypedDate = $('#SLSMYDATA_IssueDateFrom').val();
		$('#SLSMYDATA_IssueDateTo').val(NewTypedDate);
		});


	$('#SLSMYDATA_BtnDownload').unbind("click").click(function(event) {
		SLSMYDATA_CreateCSVExportFile();
		});
	
	
	//SLSMYDATA_init();
});





function SLSMYDATA_init(){
	
	SLSMYDATA_CurrHumanDate =  getCurrentLocalHumanDate();
	SLSMYDATA_CurrHumanEndOfYear = getLocalHumanDate_EndOfYear();
	
	SLSMYDATA_CurrHumanBeginOfMonth = getLocalHumanDate_BeginOfMonth();
	
	$('#SLSMYDATA_IssueDateFrom').val(SLSMYDATA_CurrHumanDate);
	$('#SLSMYDATA_IssueDateTo').val(SLSMYDATA_CurrHumanDate);
	//$('#SLSMYDATA_GoDateFrom').val(SLSMYDATA_CurrHumanDate);
	//$('#SLSMYDATA_GoDateTo').val(SLSMYDATA_CurrHumanEndOfYear);
	
	

	 $.when(SLSMYDATA_PARTYPES_ARRAY_getJSON()).done(function(){
		  $.when(SLSMYDATA_PARGROUPS_ARRAY_getJSON()).done(function(){
			  $.when(SLSMYDATA_Series_ARRAY_getJSON()).done(function(){
				  $.when(SLSMYDATA_TABLES_ARRAY_getJSON()).done(function(){
					  SLSMYDATA_ARRAY_getJSON(); 
				   });
			   });
		   });  
	   }); 
	 
	  
}

//var SLSMYDATA_TABLES_ARRAY = [];


//*********************************************************

function SLSMYDATA_TABLES_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	
	return  $.ajax({		
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"180_40",jDataArr:myPostArr},
      success:function(data){
      SLSMYDATA_TABLES_ARRAY =[];
      SLSMYDATA_TABLES_ARRAY = data;
      SLSMYDATA_TABLES_ARRAY_BuildSELECT(-1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function SLSMYDATA_TABLES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSMYDATA_Table">';
	myHtml +='<option value="%">Τραπ. (ΟΛΑ)</option>';
	for (var i=0; i< SLSMYDATA_TABLES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSMYDATA_TABLES_ARRAY[i][0]+'">'+SLSMYDATA_TABLES_ARRAY[i][1]+'</option>';
		if(SLSMYDATA_TABLES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSMYDATA_TABLES_ARRAY[i][0]+'" SELECTED>'+SLSMYDATA_TABLES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSMYDATA_TableBox').innerHTML = myHtml;	

	//$('#SLSMYDATA_PArType').unbind("change").change(function(event) {
	$('#SLSMYDATA_Table').change(function(event) {
			  SLSMYDATA_ARRAY_getJSON(); 
	});

}





//************************************************

function SLSMYDATA_PARTYPES_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	
	return  $.ajax({		
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"180_10",jDataArr:myPostArr},
      success:function(data){
      SLSMYDATA_PARTYPES_ARRAY =[];
      SLSMYDATA_PARTYPES_ARRAY = data;
      SLSMYDATA_PARTYPES_ARRAY_BuildSELECT(-1);
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}




function SLSMYDATA_PARTYPES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSMYDATA_PArType">';
	myHtml +='<option value="%">Τύποι Παρ. (ΟΛΟΙ)</option>';
	for (var i=0; i< SLSMYDATA_PARTYPES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSMYDATA_PARTYPES_ARRAY[i][0]+'">'+SLSMYDATA_PARTYPES_ARRAY[i][1]+'</option>';
		if(SLSMYDATA_PARTYPES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSMYDATA_PARTYPES_ARRAY[i][0]+'" SELECTED>'+SLSMYDATA_PARTYPES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSMYDATA_PArTypeBox').innerHTML = myHtml;	

	//$('#SLSMYDATA_PArType').unbind("change").change(function(event) {
	$('#SLSMYDATA_PArType').change(function(event) {
		  $.when(SLSMYDATA_Series_ARRAY_getJSON()).done(function(){
			  SLSMYDATA_ARRAY_getJSON(); 
		   }); 
		});

}





//************************************************

function SLSMYDATA_PARGROUPS_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	//myPostArr[1] = validatefix( $('#SLSMYDATA_PArType').val() );
	//myPostArr[2] = validatefix( USER_ID );

	return  $.ajax({
		type:'POST',
		url:'jresponder.php',
		dataType: "json",
		data:{param:"180_20",jDataArr:myPostArr},
		success:function(data){
		SLSMYDATA_PARGROUPS_ARRAY =[];
		SLSMYDATA_PARGROUPS_ARRAY = data;
		SLSMYDATA_PARGROUPS_ARRAY_BuildSELECT(-1);
		},
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SLSMYDATA_PARGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSMYDATA_ParGroup">';
	myHtml +='<option value="%">Groups Παρ (ΟΛΑ)</option>';
	for (var i=0; i< SLSMYDATA_PARGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSMYDATA_PARGROUPS_ARRAY[i][0]+'">'+SLSMYDATA_PARGROUPS_ARRAY[i][1]+'</option>';
		if(SLSMYDATA_PARGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSMYDATA_PARGROUPS_ARRAY[i][0]+'" SELECTED>'+SLSMYDATA_PARGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSMYDATA_ParGroupBox').innerHTML = myHtml;	
	
	
	$('#SLSMYDATA_ParGroup').change(function(event) {
		  $.when(SLSMYDATA_Series_ARRAY_getJSON()).done(function(){
			  SLSMYDATA_ARRAY_getJSON(); 
		   }); 
		});
	
	
	
	
	
	
}








//************************************************

function SLSMYDATA_Series_ARRAY_getJSON(){
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SLSMYDATA_PArType').val() );
	myPostArr[2]= validatefix( $('#SLSMYDATA_ParGroup').val() );
	myPostArr[3] = validatefix( USER_ID );
	
	
	
	return  $.ajax({
		  type:'POST',
		  url:'jresponder.php',
		  dataType: "json",
		  data:{param:"180_30",jDataArr:{}},
		  success:function(data){
		  SLSMYDATA_Series_ARRAY =[];
		  SLSMYDATA_Series_ARRAY = data;
		  SLSMYDATA_Series_ARRAY_BuildSELECT(-1);
		  },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		});

}




function SLSMYDATA_Series_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SLSMYDATA_Series">';
	myHtml +='<option value="%">Σειρές Παρ (ΟΛΕΣ)</option>';
	for (var i=0; i< SLSMYDATA_Series_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SLSMYDATA_Series_ARRAY[i][0]+'">'+SLSMYDATA_Series_ARRAY[i][1]+'</option>';
		if(SLSMYDATA_Series_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SLSMYDATA_Series_ARRAY[i][0]+'" SELECTED>'+SLSMYDATA_Series_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SLSMYDATA_SeriesBox').innerHTML = myHtml;	
}




//---------------------------------------------------------------------------



function SLSMYDATA_ARRAY_getJSON(){
	
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	myPostArr[2] = validatefix( $('#SLSMYDATA_PArType').val() );
	myPostArr[3] = validatefix( $('#SLSMYDATA_ParGroup').val() );
	myPostArr[4] = validatefix( $('#SLSMYDATA_Series').val() );
	myPostArr[5] = validatefix( $('#SLSMYDATA_SearchFLT').val() );
	myPostArr[6] = convertHumanToMySqlDateTime( $('#SLSMYDATA_IssueDateFrom').val()+' 00:00:00' );
	myPostArr[7] = convertHumanToMySqlDateTime( $('#SLSMYDATA_IssueDateTo').val()+' 23:59:59' );
	myPostArr[8] = validatefix( $('#SLSMYDATA_MyDataStatus').val() );
	myPostArr[9] = validatefix( $('#SLSMYDATA_Table').val() );

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"180_00",jDataArr:myPostArr},
        success:function(data){
        	SLSMYDATA_ARRAY =[];
        	SLSMYDATA_ARRAY = data;
        	SLSMYDATA_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




/*
 * 
                      
 *     //   
 *     
 *                                          0             1                   2                             3                                                                    4                         5                                                                                               6                                                                                                7
    $sql10 = "SELECT  t1.id,  t1.dttm, t1.shortname, t1.relevant, IFNULL(relevantparids,'0') AS relparid, t1.mydataok, IFNULL(t1.mydatamark,'NONE') AS mydatamark, IFNULL(t1.mydatarelativemark,'') AS mydatarelmark,
                                                                          8 
                    IFNULL(t1.remarks,'') AS remarks ,
                                          9                               10
                    t2.id AS seiraId,  t2.`name` AS seiraName, 
                                           11                                     12 
                    t3.id AS ptypeId, t3.`name` AS ptypeName,
                                          13                                             14 
                    t4.id AS pgroupId, t4.`name` AS pgroupName,
                                         15                    16               17
                    t5.id AS custid, t1.cust_name, t1.cust_afm ,
                               18                              19  
                    t1.mydatauid , t1.mydataremarks,
                                          20 
                    '0' AS parAmmount     ,
                                  21                                 22
                     '0' AS CompAFM, '0' AS CompYpok      
                                                    23                                                                   24                                                  25                                                                            26
                       t5.ypokat AS CustYpokat, t5.countrycode AS CustCountryCode     ,   IFNULL(t1.mydatauid,'NONE') AS parastUid  ,  IFNULL(t1.mydataremarks,'NONE') AS parasMydataRemarks 
                                       27                                   28                               29
                       t6.id AS tblId, t6.`name` AS tblName  ,  '' AS errorHistory 
                       
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id 
                   LEFT JOIN customers t5 ON t1.fk_customers=t5.id 
            WHERE t1.id>1 AND t3.mydata=1 AND t1.dttm>='$issueFrom' AND t1.dttm<='$issueTo'  ";
    
*/




function SLSMYDATA_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="SLSMYDATA_GridDivData" >';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Ημερ.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Ώρα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Τραπ.</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Πελάτης</div>';
	       Div4Html +='<div class="GGridDivTableth" >Παραστ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >No</div>';
	       Div4Html +='<div class="GGridDivTableth" >Ποσό</div>'; ;
	       
	       Div4Html +='<div class="GGridDivTableth" >Σχετ</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >ΜΑΡΚ</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >relMark</div>';
	       Div4Html +='<div class="GGridDivTableth" >Remarks</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">MyDataOK</div>'; 
	       Div4Html += '</div>';  //end tr 
	       for(var n=0;n<SLSMYDATA_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="SLSMYDATA_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanDateDDMM(SLSMYDATA_ARRAY[n][1]) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ convertMySQLtoHumanTimHhMm(SLSMYDATA_ARRAY[n][1]) +'</div>';
	           // Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((SLSMYDATA_ARRAY[n][10]).toString()).substr(0, 15) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSMYDATA_ARRAY[n][28]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSMYDATA_ARRAY[n][16]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSMYDATA_ARRAY[n][10]).toString() +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSMYDATA_ARRAY[n][2]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ parseFloat(SLSMYDATA_ARRAY[n][20]).toFixed(2) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;font-size: 14px;" >'+ (SLSMYDATA_ARRAY[n][3]).toString() +'</div>';
	
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ (SLSMYDATA_ARRAY[n][6]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;  font-size: 14px;" >'+ (SLSMYDATA_ARRAY[n][7]).toString() +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center; font-size: 14px;" >'+ ((SLSMYDATA_ARRAY[n][8]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(SLSMYDATA_ARRAY[n][5])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
			
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#SLSMYDATA_Content').html(Div4Html);
}





function SLSMYDATA_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	var SLSMYDATA_ARRAYΥ_JQGridLine = '#SLSMYDATA_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	
	if($(SLSMYDATA_ARRAYΥ_JQGridLine).hasClass( "GridDivTabletrSelected" )){   
		$(SLSMYDATA_ARRAYΥ_JQGridLine).removeClass("GridDivTabletrSelected");  
		}else{
			$(SLSMYDATA_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
		}
	
	//$('#SLSMYDATA_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	//$(SLSMYDATA_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	SLSMYDATA_ARRAY_POS = inValint;
	
	SLSMYDATA_ARRAY_ID= SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][0];
	//alert('selid:' + RSYSTEM_TCKID);
}


















function SLSMYDATA_BtnUploadMydata(){
	SLSMYDATA_UPLOAD_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	$('#SLSMYDATA_Content  .GridDivTabletrData').each(function () {		
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< SLSMYDATA_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
				 currSelectedArrSize+=1;
				 SLSMYDATA_UPLOAD_PARIDS_ARRAY.push(SLSMYDATA_ARRAY[currIndex][0]);
			 }
		 }
			 
	});
	
	//alert(print_r(SLSMYDATA_UPLOAD_PARIDS_ARRAY));
	
	var CommandUrl = 'mydata.php';
	if(PAROXOSID>1){
		CommandUrl = 'paroxos.php';
	}
	
	//alert('ids:'+print_r(SLSMYDATA_UPLOAD_PARIDS_ARRAY)+'      target:'+CommandUrl+'      PAROXOSID:'+PAROXOSID);
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = SLSMYDATA_UPLOAD_PARIDS_ARRAY
	myPostArr[2] = validatefix( USER_ID );
	myPostArr[3] = 'NORMAL';   // NORMAL DO PARASTATIKO   // RETRYERRORS 
	
	return $.ajax({
        type:'POST',
        url: CommandUrl,
        dataType: "json",
        data:{param:"180_10",jDataArr:myPostArr},
        success:function(data){
        	//SLSMYDATA_ARRAY_getJSON();
        	//alert("Up Step1 OK!");
        	alert("Data Sent To Server,  Please WaitUp a couple of seconds");
        	sleep(2000);    
        	SLSMYDATA_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}













function SLSMYDATA_BtnPrintParastatika(){
	SLSMYDATA_UPLOAD_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	$('#SLSMYDATA_Content  .GridDivTabletrData').each(function () {		
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< SLSMYDATA_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
				 currSelectedArrSize+=1;
				 SLSMYDATA_UPLOAD_PARIDS_ARRAY.push(SLSMYDATA_ARRAY[currIndex][0]);
			 }
		 }
			 
	});
	
		
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = SLSMYDATA_UPLOAD_PARIDS_ARRAY
	myPostArr[2] = validatefix( USER_ID );
	
	//var debubData = print_r(myPostArr);
	//alert('SLSMYDATA_BtnPrintParastatika    '+SLSMYDATA_BtnPrintParastatika);
	
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"180_40",jDataArr:myPostArr},
        success:function(data){
        	//SLSMYDATA_ARRAY_getJSON();

        	SLSMYDATA_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}











/*
 * 
                      
 *     //   
 *     
 *                                          0             1                   2                             3                                                                    4                         5                                                                                               6                                                                                                7
    $sql10 = "SELECT  t1.id,  t1.dttm, t1.shortname, t1.relevant, IFNULL(relevantparids,'0') AS relparid, t1.mydataok, IFNULL(t1.mydatamark,'NONE') AS mydatamark, IFNULL(t1.mydatarelativemark,'') AS mydatarelmark,
                                                                          8 
                    IFNULL(t1.remarks,'') AS remarks ,
                                          9                                                                                           10
                    t2.id AS seiraId, CONCAT(t2.shortname,'-',t2.`name`) AS seiraName,
                                           11                                     12 
                    t3.id AS ptypeId, t3.`name` AS ptypeName,
                                          13                                             14 
                    t4.id AS pgroupId, t4.`name` AS pgroupName,
                                         15                    16               17
                    t5.id AS custid, t1.cust_name, t1.cust_afm ,
                               18                              19  
                    t1.mydatauid , t1.mydataremarks,
                                          20 
                    '0' AS parAmmount     ,
                                  21                                 22
                     '0' AS CompAFM, '0' AS CompYpok      
                                                    23                                                                   24                                                  25                                                                            26
                       t5.ypokat AS CustYpokat, t5.countrycode AS CustCountryCode     ,   IFNULL(t1.mydatauid,'NONE') AS parastUid  ,  IFNULL(t1.mydataremarks,'NONE') AS parasMydataRemarks 
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id 
                   LEFT JOIN customers t5 ON t1.fk_customers=t5.id 
            WHERE t1.id>1 AND t3.mydata=1 AND t1.dttm>='$issueFrom' AND t1.dttm<='$issueTo'  ";
    
*/




function  SLSMYDATA_ARRAY_ViewRecordDetailsBtn(){
			
	$('#SLSMYDATA_PUP_TopTitle').html('Record Details');
	
	var popHtml = "MyData Details:</br>";
	popHtml += "Πελάτης:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][16]).toString() +"</br>";
	popHtml += "ΑΦΜ -Υποκ -Κ.Χώρας:  :   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][17]).toString() + " - "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][23]).toString()+  " - "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][24]).toString()+"</br>";
	popHtml += "Παραστατικό:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][10]).toString()+'  '+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][2]).toString()+"</br>";
	popHtml += "Ημερομ:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][1]).toString()+"</br>";
	popHtml += "Σχετικό:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][4]).toString() + " - "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][7]).toString()+"</br>";
	popHtml += "ΜΑΡΚ:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][6]).toString()+"</br>";
	popHtml += "UID:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][25]).toString()+"</br>";
	popHtml += "MydataRemarks:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][26]).toString()+"</br>";
	popHtml += "ErrorHistory:   "+(SLSMYDATA_ARRAY[SLSMYDATA_ARRAY_POS][29]).toString()+"</br>";
	
	$('#SLSMYDATA_PopUpWindowDataContents').html(popHtml);

	$('#SLSMYDATA_PopUpWindow').show();
	$('#SLSMYDATA_PUP_OkBtn').unbind("click").click(function(event){  $("#SLSMYDATA_PopUpWindow").hide();});
}







function SLSMYDATA_ARRAY_MyDataCANCELParastatika(){
	SLSMYDATA_CANCEL_PARIDS_ARRAY = [];
	
	var currIndex=0; 
	var currSelectedArrSize = 0;
	
	$('#SLSMYDATA_Content  .GridDivTabletrData').each(function () {		
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< SLSMYDATA_ARRAY.length && currIndex>=0 && currSelectedArrSize<MYDATA_MAXRECORDS){
				 currSelectedArrSize+=1;
				 SLSMYDATA_CANCEL_PARIDS_ARRAY.push(SLSMYDATA_ARRAY[currIndex][0]);
			 }
		 }
			 
	});
	
	//alert(print_r(SLSMYDATA_CANCEL_PARIDS_ARRAY));
	
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SLSMYDATA_PArType').val() );
	myPostArr[2] = SLSMYDATA_CANCEL_PARIDS_ARRAY
	myPostArr[3] = validatefix( USER_ID );
	
	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"180_30",jDataArr:myPostArr},
        success:function(data){
        	//SLSMYDATA_ARRAY_getJSON();
        	alert("Up Step1 OK!");
        	SLSMYDATA_ARRAY_getJSON(); 
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
		
}






function SLSMYDATA_ARRAY_MyDataRefactorPendingParastatika(){
	SLSMYDATA_UPLOAD_PARIDS_ARRAY = [];
		
		var currIndex=0; 
		var currSelectedArrSize = 0;
		
		$('#SLSMYDATA_Content  .GridDivTabletrData').each(function () {		
			 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
				 currIndex=$( this ).index()-1;
				 if(currIndex< SLSMYDATA_ARRAY.length && currIndex>=0 && currSelectedArrSize<500){
					 currSelectedArrSize+=1;
					 SLSMYDATA_UPLOAD_PARIDS_ARRAY.push(SLSMYDATA_ARRAY[currIndex][0]);
				 }
			 }
		});
		
		var myPostArr= [];
		myPostArr[0] = '-1';
		myPostArr[1] = validatefix( USER_ID );
		myPostArr[2] = convertHumanToMySqlDateTime( $('#SLSMYDATA_IssueDateFrom').val()+' 00:00:00' );
		myPostArr[3] = convertHumanToMySqlDateTime( $('#SLSMYDATA_IssueDateTo').val()+' 23:59:59' );
		myPostArr[4] = SLSMYDATA_UPLOAD_PARIDS_ARRAY
		
		
		
		return $.ajax({
	        type:'POST',
	        url:'mydata.php',
	        dataType: "json",
	        data:{param:"180_40",jDataArr: myPostArr },
	        success:function(data){
	        	SLSMYDATA_ARRAY_getJSON(); 
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
		
	
	
	
}













function SLSMYDATA_CreateCSVExportFile(){
	var csvHeader = "data:text/csv;charset=utf-8,";
    var csv='';
 
    
    //Titles
    var CurrDocTitle = SLSMYDATA_ARRAY[0][0][1];
    
    
    csv += 'Ημνία' + "\t";
    csv += 'Υποκ' + "\t";
    csv += 'Τύπος' + "\t";
    csv += 'Αρ' + "\t";
    csv += 'Ποσό' + "\t";
    csv += 'Σχετικό' + "\t";
    csv += 'ΜΑΡΚ' + "\t";
    csv += 'Σχ.ΜΑΡΚ' + "\t";
    csv += 'Remarks' + "\t";
    csv += 'mydataOK' + "\t";
    
    
    
    
	csv +="\r\n";
	
	
	/*                     0      1         2            3          4         5                                              6                                     7                            
	    $sql10 = "SELECT t1.id, t1.dttm, t1.parnum, t1.relparid, t1.relpar, t1.mydataok, IFNULL(t1.mydatamark,'NONE') AS mydatamark, IFNULL(t1.mydatarelmark,'') AS mydatarelmark,
	                                           8
	                IFNULL(t1.remarks,'') AS remarks ,
	                             9                10                                 11 
	                t2.id AS slpId, t2.`name` AS slpName, t2.ypokatastimacode AS slpypokcode,
	                            13                   13                               14                              15                          16 
	                t3.id AS compId, t3.`name` AS compName, t3.mydatauname AS compMydatausername, t3.mydatapswd AS compMydataPswd, t3.afm AS compAFM,
	                             17                 18                     19 
	                t4.id AS parsId, t4.`name` AS parsName , t4.seira AS parsSeira,
	                           20                       21                22
	                t5.id AS custId, t5.`name` AS custName, t5.afm AS custAFM   
	                           23                    24                   25                           26                                  27                  
	                  '0' AS parAmmount , t6.id AS ptId, t6.shortcode AS ptShortcode , t6.mydata AS parMydata, t6.mydataxarakt AS porMyDataXarakt  ,  
	                         28                 29                30 
	                   t1.mydatauid , t1.mydataremarks  ,  ARRAY parlines  , 
	                 FROM parastatika t1 LEFT JOIN salepoints t2 ON t1.fk_salepoints=t2.id  LEFT JOIN companies t3 ON t2.fk_companies=t3.id   
	                    LEFT JOIN parseires t4 ON t1.fk_parseires=t4.id  LEFT JOIN customers t5 ON t1.fk_customers=t5.id  
	*/
	
	var currCellVal=0;
	for(var ln=0;ln< SLSMYDATA_ARRAY.length;ln++){
		 csv += SLSMYDATA_ARRAY[ln][1] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][10] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][19] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][2] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][23] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][3] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][6] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][7] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][8] + "\t";
		 csv += SLSMYDATA_ARRAY[ln][5] + "\t";
		csv +="\r\n";
	}//end for ln
	
	/*
	for(var tot=1;tot< SLSMYDATA_ARRAY[1].length;tot++){
		currCellVal =  SLSMYDATA_ARRAY[3][tot] ;
		if(isNumeric(currCellVal)){
			currCellVal = parseFloat(currCellVal).toFixed(2)
			currCellVal = currCellVal.replace(/\./g, ',')
		}
		if(currCellVal=='NONE'){
			currCellVal ='';
		}
		csv += currCellVal + "\t";
	}
	csv +="\r\n";
*/
	
	
    var encodedUri = csvHeader + encodeURI(csv);
    var link = document.createElement("a");
	link.setAttribute("href", encodedUri);
	link.setAttribute("target", "_blank");
	link.setAttribute("download", "RSYSTEMData.csv");
	document.body.appendChild(link);
    link.click(); 
    
}



































