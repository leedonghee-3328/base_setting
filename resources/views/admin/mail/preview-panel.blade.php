<div style="width:750px;max-width:750px;margin:20px auto 40px;font-family:'Malgun Gothic','맑은고딕',sans-serif;">
	<p style="font-weight:700;">발송 대상 총 <span id="receiver-total">{{ number_format(count($receivers)) }}</span>명</p>
	<input type="hidden" id="removed-email" value="">
	<table style="width:100%;border-collapse:collapse;border:1px solid #ddd;">
		<thead>
			<tr>
				<th style="border:1px solid #ddd;padding:8px;">번호</th>
				<th style="border:1px solid #ddd;padding:8px;">이름</th>
				<th style="border:1px solid #ddd;padding:8px;">받는사람 email</th>
				<th style="border:1px solid #ddd;padding:8px;">발송상태</th>
				<th style="border:1px solid #ddd;padding:8px;">수신상태</th>
				<th style="border:1px solid #ddd;padding:8px;">삭제</th>
			</tr>
		</thead>
		<tbody id="receiver-body">
			@forelse($receivers as $receiver)
				<tr class="receiver-row">
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">{{ $loop->iteration }}</td>
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">{{ $receiver['name'] }}</td>
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">{{ $receiver['email'] }}</td>
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">{{ $receiver['status'] }}</td>
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">{{ $receiver['receive'] }}</td>
					<td style="border:1px solid #ddd;padding:8px;text-align:center;">
						<button type="button" class="js-receiver-del" data-email="{{ $receiver['email'] }}">삭제</button>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="6" style="border:1px solid #ddd;padding:8px;text-align:center;">발송 대상이 없습니다.</td>
				</tr>
			@endforelse
		</tbody>
	</table>
	<div style="margin-top:16px;text-align:center;">
		<button type="button" id="preview-send">발송</button>
		<button type="button" id="preview-close">닫기</button>
	</div>
</div>
