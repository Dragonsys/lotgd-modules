# Beach - Sandcastle Contest

`classic-lotgd/beach_sandcastle.php` · **Category:** incity · **Version:** 1.0 · **Author:** idea by eph, using code by Red Yates
**Requires:** Beach Resort (checked at install, not declared)
**Source:** beach.zip from dragonprime-reborn.ca

## Summary
A daily gold gamble at the Beach Resort (a reskin of the Pumpkin Carving Contest), plus an option to trample other people's sandcastles.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this contest falls under that.

## What it does
- **Beach nav**: "Sandcastle Contest". The judge Guy offers a build for `cost` gold (default 40), `perday` times per day.
- **Build** (roll 1–30):
  - 30 (1 in 30): win – 4 × cost back, "Sandcastle Master" buff (attack ×1.03, defence ×1.01, 15 rounds), and the player becomes the displayed winner on the beach description.
  - 21–29: 2 × cost back.
  - 11–20: cost back.
  - 1–10: nothing.
- **Trample** (offered on the main page while builds remain; `trampleperday` per day, roll 1–4):
  - 1: find a gem.
  - 2–3: crying children. With the alignment module, players with alignment below 10 get the title "Big Bad Meanie" (and a news line); others lose 3 alignment.
  - 4: Guy beats you to 1 HP, news line.
- Counters reset at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Builds per day | 1 |
| trampleperday | Tramples per day | 1 |
| cost | Cost to build | 40 |
| winner | Account id of the displayed winner | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Builds today | 0 |
| tramples | Tramples today | 0 |

## Hooks
- `beach`: nav.
- `newday`: resets counters.
- `beach-desc`: shows the winner's castle on the beach page.

## Database & files
None.

## Notes
- The winner name is cached as `beach_sandcastlewinner` and the cache is not cleared when a new winner is set, so the old name shows until the cache expires.
- Trample cases 5–8 are unreachable (roll is 1–4).
- The title is changed directly with `change_player_title`, replacing any existing title.
- Has the same top-of-file "download" snippet as the Beach module.
