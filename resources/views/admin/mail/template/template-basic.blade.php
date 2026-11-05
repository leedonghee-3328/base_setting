<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>{{ config('app.name') }}</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
</head>
<body style="margin: 0;padding: 0;">
	<table style="width:750px;max-width:750px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
		<tbody>
			<tr>
				<td style="border-bottom: 1px solid #ddd;padding: 0;text-align: center;">
					<img src="{{ asset('assets/image/mail/mail_header.jpg') }}" alt="{{ config('app.name') }}" style="display: inline-block;border:0 none;vertical-align: top;" />
				</td>
			</tr>
			<tr>
				<td style="padding: 30px;font-size: 14px;line-height: 1.7;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;">
					<table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
						<tbody>
							<tr>
								<td style="padding-bottom: 20px;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 22px;font-weight: 600;text-align: center;">
									{{ $mail->subject ?? '' }}
								</td>
							</tr>
							<tr>
								<td style="font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.7;">
									{!! $mail->contents ?? '' !!}
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
			@include('admin.mail.template.common-template')
			<tr>
				<td>
					<img src="{{ asset('assets/image/mail/mail_footer.jpg') }}" alt="{{ config('app.name') }}" style="display: inline-block;border:0 none;vertical-align: top;" />
				</td>
			</tr>
		</tbody>
	</table>
</body>
</html>
