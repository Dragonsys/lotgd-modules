# Well of Enutorf

`wellenutorf.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Enhas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds the golden Well of Enutorf and may throw in 1, 2 or 3 gems (or the Salesman module's
rare gold coin) for a random result, or leave. More gems give better odds; results range from losing a turn, charm,
hitpoints or even dying, through turns, gold, experience and attack/defense buffs, up to gems back, an equipment
"+1" upgrade (coin only) and Hunter's Lodge points. The gems are always spent.

## Installing on Resurrection
1. Unzip `wellenutorf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `wellenutorf.php` in `modules/` and this README in `docs/wellenutorf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `wellenutorf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'wellenutorf'` to `resurrection_bundled_modules()` and
   `'wellenutorf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| buff1 | bool | Does the Happiness Vibes buff survive newday | 0 |
| buff2 | bool | Does the Golden Dust buff survive newday | 1 |
| buff3 | bool | Does the Dark Dust buff survive newday | 1 |
| donorpoints | range 5–100, step 5 | Lodge points from throwing gems | 25 |
| donorpoints2 | range 5–300, step 5 | Lodge points from throwing the rare gold coin | 100 |
| donorenabled | bool | Can donor points be earned from this event | 1 |

No player preferences of its own (it reads and clears the Salesman module's `hascoin` preference when that module is
active).

## Changes from the original
- Version raised from 1.31 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/wellenutorf/wellenutorf.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- `$chancefortune` is set to 0 at the start; on the first page, on "Leave" and when the player lacks the gems it was
  read without ever being set (an undefined-variable warning, fatal on Resurrection).
- **Behaviour change:** "Throw Rare Coin" (`op=throwcoin`) now works only when the player actually holds the
  Salesman's coin. The original showed the link only to coin holders but accepted the address from anyone, so a typed
  URL gave a free coin roll (Lodge points, equipment upgrade) without a coin. Without the coin the address now gets
  the "not enough gems" walk-away text.
- The `buff1`–`buff3` settings are passed to the buffs as 0 or 1 (Resurrection's buff check refuses any other value,
  for example an empty setting).
- `donorpoints` and `donorpoints2` are read as integers.
- Hitpoint losses, experience gains and losses, the 5% / 10% experience loss on death, and the 1.33 x weapon and
  armor value on the "+1" upgrade are rounded to integers (`(int)round(...)`), so no float is written to an integer
  field (PHP 8 deprecation). This is the value MySQL stored anyway.
- The "+1" upgrade shortens a weapon or armor name to 47 characters before adding " +1", so the name fits the
  50-character column (strict MariaDB refuses a longer one and the page dies). Names of 47 characters or fewer are
  unchanged.
- The weapon and armor names are passed to `strpos()` as strings.

## Limits on Resurrection
- The rare gold coin comes from the Salesman module (`salesman`), which Resurrection does not have, so the "Throw Rare
  Coin" choice never appears and its results (the "+1" equipment upgrade and `donorpoints2`) cannot be reached. The
  gem choices work fully.
- As in the original, Lodge points are added straight to `accounts.donation`; turn `donorenabled` off if Lodge points
  are tied to real donations.
- As in the original, the "+1" check looks only for a " +1" or " -1" suffix.

## Original
The unconverted module and its documentation: [`classic-lotgd/wellenutorf.php`](../../classic-lotgd/wellenutorf.php),
[`docs/modules/wellenutorf.md`](../../docs/modules/wellenutorf.md).
