@extends("layouts.web-layout")

@section("contents")
	@include("layouts.include.sub-menu-wrap")

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include("about.tab")

			<div class="sub-tab-wrap">
			    <ul class="sub-tab-menu type3 js-tab-menu">
			        <li class="on"><a href="#n">제 21대  ~ 제 30대</a></li>
			        <li><a href="#n">제 1대(1996) ~ 제 20대</a></li>
			    </ul>
			</div>
			
			<!-- 제 21대  ~ 제 30대 -->
			<div class="sub-tab-con js-tab-con" style="display: block;">
			    <div class="sub-tit-wrap">
			        <h4 class="sub-contit">제 21대  ~ 제 30대</h4>
			    </div>
			    <div class="table-wrap">
			        <table class="cst-table">
			            <caption class="hide">제 21대  ~ 제 30대</caption>
			            <colgroup>
			                <col style="width: 25%;">
			                <col style="width: 25%;">
			                <col style="width: 25%;">
			                <col style="width: 25%;">
			            </colgroup>
			            <thead>
			                <tr>
			                    <th scope="col">구분</th>
			                    <th scope="col">회장</th>
			                    <th scope="col">총무</th>
			                    <th scope="col">감사</th>
			                </tr>
			            </thead>
			            <tbody>
			                <tr>
			                    <td class="bg-gray">제 21대</td>
			                    <td>박기현</td>
			                    <td>정연훈</td>
			                    <td>이상흔</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 22대</td>
			                    <td>김리석</td>
			                    <td>정원호</td>
			                    <td>이상흔</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 23대</td>
			                    <td>박철원</td>
			                    <td>이승환</td>
			                    <td>김리석</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 24대</td>
			                    <td>신시옥</td>
			                    <td>정종우</td>
			                    <td>박철원</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 25대</td>
			                    <td>홍성화</td>
			                    <td>이준호</td>
			                    <td>신시옥</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 26대</td>
			                    <td>정종우</td>
			                    <td>안중호</td>
			                    <td>홍성화</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 27대</td>
			                    <td>이승환</td>
			                    <td>임기정</td>
			                    <td>정종우</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 28대</td>
			                    <td>이준호</td>
			                    <td>박경호</td>
			                    <td>이승환</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 29대</td>
			                    <td>조창현</td>
			                    <td>문석균</td>
			                    <td>이준호</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 30대</td>
			                    <td>박경호</td>
			                    <td>박민현</td>
			                    <td>조창현</td>
			                </tr>
			            </tbody>
			        </table>
			    </div>
			</div>
			
			<!-- 제 1대(1996) ~ 제 20대 -->
			<div class="sub-tab-con js-tab-con" style="display: none;">
			    <div class="sub-tit-wrap">
			        <h4 class="sub-contit">제 1대(1996) ~ 제 20대</h4>
			    </div>
			    <div class="table-wrap">
			        <table class="cst-table">
			            <caption class="hide">제 1대(1996) ~ 제 20대</caption>
			            <colgroup>
			                <col style="width: 20%;">
			                <col style="width: 20%;">
			                <col style="width: 20%;">
			                <col style="width: 20%;">
			                <col style="width: 20%;">
			            </colgroup>
			            <thead>
			                <tr>
			                    <th scope="col">구분</th>
			                    <th scope="col">회장</th>
			                    <th scope="col">부회장</th>
			                    <th scope="col">총무</th>
			                    <th scope="col">간사/감사</th>
			                </tr>
			            </thead>
			            <tbody>
			                <tr>
			                    <td class="bg-gray">제 1대(1966)</td>
			                    <td>김흥기</td>
			                    <td>-</td>
			                    <td>노관택</td>
			                    <td>간사 : 김기령, 함태영, 문일영</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 2대</td>
			                    <td>김흥기</td>
			                    <td>-</td>
			                    <td>문영일</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 3대</td>
			                    <td>김흥기</td>
			                    <td>-</td>
			                    <td>문영일</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 4대</td>
			                    <td>조진규</td>
			                    <td>-</td>
			                    <td>이종담</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 5대</td>
			                    <td>조진규</td>
			                    <td>-</td>
			                    <td>이종담</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 6대</td>
			                    <td>김영명</td>
			                    <td>-</td>
			                    <td>안경성</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 7대</td>
			                    <td>김영명</td>
			                    <td>-</td>
			                    <td>안경성</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 8대</td>
			                    <td>장인원</td>
			                    <td>강주원</td>
			                    <td>김성남</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 9대</td>
			                    <td>이종담</td>
			                    <td>유홍균</td>
			                    <td>전경명</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 10대</td>
			                    <td>백준기</td>
			                    <td>김희남</td>
			                    <td>정명현</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 11대</td>
			                    <td>이원종</td>
			                    <td>김희남</td>
			                    <td>정명현</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 12대</td>
			                    <td>강주원</td>
			                    <td>-</td>
			                    <td>장혁순</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 13대</td>
			                    <td>서병도</td>
			                    <td>-</td>
			                    <td>장혁순</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 14대</td>
			                    <td>전경명</td>
			                    <td>-</td>
			                    <td>-</td>
			                    <td>-</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 15대</td>
			                    <td>송계원</td>
			                    <td>-</td>
			                    <td>서장수</td>
			                    <td>감사 : 서병도</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 16대</td>
			                    <td>김종선</td>
			                    <td>-</td>
			                    <td>장선오</td>
			                    <td>감사 : 전경명</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 17대</td>
			                    <td>황순재</td>
			                    <td>-</td>
			                    <td>임현오</td>
			                    <td>감사 : 송계원</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 18대</td>
			                    <td>김희남</td>
			                    <td>-</td>
			                    <td>이정학</td>
			                    <td>감사 : 이상흔</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 19대</td>
			                    <td>이상흔</td>
			                    <td>-</td>
			                    <td>홍남표</td>
			                    <td>감사 : 황순재</td>
			                </tr>
			                <tr>
			                    <td class="bg-gray">제 20대</td>
			                    <td>장선오</td>
			                    <td>-</td>
			                    <td>오승하</td>
			                    <td>감사 : 김희남</td>
			                </tr>
			            </tbody>
			        </table>
			    </div>
			</div>
		</div>
	</article>
@endsection
