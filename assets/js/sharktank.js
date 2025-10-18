window.scrollTo({ top: 0, behavior: 'smooth' });
$('#loader').hide()
$(".form-tab").hide();
var currentTab = 0;
     showTab(currentTab)
$("#next").click(function () {

  if (validateForm()) {

    var x = document.getElementsByClassName("form-tab");
    $(".form-tab:eq(" + currentTab + ")").hide();
  

    currentTab = currentTab + 1;

    
  
      if (currentTab >= x.length) {
          // ... the form gets submitted:
          //alert("test");
          $("#application").submit();
          $("#previous").hide();
          $("#next").hide();
          return false;
      } else {
          showTab(currentTab)
      }
  }
});
 $( "#previous" ).click(function() {
  $(".form-tab:eq("+currentTab+")").hide();
  currentTab = currentTab - 1;
   showTab(currentTab)

 });

 $(".custom-file-input").on("change", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});
$("input[type='file']").on("change", function () {
    
    var filesize = 0;
   $('.custom-file-input').each(function(i) {
    $.each(this.files, function(i, file) {
        filesize += file.size;
    });
});
    if (filesize > 209715200) {
        alert("ไม่สามารถอัปโหลดไฟล์เพิ่มได้ เนื่องจากขนาดไฟล์รวมเกิน 209,715,200 MB กรุณาลดขนาดไฟล์");
        $(this).val('');
        $(this).siblings(".custom-file-label").addClass("selected").html("กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)");
    }
    else {
        if(checktype_file(this.files[0].name)){
            if ($(this).prop('name') == "financial_statements") {
                if (this.files[0].size > 26214400 ) {
                    alert("ไฟล์อัปโหลดของคุณมีขนาดใหญ่เกิน 25 mb กรุณาลดขนาดไฟล์และอัปโหลดอีกครั้ง");
                    $(this).val('');
                    $(this).siblings(".custom-file-label").addClass("selected").html("กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)");
                }
            }
            else {
                if (this.files[0].size > 26214400 ){
                    alert("ไฟล์อัปโหลดของคุณมีขนาดใหญ่เกิน 25 mb กรุณาลดขนาดไฟล์และอัปโหลดอีกครั้ง");
                    $(this).val('');
                    $(this).siblings(".custom-file-label").addClass("selected").html("กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)");
                }
            }
        }
        else{
            alert("ไฟล์อัปโหลดของคุณมีชนิดไฟล์ผิดไปจากที่กำหนด กรุณาอัปโหลดไฟล์ใหม่อีกครั้ง");
            $(this).val('');
            $(this).siblings(".custom-file-label").addClass("selected").html("กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)");
        }
    }
    });
    function checktype_file(filename){
          var fileExtension = ['jpeg', 'jpg', 'png', 'pdf', 'zip', 'rar', 'heif', 'heic','avi','mp4'];
          console.log($.inArray(filename.split('.').pop().toLowerCase(), fileExtension));
        if ($.inArray(filename.split('.').pop().toLowerCase(), fileExtension) == -1) {
            return false;
        }
        return true;
    }
function validateForm() {
  var valid = true;
  var y = $(".form-tab:eq(" + currentTab + ")").find("input");
  for (i = 0; i < y.length; i++) {
      if (y[i].value == "" && y[i].required == true) {
        
      y[i].className += " is-invalid";
        valid = false;
          y[i].focus();
         break;
      }
      if (y[i].type == "email" && !ValidateEmail(y[i].value)) {
          y[i].className += " is-invalid";
           valid = false;
          y[i].focus();
         break;
      }
  }
  return valid;
}
function ValidateEmail(email)
{
var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
if(email.match(mailformat))
    return true;
else
    return false;
}
function showTab(n) {
  var x = document.getElementsByClassName("form-tab");
    $(".form-tab:eq("+n+")").show();
  if (n == 0) {
    $("#previous").hide();
     $("#next").show();
    currentTab = 0;
  } else {
    document.getElementById("previous").style.display = "inline";
  }
  if (n == (x.length - 1)) {
      document.getElementById("next").innerHTML = "Submit";
      
  } else {
    document.getElementById("next").innerHTML = "Next";
  }
window.scrollTo({ top: 0, behavior: 'smooth' });
}

$('.sale_year').each(function() {

  var year = (new Date()).getFullYear();
  var current = year;
  year -= 20;
  $(this).append('<option selected value="-">--กรุณาเลือกปี--</option>');
  for (var i = 0; i <= 20; i++) {
    if ((year+i) == current)
      $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
    else
      $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
  }

})
$("#application").submit(function (event) {
    var email = $('#entrepreneur_email').val();
  event.preventDefault();
      Swal.fire({
        title: 'ยืนยันการการบันทึกข้อมูลใช่หรือไม่',
        // html: "ข้อมูลผู้สมัคร  <br>  ชื่อ-สกุล : "+entrepreneur_name+"<br> ธุรกิจ : "+business_name+" <br> อีเมล : "+ entrepreneur_email ,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
          confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
            type: "POST",
            url: "/api/sharktank-insert/"+ref_code,
            data: new FormData(this),
            dataType: "json",
                beforeSend: function () { $('#loader').show(); },
            // beforeSend: function(request) {
            //   request.setRequestHeader("X-CSRF-Token", $('meta[name=csrf-token]').attr('content'));
            // },
            headers: {"x-csrf-token" : $('meta[name=csrf-token]').attr('content')},
            contentType: false,
            cache: false,
            processData:false,
              success: function (result) {
                  if (result.status == "success") {
                        $('#loader').show();
                       send_mail(ref_code, email).then(function () { 
                        $('#loader').hide();
                        });
                    }
                    else {
                        $('#loader').hide();
                        Swal.fire('บันทึกข้อมูลไม่สำเร็จ', result.message, 'error').then(function () {
                          showTab(0);
                        });
                    }
            }
		});
            }
        else {
            $('#loader').hide();
             Swal.fire('ยกเลิกการบันทึกรายการสำเร็จ','','error').then(function(){ 
                   window.location.replace("https://www.sharktankthailand.com/");
                  
       });
            }
        })
});
function send_mail(ref_code,email) {
    $.ajax({
        type: 'POST',
        url: '/sendmail',
        data: {
            'ref_code': ref_code,
            'email': email,
            'status': 'document submitted'
        },
        success: function (response) {
             $('#loader').hide();
             Swal.fire('บันทึกข้อมูลสำเร็จ', 'กรุณารอการติดต่อกลับจากทางรายการอีกครั้ง ขอบคุณท่านผู้ประกอบการที่สนใจเข้าร่วมรายการ', 'success').then(function () {

                        window.location.replace("https://www.sharktankthailand.com/");
                     });
        }

    });
}
