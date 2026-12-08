# Commentary Icons: Race

`improbable-island/modules/commentaryicons_race.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows a race-and-gender icon on each comment, with "Male/Female <race>" as hover text.

## What it does
- When a player posts, the icon `images/icons/races/<race><m|f>.png` (race lowercased, spaces removed) is attached to the comment with the mouseover "Male <race>" or "Female <race>".
- Players can hide their own icon (`user_showmyrace`) or stop seeing other people's (`user_showraces`).
- A custom race from `commentaryicons_customrace` / `hunterslodge_customrace` overrides this icon because those run later.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showmyrace | Show an icon for my character's race in commentary areas | 1 |
| user_showraces | Show icons for other characters' races in commentary areas | 1 |

## Hooks
- `postcomment` (priority 10) – adds the race icon.
- `commentbuffer` – removes it for viewers who turned it off.

## Database & files
- Expects icons in `images/icons/races/` (not in this repo). A few race images (`Human.png`, `Kittymorph.png`, `Zombie.png`) are in `modules/commentaryinfo/`, but under different names.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`, `commentbuffer`).
- `strtr($racefilename, " '-_.!,", "")` does nothing (an empty replacement string means no characters are translated), so punctuation in race names stays in the file name; only spaces are removed.
