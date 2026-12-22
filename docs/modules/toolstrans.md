# Tools Translators

`classic-lotgd/toolstrans.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A small superuser report that counts how many translation rows each current translator has written, per language or in total.

## Resurrection compatibility
**Not planned for conversion.** Translation counts per translator.

## What it does
- In the superuser grotto, megausers (`SU_MEGAUSER`) get a "Translatorguys Performance" link under "Mechanics".
- The page lists each author from the `translations` table who is still an account with the `SU_IS_TRANSLATOR` flag, with language and row count.
- Navs: Refresh, order by counter, language or author (all descending), and "Authors with total rows" which groups by author only (summed over languages).

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the nav link for megausers.

## Database & files
Reads `translations` (joined to `accounts` on `author = login`). No tables created.

## Notes
- The run page never tests the megauser flag itself; the only protection is that the nav link is offered to megausers alone.
- The "sum" view groups by author but still selects `a.language`, which is non-deterministic and fails under MySQL's `ONLY_FULL_GROUP_BY` mode (default since MySQL 5.7).
- A commented-out commentary section ("TransDiscussions") is dead code.
