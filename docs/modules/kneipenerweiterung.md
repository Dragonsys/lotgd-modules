# Kneipenerweiterungen (Inn Extensions)

`classic-lotgd/kneipenerweiterung.php` · **Category:** Inn · **Version:** 1.2 · **Author:** Oliver Wellinghoff, Nico Lachmann
**Requires:** mod_rp (Moderate Roleplay by Michael Jandke), drinks (Exotic Drinks)
**Source:** kneipenerweiterung.zip from dragonprime-reborn.ca

## Summary
German-language additions to the inn: buy a round of free ale for everyone, die of alcohol poisoning when too drunk, and a paid bulletin board ("Schwarzes Brett") shown in the inn description. As shipped, the action pages are probably broken on PHP 5 and later (see Notes).

## Resurrection compatibility
**Not planned for conversion.** I decided against converting these inn additions.

## What it does
- **Buy a round** (on the drinks/ale page): 5–30 ales at 10 gold × level each. The number of free ales becomes the server-wide stock (`bezahlt`), with a message in the inn chat (and a news line for 30).
- **Free ale**: while stock remains, each player may drink one free ale a day (adds 30–40 drunkenness in the drinks module). This replaces the normal ale nav.
- **Alcohol poisoning**: entering the inn or ale page at drunkenness ≥ 99 triggers death or a near miss, depending on race. Elves always die. Dwarves have a 50% chance of surviving with 1 HP. Other races survive 30% of the time. Death costs 5% experience and half of gold on hand, with news and an inn chat message.
- **Bulletin board**: from the bartender, pay `preis_mod` × level gold per game day to post a message (up to 250 chars). The inn description lists all active messages with the poster's name and a mail link. The poster can remove their own; staff can remove any (the player is mailed). Messages expire as game days pass (counted by `newday-runonce`).

## Settings
| Setting | Description | Default |
|---|---|---|
| bezahlt | Free ales currently available | 0 |
| preis_mod | Price multiplier for board messages | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ausgegeben | Already bought a round today | 0 |
| getrunken | Already drank a free ale today | 0 |
| Nachricht | Current board message | (empty) |
| Tage | Game days until the message expires | 0 |

## Hooks
- `ale` – free-ale / buy-a-round navs, death check.
- `inn` – death check.
- `inn-desc` – shows the bulletin board.
- `header-inn` – board nav at the bartender.
- `newday` – resets the daily free-ale flag.
- `newday-runonce` – counts down and deletes expired board messages.

## Database & files
Board data is in `module_userprefs`, accessed with raw SQL on the hard-coded table names `module_userprefs` and `accounts` (no `db_prefix`). Code split into `modules/kneipenerweiterung/kneipenerweiterung_hooks.php`, `kneipenerweiterung_ale.php` and `kneipenerweiterung_brett.php`. Uses `images/newscroll.GIF` from core.

## Notes
- `kneipenerweiterung_run()` calls `call_user_func_array()` with a string instead of an array. On PHP 5/7 this fails with a warning and the round-buying, free-ale, death and board pages do nothing. On PHP 8 it is a TypeError.
- Code throughout uses bare-word array keys and constants (`$session[user][gold]`, `$_GET[op]`, `system_commentary(inn, ...)`), which are fatal errors on PHP 8.
- `ausgegeben` is never set to 1, so the once-a-day limit on buying rounds does not apply. Buying a round replaces the stock instead of adding to it. The newday hook resets `bezahlt` as a pref, not the setting, so leftover free ales carry over.
- Board durations beyond the first are broken: the nav passes `amt=4*2` and so on, which `(int)` turns into 4, so all options charge and give the base number of days.
- Board messages are printed through `output()` as part of the format string, so a `%` in a message can break the display.
