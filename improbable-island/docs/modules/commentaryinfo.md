# Commentary Info

`improbable-island/modules/commentaryinfo.php` · **Category:** Experimental · **Version:** 2008-12-04 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
The older, all-in-one version of Improbable Island's commentary icons: next to each chat line it shows the poster's online status, race, donator tier and weapon, and lets players "whisper" privately to someone in the same chat area. Later split into the `commentaryicons_*` modules.

## What it does
- **Icons per comment** (for viewers with `user_usecommentaryextras` on): the poster's id is taken from the bio link in the comment line, their account is read (cached per poster), and the line is prefixed with:
  - Online status: Logged Out, Logged In, or Nearby (same chat section as the viewer, based on `loc`).
  - Race/gender icon `/images/races/<race><m|f>.png`.
  - Donator icon for more than 100 / 1000 / 2000 donation points.
  - Weapon icon `images/weapons/<weapon>.png` or "Weapon: <name>" (if `user_showweapons`).
  - Players can hide their own race and weapon (`user_hidemyinfo`).
- **Whisper ("Close Talk"):** clicking a Nearby icon opens a private commentary section `closetalk-<lower id>-<higher id>` between the two players (25 lines), with a link back to the page they came from.
- **Location tracking:** entering a commentary area stores the section in `loc`; entering the forest or world map clears it.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| loc | Player location (current commentary section) | (empty) |
| lastplace | Place where the player started whispering (unused) | (empty) |
| user_usecommentaryextras | Show extra information about each player in commentary areas | 1 |
| user_showweapons | Show weapon icons | 1 |
| user_linebreak | Put a blank line between lines of commentary | 0 |
| user_showinline | Show icons on the same line as the text | 1 |
| user_hidemyinfo | Hide my race and weapon icons from other players | 0 |

## Hooks
- `viewcommentary` – adds the icons to each comment line (one cached query per poster).
- `viewcommentaryheader` – records the viewer's section in `loc`.
- `forest`, `worldnav` – clear `loc`.

## Database & files
- Reads `accounts` (race, sex, donation, weapon, loggedin, laston, name).
- Bundled images in `modules/commentaryinfo/`: `online.png`, `offline.png`, `nearby.png`, `donator.png`, `donator1-3.png`, `male.png`, `female.png`, `Human.png`, `Kittymorph.png`, `Zombie.png`. The code only uses the online/offline/nearby and donator1-3 images (by absolute path `/modules/commentaryinfo/...`, so the game must be at the web root). Race and weapon icons are expected in `/images/races/` and `images/weapons/`, which are not included.

## Notes
- Needs Improbable Island core: the `viewcommentaryheader` hook and a `viewcommentary` hook that passes `commentline`; `worldnav` comes from the world map module. Could be adapted to stock core with work on the hooks.
- The whisper page puts `player` from the query string into SQL unquoted (`WHERE acctid=$player`). The module does not override forced navigation, so players cannot alter it; still worth casting to int.
- Whisper sections are only private by obscurity: anyone given a nav to `closetalk-A-B` can read it, but links are only generated for the two participants.
- `$out`, `$close`, `$race`, `$weapon` and `$donation` can be used uninitialised (PHP notices), and `$userid` is undefined when no bio link is found.
- Same `strtr(..., "")` no-op as `commentaryicons_race`, so punctuation is not stripped from race file names.
