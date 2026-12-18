# Internal Clan Description

`inclandesc.php` · **Category:** Clan · **Version:** 2.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Gives each clan a second description that only its members can read. It is printed on the clan hall page for members. The
leader (and founder) can change it, and can allow officers to change it too, from a "Change Internal Description" link in
the clan hall. Applicants, other clans and visitors never see it.

## Installing on Resurrection
1. Copy `inclandesc.php` into the game's `modules/` folder. Copy the `assets/inclandesc` folder into the game's `assets/` folder.
2. Resurrection only installs modules on its bundled list. Add `'inclandesc'` to `resurrection_bundled_modules()` and
   `'inclandesc' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. The module stores three values for each clan (clan preferences, which the game has no editor for; the module's own
page changes them): the text (`intclandesc`), whether officers may change it (`offset`), and the account that set it (`id`).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- The original used the `header-clan` hook, so the description showed on other clan pages and to applicants and to
  players who were not members. It is now printed only on the clan hall page, for members of that clan.
- The change page checks the rank: leader or founder, or an officer while the clan allows it; anyone else gets a 403 page with a way back.
- The text is saved, the officer switch is turned, and the text is cleared with POST forms that carry the game's tokens; a
  link in the address bar changes nothing, and a form sent twice or made by hand is refused.
- The original reset the officer switch to off every time the leader opened the page; it now keeps its setting and has its own button.
- After saving, the page shows the new text (the original showed the old one). An empty text clears the description.
- The text is at most 2000 characters; it must be valid UTF-8; line breaks and colour codes work; a lone grave accent at the end is
  dropped, tags are shown as text, and a percent sign prints as typed.
- The clan preference `id` had an empty default (`int|`); it is `int|0`.
- The module has its own banner picture (`assets/inclandesc/scene.webp`), shown above the change page through the game's
  `scene` hook (Resurrection Enhanced 1.8.0 or later). The picture shipped is a placeholder copy of another module's banner
  until I generate this module's own.

## Limits on Resurrection
- The text and its settings are not editable in the game's clan editor (it has no clan preferences screen); use the module's own page.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`modules/inclandesc.php`](../../modules/inclandesc.php),
[`docs/modules/inclandesc.md`](../../docs/modules/inclandesc.md).
