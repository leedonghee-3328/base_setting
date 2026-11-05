@if(!empty($main_key))
    @php
        $subName = $sub_title ?? '';
        if ($subName == '' && !empty($sub_key)) {
            $subName = $menu['sub'][$main_key][$sub_key]['name'] ?? '';
        }
    @endphp
    <div class="sub-tit-wrap">
        <h2 class="sub-tit">{{ $menu['main'][$main_key]['name'] }}{{ $subName == '' ? '' : ' - '.$subName }}</h2>
    </div>
@endif
