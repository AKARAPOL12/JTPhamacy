<?php 
include('connect.php');
$sql = "SELECT * FROM `phamacy_customer` WHERE `customer_id` = '".$_GET['customer_id']."'";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
<form action="" method="post" id="editcustomer_form">
            <div class="form-floating my-2">
                <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="<?=$row['customer_id']?>" placeholder="Password">
                <input type="text" class="form-control" id="customer_hn" name="customer_hn" value="<?=$row['customer_hn']?>" placeholder="Password">
                <label for="customer_hn">เลข HN</label>
            </div>
            <input type="radio" id="customer_prename" name="customer_prename" value="นาย" <?php if($row['customer_prename'] == 'นาย'){echo 'checked';}?>> นาย <input type="radio"
                id="customer_prename" name="customer_prename" value="นางสาว" <?php if($row['customer_prename'] == 'นางสาว'){echo 'checked';}?>> นางสาว <input type="radio"
                id="customer_prename" name="customer_prename" value="นาง" <?php if($row['customer_prename'] == 'นาง'){echo 'checked';}?>> นาง <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กชาย" <?php if($row['customer_prename'] == 'เด็กชาย'){echo 'checked';}?>> เด็กชาย <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กหญิง" <?php if($row['customer_prename'] == 'เด็กหญิง'){echo 'checked';}?>> เด็กหญิง <input type="radio" id="customer_prename"
                name="customer_prename" value="พระ" <?php if($row['customer_prename'] == 'พระ'){echo 'checked';}?>> พระ
            <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?=$row['customer_name']?>" placeholder="Password">
                <label for="customer_name">ชื่อลูกค้า</label>
            </div>
            <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_tel" name="customer_tel" value="<?=$row['customer_tel']?>" placeholder="Password">
                <label for="customer_tel">เบอร์โทรศัพท์</label>
            </div>
            <button class="btn btn-warning my-2 w-100" id="editcustomerbtn" type="submit">แก้ไขข้อมูล</button>
        </div>
        <script>
            $("#editcustomer_form").on('submit', (function(e) {
    e.preventDefault();
    $.ajax({
        url: "page/action.php?case=editcustomer_form",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $('#editcustomerbtn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
                );
        },
        success: function(data) {
            $('#editcustomerbtn').removeClass('btn-primary');
            $('#editcustomerbtn').addClass('btn-light');
            $('#editcustomerbtn').html(
                '<i class="fa-solid fa-circle-check text-success"></i> บันทึกข้อมูลสำเร็จ');
            setTimeout(requeue, 1000);

            function requeue() {
                customer_tbl();
                $('[data-bs-dismiss="offcanvas"]').click();
            }

        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
        </script>
        