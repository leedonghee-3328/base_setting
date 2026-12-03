@extends('admin.layouts.popup-layout')

@section('addStyle')
    <link type="text/css" rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}" />
@endsection

@section('contents')
    <div class="write-wrap mb-30">
        <ul>
            <li class="write-wrap-tit">
                <div class="form-group form-group-text n3">
                    <div class="text-wrap">
                        이름: {{ $user->name_kr ?? '' }}
                    </div>

                    <span class="text">|</span>

                    <div class="text-wrap">
                        ID: {{ $user->uid ?? '' }}
                    </div>

                    <span class="text">|</span>

                    <div class="text-wrap">
                        면허번호: {{ $user->license_number ?? '' }}
                    </div>

                    <span class="text">|</span>

                    <div class="text-wrap">
                        근무처: {{ $user->company_kr ?? '' }}
                    </div>
                </div>
            </li>
        </ul>
    </div>

    <div class="table-wrap" style="margin-bottom: 20px;">
        <table class="cst-table">
            <caption class="hide">테이블</caption>
            <colgroup>
                <col style="width: 25%;">
                <col>
            </colgroup>
            <tbody>
            <tr>
                <th scope="row">회원 가입일</th>
                <td class="text-left">{{ $user->created_at ?? '' }}</td>
            </tr>
            <tr>
                <th scope="row">최종 회원정보 수정일</th>
                <td class="text-left">{!! formatDateTimeBreak($user->updated_at) !!}</td>
            </tr>

            </tbody>
        </table>
    </div>

    <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($user->sid) ? $user->sid : '' }}" data-case="user-update">
        <input type="hidden" name="gubun" value="{{ $user->gubun ?? '' }}" readonly>

        <fieldset>
            <legend class="hide">회원가입</legend>

            @include('auth.join.form.member-form', ['formCase' => 'user-update', 'wrapForm' => false])

            <div class="sub-tit-wrap">
                <h3 class="sub-tit">관리자 정보 입력</h3>
            </div>
            <ul class="write-wrap">
                <li>
                    <div class="form-tit">
                        승인여부
                    </div>
                    <div class="form-con">
                        <select class="form-item select-confirm" name="confirm">
                            @foreach($userConfig['confirm'] as $key => $val)
                                <option value="{{ $key }}" {{ ($user->confirm ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                            @endforeach
                        </select>
                    </div>
                </li>
                <li>
                    <div class="form-tit">
                        회원등급
                    </div>
                    <div class="form-con">
                        <select class="form-item select-level" name="level">
                            @foreach($userConfig['level'] as $key => $val)
                                <option value="{{ $key }}" {{ ($user->level ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                            @endforeach
                        </select>
                    </div>
                </li>
                <li>
                    <div class="form-tit">
                        관리자 메모
                    </div>
                    <div class="form-con">
                        <textarea name="memo" id="memo" cols="30" rows="10" style="border: 1px solid #cbd3d9; resize: none; padding: 10px;">{{ $user->memo ?? '' }}</textarea>
                    </div>
                </li>
            </ul>

            <div class="btn-wrap text-center">
                <a href="javascript:window.close();" class="btn btn-type1 color-type3">취소</a>
                <button type="button" class="btn btn-type1 color-type6 btn-submit-member">수정</button>
            </div>

        </fieldset>
    </form>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('auth.data') }}';

        const boardSubmit = () => {
            callMultiAjax('{{ route('member.data') }}', newFormData(form));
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
