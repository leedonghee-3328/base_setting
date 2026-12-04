<script src="{{ $jsUrl }}"></script>
<form name="payForm" method="post" action="{{ $returnUrl }}" accept-charset="euc-kr" style="display: none;">
	@csrf
	<input type="hidden" name="MID" value="{{ $mid }}">
	<input type="hidden" name="PayMethod" value="CARD">
	<input type="hidden" name="GoodsName" value="{{ $order['goods_name'] }}">
	<input type="hidden" name="Amt" value="{{ $order['amt'] }}">
	<input type="hidden" name="Moid" value="{{ $order['moid'] }}">
	<input type="hidden" name="BuyerName" value="{{ $order['buyer_name'] }}">
	<input type="hidden" name="BuyerEmail" value="{{ $order['buyer_email'] }}">
	<input type="hidden" name="BuyerTel" value="{{ $order['buyer_tel'] }}">
	<input type="hidden" name="ReturnURL" value="{{ $returnUrl }}">
	<input type="hidden" name="VbankExpDate" value="">
	<input type="hidden" name="GoodsCl" value="1">
	<input type="hidden" name="TransType" value="0">
	<input type="hidden" name="CharSet" value="utf-8">
	<input type="hidden" name="ReqReserved" value="">
	<input type="hidden" name="EdiDate" value="{{ $ediDate }}">
	<input type="hidden" name="SignData" value="{{ $signData }}">
</form>
<script>
	function nicepaySubmit() {
		document.payForm.submit();
	}

	function nicepayClose() {
		alert('결제가 취소 되었습니다');
	}

	setTimeout(function () {
		goPay(document.payForm);
	}, 300);
</script>
