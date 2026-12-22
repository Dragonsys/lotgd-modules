# Translations Convertor Thing

`improbable-island/modules/translationconvert.php` · **Category:** Administrative · **Version:** 2010-06-08 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An admin tool that lists every translation in the `translations` table whose text differs from the original, so the admin can copy the wording into the source files and stop relying on the translator. Runs on stock core.

## What it does
- Adds **Translation Convertor** to the grotto, but only for players whose `access` pref is set.
- Lists all rows with `version='dragonbones'` where `intext` differs from `outtext`, grouped by URI, original and translated text side by side.
- Each entry has a **MARK** link that sets the row's version to `updated`, hiding it from the list.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | Player has access to the Translation Convertor | 0 |

## Hooks
- `superuser` – adds the link for players with access.

## Database & files
- Reads and updates `translations`.

## Notes
- The run page does not check `access` or superuser flags itself; it depends on the grotto link and forced navigation.
- Translation texts are printed with `rawoutput()`, so any HTML in them is rendered.
- Only rows with version `dragonbones` are listed.
