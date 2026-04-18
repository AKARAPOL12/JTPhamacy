<?php 
include('connect.php');
?>

<div class="row">
    <div class="col-6 text-start">
        <h3>สรุปรายการสั่งยา</h3>
    </div>
    <div class="col-6 text-end">
        <h6 class="mt-3" id="shownamecustomer">ชื่อคนไข้ : xxxx xxxxx #HN : xxxxxxxx</h6>
        <script>
        $('#shownamecustomer').html('ชื่อคนไข้ : ' + $('#print_form #customer_name').val() + ' #HN : ' + $(
            '#print_form #customer_hn').val() + '');
        </script>
    </div>
    <hr>
    <div class="accordion" id="accordionExample">

        <?php 
$sql = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."'";
$query = mysqli_query($con,$sql);
while($row = mysqli_fetch_array($query)){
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
            $("#btn_met1").removeClass("btn-light");
            $("#btn_met1").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'หลังอาหาร 30 นาที'){
            echo '
            <script>
            $("#btn_met2").removeClass("btn-light");
            $("#btn_met2").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'หลังอาหารทันที'){
            echo '
            <script>
            $("#btn_met3").removeClass("btn-light");
            $("#btn_met3").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'เช้า'){
            echo '
            <script>
            $("#btn_met4").removeClass("btn-light");
            $("#btn_met4").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'กลางวัน'){
            echo '
            <script>
            $("#btn_met5").removeClass("btn-light");
            $("#btn_met5").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'เย็น'){
            echo '
            <script>
            $("#btn_met6").removeClass("btn-light");
            $("#btn_met6").addClass("btn-secondary");
            </script>';
        }elseif($exp_met[$o] == 'ก่อนนอน'){
            echo '
            <script>
            $("#btn_met7").removeClass("btn-light");
            $("#btn_met7").addClass("btn-secondary");
            </script>';
        }
    }
    for($o = 0; $o < count($exp_note) ; $o++){
        if($exp_note[$o] == 'ทานแล้ววิงเวียนศรีษะ'){
            echo '
            <script>
            $("#btn_note1").removeClass("btn-light");
            $("#btn_note1").addClass("btn-secondary");
            </script>';
        }elseif($exp_note[$o] == 'ทานแล้วง่วง'){
            echo '
            <script>
            $("#btn_note2").removeClass("btn-light");
            $("#btn_note2").addClass("btn-secondary");
            </script>';
        }elseif($exp_note[$o] == 'ทานติดต่อกันจนหมด'){
            echo '
            <script>
            $("#btn_note3").removeClass("btn-light");
            $("#btn_note3").addClass("btn-secondary");
            </script>';
        }elseif($exp_note[$o] == 'หยุดยาเมื่อหมดอาการ'){
            echo '
            <script>
            $("#btn_note4").removeClass("btn-light");
            $("#btn_note4").addClass("btn-secondary");
            </script>';
        }
    }
?>
        <div class="accordion-item">
            <h2 class="accordion-header row" id="headingTwo">
                <div class="col-6 pt-3">
                    <input type="checkbox" class="mx-3 chkexp" name="pickprint[]" id="pick" value="<?=$row['pill_id']?>" onclick="pickprint()"> <?=$row['pill_name']?>
                </div>
                <div class="col-6"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo<?=$row['pill_id']?>" aria-expanded="false" aria-controls="collapseTwo"></button></div>
            </h2>

            <div id="collapseTwo<?=$row['pill_id']?>" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <strong>ประเภท :</strong> <?=$row['type_pill_name']?> <br>
                    <strong>ชื่อ :</strong> <?=$row['pill_name']?>
                    <hr>
                    <strong>วิธีใช้:</strong> 
                    <div class="row" id="moreeat_form" style="display:none;">
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_timehour<?=$row['pill_id']?>" disabled value="<?=$row['pill_timehour']?>" name="pill_timehour"
                            placeholder="Password">
                        <label for="floatingPassword">ทุก(ชั่วโมง)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_symptom<?=$row['pill_id']?>" disabled value="<?=$row['pill_symptom']?>" name="pill_symptom"
                            placeholder="Password">
                        <label for="floatingPassword">เมื่อมีอาการ</label>
                    </div>
                </div>
            </div>
                    
                    <br> <b class="btn btn-light btn-sick border m-1" id="btn_met1"
                        onclick="addtext_method('ก่อนอาหาร 30 นาที,','1')">ก่อนอาหาร 30 นาที</b>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met2"
                        onclick="addtext_method('หลังอาหาร 30 นาที,','2')">หลังอาหาร 30 นาที</b>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met3"
                        onclick="addtext_method('หลังอาหารทันที,','3')">หลังอาหารทันที</b> <br>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met4"
                        onclick="addtext_method('เช้า,','4')">เช้า</b>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met5"
                        onclick="addtext_method('กลางวัน,','5')">กลางวัน</b>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met6"
                        onclick="addtext_method('เย็น,','6')">เย็น</b>
                    <b class="btn btn-light btn-sick border m-1" id="btn_met7"
                        onclick="addtext_method('ก่อนนอน,','7')">ก่อนนอน</b>
                    <b class="btn btn-light btn-sick border m-1" id="more_eat">อื่นๆ</b>
                    <b class="btn btn-secondary btn-sick border m-1" id="more_eat_close" style="display:none">อื่นๆ</b>

                    <div class="row" id="moreeat_form<?=$row['pill_id']?>" style="display:none;">
                        <div class="col-6">
                            <div class="form-floating my-2">
                                <input type="text" class="form-control" id="pill_timehour" disabled
                                    value="<?=$row['pill_timehour']?>" name="pill_timehour" placeholder="Password">
                                <label for="floatingPassword">ทุก(ชั่วโมง) <?=$row['pill_timehour']?></label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating my-2">
                                <input type="text" class="form-control" id="pill_symptom" disabled
                                    value="<?=$row['pill_symptom']?>" name="pill_symptom" placeholder="Password">
                                <label for="floatingPassword">เมื่อมีอาการ</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <strong>ความแรง:</strong> <?=$row['pill_intenseness']?> มก. <br>
                    <strong>จำนวนเม็ด:</strong> <?=$row['pill_seed']?> เม็ด

                    <hr>
                    <strong>หมายเหตุ:</strong> <br><b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note1"
                        onclick="addtext_note('ทานแล้ววิงเวียนศรีษะ,','1')">ทานแล้ววิงเวียนศรีษะ</b>
                    <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note2"
                        onclick="addtext_note('ทานแล้วง่วง,','2')">ทานแล้วง่วง</b>
                    <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note3"
                        onclick="addtext_note('ทานติดต่อกันจนหมด,','3')">ทานติดต่อกันจนหมด</b>
                    <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note4"
                        onclick="addtext_note('หยุดยาเมื่อหมดอาการ,','4')">หยุดยาเมื่อหมดอาการ</b>
                    <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_notemore<?=$row['pill_id']?>"
                        onclick="notemore()">อื่นๆ</b>

                    <div class="form-floating my-2" id="pill_notemore_div<?=$row['pill_id']?>" style="display:none;">
                        <input type="text" class="form-control" id="pill_notemore" name="pill_notemore" disabled
                            value="<?=$row['pill_notemore']?>" placeholder="Password">
                        <label for="floatingPassword">อื่นๆ</label>
                    </div>
                    <hr>
                    <strong>วันหยดอายุ:</strong> 2024-12-12 <br>
                    <hr>

                </div>
            </div>
        </div>

        <?php }?>
        <script>
              $('#falseprint').show();
            $('#trueprint').hide(); 
        function pickprint() {
            var chkexp = [];
            $('input:checked[name="pickprint[]"]').each(function() {
                chkexp.push(this.value);
            });
          
            if(chkexp == ''){
            $('#falseprint').show();
            $('#trueprint').hide(); 
            }else{
                $('#falseprint').hide(); 
                $('#trueprint').show(); 
            }
            $("#trueprint").prop("href", "testpdf/printpdf.php?pill_id=" + chkexp + "&queue_id=<?=$_GET['queue_id']?>");
        }
        </script>
    </div>