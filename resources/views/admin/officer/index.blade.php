@extends('admin.layouts.admin-layout')

@section('addStyle')
	<style>
		.js-sort tbody td { cursor: move; }
		.js-sort tbody td a,
		.js-sort tbody td button,
		.js-sort tbody td label,
		.js-sort tbody td input { cursor: pointer; }
		.js-sort tr.ui-sortable-helper { display: table; background: #fff; }
		.js-sort .ui-sortable-placeholder { visibility: visible !important; background: #f3f0ff; }
		.officer-radio { display: inline-block; margin-right: 8px; }
	</style>
@endsection

@section('contents')
	<div class="sub-contents">
		@include('admin.layouts.include.sub-tit')

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				<li class="{{ $case != 'committee' ? 'on' : '' }}">
					<a href="{{ route('officer') }}">임원진</a>
				</li>
				<li class="{{ $case == 'committee' ? 'on' : '' }}">
					<a href="{{ route('officer', ['case' => 'committee']) }}">위원회</a>
				</li>
			</ul>
		</div>

		<div class="list-contop text-right cf">
			<a href="{{ route('officer.upsert', ['case' => $case]) }}" class="btn btn-small btn-type1 color-type20 call-popup" data-width="640" data-height="420" data-name="officer-upsert">등록</a>
		</div>

		<div class="table-wrap" style="margin-top: 10px;">
			<table class="cst-table list-table js-sort">
				<caption class="hide">{{ $officerConfig['kind'][$kind] }} 목록</caption>
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">명칭</th>
						<th scope="col">위원수</th>
						<th scope="col">명단관리</th>
						<th scope="col">직책</th>
						<th scope="col">공개 상태</th>
						@if($case == 'committee')
							<th scope="col">위원회 공간</th>
						@endif
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@forelse($groups as $row)
						<tr data-sid="{{ $row->sid }}">
							<td>{{ $loop->iteration }}</td>
							<td>{{ $row->name }}</td>
							<td>{{ number_format($row->members_count) }}</td>
							<td>
								<a href="{{ route('officer.member', ['sid' => $row->sid]) }}" class="btn btn-small color-type2">명단관리</a>
							</td>
							<td>
								<a href="{{ route('officer.position', ['sid' => $row->sid]) }}" class="btn btn-small color-type2 call-popup" data-name="officer-position" data-width="980" data-height="760">직책관리</a>
							</td>
							<td>
								<label class="officer-radio"><input type="radio" class="js-open" name="open_{{ $row->sid }}" data-sid="{{ $row->sid }}" value="Y" {{ $row->open_yn == 'Y' ? 'checked' : '' }}> 공개</label>
								<label class="officer-radio"><input type="radio" class="js-open" name="open_{{ $row->sid }}" data-sid="{{ $row->sid }}" value="N" {{ $row->open_yn != 'Y' ? 'checked' : '' }}> 비공개</label>
							</td>
							@if($case == 'committee')
								<td>
									<label class="officer-radio"><input type="radio" class="js-space" name="space_{{ $row->sid }}" data-sid="{{ $row->sid }}" value="Y" {{ $row->space_yn == 'Y' ? 'checked' : '' }}> 사용</label>
									<label class="officer-radio"><input type="radio" class="js-space" name="space_{{ $row->sid }}" data-sid="{{ $row->sid }}" value="N" {{ $row->space_yn != 'Y' ? 'checked' : '' }}> 미사용</label>
								</td>
							@endif
							<td>
								<a href="{{ route('officer.upsert', ['case' => $case, 'sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="officer-upsert" data-width="640" data-height="420">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</a>
								<a href="javascript:void(0);" class="btn-admin js-group-del" data-sid="{{ $row->sid }}">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@empty
						<tr class="js-empty">
							<td colspan="{{ $case == 'committee' ? 8 : 7 }}">{{ $case == 'committee' ? '등록된 위원회가 없습니다.' : '등록된 임원진이 없습니다.' }}</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('officer.data') }}';
		const officerCase = '{{ $case }}';

		$(function () {
			$('.js-sort tbody').sortable({
				items: '> tr[data-sid]',
				axis: 'y',
				tolerance: 'pointer',
				forcePlaceholderSize: true,
				cursor: 'move',
				cancel: 'input, a, button, label, select',
				helper: function (e, tr) {
					const $originals = tr.children();
					tr.children().each(function (index) {
						$(this).width($originals.eq(index).width());
					});
					return tr;
				},
				start: function (e, ui) {
					ui.placeholder.height(ui.item.outerHeight());
				},
				update: function () {
					const sids = [];
					$(this).children('tr[data-sid]').each(function () {
						sids.push($(this).attr('data-sid'));
					});
					callAjax(dataUrl, { case: 'group-sort', kind: officerCase, sids: sids.join(',') });
				}
			});
		});

		$(document).on('change', '.js-open', function () {
			callAjax(dataUrl, { case: 'group-open', sid: $(this).data('sid'), value: $(this).val() });
		});

		$(document).on('change', '.js-space', function () {
			callAjax(dataUrl, { case: 'group-space', sid: $(this).data('sid'), value: $(this).val() });
		});

		$(document).on('click', '.js-group-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, { case: 'group-delete', sid: $(this).data('sid') });
		});
	</script>
@endsection
