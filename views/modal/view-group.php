<?php 
$info_approved = $db->get_approved();
$info_nonegroup = $db->get_nonegroup();
$info_groups = $db->get_bygroup($_POST["id"]);
$i = 0;
$group_array = array();
$approved_array = array();
$group_name = "";
$option = "";
while($info_group = $info_groups->fetch(PDO::FETCH_ASSOC)) {
    array_push($group_array ,$info_group);
    $group_name = $info_group["group_name"];
    $group_id = $info_group["group_id"];
}
while($row = $info_approved->fetch(PDO::FETCH_ASSOC)) {
    array_push($approved_array,$row);        
}
while($row = $info_nonegroup->fetch(PDO::FETCH_ASSOC)) {
    //array_push($nonegroup_array,$row);     
     $option .= "<option value='".$row['en_id']."'>".mb_substr($row['en_id'].'-'.$row['business_name'].'...',0,40,"utf-8")."</option>";
}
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
        <h5 class="modal-title" id="exampleModalLabel">กลุ่ม <?=$group_name?></h5>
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
                                
                            <p class="d-inline float-right"><button type="button" class="btn btn-success" id="add_en"> เพิ่ม</button></p><br />
                            <label>ชื่อกลุ่ม</label>
                             <input id="group_name" class="form-control" width="276" name="group_name" value="<?=$group_name?>"readonly/><br />

                            <label>ลิงก์กลุ่ม</label>
                             <input id="group_link" class="form-control" width="276" name="group_link" value="https://admin.sharktankthailand.com/group/<?=$_POST["id"]?>"readonly/><br />
                                <form class="needs-validation" novalidate id="form_group">
                                    <div id="form-select">
                                       <?php foreach($group_array as $info_group) { $i++?>
                                        <div class="form-row" id="groups-select">
                                              <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12">
                                                <label for="validationCustom01" class="label_en">ชื่อธุรกิจ</label>
                                                <div class="input-group mb-6">
                                                    <select class="form-control sel1" id="sel1" name="en[]" data-live-search="true">
                                                       <?php foreach($approved_array as $row) {?>
                                                        <option value="<?=$row['en_id']?>"  <?=($info_group["id_audition"] == $row['en_id'] ? "selected" : "")?>><?=mb_substr($row['en_id'].'-'.$row['business_name'].'...',0,40,"utf-8");?> </option>
                                                    <?php } ?>
                                                    </select>
                                                     <div class="input-group-prepend">
                                                                    <button type="button" class="btn btn-outline-danger" id="remove_en"> ลบ</button>
                                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                            <?php 
                                        } ?>
                                         </div>
                                          
                                            <div class="modal-footer">
        <button type="submit" class="btn btn-success" >เพิ่มข้อมูล</button>
          <!-- <button type="button" class="btn btn-info" id="email_verity" >ส่งอีเมล</button> -->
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
    var packing = $('#groups-select');
    var clone = packing.clone();

    // clone.fine('.sel1 option').remove()
    

    clone.appendTo('#form-select');
    clone.find('select').html("");
    clone.find('select').append("<?=$option?>");
    clone.find('.bootstrap-select').replaceWith(function() { return $('select', this); });
    clone.find('select').selectpicker();
    
    // clone.find('select option').html("<?=$option?>")
    $(`.label_en:eq(${i})`).text("ชื่อธุรกิจ");

    // var c = els[0].childElementCount;
    // console.log($('.sel1').val());
    //console.log(i);
//    console.log($('#groups-select').length);
}
$("#form-select").on("click", "#remove_en", function () {
    if(document.querySelectorAll("#groups-select").length > 1){
            // console.log($(this).parents().find("# option:selected").html());
            //  console.log($(this).closest("#groups-select").find('.sel1 option:selected').val());
            // i--;
            // i--;
            // var test = $(this).querySelector("#sel1");
            // console.log(test.options[test.selectedIndex].value);
           var en_id = $(this).closest("#groups-select").find('.sel1 option:selected').val();
           //  console.log($(this).parents(".input-group mb-6").parents(".form-control sel1"));
             Swal.fire({
        title: 'ยืนยันการเปลี่ยนแปลงข้อมูล',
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
            url: '/api/sharktank-delete/enid_group',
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


// $(function () {
    var previous;

    $(".sel1").on('focus', function () {
        // Store the current value on focus and on change
        previous = this.value;
        // console.log(previous);
    }).change(function() {
        // Do something with the previous value after the change
    //    console.log(previous);

        // Make sure the previous value is updated
        previous = this.value;
        console.log(previous);

        var before_en_id = previous;
        var after_en_id =  this.value;
        console.log(before_en_id + ' ' +after_en_id );
        var group_id = '<?=$_POST["id"]?>';
        Swal.fire({
            title: 'ยืนยันการเปลี่ยนแปลงข้อมูลการนัดหมายผู้สมัคร',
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
                url: '/api/sharktank-update/group',
                dataType: "json",
                data: {'before_en_id' : before_en_id,'after_en_id' : after_en_id,'group_id' : group_id},
                success: function(response){
                    if(response.status == "success"){
                        Swal.fire('บันทึกรายการสำเร็จ','success').then(function(){ 
                        location.reload();
                        });
                    }
                                
                            
                    }
                        });
                }
                });

    });
  const childCount = $('.sel1').length;

console.log(childCount);
    $( "#form_group" ).submit(function( event ) {
//   alert( "Handler for .submit() called." );
// console.log("test");
// // alert(JSON.stringify(values[1]));
  event.preventDefault();
const list_enid = [];
var group_id = '<?=$group_id?>';

var loop = 0;
 $('.sel1').map(function() {
   
        if(this.value !== undefined){
         if(childCount <= loop)
            list_enid.push(this.value);
         loop++;
    }
   
});
// var group_name = $('#groups_name').val();
 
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
            url: '/api/sharktank-insert/into_group',
            dataType: "json",
            data: {'en_id' : list_enid,'group_id' : group_id },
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
// })();

</script>
                               