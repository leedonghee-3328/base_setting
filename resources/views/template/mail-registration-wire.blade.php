<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>{{ config('app.name') }}</title>
</head>
<body style="margin: 0;padding: 0;">
<table style="width:650px;max-width:650px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;">
	<tbody>
	<tr>
		<td style="padding: 0;text-align: center;">
			<img src="{{ asset('assets/image/mail/mail_header.jpg') }}" alt="{{ config('app.name') }}" style="display: inline-block;border:0 none;vertical-align: top;" />
		</td>
	</tr>
	<tr>
		<td style="padding: 50px 50px 80px;font-size: 16px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', sans-serif;">
			<p style="margin: 0 0 24px;font-size: 22px;color: #083388;">사전등록이 접수되었습니다.</p>
			<p style="margin: 0 0 16px;">{{ $entry->name_kr }} 님, {{ $conference->name }} 사전등록이 접수되었습니다. 등록비를 입금해 주세요.</p>
			<p style="margin: 0 0 8px;">접수번호: {{ $entry->receipt_no }}<br>등록비: {{ $amountText }}</p>
			<p style="margin: 0;">입금계좌: {{ getConfig('conference')['bank_guide'] }}</p>
		</td>
	</tr>
	<tr>
		<td>
			<img src="{{ asset('assets/image/mail/mail_footer.jpg') }}" alt="{{ config('site.app.info.address') }}" style="display: inline-block;border:0 none;vertical-align: top;" />
		</td>
	</tr>
	</tbody>
</table>
</body>
</html>
