# Garden Party

`gardenparty.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A scheduled event for the Gardens. While the time is between `partystart` and `partystart` plus `partyduration`, the
Gardens page says there is a party (by default a birthday party) and that the barkeep is serving, wearing the clothes
named in `cedrikclothes`. Cake costs `cakecost` times the player's level in gold (at most `maxcake` a day) and a drink
costs `drinkcost` times the level (at most `maxdrink` a day). Buying one posts the configured emote in the Gardens chat
and gives a "Party Fever" buff that does no damage and only shows the `buff` text during forest fights. The daily counts
reset at each new day. Outside the party window the module's page just sends the player back to the Gardens.

## Installing on Resurrection
1. Copy `gardenparty.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gardenparty` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gardenparty'` to `resurrection_bundled_modules()` and
   `'gardenparty' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.
4. Set "When does the party start?" (the default is in 2004, so nothing happens until you do).

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| partytype | Type of party | text | birthday party for MightyE |
| partystart | When does the party start (date and time) | string, 30 | 2004-06-30 00:00:00 |
| partyduration | How long does the party last | string, 30 (read by `strtotime()`) | 24 hours |
| cedrikclothes | What is the barkeep wearing | text | a Hawaiian shirt |
| buff | Text shown as the player fights in the forest | text | In the distance you hear the sounds of "Happy Birthday" being sung. |
| cakename | Name of the cake | text | Birthday Cake |
| cakecost | Cost per level for cake | int | 20 |
| cakeemote | Emote posted in the chat when cake is bought | string, 190 | pigs out and takes a huge bite of Birthday Cake. |
| maxcake | Slices of cake per player per day | int | 3 |
| drinkname | Name of the drink | text | Grape Soda |
| drinkcost | Cost per level for the drink | int | 50 |
| drinkemote | Emote posted in the chat when a drink is bought | string, 190 | takes a big swig of Grape Soda. |
| maxdrink | Party drinks per player per day | int | 3 |

| Preference | Description | Type | Default |
|---|---|---|---|
| caketoday | Pieces of cake eaten today | int | 0 |
| drinkstoday | Drinks had today at the party | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardenparty/gardenparty.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `partystart` was type `dayrange` and `partyduration` type `datelength`; Resurrection refuses both (the module could not
  be configured). Both are now `string` settings with the same defaults: `partystart` a date and time such as
  `2026-12-31 18:00:00`, `partyduration` a length such as `24 hours` (still read with `strtotime()`, as before; a value
  `strtotime()` cannot read means no party).
- `cedrikclothes` had an array label with `%s` for the barkeep's name; it is now a plain text label ("What is the
  barkeep wearing?"). The emote settings are limited to 190 characters (a comment is at most 200, and an over-long
  emote would stop the purchase). The typo "partY" in the drinks preference label is fixed.
- **Buying is a POST.** 1.1.2 took the gold on the GET of `runmodule.php?module=gardenparty&buy=cake` or `buy=drink`.
  The "Party Treats!" links are now buttons in forms with the game's one-use action token (one token scope per button, "gardenparty-cake" and "gardenparty-drink": the game keeps one token per scope, so two buttons in one scope would cancel each other), shown under the party text
  on the Gardens page, only while the player is under the daily limit and has the gold (as the nav links were). The
  purchase runs in `resurrection_player_mutation()` (the player's account and the module's preference rows locked):
  gold, count, chat emote and buff all happen or none do. After a purchase the player is sent back to the Gardens.
- The daily limit (`maxcake`, `maxdrink`) and the party window are checked again when the form is sent. The original
  checked only the gold on the buy page (the doc's Notes); a second tab could go over the limit.
- A GET of the page (or a request with no valid `buy`) used to post "mutters something that you cannot make out." to the
  chat and give the buff for free (and `$cantafford` was an undefined variable, a fatal warning on PHP 8). It now just
  returns to the Gardens.
- The emote is posted as it is stored: `addslashes()` is gone (1.1.2 needed it for its SQL; here it would put
  backslashes before every apostrophe).
- A purchase that fails because the player no longer has the gold shows the original's page ("...he tells you that you
  don't have enough gold to buy it"); a press from a page loaded before the day rolled over, or one that would go
  over the limit, is refused with "You did not buy anything. Nothing was changed." and a link back to the Gardens.
- The buff keeps `minioncount` 1 with 0 minion damage (it only prints the `buff` text each round), and now also has
  `effectmsg` and `effectfailmsg` set to the same text next to `effectnodmgmsg`: a minion buff without them is
  refused by training and PvP.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the settings and
  preferences are read as whole numbers.
- A party that has not started or is over, an unreadable start or length, and a daily limit of 0 all show no buttons.

## Limits on Resurrection
- The party has no effect on the barkeep's other services; only the Gardens page text, the buttons and the buff.
- The Party Fever buff works in forest fights but, as in the original (the buff has no `allowintrain`), the game suspends it during training fights.
- The start time and the length use the server's PHP time zone.
- The Gardens event (`gardenchance`) and the chat are the game's own and are unchanged.

## Original
The unconverted module and its documentation: [`modules/gardenparty.php`](../../modules/gardenparty.php),
[`docs/modules/gardenparty.md`](../../docs/modules/gardenparty.md).
