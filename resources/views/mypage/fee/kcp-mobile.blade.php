@extends('layouts.popup-layout')

@section('contents')
	<form name="order_info" method="post" accept-charset="UTF-8">
		<input type="hidden" name="site_cd" value="{{ $site_cd }}">
		<input type="hidden" name="shop_name" value="{{ $site_name }}">
		<input type="hidden" name="currency" value="410">
		<input type="hidden" name="pay_method" value="CARD">
		<input type="hidden" name="quotaopt" value="12">
		<input type="hidden" name="ordr_idxx" value="{{ $order['ordr'] }}">
		<input type="hidden" name="good_name" value="{{ $order['good_name'] }}">
		<input type="hidden" name="good_mny" value="{{ $order['amount'] }}">
		<input type="hidden" name="buyr_name" value="{{ $order['buyr_name'] }}">
		<input type="hidden" name="buyr_tel2" value="{{ $order['buyr_tel2'] }}">
		<input type="hidden" name="buyr_mail" value="{{ $order['buyr_mail'] }}">
		<input type="hidden" name="Ret_URL" value="{{ route('fee.kcp') }}">
		<input type="hidden" name="approval_key" value="{{ $approvalKey }}">
		<input type="hidden" name="PayUrl" value="{{ $PayUrl }}">
		<input type="hidden" name="param_opt_1" value="{{ $order['userSid'] }}">
		<input type="hidden" name="param_opt_2" value="{{ $order['sidText'] }}">
		<input type="hidden" name="param_opt_3" value="{{ $order['token'] }}">
		<input type="hidden" name="encoding_trans" value="UTF-8">
	</form>
@endsection

@section('addScript')
	<script>
		(function () {
			var frm = document.order_info;
			var payUrl = frm.PayUrl.value;
			if (frm.encoding_trans && frm.encoding_trans.value == 'UTF-8') {
				frm.action = payUrl.substring(0, payUrl.lastIndexOf('/')) + '/jsp/encodingFilter/encodingFilter.jsp';
			} else {
				frm.action = payUrl;
			}
			frm.submit();
		})();
	</script>
@endsection
