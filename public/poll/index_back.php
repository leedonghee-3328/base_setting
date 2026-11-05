<?
$main_num="G";
?>
<?include $DOCUMENT_ROOT.'/admin/include.header.php';?>
<link rel="stylesheet" href="/include/style1.css" type="text/css">
<style>
    .tbl{border-collapse:collapse;  margin:0; padding:0; width:"1000px"; border-top:1px #cfcfcf solid; border-left:1px #cfcfcf solid;}
    .th{background:"#74ab1f"; height:30px; color:#FFFFFF; border-right:1px #cfcfcf solid; border-bottom:1px #cfcfcf solid;}
    .td{ border-right:1px #cfcfcf solid; height:25px; border-bottom:1px #cfcfcf solid; text-align:center;}
</style>
<script type="text/javascript">
    function openView(ref) {
        var window_left = (screen.width-400)/2;
        var window_top = (screen.height-480)/2;
        ref = ref;
        window.open(ref,"zipWin",'width=700,height=500,status=no,scrollbars=yes,top=' + window_top + ',left=' + window_left + '');
    }
</script>
<?


##### 로그인한 회원이 아니면 되돌려보낸다.
if(!isLogined()){
    if($QUERY_STRING) {
        redirect($PHP_SELF . "?" . $QUERY_STRING);
    }else {
        redirect($PHP_SELF);
    }
}

include $DOCUMENT_ROOT . "func/class.Page.php";
include $DOCUMENT_ROOT . "func/class.Block.php";

##### 페이지 설정
if(!$page)
    $page = 1;

##### 데이터베이스 연결


##### 게시물의 총 개수($totalRecord) 구하기
$query = "SELECT COUNT(*) FROM live_100326";
$totalRecord = $conn->getOne($query);
if(DB::isError($totalRecord)) {
    die($totalRecord->getMessage());
}
$pageNav = new Page($page,$totalRecord,$num_per_page);
$totalPage = $pageNav->getTotalPage();
$firstRecord = $pageNav->getFirstRecordInPage();


$qry = " SELECT * FROM live_100326 ";
$qry.= " ORDER BY sid DESC LIMIT " . $pageNav->getFirstRecordInPage() . ", " . $num_per_page;

$result = $conn->query($qry);
if(DB::isError($result)) {
    die($result->getMessage());
}
?>
<br />
<table cellpadding="0" cellspacing="0" class="tb1" align="center" width="100%">
    <caption style="text-align:right;padding-bottom:10px;"><span class="button blue"><input type="button" value="엑셀 백업" onclick="location.href='excel.php'"></span></caption>
    <thead>
    <tr>
        <th class="m_td" width="5%">NO</th>
        <th class="m_td" width="*">병원이름</th>
        <th class="m_td" width="8%">의료기관</th>
        <th class="m_td" width="13%">분과/전문병원</th>
        <th class="m_td" width="10%">지역</th>
        <th class="m_td" width="10%">전문의 수</th>
        <th class="m_td" width="12%">이과담당자 유무</th>
        <th class="m_td" width="10%">환자수</th>
    </tr>
    </thead>
    <tbody>
    <?
    $virtualRecordNo = $pageNav->getVirtualRecordNoInPage($totalRecord);
    while($col = $result->fetchRow(DB_FETCHMODE_ASSOC))
    {
        $hos_name = $col['hos_name'];
        $info01 = $col['info01'];
        $info02 = $col['info02'];
        $info03 = $col['info03'];
        $info04 = $col['info04'];
        $info05 = $col['info05'];
        $info06 = $col['info06'];

        ?>
        <tr>
            <td class="td4"><?=$virtualRecordNo?></td>
            <td class="td4"><a href="javascript:openView('view.php?sid=<?=$col['sid']?>')"><?=$hos_name?></a></td>
            <td class="td4"><?=$info01?></td>
            <td class="td4"><?=$info02?></td>
            <td class="td4"><?=$info03?></td>
            <td class="td4"><?=$info04?></td>
            <td class="td4"><?=$info05?></td>
            <td class="td4"><?=$info06?></td>
        </tr>
        <? $virtualRecordNo--;
    }?>
    </tbody>
</table>


<?
$blockNav = new Block("",$totalPage,$page_per_block);
$totalBlock = $blockNav->getTotalBlock();
$blockNav->setBlock($page);
$block = $blockNav->getBlock();
$firstPageInBlock = $blockNav->getFirstPageInBlock();
$lastPageInBlock = $blockNav->getLastPageInBlock();
if($block >= $totalBlock)
    $lastPageInBlock = $totalPage;
?>
<table width="<?echo("$TABLE_WIDTH")?>" border="0" align="center"  cellspacing="0" cellpadding="3" align="center">
    <td align=center height="30" style="font-size:8pt;">
        <?

        if($pageNav->loadPreviousPage())
            echo("<a href=\"index.php?code=$code&page=" . ($page - 1) . "&keyfield=$keyfield&key=$encoded_key\" onMouseOver=\"status='이전페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\"><img src=\"/icon/pre_bt.gif\" border=0 alt=\"이전페이지로 이동합니다.\"  align=\"absmiddle\"></a>");
        else
            echo "<img src=\"/icon/pre_bt.gif\" border=\"0\" align=\"absmiddle\">";

        echo ("&nbsp;&nbsp;");

        echo (" ");
        for($direct_page = $firstPageInBlock+1; $direct_page <= $lastPageInBlock; $direct_page++) {
            if($direct_page > $firstPageInBlock+1) echo "  ";
            if($page == $direct_page) {
                echo("<b><font color=\"#FF6C3E\" style=\"font-size:8pt;\">$direct_page</font></b>");
            } else {
                echo("<a href=\"" . $program_url . "index.php?gubun=$gubun&code=$code&page=$direct_page&keyfield=$keyfield&key=$encoded_key\" onMouseOver=\"status='$direct_page 페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\" class=\"pageing\"><B>$direct_page</B></a>");
            }
        }
        echo ("&nbsp;&nbsp;");

        if($pageNav->loadNextPage())
            echo(" <a href=\"" . $program_url . "index.php?code=$code&page=" . ($page + 1) . "&keyfield=$keyfield&key=$encoded_key\" onMouseOver=\"status='다음페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\"><img src=\"/icon/next_bt.gif\" border=0 alt=\"다음페이지로 이동합니다.\" align=\"absmiddle\"></a>");
        else
            echo "<img src=\"/icon/next_bt.gif\" border=\"0\" align=\"absmiddle\">";

        ?>
    </td>
    </tr>
</table>