# Testing Module

`classic-lotgd/testmodule.php` · **Category:** Testing · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
The sample/template module shipped with LotGD for developers. Its file header documents the module API in detail. It should not be active on a live server: it fires an event on almost every village, inn and graveyard visit and spams new-day messages.

## Resurrection compatibility
**Not planned for conversion.** The developer sample module; it fires test events on almost every page and is not meant for a live game.

## What it does
- **Events** (chance 100 each, so it will win most event rolls): village ("You wrinkle your nose at the stench of some garbage", no choice), inn ("loose floor board") and graveyard ("loose bone"), each with a single nav back.
- **New day**: prints three test messages, showing normal, early (priority 25) and late (priority 75) hook order.
- **`testing` hook**: adds "Test Module" navs to two test pages. Each page increments and shows a global counter and a per-player counter, with a Return link to the grotto.

## Settings
None declared. Uses undeclared settings `testvalue` and `testvalue1` as counters.

## Player preferences
None declared. Uses undeclared prefs `testvalue` and `testvalue2` as counters.

## Hooks
- `testing`: adds links to the two test areas.
- `newday` (normal priority): prints a message.
- `newday` priority 25 via `testmodule_newday_top_priority`: prints "top priority" message.
- `newday` priority 75 via `testmodule_newday_low_priority`: prints "low priority" message.
- Event hooks `village`, `inn`, `graveyard` (chance 100 each).

## Database & files
None.

## Notes
- Useful as a reference: the header comment explains `getmoduleinfo` keys (settings, prefs, prefs-drinks/mounts/creatures, `user_` prefs), install/uninstall, `dohook`, `runevent`, `run`, `module_addhook`, `module_addhook_priority` and the get/set setting/pref functions.
- Test area 1 uses setting `testvalue` and pref `testvalue`; test area 2 uses setting `testvalue1` but pref `testvalue2` (inconsistent naming, harmless).
