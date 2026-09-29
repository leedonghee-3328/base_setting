<article class="sponsor-wrap">
    <div class="sponsor-rolling-wrap js-sponsor-rolling inner-layer">
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_foster.png" alt="Foster"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_astra.png" alt="Astrazeneca"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_cinqair.png" alt="CINQAIR"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_monte.png" alt="몬테리진"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_novartis.png" alt="NOVARTIS"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_relvar.png" alt="RELVAR"></a>

        <!-- repeat -->
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_foster.png" alt="Foster"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_astra.png" alt="Astrazeneca"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_cinqair.png" alt="CINQAIR"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_monte.png" alt="몬테리진"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_novartis.png" alt="NOVARTIS"></a>
        <a href="#n" target="_blank"><img src="/assets/image/main/img_sponsor_relvar.png" alt="RELVAR"></a>
    </div>
</article>
<footer id="footer">
    <button type="button" class="btn-top js-btn-top">
        <img src="/assets/image/common/ic_top.png" alt="">
        <span>TOP</span>
    </button>
    <div class="footer-wrap inner-layer">
        <ul class="footer-menu">
            <li><a href="#n">학회 정관</a></li>
            <li><a href="#n">개인정보 취급방침</a></li>
            <li><a href="#n">이메일 무단 수집거부</a></li>
        </ul>
        <div class="footer-con">
            <ul>
                <li>
                    <strong>상호 : </strong> {{ config('app.name') }}
                </li>
                <li>
                    <strong>대표자 : </strong> {{ config('site.app.info.ceo') }}
                </li>
                <li>
                    <strong>사업자등록번호 : </strong> {{ config('site.app.info.business_number') }}
                </li>
                <li class="wide">
                    <p class="addr">{{ config('site.app.info.address') }}</p>
                </li>
                <li>
                    <strong>전화 : </strong> <a href="tel:{{ config('site.app.info.tel') }}" target="_blank">{{ config('site.app.info.tel') }}</a>
                </li>
                <li>
                    <strong>팩스 : </strong> {{ config('site.app.info.fax') }}
                </li>
                <li class="wide">
                    <strong>E-mail : </strong> <a href="mailto:{{ config('site.app.info.email') }}" target="_blank">{{ config('site.app.info.email') }}</a>
                </li>
            </ul>
        </div>
    </div>

    <p class="copy text-center">
        Copyright {{ config('site.app.info.copyright') ?: config('app.name') }}. All Rights Reserved.
    </p>
</footer>
</div>
</body>
</html>
