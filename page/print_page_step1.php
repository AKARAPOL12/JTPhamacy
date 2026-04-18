<?php 
include('connect.php');
?>
<h3>ตรวจสอบข้อมูลคนไข้</h3>
<hr>
<div class="container-fluid">
    <div class="row">
        <!-- <div class="col-12">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">ค้นหาข้อมูล</label>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">เลข HN</th>
                            <th scope="col">ชื่อลูกค้า</th>
                            <th scope="col">เบอร์โทรศัพท์</th>
                            <th scope="col">วันที่อัพเดทข้อมูล</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>x-xxx-xxxx-xx-xxx</td>
                            <td>Otto</td>
                            <td>xxxxxxxxxxx</td>
                            <td><span class="badge rounded-pill bg-light border text-dark" role="button">เลือก</span>
                                <span class="badge rounded-pill bg-secondary border" role="button"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                    aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>x-xxx-xxxx-xx-xxx</td>
                            <td>Thornton</td>
                            <td>xxxxxxxxxxx</td>
                            <td><span class="badge rounded-pill bg-light border text-dark" role="button">เลือก</span>
                                <span class="badge rounded-pill bg-secondary border" role="button"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"queue_num
                                    aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div> -->
        <?php 
         $sql = "SELECT * FROM `phamacy_queue` WHERE `time_queue_upd` LIKE '%".date('Y-m-d')."%'";
         $query = mysqli_query($con,$sql);
         $num = mysqli_num_rows($query);
        ?>
        <div class="col-12 my-2">
            <button class="btn btn-light w-100 h-100 border py-2 position-relative" id="queue">รายชื่อคนไข้รอคิว
                <span class="position-absolute top-0 start-100 py-2 px-3 translate-middle badge rounded-pill bg-danger" id="numqueue">
                    <?=$num?>
                    <span class="visually-hidden">unread messages</span>
                </span>
            </button>
    <input type="hidden" name="queue_num" id="queue_num" value="<?=$num?>">
        </div>
        <div class="col-6">
            <button class="btn btn-light w-100 h-100 py-2" style="background:#D6EAF8" id="cusold">คนไข้เก่า</button>
        </div>
        <div class="col-6">
            <button class="btn btn-light w-100 h-100 py-2" style="background:#D1F2EB" id="cusnew">คนไข้ใหม่</button>
        </div>
        <script>
             
                function cusqueue_tbl(){
                    $.ajax({
                                              url: "page/action.php?case=cusqueue_tbl",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#cusqueue_tbl').html(data);      
                                              }
                                          });
                }
                function cusqueue_accordian(){
                    $.ajax({
                                              url: "page/action.php?case=cusqueue_accordian",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#cusqueue_accordian').html(data);      
                                              }
                                          });
                }
        </script>
        <script>
        $('#queue').click(function() {
            $('#pagequeue').show();
            $('#pageold').hide();
            $('#pagenew').hide();
            cusqueue_tbl();
            cusqueue_accordian();
        })
        $('#cusold').click(function() {
            $('#pageold').show();
            $('#pagenew').hide();
            $('#pagequeue').hide();
        })
        $('#cusnew').click(function() {
            $('#pageold').hide();
            $('#pagenew').show();
            $('#pagequeue').hide();
        })
        </script>
        <div class="col-12 mt-3" id="pagequeue" style="display:none;">
            <div class="table-responsive responsive1 d-none d-md-block">
                <table class="table text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">เลข HN</th>
                            <th scope="col">ชื่อลูกค้า</th>
                            <th scope="col">วัน/เวลา</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody id="cusqueue_tbl">
                        <!-- <tr>
                            <th scope="row">1</th>
                            <td>x-xxx-xxxx-xx-xxx</td>
                            <td>Otto</td>
                            <td>2024-01-11 13:00</td>
                            <td><span class="badge rounded-pill bg-light border text-dark" role="button">เลือก</span>
                                <span class="badge rounded-pill bg-secondary border" role="button"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                    aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>x-xxx-xxxx-xx-xxx</td>
                            <td>Thornton</td>
                            <td>2024-01-11 13:00</td>
                            <td><span class="badge rounded-pill bg-light border text-dark" role="button"><i
                                        class="fa-solid fa-circle-check text-success"></i> จ่ายยาแล้ว</span></td>
                        </tr> -->
                    </tbody>
                </table>
            </div>
            <script>

            </script>
            <div class="accordion mt-3 d-lg-none d-md-none" style="padding-left:10px;" id="cusqueue_accordian">
                <!-- <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Otto <span class="badge rounded-pill bg-light border text-dark mx-2"
                                role="button">เลือก</span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>เลข HN :</strong> xxxxxxxxxxxx <br>
                            <strong>ชื่อ :</strong> xxx xxxxxx <br>
                            <strong>เบอร์โทรศัพท์ :</strong> xxx-xxxxx-xxx <br>
                            <strong>เวลาที่เข้าใช้บริการ :</strong> xxxx-xx-xx xx:xx <br>
                            <strong>สถานะ :</strong> รอจ่ายยา
                            <span class="badge rounded-pill bg-secondary border" role="button"
                                data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Thornton <span class="badge rounded-pill bg-light border text-dark mx-2" role="button"><i
                                    class="fa-solid fa-circle-check text-success"></i> จ่ายยาแล้ว</span>
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>เลข HN :</strong> xxxxxxxxxxxx <br>
                            <strong>ชื่อ :</strong> xxx xxxxxx <br>
                            <strong>เบอร์โทรศัพท์ :</strong> xxx-xxxxx-xxx <br>
                            <strong>เวลาที่เข้าใช้บริการ :</strong> xxxx-xx-xx xx:xx <br>
                            <strong>สถานะ :</strong> <span class="badge rounded-pill bg-light border text-dark mx-2"
                                role="button"><i class="fa-solid fa-circle-check text-success"></i> จ่ายยาแล้ว</span>
                        </div>
                    </div>
                </div> -->
            </div>


        </div>
        <div class="col-12" id="pageold" style="display:none;">
            <hr>
            <form action="" method="post" id="search_hn_queue">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="customer_hn" name="customer_hn" placeholder="Password">
                <label for="customer_hn">HN</label>
            </div>
            <button class="btn btn-primary my-2 w-100" id="searchhnbtn" type="submit">ค้นหาข้อมูล</button>
            </form>
            <script>
            $("#search_hn_queue").on('submit', (function(e) {
    e.preventDefault();
    $.ajax({
        url: "page/action.php?case=search_hn_queue",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $('#searchhnbtn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
                );
        },
        success: function(data) {
            $('#searchhnbtn').html(
                'ค้นหาข้อมูล'
                );
                $('#customerqueue').html(data);
        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
        </script>
            <div id="customerqueue">
           
            </div>
        
        </div>


<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasRightLabel"></h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    ...
  </div>
</div>
        <div class="col-12" id="pagenew" style="display:none;">
            <hr>
            <div class="col-md-12">
<form action="" method="post" id="addcustomer_form">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="customer_hn" name="customer_hn" placeholder="Password">
                <label for="customer_hn">เลข HN</label>
            </div>
            <hr>
            <input type="radio" id="customer_prename" name="customer_prename" value="นาย"> นาย <input type="radio"
                id="customer_prename" name="customer_prename" value="นางสาว"> นางสาว <input type="radio"
                id="customer_prename" name="customer_prename" value="นาง"> นาง <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กชาย"> เด็กชาย <input type="radio" id="customer_prename"
                name="customer_prename" value="เด็กหญิง"> เด็กหญิง <input type="radio" id="customer_prename"
                name="customer_prename" value="พระ"> พระ
                <hr>
    <div class="row">
         <div class="col-6">
                <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Password">
                <label for="customer_name">ชื่อลูกค้า</label>
            </div>
                </div>
                <div class="col-6">
                <div class="form-floating my-2  ">
                <input type="text" class="form-control" id="customer_tel" name="customer_tel" placeholder="Password">
                <label for="customer_tel">เบอร์โทรศัพท์</label>
            </div>
                </div>
    </div>
               
           
           
            <button class="btn btn-primary my-2 w-100" id="addcustomerbtn" type="submit">เพิ่มข้อมูล</button>
</form>
        </div>
        <script>
            $("#addcustomer_form").on('submit', (function(e) {
    e.preventDefault();
    $.ajax({
        url: "page/action.php?case=addcustomer_form_to_queue",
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
            $.ajax({
                url: "page/print_page_step1.php",
                type: "POST",
                cache: false,
                success: function(data) {
                    $('.page_step').html(data);
                }
            });

        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
        </script>
        </div>
    </div>
</div>
<style>
.table-responsive {
    height: 400px;
    overflow: scroll;

}
</style>