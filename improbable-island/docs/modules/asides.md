# Asides

`improbable-island/modules/asides.php` · **Category:** Social · **Version:** 2010-05-18 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An abandoned draft that copies part of the `biochat` module. It does nothing visible and should not be enabled.

## What it does
- Hooks `viewcommentary` and reads the `loc` pref of the `commentaryinfo` module for the viewer and the comment author, then does nothing with the values.
- It contains a `commentaryoptions` branch (a "View my Bio" link with an unread "Natter" count, copied from `biochat`), but that hook is never registered, so the code never runs.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Messages seen since last check | 0 |
| total | Total messages in this player's Bio | 0 |
| lastplace | The place where the player started looking at Bios | (empty) |

## Hooks
- `viewcommentary` – reads two prefs and discards them (runs once per comment line, so it only adds load).

## Database & files
None.

## Notes
- Would load on stock core but has no effect. The working version of the bio chat feature is `biochat`.
- Reads prefs from `commentaryinfo`, which is an Improbable Island module.
