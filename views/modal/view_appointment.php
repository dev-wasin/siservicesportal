<?php 

$info_approved = $db->get_noneaudition();
$datecurrent = (isset($_POST["date"]) ? $_POST["date"] : date("Y-m-d"))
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
                             <input id="datepicker" width="276" name="date_appointment" /><br />
                                <form class="needs-validation" novalidate id="form_appointment">
                                    <div id="form-select">
                                       
                                        <div class="form-row" id="groups-select">
                                              <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12">
                                                <label for="validationCustom01" class="label_en">นัดหมายผู้ออดิชั่น</label>
                                                <div class="input-group mb-3">
                                                    <select class="form-control sel1" id="sel1" name="en[]" data-live-search="true">
                                                       <?php while($row = $info_approved->fetch(PDO::FETCH_ASSOC)) {?>
                                                        <option value="<?=$row['en_id']?>"><?=mb_substr($row['en_id'].'-'.$row['business_name'].'...',0,40,"utf-8");?> </option>
                                                    <?php } ?>
                                                    </select>
                                                     <div class="input-group-prepend">
                                                                    <button type="button" class="btn btn-outline-danger" id="remove_en"> ลบ</button>
                                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                         </div>
                                          
                                            <div class="modal-footer">
        <button type="submit" class="btn btn-success" id="add_en" >บันทึก</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
        <div id="button-approved"></div>
      </div>
                                                       </form>
                                       
                                </div>
   
                              
                              
                              <script>
    
// var i = 1;
 $('.sel1').selectpicker();
document.getElementById("add_en").onclick = function() {
    // counter += 1;
        var packing = $('#groups-select');
        var clone = packing.clone();
        clone.appendTo('#form-select');
        // clone.attr('id', 'sel1_' + i);
        clone.find('.bootstrap-select').replaceWith(function() { return $('select', this); });
         clone.find('select').selectpicker();

//     $cloned.appendTo('#form-select');
// $cloned.find('.bootstrap-select').replaceWith(function() { return $('select', this); });
// $('.selectpicker').selectpicker('refresh');


   $(`.label_en:eq(${i})`).text("นัดหมายผู้ออดิชั่น");
      // i++;
    //console.log(i);
   console.log($('#groups-select').length);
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

 var today = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
    $('#datepicker').datepicker({
            uiLibrary: 'bootstrap4',
            iconsLibrary: 'fontawesome',
            format: 'yyyy-mm-dd',
            value:  '<?=$datecurrent?>'//new Date().toISOString().slice(0, 10)
            // minDate: today
        });
       
$( "#form_appointment" ).submit(function( event ) {
//   alert( "Handler for .submit() called." );

// alert(JSON.stringify(values[1]));
const list_enid = [];
  event.preventDefault();
//   $('.sel1').map(function() {
//     list_enid.push(this.value);
// });
$('.sel1').map(function() {
   
        if(this.value !== undefined){
            list_enid.push(this.value);
    }
   
});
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
                
               
    }
        });
}
});

});

//  $('#datepicker').datepicker({
//             uiLibrary: 'bootstrap4'
//         });
</script>
                               