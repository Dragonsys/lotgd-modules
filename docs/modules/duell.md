# Duel

`classic-lotgd/duell.php` · **Category:** Der kleine Angler · **Version:** 1.0 · **Author:** Simon A. Scherr based on Eth's Random Bandit Attacks
**Requires:** None (uses `altcurrency` if active)
**Source:** NB-Core/modules, _old_dragonprime_snapshot (Der kleine Angler.rar)

## Summary
A village random event from the German "Der kleine Angler" set: the Angler challenges the player to a duel. The player can fight a mirror-strength opponent, bribe him, or (supposedly) run. Losing halves gold and turns and replaces the player's title with "Fisch". Several bugs, including a PHP 8 crash on defeat.

## Resurrection compatibility
**Needs changes to the game core.** The village fight cannot be run here: the game hands module fights only to travel encounters, so this duel needs a game change first. It stays Not Started until the game supports it.

## What it does
- Village special event, chance 25 on every village page (in all villages; the location settings are not used to restrict it).
- Choices:
  - **Fight Der kleine Angler!**: a fight against a creature with the player's level, attack + 0.2, defense, and max HP as health.
    - **Win**: gold by level (36 at level 1 up to 531 at level 15) with a 1-in-15 chance of a gem, or, if `altcurrency` is active and `altcurrency` setting is on, 1–findmax of a random alternative currency instead; XP + (experience/10 + 10); +1 turn for a flawless fight; news entry.
    - **Lose**: player left at 1 HP (not killed); loses half their gold if they had more than 100; one-in-three chance to lose some alternative currency; forest turns halved; title changed to "Fisch"; news entry.
  - **Bribe** (shown only with at least `goldonhand` gold): pay `goldbribe`% of gold on hand; news entry calling the player a coward.
  - **Run Away**: not implemented (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| goldbribe | Percentage of player's gold to bribe Der kleine Angler away (0–100, step 5) | 50 |
| goldonhand | Gold player must have to be able to bribe | 750 |
| altcurrency | Let player find alternative currency? | 0 |
| allcities | Is Der kleine Angler in all the towns/cities? (unused except for rename tracking) | 1 |
| Anglerloc | Otherwise where does Der kleine Angler appear? (unused) | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| challaged | Been challaged yet? (never set) | 0 |

## Hooks
- `newday`: empty.
- `changesetting`: follows a village rename for `Anglerloc` (only when `allcities` is on, which is backwards).
- Event hook `village`: chance 25 unless the `challaged` pref is set.

## Database & files
- Reads the `altcurrency` table when that module is active; no tables of its own.

## Notes
- **PHP 8 crash on defeat:** `$title= Fisch;` is an undefined constant (fatal Error on PHP 8; on PHP 7 a warning and the string "Fisch"). The defeat text `"He gladly helps himself to %s gold"` also has no argument, an error on PHP 8.
- "Run Away" links to `op=runaway`, which has no handler: the page shows nothing and offers no navigation, leaving the player stuck in the event.
- The event chance reads pref `challaged` from module "duel" instead of "duell", and nothing ever sets it, so the event can repeat without limit (25 per village view).
- Losing permanently replaces the player's title (including dragon-kill titles) with "Fisch".
- The fight uses no forest turn; the gold table has no entries above level 15 (0 gold).
