<?php 
include('connect.php');
?>
<div class="row">
    <div class="col-6 text-start">
        <h3>เลือกตัวยา</h3>
    </div>
    <div class="col-6 text-end">
        <h6 class="mt-3" id="shownamecustomer">ชื่อคนไข้ : xxxx xxxxx #HN : xxxxxxxx</h6>
        <script>
    $('#shownamecustomer').html('ชื่อคนไข้ : '+$('#print_form #customer_name').val()+' #HN : '+$('#print_form #customer_hn').val()+'');
</script>
    </div>
    <hr>
    <div class="container">
        <div class="row">
            <div class="col-12 text-nowrap">
                <?php 
                $exp = explode(',',$_GET['type_pill_id']);
                for($i = 1;$i < count($exp);$i++){
                    $sql = "SELECT * FROM `phamacy_type_pill` WHERE `type_pill_id` = '".$exp[$i]."'";
                    $query = mysqli_query($con,$sql);
                    $row = mysqli_fetch_array($query);
                ?>
                <b role="button" class="badge rounded-pill bg-light text-dark border m-1"><?=$row['type_pill_name']?></b>
                <?php }?>
                
                <div class="form-floating my-2">
                    <input type="text" class="form-control" id="myInput_pill" placeholder="Password">
                    <label for="myInput_pill">ค้นหาข้อมูล</label>
                </div>
                <div class="row" id="pill_btn">
                <?php 
                @$exp_pill = explode(',',$_GET['pill_id']);
                 for($i = 0;$i < count($exp);$i++){
                    
                    $sql = "SELECT * FROM `phamacy_pill` INNER JOIN phamacy_type_pill ON phamacy_type_pill.type_pill_id = phamacy_pill.type_pill_id WHERE phamacy_pill.`type_pill_id` = '".$exp[$i]."'";
                    $query = mysqli_query($con,$sql);
                    while($row = mysqli_fetch_array($query)){
                    $sql_confirm = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."' AND pill_id = '".$row['pill_id']."'";
                    $query_confirm = mysqli_query($con,$sql_confirm);
                    $num_confirm = mysqli_num_rows($query_confirm);
                    if($row['pill_timehour'] != '' || $row['pill_symptom'] != ''){
                        if($row['pill_timehour'] != '' && $row['pill_symptom'] == ''){
                            $row['pill_method'] .= ''.$row['pill_timehour'].' ,';
                        }elseif($row['pill_timehour'] == '' && $row['pill_symptom'] != '' ){
                            $row['pill_method'] .= ''.$row['pill_symptom'].',';
                        }else{
                            $row['pill_method'] .= ''.$row['pill_timehour'].'  หรือ '.$row['pill_symptom'].',';
                        }
                        
                    }
                    if($row['pill_notemore'] != '' ){
                        $row['pill_note'] .= ''.$row['pill_notemore'].',';
                    }
                    $exp_met = explode(',',$row['pill_method']);
                    $exp_note = explode(',',$row['pill_note']);
                   
                ?>
                <div class="col-lg-4 col-md-6 col-12">
                <button role="button" class="btn <?php if(array_search($row['pill_id'],$exp_pill) != '' || $num_confirm > 0){echo 'btn-secondary text-light';}else{echo 'btn-light text-dark';}?>  border w-100 m-1" id="btnpill<?=$row['pill_id']?>" onclick="pillforprint(<?=$row['pill_id']?>)"><b role="button" class="badge rounded-pill bg-light text-dark border m-1" style="white-space: normal;"><?=$row['type_pill_name']?></b><br><b><?=$row['pill_name']?></b> #<?=$row['pill_id']?><br>
                <small style="font-size:9pt">
                    <b style="font-size:9pt">ความแรง <?=array_search($row['pill_id'],$exp_pill)?> :</b> <?=$row['pill_intenseness']?> ม.ก. <br>
                    <b style="font-size:9pt">ทานครั้งละ  :</b> <?=$row['pill_seed_time']?> เม็ด  <br>
                    <!-- <b style="font-size:9pt">วิธีใช้:</b>  -->
                    <?php 
                    for($o = 0; $o < count($exp_met) ; $o++){ 
                      
                        // if($o == 3){
                        //     echo '<br>';
                        // }
                        $w = (count($exp_met)-1) - $o;
                        ?>
                    
                    <b role="button" class="badge rounded-pill bg-light text-dark border"><?=$exp_met[$w]?></b>
                        <?php
                    }
                    ?><br>
                    <?php 
                    if(count($exp_note) != 1 ){
                    ?>
                    <!-- <b style="font-size:9pt">หมายเหตุ :</b>  -->
                    <?php 
                    for($o = 0; $o < count($exp_note) ; $o++){ 
                        
                        if($o > 2){
                            echo '<br>';
                        }
                        $w = (count($exp_note)-1) - $o;
                        ?>
                    
                    <!-- <b role="button" class="badge rounded-pill bg-light text-dark border"><?=$exp_note[$w]?></b> -->
                        <?php
                    }
                    ?><br>
                    <?php }?>
                    <!-- <b style="font-size:9pt">วันหมดอายุ :</b> <?=$row['pill_expire']?> <br> -->
                </small>
            </button>
                </div>
                <?php }}?>
                </div>
           
            </div>
        </div>
    </div>
    <script>
$(document).ready(function(){
  $("#myInput_pill").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#pill_btn div").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
    <script>
        function pillforprint(x){
            var pill_id = $('#print_form #pill_id').val();
        if ($('#btnpill'+x+'').hasClass('btn-light') == true) {
            $('#btnpill' + x + '').removeClass('btn-light text-dark');
            $('#btnpill' + x + '').addClass('btn-secondary text-light');
            $('#print_form #pill_id').val(pill_id+','+x+'');
            $('#next').prop('disabled',false);
                } else {
                    $('#btnpill' + x + '').removeClass('btn-light text-dark');
                    $('#btnpill' + x + '').addClass('btn-light text-dark');
                    document.getElementById("pill_id").value = pill_id.replace(','+x+'', "");
                }
        }
    </script>
    <style>
    .table-responsive {
        height: 250px;
        overflow: scroll;

    }
    </style>