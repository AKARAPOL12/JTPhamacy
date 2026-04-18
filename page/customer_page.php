<div class="container">
    <div class="row">
        <div class="col-md-12">
<form action="" method="post" id="addcustomer_form">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="customer_hn" name="customer_hn" placeholder="Password">
                <label for="customer_hn">เลข HN</label>
            </div>
            <input type="radio" id="customer_prename" name="customer_prename" value="นาย"> นาย <input type="radio"
                id="customer_prename" name="customer_prename" value="นางสาว"> นางสาว <input type="radio"
                id="customer_prename" name="customer_prename" value="นาง"> นาง <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กชาย"> เด็กชาย <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กหญิง"> เด็กหญิง <input type="radio" id="customer_prename"
                name="customer_prename" value="พระ"> พระ
            <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Password">
                <label for="customer_name">ชื่อลูกค้า</label>
            </div>
            <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_tel" name="customer_tel" placeholder="Password">
                <label for="customer_tel">เบอร์โทรศัพท์</label>
            </div>
            <button class="btn btn-primary my-2 w-100" id="addcustomerbtn" type="submit">เพิ่มข้อมูล</button>
        </div>
        <script>
            $("#addcustomer_form").on('submit', (function(e) {
    e.preventDefault();
    $.ajax({
        url: "page/action.php?case=addcustomer_form",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $('#addcustomerbtn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
                );
        },
        success: function(data) {
            $('#addcustomerbtn').removeClass('btn-primary');
            $('#addcustomerbtn').addClass('btn-light');
            $('#addcustomerbtn').html(
                '<i class="fa-solid fa-circle-check text-success"></i> บันทึกข้อมูลสำเร็จ');
            setTimeout(requeue, 1000);

            function requeue() {
                document.getElementById("addcustomer_form").reset();
                $("#addcustomerbtn").html('เพิ่มข้อมูล');
                $('#addcustomerbtn').addClass('btn-primary');
                $('#addcustomerbtn').removeClass('btn-light');
                customer_tbl();
            }

        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
        </script>
        <div class="col-md-12">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="myInput_customer" placeholder="Password">
                <label for="myInput_customer">ค้นหาข้อมูล</label>
            </div>
            </form>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">เลข HN</th>
                            <th scope="col">ชื่อลูกค้า</th>
                            <th scope="col">เบอร์โทรศัพท์</th>
                            <th scope="col">วันที่อัพเดทข้อมูล</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody id="customer_tbl">
                      
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
  $("#myInput_customer").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#customer_tbl tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasRightLabel">Offcanvas right</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="customer_page_formedit">
    ...
  </div>
</div>
<script>
     customer_tbl();
                function customer_tbl(){
                    $.ajax({
                                              url: "page/action.php?case=customer_tbl",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#customer_tbl').html(data);      
                                              }
                                          });
                }
</script>
<style>
.table-responsive {
    height: 350px;
    overflow: scroll;

}
</style>