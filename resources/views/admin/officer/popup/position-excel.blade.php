@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link type="text/css" rel="stylesheet" href="{{ asset('plugins/handsontable/css/handsontable.full.min.css') }}"/>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">직책 등록</h3>
	</div>

	<div id="handsontable" style="margin-top: 12px;"></div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="position-excel-save">등록</button>
		<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
	</div>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/handsontable/js/handsontable.full.min.js') }}"></script>
	<script>
		const useLevel = {{ $group->kind == 'E' ? 'true' : 'false' }};
		const handson = new Handsontable(document.getElementById('handsontable'), {
			colHeaders: useLevel ? ['직책', '레벨'] : ['직책'],
			columns: useLevel ? [{ data: 'name' }, { data: 'level' }] : [{ data: 'name' }],
			data: useLevel ? [{ name: '', level: '' }] : [{ name: '' }],
			colWidths: useLevel ? [320, 160] : [480],
			minSpareRows: 1,
			rowHeaders: true,
			contextMenu: ['row_above', 'row_below', 'remove_row', 'undo', 'redo'],
			stretchH: 'all',
			height: 320,
			licenseKey: 'non-commercial-and-evaluation'
		});

		$('#position-excel-save').on('click', function () {
			const rows = [];
			$.each(handson.getSourceData(), function (_, row) {
				const item = {
					name: $.trim(row.name || ''),
					level: useLevel ? $.trim(row.level == null ? '' : String(row.level)) : '3'
				};
				if (item.name == '' && (!useLevel || item.level == '')) {
					return;
				}
				if (!rows.length && item.name == '직책') {
					return;
				}
				rows.push(item);
			});

			if (!rows.length) {
				alert('등록할 직책을 입력해주세요.');
				return;
			}

			callAjax('{{ route('officer.data') }}', {
				case: 'position-excel',
				group_sid: '{{ $group->sid }}',
				rows: JSON.stringify(rows)
			});
		});
	</script>
@endsection
