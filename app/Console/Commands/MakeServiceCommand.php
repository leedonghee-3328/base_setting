<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeServiceCommand extends Command
{
	protected $signature = 'make:service {name}';

	protected $description = '서비스 클래스 생성';

	public function handle(Filesystem $files)
	{
		$name = $this->argument('name');
		$className = basename(str_replace('\\', '/', $name));
		$directory = dirname(str_replace('\\', '/', $name));
		$namespace = 'App\\Services';

		if ($directory != '.') {
			$namespace .= '\\' . str_replace('/', '\\', $directory);
		}

		$path = app_path('Services/' . str_replace('\\', '/', $name) . '.php');

		if ($files->exists($path)) {
			$this->error('서비스가 이미 존재합니다.');

			return self::FAILURE;
		}

		$files->ensureDirectoryExists(dirname($path));

		$stub = str_replace(
			['{{namespace}}', '{{class}}'],
			[$namespace, $className],
			$this->getStub()
		);

		$files->put($path, $stub);

		$this->info("서비스 {$name}이(가) 생성되었습니다.");
		$this->info("경로: {$path}");

		return self::SUCCESS;
	}

	protected function getStub()
	{
		return <<<'STUB'
<?php

namespace {{namespace}};

use Illuminate\Http\Request;

class {{class}} extends \App\Services\AppServices
{
	public function dataAction(Request $request)
	{
		return match ($request->case) {
			default => notFoundRedirect(),
		};
	}
}
STUB;
	}
}
