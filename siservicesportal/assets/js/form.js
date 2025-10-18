// function BlockUI(messageStr){
// 	$.blockUI({ message: '<h2>'+messageStr+'</h2>', 
// 			css: { 				
// 					border: 'none', 
// 					padding: '15px', 
// 					backgroundColor: '#000', 
// 					'-webkit-border-radius': '10px', 
// 					'-moz-border-radius': '10px', 
// 					opacity: .5, 
// 					color: '#fff' 
// 			}
// 	}); 
// }
// function BlockUIContact(){
// 	$('div.contact-form-box').block({ 
//         message: '<h3>กรุณารอสักครู่</h3>', 
//         css: { 				
// 					border: 'none', 
// 					padding: '15px', 
// 					backgroundColor: '#000', 
// 					'-webkit-border-radius': '10px', 
// 					'-moz-border-radius': '10px', 
// 					opacity: .5, 
// 					color: '#fff' 
// 			}
//     }); 
// }
// function UnBlockContact(){
// 	$('div.contact-form-box').unblock();
// }
// function UnBlockUI(){
// 	$.unblockUI();
// }
function sendcomplaint()
{
	var txtcategory = $("#txtcategory");
	var txtemail = $("#txtemail");
	var txtcode = $("#txtcode");
	if (trim(txtcategory.val()) == "สอบถามข้อมูล/ร้องเรียนการให้บริการต่างๆ")
	{
		if(trim($("#txtname").val())=='')
		{
			alert("กรุณากรอกชื่อ-นามสกุล");
			$("#txtname").val('');
			$("#txtname").focus();
			return false;
		}
		else if(trim($("#txttel").val())=='')
		{
			alert("กรุณากรอกเบอร์โทรศัพท์");
			$("#txttel").val('');
			$("#txttel").focus();
			return false;
		}
		else if(trim(txtemail.val())=='')
		{
			alert("กรุณากรอกอีเมล์");
			txtemail.val('');
			txtemail.focus();
			return false;
		}
	}
	// if(trim(txtemail.val())!='')
	// {
	// 	if(txtemail.val().indexOf('@',0)==-1 || txtemail.val().indexOf('.',0)==-1)
	// 	{
	// 		alert('กรุณากรอกอีเมล์ให้ถูกต้อง');
	// 		txtemail.val('');
	// 		txtemail.focus();
	// 		return false;
	// 	}
	// }

	if(txtcode.val()=='')
	{
		alert("กรุณากรอกรหัสยืนยัน");
		txtcode.val('');
		txtcode.focus();
		return false;
	}
	else
	{
		// BlockUI("กรุณารอสักครู่"); //ui reload 
		$.post("/save_complain",$("#formcomplain").serialize(),function(result){
				// alert(result);
		// UnBlockUI();		 //ui reload
				if(result==1)
                {
					alert('กรุณากรอกรหัสยืนยันให้ถูกต้อง');
                    return false;
                }
				else if(result==2) //หากส่งสำเร็จ เข้าเงื่อนไขนี้
				{
					//เงื่อนไขกรณีสำเร็จ
					alert('ยืนยันส่งข้อมูลสำเร็จ');
					window.location.replace("https://slimupcenter.co.th/");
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
function trim(str){
	return str.replace(/^\s+|\s+$/g, ''); 
}
function ContactForm(id) 

{

	for(i=1;i<=1;i++)

	{

		if(id==i) {

			//display("content-tabpro"+i);

			jQuery('#content-form'+i).fadeIn(250);

			document.getElementById("btnform"+i).className='default';

			document.getElementById("frmcontact").style.display='inline';

			document.getElementById('formcontact').reset();

			document.getElementById("showThank").style.display='none';

			//$("#reset").click();

			}else{

			hide("content-form"+i);

			jQuery('#content-form'+i).fadeOut(250);

			document.getElementById("btnform"+i).className='';

			}

	}

}



function CloseForm(id,type)

{

	if(type == 'hide')

	{

		

		hide("#content-form"+id);

		jQuery('#content-form'+id).fadeOut(250);

		document.getElementById("btnform"+id).className='btn-gray';



	}	

}