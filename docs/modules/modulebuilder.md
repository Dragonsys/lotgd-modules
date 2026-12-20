# Module Builder

`classic-lotgd/modulebuilder.php` · **Category:** PQ · **Version:** 0.57 · **Author:** Lonny Luberts
**Requires:** None (generated code targets other modules such as library, questpack, cities)
**Source:** modulebuilder.zip from dragonprime-reborn.ca

## Summary
A superuser tool that generates PHP source for simple new modules (library books, races, cities, specialties, special events, questpack quests) from web forms. It only displays code for the admin to copy into a file; it does not install anything. Unfinished in places.

## Resurrection compatibility
**Not planned for conversion.** An unfinished developer helper.

## What it does
- Players whose `suaccess` pref is on get "Module Builder" under "Editors" in the grotto.
- **Set your info**: author name, version-file use and location, download folder; used in the generated `getmoduleinfo`.
- **Builders** (each a form, then a page showing the generated code with a "Make Changes" button):
  - Book for Library (`modules/lib/bookbuilder.php`) – a book for the library module from pasted HTML.
  - Race (`racebuilder.php`), City (`townbuilder.php`), Specialty (`specialtybuilder.php`).
  - Special Event (`eventbuilder.php`) – forest/travel/village event with a yes/no choice and a good/bad outcome (gold, gems, charm, attack, regeneration, hitpoints, max HP, defense / sickness, etc.).
  - Quest for Questpack (`questbuilder.php`): generates a quest for the [questbasics](questbasics.md) system.
- "Saved Modules" and "Dag Quest" are placeholders with no code.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| suaccess | Access to Module Builder | (blank) |
| author | Author name | current user's name at the time getmoduleinfo runs |
| usever | Use version file | (blank) |
| vertxtloc | Version file location | (blank) |
| downfold | Download folder | the author's pqcomp.com download URL |

## Hooks
- `superuser` – grotto link for users with `suaccess`.

## Database & files
No tables. Builder code lives in `modules/lib/bookbuilder.php`, `eventbuilder.php`, `questbuilder.php`, `racebuilder.php`, `specialtybuilder.php`, `townbuilder.php`, included as `lib/<name>.php` (found via PHP's fallback to the calling script's directory).

## Notes
- `modulebuilder_run()` copies every `$_GET` and `$_POST` value into local variables (a `register_globals` imitation); the builders rely on this. Access is only gated by the grotto nav and forced navigation, not re-checked in `run`.
- Form values and generated code are echoed back with `rawoutput` without escaping, so the admin's own input can inject HTML into the page (self-XSS only).
- Set-info saves `vertxtloc`/`downfold` but the form re-reads `verloc`/`downloc`, and the event builder emits `get_module_pref("downloc")`; the download URL is therefore usually blank in generated code.
- The generated event code has bugs of its own (e.g. `erand()` instead of `e_rand()`, `gems` vs the form's `gem` value, so the gem outcome is never generated). Review any generated module before installing it.
