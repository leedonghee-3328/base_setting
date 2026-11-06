<?php

namespace App\Services;

use App\Models\QueryLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class Services
 * @package App\Services
 */
class AppServices
{
    protected $data = [];
    protected $jsonData = [];
    protected bool $queryLogEnabled = false;

    protected function enableQueryLog(): void
    {
        if (!$this->queryLogEnabled) {
            DB::enableQueryLog();
            $this->queryLogEnabled = true;
        }
    }

    protected function getQuery(): array
    {
        if (!$this->queryLogEnabled) {
            return [];
        }

        $queryResult = [];

        foreach (DB::getQueryLog() as $query) {
            $queryResult[] = [
                'query' => $this->interpolateQuery($query['query'], $query['bindings']),
                'time' => $query['time'],
                'raw_sql' => $query['query'],
                'bindings' => $query['bindings'],
            ];
        }

        return $queryResult;
    }

    private function interpolateQuery(string $sql, array $bindings): string
    {
        if (empty($bindings)) {
            return $sql;
        }

        $sql = str_replace(['%', '?'], ['%%', '%s'], $sql);

        $bindings = array_map(function ($binding) {
            if (is_null($binding)) {
                return 'NULL';
            }

            if (is_bool($binding)) {
                return $binding ? '1' : '0';
            }

            if ($binding instanceof \DateTimeInterface) {
                return "'" . $binding->format('Y-m-d H:i:s') . "'";
            }

            if (is_numeric($binding)) {
                return $binding;
            }

            return "'" . addslashes((string) $binding) . "'";
        }, $bindings);

        return vsprintf($sql, $bindings);
    }

    private function getRequestMeta(): array
    {
        $isConsole = app()->runningInConsole();

        if ($isConsole) {
            return [
                'is_console' => true,
                'pk' => 0,
                'ip' => 'CLI',
            ];
        }

        return [
            'is_console' => false,
            'pk' => thisPK(),
            'ip' => request()->ip(),
        ];
    }

    protected function transaction(): void
    {
        DB::beginTransaction();
        $this->enableQueryLog();
    }

    protected function dbCommit(string $subject, string $msg = ''): void
    {
        DB::commit();

        if(!empty($msg)) {
            setFlashData(['msg' => $msg]);
        }

        ['pk' => $pk, 'ip' => $ip] = $this->getRequestMeta();

        QueryLog::create([
            'u_sid' => $pk,
            'subject' => $subject,
            'query' => $this->getQuery(),
            'ip' => $ip,
        ]);
    }

    protected function dbRollback(Throwable $error, $stop = false)
    {
        DB::rollback();

        ['is_console' => $isConsole, 'pk' => $pk, 'ip' => $ip] = $this->getRequestMeta();

        $errorInfo = [
            'Message' => $error->getMessage(),
            'Code' => $error->getCode(),
            'File' => $error->getFile(),
            'Line' => $error->getLine(),
            'Query' => $this->getQuery(),
            'u_sid' => $pk,
            'ip' => $ip,
        ];

        if ($stop || isDev()) {
            dd($errorInfo);
        }

        $channel = $isConsole ? 'cronLog' : 'dbError';

        Log::channel($channel)->error('=== DATABASE ERROR ===', $errorInfo);

        if (!$isConsole) {
            return dbRedirect();
        }

        return null;
    }

    // 트랜잭션 + QueryLog 기록. 콜백 결과를 그대로 반환하고 예외는 dbRollback 으로 처리
    protected function runTransaction(string $subject, callable $callback, string $msg = '')
    {
        $this->transaction();

        try {
            $result = $callback();
            $this->dbCommit($subject, $msg);

            return $result;
        } catch (\Throwable $e) {
            return $this->dbRollback($e);
        }
    }

    protected function buildAlert(string $msg, array $extra = []): array
    {
        $alert = empty($extra)
            ? ['msg' => $msg]
            : array_merge(['case' => true, 'msg' => $msg], $extra);

        return $this->returnJsonData('alert', $alert);
    }

    protected function buildAlertReload(string $msg): array
    {
        return $this->buildAlert($msg, ['location' => $this->ajaxActionLocation('reload')]);
    }

    protected function buildAlertReplace(string $msg, string $url): array
    {
        return $this->buildAlert($msg, ['location' => $this->ajaxActionLocation('replace', $url)]);
    }

    protected function buildAlertClose(string $msg, bool $reload = true): array
    {
        return $this->buildAlert($msg, ['winClose' => $this->ajaxActionWinClose($reload)]);
    }

    protected function buildErrorAlert(string $msg, string $focus = ''): array
    {
        $alert = ['case' => false, 'msg' => $msg];

        if (!empty($focus)) {
            $alert = ['case' => true, 'msg' => $msg, 'focus' => $focus];
        }

        return $this->returnJsonData('alert', $alert);
    }

    // 캡차 확인. 통과하면 null
    protected function checkCaptcha($captcha): ?array
    {
        $sessionCaptcha = (string) session('captcha');

        if ($sessionCaptcha !== '' && (string) $captcha === $sessionCaptcha) {
            session()->forget('captcha');
            return null;
        }

        return $this->buildAlert(errorMsg('captcha'), [
            'focus' => '#captcha',
            'trigger' => [$this->ajaxActionTrigger('.captcha img.refresh', 'click')],
        ]);
    }

    protected function setJsonData($data, $value = ''): void
    {
        if (!is_array($data)) {
            $this->jsonData[$data] = $value;
        } else {
            foreach ($data as $key => $val) {
                $this->jsonData[$key] = $val;
            }
        }
    }

    protected function getJsonData(): array
    {
        return $this->jsonData;
    }

    protected function returnJson(): array
    {
        return $this->jsonData;
    }

    protected function returnJsonData($data, $value): array
    {
        $this->setJsonData($data, $value);
        return $this->returnJson();
    }

    protected function ajaxActionHtml(string $selector, string $html)
    {
        return ['selector' => $selector, 'html' => $html];
    }

    protected function ajaxActionCss(string $selector, string $css, string $val = '')
    {
        return ['selector' => $selector, 'css' => $css, 'val' => $val];
    }

    protected function ajaxActionClass(string $selector, string $class)
    {
        return ['selector' => $selector, 'class' => $class];
    }

    protected function ajaxActionInput(string $selector, string $input)
    {
        return ['selector' => $selector, 'input' => $input];
    }

    protected function ajaxActionText(string $selector, string $text)
    {
        return ['selector' => $selector, 'text' => $text];
    }

    protected function ajaxActionAttr(string $selector, string $attr, string $val)
    {
        return ['selector' => $selector, 'attr' => $attr, 'val' => $val];
    }

    protected function ajaxActionData(string $selector, string $name, string $data)
    {
        return ['selector' => $selector, 'name' => $name, 'data' => $data];
    }

    protected function ajaxActionTrigger(string $selector, string $event)
    {
        return ['selector' => $selector, 'event' => $event];
    }

    protected function ajaxActionProp(string $selector, string $event, bool $val)
    {
        return ['selector' => $selector, 'event' => $event, 'val' => $val];
    }

    protected function ajaxActionRemove(string $selector)
    {
        return ['selector' => $selector];
    }

    protected function ajaxActionLocation(string $case, string $url = '')
    {
        return ['case' => $case, 'url' => $url];
    }

    protected function ajaxActionWinClose(bool $bool = false)
    {
        return ['reload' => $bool];
    }
}
