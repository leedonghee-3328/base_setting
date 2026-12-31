# base_setting

**Laravel 12 · PHP 8.2+ · jQuery/AJAX · MySQL 기반 오프라인 배포용 공통 템플릿**

이미지 경로·메뉴·회비·결제사·학술행사 설정값만 바꾸면 어느 사이트에나 바로 적용할 수 있도록 화면·기능·개발 규칙을 공통화한 템플릿입니다. 국내·국제 학술대회 사이트의 신규 구축과 단독 유지보수에 적용해 왔습니다.

| 구분 | 내용 |
|---|---|
| 기존 | 사이트마다 구조를 새로 잡아 구축에 **2~3주** 소요 |
| 개선 | 설정 주도 공통 템플릿으로 **사이트 구축 1주일 이내**로 단축 |
| 배포 | `vendor` 포함 — 인터넷이 없는 서버에도 Composer 없이 설치 (Node.js·npm 빌드 불필요) |

## 핵심 성과

- **설정 주도 표준화** — 사이트별 차이는 `config/site/*`(사이트 정보, 게시판, 메뉴, 회비, 결제사, 학술행사)로 분리하고 코드는 공통으로 유지
- **계층 분리 아키텍처** — Controller는 요청 위임만, Service는 검증·트랜잭션·결제·메일, Model은 `setByData()` 대입과 설정 판정 static을 담당. 구조는 `docs/layer-structure-report.md`에 분석·문서화
- **멀티 PG 지원** — `.env`의 `PAYMENT_DRIVER` 하나로 이니시스·KCP·토스페이먼츠·나이스페이 전환
- **Cursor 규칙 표준화** — `.cursor/rules`의 코딩·아키텍처 규칙과 `.cursor/skills`로 계층별 작성 규칙을 고정해 새 사이트에서도 같은 구조가 유지되도록 함

## 기술 스택

- **Backend** — PHP 8.2+, Laravel 12, MySQL/MariaDB
- **Frontend** — Blade, jQuery 3.7.1, AJAX, TinyMCE, DataTables, Select2, Flatpickr, FullCalendar, Handsontable, Plupload, Toastr, SweetAlert2, CryptoJS (`public/assets`, `public/plugins` 정적 자산)
- **주요 패키지** — `maatwebsite/excel`, `spatie/simple-excel`(엑셀), `mews/purifier`(HTML 정화), `jenssegers/agent`(기기 판별), `phpoffice/phpword`, `laravel/sanctum`, `guzzlehttp/guzzle`
- **개발 도구** — Cursor, PHPUnit 11, Laravel Pint, Laravel Debugbar, Laravel Pail

## 아키텍처

```text
요청 → Route (요청 주소로 web / admin / api 그룹 분기)
     → Middleware (cryptoDecrypt · XSS.defense · counter · auth.check · board.check · workshop.check)
     → Controller (메뉴 키·설정 공유, Service 한 번 호출 후 반환)
     → Service (검증 · case 분기 · 트랜잭션 · 결제 · 메일 · 응답 생성)
     → Model (setByData() 대입, 설정 판정 static, scope)
     → Blade (출력만 — 쿼리·서비스 생성 없음)
```

- **저장 요청 패턴** — 화면 저장은 `POST .../data` 하나로 모으고, 폼의 `data-case` 값으로 `Service::dataAction()`의 동작을 분기합니다. 로그인만 별도 `POST /auth/login`을 사용합니다.
- **업무 실패 응답** — business 예외를 던지지 않고 `buildAlert()` JSON을 반환하며, 잘못된 주소·없는 레코드는 `notFoundRedirect()`(커스텀 543 처리)로 보냅니다.
- **트랜잭션** — 쓰기는 `runTransaction()`으로 묶고, 메일 발송은 커밋 이후에 실행합니다.
- **AJAX 암복호화** — 프론트 CryptoJS와 서버 `CryptoDecrypt` 미들웨어가 `.env`의 `CRYPTO_PASSPHRASE`를 공유합니다.
- **XSS 방어** — `XSS.defense` 미들웨어에서 `mews/purifier`로 HTML을 정화합니다.

## 주요 기능 (실제 코드 기준)

- **회원** — 3단계 가입, 로그인/로그아웃, 아이디·비밀번호 찾기, 아이디·이메일 중복확인, 캡차. 마이페이지(정보 수정, 비밀번호 변경, 학술대회 참석현황·영수증, 책갈피, 회원 탈퇴)
- **게시판** — `config/site/board/{code}.php` 설정 파일과 뷰 폴더만으로 게시판 추가(`notice`, `photo`, `event-schedule`). 공지, 팝업(롤링), 비밀글, 카테고리, 파일 업로드(Plupload + TinyMCE), 댓글, 좋아요, 조회 로그
- **학술대회(행사)** — `event/{code}` 아래 행사 소개·인사말·프로그램·약도, 참가 등록(안내 → 작성 → 미리보기 → 검색 → 결과 → 완료 → 영수증), 초록 제출(작성 → 검색 → 결과 → 완료), 무통장입금·카드 결제. 행사 코드별 화면 분리(`resources/views/event/{code}`)
- **관리자** — 메인, 회원 관리(엑셀), 회비 관리(엑셀·영수증·메일 재발송), 메일 발송(회원등급·주소록·테스트 발송, 주소록·템플릿, 발송 상태 관리), 학술대회 관리(등록·초록·영수증·메일 재발송·메모), 접속 통계
- **결제(PG)** — 이니시스 / KCP / 토스페이먼츠 / 나이스페이. PG별 테스트·실결제 모드를 `.env`로 전환하며, PG 결과 콜백은 CSRF 예외로 처리
- **메일** — 관리자 메일 발송, WiseU(SQL Server) 실시간 발송 연동(선택), 개발 환경에서 실제 수신자 대신 지정 주소로만 발송하는 `MAIL_DEV_RECEIVER`
- **엑셀** — 회원·회비·참가등록·초록·참가신청 등 대량 다운로드 (`app/Exports`, `AbstractExcel` 공통 처리)
- **운영·통계** — 접속 카운터, 유입 경로·검색어·OS·Agent 통계, 쿼리 로그(`QueryLog`)

## 디렉터리 구조

```text
app/
  Console/Commands/      # MakeServiceCommand — 서비스 클래스 생성 명령
  Exports/               # 엑셀 다운로드 (회원·회비·등록·초록 등)
  Helper/                # CommonHelper, SiteHelper — 공용 헬퍼
  Http/Controllers/      # Admin / Auth / Board / Conference / Mypage / Main / Kcp / Nicepay / Toss ...
  Http/Middleware/Site/  # AuthCheck, BoardCheck, Counter, CryptoDecrypt, ViewShareMenu, WorkshopCheck, XSSDefense
  Models/                # Board, Conference, ConferenceRegistration, ConferenceAbstract, Fee, MailList, User ...
  Services/              # 기능별 서비스 계층 (Admin, Auth, Board, Conference, Mypage, Inicis, Kcp, Nicepay, Toss ...)
config/site/             # 사이트별 설정 (app, conference, fee, mail, payment, PG, 게시판, 메뉴, 통계 등)
database/migrations/     # 스키마 (게시판, 메일, 학술대회 등)
docs/layer-structure-report.md   # 레이어 구조 분석 문서
.cursor/
  rules/                 # Cursor 코딩·아키텍처 규칙
  skills/                # review-laravel, site-board
public/assets, public/plugins    # 정적 프론트 자산
resources/views/         # Blade 화면 (admin, auth, board, event, mypage 등)
routes/                  # web, admin, common, api
```

## 개발 표준 (Cursor 규칙·문서화)

- `.cursor/rules/core.mdc`(`alwaysApply: true`) — 운영 서버에 즉시 반영되는 것을 전제로 한 변경 검토 절차, 레이어 책임, 에러 처리 반환 패턴, 네이밍 규칙
- 레이어별 규칙 — `controllers.mdc`(얇은 컨트롤러), `services.mdc`(dataAction·검증·트랜잭션), `models.mdc`(setByData·SSoT static), `blade.mdc`, `config-features.mdc`(게시판·메뉴·메일 템플릿), `auth.mdc`, `html-imagemap.mdc`
- 네이밍 — Controller `{Resource}Controller`, Service `{Resource}Services`, Config `config/site/{feature}.php`, View `{feature}/{code}/{action}`, Route `{feature}.{action}`
- 규칙 — `env()`는 config 파일 밖에서 금지, `$fillable` 대신 `setByData()`로 대입, 업무 실패는 `buildAlert()` 반환
- `.cursor/skills` — `review-laravel`(Laravel 코드 리뷰 체크리스트), `site-board`(설정 기반 게시판 추가 절차)
- `docs/layer-structure-report.md` — 요청이 지나가는 길, 계층별 책임, 실제 비용(서비스의 HTTP 결합, `data` URL의 `case` 분기 등)과 유지보수 경계를 정리한 구조 분석 문서

## 요구 사항

- PHP 8.2 이상
- MySQL 또는 MariaDB
- PHP 확장: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `zip`, `gd`, `curl`
- WiseU(SQL Server) 연동을 쓸 때만 `pdo_sqlsrv`

프론트 자산은 `public/assets`, `public/plugins`에 들어 있습니다. Node.js나 npm 빌드는 필요 없습니다.

## 설치

1. 저장소를 받습니다.

```bash
git clone https://github.com/movehee/base_setting.git
```

인터넷이 없으면 GitHub에서 받은 zip을 복사해도 됩니다. `composer install`은 실행하지 않습니다.

2. 환경 파일을 만듭니다.

```bash
cp .env.example .env
```

Windows에서는 `.env.example`을 `.env`로 복사합니다.

3. `.env`를 채웁니다.

- `APP_URL`은 끝에 `/` 없이 적습니다. 예: `http://example.com`
- `DB_*`에 MySQL 접속 정보를 넣습니다.
- `CRYPTO_PASSPHRASE`는 사이트마다 다른 값으로 바꿉니다. 화면의 ajax 암호화와 서버 복호화가 이 값을 같이 씁니다.
- `MASTER_PW`는 프로젝트마다 바꿉니다.
- `PAYMENT_DRIVER`로 사용할 카드 결제사(`inicis`, `kcp`, `toss`, `nicepay`)를 고르고, 해당 결제사의 상점 정보를 같은 `.env`에 넣습니다.
- WiseU를 쓰지 않으면 `DB_*_WISEU`는 비워 둡니다.

4. 애플리케이션 키를 만듭니다.

```bash
php artisan key:generate
```

5. 저장소 링크와 마이그레이션을 실행합니다.

```bash
php artisan storage:link
php artisan migrate
```

6. `storage`와 `bootstrap/cache`에 웹 서버 쓰기 권한을 줍니다.

7. 웹 서버 document root를 `public`으로 지정합니다.

## 기본 관리자

마이그레이션이 `users`에 계정을 하나 만듭니다.

- 아이디: `webmaster`
- 비밀번호: `password`

설치 후 바로 바꿉니다.

## 알아 둘 점

- jQuery는 로컬 `public/assets/js/jquery-3.7.1.min.js`를 씁니다. 사용자, 관리자, 학술행사 화면이 이 파일을 로드합니다.
- 우편번호 스크립트는 카카오 CDN `https://t1.kakaocdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js`를 씁니다. 주소 검색은 카카오 서버가 필요합니다. 호출 객체 이름은 카카오가 유지하는 `daum.Postcode`입니다.
- 카드 결제는 `.env`의 `PAYMENT_DRIVER`로 `inicis`, `kcp`, `toss`, `nicepay` 중 하나를 고릅니다. 선택한 결제사 서버를 호출합니다.
- TinyMCE emoticons 플러그인은 에디터 설정에 포함되어 있지 않습니다. 켜면 이모지 이미지를 외부에서 받을 수 있습니다.
- `php artisan route:list`는 웹 라우트만 보여 줍니다. 관리자 라우트는 요청 주소가 관리자 URL일 때만 등록됩니다.
- 테이블 주석(`ALTER TABLE ... comment`)은 MySQL에서만 실행됩니다.
- `getsolaris/laravel-make-service`는 Laravel 12와 맞지 않아 넣지 않았습니다.
