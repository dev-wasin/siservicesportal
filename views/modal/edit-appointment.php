<?php 
$info_approved = $db->get_noneaudition();
$info_timetable = $db->get_info_timetable($_POST["id"]);
$i = 1;
$timetable_array = array();
$approved_array = array();
$date_encode = base64_encode($_POST["id"]);
while($info_time = $info_timetable->fetch(PDO::FETCH_ASSOC)) 
    array_push($timetable_array,$info_time);
while($row = $info_approved->fetch(PDO::FETCH_ASSOC)) {
    array_push($approved_array,$row);        
}
$i = 1;
?>
<style>
    .modal-lg {
    max-width: 80% !important;
}
</style>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="modal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
   <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">นัดหมายผู้เข้าออดิชั่น</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="card">
                            <div class="card-header">
                             <h5 class="mb-0 d-inline">ข้อมูลผู้สมัคร</h5>  
                             
                            
                            </div>
                            <div class="card-body">
                                
                            <p class="d-inline float-right"><button type="button" class="btn btn-success" id="add_en"> เพิ่ม</button></p>
                            <label>วันที่ออดิชั่น</label>
                             <input id="datepicker" width="276" name="date_appointment" value="<?=$_POST["id"]?>" readonly/><br />
                            <label>ลิงก์การดูข้อมูล</label>
                               <input type="text" class="form-control" width="276" value="https://admin.sharktankthailand.com/audition/<?=$date_encode?>" readonly/><br />
                                <form class="needs-validation" novalidate id="form_appointment">
                                    <div id="form-select">
                                       <?php foreach($timetable_array as $info_time) { ?>
                                        <div class="form-row" id="groups-select">
                                              <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12">
                                                <label for="validationCustom01" class="label_en">นัดหมายผู้ออดิชั่น คนที่ <?=$i?></label>
                                                <div class="input-group mb-3">
                                                    <select class="form-control sel1" name="en[]" data-live-search="true">
                                                        <option value="<?=$info_time['en_id']?>" selected><?=mb_substr($info_time['en_id'].'-'.$info_time['business_name'].'...',0,40,"utf-8");?> </option>
                                                       <?php foreach($approved_array as $row) {?>
                                                        <option value="<?=$row['en_id']?>"  <?=($info_time["en_id"] == $row['en_id'] ? "selected" : "")?>><?=mb_substr($row['en_id'].'-'.$row['business_name'].'...',0,40,"utf-8");?> </option>
                                                    <?php } ?>
                                                    </select>
                                                     <div class="input-group-prepend">
                                                                    <button type="button" class="btn btn-outline-danger" id="remove_en"> ลบ</button>
                                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                            <?php 
                                             $i += 1;
                                        } 
                                       ?>
                                         </div>
                                          
                                            <div class="modal-footer">
        <button type="submit" class="btn btn-success" id="add_en" >เพิ่มข้อมูล</button>
          <!-- <button type="button" class="btn btn-info" id="email_verity" >ส่งอีเมล</button> -->
        <button type="button" id="remove_date" class="btn btn-danger">ลบวันที่นัดหมาย</button>
        <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button> -->
      
        <div id="button-approved"></div>
      </div>
                                                       </form>
                                       
                                </div>
   
                              
                              
                              <script>

const childCount = $('.sel1').length;
 $('.sel1').selectpicker();
document.getElementById("add_en").onclick = function() {
    // counter += 1;
        var packing = $('#groups-select');
        var clone = packing.clone();
        clone.appendTo('#form-select');
        // clone.attr('id', 'sel1_' + i);
        clone.find('.bootstrap-select').replaceWith(function() { return $('select', this); });
         clone.find('select').selectpicker();

}
$("#remove_date").click(function () {
            // i--;
           var date = $("#datepicker").val();
             Swal.fire({
        title: 'ยืนยันการเปลี่ยนแปลงข้อมูล',
        text: "คุณต้องการลบวันที่นัดหมายใช่หรือไม่ ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
            $.ajax({
            type: 'POST',
            url: '/api/sharktank-delete/date_appointment',
            dataType: "json",
            data: {'date' : date},
            success: function(response){
                if(response.status == "success"){
                    Swal.fire('บันทึกรายการสำเร็จ',response.message,'success').then(function(){ 
                    location.reload();
                       });
                }
                
               
    }
        });
}
});

        })

$("#form-select").on("click", "#remove_en", function () {
    if(document.querySelectorAll("#groups-select").length > 1){
            // i--;
           var en_id = $(this).closest("#groups-select").find('.sel1 option:selected').val();
             Swal.fire({
        title: 'ยืนยันการเปลี่ยนแปลงข้อมูล',
        text: "คุณต้องการลบผู้สมัครคนดังกล่าวใช่หรือไม่ ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
            $.ajax({
            type: 'POST',
            url: '/api/sharktank-delete/enid_appointment',
            dataType: "json",
            data: {'en_id' : en_id},
            success: function(response){
                if(response.status == "success"){
                    Swal.fire('บันทึกรายการสำเร็จ',response.message,'success').then(function(){ 
                    location.reload();
                       });
                }
                
               
    }
        });
}
});

    }
    else{
        alert("จำเป็นต้องกรอกข้อมูลอย่างน้อย 1 ช่อง");
    }
        })

 var today = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
    $('#datepicker').datepicker({
            uiLibrary: 'bootstrap4',
            iconsLibrary: 'fontawesome',
           format: "yyyy-mm-dd",
            // minDate: today
        });
     
$( "#form_appointment" ).submit(function( event ) {
//   alert( "Handler for .submit() called." );

// alert(JSON.stringify(values[1]));
var loop = 0;
const list_enid = [];
  event.preventDefault();
  $('.sel1').map(function() {
        if(this.value !== undefined){
            if(childCount <= loop)
                list_enid.push(this.value);
         loop++;
    }
   
});
if(list_enid){
var date_appointment = $('#datepicker').val();
 
    Swal.fire({
        title: 'ยืนยันข้อมูลการนัดหมายผู้สมัคร',
        text: "คุณได้ตรวจสอบข้อมูลผู้สมัครเรียบร้อยถูกต้องแล้วใช่หรือไม่ ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){

            $.ajax({
            type: 'POST',
            url: '/api/sharktank-insert/appointment',
            dataType: "json",
            data: {'en_id' : list_enid,'date' : date_appointment },
            success: function(response){
                output = "";
                if(response.status == "success"){
                  //  foreach(d)
                    // .en_id
                    for (let key in response.data) {
                        output += response.data[key][0].message + '<br>';
                    }
                    Swal.fire('บันทึกรายการสำเร็จ',output,'success').then(function(){ 
                    location.reload();
                       });
                }
                
               
    }
        });
}
});
}
});

// $( ".sel1" ).change(function() {
//     var key = $(this).val().split(",")
//     var date_appointment = $('#datepicker').val();

// //      Swal.fire({
// //         title: 'ยืนยันการเปลี่ยนแปลงข้อมูลการนัดหมายผู้สมัคร',
// //         text: "คุณได้ตรวจสอบข้อมูลผู้สมัครเรียบร้อยถูกต้องแล้วใช่หรือไม่ ?",
// //         icon: 'warning',
// //         showCancelButton: true,
// //         confirmButtonColor: '#3085d6',
// //         cancelButtonColor: '#d33',
// //         confirmButtonText: 'ยืนยัน',
// //         showLoaderOnConfirm: true,
// //         cancelButtonText: 'ยกเลิก'
// //         }).then((result) => {
// //         if (result.isConfirmed){
// //             $.ajax({
// //             type: 'POST',
// //             url: '/admin_shark/api/sharktank-update/appointment',
// //             dataType: "json",
// //             data: {'id' : key[0],'en_id' : key[1],'date' : date_appointment },
// //             success: function(response){
// //                 if(response.status == "success"){
// //                     Swal.fire('บันทึกรายการสำเร็จ','success').then(function(){ 
// //                     // location.reload();
// //                        });
// //                 }
                
               
// //     }
// //         });
// // }
// // });
// });
// (function () {
//   var previous;

//     $(".sel1").on('focus', function () {
//         // Store the current value on focus and on change
//         previous = this.value;
       
//     }).change(function() {
//         // Do something with the previous value after the change
//         console.log(previous + "pre");

//         // Make sure the previous value is updated
//         // previous = this.value;

//         console.log(this.value + "next");

//         // var before_en_id = previous;
//         // var after_en_id =  this.value;
//         // var group_id = '<?=$_POST["id"]?>';
//         // Swal.fire({
//         //     title: 'ยืนยันการเปลี่ยนแปลงข้อมูลการนัดหมายผู้สมัคร',
//         //     text: "คุณได้ตรวจสอบข้อมูลผู้สมัครเรียบร้อยถูกต้องแล้วใช่หรือไม่ ?",
//         //     icon: 'warning',
//         //     showCancelButton: true,
//         //     confirmButtonColor: '#3085d6',
//         //     cancelButtonColor: '#d33',
//         //     confirmButtonText: 'ยืนยัน',
//         //     showLoaderOnConfirm: true,
//         //     cancelButtonText: 'ยกเลิก'
//         //     }).then((result) => {
//         //     if (result.isConfirmed){
//         //         $.ajax({
//         //         type: 'POST',
//         //         url: '/api/sharktank-update/appointment',
//         //         dataType: "json",
//         //         data: {'before_en_id' : before_en_id,'after_en_id' : after_en_id,'group_id' : group_id},
//         //         success: function(response){
//         //             if(response.status == "success"){
//         //                 Swal.fire('บันทึกรายการสำเร็จ','success').then(function(){ 
//         //                 location.reload();
//         //                 });
//         //             }
                                
                            
//         //             }
//         //                 });
//         //         }
//         //         });

//     });
//     // })();

// (function () {
//     var previous;

//     $("select").on('focus', function () {
//         // Store the current value on focus and on change
//         previous = $( "select option:selected" ).text();
//     }).change(function() {
//         // Do something with the previous value after the change
//         console.log(previous);

//         // Make sure the previous value is updated
//         previous = this.value;

//         alert(previous);
//     });
// })();
</script>
                               