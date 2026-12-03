@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    @include('layouts.include.sub-menu-wrap')

    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <ul class="write-wrap">
                <li>
                    <div class="form-tit">회원 가입일</div>
                    <div class="form-con">{{ $user->created_at ?? '' }}</div>
                </li>
                <li>
                    <div class="form-tit">최종 회원정보 수정일</div>
                    <div class="form-con">{!! formatDateTimeBreak($user->updated_at) !!}</div>
                </li>
                <li>
                    <div class="form-tit">회원등급</div>
                    <div class="form-con">{{ $userConfig['level'][$user->level ?? ''] ?? '' }}</div>
                </li>
            </ul>
            <div class="btn-wrap text-right mt-30">
                <a href="{{ route('mypage.fee') }}" class="btn btn-type1 color-type6">회비납부</a>
                <a href="{{ route('mypage.withdraw') }}" class="btn btn-type1 color-type7">회원탈퇴</a>
            </div>

            @include('auth.join.form.member-form', ['formCase' => 'user-modify'])
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('auth.data') }}';

        const boardSubmit = () => {
            callMultiAjax(dataUrl, newFormData(form));
        }

        function openDaumPostcode(kind) {
            const space = (kind == 'company') ? 'company_' : 'home_';
            new daum.Postcode({
                oncomplete: function (data) {
                    $(':text[name=\'' + space + 'zipcode\']').val(data.zonecode);
                    $(':text[name=\'' + space + 'address\']').val(data.address).focus();
                }
            }).open();
        }
    </script>

    @stack('member-form-script')
@endsection