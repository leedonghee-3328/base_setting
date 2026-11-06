<script src="{{ $profile['js_url'] }}"></script>
<form name="order_info" method="post" action="{{ $resultUrl }}">
	@csrf
	<input type="hidden" name="site_cd" value="{{ $profile['site_cd'] }}">
	<input type="hidden" name="site_name" value="{{ $profile['site_name'] }}">
	<input type="hidden" name="pay_method" value="100000000000">
	<input type="hidden" name="ordr_idxx" value="{{ $order['ordr'] }}">
	<input type="hidden" name="good_name" value="{{ $order['goodname'] }}">
	<input type="hidden" name="good_mny" value="{{ $order['amount'] }}">
	<input type="hidden" name="currency" value="WON">
	<input type="hidden" name="buyr_name" value="{{ $order['buyername'] }}">
	<input type="hidden" name="buyr_mail" value="{{ $order['buyeremail'] }}">
	<input type="hidden" name="buyr_tel1" value="{{ $order['buyertel'] }}">
	<input type="hidden" name="res_cd" value="">
	<input type="hidden" name="res_msg" value="">
	<input type="hidden" name="enc_info" value="">
	<input type="hidden" name="enc_data" value="">
	<input type="hidden" name="tran_cd" value="">
</form>
<script>
	function m_Completepayment(FormOrJson, closeEvent) {
		var frm = document.order_info;
		GetField(frm, FormOrJson);

		if (frm.res_cd.value == '0000') {
			frm.submit();
			return;
		}

		alert('[' + frm.res_cd.value + '] ' + frm.res_msg.value);
		closeEvent();
	}

	setTimeout(function () {
		KCP_Pay_Execute_Web(document.order_info);
	}, 300);
</script>
