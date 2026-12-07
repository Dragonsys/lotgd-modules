# Donation Day

`donationday.php` · **Category:** General · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Hands out free donation points, for servers that use donation points as an in-game currency without real donations.
Each new day the player gets a few points (default 1), and each dragon kill gives more (default 20) with a message.

## Installing on Resurrection
1. Copy `donationday.php` and the `donationday/` folder into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'donationday'` to `resurrection_bundled_modules()` and
   `'donationday' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.
4. Optional: `donationday/donationday.sql` adds a German translation of the dragon-kill message. Run it by hand in the
   database (add your table prefix to `translations` if the server uses one).

## Settings
| Setting | Description | Default |
|---|---|---|
| donationdk | Amount of donation points for a DK | 20 |
| donationnewday | Amount of donation points each new day | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- Both settings are read as integers before they are added (`''` in arithmetic is a TypeError on PHP 8).
- The new `donation` total is kept at 0 or more, since the column is unsigned and strict MariaDB would refuse a
  negative value if an administrator set a negative amount.
- `donationday/donationday.sql`: the `tid` value `''` became `NULL` (strict MariaDB refuses `''` for an integer
  auto-increment column), and the file was re-encoded from ISO-8859-1 to UTF-8 so the umlauts store correctly.

## Limits on Resurrection
- Points are added to `donation` (the lifetime total), so they mix with real donations, as in the original.

## Original
The unconverted module and its documentation: [`modules/donationday.php`](../../modules/donationday.php),
[`modules/donationday/`](../../modules/donationday/), [`docs/modules/donationday.md`](../../docs/modules/donationday.md).
