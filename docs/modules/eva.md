# Eva's House

`classic-lotgd/eva.php` · **Category:** Alley · **Version:** 1.2 · **Author:** Spider
**Requires:** darkalley (checked at install)
**Source:** darkalley.zip from dragonprime-reborn.ca

## Summary
A medium's house in the Dark Alley that replaces the core gypsy: pay gold to hold a seance and chat in the Shades commentary with dead players.

## Resurrection compatibility
**Not planned for conversion.** It repeats the Gypsy Tent, and the Dark Alley (`darkalley`) it sits in is not planned either. I removed the converted copy.

## What it does
- Adds "Eva's House" under "Shady Houses" in the Dark Alley, and blocks the core gypsy (`gypsy.php`) in the alley's village (`darkalley` setting `alleyloc`).
- Seance costs level × 20 gold; then you see and can post in the `shade` commentary section ("Project").
- Superusers (any flag value above 1) get a free "Superuser seance" link.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – blocks the gypsy in the alley village.
- `darkalley` – adds the house link.

Provides hook `eva-footer`.

## Database & files
None.

## Notes
- `$session[user][superuser]` uses bare-word keys (undefined constants): warnings on PHP 7, a fatal error on PHP 8 that breaks Eva's main page.
- `debuglog("spent %s gold…", $cost)` passes the cost as the second argument (target user), so the log line literally reads "%s".
