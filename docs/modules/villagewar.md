# War

`classic-lotgd/villagewar.php` · **Category:** PVP · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Shinobi Legends "village war" event between factions (Sand and Leaf against Mist) meant to mark same-faction PvP targets as allies and count cross-faction PvP kills. As shipped, only the scoreboard in the village is active and the counter never changes.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a war between that server's ninja villages, and only its scoreboard works.

## What it does
- **Village** (every village): shows "Current Warcount" with total kills for Faction Wind (races Sand + Leaf) vs Faction Mist (race Mist), and each race's count, read from the `killcounter` setting.
- Code (not registered on install) exists for:
  - `pvpmodifytargets` – mark PvP targets of the same faction as "Ally!" (not attackable) and add "(ENEMY!)" to opposing ones.
  - `pvpwin` – add 1 to the attacker's race count when a member of one faction beats a member of the other.
  - `travel` – fully commented out; would block travel to enemy cities.

## Settings
| Setting | Description | Default |
|---|---|---|
| killcounter | Kill counter, serialized array (view only) | – |

## Player preferences
None.

## Hooks
- `village` – scoreboard.
- `pvpmodifytargets`, `pvpwin`, `travel` – handled in `dohook` but their `module_addhook` lines are commented out, so they never run.

## Database & files
None besides the module setting.

## Notes
- The faction races (Sand, Leaf, Mist) and countries are Shinobi Legends races; edit the arrays at the top of `villagewar_dohook()` for other servers.
- To make the war work an admin would need to add the PvP hooks back to `villagewar_install()` and reinstall.
- `$array[$u['race']] += 1` on a missing key raises a notice on newer PHP.
