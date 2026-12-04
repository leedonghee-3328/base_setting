<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceAbstract;
use App\Services\AppServices;

class EventServices extends AppServices
{
	public function conference(string $code)
	{
		$row = Conference::where('code', $code)->first();

		return $row ?: notFoundRedirect();
	}

	public function staff(): bool
	{
		return isAdmin() || auth('admin')->check();
	}

	public function frontBlocked(Conference $conference): bool
	{
		return $conference->adminOnly() && !$this->staff();
	}

	public function staffPreview(Conference $conference): bool
	{
		return $this->staff() && $conference->adminOnly();
	}

	public function registrationAllowed(Conference $conference): bool
	{
		return $conference->registrationOpen() || $this->staffPreview($conference);
	}

	public function canEdit(Conference $conference, ?ConferenceAbstract $entry): bool
	{
		$phase = $conference->abstractPhase();
		if ($phase == 'open') {
			return true;
		}

		return $phase == 'grace' && $entry && $entry->submit_status == Conference::code('draft');
	}

	public function blockWrite(Conference $conference)
	{
		if (!$this->frontBlocked($conference)) {
			return null;
		}

		setFlashData(['msg' => '관리자만 접근할 수 있습니다.']);

		return redirect('/');
	}

	protected function rememberSlot(Conference $conference, string $slot, int $sid): void
	{
		session([$this->slotKey($conference, $slot) => $sid]);
	}

	protected function slotSid(Conference $conference, string $slot): int
	{
		return (int) session($this->slotKey($conference, $slot));
	}

	private function slotKey(Conference $conference, string $slot): string
	{
		return 'event.' . $slot . '.' . $conference->sid;
	}

	public function kind(string $name): string
	{
		return (string) (getConfig('conference')['kind'][$name] ?? '');
	}

	protected function slot(string $kind, string $name): string
	{
		return $this->kind($kind) . '-' . $name;
	}

	protected function shell(Conference $conference, string $title, string $active = '', string $sub = ''): array
	{
		$menus = $this->menus($conference);
		$children = $this->children($menus, $active);

		return [
			'conference' => $conference,
			'pageTitle' => $title,
			'menus' => $menus,
			'active' => $active,
			'activeLabel' => $this->menuLabel($menus, $active),
			'children' => $children,
			'sub' => $sub,
			'subLabel' => $this->menuLabel($children, $sub) ?: $title,
			'layout' => $active == '' ? 'main' : 'sub',
			'dday' => $conference->ddayLabel($conference->event_start),
			'today' => now()->format('Y.m.d'),
		];
	}

	private function menus(Conference $conference): array
	{
		$config = getConfig('menu-event');
		$rows = [];

		foreach ($config['main'] as $key => $item) {
			if (!empty($item['continue'])) {
				continue;
			}
			if ($key == 'abstract' && $conference->abs_yn != 'Y') {
				continue;
			}
			$rows[] = [
				'key' => $key,
				'label' => $item['name'],
				'url' => $this->menuUrl($item, $conference->code),
				'children' => $this->subMenus($config['sub'][$key] ?? [], $conference->code),
			];
		}

		return $rows;
	}

	private function subMenus(array $items, string $code): array
	{
		$rows = [];

		foreach ($items as $key => $item) {
			if (!empty($item['continue'])) {
				continue;
			}
			$rows[] = [
				'key' => $key,
				'label' => $item['name'],
				'url' => $this->menuUrl($item, $code),
				'full' => !empty($item['full']),
			];
		}

		return $rows;
	}

	private function menuUrl(array $item, string $code): string
	{
		if (empty($item['route'])) {
			return $item['url'] ?: '#n';
		}

		$param = $item['param'] ?? [];
		$param['code'] = $code;

		return route($item['route'], $param);
	}

	private function children(array $menus, string $active): array
	{
		$menu = $this->menuByKey($menus, $active);

		return $menu['children'] ?? [];
	}

	private function menuLabel(array $menus, string $active): string
	{
		$menu = $this->menuByKey($menus, $active);

		return $menu['label'] ?? '';
	}

	private function menuByKey(array $menus, string $active): ?array
	{
		foreach ($menus as $menu) {
			if ($menu['key'] == $active) {
				return $menu;
			}
		}

		return null;
	}
}
