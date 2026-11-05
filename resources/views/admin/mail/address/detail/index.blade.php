@extends('admin.layouts.admin-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="sub-tit-wrap mb-10">
        <h3 class="sub-tit">[ {{ $address->title }} ] 주소록 명단</h3>
    </div>

    <div class="sub-contents">
        <form id="searchF" name="searchF" action="{{ route('mail.address.detail', ['ma_sid' => $address->sid]) }}" class="sch-form-wrap">
            <fieldset>
                <legend class="hide">검색</legend>
                <div class="table-wrap">
                    <table class="cst-table">
                        <colgroup>
                            <col style="width: 20%;">
                            <col>
                        </colgroup>

                        <tbody>
                        <tr>
                            <th scope="row">상세검색</th>
                            <td class="text-left">
                                <div style="display: flex">
                                    <select name="field" class="form-item" style="width: 15%; margin-right: 10px;">
                                        <option value="name" {{ (request()->field ?? 'name') == 'name' ? 'selected' : '' }}>이름</option>
                                        <option value="email" {{ (request()->field ?? '') == 'email' ? 'selected' : '' }}>이메일</option>
                                        <option value="mobile" {{ (request()->field ?? '') == 'mobile' ? 'selected' : '' }}>휴대폰 번호</option>
                                    </select>

                                    <input type="text" name="keyword" value="{{ request()->keyword ?? '' }}" class="form-item">
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="btn-wrap text-center">
                    <button type="submit" class="btn btn-type1 color-type17">검색</button>
                    <a href="{{ route('mail.address.detail', ['ma_sid' => $address->sid]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
                </div>
            </fieldset>
        </form>

        <div class="list-contop text-right cf">
            <a href="{{ route('mail.address') }}" class="btn btn-small btn-type1 color-type18">목록으로</a>
            <a href="{{ route('mail.address.detail.upsert', ['ma_sid' => $address->sid, 'type' => 'collective']) }}" class="btn btn-small btn-type1 color-type10 call-popup" data-name="address-excel" data-width="1100" data-height="700">엑셀 업로드</a>
            <a href="{{ route('mail.address.detail.upsert', ['ma_sid' => $address->sid, 'type' => 'individual']) }}" class="btn btn-small btn-type1 color-type8 call-popup" data-name="address-individual" data-width="720" data-height="480">직접입력</a>
            <a href="{{ route('mail.address.detail.upsert', ['ma_sid' => $address->sid, 'type' => 'search']) }}" class="btn btn-small btn-type1 color-type20 call-popup" data-name="address-search" data-width="860" data-height="640">검색해서 입력</a>
        </div>

        <div class="table-wrap" style="margin-top: 10px;">
            <table class="cst-table list-table">
                <caption class="hide">목록</caption>

                <colgroup>
                    <col style="width:8%;">
                    <col style="width:16%;">
                    <col>
                    <col style="width:18%;">
                    <col style="width:12%;">
                </colgroup>

                <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">이름</th>
                    <th scope="col">이메일</th>
                    <th scope="col">휴대폰번호</th>
                    <th scope="col">관리</th>
                </tr>
                </thead>

                <tbody>
                @forelse($list as $row)
                    <tr data-sid="{{ $row->sid }}">
                        <td>{{ $row->seq }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->mobile }}</td>
                        <td>
                            <a href="{{ route('mail.address.detail.upsert', ['ma_sid' => $address->sid, 'type' => 'individual', 'sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="address-individual" data-width="720" data-height="480">
                                <img src="/assets_admin/image/ic_modify.png" alt="수정">
                            </a>

                            <a href="javascript:void(0);" class="btn-admin btn-del">
                                <img src="/assets_admin/image/ic_del.png" alt="삭제">
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">등록된 명단이 없습니다.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $list->links('pagination::custom') }}
    </div>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('mail.address.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.btn-del', function() {
            const ajaxData = {
                'sid': getPK(this),
                'case': 'addressDetail-delete',
            };

            if (confirm('삭제 하시겠습니까?')) {
                callAjax(dataUrl, ajaxData);
            }
        });
    </script>
@endsection
