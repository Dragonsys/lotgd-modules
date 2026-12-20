# Konohamaru

`classic-lotgd/konohamaru.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** bingobook, alignment
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A village event where Konohamaru's gang offers to prank a random player from your bingo book for gems. The victim suffers a random penalty at their next new day and both sides get a mail. Once he has been seen often enough, he starts throwing rocks at players in Konohagakure.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- **Village event** (weight 25): a figure asks if you want to get rid of somebody.
  - **Yes → Ask for a Prank:** picks a random entry from the player's bingo book (`bingobook` module) and asks for `e_rand(2, √DK + 1)` gems. Paying queues the prank on the target.
  - **No:** 25% chance of +1 charm.
  - **Beat him up** (only after 800 global sightings): flavour text and image.
- **Target's new day:** for each queued prank one penalty is rolled (1–100):
  - 91+: lose 1–2 gems (if more than 2).
  - 81–90: lose 500 to half their gold + 1 (if over 3000 gold).
  - 41–80: lose 3 to turns/3 + 1 turns.
  - otherwise: lose 3 to min(charm/3, 30) + 1 charm.
  The victim is told who ordered it; the orderer gets a system mail with the result.
- **Konohagakure village** (depends on global `seen` count): over 300 he throws a rock (-1 HP), over 1200 a second one (-1 HP); if HP drops below 0 the player loses 20% experience and gets only a shades link. Over 3000 he settles down and is just described. Players with 0 DKs and under 10 HP are spared.

## Settings
| Setting | Description | Default |
|---|---|---|
| seen | Overall times seen | 0 |
| konohamaru | Name of Konohamaru | `` `xK`yono`2ha`ymaru `` |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| prank | Serialized list of players who ordered a prank on this player (view only) | (empty) |

## Hooks
- `newday` – executes queued pranks.
- `village-Konohagakure` – rock throwing / settled-down text.
- Event hook `village` – weight 25.

## Database & files
- Reads `accounts` for orderer names; uses `modules/bingobook/func.php` (`bingobook_massgetfull`).
- Images `modules/konohamaru/action.jpg` and `beatup.jpg`, shown if the player enabled `addimages`.

## Notes
- After paying, `specialinc` is not cleared, so the event starts again on the next village page.
- The rock "death" does not set `alive=0`, so the shades link just returns the player to the village; only the 20% experience loss sticks.
- Charm can go negative; gem/gold debug log lines print "Array" for the orderer.
- `alignment` is listed as required but not used. A global helper `k_addimage()` is declared without the module prefix.
