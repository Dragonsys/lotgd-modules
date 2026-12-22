# Circulum Vitae

`classic-lotgd/circulum.php` · **Category:** Circulum Vitae · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None
**Source:** circulum.zip from dragonprime-reborn.ca

## Summary
A "rebirth" system: once a player has enough dragon kills they can reset their character in a secret forest cave in exchange for a permanent bonus supplied by add-on modules (circulum_giveturns, circulum_atk, circulum_def, circulum_exp, circulumregen, circulumdmgshld). The core module only performs the reset and handles titles; it offers no bonuses on its own.

## Resurrection compatibility
**Not planned for conversion.** None of the Circulum Vitae rebirth system or its add-ons is being converted.

**Works on Resurrection v1.1.0, with one part lost.** Rebirth works, but the free new day right after the reset is refused, because the core allows one new day per game day. The module sets `lasthit` to 0000-00-00 in `modules/circulum/run/hiddencave.php` (lines 20-26) and links "It is a new day!" to `newday.php`, but the Resurrection v1.1.0 source checks the `lastnewday` marker first (`lib/newday_daily.php:126-130`), so no second new day is given that game day. The reset itself (a field reset like `dragon.php`'s, with race and specialty chosen again) would be porting work.

## What it does
- **Forest**: players with at least `dks` dragon kills (default 150) see "The Secret Cave" under "Secrets".
- **Cave**: an old man explains the trade. "Let's see it" lists the rewards that add-on modules return through the `circulum-items` hook; rewards already at their stack limit show as inactive navs. If no add-on is installed he has nothing to offer.
- Choosing a reward asks for confirmation, then:
  - fires `circulum-chosen` so the add-on records the choice;
  - fires `circulum-prereset` (used by circulum_presave to snapshot the character);
  - resets every `accounts` column that is not marked "keep" to its database default (acctid, email, title, login, password and translatorlanguages are always skipped). By default it keeps identity/login data, marriage, donation points, clan and bio, and resets DKs, gems, mount, charm, dragon points, etc.;
  - sets gold to `startgold`, gems to `startgems`, max HP to `maxhitpoints` (unless those columns are marked "keep"), and recalculates the DK title from the (now reset) dragon kills;
  - deletes `module_userprefs` rows for any module names returned by the `circulum-moduleprefs` hook;
  - increments `circuli`, logs to debuglog, posts "X was reborn!" in the news and gives an immediate new day.
- **Bio**: if `showcirculum` is on and the player has at least one CV, "Honourable Title: ..." is shown, taken from the title editor.
- **Grotto** (megausers only): "Circulum Vitae Editor" with
  - **Reset editor**: a yes/no form listing every `accounts` column; "yes" means keep the column through a rebirth;
  - **Title editor**: add/edit/delete a male and female title per number of CVs.
- The readme explains that admins are expected to write their own reward modules using circulum_giveturns as a template, and how to add module names to the `circulum-moduleprefs` hook. It states the module is only safe on 1.1.1 and up. Readme: `modules/circulum/README.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| dks | At how many DKs the CV becomes available | 150 |
| showcirculum | Show a title in the user's bio | 1 |
| startgold | Gold the reset player gets (overridden if "gold" is kept in the editor) | 500 |
| startgems | Gems the reset player gets (overridden if "gems" is kept) | 0 |
| maxhitpoints | Max hitpoints the reset player gets (overridden if kept) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| circuli | Number of CVs the player has done | 0 |

## Hooks
- `dk-preserve` (priority 1): registered but not handled in `dohook`.
- `superuser`: editor link for megausers.
- `bioinfo` (priority 50): honourable title.
- `forest` (priority 50): Secret Cave link.
- Provides hooks: `circulum-items`, `circulum-chosen`, `circulum-prereset`, `circulum-moduleprefs`.

## Database & files
- No tables. The keep/reset field list is stored as a serialized module objpref (`circulum_nochangearray`); titles are objprefs of type `circulum_title`.
- Helper files: `modules/circulum/func/circulum_nochange.php` (default keep list, title functions), `modules/circulum/func/circulum_reset.php` (the reset), `modules/circulum/run/editor.php`, `modules/circulum/run/hiddencave.php`. `modules/circulum/circulum/` is an identical duplicate from the archive.

## Notes
- PHP compatibility: the editor uses `mysql_num_fields()`/`mysql_field_name()` (removed in PHP 7) and `each()` (removed in PHP 8); the helper files start with the `<?` short open tag, so they need `short_open_tag` enabled.
- `run()` does `require("modules/circulum/run/$op.php")`; with no `op` it looks for `default.php`, which does not exist (fatal error). The op comes from links only, so this is not exploitable under forced navigation.
- The cave steps do not check the DK requirement again; they trust the forest link.
- `circulum_get_maxgendertitle()` selects titles with `objid <= N` but has no `ORDER BY`, so it may return a lower-tier title instead of the highest one the player qualifies for.
- The reset writes column defaults into the session and relies on the normal save; any column not marked keep is wiped, so review the reset editor before going live.
