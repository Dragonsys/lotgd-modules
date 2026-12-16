# Arcadia Village

`arcadia.php` · **Category:** Village · **Version:** 3.0.1 · **Author:** Dhampir Kampf

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A private "City of Gods" page. A link under the village's City Gates section leads there for players with at least
`adks` dragon kills (default 31) who are not banned, or for anyone an admin allows through the `allowed` preference.
The page has a welcome text, a chat area (section `arcadia`, 25 lines), links to the forest and the village, and an
"Other" section of up to ten links whose titles and addresses are settings (by default MightyE's Weaponry, Pegasus
Armor, the bank, the stables and the inn).

## Installing on Resurrection
1. Copy `arcadia.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `arcadia` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'arcadia'` to `resurrection_bundled_modules()` and
   `'arcadia' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| adks | Dragon kills needed to visit Arcadia | int | 31 |
| nav1 / nav1url | Title and address of link 1 | text | MightyE's Weaponry / weapons.php |
| nav2 / nav2url | Title and address of link 2 | text | Pegasus Armor / armor.php |
| nav3 / nav3url | Title and address of link 3 | text | Ye Olde Bank / bank.php |
| nav4 / nav4url | Title and address of link 4 | text | Merick's Stables / stables.php |
| nav5 / nav5url | Title and address of link 5 | text | The Inn / inn.php |
| nav6 to nav10 (and their url) | Titles and addresses of links 6 to 10 | text | empty |

| Preference | Description | Type | Default |
|---|---|---|---|
| banned | Is the player banned from Arcadia | bool | 0 |
| allowed | Is the player allowed to visit Arcadia | bool | 0 |

## Changes from the original
- Version raised from 2.1 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/arcadia/arcadia.zip>). Nothing else changed from the tested 3.0.
- The file started with the short open tag `<?`; it is now `<?php`, followed by the entry guard. Dropped the closing `?>`.
- Removed `require_once("common.php")` (the game has already loaded it).
- The heading used `<font style='font-size: 14pt;'>`; it is now the game's larger-text helper
  (`resurrection_presentation('larger')`).
- The village nav is added once. The original added it twice for a player who both had enough dragon kills and was
  allowed. The rule is unchanged: not banned and enough dragon kills, or allowed (a banned player who is allowed still
  gets in, as in the original).
- The settings and preferences are read as whole numbers and every `get_module_setting()`/`get_module_pref()` names
  the module; the `village` hook reads its `gatenav` arguments with defaults.
- The ten links are added in a loop. An empty slot (no title and no address) adds nothing; 1.1.2 added a blank nav
  for each. The titles are translated as before; the addresses no longer go through `translate_inline()`.
- The page body no longer sits inside `if ($op=="")`: the original showed nothing (and never reached `page_footer()`)
  for any other `op`.

## Limits on Resurrection
- The link addresses are whatever the admin types; the game only lets a player follow them because the page offers
  them. Use paths on this game (the defaults are).
- Arcadia shares the `arcadia` chat section with the Arcadian District module, as in the original.

## Original
The unconverted module and its documentation: [`modules/arcadia.php`](../../modules/arcadia.php),
[`docs/modules/arcadia.md`](../../docs/modules/arcadia.md).
