<?php

namespace App\Services;

use App\Models\Board;
use App\Models\BoardFile;
use App\Models\MailFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;

class CommonServices extends AppServices
{
	public function filenameRegx(string $filename): string
	{
		$filename = preg_replace('/[\\\\\/:*?"<>|\x00-\x1F]/u', ' ', $filename);
		$filename = preg_replace('/\s+/', ' ', $filename);
		$filename = rtrim(trim($filename), '. ');

		return mb_strimwidth($filename, 0, 255, '', 'UTF-8');
	}

	public function fileUploadService($file, string $directory)
	{
		$uploadDirectory = 'uploads/' . trim($directory, '/');
		$extension = $file->getClientOriginalExtension();
		$saveName = now()->timestamp . '_' . Str::random(10) . '.' . $extension;
		$originalName = $this->filenameRegx($file->getClientOriginalName());
		$uploadPath = '/storage/' . $file->storeAs($uploadDirectory, $saveName, 'public');

		return [
			'original_name' => $originalName,
			'upload_path' => $uploadPath,
			'filename' => $originalName,
			'realfile' => $uploadPath,
		];
	}

	public function fileDownloadService(Request $request)
	{
		$case = $request->case ?? $request->tbl;
		$key = deCryptString($request->key ?? $request->sid);

		switch ($case) {
			case 'board':
				$board = Board::findOrFail($key);
				$field = $request->field;
				$isThumbnail = ($field == 'thumbnail');
				$pathField = $isThumbnail ? 'thumbnail_filepath' : "file{$field}_filepath";
				$nameField = $isThumbnail ? 'thumbnail_filename' : "file{$field}_filename";
				$downloadField = $isThumbnail ? 'thumbnail_download' : "file{$field}_download";

				if (Schema::hasColumn($board->getTable(), $downloadField)) {
					$board->increment($downloadField);
				}

				$fileData = ['filename' => $board->{$nameField}, 'path' => $board->{$pathField}];
				break;

			case 'boardFile':
			case 'board-file':
				$boardFile = BoardFile::findOrFail($key);

				if (Schema::hasColumn($boardFile->getTable(), 'download')) {
					$boardFile->increment('download');
				}

				$fileData = ['filename' => $boardFile->filename, 'path' => $boardFile->filepath];
				break;

			case 'mail':
				$mailFile = MailFile::findOrFail($key);

				if (Schema::hasColumn($mailFile->getTable(), 'download')) {
					$mailFile->increment('download');
				}

				$fileData = ['filename' => $mailFile->filename, 'path' => $mailFile->realfile];
				break;

			default:
				return notFoundRedirect();
		}

		$path = public_path($fileData['path'] ?? '');
		$filename = $this->filenameRegx((string) ($fileData['filename'] ?? 'download'));

		return File::exists($path)
			? response()->download($path, $filename)
			: errorRedirect('back', errorMsg('nFile'));
	}

	public function zipDownloadService(Request $request)
	{
		$case = $request->case ?? $request->tbl;
		$key = deCryptString($request->key ?? $request->sid);

		switch ($case) {
			case 'board':
				$board = Board::findOrFail($key);
				$makeData = [
					'name_field' => 'filename',
					'path_field' => 'filepath',
					'increment_field' => 'download',
					'password' => $request->password ?? null,
					'filename' => $board->subject,
					'files' => $board->files,
				];
				break;

			default:
				return notFoundRedirect();
		}

		try {
			$zipData = $this->makeZip($makeData);
		} catch (RuntimeException $e) {
			return errorRedirect('back', errorMsg('500'));
		}

		return File::exists($zipData['path'])
			? response()->download($zipData['path'], $zipData['filename'])->deleteFileAfterSend(true)
			: errorRedirect('back', errorMsg('nFile'));
	}

	private function makeZip(array $makeData)
	{
		$zipDirectory = storage_path('app/zipArchive');

		if (!File::exists($zipDirectory)) {
			File::makeDirectory($zipDirectory, 0755, true);
		}

		$zipFile = [
			'filename' => $this->filenameRegx($makeData['filename'] . '.zip'),
		];
		$zipFile['path'] = $zipDirectory . '/' . $zipFile['filename'];

		$zip = new \ZipArchive();

		if ($zip->open($zipFile['path'], \ZipArchive::CREATE) !== true) {
			throw new RuntimeException('Failed to open zip archive.');
		}

		try {
			$encrypt = false;

			if (!empty($makeData['password'])) {
				$zip->setPassword(deCryptString($makeData['password']));
				$encrypt = true;
			}

			foreach ($makeData['files'] ?? [] as $file) {
				$path = public_path($file->{$makeData['path_field']});
				$filename = $file->{$makeData['name_field']};

				if (!File::exists($path)) {
					continue;
				}

				$zip->addFile($path, $filename);

				$incrementField = $makeData['increment_field'] ?? null;

				if ($incrementField && Schema::hasColumn($file->getTable(), $incrementField)) {
					$file->increment($incrementField);
				}

				if ($encrypt) {
					$zip->setEncryptionName($filename, \ZipArchive::EM_AES_256);
				}
			}
		} finally {
			$zip->close();
		}

		return $zipFile;
	}

	public function fileDeleteService(string $path)
	{
		$publicPath = public_path($path);

		if (File::exists($publicPath)) {
			File::delete($publicPath);
		}
	}

	public function excelDownload($object, $filename)
	{
		$filename = $this->filenameRegx($filename);

		return Excel::download($object, "{$filename}.xlsx");
	}

	public function csvDownload($object, $filename)
	{
		$filename = $this->filenameRegx($filename);

		return Excel::download($object, "{$filename}.csv", \Maatwebsite\Excel\Excel::CSV);
	}

	public function captchaMakeService()
	{
		if (!function_exists('imagecreatetruecolor')) {
			return '';
		}

		$font = public_path('captcha/fonts/Roboto-Black.ttf');

		if (!is_file($font) || !is_readable($font)) {
			return '';
		}

		session()->forget('captcha');

		$captchaStr = strtolower(Str::random(5));
		session()->put('captcha', $captchaStr);

		$img = imagecreatetruecolor(115, 40);
		$background = imagecolorallocate($img, 255, 255, 255);
		$textColor = imagecolorallocate($img, 233, 14, 91);

		imagefilledrectangle($img, 0, 0, 115, 40, $background);
		imagettftext($img, 22, 0, 10, 30, $textColor, $font, $captchaStr);

		ob_start();
		imagejpeg($img);
		$imageData = ob_get_clean();
		imagedestroy($img);

		return 'data:image/jpeg;base64,' . base64_encode($imageData);
	}

	public function captchaCheckService(string $captcha = '')
	{
		if ($captcha === session('captcha')) {
			session()->forget('captcha');

			return 'suc';
		}

		return $this->returnJsonData('alert', [
			'case' => true,
			'msg' => errorMsg('captcha'),
			'focus' => '#captcha',
			'trigger' => [
				$this->ajaxActionTrigger('.captcha img.refresh', 'click'),
			],
		]);
	}
}
