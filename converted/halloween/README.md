# Halloween Surprise

`halloween.php` · **Category:** Holidays|Halloween · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Halloween PvP module. Every new day raises a player's PvP fights to at least 30, and 1 PvP attack in 10 turns into
a fight against one of ten Halloween monsters (Freddy Kruger, Pumpkin Man, Wicked Witch and others) instead of the
chosen player, who is not touched. The monster has the attacker's level and defense, 100-200% of the attacker's
hitpoints and 75-200% of the attacker's attack. There is no date check: the module works whenever it is active, so a
host switches it on for the holiday and off again afterwards.

## Installing on Resurrection
1. Unzip `halloween.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `halloween.php` in `modules/` and this README in `docs/halloween/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `halloween` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'halloween'` to `resurrection_bundled_modules()` and
   `'halloween' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it for the
   Halloween period. Deactivate it when the holiday is over.

## Settings
None.

| Preference | Description | Default |
|---|---|---|
| encounter | Monster fight in progress (forest encounter id), view only | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/halloween/halloween.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **The monster swap now happens before the attack, and the monster is fought through the forest's combat.** The
  original swapped the target in the `pvpadjust` hook and set the fight's `acctid` to 0 "to let the original player
  live". Resurrection's PvP refuses a stored fight whose `acctid` is not the attacked account
  (`Resurrection\Security\PvpState`), and with the real `acctid` the PvP code would kill, rob and mail the real player
  for a fight they were never in (or pay them for the attacker's defeat). So:
  1. When a player opens the attack page of a PvP target (`pvp.php?act=attack&name=N`, the page with the Attack
     button), the `header-pvp` hook rolls the original's 1 in 10 (`e_rand(0,9)==7`). On a hit, and only if the player
     could start a fight (alive, hitpoints above 0, PvP fights left, PvP on, no fight or event pending), the player is
     sent to the module's monster page instead. No PvP fight is started and the real target is never reserved or
     changed (the original also cleared the target's `pvpflag` with an unbound `UPDATE ... pvpflag='0'`, which strict
     MariaDB refuses for a date column; that is no longer needed).
  2. The monster page shows the original's "Happy Halloween" and "OH NO! This is not <target>!" lines and one button,
     **Face the monster** (a POST with a one-use action token). Its only way on is that button, as the original's
     PvP fight had no way out.
  3. The POST spends one PvP fight (as the attack did) and stores the monster as an ordinary forest fight (the forest
     hand-over pattern: type `forest`, a fresh encounter id, `creatureid` 2147483647, after the forest's own check
     that a fight may start), inside `resurrection_player_mutation()`, then goes to the forest's fight page
     (`forest.php?op=fight`). If the fight cannot start, nothing is spent or stored and the player is sent to the
     village with "The Halloween monster is gone. Nothing was changed."
  4. Rewards follow what 1.1.2 paid for a win over a target with no account: no gold, and `pvpattgain`% (10% by
     default) of the real target's experience as the monster's experience, nothing at level 15. A win adds the
     original PvP news line ("... defeated <monster> in fair combat in the fields of <village>.") from the
     `battle-victory` hook. The forest's random gem on a win is suppressed through `alter-gemchance` (PvP never gave
     one), and a flawless win gives no extra turn (the fight carries the forest's `denyflawless` text).
  5. The original's death line, "You have been slain by <monster>!!!", is the monster's win line, shown by the
     forest's defeat page.
- New hooks: `header-pvp` (the roll above), `battle-victory`, `battle-defeat` (clear the preference), `alter-gemchance`
  and `newday`, which still raises PvP fights to 30 and now also clears a preference left by a monster fight that
  ended another way (a successful Run), unless that fight is still stored. New view-only preference `encounter`.
- **The `pvpmodifytargets` hook was removed.** It replaced the target list with every account that had a dragon or
  player kill, from every location, including the player, dead and online players. Resurrection's attack
  (`setup_target()` in `lib/pvpsupport.php`) refuses all of those itself (not yourself, same location, level range,
  alive, offline), so the list would only have shown players whose Attack link ends in a refusal, and it would have
  hidden players the normal list allows (it dropped players without dragon or player kills). It also read
  `$args[0]['location']` from a list that can be empty (a warning, fatal on Resurrection). The normal PvP list is
  shown.
- `pvpadjust` is no longer used (above). `playerfights` is compared as an integer.
- The monster's hitpoints and attack are whole numbers (`round()` returned floats).
- Two of the nine monsters, "Naruto In A Leotard" and "Sakura In A Leotard", were in-jokes from Shinobi Legends, the
  site the module was written for. They are now the "Headless Horseman" (with a "Flaming Pumpkin Lance") and the
  "Grinning Scarecrow" (with a "Rusty Scythe"), to fit a classic fantasy game.

## Limits on Resurrection
- **No free-for-all target list**: players are attacked with the game's normal PvP rules (level range, same place,
  only offline living players). The module's "anyone from anywhere" list cannot work on Resurrection's PvP (above).
- **The roll happens when the attack page opens, not when Attack is pressed.** Reloading the attack page rolls
  again; a player cannot leave the monster page once it appears except through the fight.
- **The monster fight is a forest fight**: the player can Run (1 in 3 succeeds; no reward, no penalty, and the PvP
  fight stays spent) and use specialty skills, which PvP forbids. A loss uses the forest's rules: death, all gold on
  hand lost, `forestexploss`% experience lost (10% by default; the original PvP loss was `pvpattlose`%, 15% by
  default), and the forest's news line ("has been slain in the forest by <monster>"), not the PvP one. A win page
  reads as a forest win ("You have slain <monster>!", "You receive N total experience!").
- After the fight the forest's links show ("The Forest", "Return to the village"), not the PvP ones.
- The monster gets none of the forest's creature adjustments (`buffbadguy`, `creatureencounter`), as the original
  built it directly. Losing PvP immunity on attacking (`pvpwarning`) does not happen on a monster attack, since no
  PvP attack is made.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/halloween.php`](../../classic-lotgd/halloween.php),
[`docs/modules/halloween.md`](../../docs/modules/halloween.md).
