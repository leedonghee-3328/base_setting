<?php

use App\Models\Board;

$code = 'branch';

return [
	'code' => $code,
	'skin' => 'branch',
	'name' => '지회 게시판',
	'subject' => '제목',
	'directory' => "/board/{$code}",
	'view_path' => 'board',
	'popup_style' => 'rolling',
	'popup_width' => 600,
	'popup_height' => 700,
	'paginate' => 10,
	'notice_paginate' => 10,
	'comment_paginate' => 20,
	'options' => [
		'date_type' => [Board::DATE_D => '하루', Board::DATE_L => '장기'],
		'use_hide' => [Board::ENUM_N => '공개', Board::ENUM_Y => '비공개'],
		'use_main' => [Board::ENUM_Y => '노출', Board::ENUM_N => '미노출'],
		'use_popup' => [Board::ENUM_Y => '사용', Board::ENUM_N => '미사용'],
		'use_notice' => [Board::ENUM_Y => '사용', Board::ENUM_N => '미사용'],
		'use_secret' => [Board::ENUM_Y => '사용', Board::ENUM_N => '미사용'],
		'popup_skin' => ['none' => '없음', 'A' => 'TYPE A', 'B' => 'TYPE B', 'C' => 'TYPE C'],
		'popup_select' => ['1' => '공지 내용과 동일', '2' => '팝업 내용 새로 작성'],
		'popup_detail' => [Board::ENUM_N => '설정안함', Board::ENUM_Y => '설정함'],
	],
	'permission' => [
		Board::PERMISSION_WRITE => [],
		Board::PERMISSION_VIEW => [],
		Board::PERMISSION_LIST => [],
	],
	'use' => [
		'login' => false,
		'writer' => true,
		'main' => true,
		'notice' => true,
		'subject' => true,
		'link' => false,
		'hide' => true,
		'popup' => true,
		'secret' => false,
		'gubun' => false,
		'category' => true,
		'date' => false,
		'place' => false,
		'thumbnail' => false,
		'file' => false,
		'plupload' => true,
		'heart' => false,
		'content' => true,
		'email' => false,
		'reply' => false,
		'comment' => false,
	],
	'gubun' => [
		'name' => '구분',
		'type' => 'select',
		'item' => [
			1 => 'g1',
			2 => 'g2',
		],
	],
	'category' => [
		'name' => '카테고리',
		'type' => 'radio',
		'item' => [
			1 => '서울지회',
			2 => '경기,인천지회',
			3 => '대구,경북지회',
			4 => '강원지회',
			5 => '전북지회',
			6 => '부산,경남지회',
			7 => '광주,전남지회',
		],
	],
	'date' => [
		'name' => '행사일정',
	],
	'file' => [
		1 => [
			'name_field' => 'file1_filename',
			'path_field' => 'file1_filepath',
			'name' => '파일1',
		],
	],
	'thumbnail' => [
		'name_field' => 'thumbnail_filename',
		'path_field' => 'thumbnail_filepath',
		'name' => '썸네일',
	],
	'search' => [
		'subject/content' => '제목 + 내용',
		'subject' => '제목',
		'content' => '내용',
		'writer' => '작성자',
	],
	'main_key' => 'M6',
	'sub_key' => 'S3',
];
