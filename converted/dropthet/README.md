# Drop the T

`dropthet.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Eric Stevens

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A joke text filter from lotgd.net. Through the game's `holiday` text hook it wraps every letter "t" and "T" in game
text (output, nav labels and comments; not page titles) in the `` `t `` colour code. Players who set the "no holiday
cheer" preference are not affected. Enable it only as a deliberate gag.

## Installing on Resurrection
1. Copy `dropthet.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dropthet'` to `resurrection_bundled_modules()` and
   `'dropthet' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- Removed the `everyfooter` and `footer-popup` hooks, which only added an inline `<style>` element (grey, upright
  `<em>`). The Content Security Policy blocks inline style, and Resurrection's footer has no `headscript` slot.
- **Safe filter:** the original's plain `str_replace()` also hit the letter of a colour code (`` `t `` and `` `T ``
  are codes) and letters inside HTML tags and entities that a nav label or comment can carry, which broke the code or
  the markup. The filter now copies every colour/format code (a backtick and the character after it, `` `` `` included),
  every HTML tag (`<...>`) and every HTML entity (`&...;`) unchanged and wraps only the other "t"/"T" letters, exactly
  as before (`` `tt`t `` / `` `tT`t ``).
- `$args['type']` is read with `?? ''`, and the hook leaves non-text values alone.

## Limits on Resurrection
- `` `t `` is a colour (light brown) on Resurrection, as on stock 1.1.x, and the code does not switch back: from the
  first "t" on, the rest of each line is light brown. The original server seems to have mapped `` `t `` to a grey
  `<em>`, which Resurrection cannot do without inline style.
- Text a page prints as HTML (`output(..., true)`, `rawoutput()`) never passes through the `holiday` hook, so it is
  untouched.
- Test in a live game: activate it and open the village; text, nav labels and chat names should show light-brown "t"s
  with no stray backticks or broken links.

## Original
The unconverted module and its documentation: [`modules/dropthet.php`](../../modules/dropthet.php),
[`docs/modules/dropthet.md`](../../docs/modules/dropthet.md).
