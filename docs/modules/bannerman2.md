# bannerman2

`classic-lotgd/bannerman2.php` · **Category:** PQcomp · **Version:** 2.01 · **Author:** Lonny Luberts
**Requires:** None
**Source:** bannerman.zip from dragonprime-reborn.ca

## Summary
Shows one randomly chosen block of raw HTML (an ad or banner code) at the bottom of every page, with a simple editor for the codes. Access to the editor is controlled by a per-player flag rather than superuser rights.

## What it does
- **Every page footer**: picks a random row from the `banners` table and outputs its `code` as raw HTML, centred.
- **Banner Editor** (grotto "Editors" nav, shown only to users whose `administrate` pref is set): one textarea per banner plus an empty one for a new banner. Saving inserts new codes, updates changed ones, and deletes banners whose code was cleared.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| administrate | Admin/Moderator access to the banner editor | No |

## Hooks
- `everyfooter`: outputs a random banner.
- `superuser`: editor nav for users with `administrate`.

## Database & files
Creates table `banners` (`id`, `code`); dropped on uninstall.

## Notes
- `bannerman2_run()` copies every GET and POST value into local variables (`$$key = $value`, a register_globals emulation) and has no access check of its own; it relies on the grotto nav. POSTed banner code is put into SQL unescaped (anyone with the editor can inject SQL) and is output unescaped on every page by design.
- Install uses `CREATE TABLE … TYPE=MyISAM`, which modern MySQL rejects; the table is then missing and the footer hook queries a non-existent table on every page.
- With no banners, `e_rand(1, 0)` is called; the footer runs two queries (count + full table read) on every page load.
