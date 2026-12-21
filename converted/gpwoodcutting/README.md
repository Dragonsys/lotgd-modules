# GP Profession Module -- Woodcutting

`gpwoodcutting.php` · **Category:** Profession · **Version:** 1.0.1 · **Author:** Derek

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The ready-made woodcutting and bowmaking profession of the GP Professions pack. Players chop tree trunks at The Lumberyard (up to a set number a day), saw them into logs (Log, Oak Log, Willow Log, Maple Log,
Yew Log) and fletch the logs into bows (1 to 15 attack) that they can wield or sell. A profession level (the cube root of the experience) unlocks the better trunks, logs and bows. The Woodcutting and
Fletching Guild has a workshop and a small shop (Koga's) where crafted items that were sold can be bought, and the Hall of Fame has rankings. No armor is defined, so the armor part stays empty. All names,
recipes, levels and prices are settings, and the profession works as soon as it is installed. The original needed three shared files from `modules/lib/`; their code is now inside
`gpwoodcutting.php`, so this module has no support folder.

## Installing on Resurrection
1. Unzip `gpwoodcutting.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gpwoodcutting.php` in `modules/`, its banner and `LICENSE` in `assets/gpwoodcutting/` and this README in
   `docs/gpwoodcutting/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gpwoodcutting` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gpwoodcutting'` to `resurrection_bundled_modules()` and
   `'gpwoodcutting' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
About 330 settings in groups, as in the original. Leave a name blank to hide that part.

| Group | What it holds |
|---|---|
| General | Own turns or forest fights (`useturns`), gathers a day (`numberdaily`, 10), the levels that may gather (`enterlevel` 2, `maxlevel` 14) and the message for higher levels, where the gathering place and the guild appear (forest or village, every village or one named town), Hall of Fame length, reset of the profession level at a dragon kill (`dklevel`), show what is missing (`needed`) |
| Basic Profession Settings | Woodcutting and Fletching, The Lumberyard, Tree Trunks, Logs, Woodcutting and Fletching Guild, and the verbs Chop, Saw and Fletch; the level from which the player may name an item (`namelvl`, 80; 0 for never) |
| Shop Settings | The shop's stock of each of the 15 armors and 15 weapons (0 at the start; it grows when players sell crafted items) |
| Gatherable Materials | Tree Trunk (level 1), Oak Tree Trunk (15), Willow Tree Trunk (30), Maple Tree Trunk (45), Yew Tree Trunk (60); five more slots are empty |
| Refinable Items | Log, Oak Log, Willow Log, Maple Log and Yew Log, each from 1 trunk of its wood (levels 1, 15, 30, 45, 60); five more slots are empty |
| Weapons and Armor | 15 bows from Short Bow (level 1) to Yew Recurve Bow (level 70), a short, a long and a recurve bow in each wood, each made from 1 or 2 logs, with a shop price from 48 to 10350 gold; the 15 armor names are empty |

Player preferences (`miningexp`, the 10 material counts, the 10 bar counts, `metalmined`, the three display switches) hold the player's profession state; `miningexp` is the profession experience
whatever the profession is called. `pending` shows the crafted item waiting to be worn or sold.

## Changes from the original
- Version raised from v0.9.8 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gpwoodcutting/gpwoodcutting.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard, and merged the three shared files (`gphook.php`, `gprun.php`, `gpfunc.php`) into the module as `gpwoodcutting_*` functions, so this profession shares no code or names with the other GP profession modules. The `superuser` hook that only listed the module was left out.
- Every step that changes something (gather, refine, craft, wear, sell, buy) is a POST button with the game's tokens, worked out again on the locked account. A link, a form sent twice, made by hand
  or sent after anything it depends on changed is refused and changes nothing.
- A crafted item waits on the bench (the `pending` preference) until it is worn or sold. In the original the wear and sell links were plain addresses, so each could be used again and again for free items or gold.
- A recipe that needs nothing (no ingredient amount, or no bars) is not offered; it would make free bars, items and experience. Two ingredient slots with the same material add up.
- The shop checks the weapon's own price for a weapon (the original checked the armor price) and that gold plus the refund covers the price. The stock is changed on a locked row, so two buyers cannot both take the last one.
- An item's name comes from the settings, never from the address. A custom name (from `namelvl`) is plain text: colour codes, angle brackets and control characters are removed and it is cut to 50 characters.
- With `useturns` off, a gather needs a forest fight left.
- The profession level uses an integer cube root. The Hall of Fame uses bound SQL, and its title uses the skill name (the original always said "Mining").
- Defense and attack never go below 0 when an item is replaced.
- Settings that the game has no type for were changed: the town settings are 25-character text settings.
- All own pages (the lumberyard, guild, workshop, shop, rankings) share one banner picture (`assets/gpwoodcutting/scene.webp`), shown through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- It can be installed together with `gpprof1`, `gpmining` and `gpskinning`: every one has its own settings, preferences, stock, links and function names. A player may follow several professions at once,
  each with its own level, materials and stat block; they share only the one weapon and one armor the player wears.
- Crafted armor and weapons are set directly on the player (as the original did); the game's own armor and weapon shops do not know the module's items.

## Original
The unconverted module and its documentation: [`classic-lotgd/gpwoodcutting.php`](../../classic-lotgd/gpwoodcutting.php),
[`docs/modules/gpwoodcutting.md`](../../docs/modules/gpwoodcutting.md). The shared files it used are in [`classic-lotgd/lib/`](../../classic-lotgd/lib/) (`gphook.php`, `gprun.php`, `gpfunc.php`); the pack's own folder is
[`classic-lotgd/gpmining/`](../../classic-lotgd/gpmining/) (`readme.txt` and a copy of `gpfunc.php`).
