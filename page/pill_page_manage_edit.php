<?php 
include('connect.php');
$sql = "SELECT * FROM `phamacy_pill` WHERE `pill_id` = '".$_GET['pill_id']."'";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);

if($row['pill_method'] == ''){
    echo "
    <script>
    $('#moreeat_form').show();
    $('#more_eat_close').show();
    $('#more_eat').hide();
    </script>
    ";
}
if($row['pill_note'] == ''){
    echo "
    <script>
    $('#pill_notemore_div').show();
                    $('#btn_notemore').removeClass('btn-light');
                    $('#btn_notemore').addClass('btn-secondary');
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
<div class="col-md-12">
    <form action="" method="post" id="editpill_form">
        <div name="countries" class="form" id="form">
            <div class="form-floating my-2">
                <input type="hidden" class="form-control" id="pill_id" name="pill_id" value="<?=$row['pill_id']?>" placeholder="Password">
                <input type="text" class="form-control" id="pill_name" name="pill_name" value="<?=$row['pill_name']?>" placeholder="Password">
                <label for="floatingPassword">ชื่อยา</label>
            </div>
            <select id="type_pill_id_option" name="type_pill_id" class="form-select dropdown">
                <option>---เลือกประเภท---</option>
                <?php 
     $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_name` ASC";
     $query = mysqli_query($con,$sql);
     while($row_type = mysqli_fetch_array($query)){
   ?>
                <option value="<?=$row_type['type_pill_id']?>" <?php if($row_type['type_pill_id'] == $row['type_pill_id']){echo 'selected';}?>><?=$row_type['type_pill_name']?></option>
                <?php }?>
            </select>
        </div>
        <div class="col-12">
            <div class="row">
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_intenseness" name="pill_intenseness" value="<?=$row['pill_intenseness']?>"
                            placeholder="Password">
                        <label for="floatingPassword">ความแรง</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_seed" name="pill_seed" value="<?=$row['pill_seed']?>" placeholder="Password">
                        <label for="floatingPassword">จำนวน(เม็ด)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_seed_time" name="pill_seed_time" value="<?=$row['pill_seed_time']?>"
                            placeholder="Password">
                        <label for="floatingPassword">ทานครั้งละ(เม็ด)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_seed_day_time" name="pill_seed_day_time" value="<?=$row['pill_seed_day_time']?>"
                            placeholder="Password">
                        <label for="floatingPassword">วันละ(เม็ด)</label>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="col-12">
            <input type="hidden" name="pill_method" id="pill_method" value="<?=$row['pill_method']?>">
            <b class="btn btn-light btn-sick border m-1" id="btn_met1"
                onclick="addtext_method('ก่อนอาหาร 30 นาที,','1')">ก่อนอาหาร 30 นาที</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met2"
                onclick="addtext_method('หลังอาหาร 30 นาที,','2')">หลังอาหาร 30 นาที</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met3"
                onclick="addtext_method('หลังอาหารทันที,','3')">หลังอาหารทันที</b> <br>
            <b class="btn btn-light btn-sick border m-1" id="btn_met4" onclick="addtext_method('เช้า,','4')">เช้า</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met5"
                onclick="addtext_method('กลางวัน,','5')">กลางวัน</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met6" onclick="addtext_method('เย็น,','6')">เย็น</b>
            <b class="btn btn-light btn-sick border m-1" id="btn_met7"
                onclick="addtext_method('ก่อนนอน,','7')">ก่อนนอน</b>
            <b class="btn btn-light btn-sick border m-1" id="more_eat">อื่นๆ</b>
            <b class="btn btn-secondary btn-sick border m-1" id="more_eat_close" style="display:none">อื่นๆ</b>
            <script>
            function addtext_method(x, y) {
                var pill_method = $('#pill_method').val();
                $('#pill_method').val(x + pill_method);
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
            $('#more_eat').click(function() {
                $('#moreeat_form').show();
                $('#more_eat_close').show();
                $('#more_eat').hide();
            })
            $('#more_eat_close').click(function() {
                $('#moreeat_form').hide();
                $('#more_eat_close').hide();
                $('#more_eat').show();
                $('#pill_timehour').val('');
                $('#pill_symptom').val('');
            })
            </script>
            <div class="row" id="moreeat_form" style="display:none;">
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_timehour" value="<?=$row['pill_timehour']?>" name="pill_timehour"
                            placeholder="Password">
                        <label for="floatingPassword">ทุก(ชั่วโมง)</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="pill_symptom" value="<?=$row['pill_symptom']?>" name="pill_symptom"
                            placeholder="Password">
                        <label for="floatingPassword">เมื่อมีอาการ</label>
                    </div>
                </div>
            </div>
            <hr>
            <h4 class="text-decoration-underline">หมายเหตุ</h4>
            <input type="hidden" name="pill_note" id="pill_note" value="<?=$row['pill_note']?>">
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note1"
                onclick="addtext_note('ทานแล้ววิงเวียนศรีษะ,','1')">ทานแล้ววิงเวียนศรีษะ</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note2"
                onclick="addtext_note('ทานแล้วง่วง,','2')">ทานแล้วง่วง</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note3"
                onclick="addtext_note('ทานติดต่อกันจนหมด,','3')">ทานติดต่อกันจนหมด</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_note4"
                onclick="addtext_note('หยุดยาเมื่อหมดอาการ,','4')">หยุดยาเมื่อหมดอาการ</b>
            <b class="btn btn-sm btn-light btn-sick border m-1" id="btn_notemore" onclick="notemore()">อื่นๆ</b>
            <script>
            function addtext_note(x, y) {
                var pill_note = $('#pill_note').val();
                $('#pill_note').val(x + pill_note);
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
                if ($('#btn_notemore').hasClass('btn-light') == true) {
                    $('#pill_notemore_div').show();
                    $('#btn_notemore').removeClass('btn-light');
                    $('#btn_notemore').addClass('btn-secondary');
                } else {
                    $('#pill_notemore_div').hide();
                    $('#pill_notemore').val('');
                    $('#btn_notemore').addClass('btn-light');
                    $('#btn_notemore').removeClass('btn-secondary');

                }
            }
            </script>
            <div class="form-floating my-2" id="pill_notemore_div" style="display:none;">
                <input type="text" class="form-control" id="pill_notemore" name="pill_notemore" value="<?=$row['pill_notemore']?>" placeholder="Password">
                <label for="floatingPassword">อื่นๆ</label>
            </div>
            <hr>
            <div class="form-floating my-2">
                <input type="date" class="form-control" id="pill_expire" name="pill_expire" value="<?=$row['pill_expire']?>" placeholder="Password">
                <label for="floatingPassword">วันหมดอายุ</label>
            </div>
            <hr>
            <button class="btn btn-warning w-100 mb-4" id="editpillbtn" type="submit">แก้ไขข้อมูล</button>
        </div>
    </form>
</div>
<script>
$("#editpill_form").on('submit', (function(e) {
    e.preventDefault();
    $.ajax({
        url: "page/action.php?case=editpill_form",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $('#editpillbtn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
                );
        },
        success: function(data) {
            $('#editpillbtn').removeClass('btn-primary');
            $('#editpillbtn').addClass('btn-light');
            $('#editpillbtn').html(
                '<i class="fa-solid fa-circle-check text-success"></i> บันทึกข้อมูลสำเร็จ');
            setTimeout(requeue, 2000);

            function requeue() {
                $('[data-bs-dismiss="offcanvas"]').click();
                $('#listpill').click();
            }

        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
</script>
<style>
:root {
    --color-black: hsl(0, 0%, 10%);
    --color-darks: hsl(0, 0%, 20%);
    --color-greys: hsl(0, 0%, 80%);
    --color-light: hsl(0, 0%, 96%);
    --color-white: hsl(0, 0%, 100%);
    --color-blues: hsl(217, 91%, 60%);

    --shadow-small: 0 1px 3px 0 rgba(0, 0, 0, 0.1),
        0 1px 2px 0 rgba(0, 0, 0, 0.06);
    --shadow-medium: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
        0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-large: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
        0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.dropdown-select {
    position: relative;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    cursor: pointer;
    user-select: none;
    width: 100%;
    height: auto;
    padding: 0.75rem 1.25rem;
    border: none;
    outline: none;
    border-radius: 0.25rem;
    color: var(--color-black);
    background-clip: padding-box;
    background-color: var(--color-white);
    border: 1px solid #DCDCDC;
    transition: all 0.3s ease-in-out;
}

.dropdown-menu {
    position: absolute;
    display: none;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 10;
    border-radius: 0.25rem;
    background-color: var(--color-white);
    box-shadow: var(--shadow-large);
    transition: all 0.3s ease-in-out;
    max-height: 16rem;
    overflow-y: scroll;
    overflow-x: hidden;
}

.dropdown-menu-search {
    display: block;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    width: 100%;
    height: auto;
    padding: 0.65rem 1.25rem;
    border: none;
    outline: none;
    color: var(--color-black);
    background-clip: padding-box;
    background-color: var(--color-light);
}

.dropdown-menu-item {
    font-family: inherit;
    font-size: 1rem;
    font-weight: normal;
    line-height: inherit;
    cursor: pointer;
    user-select: none;
    padding: 0.65rem 1.25rem;
    background-color: var(--color-white);
    transition: all 0.2s ease-in-out;
}

.dropdown-menu-item:hover {
    color: var(--color-black);
    background-color: var(--color-greys);
}
</style>