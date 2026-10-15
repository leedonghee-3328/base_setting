@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="table-wrap">
				<table class="cst-table">
					<colgroup>
						<col style="width: 26%;">
						<col style="width: 37%;">
						<col style="width: 37%;">
					</colgroup>
					<thead>
						<tr class="active">
							<th scope="col">구분</th>
							<th scope="col">이름</th>
							<th scope="col">소속</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th rowspan="12">간행위원회</th>
							<td>서재현</td>
							<td>가톨릭대</td>
						</tr>
						<tr>
							<td>이민영</td>
							<td>단국의대</td>
						</tr>
						<tr>
							<td>서영준</td>
							<td>연세의대</td>
						</tr>
						<tr>
							<td>김성균</td>
							<td>한림의대</td>
						</tr>
						<tr>
							<td>이호윤</td>
							<td>이화의대</td>
						</tr>
						<tr>
							<td>송찬일</td>
							<td>연세의대</td>
						</tr>
						<tr>
							<td>김소영</td>
							<td>차의대</td>
						</tr>
						<tr>
							<td>박정미</td>
							<td>울산의대</td>
						</tr>
						<tr>
							<td>이상연</td>
							<td>서울의대</td>
						</tr>
						<tr>
							<td>한우재</td>
							<td>한림대</td>
						</tr>
						<tr>
							<td>이경면</td>
							<td>KAIST</td>
						</tr>
						<tr>
							<td>우지환</td>
							<td>울산대</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</article>
@endsection
