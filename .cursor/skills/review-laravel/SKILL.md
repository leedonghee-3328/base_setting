---
name: review-laravel
description: Laravel 프로젝트 코드 리뷰 체크리스트. 코드 리뷰, PR 검토, 변경사항 self-review 요청 시 사용.
---

# Laravel Code Review Checklist

Apply this checklist when reviewing or self-reviewing Laravel code in this project. Reference layer rules in `.cursor/rules/` as needed.

## Backend

- [ ] Controller is thin — delegates only to Service
- [ ] Each Service action method handles one specific task
- [ ] Business rules are in Service, not Controller or Model setByData
- [ ] `setByData()` used instead of mass assignment / `$fillable`
- [ ] Complex setByData logic extracted to private `get{Noun}()` helpers
- [ ] Dependencies injected, not resolved via `app()`
- [ ] Transactions used only for write operations (one per action)
- [ ] Business failures use return pattern (`buildAlert`, `returnJsonData`) — not thrown exceptions
- [ ] Authorization handled before business logic (middleware + `check{Noun}()`)
- [ ] Code is readable and easy to change
- [ ] N+1 prevented with eager loading (`with()`)
- [ ] Magic numbers/strings in config, not hardcoded
- [ ] Config-driven logic uses Model static SSoT — not duplicated in Service

## Blade / View

- [ ] `{{ }}` for all user output; `{!! !!}` only for trusted editor content
- [ ] Conditional attributes use version-appropriate syntax (Laravel 8: `@if(...) checked @endif`; 9+: `@checked`)
- [ ] Server variables declared as `const` at script top
- [ ] Form fields show the saved record (`$model->field ?? ''`); `old()` is not used
- [ ] Required fields are checked in client script before submit
- [ ] Writes use `callAjax` and `dataAction`; validation returns `buildAlert`
- [ ] Form state preserved via hidden inputs where needed
- [ ] Event handlers use document delegation (`$(document).on(...)`)
- [ ] Access control (login/fee) applied consistently on paid content
- [ ] Scripts in `@section('addScript')` only; styles in `@section('addStyle')` only
- [ ] Page follows standard template pattern (`@extends` → sections)

## Raw SQL

- [ ] All `whereRaw` use parameterized bindings
- [ ] MySQL reserved words escaped with backticks
- [ ] Nullable columns wrapped with `COALESCE`

## dataAction Case Sync

- [ ] Backend `case` strings match Blade JS `case` keys
- [ ] Renamed cases updated in all Blade `<script>` blocks in same change set

## Refactoring Priority (when improving legacy code)

1. Extract business logic from Controllers → Services
2. Extract business logic from Models → keep setByData, scopes, static SSoT only
3. Improve `setByData()` — private helpers, admin/user branching
4. Move config logic to Model static SSoT
5. Optimize queries — eager loading, indexes
6. Extract magic values to `config/site/...`

## Review Output Format

When performing a review, report findings as:
- **Critical** — must fix before merge (security, data loss, silent failure)
- **Warning** — should fix (pattern violation, maintainability)
- **Suggestion** — optional improvement

Include file path and line reference for each finding.
