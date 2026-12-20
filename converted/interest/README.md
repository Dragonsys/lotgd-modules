# Bonus Interest

`interest.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** DaveS, idea by tarepanda

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with Elessa the Banker, worried about the bank's solvency. A player who gives her the asked-for gold
raises their personal bonus interest rate by one point (up to a maximum); refusing lowers it by one. At new days the
player earns that bonus rate on the gold in the bank, on top of the game's own interest, unless the balance is at or
above a cap. A player who cannot donate (too little gold, or already at the maximum rate) finds some gold on the
forest floor instead. The bank shows the player's current bonus rate.

## Installing on Resurrection
1. Unzip `interest.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `interest.php` in `modules/` and this README in `docs/interest/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `interest` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'interest'` to `resurrection_bundled_modules()` and
   `'interest' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | Pay the bonus only on system new days, or on every new day | System Newdays |
| dk | Reset the bonus rate at each dragon kill | No |
| max | Highest bonus interest rate (%) | **3** (original 10) |
| gib | Balance at or above which no bonus is paid (0 = no cap) | 10000 |
| forest | Chance to meet Elessa in the forest | 100 |
| help | Gold Elessa asks for to raise the rate by one point | 300 |

| Preference | Description | Default |
|---|---|---|
| paid | Due the bonus at the next new day (system new day mode) | No |
| interest | The player's bonus interest rate (%) | 0 |
| forest | Met Elessa today | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/interest/interest.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Toned-down default.** The default maximum bonus rate is now **3%** instead of 10%. Resurrection's own bank pays a
  random 1% to 10% a day (`mininterest`/`maxinterest`) on balances below 100,000 gold, so a 10% bonus on up to 10,000
  gold doubled or tripled the core's rate for the price of a few 300-gold donations. 3% on up to 10,000 gold (at most
  300 gold a day) keeps the bonus a small extra next to the core's interest. The cap (`gib`, 10,000) and the donation
  (`help`, 300) are unchanged. A server that already has the module installed keeps its stored values; change them in
  the module's settings.
- **System-new-day payment fixed.** The `newday-runonce` hook checked a preference named `newday` (which does not
  exist) instead of the `newday` setting, and only updated `paid` rows that already existed, so in the default
  "System Newdays" mode a player without a stored `paid` row was never paid. It now checks the setting and marks every
  player who has a bonus rate as due, in one `INSERT ... SELECT ... ON DUPLICATE KEY UPDATE` with bound values.
- **The found-gold branch never takes a turn the player does not have.** With forest turns left it still spends one;
  with none, the player just picks up the gold (the text no longer says a turn was spent). 1.1.2 took a turn anyway,
  which on strict MariaDB (unsigned `turns`) would kill the page.
- **The donation re-checks the gold.** "Give her the Gold" now checks that the player still has the asked amount
  (Elessa wanders off otherwise) and keeps gold at 0 or more.
- **Event chance.** The original's computed chance (`require_once ...; return interest_chance();`) is refused by
  Resurrection. The event registers a plain 100, and a new `collect-events` hook gives it the same chance as 1.1.2
  (the `forest` setting, or 0 once the player met Elessa today), then re-shares the draw as the game does.
- The new-day message is shown only to players with a bonus rate above 0 (1.1.2 told every player "you receive a
  special interest rate for today of 0%" and then that they had too little gold).
- Settings and preferences are read as integers (they are strings; `''` in arithmetic is a TypeError on PHP 8); the
  interest paid is cast to an integer.
- Inside the event and its hooks the module's own name is passed to every `get_module_pref()`/`get_module_setting()`.

## Limits on Resurrection
- The bonus is paid regardless of the core's "interest only for those who work for it" rule (`fightsforinterest`), as
  in the original.
- A player in debt (negative balance) earns no bonus, as in the original.
- `footer-bank` shows the rate on the bank's main page only (`op` empty), as before.

## Original
The unconverted module and its documentation: [`classic-lotgd/interest.php`](../../classic-lotgd/interest.php),
[`docs/modules/interest.md`](../../docs/modules/interest.md).
