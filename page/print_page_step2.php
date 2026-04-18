<?php 
include('connect.php');
?>
<div class="row">
    <div class="col-6 text-start">
        <h3 class="">อาการป่วย</h3>
    </div>
    <div class="col-6 text-end">
        <h6 class="mt-3" id="shownamecustomer">ชื่อคนไข้ : xxxx xxxxx #HN : xxxxxxxx</h6>
        <script>
    $('#shownamecustomer').html('ชื่อคนไข้ : '+$('#print_form #customer_name').val()+' #HN : '+$('#print_form #customer_hn').val()+'');
</script>
    </div>
</div>

<hr>
<div class="container-fluid">
    <div class="row">
    <?php 
                $exp = explode(',',$_GET['type_pill_id']);
                for($i = 0;$i < count($exp);$i++){?>
                <script>
                    $('#btntypepill<?=$exp[$i]?>').removeClass('btn-light text-dark');
                    $('#btntypepill<?=$exp[$i]?>').addClass('btn-secondary text-light');
                    // $('#next').prop('disabled',false);
                </script>
<?php
                }
                    ?>
        <div class="col-12">
            <b>โรคหลัก</b>
            <hr>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill14" onclick="addtypepill('14')">AR</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill15" onclick="addtypepill('15')">Rhinitis/Sinusitis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill16" onclick="addtypepill('16')">Bronchitis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill17" onclick="addtypepill('17')">Tonsilitis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill35" onclick="addtypepill('35')">Pharyngitis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill18" onclick="addtypepill('18')">OME</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill19" onclick="addtypepill('19')">Otitis</button>

            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill20" onclick="addtypepill('20')">BBPV/Meniere</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill21" onclick="addtypepill('21')">ประสาทหูเสื่อม</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill22" onclick="addtypepill('22')">Gerd and Gastritis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill23" onclick="addtypepill('23')">Lymphadinitis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill24" onclick="addtypepill('24')">Epitaxis</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill25" onclick="addtypepill('25')">Hoarseness</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill26" onclick="addtypepill('26')">Migraine</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill27" onclick="addtypepill('27')">Peripheral Neuropathy</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill28" onclick="addtypepill('28')">TMD</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-2" id="btntypepill_more">ยาอื่นๆ</button>
            <button role="button" class="btn btn-secondary text-light border btn-sick1 btn-typepill m-2" id="btntypepill_mored" style="display:none;">ยาอื่นๆ</button>
        </div>
        <script>
            $('#btntypepill_more').click(function(){
                $('#btntypepill_mored').show();
                $('#type_pill_page').show();
                $('#btntypepill_more').hide();
            })
            $('#btntypepill_mored').click(function(){
                $('#btntypepill_mored').hide();
                $('#type_pill_page').hide();
                $('#btntypepill_more').show();
            })
        </script>
        <div class="col-12" id="type_pill_page" style="display:none;">
        <b>ยาอื่นๆ</b>
            <hr>
           <?php $sql = "SELECT `type_pill_id`, `type_pill_name` FROM `phamacy_type_pill` ORDER BY `type_pill_name` ASC";
     $query = mysqli_query($con,$sql);
     while($row = mysqli_fetch_array($query)){
      if($row['type_pill_id'] < 14 || $row['type_pill_id'] > 28){
   ?>
                 <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill<?=$row['type_pill_id']?>" onclick="addtypepill('<?=$row['type_pill_id']?>')"><?=$row['type_pill_name']?></button>
                <?php }}?>
            <!-- <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill5" onclick="addtypepill('5')">Antihistamine</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill7" onclick="addtypepill('7')">Antibiotics</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill6" onclick="addtypepill('6')">ยาแก้ไอ</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill8" onclick="addtypepill('8')">ยาระบบทางเดินอาหาร</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill9" onclick="addtypepill('9')">ยาเสริมระบบทางเดินอาหาร</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill10" onclick="addtypepill('10')">ยาแก้ปวด</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill30" onclick="addtypepill('30')">ยาหู</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill12" onclick="addtypepill('12')">ยาหยอดหู</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill20" onclick="addtypepill('20')">ประสาทหูเสื่อม</button>
            <button role="button" class="btn btn-light text-dark border btn-sick1 btn-typepill m-1" id="btntypepill13" onclick="addtypepill('13')">ยาอื่นๆ</button> -->
        </div>
        <!-- <div class="col-12">
            <h6>เพิ่มเติม</h6>
            <button role="button" class="btn btn-light border text-dark btn-sick1 btn-typepill m-1" onclick="addtypepill(5)">Antihistamine</button>
        </div> -->
    </div>
</div>
<script>
    function addtypepill(x){
        var type_pill_id = $('#print_form #type_pill_id').val();
        if ($('#btntypepill'+x+'').hasClass('btn-light') == true) {
            $('#btntypepill' + x + '').removeClass('btn-light text-dark');
            $('#btntypepill' + x + '').addClass('btn-secondary text-light');
            $('#print_form #type_pill_id').val(type_pill_id+','+x+'');
            $('#next').prop('disabled',false);
                } else {
                    $('#btntypepill' + x + '').removeClass('btn-light text-dark');
                    $('#btntypepill' + x + '').addClass('btn-light text-dark');
                    document.getElementById("type_pill_id").value = type_pill_id.replace(','+x+'', "");
                }
    }
</script>