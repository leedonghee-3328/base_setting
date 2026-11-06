<?php

namespace App\Models\Traits;

use App\Services\CommonServices;
use Illuminate\Http\Request;

trait SiteTrait
{
	const SITE_PK = 'sid';

	const USER_FK = 'u_sid';

	const BOARD_FK = 'b_sid';

	const ENUM_Y = 'Y';

	const ENUM_N = 'N';

	const ADMIN = 'admin';

	const WEB = 'web';

	public function getKeyName()
	{
		return self::SITE_PK;
	}

	protected function currentRequest()
	{
		return request();
	}

	protected function currentUrl()
	{
		return checkUrl();
	}

	protected function currentUser()
	{
		return thisUser();
	}

	protected function isRequest($variable)
	{
		return $variable instanceof Request;
	}

	protected function currentUserKey($data = []): int
	{
		$userKey = $data[self::USER_FK] ?? null;

		if (!is_null($userKey)) {
			return (int) $userKey;
		}

		return static::currentUser()?->getKey() ?? 0;
	}

	protected function dataFilled($data, string $key): bool
	{
		return $data instanceof Request
			? $data->filled($key)
			: filled($data[$key] ?? null);
	}

	protected function assignFields(array $fieldMap, $data): void
	{
		foreach ($fieldMap as $field => $key) {
			$value = $this->dataFilled($data, $key) ? $data[$key] : null;

			$this->{$field} = is_string($value) ? trim($value) : $value;
		}
	}

	protected function fileDelete($pathField): void
	{
		$path = $this->{$pathField};

		if ($path) {
			(new CommonServices())->fileDeleteService($path);
		}
	}

	protected function fileUpload($uploadData): void
	{
		$result = (new CommonServices())->fileUploadService($uploadData['file'], $uploadData['directory']);

		$this->{$uploadData['path_field']} = $result['upload_path'];
		$this->{$uploadData['name_field']} = $result['original_name'];
	}

	protected function getDownloadUrl($data): string
	{
		$param = $data['param'] ?? [];
		$url = url("common/download/{$data['type']}/{$data['case']}/{$data['pk']}");

		if ($param) {
			$url .= '?' . http_build_query($param);
		}

		return $url;
	}

	protected function timestampBool()
	{
		if ($this->currentUrl() == self::ADMIN) {
			$this->timestamps = false;
		}
	}
}
