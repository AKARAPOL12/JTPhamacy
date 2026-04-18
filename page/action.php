<?php
include('connect.php');
$method_GET = $_GET['case'];

switch ($method_GET) {
  case "add_type_pill":
  $sql = "INSERT INTO `phamacy_type_pill`( `type_pill_name`) VALUES ('".$_POST['type_pill_name']."')";
  $query = mysqli_query($con,$sql);
    break;
  case "type_pill_tbl":
    $i = 0;
    $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_id` ASC";
    $query = mysqli_query($con,$sql);
    while($row = mysqli_fetch_array($query)){
      if($row['type_pill_id'] < 14 || $row['type_pill_id'] > 28){
        $i++;
        
        ?>
         <tr id="tr_type_pill<?=$row['type_pill_id']?>">
                                <th scope="row"><?=$i?></th>
                                <td><?=$row['type_pill_name']?></td>
                                <th><span class="badge rounded-pill bg-warning px-3 py-2 mx-2" id="type_pill_edit<?=$row['type_pill_id']?>" role="button"><i
                                            class="fa-solid fa-pen-to-square"></i></span> <span
                                        class="badge rounded-pill bg-danger px-3 py-2" id="type_pill_del<?=$row['type_pill_id']?>" role="button"><i
                                            class="fa-solid fa-trash"></i></span></th>
                            </tr>
                            <script>
                                 $('#type_pill_edit<?=$row['type_pill_id']?>').click(function(){
                                    $('#add_type_pill').hide();
                                    $('#edit_type_pill').show();
                                    $('#cancel_edit_type_pill').show();
                                    $('#edit_type_pill #type_pill_name').val('<?=$row['type_pill_name']?>');
                                    $('#edit_type_pill #type_pill_id').val('<?=$row['type_pill_id']?>');
                                });
                            </script>
                            <script>
                                $('#type_pill_del<?=$row['type_pill_id']?>').click(function(){
                                    var type_pill_id = <?=$row['type_pill_id']?>;
                                    $.ajax({
                                              url: "page/action.php?case=type_pill_delete",
                                              type: "POST",
                                              data: {
                                                type_pill_id: type_pill_id,
                                              },
                                              cache: false,
                                              success: function(data) {
                                                  $('#tr_type_pill<?=$row['type_pill_id']?>').remove();      
                                              }
                                          });
                                });
                            </script>
        <?php
    }}
    
    break;
  case "type_pill_delete":
    $sql = "DELETE FROM `phamacy_type_pill` WHERE `type_pill_id` = '".$_POST['type_pill_id']."'";
    $query = mysqli_query($con,$sql);
    break;
  case "edit_type_pill":
    $sql = "UPDATE `phamacy_type_pill` SET `type_pill_name`='".$_POST['type_pill_name']."' WHERE `type_pill_id` = '".$_POST['type_pill_id']."'";
    $query = mysqli_query($con,$sql);
    break;
  case "badge_type_b":
  ?>
   <b role="button" class="badge rounded-pill bg-primary text-light serach_type border m-1" id="search_type_all">ทั้งหมด</b>
   <script>
              $('#search_type_all').click(function(){
                $.ajax({
                                              url: "page/action.php?case=pill_tbl",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);
                                                  $('.serach_type').addClass('bg-light text-dark'); 
                                                  $('.serach_type').removeClass('bg-primary text-light');      
                                                  $('#search_type_all').removeClass('bg-light text-dark');     
                                                  $('#search_type_all').addClass('bg-primary text-light');     
                                              }
                                          });
              })
            </script>
            <?php 
     $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_id` ASC";
     $query = mysqli_query($con,$sql);
     while($row = mysqli_fetch_array($query)){
    
      if($row['type_pill_id'] > 13 && $row['type_pill_id'] < 29){
   ?>
   <?php if($row['type_pill_id'] == 17){?>
            <b role="button" class="badge rounded-pill bg-light text-dark serach_type border m-1" id="search_type<?=$row['type_pill_id']?>"><?=$row['type_pill_name']?></b>
            <script>
              $('#search_type<?=$row['type_pill_id']?>').click(function(){
                $.ajax({
                                              url: "page/action.php?case=search_type&type_pill_id=<?=$row['type_pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);
                                                  $('.serach_type').addClass('bg-light text-dark'); 
                                                  $('.serach_type').removeClass('bg-primary text-light');      
                                                  $('#search_type<?=$row['type_pill_id']?>').removeClass('bg-light text-dark');     
                                                  $('#search_type<?=$row['type_pill_id']?>').addClass('bg-primary text-light');     
                                              }
                                          });
              })
            </script>
            <?php 
            $sql_35 = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` WHERE type_pill_id = 35 ORDER BY `type_pill_id` ASC";
            $query_35 = mysqli_query($con,$sql_35);
            $row_35 = mysqli_fetch_array($query_35);
            ?>
            <b role="button" class="badge rounded-pill bg-light text-dark serach_type border m-1" id="search_type<?=@$row_35['type_pill_id']?>"><?=@$row_35['type_pill_name']?></b>
            <script>
              $('#search_type<?=$row_35['type_pill_id']?>').click(function(){
                $.ajax({
                                              url: "page/action.php?case=search_type&type_pill_id=<?=$row_35['type_pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);
                                                  $('.serach_type').addClass('bg-light text-dark'); 
                                                  $('.serach_type').removeClass('bg-primary text-light');      
                                                  $('#search_type<?=$row_35['type_pill_id']?>').removeClass('bg-light text-dark');     
                                                  $('#search_type<?=$row_35['type_pill_id']?>').addClass('bg-primary text-light');     
                                              }
                                          });
              })
            </script>
         <?php }else{?>
          <b role="button" class="badge rounded-pill bg-light text-dark serach_type border m-1" id="search_type<?=$row['type_pill_id']?>"><?=$row['type_pill_name']?></b>
            <script>
              $('#search_type<?=$row['type_pill_id']?>').click(function(){
                $.ajax({
                                              url: "page/action.php?case=search_type&type_pill_id=<?=$row['type_pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);
                                                  $('.serach_type').addClass('bg-light text-dark'); 
                                                  $('.serach_type').removeClass('bg-primary text-light');      
                                                  $('#search_type<?=$row['type_pill_id']?>').removeClass('bg-light text-dark');     
                                                  $('#search_type<?=$row['type_pill_id']?>').addClass('bg-primary text-light');     
                                              }
                                          });
              })
            </script>
         <?php }?>
         <?php }?>
         <?php }?>
            <hr>
            <b>ยาอื่นๆ :</b> 
   <?php 
     $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_id` ASC";
     $query = mysqli_query($con,$sql);
     while($row = mysqli_fetch_array($query)){
      if($row['type_pill_id'] < 14 || $row['type_pill_id'] > 28 && $row['type_pill_id'] != 35){
   ?>
            <b role="button" class="badge rounded-pill bg-light text-dark serach_type border m-1" id="search_type<?=$row['type_pill_id']?>"><?=$row['type_pill_name']?></b>
            <script>
              $('#search_type<?=$row['type_pill_id']?>').click(function(){
                $.ajax({
                                              url: "page/action.php?case=search_type&type_pill_id=<?=$row['type_pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);
                                                  $('.serach_type').addClass('bg-light text-dark'); 
                                                  $('.serach_type').removeClass('bg-primary text-light');      
                                                  $('#search_type<?=$row['type_pill_id']?>').removeClass('bg-light text-dark');     
                                                  $('#search_type<?=$row['type_pill_id']?>').addClass('bg-primary text-light');     
                                              }
                                          });
              })
            </script>
         <?php }?>
         <?php }?>
            <b role="button" class="badge rounded-pill bg-light text-dark border m-1" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fa-solid fa-gear"></i></b>
  <?php
    break;
    case "addpill_form":
      $sql_search_idtype = "SELECT `type_pill_id` FROM `phamacy_type_pill` WHERE `type_pill_name` = '".$_POST['type_pill_id']."'";
      $query_search_idtype = mysqli_query($con,$sql_search_idtype);
      $row_search_idtype = mysqli_fetch_array($query_search_idtype);
      $_POST['type_pill_id'] = $row_search_idtype['type_pill_id'];
      $sql = "INSERT INTO `phamacy_pill`(`pill_name`, `type_pill_id`, `pill_intenseness`, `pill_seed`, `pill_seed_time`, `pill_seed_day_time`, `pill_method`, `pill_note`, `pill_timehour`, `pill_symptom`, `pill_notemore`, `pill_expire`) VALUES ('".$_POST['pill_name']."','".$_POST['type_pill_id']."','".$_POST['pill_intenseness']."','".$_POST['pill_seed']."','".$_POST['pill_seed_time']."','".$_POST['pill_seed_day_time']."','".$_POST['pill_method']."','".$_POST['pill_note']."','".$_POST['pill_timehour']."','".$_POST['pill_symptom']."','".$_POST['pill_notemore']."','".$_POST['pill_expire']."')";
      $query = mysqli_query($con,$sql);
      break;
    case "editpill_form":
      $sql = "UPDATE `phamacy_pill` SET `pill_name`='".$_POST['pill_name']."',`type_pill_id`='".$_POST['type_pill_id']."',`pill_intenseness`='".$_POST['pill_intenseness']."',`pill_seed`='".$_POST['pill_seed']."',`pill_seed_time`='".$_POST['pill_seed_time']."',`pill_seed_day_time`='".$_POST['pill_seed_day_time']."',`pill_method`='".$_POST['pill_method']."',`pill_note`='".$_POST['pill_note']."',`pill_timehour`='".$_POST['pill_timehour']."',`pill_symptom`='".$_POST['pill_symptom']."',`pill_notemore`='".$_POST['pill_notemore']."',`pill_expire`='".$_POST['pill_expire']."' WHERE `pill_id`='".$_POST['pill_id']."'";
      $query = mysqli_query($con,$sql);
      break;
      case "pill_tbl":
        ?>
         <?php 
         $i = 0;
           $sql = "SELECT * FROM `phamacy_pill` INNER JOIN phamacy_type_pill ON phamacy_pill.type_pill_id = phamacy_type_pill.type_pill_id";
           $query = mysqli_query($con,$sql);
           while($row = mysqli_fetch_array($query)){
            $i++;
            $exp_met = explode(',', $row['pill_method']);
            $row['pill_method'] = '';

            if (array_search("ก่อนอาหาร 30 นาที", $exp_met) !== false) {
              $row['pill_method'] .= 'ก่อนอาหาร 30 นาที ';
            }
            if (array_search("หลังอาหาร 30 นาที", $exp_met) !== false) {
              $row['pill_method'] .= 'หลังอาหาร 30 นาที ';
            }
            if (array_search("หลังอาหารทันที", $exp_met) !== false) {
              $row['pill_method'] .= 'หลังอาหารทันที ';
            }

            // Ensure the order is เช้า, กลางวัน, เย็น, ก่อนนอน
            if (array_search("เช้า", $exp_met) !== false) {
              $row['pill_method'] .= 'เช้า ';
            }
            if (array_search("กลางวัน", $exp_met) !== false) {
              $row['pill_method'] .= 'กลางวัน ';
            }
            if (array_search("เย็น", $exp_met) !== false) {
              $row['pill_method'] .= 'เย็น ';
            }
            if (array_search("ก่อนนอน", $exp_met) !== false) {
              $row['pill_method'] .= 'ก่อนนอน ';
            }
         ?>
       <tr id="tr_pill<?=$row['pill_id']?>">
                                  <th scope="row"><?=$i?></th>
                                  <td><?=$row['pill_name']?></td>
                                  <td><?=$row['type_pill_name']?></td>
                                  <td>
                                  <small><b>ทานครั้งละ:</b> <?=$row['pill_seed_time']?> เม็ด</small><br>
                                  <small><b>วิธีใช้:</b> <?=$row['pill_method']?> <?php if($row['pill_timehour'] != '' || $row['pill_symptom'] != ''){echo 'อื่นๆ : '.$row['pill_timehour'].'  หรือ'.$row['pill_symptom'] ;}?></small><br>  
                                  <small><b>หมายเหตุ:</b> <?=$row['pill_note']?> <?php if($row['pill_notemore'] != ''){echo 'อื่นๆ :'.$row['pill_notemore'];}?></small><br>
                                  <small><b>ความแรง:</b> <?=$row['pill_intenseness']?> มก.</small><br>
                                  <small><b>วันหยดอายุ:</b> <?=$row['pill_expire']?></small>
                                </td>
                                  <td><span class="badge rounded-pill bg-warning px-3 py-2 mx-2" id="editpill<?=$row['pill_id']?>" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight1" aria-controls="offcanvasRight" role="button"><i
                                              class="fa-solid fa-pen-to-square"></i></span> <span
                                          class="badge rounded-pill bg-danger px-3 py-2" role="button" id="delpill<?=$row['pill_id']?>"><i
                                              class="fa-solid fa-trash"></i></span></td>
                              </tr>
                              <script>
                                $('#editpill<?=$row['pill_id']?>').click(function(){
                                    $('#offcanvasRightLabel1').html('แก้ไขข้อมูล | <?=$row['pill_name']?>');
                                    $.ajax({
                                              url: "page/pill_page_manage_edit.php?pill_id=<?=$row['pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_page_manage_edit').html(data);      
                                              }
                                          });
                                })
                                $('#delpill<?=$row['pill_id']?>').click(function(){
                                  if(confirm('คุณต้องการลบข้อมูลใช่หรือไม่?')){
                                    $.ajax({
                                              url: "page/action.php?pill_id=<?=$row['pill_id']?>&case=delpill",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#tr_pill<?=$row['pill_id']?>').remove();      
                                              }
                                          });
                                  }
                                })
                              </script>
      
         <?php }?>
      
        <?php
            break;
      case "search_type":
        ?>
         <?php 
         $i = 0;
           $sql = "SELECT * FROM `phamacy_pill` INNER JOIN phamacy_type_pill ON phamacy_pill.type_pill_id = phamacy_type_pill.type_pill_id WHERE phamacy_type_pill.type_pill_id = '".$_GET['type_pill_id']."'";
           $query = mysqli_query($con,$sql);
           while($row = mysqli_fetch_array($query)){
            $i++;
            
         ?>
       <tr id="tr_pill<?=$row['pill_id']?>">
                                  <th scope="row"><?=$i?></th>
                                  <td><?=$row['pill_name']?></td>
                                  <td><?=$row['type_pill_name']?></td>
                                  <td>
                                  <small><b>วิธีใช้:</b> <?=$row['pill_method']?></small><br>  
                                  <small><b>หมายเหตุ:</b> <?=$row['pill_note']?></small><br>
                                  <small><b>ความแรง:</b> <?=$row['pill_intenseness']?> มก.</small><br>
                                  <small><b>วันหยดอายุ:</b> <?=$row['pill_expire']?></small>
                                </td>
                                  <td><span class="badge rounded-pill bg-warning px-3 py-2 mx-2" id="editpill<?=$row['pill_id']?>" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight1" aria-controls="offcanvasRight" role="button"><i
                                              class="fa-solid fa-pen-to-square"></i></span> <span
                                          class="badge rounded-pill bg-danger px-3 py-2" role="button" id="delpill<?=$row['pill_id']?>"><i
                                              class="fa-solid fa-trash"></i></span></td>
                              </tr>
                              <script>
                                $('#editpill<?=$row['pill_id']?>').click(function(){
                                    $('#offcanvasRightLabel1').html('แก้ไขข้อมูล | <?=$row['pill_name']?>');
                                    $.ajax({
                                              url: "page/pill_page_manage_edit.php?pill_id=<?=$row['pill_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_page_manage_edit').html(data);      
                                              }
                                          });
                                })
                                $('#delpill<?=$row['pill_id']?>').click(function(){
                                  if(confirm('คุณต้องการลบข้อมูลใช่หรือไม่?')){
                                    $.ajax({
                                              url: "page/action.php?pill_id=<?=$row['pill_id']?>&case=delpill",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#tr_pill<?=$row['pill_id']?>').remove();      
                                              }
                                          });
                                  }
                                })
                              </script>
         <?php }?>
      
        <?php
            break;
            case "delpill":
              $sql = "DELETE FROM `phamacy_pill` WHERE `pill_id`='".$_GET['pill_id']."'";
              $query = mysqli_query($con,$sql);
              break;
            case "addcustomer_form":
              $sql = "INSERT INTO `phamacy_customer`( `customer_hn`, `customer_prename`, `customer_name`, `customer_tel`) VALUES ('".$_POST['customer_hn']."','".$_POST['customer_prename']."','".$_POST['customer_name']."','".$_POST['customer_tel']."')";
              $query = mysqli_query($con,$sql);
              break;
            case "addcustomer_form_to_queue":
              $sql = "INSERT INTO `phamacy_customer`( `customer_hn`, `customer_prename`, `customer_name`, `customer_tel`) VALUES ('".$_POST['customer_hn']."','".$_POST['customer_prename']."','".$_POST['customer_name']."','".$_POST['customer_tel']."')";
              $query = mysqli_query($con,$sql);
              $sql = "SELECT * FROM `phamacy_customer` ORDER BY customer_id DESC";
              $query = mysqli_query($con,$sql);
              $row = mysqli_fetch_array($query);
              $sql = "INSERT INTO `phamacy_queue`(`customer_id`,`queue_status`) VALUES ('".$row['customer_id']."','')";
              $query = mysqli_query($con,$sql);
              break;
            case "customer_tbl":
              ?>
              <?php 
         $i = 0;
           $sql = "SELECT * FROM `phamacy_customer` ORDER BY `customer_id` DESC";
           $query = mysqli_query($con,$sql);
           while($row = mysqli_fetch_array($query)){
            $i++;
         ?>
          <tr id="tr_cus<?=$row['customer_id']?>">
                            <th scope="row"><?=$i?></th>
                            <td><?=$row['customer_hn']?></td>
                            <td><?=$row['customer_prename']?><?=$row['customer_name']?></td>
                            <td><?=$row['customer_tel']?></td>
                            <td><?=$row['customer_time_upd']?></td>
                            <td><span class="badge rounded-pill bg-warning px-3 py-2 mx-2" id="editcus<?=$row['customer_id']?>" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" role="button"><i
                                              class="fa-solid fa-pen-to-square"></i></span> <span
                                          class="badge rounded-pill bg-danger px-3 py-2" role="button" id="delcus<?=$row['customer_id']?>"><i
                                              class="fa-solid fa-trash"></i></span></td>
                        </tr>
                           
                        <script>
                                $('#editcus<?=$row['customer_id']?>').click(function(){
                                    $('#offcanvasRightLabel').html('แก้ไขข้อมูล | <?=$row['customer_name']?>');
                                    $.ajax({
                                              url: "page/customer_page_formedit.php?customer_id=<?=$row['customer_id']?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#customer_page_formedit').html(data);      
                                              }
                                          });
                                })
                                $('#delcus<?=$row['customer_id']?>').click(function(){
                                  if(confirm('คุณต้องการลบข้อมูลใช่หรือไม่?')){
                                    $.ajax({
                                              url: "page/action.php?customer_id=<?=$row['customer_id']?>&case=delcustomer",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#tr_cus<?=$row['customer_id']?>').remove();      
                                              }
                                          });
                                  }
                                })
                              </script>
         <?php }?>
         <?php
              break;
              case "editcustomer_form":
                $sql = "UPDATE `phamacy_customer` SET `customer_hn`='".$_POST['customer_hn']."',`customer_prename`='".$_POST['customer_prename']."',`customer_name`='".$_POST['customer_name']."',`customer_tel`='".$_POST['customer_tel']."' WHERE `customer_id`='".$_POST['customer_id']."'";
                $query = mysqli_query($con,$sql);
                break;
              case "delcustomer":
                $sql = "DELETE FROM `phamacy_customer` WHERE `customer_id`='".$_GET['customer_id']."'";
                $query = mysqli_query($con,$sql);
                break;
              case "search_hn_queue":
                ?>
                <?php 
                $i = 0;
                  $sql = "SELECT * FROM `phamacy_customer` WHERE `customer_hn` LIKE '%".$_POST['customer_hn']."%'";
                  $query = mysqli_query($con,$sql);
                  while($row = mysqli_fetch_array($query)){
                   $i++;
                ?>
                <div class="col-12 mt-2 py-3 px-4 border rounded">
                <div class="row">
                    <div class="col-6">
                        <b>ชื่อ: <?=$row['customer_name']?> </b>
                    </div>
                    <div class="col-6">
                        <b role="button"
                            class="badge rounded-pill bg-light text-dark border m-1 float-end" id="addqueue<?=$row['customer_id']?>">เพิ่มลงคิว</b>
                    </div>
                </div>
            </div>
            <script>
              $('#addqueue<?=$row['customer_id']?>').click(function(){
                  let queue_num = $('#queue_num').val();
                  let queue_num_add = parseInt(queue_num) + parseInt(1);
                                    $.ajax({
                                              url: "page/action.php?customer_id=<?=$row['customer_id']?>&case=addqueue",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#addqueue<?=$row['customer_id']?>').html('<i class="fa-solid fa-person-circle-check text-success"></i> อยู่ในคิว');
                                                  $('#queue_num').val(queue_num_add);
                                                  $('#numqueue').html(queue_num_add);
                                              }
                                          });
                                })
            </script>
                <?php }?>
                <?php
                break;
                case "addqueue":
                  $sql = "INSERT INTO `phamacy_queue`(`customer_id`,`queue_status`) VALUES ('".$_GET['customer_id']."','')";
                  $query = mysqli_query($con,$sql);
                  break;
                case "removeQueue":
                  $sql = "DELETE FROM phamacy_queue WHERE queue_id = '".$_GET['queue_id']."'";
                  $query = mysqli_query($con,$sql);
                  break;
                case "cusqueue_tbl":
                  ?>
                  <?php 
                  $i = 0;
                    $sql = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_customer ON phamacy_customer.customer_id = phamacy_queue.customer_id WHERE `time_queue_upd` LIKE '%".date('Y-m-d')."%'";
                    $query = mysqli_query($con,$sql);
                    $num = mysqli_num_rows($query);
                    while($row = mysqli_fetch_array($query)){
                     $i++;
                  ?>
                 <tr id="forRemove<?=$row['queue_id']?>">
                            <th scope="row"><?=$i?></th>
                            <td><?=$row['customer_hn']?></td>
                            <td><?=$row['customer_prename']?><?=$row['customer_name']?></td>
                            <td><?=$row['time_queue_upd']?></td>
                            <?php if($row['queue_status'] == 1){?>
                              <td><span class="badge rounded-pill bg-light border text-dark" role="button" id="pickqueue<?=$i?>"> <i class="fa-solid fa-circle-check text-success"></i> จ่ายยาแล้ว</span>
                            </td>
                              <?php }else{?>
                                <td><span class="badge rounded-pill bg-light border text-dark btn-queue px-3" role="button" id="pickqueue<?=$i?>">เลือก</span>
                                <span class="badge rounded-pill bg-secondary border" id="history_queue<?=$row['customer_id']?>" role="button"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                    aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                                <span class="badge rounded-pill bg-danger border" id="del_queue<?=$row['queue_id']?>" role="button"
                                    >นำออก</span>
                            </td>
                                <?php }?>
                           
                        </tr>
                        <script>
                          $('#del_queue<?=$row['queue_id']?>').click(function(){
                            
                            $.ajax({
                                              url: "page/action.php?queue_id=<?=$row['queue_id']?>&case=removeQueue",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                $('#forRemove<?=$row['queue_id']?>').remove();
                                              }
                                          });
                          })
                        </script>
                        <script>
                          $('#history_queue<?=$row['customer_id']?>').click(function(){
                            $('#offcanvasRightLabel').html('ประวัติการใช้งาน | <?=$row['customer_prename']?><?=$row['customer_name']?> ');
                            $.ajax({
                                              url: "page/action.php?customer_id=<?=$row['customer_id']?>&case=historyqueue&num=<?=$i?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('.offcanvas-body').html(data);
                                              }
                                          });

                          })
                          $('#pickqueue<?=$i?>').click(function(){
                              $('.btn-queue').html('เลือก');
                              $('#next').prop('disabled',false);
                              $('#pickqueue<?=$i?>').html('<i class="fa-solid fa-user-check text-success"></i> เลือกแล้ว');
                              $('#print_form #customer_id').val('<?=$row['customer_id']?>');
                              $('#print_form #customer_hn').val('<?=$row['customer_hn']?>');
                              $('#print_form #customer_name').val('<?=$row['customer_name']?>');
                              $('#print_form #queue_id').val('<?=$row['queue_id']?>');
                          })
                        </script>
                  <?php }?>
                  <script>
                    $('#numqueue').html('<?=$num?>');
                  </script>
                  <?php
                  break;
                case "cusqueue_accordian":
                  ?>
                  <?php 
                  $i = 0;
                    $sql = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_customer ON phamacy_customer.customer_id = phamacy_queue.customer_id WHERE `time_queue_upd` LIKE '%".date('Y-m-d')."%'";
                    $query = mysqli_query($con,$sql);
                    while($row = mysqli_fetch_array($query)){
                     $i++;
                  ?>
                <div class="accordion-item" id="forRemove1<?=$row['queue_id']?>">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo<?=$i?>" aria-expanded="false" aria-controls="collapseTwo">
                            <?=$row['customer_prename']?><?=$row['customer_name']?> 
                            <?php if($row['queue_status'] == 1){?>
                              <span class="badge rounded-pill bg-light border text-dark mx-2 "
                                role="button" id="pickqueue1<?=$i?>"><i class="fa-solid fa-circle-check text-success"></i> จ่ายยาแล้ว</span>
                              <?php }else{?>
                                <span class="badge rounded-pill bg-light border text-dark mx-2 btn-queue1"
                                role="button" id="pickqueue1<?=$i?>">เลือก</span>
                                <span class="badge rounded-pill bg-danger border" id="del_queue1<?=$row['queue_id']?>" role="button"
                                    >นำออก</span>
                                <?php }?>
                          
                        </button>
                    </h2>
                    <div id="collapseTwo<?=$i?>" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>เลข HN :</strong> <?=$row['customer_hn']?> <br>
                            <strong>ชื่อ :</strong> <?=$row['customer_prename']?><?=$row['customer_name']?> <br>
                            <strong>เบอร์โทรศัพท์ :</strong> <?=$row['customer_tel']?> <br>
                            <strong>เวลาที่เข้าใช้บริการ :</strong> <?=$row['time_queue_upd']?> <br>
                            <strong>สถานะ :</strong> รอจ่ายยา
                            <span class="badge rounded-pill bg-secondary border" role="button"
                                data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                aria-controls="offcanvasRight">ประวัติการใช้งาน</span>
                        </div>
                    </div>
                </div>
                <script>
                          $('#del_queue1<?=$row['queue_id']?>').click(function(){
                            
                            $.ajax({
                                              url: "page/action.php?queue_id=<?=$row['queue_id']?>&case=removeQueue",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                $('#forRemove1<?=$row['queue_id']?>').remove();
                                              }
                                          });
                          })
                        </script>
                <script>
                  $('#history_queue1<?=$row['customer_id']?>').click(function(){
                            $('#offcanvasRightLabel').html('ประวัติการใช้งาน | <?=$row['customer_prename']?><?=$row['customer_name']?> ');
                            $.ajax({
                                              url: "page/action.php?customer_id=<?=$row['customer_id']?>&case=historyqueue&num=<?=$i?>",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('.offcanvas-body').html(data);
                                              }
                                          });

                          })
                          $('#pickqueue1<?=$i?>').click(function(){
                              $('.btn-queue1').html('เลือก');
                              $('#next').prop('disabled',false);
                              $('#pickqueue1<?=$i?>').html('<i class="fa-solid fa-user-check text-success"></i> เลือกแล้ว');
                              $('#print_form #customer_id').val('<?=$row['customer_id']?>');
                              $('#print_form #customer_hn').val('<?=$row['customer_hn']?>');
                              $('#print_form #customer_name').val('<?=$row['customer_name']?>');
                              $('#print_form #queue_id').val('<?=$row['queue_id']?>');
                          })
                        </script>
                  <?php }?>
                
                  <?php
                  break;
                  case "confirmpill":
                    $sql = "INSERT INTO `phamacy_confirmpill`( `pill_id`, `queue_id`, `pill_name`, `type_pill_name`, `pill_intenseness`, `pill_method`, `pill_timehour`, `pill_symptom`, `pill_seed`, `pill_note`, `pill_notemore`,`pill_seed_time`, `pill_seed_day_time`, `pill_expire`) VALUES ('".$_POST['pill_id']."','".$_POST['queue_id']."','".$_POST['pill_name']."','".$_POST['type_pill_name']."','".$_POST['pill_intenseness']."','".$_POST['pill_method']."','".$_POST['pill_timehour']."','".$_POST['pill_symptom']."','".$_POST['pill_seed']."','".$_POST['pill_note']."','".$_POST['pill_notemore']."','".$_POST['pill_seed_time']."','".$_POST['pill_seed_day_time']."','".$_POST['pill_expire']."')";
                    $query = mysqli_query($con,$sql);
                    break;
                  case "confirmpill_remove":
                    $sql = "DELETE FROM `phamacy_confirmpill` WHERE `pill_id` = '".$_POST['pill_id']."' AND `queue_id` = '".$_POST['queue_id']."'";
                    $query = mysqli_query($con,$sql);
                    break;
                  case "finishprint":
                    $sql_q = "SELECT * FROM `phamacy_queue` WHERE `queue_id` = '".$_GET['queue_id']."'";
                    $query_q = mysqli_query($con,$sql_q);
                    $row_q = mysqli_fetch_array($query_q);
                    $sql = "UPDATE `phamacy_queue` SET `queue_status`='1',`time_queue_upd`='".$row_q['time_queue_upd']."' WHERE `queue_id`='".$_GET['queue_id']."'";
                    $query = mysqli_query($con,$sql);
                    break;
                  case "historyqueue":
                   
                    ?>
<div class="accordion" id="accordionExample">
  <?php 
  
   $sql_q = "SELECT * FROM `phamacy_queue` WHERE `customer_id` = '".$_GET['customer_id']."' AND queue_status = 1";
   $query_q = mysqli_query($con,$sql_q);
   while($row_q = mysqli_fetch_array($query_q)){
  ?>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne<?=$row_q['queue_id']?>" aria-expanded="true" aria-controls="collapseOne<?=$row_q['queue_id']?>">
         <?=$row_q['time_queue_upd']?>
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
    while($row_pill = mysqli_fetch_array($query_pill)){
      $sql_type = "SELECT `type_pill_id` FROM `phamacy_type_pill` WHERE `type_pill_name` = '".$row_pill['type_pill_name']."'";
      $query_type = mysqli_query($con,$sql_type);
      $row_type = mysqli_fetch_array($query_type);
      @$type_pill_id[$row_q['queue_id']] .= ''.$row_type['type_pill_id'].',';
      @$pill_id[$row_q['queue_id']] .= ''.$row_pill['pill_id'].',';
      @$w[$row_q['queue_id']]++;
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
<button class="btn btn-sm btn-light text-dark border w-100" id="btnagain<?=$row_q['queue_id']?>">ทำรายการอีกครั้ง</button>
<script>
  $('#btnagain<?=$row_q['queue_id']?>').click(function(){
      $('[data-bs-dismiss="offcanvas"]').click();
      $('#pickqueue<?=$_GET['num']?>').click();
      $('#pickqueue1<?=$_GET['num']?>').click();
      $('#print_form #pill_id').val('<?=$pill_id[$row_q['queue_id']]?>');
      $('#next').click();
      $('#next').click();
      $('#next').click();
      $('#print_form #type_pill_id').val('<?=$type_pill_id[$row_q['queue_id']]?>');
     
  })
</script>
      </div>
    </div>
  </div>
  <?php }?>
  
</div>
                    <?php
                    break;
                    case "type_pill_id_option_main":

                     
     $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_id` ASC";
     $query = mysqli_query($con,$sql);
     while($row = mysqli_fetch_array($query)){
      if($row['type_pill_id'] > 13 && $row['type_pill_id'] < 29 || $row['type_pill_id'] == 35){
   ?>
   <?php if($row['type_pill_id'] == 17){?>
   <script>
    $('[data-value="<?=$row['type_pill_name']?>"]').show();
   </script>
   <?php 
            $sql_35 = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` WHERE type_pill_id = 35 ORDER BY `type_pill_id` ASC";
            $query_35 = mysqli_query($con,$sql_35);
            $row_35 = mysqli_fetch_array($query_35);
   ?>
     <script>
    $('[data-value="<?=$row_35['type_pill_name']?>"]').show();
   </script>
   <?php }else{?>
    <script>
    $('[data-value="<?=$row['type_pill_name']?>"]').show();
   </script>
    <?php }?>
   <!-- <div class="dropdown-menu-item" data-value="<?=$row['type_pill_name']?>"><?=$row['type_pill_name']?></div>
   <script>
                    $('#click_<?=$row['type_pill_id']?>').click(function(){
                        $('.dropdown-select').html('<?=$row['type_pill_name']?>');
                        $('.dropdown-menu-item').removeClass('is-select');
                        $('#click_<?=$row['type_pill_id']?>').addClass('is-select');
                        $('.dropdown-menu').hide();
                        $('option').prop('selected',false);
                        $('#selected<?=$row['type_pill_id']?>').prop('selected',true);
                        $('[name="type_pill_id"]').val('<?=$row['type_pill_name']?>');
                    })
                   </script> -->
                <?php }else{?>
    <script>
    $('[data-value="<?=$row['type_pill_name']?>"]').hide();
   </script>
<?php
                }
                
              }
                      break;
                    case "type_pill_id_option_forrant":

                     
     $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_id` ASC";
     $query = mysqli_query($con,$sql);
     while($row = mysqli_fetch_array($query)){
      if($row['type_pill_id'] < 14 || $row['type_pill_id'] > 28){
   ?>
    <script>
    $('[data-value="<?=$row['type_pill_name']?>"]').show();
   </script>
                   <!-- <div class="dropdown-menu-item" data-value="<?=$row['type_pill_name']?>" id="click_<?=$row['type_pill_id']?>"><?=$row['type_pill_name']?></div>
                   <script>
                    $('#click_<?=$row['type_pill_id']?>').click(function(){
                        $('.dropdown-select').html('<?=$row['type_pill_name']?>');
                        $('.dropdown-menu-item').removeClass('is-select');
                        $('#click_<?=$row['type_pill_id']?>').addClass('is-select');
                        $('.dropdown-menu').hide();
                        $('[name="type_pill_id"]').val('<?=$row['type_pill_name']?>');
                    })
                   </script> -->
                <?php }else{?>
                  <script>
    $('[data-value="<?=$row['type_pill_name']?>"]').hide();
   </script>
                  <?php }
                }
                      break;
  default:
    echo "ERROR";
}
?>