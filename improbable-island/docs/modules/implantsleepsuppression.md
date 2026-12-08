# Implant - Sleep Suppression System

`improbable-island/modules/implantsleepsuppression.php` · **Category:** Implants · **Version:** 2009-07-05 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al
**Requires:** None declared (uses staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An Improbable Island "Implant" (the island's name for a specialty) with no combat skills: it simply delays the point where the stamina bar runs into the Amber (tired) zone. It needs the Improbable Island staminasystem module and the II core that raises the `stamina-newday` hook.

## What it does
- At the new-day specialty choice, players with at least 1 dragon kill see "Sleep Suppression System" as an option, with a short description.
- Choosing it sets the player's specialty code to `SS`.
- On each `stamina-newday`, a player with this specialty has the staminasystem `amber` pref reduced by 100,000 (the staminasystem default is 400,000), so the Amber stamina zone is smaller and the player gets more fully-awake time.
- No fight navs or uses; nothing else happens.

## Settings
None.

## Player preferences
None.

## Hooks
- `choose-specialty` – offers the implant (1+ dragon kills).
- `set-specialty` – confirmation text.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `SS`, name and colour.
- `stamina-newday` – lowers staminasystem `amber` by 100,000.

## Database & files
No tables. Uninstall clears `specialty` for every account with `SS`.

## Notes
- Depends on the II staminasystem module (`amber` pref) and on the `stamina-newday` hook, which is not raised by any module in this repo nor by stock 1.1.x core; it comes from II's own core/newday. On a stock server the specialty would install but do nothing.
- The reduction is applied with `increment_module_pref` every new day; this only works as intended if staminasystem resets `amber` to its default each day, otherwise the value keeps falling.
