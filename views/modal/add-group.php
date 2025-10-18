<?php 
$info_approved = $db->get_nonegroup();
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
        <h5 class="modal-title" id="exampleModalLabel">สร้างกลุ่มผู้เข้าออดิชั่น</h5>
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
                            <label>ชื่อกลุ่ม</label>
                             <input type="text" class="form-control col-3"  name="groups_name" id="groups_name" /><br />
                                <form class="needs-validation" id="form_group" novalidate >
                                    
                                       
                                        <div class="form-row" id="groups-select">
                                              <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                <label for="validationCustom01" class="label_en">ชื่อธุรกิจ</label>
                                                <div class="input-group mb-3">
                                             <select class="form-control sel1 mb-2" id="sel1" name="en[]" data-live-search="true">
                                                       <?php while($row = $info_approved->fetch(PDO::FETCH_ASSOC)) {?>
                                                        <option value="<?=$row['en_id']?>"><?=mb_substr($row['en_id'].'-'.$row['business_name'].'...',0,40,"utf-8");?> </option>
                                                    <?php } ?>
                                                    </select>
                                            <div class="input-group-append">
                                              <button type="button" class="btn btn-outline-danger" id="remove_en"> ลบ</button>
                                            </div>
                                            </div>
                                            </div>
                                            </div>
                                            <div id="form-select">
                                         </div>
                                          
                                            <div class="modal-footer">
        <button type="submit" class="btn btn-success" >บันทึก</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
        <div id="button-approved"></div>
      </div>
                                                       </form>
                                       
                                </div>
   
                              
                              
                              <script>
    $( document ).ready(function() {
  $('.sel1').selectpicker();
});
var i = 1;

document.getElementById("add_en").onclick = function() {
    // var form = document.getElementById("form-select");
    // var select_box = $('#groups-select').clone().appendTo(form);

       // counter += 1;
        var packing = $('#groups-select');
        var clone = packing.clone();
        clone.appendTo('#form-select');
        // clone.attr('id', 'groups-select' + i);
         clone.find('.bootstrap-select').replaceWith(function() { return $('select', this); });
         clone.find('select').selectpicker();
   
   $(`.label_en:eq(${i})`).text("ชื่อธุรกิจ " + (i+1) );
      i++;
}

$("#form-select").on("click", "#remove_en", function () {
    if(document.querySelectorAll("#groups-select").length > 1){
            $(this).parents("#groups-select").remove();
            i--;
    }
    else{
        alert("จำเป็นต้องกรอกข้อมูลอย่างน้อย 1 ช่อง");
    }
        })

$( "#form_group" ).submit(function( event ) {
//   alert( "Handler for .submit() called." );
// console.log("test");
// // alert(JSON.stringify(values[1]));
const list_enid = [];
  event.preventDefault();
  $('.sel1').map(function() {
    if(this.value !== undefined)
        list_enid.push(this.value);
    
    
});
var group_name = $('#groups_name').val();
 
    Swal.fire({
        title: 'ยืนยันข้อมูลสร้างกลุ่มผู้สมัคร',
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
            url: '/api/sharktank-insert/group',
            dataType: "json",
            data: {'en_id' : list_enid,'group_name' : group_name },
            success: function(response){
                console.log(response);
                output = "";
                if(response.status == "success"){
                  //  foreach(d)
                    // .en_id
                    for (let key in response.data) {
                        // console.log(key, '=>', response.data[key].message)
                        output += response.data[key][0].message + '<br>';
                    }
                    // console.log(JSON.stringify(output));
                    Swal.fire('บันทึกรายการสำเร็จ',output,'success').then(function(){ 
                    location.reload();
                       });
                }
                else{
                     Swal.fire('บันทึกรายการไม่สำเร็จสำเร็จ',response.message,'error').then(function(){ 
                    location.reload();
                       });
                }
                
               
    }
        });
}
});

});
</script>
                               