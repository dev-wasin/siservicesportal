function BlockUI(messageStr){
	$.blockUI({ message: '<h2>'+messageStr+'</h2>', 
			css: { 				
					border: 'none', 
					padding: '15px', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: .5, 
					color: '#fff' 
			}
	}); 
}
function BlockUIContact(){
	$('div.contact-form-box').block({ 
        message: '<h3>กรุณารอสักครู่</h3>', 
        css: { 				
					border: 'none', 
					padding: '15px', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: .5, 
					color: '#fff' 
			}
    }); 
}
function UnBlockContact(){
	$('div.contact-form-box').unblock();
}
function UnBlockUI(){
	$.unblockUI();
}
function message(obj,mess,val){
	if(val!='No'){ obj.val('');}
	alert(mess);
	obj.focus();
	return false;
}
function trim(str){
	return str.replace(/^\s+|\s+$/g, ''); 
}
function IsCharacter(w) {
  var s=w.value;
  for (var i = 0; i < s.length; i++) 
   {
   var ch = s.substring(i, i + 1);
   if ((ch < "a" || "z" < ch) && (ch < "A" || "Z" < ch) && (ch != "_" ) && (ch != "-" ) && (ch < "0" || "9" < ch) ) 
     {
		 w.value='';	 
		alert('รหัสผ่านควรเป็นภาษาอังกฤษหรือตัวเลข'); 
		 return false;
		 break;
     }
   }
  return true;
 }
function CheckDecimal(inputtxt) 
{ 
	var decimal=/[0-9]+\.[0-9]/; 
	if(inputtxt.value.match(decimal)) 
	{ 
		var error='no';
	}
	else
	{ 
		var error='yes';
	}
	return error;
}
function sendcomplaint()
{
	var txtname = $("#txtname");
	var txtemail = $("#txtemail");
	var txttel = $("#txttel");
	var txtcode = $("#txtcode");

	/*if(trim(txtname.val())=='')
	{
		alert("กรุณากรอกชื่อ-นามสกุล");
		txtname.val('');
		txtname.focus();
		return false;
	}*/
	
	if(trim(txttel.val())=='')
	{
		alert("กรุณากรอกเบอร์โทรศัพท์ ");
		txttel.val('');
		txttel.focus();
		return false;
	}
	if(trim(txtemail.val())=='')
	{
		alert("กรุณากรอกอีเมล์");
		txtemail.val('');
		txtemail.focus();
		return false;
	}
	
	if(trim(txtemail.val())!='')
	{
		if(txtemail.val().indexOf('@',0)==-1 || txtemail.val().indexOf('.',0)==-1)
		{
			alert('กรุณากรอกอีเมล์ให้ถูกต้อง');
			txtemail.val('');
			txtemail.focus();
			return false;
		}
	}

	if(txtcode.val()=='')
	{
		alert("กรุณากรอกรหัสยืนยัน");
		txtcode.val('');
		txtcode.focus();
		return false;
	}
	else
	{
		BlockUI("กรุณารอสักครู่");
		$.post("bachend/conplain_save.php",$("#formcomplain").serialize(),function(result){
				 //alert(result);
		UnBlockUI();		 
				if(result==1)
                {
					alert('กรุณากรอกรหัสยืนยันให้ถูกต้อง');
                    return false;
                }
				else if(result==2)
				{
					$("#frmcomplain").css('display','none');
					$("#showThank").css('display','block');
					return false;
				}
				else if(result==3)
				{
					alert('ขออภัยค่ะ ไม่สามารถส่งอีเมล์ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง');
                    return false;
				}
            });
	}
	return false;
}

function sendContact()
{
	var txtname = $("#txtname");
	var txtemail = $("#txtemail");
	var txttel = $("#txttel");
	var txtcode = $("#txtcode");

	if(trim(txtname.val())=='')
	{
		alert("กรุณากรอกชื่อ-นามสกุล");
		txtname.val('');
		txtname.focus();
		return false;
	}
	
	if(trim(txttel.val())=='')
	{
		alert("กรุณากรอกเบอร์โทรศัพท์ ");
		txttel.val('');
		txttel.focus();
		return false;
	}
	if(trim(txtemail.val())=='')
	{
		alert("กรุณากรอกอีเมล์");
		txtemail.val('');
		txtemail.focus();
		return false;
	}
	
	if(trim(txtemail.val())!='')
	{
		if(txtemail.val().indexOf('@',0)==-1 || txtemail.val().indexOf('.',0)==-1)
		{
			alert('กรุณากรอกอีเมล์ให้ถูกต้อง');
			txtemail.val('');
			txtemail.focus();
			return false;
		}
	}

	if(txtcode.val()=='')
	{
		alert("กรุณากรอกรหัสยืนยัน");
		txtcode.val('');
		txtcode.focus();
		return false;
	}
	else
	{
		
		//BlockUIContact();
		$.post("getAjax/contact_save.php",$("#formcontact").serialize(),function(result){
				 alert(result);
		//UnBlockContact();		 
				if(result==1)
                {
					alert('กรุณากรอกรหัสยืนยันให้ถูกต้อง');
                    return false;
                }
				else if(result==2)
				{
					$("#frmcontact").css('display','none');
					$("#showThank").css('display','block');
					return false;
				}
				else if(result==3)
				{
					alert('ขออภัยค่ะ ไม่สามารถส่งอีเมล์ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง');
                    return false;
				}
            });
	}
	return false;
}
function chk_regis()
{
	var txtsalary=$("#txtsalary");
	var txtnameth = $("#txtnameth");
	var txtnameen = $("#txtnameen");
	var txtnation = $("#txtnation");
	var txttel = $("#txttel");
	var txtemail = $("#txtemail");
	var txtcode = $("#txtcode");
	var txtbirth=$("#txtday");
	if(trim(txtsalary.val())=='')
	{
		alert("กรุณากรอกเงินเดือนที่ต้องการ");
		txtsalary.val('');
		txtsalary.focus();
		return false;
	}
	if(trim(txtnameth.val())=='')
	{
		alert("กรุณากรอกชื่อ-นามสกุลภาษาไทย");
		txtnameth.val('');
		txtnameth.focus();
		return false;
	}
	if(trim(txtnameen.val())=='')
	{
		alert("กรุณากรอกชื่อ-นามสกุลภาษาอังกฤษ");
		txtnameen.val('');
		txtnameen.focus();
		return false;
	}
	if(trim(txtbirth.val())=='')
	{
		alert("กรุณากรอกวันเกิด");
		txtbirth.val('');
		txtbirth.focus();
		return false;
	}
	if(trim(txtnation.val())=='')
	{
		alert("กรุณากรอกสัญชาติ");
		txtnation.val('');
		txtnation.focus();
		return false;
	}
	if(trim(txttel.val())=='')
	{
		alert("กรุณากรอกเบอร์โทร");
		txttel.val('');
		txttel.focus();
		return false;	
	}
	
	if (trim(txtemail.val())=='')
	{
		alert("กรุณากรอกอีเมล์");
		txtemail.val('');
		txtemail.focus();
		return false;
	}
	if(trim(txtemail.val())!='')
	{
		if(trim(txtemail.val()).indexOf('@',0)==-1 || trim(txtemail.val()).indexOf('.',0)==-1){
			alert("กรุณากรอกอีเมล์ให้ถูกต้อง");
			txtemail.val('');
			txtemail.focus();
			return false;
		}
	}
	
	if(trim(txtcode.val())=='')
	{
		alert("กรุณากรอกรหัสยืนยัน");
		txtcode.val('');
		txtcode.focus();
		return false;
	}
	else
	{
		
		BlockUI("กรุณารอสักครู่");
		document.getElementById('formjob').submit();
		
	}
	
}
function CheckJobSend(result)
{
	UnBlockUI();
	//prompt('test',result);
	 if(result==1)
	{
		alert('กรุณากรอกรหัสยืนยันให้ถูกต้อง');
		$("#txtcode").focus();
		return false;
	}	
	else if(result==4)
	{
		alert("กรุณาแนบไฟล์ให้ถูกต้อง ชนิดไฟล์นามสกุล .pdf, .jpg เท่านั้น");
		$("#txtfile").focus();
		return false;
	}
	else if(result==5)
	{
		alert("กรุณาแนบไฟล์ให้ถูกต้อง ขนาดไฟล์ไม่เกิน 2 MB");
		$("#txtfile").focus();
		return false;
	}
	else if(result==6)
	{
		alert("ขอโทษค่ะ, กรุณาลองส่งใบสมัครอีกครั้งภายหลัง ");    
		$("#txtfile").focus();
		return false;
	}
	else if(result==2)
	{
		$("#frmjob").css('display','none');
		$("#showthank").css('display','block');
		return false;
	}
	 else if(result==3)
	{
		alert("ขอโทษค่ะ, กรุณาลองส่งใบสมัครอีกครั้งภายหลัง ");    
		return false;
	}else{
		alert("ขอโทษค่ะ, กรุณาลองส่งใบสมัครอีกครั้งภายหลัง ");    
		return false;
	}
	return false;
}