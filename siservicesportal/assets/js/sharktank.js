window.scrollTo({ top: 0, behavior: 'smooth' });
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
  }
  return valid;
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

  var year = (new Date()).getFullYear() + 543;
  var current = year;
  year -= 20;
  for (var i = 0; i <= 20; i++) {
    if ((year+i) == current)
      $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
    else
      $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
  }

})
$("#application").submit(function (event) {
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
            // beforeSend: function(request) {
            //   request.setRequestHeader("X-CSRF-Token", $('meta[name=csrf-token]').attr('content'));
            // },
            headers: {"x-csrf-token" : $('meta[name=csrf-token]').attr('content')},
            contentType: false,
            cache: false,
            processData:false,
              success: function (result) {
                    if (result.status == "success") {
                        Swal.fire('บันทึกข้อมูลสำเร็จ', 'กรุณารอการติดต่อกลับจากทางรายการอีกครั้ง ขอบคุณท่านผู้ประกอบการที่สนใจเข้าร่วมรายการ', 'success').then(function () {
                            window.location.replace("https://www.sharktankthailand.com/");
                        });
                    }
                    else {
                        Swal.fire('บันทึกข้อมูลไม่สำเร็จ', result.message, 'error').then(function () {
                          showTab(0);
                        });
                    }
            }
		});
            }
        else {
             Swal.fire('ยกเลิกการบันทึกรายการสำเร็จ','','error').then(function(){ 
                   window.location.replace("https://www.sharktankthailand.com/");
                  
       });
            }
        })
});
