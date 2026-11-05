<?
header("Content-Type: text/html; charset=UTF-8");
header( "Content-type: application/vnd.ms-excel" );
header( "Content-Disposition: attachment; filename=user_binfo.xls" );
header( "Content-Description: PHP4 Generated Data" );
include $DOCUMENT_ROOT . "func/include.function.php";
##### 로그인을 거치지 않았거나 관리자가 아닌경우 회원 로그인 화면으로 되돌려보낸다.
if(!isAdminLogined()) {
   if($QUERY_STRING) {
      redirect($PHP_SELF . "?" . $QUERY_STRING);
   } else {
      redirect($PHP_SELF);
   }
}
##### 데이터베이스 연결
include $DOCUMENT_ROOT . "func/include.connect.php";
?>
<HTML>
<HEAD>
 <META http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body>
<?
$qry = " SELECT * FROM live_100326 ";
$qry.= " ORDER BY sid DESC";

$result = $conn->query($qry);
if(DB::isError($result)) {
   die($result->getMessage());
}
?>
<table cellpadding="0" cellspacing="0" border="1" >
<thead>
<tr>
	<th colspan="7">1.의료기관의 형태</th>
	<th colspan="12">2.청력검사실 현황</th>
	<th colspan="12">3.청각검사 관련 요원 현황</th>
	<th colspan="8">4.보청기 현황</th>
</tr>
<tr>
	<th>A.병원이름</th>
	<th>B.의료기관</th>
	<th>C.분과/전문병원</th>
	<th>D.지역</th>
	<th>E.전문의 수</th>
	<th>F.이과담당자유무</th>
	<th>G.환자수</th>
	<th>A.청력부스유무</th>
	<th>B.(1)순음청력검사(기도/골도 모두 측정가능)</th>
	<th>B.(2)순음청력검사 (기도청력만 측정가능)</th>
	<th>B.(3)자동화 기계를 이용한 순음청력검사</th>
	<th>B.(4)어음청력검사</th>
	<th>B.(5)임피던스 청력검사 (고막운동성 계측)</th>
	<th>B.(6)청성뇌간반응(ABR, BERA)</th>
	<th>B.(7)이음향방사검사(OAE)</th>
	<th>B.(8)전정유발 근전위검사(VEMP)</th>
	<th>B.(9)평형기능검사 (ENG/VNG)</th>
	<th>B.(10)그 외 검사</th>
	<th>B.그 외 검사 상세</th>
	<th>A.청각검사전담인력유무</th>
	<th>청각검사전담인력수</th>
	<th>B.임상청각사자격증소지자유무</th>
	<th>임상청각사자격증소지자수</th>
	<th>C.청각학부학위소지자유무</th>
	<th>청각학부학휘소지자수</th>
	<th>D.(1)청력검사</th>
	<th>D.(2)평형기능검사</th>
	<th>D.(3)보청기상담</th>
	<th>D.(4)간호조무</th>
	<th>D.(5)그 외 업무</th>
	<th>D.(5)그 외 업무 상세</th>
	<th>A.보청기현황유무</th>
	<th>B.한달처방보청기수</th>
	<th>C.(1)보청기처방과정형태1</th>
	<th>C.(2)보청기처방과정형태2</th>
	<th>C.(3)보청기처방과정형태3</th>
	<th>C.(4)보청기처방과정형태4</th>
	<th>C.(5)보청기처방과정형태5</th>
	<th>C.(5)보청기처방과정형태5 상세</th>
</tr>
</thead>
<tbody>
<?
while(is_array($col = $result->fetchRow(DB_FETCHMODE_ASSOC)))
{
	$hos_name = $col['hos_name'];
  $info01 = $col['info01'];
  $info02 = $col['info02'];
  $info03 = $col['info03'];
  $info04 = $col['info04'];
  $info05 = $col['info05'];
  $info06 = $col['info06'];
  $info07 = $col['info07'];
  $info08_1 = $col['info08_1'];
  $info08_2 = $col['info08_2'];
  $info08_3 = $col['info08_3'];
  $info08_4 = $col['info08_4'];
  $info08_5 = $col['info08_5'];
  $info08_6 = $col['info08_6'];
  $info08_7 = $col['info08_7'];
  $info08_8 = $col['info08_8'];
  $info08_9 = $col['info08_9'];
  $info08_10 = $col['info08_10'];
  $info08_10_etc = $col['info08_10_etc'];
  $info09 = $col['info09'];
  $info09_1 = $col['info09_1'];
  $info10 = $col['info10'];
  $info10_1 = $col['info10_1'];
  $info11 = $col['info11'];
  $info11_1 = $col['info11_1'];
  $info12_1 = $col['info12_1'];
  $info12_2 = $col['info12_2'];
  $info12_3 = $col['info12_3'];
  $info12_4 = $col['info12_4'];
  $info12_5 = $col['info12_5'];
  $info12_5_etc = $col['info12_5_etc'];
  $info13 = $col['info13'];
  $info14 = $col['info14'];
  $info15_1 = $col['info15_1'];
  $info15_2 = $col['info15_2'];
  $info15_3 = $col['info15_3'];
  $info15_4 = $col['info15_4'];
  $info15_5 = $col['info15_5'];
  $info15_5_etc = $col['info15_5_etc'];
?>
<tr>
<td><?=$hos_name?></td>
<td><?=$info01?></td>
<td><?=$info02?></td>
<td><?=$info03?></td>
<td><?=$info04?></td>
<td><?=$info05?></td>
<td><?=$info06?></td>
<td><?=$info07?></td>
<td><?=$info08_1?></td>
<td><?=$info08_2?></td>
<td><?=$info08_3?></td>
<td><?=$info08_4?></td>
<td><?=$info08_5?></td>
<td><?=$info08_6?></td>
<td><?=$info08_7?></td>
<td><?=$info08_8?></td>
<td><?=$info08_9?></td>
<td><?=$info08_10?></td>
<td><?=$info08_10_etc?></td>
<td><?=$info09?></td>
<td><?=$info09_1?></td>
<td><?=$info10?></td>
<td><?=$info10_1?></td>
<td><?=$info11?></td>
<td><?=$info11_1?></td>
<td><?=$info12_1?></td>
<td><?=$info12_2?></td>
<td><?=$info12_3?></td>
<td><?=$info12_4?></td>
<td><?=$info12_5?></td>
<td><?=$info12_5_etc?></td>
<td><?=$info13?></td>
<td><?=$info14?></td>
<td><?=$info15_1?></td>
<td><?=$info15_2?></td>
<td><?=$info15_3?></td>
<td><?=$info15_4?></td>
<td><?=$info15_5?></td>
<td><?=$info15_5_etc?></td>
</tr>
<?}?>
</tbody>
</table>
