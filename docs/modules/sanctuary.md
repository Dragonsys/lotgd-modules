# Sanctuary

`classic-lotgd/sanctuary.php` · **Category:** Village · **Version:** 1.14 · **Author:** Kevin Kilgore (Nivek) & Jake Taft (Zanzaras)
**Requires:** None
**Source:** Sanctuary Module.zip from dragonprime-reborn.ca

## Summary
A village temple that heals for gold and gives a random blessing for gems.

## Resurrection compatibility
**Not planned for conversion.** The temple that heals for gold and blesses for gems stays in the archive.

## What it does
- "The Sanctuary" appears in the tavern section of `sanctuaryloc`.
- **Heal:** full heal for `healingcost` x level gold, or (if 0) the healer's hut formula (log(level) x missing HP + log(level) x 10; 2 gold at level 1).
- **Blessing:** costs `blessingcost` gems (default 1), `blessingsallowed` times per day (default 1). Results (out of 22):
  - 4: a specialty point.
  - 4: charm (see Notes).
  - 4: +`maxhitblessing` max hitpoints (default 1).
  - 4: +`extraturnblessing` turns (default 1).
  - 4: +`goldblessing` x level gold (default 30).
  - 2: rejected, the gems crumble.

## Settings
| Setting | Description | Default |
|---|---|---|
| healingcost | Healing gold per level (0 = healer rates) | 0 |
| blessingcost | Gems per blessing | 1 |
| blessingsallowed | Blessings per day | 1 |
| extraturnblessing | Extra turns from a blessing | 1 |
| maxhitblessing | Max HP from a blessing | 1 |
| charmsblessing | Charm from a blessing | 1 |
| goldblessing | Gold from a blessing (x level) | 30 |
| sanctuaryloc | Location | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| blessingstoday | Blessings today | 0 |

## Hooks
- `village`: link.
- `newday`: resets blessings.

## Database & files
None.

## Notes
- The file starts with a short open tag `<?`; on servers with `short_open_tag` off it is not parsed as PHP and the module will not load.
- The charm result reads `charmblessing`, but the setting is named `charmsblessing`, so it gives 0 charm.
- A `changesetting` case exists but the hook is not registered, so renaming the village does not move the Sanctuary.
