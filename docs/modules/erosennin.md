# Ero Sennin - The Perverted Hermit

`classic-lotgd/erosennin.php` · **Category:** Forest Specials · **Version:** 1.02 · **Author:** Oliver Brendel
**Requires:** None
**Source:** erosennin.zip from dragonprime-reborn.ca

## Summary
A Naruto-themed forest special: the player finds an old hermit (Jiraiya/"Ero-Sennin") peeping into a bath house and can join him, scold him (and fight his summoned frogs), or walk away. Content is suggestive (voyeurism jokes).

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters (Jiraiya and his toad summons).

## What it does
- Forest special event (weight 100).
- **Walk away**: nothing.
- **Peek Together**:
  - Female characters with charm above `charme` (default 30) get stalked: a 100-round debuff (attack ×0.8, defence ×0.9) that survives new days.
  - Then a 1–3 roll: 1 = 30-round buff (attack ×1.2, defence ×1.1); 2 = nothing; 3 = beaten up by the bathers, HP set to a random 1–half of current, news entry.
  - If not beaten, a further 1 in 3 chance he teaches you a secret: +2 attack (lost at the next dragon kill when stats reset).
- **Call To Order**: he summons a fighter based on your level:
  - below 5: "a small Frog Warrior"; 5–9: "a Greater Frog Warrior"; 10+: "Gamabunta", the frog boss. If your own mount's name contains "Gamabunta", your mount is suspended and you fight it instead (it returns after the fight).
  - Win: gain `experienceloss`% of your experience, news entry. Lose: lose that percentage of experience and all gold, news entry, link to the Shades.
  - Superusers with SU_DEVELOPER get an "Escape to Village" link during the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name (coloured) of Ero-Sennin | `QEro-`gSennin |
| charme | Charm value for female players to get stalked | 30 |
| experienceloss | Percentage of experience lost/won after a fight (1–100) | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
Reads the `mounts` table. `modules/erosennin/erosennin.sql` inserts German translations into the core `translations` table (optional install material).

## Notes
- In the stalking branch the code calls `forest(true)` but does not stop, so the player also gets the normal peek outcome and forest navs mixed into the event page.
- On victory the "You gain X percent" message is checked before `$exploss` is set, so it never prints, though the experience is still added (the source comment says no experience should be given).
- The defeat branch takes gold and experience but does not set `alive` to false itself.
- The +2 attack reward can be repeated each time the event fires.
