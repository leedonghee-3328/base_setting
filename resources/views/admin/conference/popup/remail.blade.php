@extends('admin.layouts.popup-layout')

@section('addStyle')
	<style>
		.remail-send.write-wrap li {
			display: table;
			width: 100%;
			table-layout: fixed;
		}
		.remail-send.write-wrap .form-tit,
		.remail-send.write-wrap .form-con {
			display: table-cell;
			width: auto;
			vertical-align: middle;
		}
		.remail-send.write-wrap .form-tit {
			width: 20%;
		}
		.remail-send.write-wrap .form-con {
			width: 80%;
		}
		.remail-send .send-row {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.remail-send .send-row .form-item {
			flex: 1;
			width: auto;
		}
		.remail-send .send-row .btn {
			flex: 0 0 auto;
		}
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">메일 재발송</h3>
	</div>

	<div style="max-height: 520px; overflow: auto; border: 1px solid #dddddd; margin-bottom: 16px;">
		@include($template, $mailData)
	</div>

	<div class="write-wrap remail-send">
		<ul>
			<li>
				<div class="form-tit">발송 이메일</div>
				<div class="form-con">
					<div class="send-row">
						<input type="text" id="send-email" class="form-item">
						<button type="button" class="btn btn-type1 color-type1" id="mail-send">메일 발송</button>
					</div>
				</div>
			</li>
		</ul>
	</div>
	<p class="text-left" style="margin-top: 12px; line-height: 1.6; color: #c62828;">
		** 발송 이메일 입력하지 않고 [메일 발송] 버튼 클릭 시 접수자에게 발송 됩니다.<br>
		** 발송 이메일 입력 후 메일 발송 클릭 시 입력한 메일 계정으로만 메일이 발송 됩니다.
	</p>
@endsection

@section('addScript')
	<script>
		$('#mail-send').on('click', function () {
			if (!confirm('메일을 재발송 하시겠습니까?')) {
				return;
			}
			callAjax('{{ route('conference.data') }}', {
				case: 'entry-remail',
				sid: '{{ $conference->sid }}',
				entry: '{{ $entry->sid }}',
				kind: '{{ $kind }}',
				email: $.trim($('#send-email').val())
			});
		});
	</script>
@endsection
