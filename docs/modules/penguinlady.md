# The penguin Lady

`classic-lotgd/penguinlady.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** Squirrellady by CortalUX, modified by Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A two-part daily event, a penguin reskin of CortalUX's Squirrel Lady. A madman in the village asks for help, and the player then meets the thread-stealing penguins in the forest, to fight them for a big gold reward or try to bribe them.

## Resurrection compatibility
**Not planned for conversion.** It is a penguin reskin of `squirrellady` with stronger monsters, and `squirrellady` already covers it.

## What it does
- **Village event** (weight 100 until seen that day): Darkmaster Pengu rants about penguins stealing his threads. Seeing it unlocks the forest part.
- **Forest event** (weight 100 once the village part was seen and the penguins have not been met today):
  - **Hunt them down!**: fight "Evil penguins" (level −1, attack and defense 1.5–2.3× the player's, HP 75% of the player's max HP). Running is impossible. Win: full heal and 1500–3000 gold. Lose: death, all gold on hand lost, -10% experience.
  - **Try to Bribe them!**, rolled 1–10:
    - 1–4: one of three outcomes: all gold lost and +1 gem; gold set to exactly 100 and +1 gem; or all gold lost.
    - 5–7: the penguins attack (same fight).
    - 8–10: +1 gem, and hitpoints set to 5.
- New day: both flags reset, so the chain can happen once per day.

## Settings
| Setting | Description | Default |
|---|---|---|
| damn | The exclamation (uppercased automatically) | Kuso |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| penguinLady | Seen the Lady this new day? | No |
| penguins | Seen the penguins? | No |

## Hooks
- `newday`: resets both prefs.
- Event hook `forest`: `penguinlady_chance('forest')`.
- Event hook `village`: `penguinlady_chance('village')`.

## Database & files
None.

## Notes
- The "1–4" bribe branch with gold set to 100 can increase or decrease gold, depending on what the player carried.
- The 8–10 bribe branch does not clear `specialinc` and adds no navs, so the player is left without navigation and the forest event restarts on the next forest visit, which allows another bribe roll.
- The victory reward (full heal plus 1500–3000 gold) is large compared with most forest events.
