---
name: site-board
description: >-
  Add or change a site board on the shared /board/{code} route. Use when
  creating a board, 게시판, or editing config/site/board, resources/views/board,
  board skin, or the board menu entry.
---

# Site Board

A board is a config file plus a view folder. Do not add a controller, route, model, or table. Posts share `boards` and are filtered by `code`.

Live reference: `config/site/board/notice.php` and `resources/views/board/notice`. Config shape is `config-features.mdc`. Blade layout and JS follow `blade.mdc`.

## Add a board

1. Copy `config/site/board/notice.php` to `config/site/board/{code}.php`.
2. Set `$code` at the top. The filename without `.php` is the key. `Board::getBoardConfig($code)` reads `config('site.board.'.$code)`. `BoardCheck` calls `notFoundRedirect()` when that config is empty.
3. Keep `'skin' => $code` unless this board reuses another skin folder. Keep `'view_path' => 'board'`.
4. Set `use` and `permission` for this board. An empty permission list means everyone. Admins skip the permission check.
5. Copy `resources/views/board/notice` to `resources/views/board/{skin}` when the screen differs.
6. Add a menu item in `config/site/menu/web.php` under `sub`, with `'route' => 'board'` and `'param' => ['code' => '{code}']`. Set that item's `main_key` and `sub_key` in the board config. Admin menus live in `config/site/menu/admin.php`.

Public URL: `/board/{code}`. The route group is already `board/{code}` in `routes/common.php` (`board`, `board.view`, `board.upsert`, `board.data`).

Menu item keys are `name`, `route`, `param`, `url`, `continue`, `blank`, `dev`.

## Columns and config keys

Use the current names. The old names are not columns in this template.

| Current | Do not reintroduce |
|---|---|
| `content` | `contents` |
| `hit`, table `board_hit_logs` (`logs()` is `hasMany`) | `ref`, table `board_counters` |
| `use_hide`, `use_notice`, `use_main`, `use_popup`, `use_secret` | `hide`, `notice`, `main`, `popup`, `secret` |
| `fileN_filepath`, `fileN_filename`, `thumbnail_filepath` | `realfileN`, `filenameN`, `thumbnail_realfile` |
| `board_files.b_sid`, `filepath` | `bsid`, `realfile` |
| `main_key`, `sub_key` | `menu.main`, `menu.sub`, `key.main`, `key.sub` |

`options` values use `use_*` keys and `Board::ENUM_Y` / `Board::ENUM_N`. `permission` keys are `Board::PERMISSION_LIST`, `PERMISSION_VIEW`, `PERMISSION_WRITE`. File and thumbnail entries use `name_field` and `path_field`.

## View resolution

`BoardController` renders `{view_path}.{skin}.{action}`:

- `board.{skin}.index`
- `board.{skin}.view`
- `board.{skin}.upsert`

`resources/views/board/default-script.blade.php` is shared. Include it as `board.default-script`.

`use.comment` and `use.reply` are config flags. This template has no comment or reply controller, service, or model. Do not add `ReplyController`, `BoardComment`, or `BoardReply` for a new board.

## Leave shared

- `App\Http\Controllers\Board\BoardController`
- `App\Http\Middleware\Site\BoardCheck`
- `App\Services\Board\BoardServices`
- `Board`, `BoardFile`, `BoardPopup`, `BoardHitLog`
