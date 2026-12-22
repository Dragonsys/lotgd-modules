# Lily Pond

`classic-lotgd/lilypond.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** Shawn Strider, converted by Chris Vorndran
**Requires:** drinks 1.1
**Source:** lilypond.zip from dragonprime-reborn.ca

## Summary
A once-a-day spot in the gardens where a sober player can relax by a pond for a small random bonus. Drunk players fall asleep in the flowerbed and lose charm.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- "The Lily Pond" nav in the gardens (Explore section).
- **Sober (drunkenness < 60) and not yet visited today**: "Enjoy the Scenery" gives one random outcome (1 in 10 each, last 2 in 10):
  - bee sting (attack ×0.5 for 5 rounds);
  - +1 turn;
  - meditation: +`turns` turns (default 3) and attack ×1.1 for 5 rounds;
  - 4 gold;
  - "Rest" buff (attack ×1.1, 5 rounds) – also the outcome for 9–10;
  - nothing (frog, elf);
  - a news line about an "Eythgim Champion" spying on the capital.
- **Otherwise**: the player falls asleep with the frogs, loses `charm` charm (only if they have more than that), gets a news line, and their drunkenness drops by the same amount.
- `visit` resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| charm | Charm lost to the frogs | 5 |
| turns | Turns gained from meditation (1–5) | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Has user visited the Lily Pond today | 0 |

## Hooks
- `gardens` – nav.
- `newday` – resets `visit`.

## Database & files
None. Reads/writes the drinks module's `drunkeness` pref.

## Notes
- A sober player who returns after already visiting today is treated like a drunk: they get the frog outcome and lose charm on every repeat visit.
- The bee-sting text says "you gain a few points of experience" but no experience is given.
- The file starts with the short tag `<?`; it will not load where `short_open_tag` is off.
