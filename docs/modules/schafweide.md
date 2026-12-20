# Schafweide

`classic-lotgd/schafweide.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** Seekey nach Ideen und mit Hilfe von Feyaria und Pamina
**Requires:** changename 1.13
**Source:** schafweide.zip from dragonprime-reborn.ca

## Summary
German-language admin tool against players with unsuitable names. Players whose name an admin has forcibly changed (with the changename module) are confined to a "sheep pasture" chat until they petition for a new name, and their chat lines get sheep noises. It does not run on PHP 8.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is German-only and broken on PHP 8.

## What it does
- Adds a "Schafweide" (sheep pasture) link in the forest and village, a commentary area also listed for moderation.
- On forest/village pages, if the player's base name is the changename module's `basename` followed by a number between 1 and `alertnum`, `alerthit` is set: a German warning tells them to petition for a new name, all navigation except the pasture is blocked and the page ends there.
- In the pasture, flagged players see the warning, FAQ, rules (creationaddon), preferences and logout links.
- Comments of flagged players get "blökend" and "*bläök*/*mäöh*" inserted.

## Settings
| Setting | Description | Default |
|---|---|---|
| alertnum | Changed names with a number up to this go to the pasture | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alerthit | Player is on the pasture | 0 |
| changetext | Alter the player's comment text (read as a setting, not used) | 1 |

## Hooks
- `moderate`: adds the commentary section.
- `forest`, `village`: pasture link and the confinement check.
- `commentary`: munges flagged players' comments.
- `footer-prefs`: restricts navigation for flagged players.

## Database & files
No tables. Commentary section `schafweide`.

## Notes
- **PHP 8:** the hook uses `$session[user][acctid]`, `$args[acctid]` and `$args[login]` (bare constants) on every call, and the run page tests `!op==""`; these are fatal errors on PHP 8, and since the hooks run on every village and forest page the game breaks.
- With the default `alertnum` of 0 nobody is ever trapped.
- The `village` case has no `break` and falls into `forest`; it first clears `alerthit`. `schafweide_munge2` is unused.
- Text is German only.
