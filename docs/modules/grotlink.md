# Grotto Links

`classic-lotgd/grotlink.php` · **Category:** Administrative · **Version:** 1.5 · **Author:** CortalUX
**Requires:** None
**Source:** grotlink.zip from dragonprime-reborn.ca

## Summary
A staff convenience: a show/hide drop-down of shortcut links (village, grotto, editors, moderation, etc.) shown in the charstats, page header or footer for users who have been granted access.

## Resurrection compatibility
**Not planned for conversion.** The core already shows Superuser links on every game page.

## What it does
- Only shown to accounts whose `grotlink` pref is 1 (set automatically for the installing superuser on first install; grant others in the user editor).
- Each such user chooses in Preferences where the list appears (charstats, footer or header), whether it starts hidden, and which groups to include:
  - Always: The Village.
  - Comment link (`check_clink`): Comment Moderation, for SU_EDIT_COMMENTS.
  - Preference link: prefs.php.
  - Other links: Forest, Bank, Inn, Clan Halls.
  - Grotto links: Grotto, New Day, petitions, bios, nasty words, donators, paylog, raw SQL, untranslated, user editor, retitler, creatures, taunts, mounts, loot, weapons, armor, modules, game settings, referers, stats, each only when the user has the matching superuser flag; plus links to modloc, claneditor, checkmodvers, riddles, quotes and drinks editors when those modules are active. Other modules can add entries via the `grottolink-form` hook.
- Choosing an entry and clicking "Go!" jumps straight to that page.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| check_linkloc | Where links appear: Charstats, Footer, Header | Charstats |
| check_glink | Show grotto links | Yes |
| check_clink | Show comment link | Yes |
| check_plink | Show preference link | Yes |
| check_olink | Show other links | Yes |
| check_hide | Hidden or visible when the page loads | Hidden |
| grotlink | Can use/see Grotto Links | No |

## Hooks
- `charstats`, `everyheader`, `everyfooter`: output the drop-down in the chosen place.
- `checkuserpref`: controls which prefs the user can see in Preferences.
- Provides hook `grottolink-form`.

## Database & files
None. Readme: `modules/grotlink/readme.txt`.

## Notes
- Every listed URL is whitelisted with `addnav("", url)` on every page, so users with access can jump from anywhere (including mid-fight or while dead) to the forest, inn, a new day, etc. This is intended for staff but means granting `grotlink` to a normal player lets them bypass navigation. Only the grotto group is whitelisted, though: when `check_glink` is off the village/forest/prefs entries are not whitelisted and lead to badnav.
- Module links are built with single quotes (`'runmodule.php?module=$name'`), so they all point to the literal `module=$name` and are broken; they also overwrite each other in the array.
- In `checkuserpref`, `$args['name']='check_hide'` is an assignment instead of a comparison, so every grotlink pref is shown to users with access, regardless of their flags.
- `override_forced_nav` is set but the run function is empty, so it has no effect.
