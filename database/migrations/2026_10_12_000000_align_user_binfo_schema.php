<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlignUserBinfoSchema extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('user_binfo')) {
            $this->createUserBinfo();
        } else {
            $this->normalizeBirthday();
            $this->normalizeYears();
            $this->alignColumns();
        }

        $this->addIndexes();
    }

    public function down()
    {
    }

    private function createUserBinfo()
    {
        Schema::create('user_binfo', function (Blueprint $table) {
            $table->id('sid');
        });

        $parts = [];
        foreach ($this->columnDdls() as $name => $ddl) {
            $parts[] = "ADD `$name` $ddl";
        }

        DB::statement('ALTER TABLE `user_binfo` ' . implode(', ', $parts));
    }

    private function alignColumns()
    {
        $parts = [];
        foreach ($this->columnDdls() as $name => $ddl) {
            if (Schema::hasColumn('user_binfo', $name)) {
                $parts[] = "MODIFY `$name` $ddl";
            } else {
                $parts[] = "ADD `$name` $ddl";
            }
        }

        if (!empty($parts)) {
            DB::statement('ALTER TABLE `user_binfo` ' . implode(', ', $parts));
        }
    }

    private function normalizeBirthday()
    {
        if (!Schema::hasColumn('user_binfo', 'birthday')) {
            return;
        }

        $type = $this->dataType('birthday');
        if ($type == 'date') {
            return;
        }

        DB::statement("
            UPDATE `user_binfo`
            SET `birthday` = DATE_FORMAT(STR_TO_DATE(`birthday`, '%Y%m%d'), '%Y-%m-%d')
            WHERE `birthday` REGEXP '^[0-9]{8}$'
        ");

        DB::statement("
            UPDATE `user_binfo`
            SET `birthday` = NULL
            WHERE `birthday` IS NOT NULL
              AND `birthday` <> ''
              AND STR_TO_DATE(`birthday`, '%Y-%m-%d') IS NULL
        ");
    }

    private function normalizeYears()
    {
        foreach (['license_year', 'special_year', 'bachelor_year', 'master_year', 'doctor_year'] as $column) {
            if (!Schema::hasColumn('user_binfo', $column)) {
                continue;
            }

            $type = $this->dataType($column);
            if (!in_array($type, ['varchar', 'char', 'text', 'mediumtext'], true)) {
                continue;
            }

            DB::statement("
                UPDATE `user_binfo`
                SET `$column` = NULL
                WHERE `$column` IS NOT NULL
                  AND `$column` NOT REGEXP '^[0-9]{1,4}$'
            ");
        }
    }

    private function addIndexes()
    {
        $dup = DB::table('user_binfo')
            ->select('uid')
            ->groupBy('uid')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($dup) {
            throw new RuntimeException('user_binfo.uid 중복이 있어 UNIQUE 인덱스를 만들 수 없습니다.');
        }

        if (!$this->indexExists('user_binfo_uid_unique')) {
            Schema::table('user_binfo', function (Blueprint $table) {
                $table->unique('uid', 'user_binfo_uid_unique');
            });
        }

        $indexes = [
            'user_binfo_email_index' => 'email',
            'user_binfo_license_number_index' => 'license_number',
            'user_binfo_confirm_yn_index' => 'confirm_yn',
            'user_binfo_level_index' => 'level',
        ];

        foreach ($indexes as $name => $column) {
            if ($this->indexExists($name)) {
                continue;
            }

            Schema::table('user_binfo', function (Blueprint $table) use ($name, $column) {
                $table->index($column, $name);
            });
        }
    }

    private function columnDdls(): array
    {
        return [
            'uid' => "VARCHAR(255) NOT NULL COMMENT 'ID'",
            'password' => "VARCHAR(255) NOT NULL COMMENT '비밀번호'",
            'is_admin' => "VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT '관리자 유무'",
            'gubun' => "VARCHAR(10) NULL DEFAULT NULL COMMENT '희망 회원구분. 부모+세부 (A1, B2). 부모 A=정회원 B=준회원'",
            'level' => "VARCHAR(10) NOT NULL DEFAULT 'W' COMMENT '확정 회원등급'",
            'email' => "VARCHAR(255) NOT NULL COMMENT '이메일'",
            'name_kr' => "VARCHAR(255) NOT NULL COMMENT '이름(한글)'",
            'name_eng' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '이름(영문)'",
            'license_number' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '면허번호'",
            'license_year' => "SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT '면허 취득년도'",
            'special_number' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '전문의번호'",
            'special_year' => "SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT '전문의 취득년도'",
            'birthday' => "DATE NULL DEFAULT NULL COMMENT '생년월일'",
            'sex' => "VARCHAR(1) NULL DEFAULT NULL COMMENT '성별(M:남,F:여)'",
            'phone' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '휴대폰번호'",
            'position' => "VARCHAR(10) NULL DEFAULT NULL COMMENT '직책'",
            'position_etc' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '직책 기타'",
            'company' => "VARCHAR(10) NULL DEFAULT NULL COMMENT '근무처 구분'",
            'company_name' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '근무처명'",
            'company_zipcode' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '근무처 우편번호'",
            'company_address' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '근무처 주소'",
            'company_tel' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '근무처 전화번호'",
            'company_fax' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '근무처 팩스번호'",
            'home_zipcode' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '자택 우편번호'",
            'home_address' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '자택 주소'",
            'home_tel' => "VARCHAR(50) NULL DEFAULT NULL COMMENT '자택 전화번호'",
            'mail_pickup' => "VARCHAR(1) NULL DEFAULT 'C' COMMENT '우편물 수령지(C:근무처, H:자택)'",
            'bachelor_university' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '학사 대학교'",
            'bachelor_depart' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '학사 학과'",
            'bachelor_status' => "VARCHAR(1) NULL DEFAULT NULL COMMENT '학사 수료여부'",
            'bachelor_year' => "SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT '학사 학년'",
            'master_university' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '석사 대학교'",
            'master_depart' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '석사 학과'",
            'master_status' => "VARCHAR(1) NULL DEFAULT NULL COMMENT '석사 수료여부'",
            'master_year' => "SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT '석사 학년'",
            'doctor_university' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '박사 대학교'",
            'doctor_depart' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '박사 학과'",
            'doctor_status' => "VARCHAR(1) NULL DEFAULT NULL COMMENT '박사 수료여부'",
            'doctor_year' => "SMALLINT UNSIGNED NULL DEFAULT NULL COMMENT '박사 학년'",
            'origin_school' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '출신학교'",
            'final_degree' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '최종학위'",
            'major' => "VARCHAR(255) NULL DEFAULT NULL COMMENT '전공'",
            'experience' => "TEXT NULL DEFAULT NULL COMMENT '경력'",
            'interest' => "TEXT NULL DEFAULT NULL COMMENT '관심분야'",
            'sms_yn' => "VARCHAR(1) NULL DEFAULT 'N' COMMENT 'SMS 수신'",
            'mail_yn' => "VARCHAR(1) NULL DEFAULT 'N' COMMENT '안내 메일 수신'",
            'unique_yn' => "VARCHAR(1) NULL DEFAULT 'N' COMMENT '고유식별번호 동의'",
            'search_yn' => "VARCHAR(1) NULL DEFAULT 'N' COMMENT '회원 검색 동의'",
            'confirm_yn' => "VARCHAR(1) NULL DEFAULT 'N' COMMENT '회원 승인'",
            'signup_yn' => "VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT '가입 완료 여부'",
            'del_request' => "VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT '탈퇴 요청'",
            'imsi_password' => "VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT '임시 비밀번호 여부'",
            'created_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '생성일'",
            'updated_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '수정일'",
            'password_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '비밀번호 변경 시간'",
            'deleted_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '삭제일'",
            'login_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '최근 로그인'",
            'del_request_at' => "TIMESTAMP NULL DEFAULT NULL COMMENT '탈퇴 요청일'",
        ];
    }

    private function dataType(string $column): ?string
    {
        $row = DB::selectOne(
            'SELECT DATA_TYPE AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['user_binfo', $column]
        );

        return $row->t ?? null;
    }

    private function indexExists(string $name): bool
    {
        $row = DB::selectOne(
            'SELECT 1 AS ok FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            ['user_binfo', $name]
        );

        return !empty($row);
    }
}
