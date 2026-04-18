<?php
@session_start();

require('fpdf184/fpdf.php');

$con = new mysqli("localhost","zppszwh5","B0ok@1234","zppszwh5_phamacy");
// $con = new mysqli("localhost","root","","phamacy_db");

$con -> set_charset("utf8");
// Check connection
if ($con -> connect_errno) {
  echo "Failed to connect to MySQL: " . $con -> connect_error;
}




// $id = $_GET['id'];
// $sql2="SELECT * FROM bill_receipt WHERE id = '$id'";
// $result2 = mysqli_query($con,$sql2);
// $sql3="SELECT * FROM bill_receipt WHERE id = '$id'";
// $result2 = mysqli_query($con,$sql3);
// $row2 = mysqli_fetch_array($result2);

	function DateThai($strDate)
	{
		$strYear = date("Y",strtotime($strDate))+543;
		$strMonth= date("n",strtotime($strDate));
		$strDay= date("j",strtotime($strDate));
		$strHour= date("H",strtotime($strDate));
		$strMinute= date("i",strtotime($strDate));
		$strSeconds= date("s",strtotime($strDate));
		$strMonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
		$strMonthThai=$strMonthCut[$strMonth];
		return "$strDay $strMonthThai $strYear";
	}
    function Convert($amount_number)
{
    $amount_number = number_format($amount_number, 2, ".","");
    $pt = strpos($amount_number , ".");
    $number = $fraction = "";
    if ($pt === false) 
        $number = $amount_number;
    else
    {
        $number = substr($amount_number, 0, $pt);
        $fraction = substr($amount_number, $pt + 1);
    }

    $ret = "";
    $baht = ReadNumber ($number);
    if ($baht != "")
        $ret .= $baht . "บาท";

    $satang = ReadNumber($fraction);
    if ($satang != "")
        $ret .=  $satang . "สตางค์";
    else 
        $ret .= "ถ้วน";
    return $ret;
}
 
function ReadNumber($number)
{
    $position_call = array("แสน", "หมื่น", "พัน", "ร้อย", "สิบ", "");
    $number_call = array("", "หนึ่ง", "สอง", "สาม", "สี่", "ห้า", "หก", "เจ็ด", "แปด", "เก้า");
    $number = $number + 0;
    $ret = "";
    if ($number == 0) return $ret;
    if ($number > 1000000)
    {
        $ret .= ReadNumber(intval($number / 1000000)) . "ล้าน";
        $number = intval(fmod($number, 1000000));
    }

    $divider = 100000;
    $pos = 0;
    while($number > 0)
    {
        $d = intval($number / $divider);
        $ret .= (($divider == 10) && ($d == 2)) ? "ยี่" : 
            ((($divider == 10) && ($d == 1)) ? "" :
            ((($divider == 1) && ($d == 1) && ($ret != "")) ? "เอ็ด" : $number_call[$d]));
        $ret .= ($d ? $position_call[$pos] : "");
        $number = $number % $divider;
        $divider = $divider / 10;
        $pos++;
    }
    return $ret;
}
function nextrow($x){
    $x = $x * 6;
    return $x ;
}

$pdf = new FPDF('P', 'mm', array(80, 50));
$pdf->AliasNbPages();
$exp = explode(',',$_GET['pill_id']);
$sql = "SELECT * FROM `phamacy_queue` INNER JOIN phamacy_customer ON phamacy_customer.customer_id = phamacy_queue.customer_id WHERE phamacy_queue.queue_id = '".$_GET['queue_id']."'";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);
for($i = 0;$i < count($exp);$i++){
    $sql_pill = "SELECT * FROM `phamacy_confirmpill` WHERE `queue_id` = '".$_GET['queue_id']."' AND `pill_id` = '".$exp[$i]."'";
    $query_pill = mysqli_query($con,$sql_pill);
    $row_pill = mysqli_fetch_array($query_pill);
$pdf->AddPage();
// $pdf->Image('473030.jpg', 19, 5, -4000);
/* $pdf->Image('../img/logo.jpg',15,0,-250); */
$pdf->AddFont('THSarabun','','THSarabun.php');
$pdf->AddFont('THSarabunB','','THSarabunB.php');
$pdf->AddFont('THSarabunBI','','THSarabunBI.php');


$pdf->SetFont('THSarabunB','',18);
//  $pdf->text(28,11,iconv( 'UTF-8','TIS-620','คลินิคหมอจิตตกาจ'),30,1,"C");
 $pdf->SetFont('THSarabunB','',12);
//  $pdf->text(18,20,iconv( 'UTF-8','TIS-620','89/3-4 ม.1 ต.ป่าตาล อ.เมือง จ.ลพบุรี'),20,1,"C");
//  $pdf->text(28,25,iconv( 'UTF-8','TIS-620','โทร: 082-424-1994'),20,1,"C");
//   $pdf->Line(3, 28, 75, 28);
$x = 1;
$pdf->SetFont('THSarabunB','',12);
 $pdf->text(3,nextrow(1),iconv( 'UTF-8','TIS-620','ชื่อ: '),20,1,"C");
 $pdf->text(3,nextrow(2),iconv( 'UTF-8','TIS-620','วันที่:'),20,1,"C");
 $pdf->text(3,nextrow(3),iconv( 'UTF-8','TIS-620','ชื่อยา:'),20,1,"C");
//  $pdf->text(35,nextrow(3),iconv( 'UTF-8','TIS-620','ความแรง:'),20,1,"C");
//  $pdf->text(56,nextrow(3),iconv( 'UTF-8','TIS-620','มก.'),20,1,"C");

 $pdf->SetFont('THSarabun','',12);
 $pdf->text(8,nextrow(1),iconv( 'UTF-8','TIS-620',$row['customer_prename'].$row['customer_name']),20,1,"C");
 $pdf->text(12,nextrow(3),iconv( 'UTF-8','TIS-620',$row_pill['pill_name']),20,1,"C");
//  $pdf->text(50,nextrow(3),iconv( 'UTF-8','TIS-620',$row_pill['pill_intenseness']),20,1,"C");
 $pdf->text(10,nextrow(2),iconv( 'UTF-8','TIS-620',DateThai(date('Y-m-d'))),20,1,"C");
 $pdf->SetFont('THSarabunB','',12);
//  $pdf->text(3,nextrow(3),iconv( 'UTF-8','TIS-620','ชื่อยา: '.$row_pill['pill_name'].' ความแรง: '.$row_pill['pill_intenseness'].' มก.'),20,1,"C");
 $pdf->SetFont('THSarabunB','',16);
 $pdf->text(3,nextrow(4),iconv( 'UTF-8','TIS-620','ทานครั้งละ '.$row_pill['pill_seed_time'].' เม็ด วันละ '.$row_pill['pill_seed_day_time'].' ครั้ง'),20,1,"C");
//  $pdf->text(35,nextrow(4),iconv( 'UTF-8','TIS-620',''),20,1,"C");

$exp_met = explode(',', $row_pill['pill_method']);
$row_pill['pill_method'] = '';

if (array_search("ก่อนอาหาร 30 นาที", $exp_met) !== false) {
  $row_pill['pill_method'] .= 'ก่อนอาหาร 30 นาที ';
}
if (array_search("หลังอาหาร 30 นาที", $exp_met) !== false) {
  $row['pill_method'] .= 'หลังอาหาร 30 นาที ';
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



 $pdf->text(3,nextrow(5),iconv( 'UTF-8','TIS-620',''.$row_pill['pill_method'].''),20,1,"C");
 $pdf->SetFont('THSarabun','',12);
 $pdf->text(3,nextrow(6),iconv( 'UTF-8','TIS-620','จำนวนยา '.$row_pill['pill_seed'].' เม็ด '),20,1,"C");
// $exp_note = explode(',',$row_pill['pill_note']);

// for($o = 0; $o < count($exp_met) ; $o++){
//     $w = (count($exp_met)-1) - $o;
//     if($exp_met[$w] == 'ก่อนอาหาร 30 นาที'){
//         $x = $x + 4;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x ,54,iconv( 'UTF-8','TIS-620','ก่อนอาหาร 30 นาที'),20,1,"C");
//         $a = 1;
//     }
//     elseif($exp_met[$w] == 'หลังอาหาร 30 นาที'){
       
//         $x = $x + 4;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','หลังอาหาร 30 นาที'),20,1,"C");
//         $a = 1;
//     }
//     elseif($exp_met[$w] == 'หลังอาหารทันที'){
//         $x = $x + 4;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','หลังอาหารทันที'),20,1,"C");
//     }
//     elseif($exp_met[$w] == 'เช้า'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 5;
//         }
//         $x = $x + $k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','เช้า'),20,1,"C");
//     }
//     elseif($exp_met[$w] == 'กลางวัน'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 5;
//         }
//         $x = $x + $k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','กลางวัน'),20,1,"C");
//         $b = 1;
//     }
//     elseif($exp_met[$w] == 'เย็น'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 5;
//         }
//         if($b > 0){
//             $k = $k+5;
//         }
//         $x = $x + $k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','เย็น'),20,1,"C");
//     }
//     elseif($exp_met[$w] == 'ก่อนนอน'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 5;
//         }
//         if($b > 0){
//             $k = $k+5;
//         }
//         $x = $x + $k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,54,iconv( 'UTF-8','TIS-620','ก่อนนอน'),20,1,"C");
//     }
// }

if($row_pill['pill_notemore'] != ''){
    $row_pill['pill_note'] .= $row_pill['pill_notemore'];
}
$row_pill['pill_note'] = str_replace(',',' ',$row_pill['pill_note']);
$pdf->text(3,nextrow(7),iconv( 'UTF-8','TIS-620','หมายเหตุ : '.$row_pill['pill_note'].''),20,1,"C");

// if($row_pill['pill_notemore'] != ''){
//     $x = $x +6;
//     $pdf->text(3,$x,iconv( 'UTF-8','TIS-620',$row_pill['pill_notemore']),20,1,"C");
// }
// if($row_pill['pill_timehour'] != '' || $row_pill['pill_symptom'] != ''){
//     $x = $x +6;
//     $pdf->SetFont('THSarabunB','',12);
//     $pdf->text(3,$x,iconv( 'UTF-8','TIS-620','ทุกๆ '.$row_pill['pill_timehour'].' ชม. หรือเมื่อมีอาการ '.$row_pill['pill_timehour'].''),20,1,"C");
// }
// $x = 13;

// for($o = 0; $o < count($exp_note) ; $o++){
//     if($exp_note[$o] == 'ทานแล้ววิงเวียนศรีษะ'){
//         $x = $x +3;
//         $pdf->SetFont('THSarabunB','',12);
       
//         $a = 1;
//     }elseif($exp_note[$o] == 'ทานแล้วง่วง'){
//         if($a > 0){
//             $k = 26;
//             $a = 0;
//         }else{
//             $k = 20;
//         }
//         $x = $x +$k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,60,iconv( 'UTF-8','TIS-620','ทานแล้วง่วง'),20,1,"C");
//     }elseif($exp_note[$o] == 'ทานติดต่อกันจนหมด'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 20;
//         }
//         $x = $x +$k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,60,iconv( 'UTF-8','TIS-620','ทานติดต่อกันจนหมด'),20,1,"C");
//     }elseif($exp_note[$o] == 'หยุดยาเมื่อหมดอาการ'){
//         if($a > 0){
//             $k = 25;
//             $a = 0;
//         }else{
//             $k = 20;
//         }
//         $x = $x +$k;
//         $pdf->SetFont('THSarabunB','',12);
//         $pdf->text($x,60,iconv( 'UTF-8','TIS-620','หยุดยาเมื่อหมดอาการ'),20,1,"C");
//     }
// }

 
//  $pdf->SetFont('THSarabunB','',12);
//  $pdf->text(3,87,iconv( 'UTF-8','TIS-620','O ทานแล้วเวียนศรีษะ'),20,1,"C");
//  $pdf->text(35,87,iconv( 'UTF-8','TIS-620','O ทานแล้วง่วง'),20,1,"C");
//  $pdf->text(3,93,iconv( 'UTF-8','TIS-620','O ทานติดต่อกันจนหมด'),20,1,"C");
//  $pdf->text(35,93,iconv( 'UTF-8','TIS-620','O หยุดยาเมื่อหมดอาการ'),20,1,"C");
//  $pdf->text(3,99,iconv( 'UTF-8','TIS-620','O อื่นๆ.......................................'),20,1,"C");
// $x = $x +6;
//  $pdf->Line(3, nextrow(6) , 75, nextrow(6) );
$pdf->SetFont('THSarabun','',12);
 $pdf->text(3, nextrow(8) ,iconv( 'UTF-8','TIS-620','วันหมดอายุ '.DateThai($row_pill['pill_expire']).''),20,1,"C");

//  $x = $x -1;
//  $pdf->text(30,$x,iconv( 'UTF-8','TIS-620',$row_pill['pill_expire']),20,1,"C");
//  if($row_pill['pill_symptom'] != '' || $row_pill['pill_timehour'] != ''){
//     $pdf->SetFont('THSarabunB','',15);
//     $pdf->text(3.5,72,iconv( 'UTF-8','TIS-620','/'),20,1,"C");
//     $pdf->SetFont('THSarabunB','',12);
//     $pdf->text(18,71,iconv( 'UTF-8','TIS-620',$row_pill['pill_timehour']),20,1,"C");
//     $pdf->text(47,71,iconv( 'UTF-8','TIS-620',$row_pill['pill_symptom']),20,1,"C");
// }






}
//  $pdf->text(3,32,iconv( 'UTF-8','TIS-620','90 หมู่ 5 ตำบลบางคูเวียง อำเภอบางกรวย จังหวัดนนทบุรี 11130'),0,1,"C");
//  $pdf->text(3,36,iconv( 'UTF-8','TIS-620','เลขประจำตัวผู้เสียภาษี 0125565023148'),0,1,"C");
//  $pdf->text(3,40,iconv( 'UTF-8','TIS-620','(สาขาที่ออกใบกำกับภาษีคือสาขาพลัสมอลล์บางใหญ่ สาขาที่ 00001)'),0,1,"C");
//  $pdf->text(3,44,iconv( 'UTF-8','TIS-620','โทรศัพท์ 061-0208717'),0,1,"C");
//  $pdf->SetFont('THSarabunB','',10);
//  $pdf->text(17,48,iconv( 'UTF-8','TIS-620','ใบกำกับภาษี / ใบเสร็จรับเงิน (ต้นฉบับ)'),0,1,"C");
//  $pdf->Line(3, 50, 65, 50);
//  $pdf->text(23,54,iconv( 'UTF-8','TIS-620','เลขที่'),0,1,"C");
//  $pdf->text(23,58,iconv( 'UTF-8','TIS-620','วันที่'),0,1,"C");
//  $pdf->text(23,62,iconv( 'UTF-8','TIS-620','ผู้ติดต่อ'),0,1,"C");
//  $pdf->text(33,54,iconv( 'UTF-8','TIS-620','SBD-'.$row2['id'].''),0,1,"C");
//  $pdf->text(33,58,iconv( 'UTF-8','TIS-620',''.DateThai($row2['date2']).''),0,1,"C");
//  $pdf->text(33,62,iconv( 'UTF-8','TIS-620','เฉลิมชาติ'),0,1,"C");
//  $pdf->Line(3, 64, 65, 64);
//  $pdf->text(3,68,iconv( 'UTF-8','TIS-620','ลูกค้า'),0,1,"C");
//  $pdf->SetFont('THSarabun','',7);
//  $pdf->text(3,74,iconv( 'UTF-8','TIS-620',''.$row2['customer_name'].''),0,1,"C");
//  $pdf->text(3,78,iconv( 'UTF-8','TIS-620',''.$row2['address'].''),0,1,"C");
//  $pdf->text(3,82,iconv( 'UTF-8','TIS-620','เลขประจำตัวผู้เสียภาษี '.$row2['taxpayer'].''),0,1,"C");
//  $pdf->Line(3, 86, 65, 86);
//  $pdf->SetFont('THSarabunB','',8);
//  $pdf->text(5,90,iconv( 'UTF-8','TIS-620','#'),0,1,"C");
//  $pdf->text(15,90,iconv( 'UTF-8','TIS-620','รายละเอียด'),0,1,"C");
//  $pdf->text(32,90,iconv( 'UTF-8','TIS-620','จำนวน'),0,1,"C");
//  $pdf->text(40,90,iconv( 'UTF-8','TIS-620','หน่วยละ'),0,1,"C");
//  $pdf->text(48,90,iconv( 'UTF-8','TIS-620','ส่วนลด'),0,1,"C");
//  $pdf->text(56,90,iconv( 'UTF-8','TIS-620','ยอดรวม'),0,1,"C");
//  $pdf->Line(3, 92, 65, 92);
//  $pdf->SetFont('THSarabun','',8);
//  $x = 92;
//  $result2 = mysqli_query($con,$sql2);
//     while ($row3 = mysqli_fetch_array($result2)){
//      @$j++;
//      $sql_sum = "SELECT SUM(sum_number) AS sum_number , `number`, `unit`, `rebate`, `num_rebate` FROM bill_receipt WHERE id = '".$row2['id']."'";
//      $result_sum = mysqli_query($con,$sql_sum);
//      $row_sum = mysqli_fetch_array($result_sum);
//      @$i_view1[$j]++;
//      $unit_result_view1 = ($row3['unit']/1.07);
//      if($row3['rebate'] == 'บาท'){
//          $unit_1[$j] = ($row3['unit']*$row3['number']);
//          $unit[$j] = ($row3['unit']*$row3['number'])-($row3['num_rebate']*$row3['number']);
//          @$sum_unit += @$unit[$j];
//          @$sum_unit11 += @$unit_1[$j];
//      }elseif($row3['rebate'] == 'เปอร์เซ็นต์'){
//          $unit_1[$j] = ($row3['unit']*$row3['number']);
//          $unit[$j] = ($row3['unit']*$row3['number'])-(((($row3['unit']*$row3['number'])*$row3['num_rebate'])/100));
//          @$sum_unit += @$unit[$j];
//          @$sum_unit11 += @$unit_1[$j];
//      }else{
//          $unit_1[$j] = ($row3['unit']*$row3['number']);
//          @$unit[$j] = $row3['unit']*$row3['number'];
//          @$sum_unit += @$unit[$j];
//          @$sum_unit11 += @$unit_1[$j];
//      }
//      if($row3['rebate'] == 'บาท'){
//         $show_rebate = ''.$row3['num_rebate'].'(฿)';
//     }elseif($row3['rebate'] == 'เปอร์เซ็นต์'){
//         $show_rebate = ''.$row3['num_rebate'].'(%)';
//     }else{
//         $show_rebate = '-';
//     }
//     $sum_unit1 = $sum_unit;
//     $sum_r = @$sum_unit11-@$sum_unit;
//     $sum_unit12 = $sum_unit/1.07;
//     @$VAT_view1 = $sum_unit12 * 0.07;
//     @$VAT_view12 = $sum_unit12 * 0.07;
//     $total_view1 = $sum_unit12 + $VAT_view12;
//  $x = $x + 4;
//  $pdf->text(5,$x,iconv( 'UTF-8','TIS-620',''.$j.''),0,1,"C");
//  $pdf->text(10,$x,iconv( 'UTF-8','TIS-620',''.$row3['details'].''),0,1,"C");
//  $pdf->text(34,$x,iconv( 'UTF-8','TIS-620',''.$row3['number'].''),0,1,"C");
//  $pdf->text(41,$x,iconv( 'UTF-8','TIS-620',''.number_format($row3['unit'],2).''),0,1,"C");
//  $pdf->text(50,$x,iconv( 'UTF-8','TIS-620',''.$show_rebate.''),0,1,"C");
//  $pdf->text(56,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$unit[$j]."",2).''),0,1,"C");
//    }
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $pdf->SetFont('THSarabunB','',8);
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ประเภทการชำระ'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.$row2['type_pay'].''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดเงินก่อนภาษีมูลค่าเพิ่ม'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format($sum_unit1,2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ส่วนลด'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$sum_r."",2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดเงินหลังหักภาษีมูลค่าเพิ่ม'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format($sum_unit12,2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ภาษีมูลค่าเพิ่ม 7 %'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$VAT_view12."",2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดรวมสุทธิ'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$total_view1."",2).''),0,1,"C");
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $x = $x + 4;
//  $pdf->text(12,$x,iconv( 'UTF-8','TIS-620',''.Convert($total_view1).''),0,1,"C");
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $x = $x + 10;
//  $pdf->Line(19, $x, 50, $x);
//  $x = $x + 4;
//  $pdf->text(32,$x,iconv( 'UTF-8','TIS-620','ผู้รับเงิน'),0,1,"C");
// //  $pdf->text(1,45,iconv( 'UTF-8','TIS-620','------------------------------------------'),0,1,"C");
// $pdf->AddPage();
// $pdf->Image('../logo.png', 17, 0, -300);
// /* $pdf->Image('../img/logo.jpg',15,0,-250); */
// $pdf->AddFont('THSarabun','','THSarabun.php');
// $pdf->AddFont('THSarabunB','','THSarabunB.php');


// $pdf->SetFont('THSarabun','',10);
//  $pdf->text(3,28,iconv( 'UTF-8','TIS-620','บริษัท เดอะ ฟู้ด รีพับลิค จำกัด'),0,1,"C");
//  $pdf->text(3,32,iconv( 'UTF-8','TIS-620','90 หมู่ 5 ตำบลบางคูเวียง อำเภอบางกรวย จังหวัดนนทบุรี 11130'),0,1,"C");
//  $pdf->text(3,36,iconv( 'UTF-8','TIS-620','เลขประจำตัวผู้เสียภาษี 0125565023148'),0,1,"C");
//  $pdf->text(3,40,iconv( 'UTF-8','TIS-620','(สาขาที่ออกใบกำกับภาษีคือสาขาพลัสมอลล์บางใหญ่ สาขาที่ 00001)'),0,1,"C");
//  $pdf->text(3,44,iconv( 'UTF-8','TIS-620','โทรศัพท์ 061-0208717'),0,1,"C");
//  $pdf->SetFont('THSarabunB','',10);
//  $pdf->text(17,48,iconv( 'UTF-8','TIS-620','ใบกำกับภาษี / ใบเสร็จรับเงิน (สำเนา)'),0,1,"C");
//  $pdf->Line(3, 50, 65, 50);
//  $pdf->text(23,54,iconv( 'UTF-8','TIS-620','เลขที่'),0,1,"C");
//  $pdf->text(23,58,iconv( 'UTF-8','TIS-620','วันที่'),0,1,"C");
//  $pdf->text(23,62,iconv( 'UTF-8','TIS-620','ผู้ติดต่อ'),0,1,"C");
//  $pdf->text(33,54,iconv( 'UTF-8','TIS-620','SBD-'.$row2['id'].''),0,1,"C");
//  $pdf->text(33,58,iconv( 'UTF-8','TIS-620',''.DateThai($row2['date2']).''),0,1,"C");
//  $pdf->text(33,62,iconv( 'UTF-8','TIS-620','เฉลิมชาติ'),0,1,"C");
//  $pdf->Line(3, 64, 65, 64);
//  $pdf->text(3,68,iconv( 'UTF-8','TIS-620','ลูกค้า'),0,1,"C");
//  $pdf->SetFont('THSarabun','',7);
//  $pdf->text(3,74,iconv( 'UTF-8','TIS-620',''.$row2['customer_name'].''),0,1,"C");
//  $pdf->text(3,78,iconv( 'UTF-8','TIS-620',''.$row2['address'].''),0,1,"C");
//  $pdf->text(3,82,iconv( 'UTF-8','TIS-620','เลขประจำตัวผู้เสียภาษี '.$row2['taxpayer'].''),0,1,"C");
//  $pdf->Line(3, 86, 65, 86);
//  $pdf->SetFont('THSarabunB','',8);
//  $pdf->text(5,90,iconv( 'UTF-8','TIS-620','#'),0,1,"C");
//  $pdf->text(15,90,iconv( 'UTF-8','TIS-620','รายละเอียด'),0,1,"C");
//  $pdf->text(32,90,iconv( 'UTF-8','TIS-620','จำนวน'),0,1,"C");
//  $pdf->text(40,90,iconv( 'UTF-8','TIS-620','หน่วยละ'),0,1,"C");
//  $pdf->text(48,90,iconv( 'UTF-8','TIS-620','ส่วนลด'),0,1,"C");
//  $pdf->text(56,90,iconv( 'UTF-8','TIS-620','ยอดรวม'),0,1,"C");
//  $pdf->Line(3, 92, 65, 92);
//  $pdf->SetFont('THSarabun','',8);
//  $x = 92;
//  $result2 = mysqli_query($con,$sql2);
//     while ($row3 = mysqli_fetch_array($result2)){
//      @$a++;
//      $sql_sum = "SELECT SUM(sum_number) AS sum_number , `number`, `unit`, `rebate`, `num_rebate` FROM bill_receipt WHERE id = '".$row2['id']."'";
//      $result_sum = mysqli_query($con,$sql_sum);
//      $row_sum1 = mysqli_fetch_array($result_sum);
//      @$i_view1[$a]++;
//      $unit_result_view1 = ($row3['unit']/1.07);
//      if($row3['rebate'] == 'บาท'){
//          $unit_1[$a] = ($row3['unit']*$row3['number']);
//          $unit[$a] = ($row3['unit']*$row3['number'])-($row3['num_rebate']*$row3['number']);
//          @$sum_unitt += @$unit[$a];
//          @$sum_unitt11 += @$unit_1[$a];
//      }elseif($row3['rebate'] == 'เปอร์เซ็นต์'){
//          $unit_1[$a] = ($row3['unit']*$row3['number']);
//          $unit[$a] = ($row3['unit']*$row3['number'])-(((($row3['unit']*$row3['number'])*$row3['num_rebate'])/100));
//          @$sum_unitt += @$unit[$a];
//          @$sum_unitt11 += @$unit_1[$a];
//      }else{
//          $unit_1[$a] = ($row3['unit']*$row3['number']);
//          @$unit[$a] = $row3['unit']*$row3['number'];
//          @$sum_unitt += @$unit[$a];
//          @$sum_unitt11 += @$unit_1[$a];
//      }
//      if($row3['rebate'] == 'บาท'){
//         $show_rebate = ''.$row3['num_rebate'].'(฿)';
//     }elseif($row3['rebate'] == 'เปอร์เซ็นต์'){
//         $show_rebate = ''.$row3['num_rebate'].'(%)';
//     }else{
//         $show_rebate = '-';
//     }
//     $sum_unit1 = $sum_unit;
//     $sum_r = @$sum_unit11-@$sum_unit;
//     $sum_unit12 = $sum_unit/1.07;
//     @$VAT_view1 = $sum_unit12 * 0.07;
//     @$VAT_view12 = $sum_unit12 * 0.07;
//     $total_view1 = $sum_unit12 + $VAT_view12;
//  $x = $x + 4;
//  $pdf->text(5,$x,iconv( 'UTF-8','TIS-620',''.$a.''),0,1,"C");
//  $pdf->text(10,$x,iconv( 'UTF-8','TIS-620',''.$row3['details'].''),0,1,"C");
//  $pdf->text(34,$x,iconv( 'UTF-8','TIS-620',''.$row3['number'].''),0,1,"C");
//  $pdf->text(41,$x,iconv( 'UTF-8','TIS-620',''.number_format($row3['unit'],2).''),0,1,"C");
//  $pdf->text(50,$x,iconv( 'UTF-8','TIS-620',''.$show_rebate.''),0,1,"C");
//  $pdf->text(56,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$unit[$a]."",2).''),0,1,"C");
//    }
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $pdf->SetFont('THSarabunB','',8);
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ประเภทการชำระ'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.$row2['type_pay'].''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดเงินก่อนภาษีมูลค่าเพิ่ม'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format($sum_unit1,2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ส่วนลด'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$sum_r."",2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดเงินหลังหักภาษีมูลค่าเพิ่ม'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format($sum_unit12,2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ภาษีมูลค่าเพิ่ม 7 %'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$VAT_view12."",2).''),0,1,"C");
//  $x = $x + 4;
//  $pdf->text(16,$x,iconv( 'UTF-8','TIS-620','ยอดรวมสุทธิ'),0,1,"C");
//  $pdf->text(45,$x,iconv( 'UTF-8','TIS-620',''.number_format("".$total_view1."",2).''),0,1,"C");
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $x = $x + 4;
//  $pdf->text(12,$x,iconv( 'UTF-8','TIS-620',''.Convert($total_view1).''),0,1,"C");
//  $x = $x + 2;
//  $pdf->Line(3, $x, 65, $x);
//  $x = $x + 10;
//  $pdf->Line(19, $x, 50, $x);
//  $x = $x + 4;
//  $pdf->text(32,$x,iconv( 'UTF-8','TIS-620','ผู้รับเงิน'),0,1,"C");
//  $pdf->text(1,45,iconv( 'UTF-8','TIS-620','------------------------------------------'),0,1,"C");




// $pdf->SetFont('THSarabun','',12);
// $pdf->text(1,25,iconv( 'UTF-8','TIS-620','รายการ'),0,1,"C");
// $pdf->text(15,25,iconv( 'UTF-8','TIS-620','จำนวน'),0,1,"C");
// $pdf->text(25,25,iconv( 'UTF-8','TIS-620','ราคา'),0,1,"C");
// $pdf->text(35,25,iconv( 'UTF-8','TIS-620','เเคลเรอลี่'),0,1,"C");


// $x=30;
// $pdf->SetFont('THSarabun','',10);
// $i=1;

   // $pdf->SetFont('THSarabun','',18);
   // $pdf->text(1,iconv( 'UTF-8','TIS-620','TOTAL : '.$sum_price_all. '  บาท'),0,1,"C");
   // $x=$x+6;
   // $pdf->text(1,iconv( 'UTF-8','TIS-620','แคเลอรี่ : '.$sum_cal_all. '  แคเลอรี่'),0,1,"C");
   
//    $pdf->SetFont('THSarabun','',13);
//    $x=$x+10;
//    date_default_timezone_set("Asia/Bangkok");
//    $datenow=date("d-m-Y    H:i:s");
//    $pdf->text(4,$x,iconv( 'UTF-8','TIS-620','วันที่  : '.$datenow),0,1,"C");
//    $pdf->SetFont('THSarabun','',18);
//    $x=$x+10;
//    $pdf->text(4,$x,iconv( 'UTF-8','TIS-620','ขอบคุณที่มาใช้บริการ ค่ะ'),0,1,"C");


$pdf->Output();


?>


