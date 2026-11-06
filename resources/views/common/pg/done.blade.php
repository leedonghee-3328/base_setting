<!doctype html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<title>결제</title>
</head>
<body>
<script>
	alert(@json($msg));

	if (@json($ok)) {
		if (window.opener) {
			window.opener.location.reload();
		}
		window.close();
	} else if (window.history.length > 1) {
		history.back();
	}
</script>
</body>
</html>
