@php
    $main_name = $menu['main'][$main_key]['name'] ?? '';
    if(!empty($sub_key)){
        $sub_name = $menu['sub'][$main_key][$sub_key]['name'] ?? '';
    }
@endphp

<article class="sub-visual js-sub-visual">
    <div class="sub-visual-img"></div>
    <div class="sub-visual-con inner-layer">
        <div class="sub-visual-text">
            <h2 class="sub-visual-tit">{{ $main_name }}</h2>
            <ul class="breadcrumb">
                <li>{{ $main_name }}</li>
                <li>{{ $sub_name }}</li>
            </ul>
        </div>
    </div>
</article>

<article class="sub-menu-wrap">
    <div class="sub-menu inner-layer cf">
        <ul class="sub-menu-list js-sub-menu-list cf">
            <li class="sub-menu-depth01">
                <a href="javascript:;" class="btn-sub-menu js-btn-sub-menu">{{ $main_name }}</a>
                <ul>
                    @foreach($menu['main'] ?? [] as $key => $val)
                        @if($val['continue']) @continue @endif
                        <li class="{{ ($main_key ?? '') == $key ? 'on':'' }}"><a href="{{ empty($val['url']) ? route($val['route'], $val['param']) : $val['url'] }}" >{{ $val['name'] }}</a></li>
                    @endforeach
                </ul>
            </li>

            @if(!empty($menu['sub'][$main_key][$sub_key]))
                <li class="sub-menu-depth02">
                    <a href="javascript:;" class="btn-sub-menu js-btn-sub-menu">{{ $sub_name }}</a>
                    <ul>
                        @foreach($menu['sub'][$main_key] ?? [] as $sKey => $sVal)
                            @if($sVal['continue']) @continue @endif
                            <li class="{{ ($sub_key ?? '') == $sKey ? 'on':'' }}"><a href="{{ empty($sVal['url']) ? route($sVal['route'], $sVal['param']) : $sVal['url'] }}" {{ $sVal['blank'] === true ? "target=_blank" : '' }} >{{ $sVal['name'] }}</a></li>
                        @endforeach
                    </ul>
                </li>
            @endif
        </ul>
    </div>
</article>