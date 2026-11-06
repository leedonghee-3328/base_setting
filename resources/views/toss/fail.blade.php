<!doctype html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<title>결제 실패</title>
</head>
<body>
<script>
	alert(@json($message));

	if (window.history.length > 1) {
		history.back();
	} else {
		window.close();
	}
</script>
</body>
</html>
