# base_setting

Laravel 12 기본 템플릿입니다. `vendor`가 포함되어 있어서, 인터넷이 없는 서버에서도 Composer 없이 설치할 수 있습니다.

## 요구 사항

- PHP 8.2 이상
- MySQL 또는 MariaDB
- PHP 확장: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `zip`, `gd`, `curl`
- WiseU(SQL Server) 연동을 쓸 때만 `pdo_sqlsrv`

프론트 자산은 `public/assets`, `public/plugins`에 들어 있습니다. Node.js나 npm 빌드는 필요 없습니다.

## 설치

1. 저장소를 받습니다.

```bash
git clone https://github.com/leedonghee-3328/base_setting.git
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
