@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

<article class="sub-contents">
    <div class="sub-conbox inner-layer">
        <div class="sub-tab-wrap js-tab-wrap">
            <button type="button" class="btn btn-tab-menu js-btn-tab-menu">학회</button>
            <ul class="sub-tab-menu js-tab-menu">
                <li class="on"><a href="#n">학회</a></li>
                <li><a href="#n">대학병원 및 의료원</a></li>
                <li><a href="#n">국책과제연구관련기관</a></li>
                <li><a href="#n">해외 사이트</a></li>
                <li><a href="#n">연구 관련 사이트</a></li>
                <li><a href="#n">청각학 논문자료 사이트</a></li>
            </ul>
        </div>

        <!-- 학회 -->
        <div class="sub-tab-con js-tab-con" style="display: block;">
            <ul class="related-site-list">
                <li><a href="http://www.kams.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_01.png') }}" alt="대한의학회"></a></li>
                <li><a href="http://www.otologicsociety.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_02.png') }}" alt="대한이과학회"></a></li>
                <li><a href="http://www.korlp.org" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_03.png') }}" alt="대한이비인후과의사회"></a></li>
                <li><a href="http://www.korl.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_04.png') }}" alt="대한이비인후과학회"></a></li>
                <li><a href="http://www.kasa1986.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_05.png') }}" alt="한국언어청각임상학회"></a></li>
                <li><a href="http://www.audiologykorea.kr/mall/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate01_06.png') }}" alt="한국청각언어재활학회"></a></li>
            </ul>
        </div>
        
        <!-- 대학병원 및 의료원 -->
        <div class="sub-tab-con js-tab-con">
            <ul class="related-site-list">
                <li><a href="http://www.gilhospital.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_01.png') }}" alt="가천의대 길병원"></a></li>
                <li><a href="http://www.cmc.cuk.ac.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_02.png') }}" alt="가톨릭대학교 가톨릭중앙의료원"></a></li>
                <li><a href="http://www.gnah.co.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_03.png') }}" alt="강릉아산병원"></a></li>
                <li><a href="http://www.kuh.ac.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_04.png') }}" alt="건국대학교병원"></a></li>
                <li><a href="http://www.kyuh.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_05.png') }}" alt="건양대학교병원"></a></li>
                <li><a href="http://knuh.knu.ac.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_06.png') }}" alt="경북대학교병원"></a></li>
                <li><a href="http://www.gnuh.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_07.png') }}" alt="경상대학교병원"></a></li>
                <li><a href="http://www.khuh.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_08.png') }}" alt="경희대학교병원"></a></li>
                <li><a href="http://www.dsmc.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_09.png') }}" alt="계명대학교 동산병원"></a></li>
                <li><a href="http://www.kumc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_10.png') }}" alt="고려대학교 의료원"></a></li>
                <li><a href="http://www.kosinmed.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_11.png') }}" alt="고신대학교 복음병원"></a></li>
                <li><a href="http://www.kdmc.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_12.png') }}" alt="관동의대 명지병원"></a></li>
                <li><a href="http://www.kch.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_13.png') }}" alt="광주기독병원"></a></li>
                <li><a href="http://www.nph.go.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_14.png') }}" alt="국립경찰병원"></a></li>
                <li><a href="https://www.nmc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_15.png') }}" alt="국립중앙의료원"></a></li>
                <li><a href="http://www.nhimc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_16.png') }}" alt="국민건강보험공단 일산병원"></a></li>
                <li><a href="http://www.dkuh.co.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_17.png') }}" alt="단국대학교병원"></a></li>
                <li><a href="http://www.dcmc.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_18.png') }}" alt="대구가톨릭대학병원"></a></li>
                <li><a href="http://www.fatima.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_19.png') }}" alt="대구파티마병원"></a></li>
                <li><a href="http://www.dumc.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_20.png') }}" alt="동국대학교 의료원"></a></li>
                <li><a href="https://www.damc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_21.png') }}" alt="동아대학교 의료원"></a></li>
                <li><a href="http://www.maryknoll.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_22.png') }}" alt="메리놀병원"></a></li>
                <li><a href="https://www1.pnuh.co.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_23.png') }}" alt="부산대학교병원"></a></li>
                <li><a href="http://www.bsm.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_24.png') }}" alt="부산성모병원"></a></li>
                <li><a href="http://www.dmc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_25.png') }}" alt="분당제생병원"></a></li>
                <li><a href="http://www.snuh.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_26.png') }}" alt="서울대학교병원"></a></li>
                <li><a href="http://www.smc.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_27.png') }}" alt="성균관의대 병원"></a></li>
                <li><a href="http://www.schmc.ac.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_28.png') }}" alt="순천향대학교병원"></a></li>
                <li><a href="http://hosp.ajoumc.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_29.png') }}" alt="아주대학교병원"></a></li>
                <li><a href="http://www.yuhs.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_30.png') }}" alt="연세대학교 의료원"></a></li>
                <li><a href="http://www.yumc.ac.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_31.png') }}" alt="영남대학교병원"></a></li>
                <li><a href="http://www.wmbh.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_32.png') }}" alt="왈레스 기념 침례병원"></a></li>
                <li><a href="http://www.uuh.ulsan.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_33.png') }}" alt="울산대학교병원"></a></li>
                <li><a href="http://medical.amc.seoul.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_34.png') }}" alt="울산의대 서울아산병원"></a></li>
                <li><a href="http://www.wkuh.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_35.png') }}" alt="원광대학교병원"></a></li>
                <li><a href="http://www.eulji.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_36.png') }}" alt="을지대학교병원"></a></li>
                <li><a href="http://www.eumc.ac.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_37.png') }}" alt="이화여자대학교 의료원"></a></li>
                <li><a href="http://www.paik.ac.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_38.png') }}" alt="인제대학교 백병원"></a></li>
                <li><a href="http://www.inha.com" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_39.png') }}" alt="인하대학교병원"></a></li>
                <li><a href="http://www.cnuh.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_40.png') }}" alt="전남대학교병원"></a></li>
                <li><a href="http://www.cuh.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_41.png') }}" alt="전북대학교병원"></a></li>
                <li><a href="http://www.jesushospital.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_42.png') }}" alt="전주예수병원"></a></li>
                <li><a href="www.jejunuh.co.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_43.png') }}" alt="제주대학교 병원"></a></li>
                <li><a href="http://hosp.chosun.ac.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_44.png') }}" alt="조선대학교병원"></a></li>
                <li><a href="http://ch.cauhs.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_45.png') }}" alt="중앙대학교병원"></a></li>
                <li><a href="http://seoul.bohun.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_46.png') }}" alt="중앙보훈병원"></a></li>
                <li><a href="http://www.chamc.co.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_47.png') }}" alt="차의과학대학교 차병원"></a></li>
                <li><a href="https://www.cnuh.co.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_48.png') }}" alt="충남대학교병원"></a></li>
                <li><a href="http://www.cbnuh.or.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_49.png') }}" alt="충북대학교병원"></a></li>
                <li><a href="http://www.kcch.re.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_50.png') }}" alt="한국원자력의학원"></a></li>
                <li><a href="http://www.hallym.or.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_51.png') }}" alt="한림대학교 의료원"></a></li>
                <li><a href="http://www.hyumc.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate02_52.png') }}" alt="한양대학교 의료원"></a></li>
            </ul>
        </div>

        <!-- 국책과제연구관련기관 -->
        <div class="sub-tab-con js-tab-con">
            <ul class="related-site-list">
                <li><a href="http://www.kistep.re.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_01.png') }}" alt="과학기술부(한국과학기술기획평가원)"></a></li>
                <li><a href="http://www.kcc.go.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_02.png') }}" alt="방송통신위원회"></a></li>
                <li><a href="http://www.mw.go.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_03.png') }}" alt="보건복지부"></a></li>
                <li><a href="http://www.mke.go.kr/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_04.png') }}" alt="지식경제부"></a></li>
                <li><a href="http://www.hpeb.re.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_05.png') }}" alt="한구보건산업진흥원"></a></li>
                <li><a href="http://www.nrf.re.kr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_06.png') }}" alt="한국연구재단"></a></li>
                <li><a href="http://www.etri.re.kr/etri/main/index.etri" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate03_07.png') }}" alt="한국전자통신연구원"></a></li>
            </ul>
        </div>

        <!-- 해외 사이트 -->
        <div class="sub-tab-con js-tab-con">
            <ul class="related-site-list">
                <li><a href="http://www.acousticalsociety.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_01.png') }}" alt="Acoustical Society of America"></a></li>
                <li><a href="http://www.audiology.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_02.png') }}" alt="American Academy of Audiology"></a></li>
                <li><a href="http://www.aaoaf.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_03.png') }}" alt="American Academy of Otolaryngologic Allergy"></a></li>
                <li><a href="http://www.entnet.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_04.png') }}" alt="American Academy of Otolaryngology-Head and Neck S"></a></li>
                <li><a href="http://www.aarc.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_05.png') }}" alt="American Association for Respiratory Care"></a></li>
                <li><a href="http://www.headandneckcancer.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_06.png') }}" alt="American Head and Neck Society"></a></li>
                <li><a href="http://www.americanneurotologysociety.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_07.png') }}" alt="American Neurotology Society"></a></li>
                <li><a href="http://www.americanotologicalsociety.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_08.png') }}" alt="American Otological Society"></a></li>
                <li><a href="http://aspo.us/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_09.png') }}" alt="American Society of Pediatric Otolaryngology"></a></li>
                <li><a href="http://www.asha.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_10.png') }}" alt="American Speech-Language-Hearing Association"></a></li>
                <li><a href="http://www.ata.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_11.png') }}" alt="American Tinnitus Association"></a></li>
                <li><a href="http://www.alahns.org" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_12.png') }}" alt="AmericanLaryngological Association [ALA]"></a></li>
                <li><a href="http://www.aro.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_13.png') }}" alt="Association for Research in Otolaryngology"></a></li>
                <li><a href="http://www.oto-online.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_14.png') }}" alt="Association of Otolaryngology Administrators (AOA)"></a></li>
                <li><a href="http://www.aooi.it/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_15.png') }}" alt="Associazione Otorinolaringologi Ospedalieri Italia"></a></li>
                <li><a href="http://www.bapo.org.uk/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_16.png') }}" alt="British Association for Paediatric Otolaryngology"></a></li>
                <li><a href="http://www.baap.org.uk/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_17.png') }}" alt="British Association of Audiological Physicians"></a></li>
                <li><a href="http://www.bcaslpa.ca/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_18.png') }}" alt="British Colimbia Association of Speech Language Pa"></a></li>
                <li><a href="http://www.caslpa.ca/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_19.png') }}" alt="Canadian Association of Speech Language Pathologis"></a></li>
                <li><a href="http://www.chs.ca/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_20.png') }}" alt="Canadian Hearing Society"></a></li>
                <li><a href="http://www.entcanada.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_21.png') }}" alt="Canadian Society of Otolaryngology"></a></li>
                <li><a href="http://www.hno.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_22.png') }}" alt="Deutsche Gesellschaft fur Hals-Nasen-Ohrenheilkund"></a></li>
                <li><a href="http://www.edaud.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_23.png') }}" alt="Educational Audiology Association"></a></li>
                <li><a href="http://www.eaono.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_24.png') }}" alt="European Academy of Otology and Neuro-Otology (EAO"></a></li>
                <li><a href="http://www.espo.eu.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_25.png') }}" alt="European Society of Pediatric Otorhinolaryngology"></a></li>
                <li><a href="https://isa-audiology.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_26.png') }}" alt="International Society of Audiology (ISA)"></a></li>
                <li><a href="http://www.militaryaudiology.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_27.png') }}" alt="Military Audiology Association"></a></li>
                <li><a href="http://www.hearingconservation.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_28.png') }}" alt="National Hearing Conservation Association, U.S."></a></li>
                <li><a href="http://www.orl.org.nz/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_29.png') }}" alt="New Zealand Society of Otolaryngology Head and Nec"></a></li>
                <li><a href="http://www.jibika.or.jp/index.html" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_30.png') }}" alt="Oto-Rhino-Laryngological Society of Japan"></a></li>
                <li><a href="http://www.politzersociety.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_31.png') }}" alt="Politzer Society"></a></li>
                <li><a href="http://www.psp.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_32.png') }}" alt="Society for Progressive Supranuclear Palsy"></a></li>
                <li><a href="http://www.sioechcf.it/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_33.png') }}" alt="Society Italiana di Otorinolaringologiae Chirurgia"></a></li>
                <li><a href="http://www.vestibular.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate04_34.png') }}" alt="Vestibular Disorders Association (VEDA)"></a></li>
            </ul>
        </div>

        <!-- 연구 관련 사이트 -->
            <div class="sub-tab-con js-tab-con">
                <ul class="related-site-list">
                    <li><a href="http://snuaudiology.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_01.png') }}" alt="서울대학교 청각평형교육센터"></a></li>
                    <li><a href="https://www.audiologyresearch.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_02.png') }}" alt="Audiology Research"></a></li>
                    <li><a href="http://amtoolbox.sourceforge.net/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_03.png') }}" alt="Auditory Modeling Toolbox"></a></li>
                    <li><a href="https://deafhealthequity.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_04.png') }}" alt="Center for deaf health equity"></a></li>
                    <li><a href="https://www.ehdi-pals.org/Default.aspx" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_05.png') }}" alt="Early Hearing Detection and Intervention Pediatric"></a></li>
                    <li><a href="https://www.eriksholm.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_06.png') }}" alt="Eriksholm Research Centre"></a></li>
                    <li><a href="http://www.hea.healthtech.dtu.dk/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_07.png') }}" alt="Hearing systems DTU health tech"></a></li>
                    <li><a href="http://auditorymodels.org/index.php?action=home" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_08.png') }}" alt="Human speech recognition"></a></li>
                    <li><a href="https://mariondowns.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_09.png') }}" alt="Marion Downs National Center"></a></li>
                    <li><a href="https://www.nitrc.org/projects/nutmeg/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_10.png') }}" alt="Neuroimaging tools and resources collaboratory"></a></li>
                    <li><a href="https://slhs.utexas.edu/research/texas-auditory-ne" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_11.png') }}" alt="Texas Auditory Processing Disorder Laboratory"></a></li>
                    <li><a href="http://www.tinnitusarchive.org/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_12.png') }}" alt="Tinnitus Archive"></a></li>
                    <li><a href="https://tinnitusresearch.net/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_13.png') }}" alt="Tinnitus Research Initiative"></a></li>
                    <li><a href="https://www.who.int/health-topics/hearing-loss" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_14.png') }}" alt="World Health Organization(WHO) hearing loss"></a></li>
                    <li><a href="http://www.hugs.ac.kr:18080/site/department/audito" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate05_15.png') }}" alt="한림국제대학원대학교 청각언어치료학과"></a></li>
                </ul>
            </div>

        <!-- 청각학 논문자료 사이트 -->
        <div class="sub-tab-con js-tab-con">
            <ul class="related-site-list">
                <li><a href="https://www.journals.elsevier.com/hearing-research" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_01.png') }}" alt="Hearing Research"></a></li>
                <li><a href="http://medical.cloud-journals.com/index.php/IJASHR" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_02.png') }}" alt="International Journal of Advanced Speech and Heari"></a></li>
                <li><a href="https://www.longdom.org/deaf-studies-hearing-aids" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_03.png') }}" alt="Journal of Communication Disorders, Deaf Studies &"></a></li>
                <li><a href="https://journalofhearingscience.com/" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_04.png') }}" alt="Journal of Hearing Science"></a></li>
                <li><a href="https://pubs.asha.org/journal/jslhr" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_05.png') }}" alt="Journal of Speech, Language, and Hearing Research"></a></li>
                <li><a href="https://www.springer.com/journal/10162" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_06.png') }}" alt="Journal of the Association for Research in Otolary"></a></li>
                <li><a href="https://www.tandfonline.com/loi/yslh20" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_07.png') }}" alt="Speech, Language, and Hearing"></a></li>
                <li><a href="https://www.researchgate.net/journal/0021-9177_The" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_08.png') }}" alt="The Journal of auditory research"></a></li>
                <li><a href="https://journals.sagepub.com/home/tia" target="_blank" title="Open"><img src="{{ asset('assets/image/sub/related/img_cate06_09.png') }}" alt="Trends in Hearing"></a></li>
            </ul>
        </div>
    </div>
</article>
@endsection
