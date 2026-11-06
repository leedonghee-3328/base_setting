<form name="kcp_mobile" method="post" action="{{ $registered['PayUrl'] }}">
	<input type="hidden" name="site_cd" value="{{ $profile['site_cd'] }}">
	<input type="hidden" name="ordr_idxx" value="{{ $order['ordr'] }}">
	<input type="hidden" name="good_name" value="{{ $order['goodname'] }}">
	<input type="hidden" name="good_mny" value="{{ $order['amount'] }}">
	<input type="hidden" name="pay_method" value="CARD">
	<input type="hidden" name="Ret_URL" value="{{ $retUrl }}">
	<input type="hidden" name="approval_key" value="{{ $registered['approvalKey'] ?? '' }}">
	<input type="hidden" name="PayUrl" value="{{ $registered['PayUrl'] }}">
	<input type="hidden" name="traceNo" value="{{ $registered['traceNo'] ?? '' }}">
</form>
<script>
	document.kcp_mobile.submit();
</script>
