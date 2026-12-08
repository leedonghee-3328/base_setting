# 레이어 구조 분석

이 저장소는 Laravel의 화면·컨트롤러·모델 옆에 서비스 계층을 두고, 컨트롤러는 요청을 받아 서비스로 넘기는 통로로 쓴다. 기능은 정상 동작한다. 비용은 실행 속도가 아니라, 한 기능이 지나는 파일과 그 파일이 HTTP에 묶여 있는 정도에 있다.

기준은 `.cursor/rules/core.mdc`, `controllers.mdc`, `services.mdc`, `models.mdc`, `blade.mdc`, `auth.mdc`, `config-features.mdc`와 그에 대응하는 컨트롤러·라우트다.

## 요청이 지나가는 길

| 계층 | 이 저장소에서 하는 일 |
|---|---|
| 라우트 | URL과 미들웨어. 화면 저장은 대개 `POST .../data` 하나. 로그인은 `POST /auth/login`. 단순 CRUD는 REST도 허용 |
| 컨트롤러 | 메뉴 키·설정 `view()->share()`, 서비스 메서드 호출. 규칙 예시는 반환값을 그대로 `return`. 관리자 회원 화면은 배열일 때 `view()`로 감쌈 |
| 서비스 | 검증, `case` 분기, 트랜잭션, 메일, 화면용 배열 또는 ajax JSON |
| 모델 | `setByData()`, 관계, 스코프. 가격·필수 서류처럼 설정으로 정해지는 판정은 static 메서드 |
| Blade | 출력. 쿼리와 `new Service()` 없음. 저장 구분은 `data-case`. 회원 폼은 `formCase`가 그 값을 채움 |

회원 목록은 `MemberController::index()`가 `MemberServices::indexService()`의 배열을 `view('admin.member.index', ...)`에 넘긴다. 엑셀은 같은 서비스가 파일 응답을 돌려주고 컨트롤러는 그대로 반환한다. 저장은 `data()`가 `dataAction()`으로 가고, `case`로 `user-update`, `pw-reset`이 갈린다.

규칙 예시(`controllers.mdc`)는 서비스 반환을 한 줄로 돌려준다. `MemberController`는 배열과 파일 응답을 컨트롤러에서 갈라 받는다. 규칙과 현재 관리자 화면이 여기서 다르다.

Laravel 기본 예제는 업무 판단을 컨트롤러에 둔다. 이 저장소는 그 판단을 서비스로 옮겼다. 컨트롤러가 짧은 것은 누락이 아니라 규칙이다.

## 이 구조가 맞는 이유

화면이 ajax로 저장된다. 폼은 `data-case`를 붙이고 `callAjax`로 `data` URL에 보낸다. 업무 실패는 `buildAlert()` JSON이다. DB 예외는 그대로 올라가고, CSRF·403은 `abort()`다. `notFoundRedirect()`는 JSON을 돌려주지 않고 `abort(543)`으로 끝낸다.

alert·redirect·reload를 만드는 메서드는 `AppServices`에 있다. 서비스 계층이 있어서가 아니라, 그 공용 헬퍼를 서비스가 쓰기 때문이다. 베이스 컨트롤러나 트레이트에 두어도 컨트롤러가 같은 응답을 만들 수 있다. 지금 구조에서는 서비스가 그 헬퍼를 호출한다.

쓰기는 대부분 `runTransaction()`을 탄다. 그 메서드로 표현되지 않는 경우만 `transaction()` / `dbCommit()` / `dbRollback()`을 직접 쓴다. 메일은 커밋 다음에 보낸다.

컨트롤러가 짧아서 메뉴 키와 설정 공유가 업무 규칙과 섞이지 않는다. `MemberController`는 생성자에서 `userConfig`와 `main_key`만 공유한다.

모델 대입은 `setByData()`라서 `$fillable`로 요청 컬럼이 그대로 들어가지 않는다. 가격·카테고리·권한처럼 설정으로 정해지는 값은 모델 static이 단일 기준이다. 서비스에 같은 계산을 다시 두지 않는다. 파일 처리 `handleFiles()`도 모델에 둘 수 있다.

새 사이트가 이 템플릿을 복제할 때 모양은 같다. 목록은 `{action}Service()`, 저장은 대개 `dataAction()`이다.

## 비효율이라고 보기 어려운 것

요청마다 컨트롤러에서 서비스를 한 번 더 호출하는 비용은 조회·저장 앞에 없다. 느려지는 지점은 쿼리, 메일, 결제사 통신이다.

컨트롤러 PHP는 24개, 서비스 PHP는 33개다. 기반 컨트롤러와 이니시스 유틸이 포함된다. 서비스가 더 많은 이유는 결제·메일처럼 화면 없이 쓰는 클래스가 있기 때문이다. 파일 수 차이는 계층을 나눈 결과다.

## 실제로 생기는 비용

### 서비스가 HTTP에 묶인다

서비스 메서드는 `Request`를 받고 `returnJsonData()`, `buildAlert()`를 반환한다. 화면 데이터와 HTTP 응답이 같은 클래스에 있다. 콘솔이나 큐에서 같은 저장을 부르려면 요청 객체가 필요하다.

규칙은 서비스의 세션·쿠키 조작을 금지한다. 코드는 그 규칙을 지키지 않는 곳이 있다. 결제 주문(`pg.order`), 가입 동의(`join_agree`), 캡차가 `session()`을 직접 읽고 쓴다. 그래서 배치로 옮길 때 막히는 것은 요청 객체와, 규칙과 달리 남아 있는 세션 접근이다.

`checkUrl()`은 현재 요청 주소로 `web` / `admin` / `api`를 가른다. 서비스에서는 쿼리 로그 제목의 「관리자 / 사용자」 구분에 쓰인다. 모델 규칙은 HTTP를 금지하면서도 `setByData()` 예시에서 `checkUrl() == 'admin'`으로 관리자 입력을 가른다. 규칙 자체가 여기서 충돌한다. 실제 모델 중 `Board::permissionCheck()`가 `checkUrl()`로 권한을 본다.

### `data` URL 하나가 두 번째 라우터가 된다

대부분의 화면 저장은 `data` 하나고, 동작은 `case`가 고른다. 로그인은 이 안으로 넣지 않고 `POST /auth/login`이다. `auth.data`에는 저장 외에 `uid-check`, `email-check`, `captcha-compare`도 있다. 단순 CRUD는 규칙이 REST를 허용한다.

`case` 문자열은 Blade `data-case`와 서비스 `match`가 같아야 한다. 회원 폼은 `formCase`가 `data-case`를 만든다. 규칙 문장은 `data-case`라는 속성명 대신, 바꿀 때 그 문자열을 `rg`로 찾으라고 한다. 한쪽만 바꾸면 라우트 목록에는 안 보이고 `default => notFoundRedirect()`로 빠진다. 자동 테스트가 없고 배포는 운영에 바로 반영되므로, 불일치는 수동 검색이나 화면 확인으로만 보인다.

미들웨어는 URL에 한 번 붙는다. `auth.data`는 `auth.check` 밖에 있다. 비로그인 가입·아이디 찾기와 로그인 뒤의 `user-modify`가 같은 주소다. 이 주소에 로그인 미들웨어를 걸면 가입과 찾기가 막힌다. `userModifyServices()`는 요청의 `sid`로 회원을 찾아 저장하고, 로그인한 회원과 `sid`가 같은지 보지 않는다. 관리자 `member.data`는 관리자 그룹의 `auth.check` 안에 있지만, `pw-reset`과 `user-update`는 그 주소 안에서만 갈린다.

### 자원당 서비스가 커진다

한 서비스에 목록, 팝업, 엑셀, 여러 저장 `case`가 모인다. `MemberServices` 554줄, `FeeServices` 387줄, `BoardServices` 337줄이다. 규칙의 300줄은 한도라기보다 가이드다. 컨트롤러가 얇아진 만큼 변경이 서비스 파일로 몰린다.

### 반환 형태가 섞인다

`indexService()`는 배열이라 `MemberController`가 `view()`로 감싼다. 엑셀은 같은 메서드가 파일 응답을 돌려주고 컨트롤러는 그대로 반환한다. `dataAction()`은 alert JSON을 돌려주거나, 가드와 `default`에서 `notFoundRedirect()`로 `abort(543)` 한다. ajax가 아닌 요청이면 그 abort 전에 flash에 이동 정보가 담긴다. ajax면 그 이동 정보를 지운 뒤 abort 한다. 메서드 시그니처만 보고 결과를 알 수 없다.

규칙 예시대로라면 서비스가 뷰까지 반환하고 컨트롤러는 그대로 돌려준다. 관리자 회원 컨트롤러는 그렇게 하지 않는다. 응답 종류가 섞인 이유는 서비스 계층 자체가 아니라, 한 메서드가 배열·파일·JSON·abort를 같이 내기 때문이다.

### 생성자가 컨테이너를 잘 쓰지 않는다

`MemberController`는 `(new MemberServices())`로 만든다. 서비스 교체와 테스트 대역이 어렵다. 규칙의 표준 예시는 생성자 주입이고, 프로젝트 관례 예시는 `new`다. 기존 컨트롤러를 손대는 김에 주입으로 바꾸지 말라는 뜻이지, 주입이 금지된 것은 아니다. 서비스끼리 호출도 `(new MailRealSendServices())`처럼 `new`를 쓴다.

### 검증이 프레임워크 기본 흐름 밖에 있다

FormRequest가 없다. 서비스의 `Validator::make()`과 `check{Noun}()`가 검사하고, 화면은 제출 전에 한 번 더 검사한다. ajax alert에는 맞다. 같은 규칙을 다른 진입점에서 쓰려면 서비스 메서드를 그대로 부르거나 검사를 복사해야 한다.

## 세 가지 배치

| | 컨트롤러에 로직 | 이 저장소 | 얇은 컨트롤러 + 서비스, FormRequest는 유지 |
|---|---|---|---|
| 한 기능의 위치 | 컨트롤러 메서드 | 서비스 private 메서드 | 서비스 또는 액션 클래스 |
| 쓰기 URL | `store`, `update`, `destroy` | 대개 `data` + `case`. 로그인은 별도 | 동작마다 URL |
| 실패 | ValidationException, abort | 업무 실패는 `buildAlert()`. 없는 주소는 `abort(543)` | 업무 실패는 그대로 두고 URL은 나눌 수 있음 |
| 입력 검사 | FormRequest | 서비스 + 화면 스크립트 | FormRequest 또는 서비스 가드 |
| 모델 대입 | `$fillable` | `setByData()` + 설정 판정 static | 같음 |
| 잘 맞는 경우 | REST, 서버 렌더 폼 | 기존 ajax 폼, 관리자 팝업 | ajax를 유지하면서 권한을 URL에 두고 싶을 때 |
| 커질 때 | 컨트롤러가 비대해짐 | 서비스가 비대해짐 | 액션을 나누면 파일은 늘고 한 파일은 작아짐 |

위 표의 가운데 열 비용은 서비스 계층이 있어서가 아니라, 서비스를 `Request`와 `case` 분기에 묶어 구현해서 생긴다. 오른쪽 열은 컨트롤러를 다시 두껍게 만들지 않고도 `data` URL을 나눌 수 있다는 뜻이다.

## 유지할 때 지킬 경계

- 컨트롤러에는 메뉴 키, 설정 공유, 서비스 호출을 둔다. 새 코드는 서비스 반환을 그대로 돌려준다. 배열을 `view()`로 감싸는 관리자 화면은 지금 코드의 예외다.
- `dataAction()`의 `match`에는 호출만 둔다. 조건은 `case` 메서드로 보낸다.
- 가드는 트랜잭션 시작 전에 돌린다. 메일은 커밋 다음에 보낸다.
- 설정으로 정해지는 금액·필수 여부·권한은 모델 static에 둔다. 오류 응답, 트랜잭션, 승인 처리, 메일은 서비스에 둔다.
- `case`를 바꾸면 Blade의 `data-case`와 `formCase`를 같은 변경에서 맞춘다.

구조를 바꿀 신호는 속도가 아니다. 같은 서비스가 화면 응답과 배치 저장을 같이 맡거나, 한 URL의 `case`가 서로 다른 권한을 요구할 때다. `auth.data`가 이미 가입·중복 확인·찾기·회원정보 수정을 같이 담는다. 그때 저장 메서드를 요청 없는 클래스로 빼고, HTTP를 받는 쪽은 응답만 감싸면 된다. 컨트롤러를 다시 두껍게 만들 이유는 없다.
