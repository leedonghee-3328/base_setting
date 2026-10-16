<footer id="footer">
    <button type="button" class="btn-top js-btn-top">
        <img src="{{ asset('assets_admin/image/common/ic_top.png') }}" alt="">
        TOP
    </button>

    <div class="footer-wrap inner-layer">
        <div class="footer-con">
            <span class="footer-logo">Secretariat of {{ config('app.name') }}</span>

            {{ config('site.app.info.address') }}

            <ul>
                <li><strong>E-Mail</strong>. <a href="mailto:{{ config('site.app.info.email') }}" target="_blank">{{ config('site.app.info.email') }}</a></li>
                <li><strong>TEL</strong>. <a href="tel:{{ config('site.app.info.tel') }}" target="_blank">{{ config('site.app.info.tel') }}</a></li>
                <li><strong>FAX</strong>. {{ config('site.app.info.fax') }}</li>
            </ul>
        </div>
    </div>

    <p class="copy">Copyright © {{ config('app.name') }}. All Rights Reserved.</p>
</footer>
