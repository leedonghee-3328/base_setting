@extends('admin.layouts.popup-layout')

@section('addStyle')
    <link type="text/css" rel="stylesheet" href="{{ asset('plugins/handsontable/css/handsontable.full.min.css') }}"/>
    <style>
        .handson-headers {
            font-size: 1.2rem;
            color: #ea3737;
        }
    </style>
@endsection

@section('contents')
    <div id="upload-panel">
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">엑셀 업로드</h3>
    </div>

    <div style="font-weight: bold; padding-bottom: 15px;">
        <p style="font-size: 1.5rem; padding: 3px;">* 아래 형식에 맞게 엑셀내용을 복사하여 붙여넣기 해주시기 바랍니다. (아래 한칸은 예시입니다.)</p>
        <p style="font-size: 1.5rem; padding: 3px;">* 빨간색으로 표기된 부분은 필수 값이니 꼭 입력해 주세요.</p>
    </div>

    <form id="collective-frm" method="post" action="{{ route('mail.address.data') }}" data-ma_sid="{{ request()->ma_sid }}" data-case="collective-create">
        <div style="width:100%;" >
            <div id="handsontable" class="hot handsontable htRowHeaders htColumnHeaders" ></div>
        </div>

        <div class="btn-wrap text-center">
            <button type="submit" class="btn btn-type1 color-type3" id="submit">등록</button>
            <a href="javascript:window.close();" class="btn btn-type1 color-type6">닫기</a>
        </div>
    </form>
    </div>

    <div id="fail-panel" style="display: none;">
        <div class="sub-tit-wrap">
            <h3 class="sub-tit">등록 실패 목록</h3>
        </div>
        <p id="fail-summary" style="font-size: 1.5rem; font-weight: 700; padding-bottom: 12px;"></p>
        <div class="table-wrap">
            <table class="cst-table list-table">
                <thead>
                    <tr>
                        <th scope="col">이름</th>
                        <th scope="col">이메일</th>
                        <th scope="col">휴대폰번호</th>
                        <th scope="col">등록실패이유</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <form id="fail-excel" method="post" action="{{ route('mail.address.fail-excel') }}" class="btn-wrap text-center">
            @csrf
            <input type="hidden" name="rows" id="fail-rows">
            <button type="button" class="btn btn-type1 color-type3 js-fail-excel">엑셀 다운로드</button>
            <a href="javascript:window.close();" class="btn btn-type1 color-type6">닫기</a>
        </form>
    </div>
@endsection

@section('addScript')
    <script src="{{ asset('plugins/handsontable/js/handsontable.full.min.js') }}"></script>
    <script>
        const form = '#collective-frm';
        const dataUrl = $(form).attr('action');
        const rowHeader = "✚";
        const delimiter = '|::|';
        const hadsonHeaers = [
            '<b class="handson-headers">이름</b>',
            '<b class="handson-headers">이메일</b>',
            '휴대폰',
        ];

        const handson = new Handsontable(document.getElementById('handsontable'), {
            colHeaders: hadsonHeaers,
            colWidths: [250, 450, 250],
            data: [{
                name: '',
                name1: '',
                name2: '',
            }],
            licenseKey: 'non-commercial-and-evaluation',
            rowHeaders: "✚",
            contextMenu: true,
        });

        const exportPlugin = handson.getPlugin('exportFile');

        $(document).on('submit', form, function(e) {
            e.preventDefault();

            if (!confirm('정말 등록하시겠습니까?')) {
                return false;
            }

            const resText = exportPlugin.exportAsString('csv', {
                exportHiddenRows: true,     // default false, exports the hidden rows
                exportHiddenColumns: true,  // default false, exports the hidden columns
                columnHeaders: false,        // default false, exports the column headers
                rowHeaders: true,           // default false, exports the row headers
                columnDelimiter: delimiter,       // default ',', the data delimiter
            });

            let obj = resText.split(rowHeader);
            obj.shift();

            let formData = [];
            let submitCheck = true;

            $.each(obj, function (key, data) {
                let excelData = data.split(delimiter);
                excelData.shift();

                excelData = {
                    name: excelData[0],
                    email: excelData[1],
                    mobile: excelData[2],
                }

                if(isEmpty(excelData.name)) {
                    submitCheck = false;
                    alert('이름을 입력해주세요.');
                    return false;
                }

                if(isEmpty(excelData.email)) {
                    submitCheck = false;
                    alert('이메일을 입력해주세요.');
                    return false;
                }

                formData.push(excelData)
            });

            if(submitCheck) {
                let ajaxData = newFormData(form);
                ajaxData.append('ma_sid', $(form).data('ma_sid'));
                ajaxData.append('data', JSON.stringify(formData));

                callbackMultiAjax(dataUrl, ajaxData, function (data, error) {
                    if (!data) {
                        ajaxErrorData(error);
                        return;
                    }

                    if (data.failList && data.failList.length) {
                        alert(data.alert && data.alert.msg ? data.alert.msg : '');
                        showFailList(data);
                        return;
                    }

                    ajaxSuccessData(data);
                });
            }
        });

        const showFailList = (data) => {
            const saved = parseInt(data.savedCount, 10) || 0;
            const $tbody = $('#fail-panel tbody').empty();

            $.each(data.failList, function (_, row) {
                $tbody.append(
                    $('<tr>')
                        .append($('<td>').text(row.name || ''))
                        .append($('<td>').text(row.email || ''))
                        .append($('<td>').text(row.mobile || ''))
                        .append($('<td>').text(row.reason || ''))
                );
            });

            $('#fail-summary').text('성공: ' + saved + '건 / 실패: ' + data.failList.length + '건');
            $('#fail-rows').val(JSON.stringify(data.failList));
            $('#upload-panel').hide();
            $('#fail-panel').show();

            if (saved > 0 && window.opener) {
                window.opener.location.reload();
            }
        };

        $(document).on('click', '.js-fail-excel', function () {
            document.getElementById('fail-excel').submit();
        });
    </script>
@endsection
