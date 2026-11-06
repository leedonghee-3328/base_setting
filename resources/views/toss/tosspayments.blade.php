<script src="https://js.tosspayments.com/v1/payment"></script>
<script>
	var tossPayments = TossPayments(@json($clientKey));

	tossPayments.requestPayment('카드', @json($tossPaymentsData)).catch(function (error) {
		if (error.code == 'USER_CANCEL') {
			alert('결제가 취소되었습니다.');
			return;
		}

		alert(error.message || '결제에 실패했습니다.');
	});
</script>
