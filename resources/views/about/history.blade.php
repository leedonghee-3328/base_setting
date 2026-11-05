@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<!-- s:연혁 Type D -->
			<div class="history-contents type4">
			    <div class="year-rolling-wrap">
			        <a href="#n" class="btn btn-year-arrow btn-year-prev js-prev"><span class="hide">이전</span></a>
			        <div class="year-rolling js-year">
			            <a href="#n" class="current"><span>2021 - 현재</span></a>
			            <a href="#n"><span>2011 - 2021</span></a>
			            <a href="#n"><span>2001 - 2011</span></a>
			            <a href="#n"><span>1966 - 2001</span></a>
			        </div>
			        <a href="#n" class="btn btn-year-arrow btn-year-next js-next"><span class="hide">다음</span></a>
			    </div>
			    
			    <div class="history-rolling-wrap js-history-rolling">
			        <!-- s:2021 - 현재 -->
			        <div class="history-rolling-slide">
			            <!-- s:2023 - 2025 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center mt-0">
			                    <h3 class="sub-tit">2023 - 2025</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제30대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 박경호</li>
			                        <li><span>차기회장</span> 이규엽</li>
			                        <li><span>부회장</span> 한우재</li>
			                        <li><span>총무</span> 박민현</li>
			                        <li><span>간행</span> 정재호</li>
			                        <li><span>개원</span> 배성천</li>
			                        <li><span>교육1</span> 김동기</li>
			                        <li><span>교육2</span> 김상훈</li>
			                        <li><span>국제</span> 문인석</li>
			                        <li><span>기획</span> 문석균</li>
			                        <li><span>대외협력</span> 송재진</li>
			                        <li><span>보험</span> 김민범</li>
			                        <li><span>수련</span> 나윤찬</li>
			                        <li><span>연구1</span> 서영준</li>
			                        <li><span>연구2</span> 진인기</li>
			                        <li><span>의무</span> 박계훈</li>
			                        <li><span>재무</span> 이현진</li>
			                        <li><span>특별</span> 정성욱</li>
			                        <li><span>학술</span> 박무균</li>
			                        <li><span>홍보</span> 조성일</li>
			                        <li><span>감사</span> 조창현</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2025</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2.1(토)-2(일)</div>
			                                    <div class="con">제3회 이식형 청각기기 프로그래밍 워크샵</div>
			                                </li>
			                                <li>
			                                    <div class="date">2.7-8 (금, 토)</div>
			                                    <div class="con">제30대 임원 워크숍</div>
			                                </li>
			                                <li>
			                                    <div class="date">2.14-16 (금-일)</div>
			                                    <div class="con">제17차 AVT 워크숍 (기초과정)</div>
			                                </li>
			                                <li>
			                                    <div class="date">3.15 (토)</div>
			                                    <div class="con">제20회 신생아 및 영유아 청각조기진단 재활 심포지엄</div>
			                                </li>
			                                <li>
			                                    <div class="date">3.30 (일)</div>
			                                    <div class="con">WCA 유치기념 심포지움</div>
			                                </li>
			                                <li>
			                                    <div class="date">5.10(토)</div>
			                                    <div class="con">제78차 대한청각학회 학술대회</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2024</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2.3-2.4 (토, 일)</div>
			                                    <div class="con">제2회 이식형 청각기기 프로그래밍 워크샵</div>
			                                </li>
			                                <li>
			                                    <div class="date">2.29-3.1 (목-토)</div>
			                                    <div class="con">제15차 AVT 워크숍 (기초과정)</div>
			                                </li>
			                                <li>
			                                    <div class="date">3.16 (토)</div>
			                                    <div class="con">제19회 신생아 및 영유아 청각조기진단재활 심포지움</div>
			                                </li>
			                                <li>
			                                    <div class="date">5.11 (토)</div>
			                                    <div class="con">제77차 대한 청각학회 학술대회</div>
			                                </li>
			                                <li>
			                                    <div class="date">7.14 (일)</div>
			                                    <div class="con">2024년 청각사 보수교육</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.15-16 (목, 금)</div>
			                                    <div class="con">제16차 AVT워크숍 (심화과정)</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.17 (토)</div>
			                                    <div class="con">제9차 AVT 심포지엄</div>
			                                </li>
			                                <li>
			                                    <div class="date">9.7 (토)</div>
			                                    <div class="con">제24회 청력검사 강습회 (대전)</div>
			                                </li>
			                                <li>
			                                    <div class="date">9.29 (일)</div>
			                                    <div class="con">제31차 보청기워크숍</div>
			                                </li>
			                                <li>
			                                    <div class="date">11.14(목)-16(토)</div>
			                                    <div class="con">PHPHI</div>
			                                </li>
			                                <li>
			                                    <div class="date">11.23 (토)</div>
			                                    <div class="con">제2회 인공와우 및 이식형 청각기기 심포지엄</div>
			                                </li>
			                                <li>
			                                    <div class="date">12.07 (토)</div>
			                                    <div class="con">제2회 이비인후과 전공의/임상의를 위한 청각검사 워크샵</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2023</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">7.16 (일)</div>
			                                    <div class="con">2023년 청각사 보수교육</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.20 (일)</div>
			                                    <div class="con">제8차 AVT 심포지움</div>
			                                </li>
			                                <li>
			                                    <div class="date">9.3 (일)</div>
			                                    <div class="con">2023 보청기 워크숍</div>
			                                </li>
			                                <li>
			                                    <div class="date">9.8-9.10</div>
			                                    <div class="con">제14차 AVT 워크숍 (기초과정)</div>
			                                </li>
			                                <li>
			                                    <div class="date">10.27-10.28</div>
			                                    <div class="con">제23회 청력검사 강습회</div>
			                                </li>
			                                <li>
			                                    <div class="date">11.4 (토)</div>
			                                    <div class="con">제1회 인공와우 및 이식형 청각기기 심포지엄</div>
			                                </li>
			                                <li>
			                                    <div class="date">12.9 (토)</div>
			                                    <div class="con">제1회 이비인후과 전공의/임상의를 위한 청각검사 워크샵</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- e:2023 - 2025 -->

			            <!-- s:2021 - 2023 -->
			            <div class="history-all-wrap pb-0">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2021 - 2023</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제29대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 조창현</li>
			                        <li><span>차기회장</span> 박경호</li>
			                        <li><span>부회장</span> 방정화</li>
			                        <li><span>총무</span> 문석균</li>
			                        <li><span>기획</span> 장지원</li>
			                        <li><span>의무</span> 최성준</li>
			                        <li><span>학술</span> 송재진</li>
			                        <li><span>교육1</span> 정성욱</li>
			                        <li><span>교육2</span> 박무균</li>
			                        <li><span>재무</span> 최준</li>
			                        <li><span>공보</span> 안중호</li>
			                        <li><span>개원</span> 임정택</li>
			                        <li><span>보험</span> 김민범</li>
			                        <li><span>연구1</span> 조성일</li>
			                        <li><span>연구2</span> 한우재</li>
			                        <li><span>간행</span> 서재현</li>
			                        <li><span>정보</span> 문인석</li>
			                        <li><span>국제</span> 이규엽</li>
			                        <li><span>감사</span> 이준호</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2023</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2.11 (토)</div>
			                                    <div class="con">
			                                        제1회 이식형 청각기기 프로그래밍 (코클리어 코리아)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_03.png" alt=""></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">2.19 (토)</div>
			                                    <div class="con">
			                                        제13차 AVT 심화워크숍 (CMI 서성환 연구홀)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_04.png" alt=""></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">2.24 (금)</div>
			                                    <div class="con">
			                                        2023 임원워크샵 (부산)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_05.png" alt=""></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">3.11 (토)</div>
			                                    <div class="con">
			                                        제18차 신생아 및 영유아 청각조기진단재활 심포지엄 (중앙대학교병원)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_06.png" alt=""></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">5.13 (토)</div>
			                                    <div class="con">제75차 대한청각학회 학술대회 (서울대학교 어린이병원 CJ/제일제당홀)</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner last">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2022</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5.14(토)</div>
			                                    <div class="con">제73차 대한청각학회 학술대회 (온라인)</div>
			                                </li>
			                                <li>
			                                    <div class="date">6.22</div>
			                                    <div class="con">International Society of Audiology (ISA) membership 가입</div>
			                                </li>
			                                <li>
			                                    <div class="date">5.11-7.20</div>
			                                    <div class="con">제25차 청각사연수과정 1 (온라인 강의 및 오프라인 실습)</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.3-10.5</div>
			                                    <div class="con">제25차 청각사연수과정 2 (온라인 강의 및 오프라인 실습)</div>
			                                </li>
			                                <li>
			                                    <div class="date">7.17 (일)</div>
			                                    <div class="con">2022 청각사 보수교육 (온라인)</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.12-14 (금-일)</div>
			                                    <div class="con">2022 AVT 기초워크샵 (하이브리드)</div>
			                                </li>
			                                <li>
			                                    <div class="date">8.15 (월)</div>
			                                    <div class="con">제7차 AVT 심포지엄 (온라인)</div>
			                                </li>
			                                <li>
			                                    <div class="date">9.4 (일)</div>
			                                    <div class="con">
			                                        2022 보청기워크샵 (서울대 우덕 윤덕병홀)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_01.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">10.22 (토)</div>
			                                    <div class="con">
			                                        제22회 청력검사 강습회 (순천향대 천안병원)
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_29_02.png"></div>
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e:2021 - 2023 -->
			        </div>
			        <!-- e:2021 - 현재 -->
			        
			        <!-- s:2011 - 2021 -->
			        <div class="history-rolling-slide">
			            <!-- s: 2019 - 2021 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center mt-0">
			                    <h3 class="sub-tit">2019 - 2021</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제28대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 이준호</li>
			                        <li><span>차기회장</span> 조창현</li>
			                        <li><span>부회장</span> 장현숙</li>
			                        <li><span>총무</span> 박경호</li>
			                        <li><span>학술</span> 안중호</li>
			                        <li><span>간행</span> 문석균</li>
			                        <li><span>교육</span> 조성일</li>
			                        <li><span>교육</span> 김성헌</li>
			                        <li><span>연구</span> 박무균</li>
			                        <li><span>연구</span> 방정화</li>
			                        <li><span>기획</span> 임기정</li>
			                        <li><span>의무</span> 장정훈</li>
			                        <li><span>정보</span> 최성준</li>
			                        <li><span>재무</span> 이규엽</li>
			                        <li><span>공보</span> 송재진</li>
			                        <li><span>국제</span> 정성욱</li>
			                        <li><span>감사</span> 이승환</li>
			                        <li><span>개원</span> 신유리</li>
			                        <li><span>개원</span> 조영주</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2021</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">03월 20일 </div>
			                                    <div class="con">제16회 신생아 및 영유아 청각조기진단재활 심포지엄 온라인</div>
			                                </li>
			                                <li>
			                                    <div class="date">07월 18일 </div>
			                                    <div class="con">2021 청각사 보수교육 온라인</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2020</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">08월 02일 </div>
			                                    <div class="con">2020 청각사 보수교육 온라인</div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 06일</div>
			                                    <div class="con">제23차 보청기워크샵 온라인</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 10일 </div>
			                                    <div class="con">제69차 대한청각학회 학술대회 온라인</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 17일 </div>
			                                    <div class="con">제20회 청력검사 강습회 온라인</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2019</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">08월 15일<br>-08월 17일</div>
			                                    <div class="con">제8회 AVT 워크샵, 서울 대우재단빌딩</div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 18일</div>
			                                    <div class="con">제5회 AVT 심포지움, 서울대학병원 CMI센터</div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 01일</div>
			                                    <div class="con">제21차 보청기워크샵, 서울아산병원 연구원지하대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 23일</div>
			                                    <div class="con">제19회 청력검사강습회, 아주대학교병원 대강당</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2019 - 2021 -->

			            <!-- s: 2017 - 2019 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2017 - 2019</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제27대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 이승환</li>
			                        <li><span>차기회장</span> 이준호</li>
			                        <li><span>부회장</span> 장현숙</li>
			                        <li><span>총무</span> 임기정</li>
			                        <li><span>간행</span> 박경호</li>
			                        <li><span>학술</span> 이규엽</li>
			                        <li><span>교육</span> 박용호</li>
			                        <li><span>교육</span> 오정훈</li>
			                        <li><span>연구</span> 박민현</li>
			                        <li><span>연구</span> 방정화</li>
			                        <li><span>기획</span> 안중호</li>
			                        <li><span>의무</span> 심현준</li>
			                        <li><span>정보</span> 손은진</li>
			                        <li><span>재무</span> 조창현</li>
			                        <li><span>공보</span> 조성일</li>
			                        <li><span>국제</span> 정성욱</li>
			                        <li><span>감사</span> 정종우</li>
			                        <li><span>개원</span> 신중욱</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2019</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">03월 16일 </div>
			                                    <div class="con">제15회 신생아 및 영유아 청각조기진단재활 심포지엄, 서울아산병원 교육연구관 대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 13일 </div>
			                                    <div class="con">제2회 청각학 연구 입문 워크샵, 서울, 서울아산병원 서관3층 강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2019_0413.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 18일 </div>
			                                    <div class="con">제67차 대한청각학회 학술대회, 서울, 서울아산병원 연구원 지하대강당</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2018</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">02월 24일<br>-02월 26일</div>
			                                    <div class="con">제5차 AVT워크숍, 서울, 대우재단빌딩 7층 제1 세미나실
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0224.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">03월 24일 </div>
			                                    <div class="con">신생아청각선별검사 가이드라인 2018 (개정판)</div>
			                                </li>
			                                <li>
			                                    <div class="date">03월 24일</div>
			                                    <div class="con">제14회 신생아 및 영유아 청각조기진단재활 심포지움, 서울아산병원 동관 6층 대강당, 소강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0324.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">04월 14일 </div>
			                                    <div class="con">제1회 청각학 연구 입문 워크샵, 서울, 서울아산병원 서관 3층 강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0414.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 09일<br>-08월 08일</div>
			                                    <div class="con">제21차 청각사 연수과정
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0509.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 19일 </div>
			                                    <div class="con">제65차 대한청각학회 학술대회, 서울, 서울아산병원 연구원 지하대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0519.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">07월 22일 </div>
			                                    <div class="con">2018 대한청각학회 청각사 보수교육, 서울아산병원 동관6층 대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0722.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 02일<br> -08월 04일</div>
			                                    <div class="con">제6차 AVT 워크숍, 서울, 대우재단빌딩 7층 제1 세미나실
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0802.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 05일</div>
			                                    <div class="con">제4회 AVT 심포지엄, 서울아산병원 연구원 지하대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0805.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 02일</div>
			                                    <div class="con">제19차 보청기 워크샵, 서울아산병원 교육연구관 대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_0902.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 13일 </div>
			                                    <div class="con">제66차 종합학술대회 대한청각학회 심포지움, 제주, ICC 제주</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 20일 </div>
			                                    <div class="con">제18회 대한청각학회 청력검사 강습회, 광주, 조선대학교병원 의성관 5층 김동국홀
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2018_1020.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 10일 </div>
			                                    <div class="con">제 15회 동아 청각 심포지움, 부산, 동아대학교 부민캠퍼스 국제관 다우홀</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2017</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">06월 13일 </div>
			                                    <div class="con">제4차 AVT 워크숍, 서울, 대우재단빌딩 7층 제1 세미나실</div>
			                                </li>
			                                <li>
			                                    <div class="date">07월 18일 </div>
			                                    <div class="con">JAO is indexed in Emerging Sources Citation Index (ESCI)</div>
			                                </li>
			                                <li>
			                                    <div class="date">07월 22일 </div>
			                                    <div class="con">
			                                        대한청각학회 청각사 보수교육, 서울 아산병원 동관6층 대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2017_0722.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 06일 </div>
			                                    <div class="con">
			                                        The 3<sup>rd</sup> AVT Symposium, 서울 아산병원 동관6층 소강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2017_0806.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 10일 <br>-08월 15일</div>
			                                    <div class="con">제4차 AVT 워크숍, 서울, 대우재단빌딩 7층 제1 세미나실</div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 03일</div>
			                                    <div class="con">대한청각학회 보청기 워크숍, 서울, 서울아산병원 교육연구관 대강당
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2017_0903.png"></div>
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 14일 </div>
			                                    <div class="con">제17회 대한청각학회 청력검사 강습회, 대전, 충남대학교 의과대학 진료실기센터 101 강의실
			                                        <div class="img-wrap mt-10"><img src="/assets/image/sub/history_2017_1014.png"></div>
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2017 - 2019 -->
			            
			            <!-- s: 2015 - 2017 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2015 - 2017</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제26대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 정종우</li>
			                        <li><span>차기회장</span> 이승환</li>
			                        <li><span>부회장</span> 김진숙</li>
			                        <li><span>총무</span> 안중호</li>
			                        <li><span>간행</span> 박경호</li>
			                        <li><span>학술</span> 정성욱</li>
			                        <li><span>교육</span> 김성헌</li>
			                        <li><span>교육</span> 오정훈</li>
			                        <li><span>기획</span> 이준호</li>
			                        <li><span>의무</span> 임기정</li>
			                        <li><span>정보</span> 조창현</li>
			                        <li><span>재무</span> 박용호</li>
			                        <li><span>국제</span> 이규엽</li>
			                        <li><span>감사</span> 홍성화</li>
			                        <li><span>개원</span> 서인석</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2017</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">02월 19일</div>
			                                    <div class="con">2017 보청기 워크샵 및 세미나, 서울, 서울대병원 의생명연구원 대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">03월 25일</div>
			                                    <div class="con">신생아 및 영유아의 청각조기진단재활 심포지엄, 서울, 서울아산병원 교육연구관 대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 13일</div>
			                                    <div class="con">제63차 대한청각학회 학술대회, 서울, 서울아산병원 연구원 지하 대강당 </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2016</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">01월 21일<br>-02월 02일 </div>
			                                    <div class="con">제2차 AVT 워크샵, 서울, 대우재단빌딩 7층 제1세미나실</div>
			                                </li>
			                                <li>
			                                    <div class="date">03월 19일 </div>
			                                    <div class="con">한림청각세미나 100회 기념 심포지움, 안양, 한림대성심병원 4층 한마음홀</div>
			                                </li>
			                                <li>
			                                    <div class="date">03월 25일 </div>
			                                    <div class="con">제12회 신생아청각선별검사 워크샵, 서울, 서울아산병원 동관 6층 소강당, 제1세미나실</div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 11일<br>-8월 10일</div>
			                                    <div class="con">제19차 청각사연수과정, 서울아산병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">05월 21일</div>
			                                    <div class="con">제61차 대한청각학회 학술대회, 서울, 서울아산병원 동관 6층 대강당 </div>
			                                </li>
			                                <li>
			                                    <div class="date">07월 31일</div>
			                                    <div class="con">2016 청각사보수교육, 서울, 서울아산병원 연구원지하대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 06일<br>-08월 07일 </div>
			                                    <div class="con">제2회 AVT 심포지움, 서울, 서울아산병원 동관6층 소강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 11일</div>
			                                    <div class="con">2016 보청기워크샵, 서울, 서울아산병원 연구원지하대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 15일</div>
			                                    <div class="con">2016 청력검사강습회, 부산, 동아대학교병원 본관5층 대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 12일</div>
			                                    <div class="con">동아청각심포지움, 부산, 동아대학교 부민캠퍼스 국제관 다우홀</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2015</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">05월 23일</div>
			                                    <div class="con">제59차 대한청각학회 학술대회, 서울, 서울성모병원 본원 지하 1층 대강당 </div>
			                                </li>
			                                <li>
			                                    <div class="date">08월 23일</div>
			                                    <div class="con">청각사보수교육, 서울, 서울대병원 소아임상2강의실 </div>
			                                </li>
			                                <li>
			                                    <div class="date">09월 20일</div>
			                                    <div class="con">2015 보청기 워크샵, 서울, 삼성서울병원 본원 지하 1층강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 14일</div>
			                                    <div class="con">제 12회 동아청각심포지움, 부산, 동아대학교 부민캠퍼스 다우홀</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 21일</div>
			                                    <div class="con">제15회 청력검사강습회, 대구, 경북대병원 10층 대강당</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2015 - 2017 -->
			            
			            <!-- s: 2013 - 2015 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2013 - 2015</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제25대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span>홍성화</li>
			                        <li><span>부회장</span> 정종우, 김진숙</li>
			                        <li><span>총무</span>이준호</li>
			                        <li><span>감사</span>신시옥</li>
			                        <li><span>기획</span>조양선</li>
			                        <li><span>특별</span>채성원</li>
			                        <li><span>학술</span>조창현</li>
			                        <li><span>교육</span>정성욱, 안중호</li>
			                        <li><span>의무</span>이승환</li>
			                        <li><span>간행</span>박경호</li>
			                        <li><span>정보</span>박수경</li>
			                        <li><span>섭외</span>전영명</li>
			                        <li><span>재무</span>조형호</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2015</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2월 20일</div>
			                                    <div class="con">제18차 청각사연수과정, 서울아산병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">3월 27일</div>
			                                    <div class="con">제11회 신생아청각선별검사 워크샵 서울, 서울대학교 어린이병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 1일</div>
			                                    <div class="con">'말지각검사의 실제' 초판 발간</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 19일</div>
			                                    <div class="con">Auditory-Verbal Therapy: 인공와우 아동의 재활을 중심으로, 삼성서울병원 본원 지하 대강당</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 23일</div>
			                                    <div class="con">제58차 대한청각학회 학술대회, 서울, 울성모병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 21일</div>
			                                    <div class="con">매주 수,토요일, 서울아산병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2014</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 21일</div>
			                                    <div class="con">Korean Journal of Audiology (대한청각학회 발행)가 PubMed Cenlial (PMC, http://pubmedcenlial.gov)에 등재</div>
			                                </li>
			                                <li>
			                                    <div class="date">3월 28일</div>
			                                    <div class="con">제10회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 8일 </div>
			                                    <div class="con">대한청각학회 개편 홈페이지 오픈</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 17일</div>
			                                    <div class="con">제57차 대한청각학회 학술대회, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 21일<br> - 8월 20일 </div>
			                                    <div class="con">제17차 청각사 연수과정(이비인후과학회와 공동주관) <br>매주 수요일 토요일, 서울아산병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">8월 24일</div>
			                                    <div class="con">청각사보수교육, 서울, 삼성서울병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">8월 25일</div>
			                                    <div class="con">대한청각학회지, Korean Journal of Audiology 온라인투고 및 논문심사 시스템 개통 (http://submit.audiology.or.kr)</div>
			                                </li>
			                                <li>
			                                    <div class="date">9월 20일</div>
			                                    <div class="con">청력검사 및 보청기 강습회, 제주, 제주대병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">9월 28일</div>
			                                    <div class="con">보청기 워크샵, 서울, 삼성서울병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 10일</div>
			                                    <div class="con">제58차 추계 종합학술대회 대한청각학회 심포지움, 대전, 컨벤션센터(DCC)<br>
			                                        - Future of evoked response audiomeliy</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2013</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 15일<br>-8월 17일 </div>
			                                    <div class="con">제16차 청각사 연수과정 (이비인후과학회와 공동주관)<br>
			                                        매주 수요일, 토요일, 서울아산병원<br>
			                                        실습병원: 삼성서울병원, 서울대병원, 서울성모병원<br>
			                                        신촌세브란스병원, 한림대성심병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">9월 8일</div>
			                                    <div class="con">보청기 워크샵, 서울, 삼성서울병원 </div>
			                                </li>
			                                <li>
			                                    <div class="date">9월 15일</div>
			                                    <div class="con">청각사보수교육, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월11일</div>
			                                    <div class="con">제56차 대한청각학회 심포지움, 부산, 벡스코<br>
			                                        - Recent advances in evoked response </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 9일</div>
			                                    <div class="con">청력검사강습회, 춘천, 한림대 춘천성심병원 별관9층 강당</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2013 - 2015 -->
			            
			            <!-- s: 2011 - 2013 -->
			            <div class="history-all-wrap pb-0">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2011 - 2013</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제24대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span>신시옥</li>
			                        <li><span>부회장</span> 홍성화, 김진숙</li>
			                        <li><span>총무</span>정종우</li>
			                        <li><span>감사</span>박철원</li>
			                        <li><span>기획</span>정원호</li>
			                        <li><span>특별</span>최영석</li>
			                        <li><span>학술</span>여승근</li>
			                        <li><span>교육</span>조창현</li>
			                        <li><span>의무</span>이승환</li>
			                        <li><span>간행</span>박경호</li>
			                        <li><span>정보</span>정성욱</li>
			                        <li><span>섭외</span>송병호</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2013</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 29일 </div>
			                                    <div class="con">제9회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 27일</div>
			                                    <div class="con">제87차 대한이비인후과 학술대회 청각사 심포지움, 서울, 그랜드힐튼호텔<br>
			                                        - Objective measurement in SNHL </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 11일</div>
			                                    <div class="con">제55차 대한청각학회 학술대회, 서울, 서울아산병원<br>
			                                        신생아청각선별검사 온라인 교육 홈페이지<br>
			                                        (www.hearingscreening.or.kr) 오픈 (보건복지부 후원)</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner last">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2012</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 24일</div>
			                                    <div class="con">제8회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 28일</div>
			                                    <div class="con">제86차 대한이비인후과 학술대회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        - 난청 치료의 최신지견 </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 16일<br>-8월 11일 </div>
			                                    <div class="con">제15차 청각사 연수과정 (15차부터 이비인후과학회와 공동주관으로 진행),<br>
			                                        매주 수요일, 토요일, 서울아산병원<br>
			                                        실습병원: 삼성서울병원, 서울대병원, 서울성모병원<br>
			                                        신촌세브란스병원, 고대안암병원 </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 20일 </div>
			                                    <div class="con">제53차 대한청각학회 학술대회, 서울, 서울성모병원 </div>
			                                </li>
			                                <li>
			                                    <div class="date">7월 1일 </div>
			                                    <div class="con">대한청각학회 Webzine 창간호 발행 </div>
			                                </li>
			                                <li>
			                                    <div class="date">9월 16일 </div>
			                                    <div class="con">보청기 워크샵, 서울, 서울아산병원 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 19일</div>
			                                    <div class="con">제54차 대한청각학회 심포지움, 광주, 김대중컨벤션센터<br>
			                                        - Aging-related hearing loss</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 17일</div>
			                                    <div class="con">제12회 청력검사 강습회, 인천, 가천대 길병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">12월 1일</div>
			                                    <div class="con">2012 청각사 보수교육, 서울, 세브란스 치과대학병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2011 - 2013 -->
			        </div>
			        <!-- e:2011 - 2021 -->
			        
			        <!-- s:2001 - 2011 -->
			        <div class="history-rolling-slide">
			            <!-- s: 2009 - 2011 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center mt-0">
			                    <h3 class="sub-tit">2009 - 2011</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제23대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span>박철원</li>
			                        <li><span>부회장</span> 신시옥, 임덕환</li>
			                        <li><span>총무</span>이승환</li>
			                        <li><span>감사</span>김리석</li>
			                        <li><span>기획</span>정원호</li>
			                        <li><span>학술</span>채성원</li>
			                        <li><span>간행</span>박경호</li>
			                        <li><span>교육</span>이준호</li>
			                        <li><span>섭외</span>김성근</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2011</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2월 14일</div>
			                                    <div class="con">신생아청각선별검사지침 발간<br>
			                                        (대한청각학회, 대한이과학회, 대한산부인과의사회, 대한신생아학회 공동발간)</div>
			                                </li>
			                                <li>
			                                    <div class="date">3월 26일 </div>
			                                    <div class="con">제7회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 2일 </div>
			                                    <div class="con">제85차 대한이비인후과 학술대회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        - The rehabilitation of profound hearing loss in children </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 21일</div>
			                                    <div class="con">제51회 대한청각학회 학술대회, 서울, 한양대학교<br>
			                                        난청보호자를 위한 지침서 “우리아이에게 소리를 찾아주세요” 발간 </div>
			                                </li>
			                                <li>
			                                    <div class="date">7월</div>
			                                    <div class="con">대한청각학회지 KoreaMed에 등재, SCOPUS, EBSCO 학술지로 등재</div>
			                                </li>

			                                <li>
			                                    <div class="date">10월 20일 </div>
			                                    <div class="con">제52차 대한청각학회 심포지움, 강원, 강원랜드 컨벤션호텔<br> - 소음성난청 - </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 20일</div>
			                                    <div class="con">제11회 청력검사 강습회, 충남, 충남대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2010</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 27일</div>
			                                    <div class="con">제6회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 24일 </div>
			                                    <div class="con">제84차 대한이비인후과 학술대회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        - Early childhood hearing loss evaluation</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 15일 </div>
			                                    <div class="con">제49회 대한청각학회 학술대회, 서울, 한양대학교</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 30일</div>
			                                    <div class="con">제50차 대한청각학회 패널, 경남, 창원컨벤션센터 <br>
			                                        - Special issues in cochlear implant</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 20일</div>
			                                    <div class="con">제10회 청력검사 강습회, 광주, 전남대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2009</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">9월</div>
			                                    <div class="con">대한청각학회지(15권2호) 부터 전면 영문 발행 학술지 시작 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 24일 </div>
			                                    <div class="con">
			                                        제48차 대한청각학회 심포지움 , 서울, 그랜드힐튼호텔<br>
			                                        - Update of newborn hearing screening program<br>
			                                        - Update of hearing rehabilitation method
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 14일</div>
			                                    <div class="con">제9회 청력검사 강습회, 부산, 양산부산대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2009 - 2011 -->

			            <!-- s: 2007 - 2009 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2007 - 2009</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제22대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span>김리석</li>
			                        <li><span>부회장</span> 박철원, 이정학</li>
			                        <li><span>총무</span>정원호</li>
			                        <li><span>감사</span>이상흔</li>
			                        <li><span>학술</span>김형종</li>
			                        <li><span>기획</span>신시옥</li>
			                        <li><span>간행</span>정종우</li>
			                        <li><span>교육</span>채성원</li>
			                        <li><span>섭외</span>정하원</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2009</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 28일 </div>
			                                    <div class="con">제5회 신생아청각선별검사 워크샵, 부산, 동아대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 25일 </div>
			                                    <div class="con">제83차 대한이비인후과 학술대회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        - 우리나라 청각검사의 정도 관리 </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 16일 </div>
			                                    <div class="con">제47차 대한청각학회 학술대회, 서울, 삼성서울병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2008</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">2008년</div>
			                                    <div class="con">대한청각학회지 1년에 3회 발간</div>
			                                </li>
			                                <li>
			                                    <div class="date">2월 29일<br>- 3월 1일 </div>
			                                    <div class="con">제1회 대한청각학회 임원워크샵, 수안보 상록호텔 </div>
			                                </li>
			                                <li>
			                                    <div class="date">3월 29일 </div>
			                                    <div class="con">제4회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 26일 </div>
			                                    <div class="con">제82차 대한이비인후과 학술대회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        - 어음청각검사 도구의 표준화<br>
			                                        제14차 종합학술대회 대한청각학회 심포지움, 서울, 그랜드힐튼호텔<br>
			                                        - 어음청각검사 도구의 표준화</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 31일</div>
			                                    <div class="con">‘청각검사지침’ 초판 발간</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 31일 </div>
			                                    <div class="con">제45회 대한청각학회 학술대회, 부산, 동아대학교</div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 25일 </div>
			                                    <div class="con">제46회 대한청각학회 학술대회, 경주, 현대호텔 </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 22일 </div>
			                                    <div class="con">제8회 청력검사 강습회, 경북, 경북대학교 <br>
			                                        - Pedialiic cochlear implantation: Evaluation and candidacy</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2007</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 </div>
			                                    <div class="con">학회내 상시기구로 간행위원회 구성 (초대 간행위원장: 정종우)<br>
			                                        대한청각학회지 표지 디자인 변경, 영문원고 투고 허용, 투고규정 개편 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 8일</div>
			                                    <div class="con">&lt;대한청각학회 홈페이지&gt; 운영 시작 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 27일</div>
			                                    <div class="con">제44차 대한청각학회 심포지움, 부산, 롯데호텔<br>
			                                        - Objective Measures in cochlear Implantation</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 24일 </div>
			                                    <div class="con">제7회 청력검사 강습회, 서울, 울산대학교 서울아산병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2007 - 2009 -->
			            
			            <!-- s: 2005 - 2007 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2005 - 2007</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제21대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span>박기현</li>
			                        <li><span>부회장</span> 김리석, 이정학</li>
			                        <li><span>총무</span>정연훈</li>
			                        <li><span>감사</span>이상흔</li>
			                        <li><span>간행</span>김형종</li>
			                        <li><span>학술</span>홍성화</li>
			                        <li><span>교육</span>임덕환</li>
			                        <li><span>기획</span>오승하</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2007</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 28일 </div>
			                                    <div class="con">제12회 청각사 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        제13차 종합학술대회 대한청각학회 심포지움, 서울, 그랜드힐튼호텔<br>
			                                        - 객관적 청각검사</div>
			                                </li>
			                                <li>
			                                    <div class="date">6월 30일</div>
			                                    <div class="con">제43차 대한청각학회 학술대회, 서울, 가톨릭대학교 의과학 연구원 </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2006</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 21일 </div>
			                                    <div class="con">제12차 종합학술대회 대한청각학회 심포지움, 경주, 현대호텔<br>
			                                        - 신생아청각선별검사 </div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 22일 </div>
			                                    <div class="con">제41회 대한청각학회 학술대회, 경주, 현대호텔 </div>
			                                </li>
			                                <li>
			                                    <div class="date">6월 24일</div>
			                                    <div class="con">제6회 청력검사 강습회, 경기, 한림대학교 평촌병원 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 28일 </div>
			                                    <div class="con">제10회 청각사 학술대회, 서울, 워커힐호텔 </div>
			                                </li>
			                                <li>
			                                    <div class="date">12월 16일</div>
			                                    <div class="con">제42회 대한청각학회 학술대회, 수원, 아주대학교 </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2005</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">12월 17일 </div>
			                                    <div class="con">제40회 대한청각학회 학술대회, 수원, 아주대학교 </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2005 - 2007 -->
			            
			            <!-- s: 2003 - 2005 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2003 - 2005</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제20대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 장선오</li>
			                        <li><span>총무</span> 오승하</li>
			                        <li><span>감사</span> 이상흔</li>
			                        <li><span>간행</span> 김형종</li>
			                        <li><span>학술</span> 신시옥</li>
			                        <li><span>기획</span> 홍성화</li>
			                        <li><span>섭외</span> 이정학</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2005</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 26일 </div>
			                                    <div class="con">제3회 신생아청각선별검사 워크샵, 전북, 전북대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 22일</div>
			                                    <div class="con">제11차 종합학술대회 대한청각학회 심포지움, 경주, 현대호텔</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 23일 </div>
			                                    <div class="con">제39회 대한청각학회 학술대회, 경주, 현대호텔</div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 28일</div>
			                                    <div class="con">제5회 청력검사 강습회, 강원, 연세대 원주의과대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2004</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 6일 </div>
			                                    <div class="con">제2회 신생아청각선별검사 워크샵, 부산, 동아대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 24일 </div>
			                                    <div class="con">제38회 대한청각학회 학술대회, 전북, 무주리조트호텔<br>
			                                        제10차 종합학술대회 대한청각학회 심포지움, 전북, 무주리조트호텔<br>
			                                        - 유소아 청력검사 </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 30일 </div>
			                                    <div class="con">제9회 청각사 학술대회, 서울, 그랜드 힐튼호텔</div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 20일 </div>
			                                    <div class="con">제4회 청력검사 강습회, 충남, 충남대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2003</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">10월 11일 </div>
			                                    <div class="con">제8회 청각사 학술대회, 제주, 컨벤션 센터 </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 15일 </div>
			                                    <div class="con">제3회 청력검사 강습회, 광주, 전남대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">12월 21일 </div>
			                                    <div class="con">제2회 청각사 보수교육, 서울, 울산대학교 서울아산병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2003 - 2005 -->
			            
			            <!-- s: 2001 - 2003 -->
			            <div class="history-all-wrap pb-0">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">2001 - 2003</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제19대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 이상흔</li>
			                        <li><span>총무</span> 홍남표, 홍성화</li>
			                        <li><span>감사</span> 황순재</li>
			                        <li><span>학술</span> 김리석</li>
			                        <li><span>간행</span> 이정학</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2003</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">3월 29일</div>
			                                    <div class="con">제1회 신생아청각선별검사 워크샵, 서울, 서울대학교병원</div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 26일 </div>
			                                    <div class="con">제37회 대한청각학회 학술대회, 서울, 그랜드힐튼호텔<br>
			                                        제9차 종합학술대회 대한청각학회 심포지움, 서울, 그랜드 힐튼호텔<br>
			                                        - Inliatemporal facial nerve surgery </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner last">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2002</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 27일</div>
			                                    <div class="con">제36회 대한청각학회 학술대회, 서울, 그랜드 힐튼호텔<br>
			                                        제8차 종합학술대회 대한청각학회 심포지움, 서울, 그랜드 힐튼호텔<br>
			                                        - Newborn hearing screening </div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 28일 </div>
			                                    <div class="con">제8차 종합학술대회 대한청각학회 심포지움, 서울, 그랜드 힐튼호텔</div>
			                                </li>
			                                <li>
			                                    <div class="date">6월 15일<br>- 9월 14일</div>
			                                    <div class="con">제5회 청각사 연수과정, 서울, 서울대학교병원<br>
			                                        (대한이비인후과학회 주관, 대한청각학회 시행) </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 26일 </div>
			                                    <div class="con">제7회 청각사 학술대회, 서울, 힐튼호텔 </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 16일</div>
			                                    <div class="con">제2회 청력검사 강습회, 부산, 동아대학교병원</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner last">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2001</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">10월 13일</div>
			                                    <div class="con">제6차 청각사 학술대회, 서울, 센트럴 시티 </div>
			                                </li>
			                                <li>
			                                    <div class="date">11월 17일</div>
			                                    <div class="con">제1회 청력검사 강습회, 경북, 경북대학교</div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 2001 - 2003 -->
			        </div>
			        <!-- e:2001 - 2011 -->
			        
			        <!-- s:1966 - 2001 -->
			        <div class="history-rolling-slide">
			            <!-- s: 1999 - 2001 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center mt-0">
			                    <h3 class="sub-tit">1999 - 2001</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제18대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김희남</li>
			                        <li><span>총무</span> 이정학</li>
			                        <li><span>감사</span> 이상흔</li>
			                        <li><span>간사</span> 정운교</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>2000</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 22일</div>
			                                    <div class="con">
			                                        제34회 대한청각학회 학술대회, 천안, 상록회관 / <br>
			                                        제6차 종합학술대회 대한청각학회 심포지움 - Neonatal Hearing Screening
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 7일</div>
			                                    <div class="con">
			                                        제5차 청각사 학술대회, 서울, 센트럴 시티
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1999</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">-</div>
			                                    <div class="con">
			                                        1회, 2회 청각사 연수과정 (대한이비인후과학회 주관)
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">10월 30일</div>
			                                    <div class="con">
			                                        제4회 청각사 학술대회, 서울, 쉐라톤 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1999 - 2001 -->

			            <!-- s: 1997 - 1999 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1997 - 1999</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제17대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 황순재</li>
			                        <li><span>총무</span> 임현호</li>
			                        <li><span>감사</span> 송계원</li>
			                        <li><span>간사</span> 정학현, 서한규</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1998</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">11월 1일</div>
			                                    <div class="con">
			                                        제3회 청각사 학술대회, 서울, 서울대학교 공과대학
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1997</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월</div>
			                                    <div class="con">
			                                        대한청각학회지 창간호 발행 (1년에 2회 발간)
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1997 - 1999 -->
			            
			            <!-- s: 1995 - 1997 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1995 - 1997</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제16대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김종선</li>
			                        <li><span>총무</span> 장선오</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1999</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 30일<br>-5월 2일</div>
			                                    <div class="con">
			                                        제33회 대한청각학회 학술대회, 경주, 현대호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1998</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 25-26일</div>
			                                    <div class="con">
			                                        제32회 대한청각학회 학술대회, 서울, 서울대학교 공과대학
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1997</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 25-26일</div>
			                                    <div class="con">
			                                        제31회 대한청각학회 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 27일</div>
			                                    <div class="con">
			                                        제2회 청각사 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1996</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">-</div>
			                                    <div class="con">
			                                        대한청각학회 로고 제작
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 26-28일</div>
			                                    <div class="con">
			                                        제30회 대한청각학회 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">4월 28일</div>
			                                    <div class="con">
			                                        제1회 청각사 학술대회 시작, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1995 - 1997 -->
			            
			            <!-- s: 1993 - 1995 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1993 - 1995</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제15대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 송계원</li>
			                        <li><span>총무</span> 서장수</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1995</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 29일</div>
			                                    <div class="con">
			                                        제29회 대한청각학회 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1994</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 29일</div>
			                                    <div class="con">
			                                        제28회 대한청각학회 학술대회, 경주, 현대호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1993 - 1995 -->
			            
			            <!-- s: 1991 - 1993 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1991 - 1993</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제14대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 전경명</li>
			                        <li><span>총무</span> 왕수건</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1993</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 22일</div>
			                                    <div class="con">
			                                        제27회 대한청각학회 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1992</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 30일</div>
			                                    <div class="con">
			                                        제26회 대한청각학회 학술대회, 부산, 파라다이스호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1991 - 1993 -->
			            
			            <!-- s: 1989 - 1991 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1989 - 1991</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제13대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 서병도</li>
			                        <li><span>총무</span> 조승호</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1991</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 8일</div>
			                                    <div class="con">
			                                        제25회 대한청각학회 학술대회, 서울, 워커힐호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1990</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 2일</div>
			                                    <div class="con">
			                                        제24회 대한청각학회 학술대회, 서울, 라마다 르네상스호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1989 - 1991 -->
			            
			            <!-- s: 1987 - 1989 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1987 - 1989</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제12대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 강주원</li>
			                        <li><span>총무</span> 장혁순</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1989</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 27일</div>
			                                    <div class="con">
			                                        제23회 대한청각학회 학술대회, 광주, 전남의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1988</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 14일</div>
			                                    <div class="con">
			                                        제22회 대한청각학회 학술대회, 서울, 엠버서더호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1987 - 1989 -->
			            
			            <!-- s: 1985 - 1987 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1985 - 1987</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제11대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 이원종</li>
			                        <li><span>부회장</span> 김희남</li>
			                        <li><span>총무</span> 정명현</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1987</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 9일</div>
			                                    <div class="con">
			                                        제21회 대한청각학회 학술대회, 서울, 63빌딩
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1986</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 10일</div>
			                                    <div class="con">
			                                        제20회 대한청각학회 학술대회, 충주, 속리산관광호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1985 - 1987 -->
			            
			            <!-- s: 1983 - 1985 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1983 - 1985</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제10대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 백준기</li>
			                        <li><span>부회장</span> 김희남</li>
			                        <li><span>총무</span> 정명현</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1985</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 3일</div>
			                                    <div class="con">
			                                        제19회 대한청각학회 학술대회, 대구, 경북의대 / <br>
			                                        제19회 대한청각학회 심포지움 - 보청기
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1984</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 18일</div>
			                                    <div class="con">
			                                        제18회 대한청각학회 학술대회, 서울, 연세의대 / <br>
			                                        제18회 대한청각학회 심포지움 - BERA (Brainstem Evoked Response Audiometry)
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1983 - 1985 -->
			            
			            <!-- s: 1981 - 1983 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1981 - 1983</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제9대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 이종담</li>
			                        <li><span>부회장</span> 유홍균</li>
			                        <li><span>총무</span> 전경명</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1983</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 6일</div>
			                                    <div class="con">
			                                        제17회 대한청각학회 학술대회, 부산, 코모도호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1982</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 8일</div>
			                                    <div class="con">
			                                        제16회 대한청각학회 학술대회, 서울, 고려의대 / <br>
			                                        제16회 대한청각학회 심포지움
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1981 - 1983 -->
			            
			            <!-- s: 1978 - 1981 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1978 - 1981</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제8대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 장인원</li>
			                        <li><span>부회장</span> 강주원</li>
			                        <li><span>총무</span> 김성남</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1981</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 2일</div>
			                                    <div class="con">
			                                        제15회 대한청각학회 학술대회, 광주, 전남의대 / <br>
			                                        제15회 대한청각학회 심포지움 - 소아난청의 진단과 치료
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1980</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 31일</div>
			                                    <div class="con">
			                                        제14회 대한청각학회 학술대회, 광주, 전남의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1979</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 26일</div>
			                                    <div class="con">
			                                        제13회 대한청각학회 학술대회, 서울, 가톨릭의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1978 - 1981 -->
			            
			            <!-- s: 1977 - 1978 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1977 - 1978</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제7대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김영명</li>
			                        <li><span>총무</span> 안경성</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1978</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 10일</div>
			                                    <div class="con">
			                                        제12회 대한청각학회 학술대회, 전주, 예수병원
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1977 - 1978 -->
			            
			            <!-- s: 1976 - 1977 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1976 - 1977</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제6대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김영명</li>
			                        <li><span>총무</span> 안경성</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1977</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 4일</div>
			                                    <div class="con">
			                                        제11회 대한청각학회 학술대회, 서울, 한양의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1976 - 1977 -->
			            
			            <!-- s: 1974 - 1976 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1974 - 1976</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제5대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 조진규</li>
			                        <li><span>총무</span> 이종담</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1976</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 5일</div>
			                                    <div class="con">
			                                        제10회 대한청각학회 학술대회, 대전, 충남의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1975</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 14일</div>
			                                    <div class="con">
			                                        제9회 대한청각학회 학술대회, 대구, 경북의대
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1974 - 1976 -->
			            
			            <!-- s: 1972 - 1974 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1972 - 1974</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제4대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 조진규</li>
			                        <li><span>총무</span> 이종담</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1974</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 25일</div>
			                                    <div class="con">
			                                        제8회 대한청각학회 학술대회, 인천, 기독회관
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1973</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">4월 21일</div>
			                                    <div class="con">
			                                        제7회 대한청각학회 학술대회, 전주, 예수병원 / <br>
			                                        제7회 대한청각학회 심포지움 - 외상성 고막천공
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1972 - 1974 -->
			            
			            <!-- s: 1970 - 1972 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1970 - 1972</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제3대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김홍기</li>
			                        <li><span>총무</span> 문일영</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1972</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 8일</div>
			                                    <div class="con">
			                                        제6회 대한청각학회 학술대회, 광주, 관광호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1971</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 6일</div>
			                                    <div class="con">
			                                        제5회 대한청각학회 학술대회, 경주, 다보호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1970 - 1972 -->
			            
			            <!-- s: 1968 - 1970 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1968 - 1970</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제2대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김홍기</li>
			                        <li><span>총무</span> 문일영</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1970</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 10일</div>
			                                    <div class="con">
			                                        제4회 대한청각학회 학술대회, 부산, 극동호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1969</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">6월 7일</div>
			                                    <div class="con">
			                                        제3회 대한청각학회 학술대회, 전주, 관광호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1968</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 7일</div>
			                                    <div class="con">
			                                        제2회 대한청각학회 학술대회, 광주, 관광호텔
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1968 - 1970 -->
			            
			            <!-- s: 1966 - 1967 -->
			            <div class="history-all-wrap">
			                <div class="sub-tit-wrap text-center">
			                    <h3 class="sub-tit">1966 - 1967</h3>
			                </div>
			                <div class="executive-list-conbox">
			                    <div class="tit">제1대</div>
			                    <ul class="conbox-list">
			                        <li><span>회장</span> 김홍기</li>
			                        <li><span>총무</span> 노관택</li>
			                    </ul>
			                </div>
			                <div class="history-wrap js-history-wrap">
			                    <div class="history-inner no-bar">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1967</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 7일</div>
			                                    <div class="con">
			                                        제1회 대한청각학회 학술대회, 대구, 경북대학교 강당
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                    <div class="history-inner last">
			                        <div class="history-bar js-bar"></div>
			                        <div class="history-conbox js-history-conbox">
			                            <strong class="year"><span>1966</span></strong>
			                            <ul class="history-con">
			                                <li>
			                                    <div class="date">5월 9일</div>
			                                    <div class="con">
			                                        대한청각학회 발기인대회 개최
			                                    </div>
			                                </li>
			                                <li>
			                                    <div class="date">5월 15일</div>
			                                    <div class="con">
			                                        ‘대한청각학회(The Korean Audiological Society)’ 발족 (최초 이비인후과 분과학회)
			                                    </div>
			                                </li>
			                            </ul>
			                        </div>
			                    </div>
			                </div>
			            </div>
			            <!-- //e: 1966 - 1967 -->
			        </div>
			        <!-- e:1966 - 2001 -->
			    </div>

			</div>
			<!-- //e:연혁 Type D -->
		</div>
	</article>
@endsection
