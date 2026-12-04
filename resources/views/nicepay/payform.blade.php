<form name="payForm" method="post" action="{{ $actionUrl }}" accept-charset="EUC-KR" style="display: none;">

    <input type="hidden" name="MID" placeholder="상점 아이디" value="{{ $mid }}" readonly>
    <input type="hidden" name="PayMethod" placeholder="결제 수단" value="CARD" readonly>
    <input type="hidden" name="GoodsName" placeholder="결제 상품명" value="{{ $order['goods_name'] }}" readonly>
    <input type="hidden" name="Amt" placeholder="결제 상품금액" value="{{ $order['amt'] }}" readonly>
    <input type="hidden" name="Moid" placeholder="상품 주문번호" value="{{ $order['moid'] }}" readonly>
    <input type="hidden" name="BuyerName" placeholder="구매자명" value="{{ $order['buyer_name'] }}" readonly>
    <input type="hidden" name="BuyerEmail" placeholder="구매자 이메일" value="{{ $order['buyer_email'] }}" readonly>
    <input type="hidden" name="BuyerTel" placeholder="구매자 연락처" value="{{ $order['buyer_tel'] }}" readonly>
    <input type="hidden" name="ReturnURL" placeholder="인증완료 결과처리 URL (모바일 결제창 전용)" value="{{ $returnUrl }}" readonly>
    <input type="hidden" name="VbankExpDate" placeholder="가상계좌입금만료일(YYYYMMDD)" value="">

    <!-- 옵션 -->
    <input type="hidden" name="GoodsCl" value="1"/>      <!-- 상품구분(실물(1), 컨텐츠(0)) -->
    <input type="hidden" name="TransType" value="0"/>    <!-- 일반(0)/에스크로(1) -->
    <input type="hidden" name="CharSet" value="utf-8"/>  <!-- 응답 파라미터 인코딩 방식 -->
    <input type="hidden" name="ReqReserved" value=""/>   <!-- 상점 예약필드 -->

    <!-- 변경 불가능 -->
    <input type="hidden" name="EdiDate" value="{{ $ediDate }}"/>   <!-- 전문 생성일시 -->
    <input type="hidden" name="SignData" value="{{ $signData }}"/>  <!-- 해쉬값 -->
    <input type="hidden" name="_token" value="CSRF_TOKEN">
</form>