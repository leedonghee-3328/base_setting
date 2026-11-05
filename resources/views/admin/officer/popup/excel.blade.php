@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link type="text/css" rel="stylesheet" href="{{ asset('plugins/handsontable/css/handsontable.full.min.css') }}"/>
	<style>
		.officer-note { color: #c62828; font-weight: 700; line-height: 1.6; margin-bottom: 16px; }
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">엑셀 업로드</h3>
	</div>

	<p class="officer-note">
		아래 형식에 맞게 엑셀내용을 복사하여 붙여넣기 해주시기 바랍니다.<br>
		아이디가 있으면 아이디로만 회원을 찾고, 아이디가 없을 때만 의사면허번호로 찾습니다. 회원이 없으면 아이디, 의사면허번호, 성명은 저장하지 않고, 직책이 직책관리와 같으면 직책과 소속은 저장합니다.<br>
		직책은 직책관리 메뉴에 입력한 것과 동일하게 입력 해주셔야 합니다.
	</p>

	<div id="handsontable"></div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="excel-save">등록</button>
		<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
	</div>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/handsontable/js/handsontable.full.min.js') }}"></script>
	<script>
		const handson = new Handsontable(document.getElementById('handsontable'), {
			colHeaders: ['아이디', '의사면허번호', '직책', '근무지'],
			columns: [
				{ data: 'uid' },
				{ data: 'license' },
				{ data: 'position' },
				{ data: 'company' }
			],
			data: [{ uid: '', license: '', position: '', company: '' }],
			colWidths: [180, 180, 180, 220],
			minSpareRows: 1,
			rowHeaders: true,
			contextMenu: ['row_above', 'row_below', 'remove_row', 'undo', 'redo'],
			stretchH: 'all',
			height: 360,
			licenseKey: 'non-commercial-and-evaluation'
		});

		$('#excel-save').on('click', function () {
			const rows = [];
			$.each(handson.getSourceData(), function (_, row) {
				const item = {
					uid: $.trim(row.uid || ''),
					license: $.trim(row.license || ''),
					position: $.trim(row.position || ''),
					company: $.trim(row.company || '')
				};
				if (item.uid == '' && item.license == '' && item.position == '' && item.company == '') {
					return;
				}
				if (!rows.length && item.uid == '아이디') {
					return;
				}
				rows.push(item);
			});

			if (!rows.length) {
				alert('등록할 내용을 입력해주세요.');
				return;
			}

			callAjax('{{ route('officer.data') }}', {
				case: 'member-excel',
				group_sid: '{{ $group->sid }}',
				rows: JSON.stringify(rows)
			});
		});
	</script>
@endsection
