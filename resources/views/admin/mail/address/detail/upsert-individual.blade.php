@extends('admin.layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">{{ empty(optional($addressDetail)->sid) ? '직접입력' : '명단 수정' }}</h3>
    </div>

    <form id="individual-frm" method="post" action="{{ route('mail.address.data') }}" data-ma_sid="{{ request()->ma_sid }}" data-sid="{{ optional($addressDetail)->sid ?? 0 }}" data-case="individual-{{ empty(optional($addressDetail)->sid) ? 'create' : 'update' }}">
        <div class="write-wrap">
            <ul>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> 이름</div>
                    <div class="form-con">
                        <input type="text" name="name" id="name" value="{{ $addressDetail->name ?? '' }}" class="form-item">
                    </div>
                </li>

                <li>
                    <div class="form-tit"><strong class="required">*</strong> 이메일</div>
                    <div class="form-con">
                        <input type="text" name="email" id="email" value="{{ $addressDetail->email ?? '' }}" class="form-item">
                    </div>
                </li>

                <li>
                    <div class="form-tit">휴대폰</div>
                    <div class="form-con">
                        <input type="text" name="mobile" id="mobile" value="{{ $addressDetail->mobile ?? '' }}" class="form-item" phoneHyphen>
                    </div>
                </li>
            </ul>
        </div>

        <div class="btn-wrap text-center">
            <button type="submit" class="btn btn-type1 color-type3" id="submit">{{ empty(optional($addressDetail)->sid) ? '등록' : '수정' }}</button>
            <a href="javascript:window.close();" class="btn btn-type1 color-type6">닫기</a>
        </div>
    </form>
@endsection

@section('addScript')
    <script>
        const form = '#individual-frm';
        const dataUrl = $(form).attr('action');

        $(document).on('submit', form, function () {
            const name = $('input[name=name]');
            const email = $('input[name=email]');

            if (isEmpty(name.val())) {
                alert('이름을 입력 해주세요.');
                name.focus();
                return false;
            }

            if (isEmpty(email.val())) {
                alert('이메일을 입력 해주세요.');
                email.focus();
                return false;
            }

            if (!emailCheck(email.val())) {
                alert('올바른 이메일 형식이 아닙니다.');
                email.focus();
                return false;
            }

            let ajaxData = formSerialize(form);
            ajaxData.ma_sid = $(form).data('ma_sid');

            callAjax(dataUrl, ajaxData);
        });
    </script>
@endsection
