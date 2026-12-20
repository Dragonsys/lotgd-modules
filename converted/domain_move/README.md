# Domain Has Moved Notifier

`domain_move.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Replaces the home page with a "This website has moved" page when a visitor arrives through an address you do not want
used any more, with your own message and a link to the new address. You give a pattern of valid addresses (a visitor
whose address does not match it is shown the notice), a pattern of invalid addresses (a visitor whose address matches
it is shown the notice), or both. Useful after moving a game to a new domain.

## Installing on Resurrection
1. Copy `domain_move.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `domain_move` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'domain_move'` to `resurrection_bundled_modules()` and
   `'domain_move' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Then open the module's settings and
   fill in the lists, the new address and the message.

## Settings
| Setting | Description | Default |
|---|---|---|
| valid_list | Pattern of valid addresses (a regular expression matched against `http://HOST/` followed by the request path); an address that does not match shows the notice | empty |
| invalid_list | Pattern of invalid addresses; an address that matches shows the notice | empty |
| dest_url | Full address of the new site (`http://` or `https://`) | empty |
| message | Text shown on the notice (a textarea) | Please update your bookmarks. |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/domain_move/domain_move.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The three address settings are now empty by default. The original defaults pointed at the original author's own
  domain, so installing the module turned the home page of any other site into the moved page. With both lists empty
  the module does nothing.
- A pattern the regular expression engine cannot read never stops the home page: a broken valid list is not held
  against the visitor, and a broken invalid list matches nothing. Slashes in a pattern are escaped for you.
- A visitor who already reached the new address (the host of `dest_url`) is never shown the notice, so a wrong list
  cannot lock out the live site.
- The message is printed as text (HTML in it is shown as characters; colour codes and new lines work). The link to the
  new address appears only for an `http://` or `https://` address and is escaped; any other kind of address is not
  turned into a link.
- The original checked, when the settings were saved, that the new address matched the valid list and restored all
  four settings if not. That hook is not fired by Resurrection, and the check also had a wrong test, so it is gone:
  check your lists yourself by opening the home page by the old and the new address.
- The moved page is drawn in the game's popup frame.

## Limits on Resurrection
- No check happens when the settings are saved (see above).
- The page is a plain popup frame: it has no scene picture, so the module has no banner.
- Behind a proxy the module sees the host the proxy passes on, as the original did.

## Original
The unconverted module and its documentation: [`classic-lotgd/domain_move.php`](../../classic-lotgd/domain_move.php),
[`docs/modules/domain_move.md`](../../docs/modules/domain_move.md).
