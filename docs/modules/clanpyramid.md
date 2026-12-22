# Clan Pyramid

`classic-lotgd/clanpyramid.php` · **Category:** Clan · **Version:** 1.3.2 · **Author:** Kalazaar, based on an idea by STANG
**Requires:** None (optional: clanwarvault, clanhof)
**Source:** Clans__clanpyramid.zip from dragonprime-reborn.ca

## Summary
A clan-versus-clan territory game: three grid-map pyramids that clans try to capture by breaking through walls and beating guardians, then defend against other clans. Points go to the capturing clan, the monthly leader is announced in the village, and a clan holding all three pyramids gets bonus forest experience. Large, complex and buggy; the map images are not included.

## What it does
- **Finding it**: on each village visit there is a `villagepercent` chance (default 20%) that the village description mentions a discovered pyramid entrance and a "Forbidden Pyramid" link appears in the gate nav. The link is hidden for 10 minutes after a player dies in, or leaves, a pyramid. The village text always shows last month's winning clan and which clan holds each pyramid.
- **Entrance**: clanless players are turned away. Others are offered two of the three pyramids at random:
  - **Tzeltalch's Pyramid** (pyramid 1, 13x18 grid, squares 1–234)
  - **Chexralmin's Pyramid** (pyramid 2, squares 1001–1182; choose two of four random passages)
  - **Prazlynx Pyramid** (pyramid 3, squares 2001–2169; first a fight with Temple Guards, after which there is no turning back). Pyramid 3 contains transport portals that send the player to random spots, including other pyramids, near the throne, or (1 in 14) straight to the throne capture.
- **Attacking**: players move North, South, East or West square by square. Most walls are impenetrable, but certain squares are "doors" that can be hit. Wall damage uses the player's attack plus a clan bonus (clan attack from Clan War Vault, or 500, times 0.35 per clanmate on the square) against the wall's defense. Each attacking clan has its own wall hit points per door: 25,000, or 250 x the owning clan's War Vault defense if that is higher.
  - Breaking a wall leads to a Level Guardian fight (Anubis, Am-Heh, Denwen or Kek and Kauket; player's attack and defense, 2x max HP). The throne door leads to the Throne Guardian Nehebkau (level +3, 2.5x max HP). All these fights give a temporary "Clan Attack" buff.
  - A win gives experience (level x 5–15 + 4 per DK, bonus capped at 400). A loss costs 5% experience, sets HP to 1 and locks the player out for 10 minutes.
- **Capture**: reaching the throne captures the pyramid for the clan. The clan gets 3 points per clanmember inside the pyramid, the doors are moved to new random positions, every other clan's wall HP is reset, and every other player inside is kicked out.
- **Defending**: members of the owning clan enter as defenders at the throne, can walk through walls, and are told how many enemies are on adjacent squares.
- **Player vs player**: when players from different clans share a square, "Attack Warriors" lists them. Each attack is a single exchange that writes damage directly to the target's `accounts.hitpoints`. A kill gives the clan +1 point (and +1 kill/clan point in the optional `clanhof` module); being killed costs the clan 1 point. Dying or choosing "giveup" blocks re-entry for 10 minutes.
- **Monthly reset** (`newday`): about once a month the clan with the most points is stored as `lastwinner` and all clan points are deleted.
- **Bonus**: if one clan holds all three pyramids, its members get level x 10 bonus experience per forest win; the forest description says whether the bonus is active.
- **Maps**: per player pref, maps can be shown on every page, on entry only, as a popup link in the character stats, or not at all. The images must be placed in `modules/clanpyramid/images/` (the Readme says so) but are **not in this download**.
- Readme (`modules/clanpyramid/Readme.txt`): upgraders must install an upgrade file first (not included); the forest-bonus formula is in `dohook/battle-victory.php`.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagepercent | How often will you see the Pyramid in the village square? (%) | 20 |
| lastreset | Date of last reset (internal) | empty |
| lastwinner | Clan name of last winner (internal) | empty |
| owned1 | Clan id that owns Pyramid 1 (internal) | empty |
| owned2 | Clan id that owns Pyramid 2 (internal) | empty |
| owned3 | Clan id that owns Pyramid 3 (internal) | empty |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_see | How do you wish to see the maps? (all, entry, popup, none) | all |
| time | Time killed, maimed or ran from pyramid (internal) | |
| square | Which square the player is on (internal) | |
| defender | Defending a pyramid (internal) | 0 |

Clan objprefs (`prefs-clans`): `clanwins` (points), door locations `doorno`, `doorso`, `doorwo`, `dooreo`, `doorni`, `doorsi`, `doorwi`, `doorei`, `doort`, and `tp1`–`tp11` (declared, not used). Wall hit points are stored as additional clan objprefs named after square numbers.

## Hooks
- `village-desc`: random discovery text, ownership and last-winner text; also adds the gate nav and clears the player's square/defender prefs.
- `village`: same include as above (only takes effect the first time, see Notes).
- `forest-desc`: says whether the all-pyramids experience bonus applies.
- `battle-victory`: +level x 10 experience on forest wins when one clan owns all three.
- `charstats`: popup map link when `user_see` is "popup".
- `newday`: monthly winner and point reset.

## Database & files
No tables. Uses `module_userprefs` and `module_objprefs` heavily via raw SQL, and writes `accounts.hitpoints` of other players. Helper code in `modules/clanpyramid/` (`clanpyramid.php` main run file, `move_func.php`/`move2_func.php`/`move3_func.php` per pyramid, `walls*_func.php`, `warriors_func.php`, `defend*_func.php`, `doors1_func.php`, `pyramid3.php` portals, `maps.php`, `install.php`, `dohook/`). The archive also contains copies under `modules/clanpyramid/clanpyramid/`, the separate `clanhof` module in `modules/clanpyramid/clanhof/`, and Clan War Vault.

## Notes
- **PvP code**: `warrior_attack` uses an undefined `$opdef` for the defender's roll and undefined `$resb`/`$squarenew` for the clanmate count, so damage and bonuses are not what the code intends. Writing `hitpoints` directly to another account is overwritten when that player's session saves.
- When a player is killed by a riposte, the enemy clan's point is written with `set_module_pref` instead of `set_module_objpref`, so it is never credited.
- The warriors list only shows players who have a `leave` pref of 0, which nothing ever sets, so it always shows "None".
- The capture code deletes `module_objprefs` rows whose setting is between `'0'` and `'234'` as strings, which also matches many pyramid-2/3 wall entries.
- `village-desc` falls through into the `village` case; both use `require_once`, so the real `village` hook does nothing.
- The monthly reset uses `date("Y-m-d h:m:s")` (month in place of minutes, 12-hour clock), so reset timing is approximate.
- `if ($which = 1)` (assignment) in `move_func.php`; `westg`/`eastg` use post-increment so the square does not change.
- It trusts the offered links instead of checking the position again; `wall` and `p` come from those links.
