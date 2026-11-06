<?php

namespace App\Http\Controllers\Board;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Services\Board\BoardServices;
use Illuminate\Http\Request;

class BoardController extends Controller
{
	private $boardServices;

	private $boardConfig;

	public function __construct()
	{
		$code = request()->code ?? '';
		$this->boardConfig = Board::getBoardConfig($code);
		$this->boardServices = new BoardServices();

		view()->share([
			'boardConfig' => $this->boardConfig,
			'useConfig' => $this->boardConfig['use'] ?? [],
			'main_key' => $this->boardConfig['main_key'] ?? '',
			'sub_key' => $this->boardConfig['sub_key'] ?? '',
			'code' => $code,
		]);
	}

	public function index(Request $request)
	{
		return view("{$this->boardConfig['view_path']}.{$this->boardConfig['skin']}.index", $this->boardServices->listService($request));
	}

	public function view(Request $request)
	{
		return view("{$this->boardConfig['view_path']}.{$this->boardConfig['skin']}.view", $this->boardServices->viewService($request));
	}

	public function upsert(Request $request)
	{
		return view("{$this->boardConfig['view_path']}.{$this->boardConfig['skin']}.upsert", $this->boardServices->upsertService($request));
	}

	public function data(Request $request)
	{
		return $this->boardServices->dataAction($request);
	}
}
