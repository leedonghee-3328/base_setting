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
<div class="sub-contents">

    <div class="btn-wrap text-center">
        <a href="excel.php" class="btn btn-type1 color-type8">엑셀 백업</a>
    </div>

    <div class="table-wrap">
        <table class="cst-table list-table">
            <caption class="hide">목록</caption>
            <colgroup>
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
                <col style="width: auto;">
            </colgroup>
            <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">병원이름</th>
                <th scope="col">의료기관</th>
                <th scope="col">분과/전문병원</th>
                <th scope="col">지역</th>
                <th scope="col">전문의 수</th>
                <th scope="col">이과담당자 유무</th>
                <th scope="col">환자수</th>
            </tr>
            </thead>
            <tbody>
            <?
            $virtualRecordNo = $pageNav->getVirtualRecordNoInPage($totalRecord);
            while($col = $result->fetchRow(DB_FETCHMODE_ASSOC)) {
                $hos_name = $col['hos_name'];
                $info01 = $col['info01'];
                $info02 = $col['info02'];
                $info03 = $col['info03'];
                $info04 = $col['info04'];
                $info05 = $col['info05'];
                $info06 = $col['info06'];
                ?>
                <tr>
                    <td>
                        <?=$virtualRecordNo?>
                    </td>
                    <td>
                        <a href="javascript:openView('view.php?sid=<?=$col['sid']?>')"><?=$hos_name?></a>
                    </td>
                    <td><?=$info01?></td>
                    <td><?=$info02?></td>
                    <td><?=$info03?></td>
                    <td><?=$info04?></td>
                    <td><?=$info05?></td>
                    <td><?=$info06?></td>
                </tr>
                <?
                $virtualRecordNo--;
            }

            $blockNav = new Block("", $totalPage, $page_per_block);
            $totalBlock = $blockNav->getTotalBlock();
            $blockNav->setBlock($page);
            $block = $blockNav->getBlock();
            $firstPageInBlock = $blockNav->getFirstPageInBlock();
            $lastPageInBlock = $blockNav->getLastPageInBlock();
            if($block >= $totalBlock){
                $lastPageInBlock = $totalPage;
            }
            ?>
            </tbody>
        </table>
    </div>

    <div class="paging-wrap">
        <ul class="paging">
            <?
            if($blockNav->loadPreviousBlock()){
                echo "<li class='first'><a href=\"" . $admin_program_url . "index.php?order=$order&stand=$stand&page=$firstPageInBlock&search_query=$encode_query\" onMouseOver=\"status='이전 $page_per_block 개 페이지를 불러들입니다.';return true;\" onMouseOut=\"status='';return true;\"><span class='hide'>처음</span></a></li> ";
            }
            if($pageNav->loadPreviousPage()){
                echo "<li class='prev'><a href=\"" . $admin_program_url . "index.php?order=$order&stand=$stand&page=" . ($page - 1) . "&search_query=$encode_query\" onMouseOver=\"status='이전페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\"><span class='hide'>이전</span></a></li>";
            }else{
                //echo "<img src=\"$icon/prev.gif\" border=0>";
            }

            for($direct_page = $firstPageInBlock+1; $direct_page <= $lastPageInBlock; $direct_page++) {
                if($page == $direct_page) {
                    echo "<li class='num on'><a href='javascript:void(0);'>$direct_page</a></li>";
                } else {
                    echo "<li class='num'><a href=\"" . $admin_program_url . "index.php?order=$order&stand=$stand&page=$direct_page&search_query=$encode_query\" onMouseOver=\"status='$direct_page 페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\">$direct_page</a></li>";
                }
            }

            // 이전/다음 페이지 이동
            $LINK_PREV_PAGE = "";

            if($pageNav->loadNextPage()){
                echo " <li class='next'><a href=\"" . $admin_program_url . "index.php?order=$order&stand=$stand&page=" . ($page + 1) . "&search_query=$encode_query\" onMouseOver=\"status='다음페이지로 이동합니다.';return true;\" onMouseOut=\"status='';return true;\"><span class='hide'>다음</span></a></li>";
            }else{
                //echo " <img src=\"$icon/next.gif\" border=0>";
            }

            if($blockNav->loadNextBlock()) {
                echo " <li class='last'><a href=\"" . $admin_program_url . "index.php?order=$order&stand=$stand&page=" . ($lastPageInBlock + 1) . "&search_query=$encode_query\" onMouseOver=\"status='다음 $page_per_block 개 페이지를 불러들입니다.';return true;\" onMouseOut=\"status='';return true;\"><span class='hide'>마지막</span></a></li>";
            }
            ?>
        </ul>
    </div>
</div>