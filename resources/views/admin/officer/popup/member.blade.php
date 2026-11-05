@extends('admin.layouts.popup-layout')

@section('addStyle')
	<style>
		.officer-note { color: #c62828; font-weight: 700; margin-top: 28px; }
		.officer-result { margin-top: 28px; }
	</style>
@endsection

@section('contents')
	@php $editing = !empty($member); @endphp

	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $editing ? '명단 수정' : '명단 개별등록' }}</h3>
	</div>

	<form method="get" action="{{ $editing ? route('officer.member.edit', ['sid' => $group->sid, 'member' => $member->sid]) : route('officer.member.create', ['sid' => $group->sid]) }}" class="sch-form-wrap">
		<fieldset>
			<div class="write-wrap">
				<ul>
					<li>
						<div class="form-tit">성명</div>
						<div class="form-con">
							<input type="text" name="name" id="member-name" value="{{ request()->name }}" class="form-item" style="width: 240px;">
							<button type="submit" class="btn btn-small color-type2">검색</button>
						</div>
					</li>
				</ul>
			</div>
		</fieldset>
	</form>

	@if($searched && $users->isEmpty())
		<p class="officer-note">일치하는 검색 결과가 없습니다.</p>
	@endif

	@php
		$showCurrent = $editing && !$searched;
	@endphp

	@if($showCurrent || $users->isNotEmpty())
		<div class="table-wrap officer-result">
			<table class="cst-table list-table">
				<caption class="hide">{{ $editing ? '명단 수정' : '회원 검색 결과' }}</caption>
				<thead>
					<tr>
						<th scope="col">아이디</th>
						<th scope="col">의사면허번호</th>
						<th scope="col">성명</th>
						<th scope="col">소속</th>
						<th scope="col">직책</th>
						<th scope="col">{{ $editing ? '수정' : '등록' }}</th>
					</tr>
				</thead>
				<tbody>
					@if($showCurrent)
						<tr>
							<td>{{ $member->uid }}</td>
							<td>{{ $member->license_number }}</td>
							<td>{{ $member->name_kr }}</td>
							<td>
								<input type="text" class="form-item js-company" value="{{ $member->company }}">
							</td>
							<td>
								<select class="form-item js-position">
									<option value="">선택</option>
									@foreach($positions as $position)
										<option value="{{ $position->name }}" {{ $member->position == $position->name ? 'selected' : '' }}>{{ $position->name }}</option>
									@endforeach
								</select>
							</td>
							<td>
								<button type="button" class="btn btn-small color-type2 js-member-edit" data-sid="{{ $member->sid }}" data-user="{{ $member->user_sid }}">수정</button>
							</td>
						</tr>
					@endif
					@foreach($users as $user)
						<tr>
							<td>{{ $user->uid }}</td>
							<td>{{ $user->license_number }}</td>
							<td>{{ $user->name_kr }}</td>
							<td>
								<input type="text" class="form-item js-company" value="{{ $editing ? $member->company : $user->company_name }}">
							</td>
							<td>
								<select class="form-item js-position">
									<option value="">선택</option>
									@foreach($positions as $position)
										<option value="{{ $position->name }}" {{ ($editing ? $member->position == $position->name : $loop->first) ? 'selected' : '' }}>{{ $position->name }}</option>
									@endforeach
								</select>
							</td>
							<td>
								@if($editing)
									@if(!in_array($user->sid, $registered))
										<button type="button" class="btn btn-small color-type2 js-member-edit" data-sid="{{ $member->sid }}" data-user="{{ $user->sid }}">수정</button>
									@endif
								@elseif(!in_array($user->sid, $registered))
									<button type="button" class="btn btn-small color-type2 js-member-add" data-user="{{ $user->sid }}">등록</button>
								@endif
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	@endif
@endsection

@section('addScript')
	<script>
		$('#member-name').on('keydown', function (e) {
			if (e.key == 'Enter') {
				$(this).closest('form').trigger('submit');
			}
		});

		$(document).on('click', '.js-member-add', function () {
			const $btn = $(this);
			const $tr = $btn.closest('tr');
			callbackAjax('{{ route('officer.data') }}', {
				case: 'member-save',
				group_sid: '{{ $group->sid }}',
				user_sid: $btn.data('user'),
				company: $.trim($tr.find('.js-company').val()),
				position: $tr.find('.js-position').val()
			}, function (data) {
				if (!data) {
					return;
				}
				ajaxSuccessData(data);
				if (!data.alert) {
					$btn.remove();
				}
			});
		});

		$(document).on('click', '.js-member-edit', function () {
			const $tr = $(this).closest('tr');
			callAjax('{{ route('officer.data') }}', {
				case: 'member-update',
				group_sid: '{{ $group->sid }}',
				sid: $(this).data('sid'),
				user_sid: $(this).data('user') || '',
				company: $.trim($tr.find('.js-company').val()),
				position: $tr.find('.js-position').val()
			});
		});
	</script>
@endsection
