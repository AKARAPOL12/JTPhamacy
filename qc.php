<?php
// Include the mPDF library

use Mpdf\Utils\Arrays;

require_once __DIR__ . '/vendor/autoload.php'; // Adjust the path as necessary
function nameBranch(@$a){
    if(@$a == 'SSK'){
     @$warehouseName = 'ศรีสะเกษ';
    }elseif(@$a == 'ROI'){
     @$warehouseName = 'ร้อยเอ็ด';
    }elseif(@$a == 'KKN'){
     @$warehouseName = 'ขอนแก่น';
    }elseif(@$a == 'BRM'){
     @$warehouseName = 'บุรีรัมย์';
    }elseif(@$a == 'SRN'){
     @$warehouseName = 'สุรินทร์';
    }elseif(@$a == 'UDN'){
     @$warehouseName = 'อุดรธานี';
    }elseif(@$a == 'MDH'){
     @$warehouseName = 'มุกดาหาร';
    }elseif(@$a == 'UBN'){
     @$warehouseName = 'อุบลราชธานี';
    }elseif(@$a == 'ACR'){
     @$warehouseName = 'อำนาจเจริญ';
    }elseif(@$a == 'NMA'){
     @$warehouseName = 'นครราชสีมา';
    }elseif(@$a == 'PLK'){
     @$warehouseName = 'พิษณุโลก';
    }
  return@$warehouseName;
}
function DateThai(@$strDate)
	{
		$strYear = date("Y",strtotime(@$strDate))+543;
		$strMonth= date("n",strtotime(@$strDate));
		$strDay= date("j",strtotime(@$strDate));
		$strHour= date("H",strtotime(@$strDate));
		$strMinute= date("i",strtotime(@$strDate));
		$strSeconds= date("s",strtotime(@$strDate));
		$strMonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
		$strMonthThai=$strMonthCut[$strMonth];
		return "$strDay@$strMonthThai@$strYear,@$strHour:$strMinute";
	}

function namwSta(@$s){
    if(@$s == 'null'){
    @$sta = 'ยังไม่ได้รับเรื่อง';
    }elseif(@$s == 1){
    @$sta = 'กำลังดำเนินการ';
    }elseif(@$s == 2){
    @$sta ='ดำเนินการเสร็จสิ้น';
    }
    return@$sta;
}
// Create a new instance of mPDF
$mpdf = new \Mpdf\Mpdf();
//custom font
$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs =@$defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData =@$defaultFontConfig['fontdata'];
$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge(@$fontDirs, [
        __DIR__ . '/fonts',
    ]),
    'fontdata' =>@$fontData + [
            'sarabun' => [
                'R' => 'THSarabunNew.ttf',
                'I' => 'THSarabunNew Italic.ttf',
                'B' =>  'THSarabunNew Bold.ttf',
            ],
            'kkk' => [
                'R' => 'V.11.3_SuphanFonts THAI.ttf',
                
            ]
        ],['mode' => 'utf-8', 'format' => 'A4-L'],
]);
$mpdf = new \Mpdf\Mpdf([
  'orientation' => 'L',
  'margin_left' => 5,    // Adjust left margin (mm)
  'margin_right' => 5,   // Adjust right margin (mm)
  'margin_top' => 5,     // Adjust top margin (mm)
  'margin_bottom' => 5,  // Adjust bottom margin (mm)
]);
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;
// Include the Dictionary Library
@$mpdf->useDictionaryLBR = false;

// Add image to the PDF

// Add content to the PDF

[$numAtCard,$cardCode,$whsCode,$cardName] = explode('|||',$_GET['text']);
$date = explode('T',$_GET['date'])[0];

function boxToRandomCheck(@$BoxQty) {
 @$checking = 0;
  if (@$BoxQty > 1 &&@$BoxQty <= 90) {
   @$checking = 2;
  } else if (@$BoxQty > 90 &&@$BoxQty <= 150) {
   @$checking = 3;
  } else if (@$BoxQty > 150 &&@$BoxQty <= 280) {
   @$checking = 5;
  } else if (@$BoxQty > 280 &&@$BoxQty <= 500) {
   @$checking = 8;
  } else if (@$BoxQty > 500 &&@$BoxQty <= 1200) {
   @$checking = 13;
  } else if (@$BoxQty > 1200 &&@$BoxQty <= 3200) {
   @$checking = 20;
  } else if (@$BoxQty > 3200 &&@$BoxQty <= 10000) {
   @$checking = 32;
  }else{
   @$checking = 32;
  }
  return@$checking;
}
function boxToRandomCheck2(@$BoxQty) {
 @$checking = 0;
  if (@$BoxQty > 1 &&@$BoxQty <= 90) {
  @$checking = 1;
  } else if (@$BoxQty > 90 &&@$BoxQty <= 150) {
  @$checking = 2;
  } else if (@$BoxQty > 150 &&@$BoxQty <= 280) {
  @$checking = 3;
  } else if (@$BoxQty > 280 &&@$BoxQty <= 500) {
  @$checking = 6;
  } else if (@$BoxQty > 500 &&@$BoxQty <= 1200) {
  @$checking = 10;
  } else if (@$BoxQty > 1200 &&@$BoxQty <= 3200) {
  @$checking = 24;
  } else if (@$BoxQty > 3200 &&@$BoxQty <= 10000) {
  @$checking = 64;
  }else{
  @$checking = 64;
  }
  return@$checking;
}
function boxToRandomCheckfail2(@$BoxQty) {
 @$checking = 0;
  if (@$BoxQty > 1 &&@$BoxQty <= 90) {
  @$checking = 1;
  } else if (@$BoxQty > 90 &&@$BoxQty <= 150) {
  @$checking = 2;
  } else if (@$BoxQty > 150 &&@$BoxQty <= 280) {
  @$checking = 2;
  } else if (@$BoxQty > 280 &&@$BoxQty <= 500) {
  @$checking = 4;
  } else if (@$BoxQty > 500 &&@$BoxQty <= 1200) {
  @$checking = 6;
  } else if (@$BoxQty > 1200 &&@$BoxQty <= 3200) {
  @$checking = 8;
  } else if (@$BoxQty > 3200 &&@$BoxQty <= 10000) {
  @$checking = 13;
  }else{
  @$checking = 13;
  }
  return@$checking;
}
function boxToRandomCheckfail3(@$BoxQty) {
 @$checking = 0;
  if (@$BoxQty > 1 &&@$BoxQty <= 90) {
  @$checking = 2;
  } else if (@$BoxQty > 90 &&@$BoxQty <= 150) {
  @$checking = 2;
  } else if (@$BoxQty > 150 &&@$BoxQty <= 280) {
  @$checking = 3;
  } else if (@$BoxQty > 280 &&@$BoxQty <= 500) {
  @$checking = 7;
  } else if (@$BoxQty > 500 &&@$BoxQty <= 1200) {
  @$checking = 12;
  } else if (@$BoxQty > 1200 &&@$BoxQty <= 3200) {
  @$checking = 22;
  } else if (@$BoxQty > 3200 &&@$BoxQty <= 10000) {
  @$checking = 48;
  }else{
  @$checking = 48;
  }
  return$checking;
}
function boxToRandomCheck3(@$BoxQty) {
 @$checking = 0;
@$checking = (@$BoxQty*5)/100;
  return@$checking;
}
$curl = curl_init();

curl_setopt_array(@$curl, array(
  CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/service',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "fn" : 3,
    "NumAtCard" : "'.$numAtCard.'",
    "WhsCode" : "'.$whsCode.'"
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
  ),
));

$response = curl_exec(@$curl);

curl_close(@$curl);
$data = json_decode(@$response, true);
$aItem = 0;
$atf = 0;
foreach(@$data['data'] as@$row){
 
  if(@$row['BoxQty'] == null){
   @$row['BoxQty'] =@$row['Quantity'];
  }
 @$allBoxQty +=@$row['BoxQty'];
 @$keysItems =@$row['ConcatenatedValue'];
 @$ContainerNo =@$row['U_BFP_ContainerNum'];
  if(@$ContainerNo == null){
   @$ContainerNo =@$row['Comments'];
  }
 @$BoxQtyTr[$row['ItemCode']] =@$row['BoxQty'];
$nameItems .=@$row['Dscription'].',';
$codeItems .=@$row['ItemCode'].',';

if(@$atf == 0){
 @$atf++;
 @$GrpCod =@$row['GrpCod'];
 @$OverviewItemIds =@$row['OverviewItemIds'];
}

$curlSize = curl_init();

curl_setopt_array(@$curlSize, array(
  CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/servicemg',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "fn" : 24,
    "OverviewItemId" : "'.$OverviewItemIds.'",
    "itmsCod": "'.$row['ItemCode'].'"
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
  ),
));
$responseSize = curl_exec(@$curlSize);
curl_close(@$curlSize);
$dataSize = json_decode(@$responseSize, true);
foreach(@$dataSize['data'] as@$rowSize){
$SizeValue[$rowSize['itmsCod']] =@$rowSize['SizeValue'];
$actualQty[$rowSize['itmsCod']] =@$rowSize['actualQty'];
if(@$rowSize['formSquidValues'] != null){
 @$formSquidValues[$rowSize['itmsCod']] =@$rowSize['formSquidValues'];
}

$allActualQty +=@$rowSize['actualQty'];

@$diff[$rowSize['itmsCod']] = @$BoxQtyTr[$rowSize['itmsCod']]-@$actualQty[$rowSize['itmsCod']];
if(number_format(@$actualQty[$rowSize['itmsCod']]) == 0){
  @$diff[$rowSize['itmsCod']] = @$BoxQtyTr[$rowSize['itmsCod']];
}
}
$curl2 = curl_init();
curl_setopt_array(@$curl2, array(
  CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/servicemg',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "fn" : 21,
    "OverviewItemId" : '.$OverviewItemIds.',
    "ItemCode" : ""
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
  ),
));
$response2 = curl_exec(@$curl2);
curl_close(@$curl2);
$data2 = json_decode(@$response2, true);
foreach(@$data2['data'] as@$row2){
 @$DG[$row2['randomNam']] =@$row2['DG'];
  if(@$row2['DG'] != null && strpos(@$row2['randomNam'],@$row['ItemCode']) != ''){
 if(@$row2['DG'] == 'NC'){
  @$ncqty[$row['ItemCode']] += 1;
 }else{
  @$dgqty[$row['ItemCode']] += 1;
 }
}

 @$resultValue[$row2['randomNam']] = explode(',',$row2['resultValue']);
 @$resultHeaderValue[$row2['randomNam']] = explode(',',$row2['resultHeaderValue']);
  if(@$row2['formSabaValues'] != null){
   @$formSabaValues[$row2['randomNam']] = explode(',',$row2['formSabaValues']);
  }

  if (strpos(@$row2['randomNam'],@$row['ItemCode']) !== false &&@$row2['randomStatus'] == 'ไม่ผ่าน') {
    @$fail[$row['ItemCode']]++;
    if(@$fail[$row['ItemCode']] == boxToRandomCheckfail2(@$row['BoxQty'])){
     @$boxfail[$row['ItemCode']] = boxToRandomCheck2(@$row['BoxQty']);
    }
    if(@$fail[$row['ItemCode']] == boxToRandomCheckfail3(@$row['BoxQty'])){
     @$boxfailthird[$row['ItemCode']] = boxToRandomCheck3(@$row['BoxQty'])-(boxToRandomCheck2(@$row['BoxQty'])+boxToRandomCheck(@$row['BoxQty']));
    }
   
} 
}
@$diff[$row['ItemCode']] = (@$actualQty[$row['ItemCode']] - (@$dgqty[$row['ItemCode']]+@$ncqty[$row['ItemCode']]))-$BoxQtyTr[$row['ItemCode']];

$a .= @$boxfailthird[$row['ItemCode']]+@$boxfail[$row['ItemCode']]+boxToRandomCheck(@$row['BoxQty']).',';
$aItem += @$boxfailthird[$row['ItemCode']]+@$boxfail[$row['ItemCode']]+boxToRandomCheck(@$row['BoxQty']);
}
foreach(@$data2['data'] as@$row2){
  if(@$row2['DG'] != null){
    if(@$row2['DG'] == 'NC'){
      @$allNc += 1;
    }else{
      @$allDg += 1;
    }
  }
}
$allBoxQtyNormal =@$allBoxQty;


$arrayItem = explode(',',$nameItems);
$arrayItemcode = explode(',',$codeItems);
$arrayRandom = explode(',',$a);
$arrayRandom1 = explode(',',$a);
$arrayRandom1sq = explode(',',$a);
$arrayRandom1sqA = explode(',',$a);
$arrayRandom1sqAB = explode(',',$a);
$arrayRandom1sqABG = explode(',',$a);
$arrayRandom1sqABGM = explode(',',$a);
$arrayRandom1sqABGMMAX = explode(',',$a);
$arrayRandom1sqABGMMIN = explode(',',$a);
$arrayRandom1sqABGMAVG = explode(',',$a);
$arrayRandom1sqABGMR = explode(',',$a);
$arrayRandom2 = explode(',',$a);
$arrayRandom2n = explode(',',$a);
$arrayRandom3n = explode(',',$a);
$arrayRandom3nDg = explode(',',$a);
$arrayRandom3nNc = explode(',',$a);
$arrayRandom4n = explode(',',$a);
$arrayRandom_weight = explode(',',$a);
$arrayRandom_color = explode(',',$a);
$arrayRandom_smell = explode(',',$a);
$arrayRandom_freeze = explode(',',$a);
$arrayRandom_clean = explode(',',$a);
$arrayRandom_frash = explode(',',$a);
$arrayRandom_new = explode(',',$a);
$arrayRandom_bir = explode(',',$a);
$arrayRandom_exp = explode(',',$a);
$arrayRandom3 = explode(',',$a);
$max = 20;
$q = 0;
for(@$w=1;$w <=@$aItem;$w++){
 @$q++;
  if(@$w ==@$max){
   @$max =@$max + 20;
   @$wValue .=@$q.',';
  }
  if(@$w ==@$aItem && count(explode(',',$a)) != 2){
   @$max + 40;
   @$wValue .=@$q.',';
  }
}
$tValue = explode(',',$wValue);
$n = 0;
$n1 = 0;
$n1sq = 0;
$n1sqA = 0;
$n1sqAB = 0;
$n1sqABG = 0;
$n1sqABGM = 0;
$n1sqABGMR = 0;
$n1sqABGMMAX = 0;
$n1sqABGMMIN = 0;
$n1sqABGMAVG = 0;
$n2 = 0;
$n3 = 0;
$n3Dg = 0;
$n3Nc = 0;
$n4 = 0;
$ww = 0;
$nw = 0;
$ww_weight = 0;
$nw_weight = 0;
$ww_color = 0;
$nw_color = 0;
$ww_smell = 0;
$nw_smell = 0;
$ww_freeze = 0;
$nw_freeze = 0;
$ww_clean = 0;
$nw_clean = 0;
$ww_frash = 0;
$nw_frash = 0;
$ww_new = 0;
$nw_new = 0;
$ww_new1 = 0;
$nw_new1 = 0;
$ww_bir = 0;
$nw_bir = 0;
$ww_exp = 0;
$nw_exp = 0;
$ww_manyBox = 0;
$nw_manyBox = 0;
$ww_sabaBox = 0;
$nw_sabaBox = 0;
$f = 0;
$curl = curl_init();
curl_setopt_array(@$curl, array(
  CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/servicemg',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "fn" : 13,
    "keysItems" : "'.$_GET['text'].'"
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
  ),
));
$response = curl_exec(@$curl);
curl_close(@$curl);
$data = json_decode(@$response, true);
foreach(@$data['data'] as@$row){
$nameWh =@$row['nameWh'];
$namePu =@$row['namePu'];
$nameQc =@$row['nameQc'];
$remarkCon =@$row['remarkCon'];
$TempFrtMntrInDateStart =@$row['TempFrtMntrInDateStart'];
$TempBfOpnInDateStart =@$row['TempBfOpnInDateStart'];
$TempfrontInDateStart =@$row['TempfrontInDateStart'];
$TempfrontInDateStart =@$row['TempfrontInDateStart'];
$TempCenterInDateStart =@$row['TempCenterInDateStart'];
$TempBackInDateStart =@$row['TempBackInDateStart'];
$DateStartLoad =@$row['DateStartLoad'];
$TimeStartInDateStart =@$row['TimeStartInDateStart'];
$TimeEndInDateStart =@$row['TimeEndInDateStart'];
$DateEndLoad =@$row['DateEndLoad'];
$TimeStartInDateEnd =@$row['TimeStartInDateEnd'];
$TimeEndInDateEnd =@$row['TimeEndInDateEnd'];
}
for(@$w = 0;$w < count(@$tValue)-1;$w++){
  if(@$w == count(@$tValue)-2){
   @$fontSizeHeader = 'font-size:5pt;';
  }else{
   @$fontSizeHeader = 'font-size:6pt;';
  }
  if(@$w == 0){
   @$fontSizeHeader = 'font-size:6pt;';
  }
$html = '
<style>
body{
    font-family: "sarabun";
    line-height: 2;
    font-size:11pt;
    line-height: 0.1; 
}
table {
  font-size:8pt;
 
  border-collapse: collapse;
  border: 1px solid #000000; /* Border color */
}
th, td {
  border: 1px solid #000000; /* Border color */
  padding-top: 5px; /* Adjust padding */
  padding-bottom: 5px; /* Adjust padding */
  text-align: center; /* Adjust text alignment */
  width:45px;
}
p{
  font-size:7pt;
}
// th {
//   background-color: #f2f2f2; /* Header background color */
// }
</style>
<body>
<div class="container" style="float:left;width:100%;text-align:left;">
<table style="width:100%">
<tr>
<th style="background:#2874A6;color:#fff"><h4 style="text-decoration: underline;"> INSPECTION REPORT</h4></th>
</tr>
</table>

</div>
';

 @$widthPage = 80;
 @$html .= '
  <div class="container" style="float:left;width:20%;text-align:left;">
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">Supplier</th>
  <td>'.$cardName.'</td>
  </tr>
  <tr>
  <th style="background:#E5E8E8;">Invoice No.</th>
  <td>'.$numAtCard.' </td>
  </tr>
  <tr>
  <th style="background:#E5E8E8;">Container No.</th>
  <td>'.$ContainerNo.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">Temp<br>(อุณหภูมิหน้าจอ)</th>
  <th style="background:#E5E8E8;">Temp<br>(อุณหภูมิภายในตู้)</th>
  </tr>
  <tr>
  <th>'.$TempFrtMntrInDateStart.' </th>
  <th>'.$TempBfOpnInDateStart.' </th>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">อุณหภูมิสินค้า</th>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">หน้าตู้</th>
  <th style="background:#E5E8E8;">กลางตู้</th>
  <th style="background:#E5E8E8;">หลังตู้</th>
  </tr>
  <tr>
  <td>'.$TempfrontInDateStart.'</td>
  <td>'.$TempCenterInDateStart.'</td>
  <td>'.$TempBackInDateStart.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">วันที่เริ่มโหลด</th>
  <td>'.$DateStartLoad.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">เวลาเริ่มโหลด</th>
  <td>'.$TimeStartInDateStart.'</td>
  <th style="background:#E5E8E8;">เวลาโหลดเสร็จสิ้น</th>
  <td>'.$TimeEndInDateStart.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">วันที่โหลดเสร็จสิ้น</th>
  <td>'.$DateEndLoad.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#E5E8E8;">เวลาเริ่มโหลด</th>
  <td>'.$TimeStartInDateEnd.'</td>
  <th style="background:#E5E8E8;">เวลาโหลดเสร็จสิ้น</th>
  <td>'.$TimeEndInDateEnd.'</td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#F7DC6F;">Packaging Condition</th>
  </tr>
  <tr>
  <td style="text-align:left;background:#FCF3CF;">';
 @$curl = curl_init();
  
  curl_setopt_array(@$curl, array(
    CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/servicemg',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
      "fn" : 45,
      "keysItems" : "'.$keysItems.'"
  }',
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json',
      'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
    ),
  ));
  
 @$response = curl_exec(@$curl);
  
  curl_close(@$curl);
 @$data = json_decode(@$response, true);
  foreach(@$data['data'] as@$row){
 @$html .= '-'.$row['packageAppearance'].' นํ้าหนักกล่องเปล่า : '.$row['packageWeight'].' เคลือบพลาสติกกันนํ้า? : '.$row['packagePlastic'].' ห่อฟิล์ม? : '.$row['packageFilm'].' ความหนาบรรจุภัณฑ์ : '.$row['packageFilm'].' มีกล่องเปล่า? : '.$row['packageHaveBox'].'  '.$row['packageManyBox'].' กล่อง<hr>';
  }
  @$allActualQty = @$allActualQty - (@$allDg + @$allNc);

 @$allDiff = @$allActualQty - @$allBoxQty;
 @$html .= '
  </td>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#D98880;">Remark</th>
  </tr>
  <tr>
  <td style="text-align:left;background:#F2D7D5;">'.@$remarkCon.'</td>
  </tr>
  </table>

  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="background:#7CBB5C;">สรุปจำนวนรับเข้าทั้งตู้</th>
  </tr>
  </table>

  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="width:130px;" style="background:#CAF0B6;">Invoice Qty. (ยอดแจ้ง)</th>
  <th style="background:#CAF0B6;">'.number_format(@$allBoxQty).'</th>
  <th style="background:#CAF0B6;">กล่อง</th>
  </tr>
  </table>
  <div class="container" style="float:left;width:34%;text-align:left;">
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="height:63px;background:#CAF0B6;">Actual Qty.<br>(รับจริง)</th>
  </tr>
  </table>
  </div>
  <div class="container" style="float:left;width:66%;text-align:left;">
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style=" width:55px;background:#CAF0B6;">ปกติ</th>
  <th style="background:#CAF0B6;">'.number_format(@$allActualQty).'</th>
  <th style="background:#CAF0B6;">กล่อง</th>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style=" width:55px;background:#CAF0B6;">DG</th>
  <th style="background:#CAF0B6;">'.number_format(@$allDg).'</th>
  <th style="background:#CAF0B6;">กล่อง</th>
  </tr>
  </table>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style=" width:55px;background:#CAF0B6;">NC</th>
  <th style="background:#CAF0B6;">'.number_format(@$allNc).'</th>
  <th style="background:#CAF0B6;">กล่อง</th>
  </tr>
  </table>
  </div>
  <table style="width:100%;font-size:6pt;">
  <tr>
  <th style="width:130px;background:#CAF0B6;">Diff (ผลต่าง)</th>
  <th style="background:#CAF0B6;">'.number_format(@$allDiff).'</th>
  <th style="background:#CAF0B6;">กล่อง</th>
  </tr>
  </table>
  <p><b>ผู้ตรวจสอบ WH :</b> '.@$nameWh.'</p> 
  <p><b>ผู้ตรวจสอบ PU :</b> '.@$namePu.'</p> 
<p><b>ผู้ตรวจสอบ QC :</b> '.@$nameQc.'</p> 
  </div>
  ';


$discountColumn = 0;
if (@$w > 0) {
   @$discountColumn =@$w * 20;
}
$actualColumns =@$tValue[$w] -@$discountColumn;
$html .= '
<div class="container" style="float:left;width:'.$widthPage.'%;text-align:left;">
<table>';

$html .= '
<tr>
    <td style="width:250px;background:#E5E8E8;"></td>';
   @$allwidth = 0;
   @$sumWidth = 0;
    for(@$n =@$n;$n<count(@$arrayItem)-1;$n++){
     @$width =@$arrayRandom[$n] * 45;
     @$allwidth +=@$width;
     @$fontSize = 4.5;
      if(@$allwidth > 900){
       @$allwidth = 900;
       @$width = 900 -@$sumWidth;
       @$fontSize = 6;
      }
      if(@$allwidth <= 900){
       @$sumWidth +=@$width;
        if(@$arrayRandom[$n] != 0){
          if(@$arrayRandom[$n] < 3){
           @$arrayItem[$n] = mb_substr(@$arrayItem[$n], 0, 10);
          }
         @$html .='<th style="width:'.$width.'px;font-size:'.$fontSize.'pt;background:#7FB3D5;">'.$arrayItem[$n].'</th>';
        }
      }
      if(@$allwidth >= 900){
       @$widthdiscount =@$width/45;
       @$arrayRandom[$n] =@$arrayRandom[$n] -@$widthdiscount;
        break;
      }
    }
  @$html .='  
</tr>';
$html .= '
</table>
<table>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#E5E8E8;">SAMPLE</td>';
for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
   @$ww++;
    if(@$ww >@$arrayRandom2[$nw]){
     @$nw += 1;
     @$ww = 1;
    }
  
   @$html .= '<td style="'.$fontSizeHeader.'">'.$ww.'</td>';
}
$html .= '</tr>';
$html .= '
</table>
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">SIZE</td>';
   @$allwidth1 = 0;
   @$sumWidth1 = 0;
    for(@$n1 =@$n1;$n1<count(@$arrayItem)-1;$n1++){
     @$width1 =@$arrayRandom1[$n1] * 45;
     @$allwidth1 +=@$width1;
      if(@$allwidth1 > 900){
       @$allwidth1 = 900;
       @$width1 = 900 -@$sumWidth1;
      }
      if(@$allwidth1 <= 900){
       @$sumWidth1 +=@$width1;
        if(@$arrayRandom1[$n1] != 0){
       @$html .='<th style="width:'.$width1.'px;font-size:6pt;">'.@$SizeValue[$arrayItemcode[$n1]].'</th>';
        }
      }
      if(@$allwidth1 >= 900){
       @$widthdiscount1 =@$width1/45;
       @$arrayRandom1[$n1] =@$arrayRandom1[$n1] -@$widthdiscount1;
        break;
      }
    }
  @$html .='  
</tr>
</table>
<table>
';

$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">นํ้าหนัก</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_weight++;
  if(@$ww_weight >@$arrayRandom_weight[$nw_weight]){
   @$nw_weight += 1;
   @$ww_weight = 1;
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_weight].$ww_weight][0].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">สี</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_color++;
  if(@$ww_color >@$arrayRandom_color[$nw_color]){
   @$nw_color += 1;
   @$ww_color = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_color].$ww_color][1] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_color].$ww_color][1] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_color].$ww_color][1] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_color].$ww_color][1] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_color].$ww_color][1].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">รูปทรงการฟรีช</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_smell++;
  if(@$ww_smell >@$arrayRandom_smell[$nw_smell]){
   @$nw_smell += 1;
   @$ww_smell = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_smell].$ww_smell][2] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_smell].$ww_smell][2] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_smell].$ww_smell][2] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_smell].$ww_smell][2] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_smell].$ww_smell][2].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">กลิ่น</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_freeze++;
  if(@$ww_freeze >@$arrayRandom_freeze[$nw_freeze]){
   @$nw_freeze += 1;
   @$ww_freeze = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_freeze].$ww_freeze][3] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_freeze].$ww_freeze][3] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_freeze].$ww_freeze][3] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_freeze].$ww_freeze][3] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_freeze].$ww_freeze][3].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">การแช่แข็ง</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_clean++;
  if(@$ww_clean >@$arrayRandom_clean[$nw_clean]){
   @$nw_clean += 1;
   @$ww_clean = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_clean].$ww_clean][4] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_clean].$ww_clean][4] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_clean].$ww_clean][4] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_clean].$ww_clean][4] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_clean].$ww_clean][4].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">ความสะอาด</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_frash++;
  if(@$ww_frash >@$arrayRandom_frash[$nw_frash]){
   @$nw_frash += 1;
   @$ww_frash = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_frash].$ww_frash][5] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_frash].$ww_frash][5] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_frash].$ww_frash][5] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_frash].$ww_frash][5] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_frash].$ww_frash][5].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">ความสด</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_new++;
  if(@$ww_new >@$arrayRandom_new[$nw_new]){
   @$nw_new += 1;
   @$ww_new = 1;
  }
  if(@$resultHeaderValue[$arrayItemcode[$nw_new].$ww_new][6] =='ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_new].$ww_new][6] = 'G';
  }elseif(@$resultHeaderValue[$arrayItemcode[$nw_new].$ww_new][6] =='ไม่ผ่าน'){
    @$resultHeaderValue[$arrayItemcode[$nw_new].$ww_new][6] = 'N';
  }
   @$html .= '<td>'.@$resultHeaderValue[$arrayItemcode[$nw_new].$ww_new][6].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">จำนวน/กล่อง</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_manyBox++;
  if(@$ww_manyBox >@$arrayRandom_new[$nw_manyBox]){
   @$nw_manyBox += 1;
   @$ww_manyBox = 1;
  }

   @$html .= '<td style="background:#D4E6F1;">'.@$resultHeaderValue[$arrayItemcode[$nw_manyBox].$ww_manyBox][7].'</td>';
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">จำนวน/กก.</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_new1++;
  if(@$ww_new1 >@$arrayRandom_new[$nw_new1]){
   @$nw_new1 += 1;
   @$ww_new1 = 1;
  }

   @$html .= '<td style="background:#D4E6F1;">'.@$resultHeaderValue[$arrayItemcode[$nw_new1].$ww_new1][8].'</td>';
}
$html .= '</tr>
</table>
';
if(@$formSabaValues != null && @$formSabaValues != '' && @is_array(@$formSabaValues)){
 @$html .= '
  <table>
  <tr>
      <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">Weight(g)/piece (นํ้าหนัก(กรัม)/ชิ้น)</td>';
  
  
  for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
   @$ww_sabaBox++;
    if(@$ww_sabaBox >@$arrayRandom_new[$nw_sabaBox]){
     @$nw_sabaBox += 1;
     @$ww_sabaBox = 1;
    }
   @$colorSaba[0] = '';
   @$colorSaba[1] = '';
   @$colorSaba[2] = '';
   @$colorSaba[3] = '';
   @$colorSaba[4] = '';
      if(!isset(@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][0]) ||@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][0] == ''){
        @$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][0] = 0;
       @$colorSaba[0] = 'color:#D4E6F1;';
      }
      if(!isset(@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][1]) ||@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][1] == ''){
        @$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][1] = 0;
       @$colorSaba[1] = 'color:#D4E6F1;';
      }
      if(!isset(@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][2]) ||@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][2] == ''){
        @$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][2] = 0;
       @$colorSaba[2] = 'color:#D4E6F1;';
      }
      if(!isset(@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][3]) ||@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][3] == ''){
        @$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][3] = 0;
       @$colorSaba[3] = 'color:#D4E6F1;';
      }
      if(!isset(@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][4]) ||@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][4] == ''){
        @$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][4] = 0;
       @$colorSaba[4] = 'color:#D4E6F1;';
      }
  
     @$html .= '<td style="background:#D4E6F1;padding:0">
      <table style="border:none;">
      <tr>
      <td style="width:43px;border:none;'.@$colorSaba[0].'">'.@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][0].'</td>
      </tr>
      <tr>
      <td style="width:43px;border:none;border-top:1px solid;'.@$colorSaba[1].'">'.@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][1].'</td>
      </tr>
      <tr>
      <td style="width:43px;border:none;border-top:1px solid;'.@$colorSaba[2].'">'.@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][2].'</td>
      </tr>
      <tr>
      <td style="width:43px;border:none;border-top:1px solid;'.@$colorSaba[3].'">'.@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][3].'</td>
      </tr>
      <tr>
      <td style="width:43px;border:none;border-top:1px solid;'.@$colorSaba[4].'">'.@$formSabaValues[$arrayItemcode[$nw_sabaBox].$ww_sabaBox][4].'</td>
      </tr>
      </table>
      </td>';
  }
 @$html .= '</tr></table>';
}
if(@$formSquidValues != null && @$formSquidValues != '' && @is_array(@$formSquidValues) ){
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนัก/block (ก่อนละลาย)</td>';
   @$allwidth1sq = 0;
   @$sumWidth1sq = 0;
    for(@$n1sq =@$n1sq;$n1sq<count(@$arrayItem)-1;$n1sq++){
     @$width1sq =@$arrayRandom1sq[$n1sq] * 45;
     @$allwidth1sq +=@$width1sq;
      if(@$allwidth1sq > 900){
       @$allwidth1sq = 900;
       @$width1sq = 900 -@$sumWidth1sq;
      }
      if(@$allwidth1sq <= 900){
       @$sumWidth1sq +=@$width1sq;
        if(@$arrayRandom1sq[$n1sq] != 0){
       @$html .='<th style="width:'.$width1sq.'px;font-size:6pt;background:#D4E6F1;">'.explode(',',@$formSquidValues[$arrayItemcode[$n1sq]])[0].'</th>';
        }
      }
      if(@$allwidth1sq >= 900){
       @$widthdiscount1sq =@$width1sq/45;
       @$arrayRandom1sq[$n1sq] =@$arrayRandom1sq[$n1sq] -@$widthdiscount1sq;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนัก/block (หลังละลาย)</td>';
   @$allwidth1sqA = 0;
   @$sumWidth1sqA = 0;
    for(@$n1sqA =@$n1sqA;$n1sqA<count(@$arrayItem)-1;$n1sqA++){
     @$width1sqA =@$arrayRandom1sqA[$n1sqA] * 45;
     @$allwidth1sqA +=@$width1sqA;
      if(@$allwidth1sqA > 900){
       @$allwidth1sqA = 900;
       @$width1sqA = 900 -@$sumWidth1sqA;
      }
      if(@$allwidth1sqA <= 900){
       @$sumWidth1sqA +=@$width1sqA;
        if(@$arrayRandom1sqA[$n1sqA] != 0){
       @$html .='<th style="width:'.$width1sqA.'px;font-size:6pt;background:#D4E6F1;">'.explode(',',@$formSquidValues[$arrayItemcode[$n1sqA]])[1].'</th>';
        }
      }
      if(@$allwidth1sqA >= 900){
       @$widthdiscount1sqA =@$width1sqA/45;
       @$arrayRandom1sqA[$n1sqA] =@$arrayRandom1sqA[$n1sqA] -@$widthdiscount1sqA;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนักที่หายไป (ก่อน-หลัง ละลาย)</td>';
   @$allwidth1sqAB = 0;
   @$sumWidth1sqAB = 0;
    for(@$n1sqAB =@$n1sqAB;$n1sqAB<count(@$arrayItem)-1;$n1sqAB++){
     @$width1sqAB =@$arrayRandom1sqAB[$n1sqAB] * 45;
     @$allwidth1sqAB +=@$width1sqAB;
      if(@$allwidth1sqAB > 900){
       @$allwidth1sqAB = 900;
       @$width1sqAB = 900 -@$sumWidth1sqAB;
      }
      if(@$allwidth1sqAB <= 900){
       @$sumWidth1sqAB +=@$width1sqAB;
        if(@$arrayRandom1sqAB[$n1sqAB] != 0){
          if (isset(@$formSquidValues[$arrayItemcode[$n1sqAB]])) {
           @$parts = explode(',',@$formSquidValues[$arrayItemcode[$n1sqAB]]);
            if (count(@$parts) >= 2) {
               @$Gwater[$arrayItemcode[$n1sqAB]] =@$parts[0] -@$parts[1];
            }
        }
       @$html .='<th style="width:'.$width1sqAB.'px;font-size:6pt;background:#D4E6F1;">'.@$Gwater[$arrayItemcode[$n1sqAB]].'</th>';
        }
      }
      if(@$allwidth1sqAB >= 900){
       @$widthdiscount1sqAB =@$width1sqAB/45;
       @$arrayRandom1sqAB[$n1sqAB] =@$arrayRandom1sqAB[$n1sqAB] -@$widthdiscount1sqAB;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">% นํ้าที่หายไป <b style="color:red;">** ไม่เกิน 2 % </b></td>';
   @$allwidth1sqABG = 0;
   @$sumWidth1sqABG = 0;
    for(@$n1sqABG =@$n1sqABG;$n1sqABG<count(@$arrayItem)-1;$n1sqABG++){
     @$width1sqABG =@$arrayRandom1sqABG[$n1sqABG] * 45;
     @$allwidth1sqABG +=@$width1sqABG;
      if(@$allwidth1sqABG > 900){
       @$allwidth1sqABG = 900;
       @$width1sqABG = 900 -@$sumWidth1sqABG;
      }
      if(@$allwidth1sqABG <= 900){
       @$sumWidth1sqABG +=@$width1sqABG;
        if(@$arrayRandom1sqABG[$n1sqABG] != 0){
          if (isset(@$formSquidValues[$arrayItemcode[$n1sqABG]])) {
           @$parts = explode(',',@$formSquidValues[$arrayItemcode[$n1sqABG]]);
            if (count(@$parts) >= 2) {
               @$GwaterPercent[$arrayItemcode[$n1sqABG]] =@$parts[0] -@$parts[1];
               @$GwaterPercent[$arrayItemcode[$n1sqABG]] = (@$GwaterPercent[$arrayItemcode[$n1sqABG]] /@$parts[0]) * 100;
                if(@$GwaterPercent[$arrayItemcode[$n1sqABG]] > 2){
                  @$colorWater[$arrayItemcode[$n1sqABG]] = 'color:red;';
                }
            }
        }
        if(@$GwaterPercent[$arrayItemcode[$n1sqABG]] != ''){
          @$GwaterPercent[$arrayItemcode[$n1sqABG]] = number_format(@$GwaterPercent[$arrayItemcode[$n1sqABG]],2).'%';
        }
        
       @$html .='<th style="width:'.$width1sqABG.'px;font-size:6pt;background:#D4E6F1;'.@$colorWater[$arrayItemcode[$n1sqABG]].'">'. @$GwaterPercent[$arrayItemcode[$n1sqABG]].'</th>';
        }
      }
      if(@$allwidth1sqABG >= 900){
       @$widthdiscount1sqABG =@$width1sqABG/45;
       @$arrayRandom1sqABG[$n1sqABG] =@$arrayRandom1sqABG[$n1sqABG] -@$widthdiscount1sqABG;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">จำนวนชิ้น / Block</td>';
   @$allwidth1sqABGM = 0;
   @$sumWidth1sqABGM = 0;
    for(@$n1sqABGM =@$n1sqABGM;$n1sqABGM<count(@$arrayItem)-1;$n1sqABGM++){
     @$width1sqABGM =@$arrayRandom1sqABGM[$n1sqABGM] * 45;
     @$allwidth1sqABGM +=@$width1sqABGM;
      if(@$allwidth1sqABGM > 900){
       @$allwidth1sqABGM = 900;
       @$width1sqABGM = 900 -@$sumWidth1sqABGM;
      }
      if(@$allwidth1sqABGM <= 900){
       @$sumWidth1sqABGM +=@$width1sqABGM;
        if(@$arrayRandom1sqABGM[$n1sqABGM] != 0){
       @$html .='<th style="width:'.$width1sqABGM.'px;font-size:6pt;background:#D4E6F1;">'.@explode(',',@$formSquidValues[$arrayItemcode[$n1sqABGM]])[2].'</th>';
        }
      }
      if(@$allwidth1sqABGM >= 900){
       @$widthdiscount1sqABGM =@$width1sqABGM/45;
       @$arrayRandom1sqABGM[$n1sqABGM] =@$arrayRandom1sqABGM[$n1sqABGM] -@$widthdiscount1sqABGM;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนัก (grs/ชิ้น)</td>';
   @$allwidth1sqABGMR = 0;
   @$sumWidth1sqABGMR = 0;
    for(@$n1sqABGMR =@$n1sqABGMR;$n1sqABGMR<count(@$arrayItem)-1;$n1sqABGMR++){
     @$width1sqABGMR =@$arrayRandom1sqABGMR[$n1sqABGMR] * 45;
     @$allwidth1sqABGMR +=@$width1sqABGMR;
      if(@$allwidth1sqABGMR > 900){
       @$allwidth1sqABGMR = 900;
       @$width1sqABGMR = 900 -@$sumWidth1sqABGMR;
      }
      if(@$allwidth1sqABGMR <= 900){
       @$sumWidth1sqABGMR +=@$width1sqABGMR;
        if(@$arrayRandom1sqABGMR[$n1sqABGMR] != 0){
          // @$formSquidValues[$arrayItemcode[$n1sqABGMR]]
       @$html .='<th style="width:'.$width1sqABGMR.'px;font-size:6pt;background:#D4E6F1;text-align:left;padding:0;">
        <table>';
        for(@$TR = 0;$TR <count(@$arrayItem)-1;$TR++){
          if(@$arrayRandom1sqABGMR[$n1sqABGMR] > count(explode(',',@$formSquidValues[$arrayItemcode[$TR]]))){
           @$findTRR[$TR] = 1;
          }else{
           @$findTRR[$TR] = ceil((count(explode(',',@$formSquidValues[$arrayItemcode[$TR]]))-3)/$arrayRandom1sqABGMR[$TR]);
          }
          if(@$findTRR[$TR] > @$findTRR[$TR-1] && @$findTRR[$TR] > @$findTR){
           @$findTR =@$findTRR[$TR];
          }
        }
        @$wf = 0;
        @$arrSQ = 2;
          for(@$f = 0;$f <@$findTR;$f++){
           @$html .='
            <tr>
            ';

            for(@$sq=0;$sq <@$arrayRandom1sqABGMR[$n1sqABGMR];$sq++){
              @$exp = @explode(',',@$formSquidValues[$arrayItemcode[$n1sqABGMR]]);
              
              if(@$sq == 0 ){
               @$widthSQ = 'width:44px;';
              }elseif(@$sq ==@$arrayRandom1sqABGMR[$n1sqABGMR]-1){
               @$widthSQ = 'width:43.5px;';
              }
              else{
               @$widthSQ = 'width:45px;';
              }
              @$arrSQ++;
              if(@$exp[$arrSQ] == ''){
                @$exp[$arrSQ] = 0;
               @$widthSQ .= 'color:#D4E6F1;';
              }
             @$html .='
              <td style="'.$widthSQ.'">'.@$exp[$arrSQ].' </td>
              ';
              if(@$exp[$arrSQ] > @$exp[$arrSQ-1] && @$exp[$arrSQ] > @$MAXSQ[$arrayItemcode[$n1sqABGMR]]){
                @$MAXSQ[$arrayItemcode[$n1sqABGMR]] =@$exp[$arrSQ];
              }
              
              if(@$exp[$arrSQ] < @$MINSQ[$arrayItemcode[$n1sqABGMR]] || @$MINSQ[$arrayItemcode[$n1sqABGMR]] == ''){
                @$MINSQ[$arrayItemcode[$n1sqABGMR]] =@$exp[$arrSQ];
              }
              @$ALLSQ[$arrayItemcode[$n1sqABGMR]] +=@$exp[$arrSQ];
            }
           
           @$html .='
            </tr>
            ';
          }
       

       @$html .='
        </table>
        </th>';
        }
      }
      if(@$allwidth1sqABGMR >= 900){
       @$widthdiscount1sqABGMR =@$width1sqABGMR/45;
       @$arrayRandom1sqABGMR[$n1sqABGMR] =@$arrayRandom1sqABGMR[$n1sqABGMR] -@$widthdiscount1sqABGMR;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนักมากสุด (grs/ชิ้น)</td>';
   @$allwidth1sqABGMMAX = 0;
   @$sumWidth1sqABGMMAX = 0;
    for(@$n1sqABGMMAX =@$n1sqABGMMAX;$n1sqABGMMAX<count(@$arrayItem)-1;$n1sqABGMMAX++){
     @$width1sqABGMMAX =@$arrayRandom1sqABGMMAX[$n1sqABGMMAX] * 45;
     @$allwidth1sqABGMMAX +=@$width1sqABGMMAX;
      if(@$allwidth1sqABGMMAX > 900){
       @$allwidth1sqABGMMAX = 900;
       @$width1sqABGMMAX = 900 -@$sumWidth1sqABGMMAX;
      }
      if(@$allwidth1sqABGMMAX <= 900){
       @$sumWidth1sqABGMMAX +=@$width1sqABGMMAX;
        if(@$arrayRandom1sqABGMMAX[$n1sqABGMMAX] != 0){
       @$html .='<th style="width:'.$width1sqABGMMAX.'px;font-size:6pt;background:#D4E6F1;">'.@$MAXSQ[$arrayItemcode[$n1sqABGMMAX]].'</th>';
        }
      }
      if(@$allwidth1sqABGMMAX >= 900){
       @$widthdiscount1sqABGMMAX =@$width1sqABGMMAX/45;
       @$arrayRandom1sqABGMMAX[$n1sqABGMMAX] =@$arrayRandom1sqABGMMAX[$n1sqABGMMAX] -@$widthdiscount1sqABGMMAX;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนักน้อยสุด (grs/ชิ้น)</td>';
   @$allwidth1sqABGMMIN = 0;
   @$sumWidth1sqABGMMIN = 0;
    for(@$n1sqABGMMIN =@$n1sqABGMMIN;$n1sqABGMMIN<count(@$arrayItem)-1;$n1sqABGMMIN++){
     @$width1sqABGMMIN =@$arrayRandom1sqABGMMIN[$n1sqABGMMIN] * 45;
     @$allwidth1sqABGMMIN +=@$width1sqABGMMIN;
      if(@$allwidth1sqABGMMIN > 900){
       @$allwidth1sqABGMMIN = 900;
       @$width1sqABGMMIN = 900 -@$sumWidth1sqABGMMIN;
      }
      if(@$allwidth1sqABGMMIN <= 900){
       @$sumWidth1sqABGMMIN +=@$width1sqABGMMIN;
        if(@$arrayRandom1sqABGMMIN[$n1sqABGMMIN] != 0){
          if(@$MINSQ[$arrayItemcode[$n1sqABGMMIN]] == 0){
            @$MINSQ[$arrayItemcode[$n1sqABGMMIN]] = '';
          }
       @$html .='<th style="width:'.$width1sqABGMMIN.'px;font-size:6pt;background:#D4E6F1;">'.@$MINSQ[$arrayItemcode[$n1sqABGMMIN]].'</th>';
        }
      }
      if(@$allwidth1sqABGMMIN >= 900){
       @$widthdiscount1sqABGMMIN =@$width1sqABGMMIN/45;
       @$arrayRandom1sqABGMMIN[$n1sqABGMMIN] =@$arrayRandom1sqABGMMIN[$n1sqABGMMIN] -@$widthdiscount1sqABGMMIN;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
$html .= '
<table>
<tr>
    <td style="width:250px;'.$fontSizeHeader.'background:#D4E6F1;">นํ้าหนักเฉลี่ย (grs/ชิ้น)</td>';
   @$allwidth1sqABGMAVG = 0;
   @$sumWidth1sqABGMAVG = 0;
    for(@$n1sqABGMAVG =@$n1sqABGMAVG;$n1sqABGMAVG<count(@$arrayItem)-1;$n1sqABGMAVG++){
     @$width1sqABGMAVG =@$arrayRandom1sqABGMAVG[$n1sqABGMAVG] * 45;
     @$allwidth1sqABGMAVG +=@$width1sqABGMAVG;
      if(@$allwidth1sqABGMAVG > 900){
       @$allwidth1sqABGMAVG = 900;
       @$width1sqABGMAVG = 900 -@$sumWidth1sqABGMAVG;
      }
      if(@$allwidth1sqABGMAVG <= 900){
       @$sumWidth1sqABGMAVG +=@$width1sqABGMAVG;
        if(@$arrayRandom1sqABGMAVG[$n1sqABGMAVG] != 0){
          @$ALLSQ[$arrayItemcode[$n1sqABGMAVG]] =  @$ALLSQ[$arrayItemcode[$n1sqABGMAVG]]/(count(explode(',',@$formSquidValues[$arrayItemcode[$n1sqABGMAVG]]))-3);
          if(@$ALLSQ[$arrayItemcode[$n1sqABGMAVG]] == 0){
            @$ALLSQ[$arrayItemcode[$n1sqABGMAVG]] = '';
          }
       @$html .='<th style="width:'.$width1sqABGMAVG.'px;font-size:6pt;background:#D4E6F1;">'.@$ALLSQ[$arrayItemcode[$n1sqABGMAVG]].'</th>';
        }
      }
      if(@$allwidth1sqABGMAVG >= 900){
       @$widthdiscount1sqABGMAVG =@$width1sqABGMAVG/45;
       @$arrayRandom1sqABGMAVG[$n1sqABGMAVG] =@$arrayRandom1sqABGMAVG[$n1sqABGMAVG] -@$widthdiscount1sqABGMAVG;
        break;
      }
    }
  @$html .='  
</tr>
</table>
';
  }


$html .='  
<table>
';


$curl1 = curl_init();
curl_setopt_array(@$curl1, array(
  CURLOPT_URL => 'http://192.168.11.173:7102/apiqc/v1/servicemg',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "fn" : 15,
    "GrpCod" : "'.$GrpCod.'"
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UWNAYm9vbnNpcmkuY28udGg6UWNAYnNyISEh'
  ),
));
$response1 = curl_exec(@$curl1);
curl_close(@$curl1);
$data1 = json_decode(@$response1, true);
foreach(@$data1['data'] as@$row1){
 @$arrayListForm = explode(',',$row1['ListForm']);

  for(@$f = 0;$f < count(@$arrayListForm) ;$f++){
    if(@$w == 0){
     @$ww1[$f] = 0;
     @$nw1[$f] = 0;
    }
    if(@$arrayListForm[$f] == ''){
     @$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">วันผลิต</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_bir++;
  if(@$ww_bir >@$arrayRandom_bir[$nw_bir]){
   @$nw_bir += 1;
   @$ww_bir = 1;
  }
if(date('y.m.d',strtotime(@$resultHeaderValue[$arrayItemcode[$nw_bir].$ww_bir][9])) != '70.01.01'){
 @$html .= '<td style="'.$fontSizeHeader.'">'.date('j.n.y',strtotime(@$resultHeaderValue[$arrayItemcode[$nw_bir].$ww_bir][9])).'</td>';
}else{
 @$html .= '<td></td>';
}
  
}
$html .= '</tr>';
$html .= '
<tr>
    <td style="width:250px;'.$fontSizeHeader.'">วันหมดอายุ</td>';


for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
 @$ww_exp++;
  if(@$ww_exp >@$arrayRandom_exp[$nw_exp]){
   @$nw_exp += 1;
   @$ww_exp = 1;
  }

  if(date('y.m.d',strtotime(@$resultHeaderValue[$arrayItemcode[$nw_exp].$ww_exp][10])) != '70.01.01'){
   @$html .= '<td style="'.$fontSizeHeader.'">'.date('j.n.y',strtotime(@$resultHeaderValue[$arrayItemcode[$nw_exp].$ww_exp][10])).'</td>';
  }else{
   @$html .= '<td></td>';
  }
}
$html .= '</tr>';
     @$arrayListForm[$f] = 'ผลการตรวจ';
     @$background[$f] = 'background:#F1C40F;';
    }
   @$html .= '
    <tr>
        <td style="width:250px;'.$fontSizeHeader.''.@$background[$f].'">'.$arrayListForm[$f].'</td>';
    for (@$q =@$discountColumn + 1;@$q <=@$tValue[$w];@$q++) {
     @$ww1[$f]++;
      if(@$ww1[$f] >@$arrayRandom3[$nw1[$f]]){
       @$nw1[$f] += 1;
       @$ww1[$f] = 1;
      }
if(@$DG[$arrayItemcode[$nw1[$f]].$ww1[$f]] != NULL){
 @$last = count(@$arrayListForm) -1;
  if(@$DG[$arrayItemcode[$nw1[$f]].$ww1[$f]] == 'NC'){
    @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] = 'NC';
    @$style[$last] = 'background:red;color:yellow;';
  }else{
    @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] = 'DG';
    @$style[$last] = '';
  }
 
}else{
  @$style[$last] = '';
}
$last = count(@$arrayListForm) -1;
if(@$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] == 'ไม่ผ่าน' && @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] != 'DG'){
  @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] = 'N';
}elseif(@$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] == 'ผ่าน' || @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] == 'ผ่านแบบยอมรับได้'){
  @$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$last] = 'G';
}
       @$html .= '<td style="font-size:6pt;'.@$style[$f].'">'.@$resultValue[$arrayItemcode[$nw1[$f]].$ww1[$f]][$f].'</td>';
    }
   @$html .= '</tr>';
  }

}

$html .= '
</table>
<table>
<tr>
<td style="width:250px;'.$fontSizeHeader.'background:#BFC9CA;">Invoice Qty. (ยอดแจ้ง)</td>
';

$allwidth2 = 0;
$sumWidth2 = 0;
for(@$n2 =@$n2;$n2<count(@$arrayItem)-1;$n2++){
 @$width2 =@$arrayRandom2n[$n2] * 45;
 @$allwidth2 +=@$width2;
  if(@$allwidth2 > 900){
   @$allwidth2 = 900;
   @$width2 = 900 -@$sumWidth2;
  }
  if(@$allwidth2 <= 900){
   @$sumWidth2 +=@$width2;
    if(@$arrayRandom2n[$n2] != 0){
     @$html .='<td style="width:'.$width2.'px;'.$fontSizeHeader.'background:#F2F3F4;">'.number_format(@$BoxQtyTr[$arrayItemcode[$n2]]).'</td>';
    }
  }
  if(@$allwidth2 >= 900){
   @$widthdiscount2 =@$width2/45;
   @$arrayRandom2n[$n2] =@$arrayRandom2n[$n2] -@$widthdiscount2;
    break;
  }
}
$html .= '
</tr>
</table>
<table>
<tr>
<td style="width:250px;'.$fontSizeHeader.'background:#BFC9CA;">Actual Qty. (รับจริง) : ปกติ</td>
';
$allwidth3 = 0;
$sumWidth3 = 0;
for(@$n3 =@$n3;$n3<count(@$arrayItem)-1;$n3++){
 @$width3 =@$arrayRandom3n[$n3] * 45;
 @$allwidth3 +=@$width3;
  if(@$allwidth3 > 900){
   @$allwidth3 = 900;
   @$width3 = 900 -@$sumWidth3;
  }
  if(@$allwidth3 <= 900){
   @$sumWidth3 +=@$width3;
    if(@$arrayRandom3n[$n3] != 0){
     @$html .='<td style="width:'.$width3.'px;'.$fontSizeHeader.'background:#F2F3F4;">'.number_format(@$actualQty[$arrayItemcode[$n3]]).'</td>';
    }
  }
  if(@$allwidth3 >= 900){
   @$widthdiscount3 =@$width3/45;
   @$arrayRandom3n[$n3] =@$arrayRandom3n[$n3] -@$widthdiscount3;
    break;
  }
}
$html .= '
</tr>
</table>';

$html .= '
<table>
<tr>
<td style="width:250px;'.$fontSizeHeader.'background:#BFC9CA;">Actual Qty. (รับจริง) : DG</td>';
$allwidth3Dg = 0;
$sumWidth3Dg = 0;
for(@$n3Dg =@$n3Dg;$n3Dg<count(@$arrayItem)-1;$n3Dg++){
 @$width3Dg =@$arrayRandom3nDg[$n3Dg] * 45;
 @$allwidth3Dg +=@$width3Dg;
  if(@$allwidth3Dg > 900){
   @$allwidth3Dg = 900;
   @$width3Dg = 900 -@$sumWidth3Dg;
  }
  if(@$allwidth3Dg <= 900){
   @$sumWidth3Dg +=@$width3Dg;
    if(@$arrayRandom3nDg[$n3Dg] != 0){
     @$html .='<td style="width:'.$width3Dg.'px;'.$fontSizeHeader.'background:#F2F3F4;">'.number_format(@$dgqty[$arrayItemcode[$n3Dg]]).'</td>';
    }
  }
  if(@$allwidth3Dg >= 900){
   @$widthdiscount3Dg =@$width3Dg/45;
   @$arrayRandom3nDg[$n3Dg] =@$arrayRandom3nDg[$n3Dg] -@$widthdiscount3Dg;
    break;
  }
}
$html .= '
</tr>
</table>
<table>
<tr>
<td style="width:250px;'.$fontSizeHeader.'background:#BFC9CA;">Actual Qty. (รับจริง) : NC</td>';
$allwidth3Nc = 0;
$sumWidth3Nc = 0;
for(@$n3Nc =@$n3Nc;$n3Nc<count(@$arrayItem)-1;$n3Nc++){
 @$width3Nc =@$arrayRandom3nNc[$n3Nc] * 45;
 @$allwidth3Nc +=@$width3Nc;
  if(@$allwidth3Nc > 900){
   @$allwidth3Nc = 900;
   @$width3Nc = 900 -@$sumWidth3Nc;
  }
  if(@$allwidth3Nc <= 900){
   @$sumWidth3Nc +=@$width3Nc;
    if(@$arrayRandom3nNc[$n3Nc] != 0){
     @$html .='<td style="width:'.$width3Nc.'px;'.$fontSizeHeader.'background:#F2F3F4;">'.number_format(@$ncqty[$arrayItemcode[$n3Nc]]).'</td>';
    }
  }
  if(@$allwidth3Nc >= 900){
   @$widthdiscount3Nc =@$width3Nc/45;
   @$arrayRandom3nNc[$n3Nc] =@$arrayRandom3nNc[$n3Nc] -@$widthdiscount3Nc;
    break;
  }
}
$html .= '
</tr>
</table>
<table>
<tr>
<td style="width:250px;'.$fontSizeHeader.'background:#BFC9CA;">Diff (ผลต่าง)</td>';
$allwidth4 = 0;
$sumWidth4 = 0;
for(@$n4 =@$n4;$n4<count(@$arrayItem)-1;$n4++){
 @$width4 =@$arrayRandom4n[$n4] * 45;
 @$allwidth4 +=@$width4;
  if(@$allwidth4 > 900){
   @$allwidth4 = 900;
   @$width4 = 900 -@$sumWidth4;
  }
  if(@$allwidth4 <= 900){
   @$sumWidth4 +=@$width4;
    if(@$arrayRandom4n[$n4] != 0){
   
     @$html .='<td style="width:'.$width4.'px;'.$fontSizeHeader.'background:#F2F3F4;">'.number_format(@$diff[$arrayItemcode[$n4]]).'</td>';
    }
  }
  if(@$allwidth4 >= 900){
   @$widthdiscount3 =@$width4/45;
   @$arrayRandom4n[$n4] =@$arrayRandom4n[$n4] -@$widthdiscount3;
    break;
  }
}
$html .= '
</tr>
</table>
</div>

</body>
';
$mpdf->AddPage();
// Write HTML content to the PDF <img src="../logo.jpg" width="100">
$mpdf->WriteHTML(@$html);
}

//@$mpdf->Image('1512.jpg', 0, 0, 210, 297, 'jpg', '', true, false);
// Output the PDF as a file
$mpdf->Output();

// Success message
// echo 'PDF file has been generated successfully!';
?>
