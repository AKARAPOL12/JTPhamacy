<?php 
include('connect.php');
?>
 
<div class="row">
    <div class="col-6 text-start">
    <h3>เลือกตัวยาก่อนออกฉลาก </h3>
    </div>
    <div class="col-6 text-end">
        <h6 class="mt-3" id="shownamecustomer">ชื่อคนไข้ : xxxx xxxxx #HN : xxxxxxxx</h6>
        <script>
    $('#shownamecustomer').html('ชื่อคนไข้ : '+$('#print_form #customer_name').val()+' #HN : '+$('#print_form #customer_hn').val()+'');
</script>
    </div>
<hr>
<div class="accordion" id="accordionExample">
<?php 
                $sql_confirm = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."'";
                $query_confirm = mysqli_query($con,$sql_confirm);
                $num_confirm = mysqli_num_rows($query_confirm);
                while($row_confirm = mysqli_fetch_array($query_confirm)){
                    $_GET['pill_id'] .= ','.$row_confirm['pill_id'].'' ;
                }
                if($num_confirm > 0){?>
                
                <script>
                    $('#next').prop('disabled',false);
                </script>
                <?php
                }else{
                    ?>
                    <script>
                    $('#next').prop('disabled',true);
                </script>
                <?php
                }
                $exp = explode(',',$_GET['pill_id']);
                for($i = 1;$i < count($exp);$i++){
                    $sql = "SELECT * FROM `phamacy_pill` INNER JOIN phamacy_type_pill ON phamacy_type_pill.type_pill_id = phamacy_pill.type_pill_id WHERE phamacy_pill.`pill_id` = '".$exp[$i]."'";
                    $query = mysqli_query($con,$sql);
                    $row = mysqli_fetch_array($query);
                    $sql_confirm = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."' AND `pill_id` = '".$exp[$i]."'";
                    $query_confirm = mysqli_query($con,$sql_confirm);
                    $num_confirm = mysqli_num_rows($query_confirm);
                    if($num_confirm > 0){
                        $row = mysqli_fetch_array($query_confirm);
                    }
                   
                    if($row['pill_symptom'] != '' || $row['pill_timehour'] != ''){
                        echo "
                        <script>
                        $('#moreeat_form".$row['pill_id']."').show();
                        $('#more_eat_close".$row['pill_id']."').show();
                        $('#more_eat".$row['pill_id']."').hide();
                        </script>
                        ";
                    }
                    if($row['pill_notemore'] != ''){
                        echo "
                        <script>
                        $('#pill_notemore_div".$row['pill_id']."').show();
                                        $('#btn_notemore".$row['pill_id']."').removeClass('btn-light');
                                        $('#btn_notemore".$row['pill_id']."').addClass('btn-secondary');
                                        </script>
                        ";
                    }
                    
                    $exp_met = explode(',',$row['pill_method']);
                    $exp_note = explode(',',$row['pill_note']);
                    for($o = 0; $o < count($exp_met) ; $o++){
                        if($exp_met[$o] == 'ก่อนอาหาร 30 นาที'){
                            echo '
                            <script>
                            $("#btn_met1'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met1'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'หลังอาหาร 30 นาที'){
                            echo '
                            <script>
                            $("#btn_met2'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met2'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'หลังอาหารทันที'){
                            echo '
                            <script>
                            $("#btn_met3'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met3'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'เช้า'){
                            echo '
                            <script>
                            $("#btn_met4'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met4'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'กลางวัน'){
                            echo '
                            <script>
                            $("#btn_met5'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met5'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'เย็น'){
                            echo '
                            <script>
                            $("#btn_met6'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met6'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_met[$o] == 'ก่อนนอน'){
                            echo '
                            <script>
                            $("#btn_met7'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_met7'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }
                    }
                    for($o = 0; $o < count($exp_note) ; $o++){
                        if($exp_note[$o] == 'ทานแล้ววิงเวียนศรีษะ'){
                            echo '
                            <script>
                            $("#btn_note1'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_note1'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_note[$o] == 'ทานแล้วง่วง'){
                            echo '
                            <script>
                            $("#btn_note2'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_note2'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_note[$o] == 'ทานติดต่อกันจนหมด'){
                            echo '
                            <script>
                            $("#btn_note3'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_note3'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }elseif($exp_note[$o] == 'หยุดยาเมื่อหมดอาการ'){
                            echo '
                            <script>
                            $("#btn_note4'.$row['pill_id'].'").removeClass("btn-light");
                            $("#btn_note4'.$row['pill_id'].'").addClass("btn-secondary");
                            </script>';
                        }
                    }
                    ?>
    <div class="accordion-item" id="ac<?=$row['pill_id']?>">
        <h2 class="accordion-header" id="headingTwo<?=$row['pill_id']?>">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwo<?=$row['pill_id']?>" aria-expanded="false" aria-controls="collapseTwo">
                <?=$row['pill_name']?> 
                
                <?php 
                 $sql_confirm = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."' AND pill_id = '".$row['pill_id']."'";
                 $query_confirm = mysqli_query($con,$sql_confirm);
                 $num_confirm = mysqli_num_rows($query_confirm);
                ?>
                <?php if($num_confirm > 0){?>
                    <span class="badge rounded-pill bg-light border text-dark mx-2" role="button">
                    <i class="fa-solid fa-circle-check text-success"></i> ยืนยันเสร็จสิ้น
                </span>
                <script>
                    $('#next').prop('disabled',false);
                </script>
                    <?php }else{?>
                <span class="badge rounded-pill bg-light border text-dark mx-2" role="button" id="confirmpill<?=$row['pill_id']?>" <?php if($row['pill_seed'] == ''){?> style="display:none;" <?php }?> onclick="confirmpill('<?=$row['pill_name']?>','<?=$row['type_pill_name']?>','<?=$row['pill_intenseness']?>','<?=$row['pill_id']?>')">
                     ยืนยันข้อมูล
                </span>
                <?php }?>
                <span class="badge rounded-pill bg-danger border mx-1" role="button" onclick="removethis(<?=$row['pill_id']?>)"> นำออก</span>
            </button>
        </h2>
        <div id="collapseTwo<?=$row['pill_id']?>" class="accordion-collapse collapse" aria-labelledby="headingTwo"
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <strong>ประเภท :</strong> <?=$row['type_pill_name']?>  <br>
                <strong>ชื่อ :</strong> <?=$row['pill_name']?> 
                <hr>
                <strong><b class="text-danger">* </b>จำนวนเม็ด:</strong> 
                <div class="form-floating mb-3">
  <input type="tel" class="form-control" id="pill_seed<?=$row['pill_id']?>" value="<?=$row['pill_seed']?>" placeholder="name@example.com">
  <label for="floatingInput">เม็ด</label>
</div>
<script>
    $('#pill_seed<?=$row['pill_id']?>').keyup(function(){
        if($('#pill_seed<?=$row['pill_id']?>').val() != ''){
            $('#confirmpill<?=$row['pill_id']?>').show();
        }else{
            $('#confirmpill<?=$row['pill_id']?>').hide();
        }
    });
</script>

<hr>
                <strong>วิธีใช้:</strong> 
                <div class="row">
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_seed_time<?=$row['pill_id']?>" name="pill_seed_time" value="<?=$row['pill_seed_time']?>"
                            placeholder="Password">
                        <label for="floatingPassword">ทานครั้งละ(เม็ด)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_seed_day_time<?=$row['pill_id']?>" name="pill_seed_day_time" value="<?=$row['pill_seed_day_time']?>"
                            placeholder="Password">
                        <label for="floatingPassword">วันละ(ครั้ง)</label>
                    </div>
                </div>
                </div>
                <br><input type="hidden" name="pill_method" id="pill_method<?=$row['pill_id']?>" value="<?=$row['pill_method']?>">
            <b class="btn btn-light btn-sick border m-1" id="btn_met1<?=$row['pill_id']?>"
                onclick="addtext_method('ก่อนอาหาร 30 นาที,','1<?=$row['pill_id']?>')">ก่อนอาหาร 30 นาที</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met2<?=$row['pill_id']?>"
                onclick="addtext_method('หลังอาหาร 30 นาที,','2<?=$row['pill_id']?>')">หลังอาหาร 30 นาที</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met3<?=$row['pill_id']?>"
                onclick="addtext_method('หลังอาหารทันที,','3<?=$row['pill_id']?>')">หลังอาหารทันที</b> <br>
            <b class="btn btn-light btn-sick border m-1" id="btn_met4<?=$row['pill_id']?>" onclick="addtext_method('เช้า,','4<?=$row['pill_id']?>')">เช้า</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met5<?=$row['pill_id']?>"
                onclick="addtext_method('กลางวัน,','5<?=$row['pill_id']?>')">กลางวัน</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met6<?=$row['pill_id']?>" onclick="addtext_method('เย็น,','6<?=$row['pill_id']?>')">เย็น</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met7<?=$row['pill_id']?>"
                onclick="addtext_method('ก่อนนอน,','7<?=$row['pill_id']?>')">ก่อนนอน</b>
            <b class="btn btn-light btn-sick border m-1" id="more_eat<?=$row['pill_id']?>">อื่นๆ</b>
            <b class="btn btn-secondary btn-sick border m-1" id="more_eat_close<?=$row['pill_id']?>" style="display:none">อื่นๆ</b>
            <script>
            function addtext_method(x, y) {
                var pill_method = $('#pill_method<?=$row['pill_id']?>').val();
                $('#pill_method<?=$row['pill_id']?>').val(x + pill_method);
                if ($('#btn_met' + y + '').hasClass('btn-light') == true) {
                    $('#btn_met' + y + '').removeClass('btn-light');
                    $('#btn_met' + y + '').addClass('btn-secondary');
                } else {
                    $('#btn_met' + y + '').removeClass('btn-secondary');
                    $('#btn_met' + y + '').addClass('btn-light');
                    document.getElementById("pill_method").value = pill_method.replace(x, "");

                }


            }
            </script>
            <script>
            $('#more_eat<?=$row['pill_id']?>').click(function() {
                $('#moreeat_form<?=$row['pill_id']?>').show();
                $('#more_eat_close<?=$row['pill_id']?>').show();
                $('#more_eat<?=$row['pill_id']?>').hide();
            })
            $('#more_eat_close<?=$row['pill_id']?>').click(function() {
                $('#moreeat_form<?=$row['pill_id']?>').hide();
                $('#more_eat_close<?=$row['pill_id']?>').hide();
                $('#more_eat<?=$row['pill_id']?>').show();
                $('#pill_timehour<?=$row['pill_id']?>').val('');
                $('#pill_symptom<?=$row['pill_id']?>').val('');
            })
            </script>
            <div class="row" id="moreeat_form<?=$row['pill_id']?>" style="display:none;">
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_timehour<?=$row['pill_id']?>" value="<?=$row['pill_timehour']?>" name="pill_timehour"
                            placeholder="Password">
                        <label for="floatingPassword">ทุก(ชั่วโมง)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_symptom<?=$row['pill_id']?>" value="<?=$row['pill_symptom']?>" name="pill_symptom"
                            placeholder="Password">
                        <label for="floatingPassword">เมื่อมีอาการ</label>
                    </div>
                </div>
            </div>
                    <hr>
                <strong>ความแรง:</strong> <?=$row['pill_intenseness']?> มก. <hr>
               
                <hr>
                <strong>หมายเหตุ:</strong> <br>  <input type="hidden" name="pill_note" id="pill_note<?=$row['pill_id']?>" value="<?=$row['pill_note']?>">
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note1<?=$row['pill_id']?>"
                onclick="addtext_note('ทานแล้ววิงเวียนศรีษะ,','1<?=$row['pill_id']?>')">ทานแล้ววิงเวียนศรีษะ</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note2<?=$row['pill_id']?>"
                onclick="addtext_note('ทานแล้วง่วง,','2<?=$row['pill_id']?>')">ทานแล้วง่วง</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note3<?=$row['pill_id']?>"
                onclick="addtext_note('ทานติดต่อกันจนหมด,','3<?=$row['pill_id']?>')">ทานติดต่อกันจนหมด</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note4<?=$row['pill_id']?>"
                onclick="addtext_note('หยุดยาเมื่อหมดอาการ,','4<?=$row['pill_id']?>')">หยุดยาเมื่อหมดอาการ</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_notemore<?=$row['pill_id']?>" onclick="notemore()">อื่นๆ</b>
            <script>
            function addtext_note(x, y) {
                var pill_note = $('#pill_note<?=$row['pill_id']?>').val();
                $('#pill_note<?=$row['pill_id']?>').val(x + pill_note);
                if ($('#btn_note' + y + '').hasClass('btn-light') == true) {
                    $('#btn_note' + y + '').removeClass('btn-light');
                    $('#btn_note' + y + '').addClass('btn-secondary');
                } else {
                    $('#btn_note' + y + '').removeClass('btn-secondary');
                    $('#btn_note' + y + '').addClass('btn-light');
                    document.getElementById("pill_note").value = pill_note.replace(x, "");
                }
            }
            </script>
            <script>
            function notemore() {
                if ($('#btn_notemore<?=$row['pill_id']?>').hasClass('btn-light') == true) {
                    $('#pill_notemore_div<?=$row['pill_id']?>').show();
                    $('#btn_notemore<?=$row['pill_id']?>').removeClass('btn-light');
                    $('#btn_notemore<?=$row['pill_id']?>').addClass('btn-secondary');
                } else {
                    $('#pill_notemore_div<?=$row['pill_id']?>').hide();
                    $('#pill_notemore<?=$row['pill_id']?>').val('');
                    $('#btn_notemore<?=$row['pill_id']?>').addClass('btn-light');
                    $('#btn_notemore<?=$row['pill_id']?>').removeClass('btn-secondary');

                }
            }
            </script>
            <div class="form-floating my-2" id="pill_notemore_div<?=$row['pill_id']?>" style="display:none;">
                <input type="text" class="form-control" id="pill_notemore<?=$row['pill_id']?>" name="pill_notemore" value="<?=$row['pill_notemore']?>" placeholder="Password">
                <label for="floatingPassword">อื่นๆ</label>
            </div>
                    <hr>
                <strong>วันหยดอายุ:</strong> <input type="date" class="form-control" id="pill_expire<?=$row['pill_id']?>" value="<?=$row['pill_expire']?>"> <br><hr>
               
            </div>
        </div>
    </div>

<?php }?>
</div>
<script>
    function confirmpill(pill_name,type_pill_name,pill_intenseness,pill_id){
      var pill_method = $('#pill_method'+pill_id+'').val();
      var pill_timehour = $('#pill_timehour'+pill_id+'').val();
      var pill_symptom = $('#pill_symptom'+pill_id+'').val();
      var pill_seed = $('#pill_seed'+pill_id+'').val();
      var pill_note = $('#pill_note'+pill_id+'').val();
      var pill_notemore = $('#pill_notemore'+pill_id+'').val();
      var pill_expire = $('#pill_expire'+pill_id+'').val();
      var pill_seed_time = $('#pill_seed_time'+pill_id+'').val();
      var pill_seed_day_time = $('#pill_seed_day_time'+pill_id+'').val();
      var queue_id = $('#queue_id').val();
      var pill_id_t = $('#print_form #pill_id').val();
      if(pill_seed != ''){
      $.ajax({
                url: "page/action.php?case=confirmpill",
                type: "POST",
                data: {
                    pill_id: pill_id,
                    queue_id: queue_id,
                    pill_name: pill_name,
                    type_pill_name: type_pill_name,
                    pill_intenseness: pill_intenseness,
                    pill_method: pill_method,
                    pill_timehour: pill_timehour,
                    pill_symptom: pill_symptom,
                    pill_seed: pill_seed,
                    pill_note: pill_note,
                    pill_notemore: pill_notemore,
                    pill_expire: pill_expire,
                    pill_seed_time: pill_seed_time,
                    pill_seed_day_time: pill_seed_day_time,
                    
                },
                cache: false,
                success: function(data) {
                    $('#confirmpill'+pill_id+'').html('<i class="fa-solid fa-circle-check text-success"></i> ยืนยันเสร็จสิ้น');
                    document.getElementById("pill_id").value = pill_id_t.replace(','+pill_id+'', "");
                    $('#next').prop('disabled',false);
                }
            });
        }else{
            alert('กรุณาตรวจสอบข้อมูลให้ครบถ้วน');
        }
    }
</script>
<script>
    function removethis(x){
        var queue_id = $('#queue_id').val();
        $.ajax({
                url: "page/action.php?case=confirmpill_remove",
                type: "POST",
                data: {
                    pill_id: x,
                    queue_id: queue_id,
                },
                cache: false,
                success: function(data) {
                }
            });
        var pill_id = $('#print_form #pill_id').val();
        $('#ac'+x+'').remove();
        document.getElementById("pill_id").value = pill_id.replace(','+x+'', "");
    }
</script>
<!-- <div class="table-responsive">

    <table class="table text-nowrap">
        <thead>
            <tr>

                <th scope="col">ประเภทยา</th>
                <th scope="col">ชื่อยา</th>
                <th scope="col">รายละเอียด</th>
                <th scope="col">ความแรง</th>
                <th scope="col"></th>

            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Rhinitis/Sinusitis</td>
                <td>เฟกโซฟีนาดีน</td>
                <td>

                    <p class="fw-bold text-decoration-underline">วิธีใช้</p>

                    <button class="btn btn-sm btn-light border m-1 btn-sick">ก่อนอาหาร 30 นาที</button>
                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">หลังอาหาร 30 นาที</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">หลังอาหารทันที</button> <br>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">เช้า</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">กลางวัน</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">เย็น</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">ก่อนนอน</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick" id="more_eat">อื่นๆ</button>
                    <hr>
                    <p class="fw-bold text-decoration-underline">หมายเหตุ</p>

                    <button class="btn btn-sm btn-light border m-1 btn-sick">ทานแล้ววิงเวียนศรีษะ</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">ทานแล้วง่วง</button>
                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">ทานติดต่อกันจนหมด</button><br>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">หยุดยาเมื่อหมดอาการ</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">อื่นๆ</button>
                </td>
                <td>1000 มก.</td>

                <td>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">เลือก</button><br>
                    <button class="btn btn-sm btn-danger border m-1 btn-sick">นำออก</button>
                </td>
            </tr>
            <tr>

                <td>Bronchitis</td>
                <td>แอมบรอกซอล</td>
                <td>

                    <p class="fw-bold text-decoration-underline">วิธีใช้</p>

                    <button class="btn btn-sm btn-light border m-1 btn-sick">ก่อนอาหาร 30 นาที</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">หลังอาหาร 30 นาที</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">หลังอาหารทันที</button> <br>
                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">เช้า</button>
                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">กลางวัน</button>
                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">เย็น</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">ก่อนนอน</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick" id="more_eat">อื่นๆ</button>
                    <hr>
                    <p class="fw-bold text-decoration-underline">หมายเหตุ</p>

                    <button class="btn btn-sm btn-secondary border m-1 btn-sick">ทานแล้ววิงเวียนศรีษะ</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">ทานแล้วง่วง</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">ทานติดต่อกันจนหมด</button><br>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">หยุดยาเมื่อหมดอาการ</button>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">อื่นๆ</button>
                </td>
                <td>180 มก.</td>

                <td>
                    <button class="btn btn-sm btn-light border m-1 btn-sick">เลือก</button><br>
                    <button class="btn btn-sm btn-danger border m-1 btn-sick">นำออก</button>
                </td>
            </tr>
        </tbody>
    </table>
</div> -->
<style>
.table-responsive {
    height: 550px;
    overflow: scroll;

}
</style>