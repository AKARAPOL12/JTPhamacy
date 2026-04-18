<?php 
include('connect.php');
?>
<div class="container">
    <div class="row">
        <div class="col-6 text-center">
        <b style="font-size:8pt;">จำนวนชนิดยาที่ขายออก</b><br>
        <canvas id="myChart" style="width:300px;height:150px;"></canvas>
        </div>
        <div class="col-6 text-center">
            <b style="font-size:8pt;">จำนวนลูกค้าแต่ละวัน</b><br>
        <canvas id="myChart1" style="width:300px;height:150px;"></canvas>
        </div>
        <div class="col-12 text-center">
            <hr>
            <b style="font-size:12pt;">ยอดการปริ้นฉลากยา</b><br>
            <?php 
            $sql = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_confirmpill ON phamacy_queue.queue_id = phamacy_confirmpill.queue_id WHERE phamacy_queue.queue_status = 1 ";
            $query = mysqli_query($con,$sql);
            $num = mysqli_num_rows($query);
            ?>
            <h5><?=number_format(@$num)?> ครั้ง</h5>
        <!-- <canvas id="myChart1" style="width:300px;height:250px;"></canvas> -->
        </div>
        <!-- <script>
const xValues = ["เฟกโซฟีนาดีน", "France", "Spain", "USA", "Argentina"];
const yValues = [55, 49, 44, 24, 15];
const barColors = [
  "#b91d47",
  "#00aba9",
  "#2b5797",
  "#e8c3b9",
  "#1e7145"
];

new Chart("myChart", {
  type: "pie",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
   
  }
});
</script>
<script>
const xValues1 = ['2024-01-11','2024-01-12','2024-01-13','2024-01-14','2024-01-15','2024-01-16','2024-01-17','2024-01-18','2024-01-19','2024-01-20','2024-01-21'];
const yValues1 = [7,8,8,9,9,9,10,11,14,14,15];

new Chart("myChart1", {
  type: "line",
  data: {
    labels: xValues1,
    datasets: [{
      fill: false,
      lineTension: 0,
      backgroundColor: "rgba(0,0,255,1.0)",
      borderColor: "rgba(0,0,255,0.1)",
      data: yValues1
    }]
  },
  options: {
    legend: {display: false},
    scales: {
      yAxes: [{ticks: {min: 6, max:16}}],
    }
  }
});
</script> -->
        <div class="col-12">
        <div class="form-floating my-2">
  <input type="text" class="form-control" id="myInput_hitory" placeholder="Password">
  <label for="myInput_hitory">ค้นหาข้อมูล</label>
</div>
<script>
$(document).ready(function(){
  $("#myInput_hitory").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#accordionExample .accordion-item").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
<div class="accordion table-responsive" id="accordionExample">
  <?php 
   $sql_q = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_customer ON phamacy_queue.customer_id = phamacy_customer.customer_id  WHERE phamacy_queue.queue_status = 1 ORDER BY phamacy_queue.queue_id DESC";
   $query_q = mysqli_query($con,$sql_q);
   while($row_q = mysqli_fetch_array($query_q)){
  ?>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?=$row_q['queue_id']?>" aria-expanded="true" aria-controls="collapseOne<?=$row_q['queue_id']?>">
      <?=$row_q['customer_prename']?><?=$row_q['customer_name']?> | <?=$row_q['time_queue_upd']?>
      </button>
    </h2>
    <div id="collapseOne<?=$row_q['queue_id']?>" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body ">
        <div class="table-responsive">
      <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">ชื่อยา</th>
      <th scope="col">รายละเอียด</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $sql_pill = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$row_q['queue_id']."'";
    $query_pill = mysqli_query($con,$sql_pill);
    $num_pill = mysqli_num_rows($query_pill);
    while($row_pill = mysqli_fetch_array($query_pill)){
      @$ii[$row_q['queue_id']]++;
      $sql_type = "SELECT `type_pill_id` FROM `phamacy_type_pill` WHERE `type_pill_name` = '".$row_pill['type_pill_name']."'";
      $query_type = mysqli_query($con,$sql_type);
      $row_type = mysqli_fetch_array($query_type);
      @$type_pill_id[$row_q['queue_id']] .= ''.$row_type['type_pill_id'].',';
      if($ii[$row_q['queue_id']] == $num_pill){
        @$pill_id[$row_q['queue_id']] .= ''.$row_pill['pill_id'].'';
      }else{
        @$pill_id[$row_q['queue_id']] .= ''.$row_pill['pill_id'].',';
      }
    
      @$w[$row_q['queue_id']]++;

      $exp_met = explode(',', $row_pill['pill_method']);
      $row_pill['pill_method'] = '';

      if (array_search("ก่อนอาหาร 30 นาที", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'ก่อนอาหาร 30 นาที ';
      }
      if (array_search("หลังอาหาร 30 นาที", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'หลังอาหาร 30 นาที ';
      }
      if (array_search("หลังอาหารทันที", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'หลังอาหารทันที ';
      }

      // Ensure the order is เช้า, กลางวัน, เย็น, ก่อนนอน
      if (array_search("เช้า", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'เช้า ';
      }
      if (array_search("กลางวัน", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'กลางวัน ';
      }
      if (array_search("เย็น", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'เย็น ';
      }
      if (array_search("ก่อนนอน", $exp_met) !== false) {
        $row_pill['pill_method'] .= 'ก่อนนอน ';
      }
    ?>
    <tr>
      <th scope="row"><?=$w[$row_q['queue_id']]?></th>
      <td><?=$row_pill['pill_name']?></td>
      <td>
        <b>ประเภท :</b> <?=$row_pill['type_pill_name']?><br>
        <b>ความแรง :</b> <?=$row_pill['pill_intenseness']?> ม.ก.<br>
        <b>วิธีใช้ :</b> <?=$row_pill['pill_method']?><br>
        <b>ทานครั้งละ :</b> <?=$row_pill['pill_seed_time']?> เม็ด<br>
        <b>วันละ :</b> <?=$row_pill['pill_seed_day_time']?> ครั้ง<br>
        <b>หมายเหตุ :</b> <?=$row_pill['pill_note']?> <?=$row_pill['pill_notemore']?><br>
        <b>วันหมดอายุ :</b> <?=$row_pill['pill_expire']?><br>
      </td>
    </tr>
    <?php }?>
    
  </tbody>
</table> 
</div>
<a href="testpdf/printpdf.php?pill_id=<?=$pill_id[$row_q['queue_id']]?>&queue_id=<?=$row_q['queue_id']?>" target="_blank" class="btn btn-sm btn-light text-dark border w-100" id="btnagain<?=$row_q['queue_id']?>">ทำรายการอีกครั้ง</a>
<!-- <script>
  $('#btnagain<?=$row_q['queue_id']?>').click(function(){
      $('[data-bs-dismiss="offcanvas"]').click();
      $('#pickqueue').click();
      $('#pickqueue1').click();
      $('#print_form #pill_id').val('<?=$pill_id[$row_q['queue_id']]?>');
      $('#next').click();
      $('#next').click();
      $('#next').click();
      $('#print_form #type_pill_id').val('<?=$type_pill_id[$row_q['queue_id']]?>');
     
  })
</script> -->
      </div>
    </div>
  </div>
  <?php }?>
        </div>
    </div>
</div>
<style>
.table-responsive {
    height: 350px;
    overflow: scroll;

}
</style>