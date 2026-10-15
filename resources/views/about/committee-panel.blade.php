<div class="sub-tab-con js-tab-con" style="{{ !empty($open) ? 'display: block;' : 'display: none;' }}">
	<div class="sub-tit-wrap">
		<h4 class="sub-contit">{{ $title }}</h4>
	</div>
	<div class="table-wrap">
		<table class="cst-table">
			<caption class="hide">{{ $title }}</caption>
			<colgroup>
				<col style="width: 26%;">
				<col style="width: 37%;">
				<col style="width: 37%;">
			</colgroup>
			<thead>
				<tr>
					<th scope="col">직책</th>
					<th scope="col">이름</th>
					<th scope="col">소속</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<th class="bg-gray">{{ !empty($chair) ? '위원장' : '직책' }}</th>
					<td>이름</td>
					<td>소속</td>
				</tr>
				<tr>
					<th class="bg-gray">직책</th>
					<td>이름</td>
					<td>소속</td>
				</tr>
				<tr>
					<th class="bg-gray">직책</th>
					<td>이름</td>
					<td>소속</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
