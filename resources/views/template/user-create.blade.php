<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>대한청각학회</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
</head>
<body style="margin: 0;padding: 0;">
	<table style="width:750px;max-width:750px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
		<tbody>
			<tr>
				<td style="border-bottom: 1px solid #ddd;padding: 0;text-align: center;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 26px;color: #050505;">
					<img src="{{ asset('assets/image/mail/mail_header.jpg') }}" alt="대한청각학회" style="display: inline-block;border:0 none;vertical-align: top;" />
				</td>
			</tr>
			<tr>
				<td style="padding: 30px 30px 30px;font-size: 14px;line-height: 1.7;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;box-sizing:border-box;">
					<table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
						<tbody>
							<tr>
								<td scope="col" style="padding-bottom: 30px;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 24px;font-weight: 600;text-align: center;line-height: 1.5;">
									대한청각학회 홈페이지 회원으로 <br>
									가입신청해주셔서 감사합니다.
								</td>
							</tr>
							<tr>
								<td scope="col" style="padding-bottom: 30px;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 15px;font-weight: 400;text-align: center;line-height: 1.5;">
									회원가입에 대한 승인은 1~2일 정도 소요되며  <br>
									학회 확인 후 정회원 또는 준회원으로 승인 됩니다.
								</td>
							</tr>
							<tr>
								<td style="padding: 0 10px;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.5">
									<table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
										<tbody>
											<tr>
												<th scope="row" style="width: 180px;padding: 10px 15px;background-color: #EDF2FF;border-top: 2px solid #124F90;border-bottom: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 600;color: #000000;line-height: 1.3;text-align: center;">
													아이디
												</th>
												<td style="width: 420px;padding: 10px 15px;border-top: 2px solid #124F90;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
													{{ !empty($user->uid) ? maskEvenStr($user->uid) : '' }}
												</td>
											</tr>
											<tr>
												<th scope="row" style="width: 180px;padding: 10px 15px;background-color: #EDF2FF;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 600;color: #000000;line-height: 1.3;text-align: center;">
													성명
												</th>
												<td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
													{{ $user->name_kr ?? '' }}
												</td>
											</tr>
											<tr>
												<th scope="row" style="width: 180px;padding: 10px 15px;background-color: #EDF2FF;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 600;color: #000000;line-height: 1.3;text-align: center;">
													근무처명
												</th>
												<td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
													{{ $user->company_name ?? '' }}
												</td>
											</tr>
											<tr>
												<th scope="row" style="width: 180px;padding: 10px 15px;background-color: #EDF2FF;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 600;color: #000000;line-height: 1.3;text-align: center;">
													회원구분
												</th>
												<td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
													{{ $gubunLabel ?? '' }}
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td style="padding-top: 30px;text-align: center;">
									<a href="{{ config('app.url') }}" target="_blank"><img src="{{ asset('assets/image/mail/btn_mail_website.jpg') }}" alt="홈페이지 바로가기"></a>
								</td>
							</tr>
							<tr>
								<td scope="col" style="padding-top: 60px;font-family: 'Arial', 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 15px;font-weight: 400;text-align: left;line-height: 1.5;">
									<strong style="color: red;">※ 정보 유출 방지를 위하여 메일을 확인 하신 후 삭제 하시기 바랍니다.</strong>
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<img src="{{ asset('assets/image/mail/mail_footer.jpg') }}" alt="대한청각학회. The Korean Audiological Society | Address. #4005, 222 Banpo-daero, Seocho-gu, Seoul 06591, Korea, Republic of | Tel. +82-2-3784-8551 | FAX. +82-505-115-8551 | E-mail. kaudio2009@naver.com | Copyright(c) 대한청각학회. All rights reserved." style="display: inline-block;border:0 none;vertical-align: top;" />
				</td>
			</tr>
		</tbody>
	</table>
</body>
</html>
