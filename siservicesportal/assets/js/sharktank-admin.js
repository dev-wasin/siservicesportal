   $('#send_email').click(function(){
var id_en = $("#id_en").val();
var entrepreneur_name = $("#entrepreneur_name").val();
var business_name = $("#business_name").val();
var entrepreneur_email = $("#entrepreneur_email").val();
       

      Swal.fire({
        title: 'ยืนยันการส่งอีเมลใช่หรือไม่',
        html: "ข้อมูลผู้สมัคร  <br>  ชื่อ-สกุล : "+entrepreneur_name+"<br> ธุรกิจ : "+business_name+" <br> อีเมล : "+ entrepreneur_email ,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
           $.ajax({
            type: 'POST',
            url: '/sendmail/audition',
            data: { 
                'id_en': id_en, 
                'email': entrepreneur_email
            },
    success: function(response){
       Swal.fire('ส่งอีเมลสำเร็จ','TO: ' +entrepreneur_email ,'success')
        $("#modal").modal('hide');
    }
});
    }
        })
});
 $('#approved').click(function(){
     var id_en = $("#id").val();

   
      Swal.fire({
        title: 'ยืนยันการดำเนินการนี้หรือไม่',
        text: "อัปเดตสถานะผู้สมัครรายการ",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
            $.ajax({
            type: 'POST',
            url: '/api/sharktank-update',
            dataType: "json",
            data: { 
                'id':id_en, 
            },
            success: function(response){
                    Swal.fire('บันทึกรายการสำเร็จ','รหัสออดิชั่นคือ '+response.id_en,'success').then(function(){ 
                    location.reload();
                  
        });
    }
        });
}
});
});