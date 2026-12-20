# Gardens of the Races

`rassengaerten.php` · **Category:** gardens · **Version:** 2.0.1 · **Author:** Apollon

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a roleplay garden for each race to the Gardens: Elves, Humans, Dwarves, Trolls and Dark Elves. Each garden has its own name and village (settings), a description, and its own chat
("Whisper here"), and only players of that race may enter; everyone else is told the garden is not open to them. Under **Gardens of the Races** the gardens page links each garden in the village
it is set to. The Dark Elf garden is shown only while the game has a Dark Elf race. The module was translated from German.

## Installing on Resurrection
1. Unzip `rassengaerten.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rassengaerten.php` in `modules/`, its banner and `LICENSE` in `assets/rassengaerten/` and this README in
   `docs/rassengaerten/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rassengaerten` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rassengaerten'` to `resurrection_bundled_modules()` and
   `'rassengaerten' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
For each garden a name (text, up to 50 characters) and the village where it appears (text, up to 25 characters; each follows a rename of the village).

| Garden | Name setting (default) | Village setting |
|---|---|---|
| Elves | garten1 (Garden of the Singing Forests) | garten11 |
| Humans | garten2 (City Park) | garten22 |
| Dwarves | garten3 (Garden of the Ringing Gems) | garten33 |
| Trolls | garten4 (Garden of the Deep Mud Pits) | garten44 |
| Dark Elves | garten5 (Garden of Dark Shadows) | garten55 |

The village settings start as the game's village name. There are no player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rassengaerten/rassengaerten.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **The install works.** `rassengaerten_install()` returned `false`, so the Modules page reported a failed install; it returns `true`.
- **The links work.** They pointed to `runmodule.php?module=1garten` and so on (a module that does not exist); they go to `runmodule.php?module=rassengaerten&op=elf|human|dwarf|troll|darkelf`.
- **The race checks match how Resurrection stores a race.** The game stores the capitalised names (`Elf`, `Human`, `Dwarf`, `Troll`); the original compared with lower-case words, so nobody was admitted.
  The Dark Elf garden admits the name `DarkElf` or `Dark Elf`, which is what a Dark Elf race module stores.
- **The Dark Elf garden is shown only when the game has that race** (a race module that offers it must be active), because the four bundled races do not include it; otherwise the link would lead nowhere.
  Its page can still be opened and refuses everyone else.
- The Dark Elf location setting was named `agarten55` but read as `garten55`; it is `garten55` now. Its village text used the troll garden's name by mistake; it uses its own.
- Setting types: the village settings were `location` settings, a type Resurrection cannot save; they are 25-character text settings. The names are 50-character text settings.
- **Translated from German into English:** the module name, the setting titles and labels, the default garden names, every garden description, the refusal ("Sorry, this garden is open only to ...") and the
  chat prompts and verbs (breathe, say, boast, grunt, murmur "with a smile"). The file is saved as UTF-8 (the original was Latin-1). One word in the dwarf garden's text, "Dioder", is not a word; it became "gigantic gemstones" (a guess).
- The gardens page heading "Gardens of the Races" is new: the original asked the hook for a heading and a schema the game does not give, which is a PHP error on Resurrection. The stray apostrophe in the elf garden's link (`%s'`) is gone.
- **Chat sections have fixed names** (`rg-elf`, `rg-human`, `rg-dwarf`, `rg-troll`, `rg-darkelf`). The original used the garden's name from the settings as the section, which Resurrection does not accept (a section is 1 to 20 letters,
  digits, `_` or `-`), and passed the same name as the translation schema. Renaming a garden no longer loses its chat. The five sections are listed in Moderation (new `moderate` hook), under the garden's name.
- A refused visitor now gets a proper page (the original printed text with no page header), and an unknown or missing garden is refused with a message and a link back. `checkday()` runs as on the game's other garden pages.
- The `changesetting` hook follows a village rename for each of the five gardens.
- The module's pages share one banner picture (`assets/rassengaerten/scene.webp`) through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).
- The support file `modules/rassengaerten/Rassegaerten.txt` (a note, in German, that the module can be extended to more races, asking for a mail about changes) is not included.

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- Only the four bundled races have a garden you can enter out of the box. The Dark Elf garden needs a race module for Dark Elves that stores `DarkElf` or `Dark Elf` (none is bundled). More races mean more entries in
  `rassengaerten_gardens()`.
- Without the Cities module the game has one village, so every garden is set to it; a garden set to a village that does not exist is not offered.

## Original
The unconverted module and its documentation: [`classic-lotgd/rassengaerten.php`](../../classic-lotgd/rassengaerten.php), [`classic-lotgd/rassengaerten/`](../../classic-lotgd/rassengaerten/),
[`docs/modules/rassengaerten.md`](../../docs/modules/rassengaerten.md).
