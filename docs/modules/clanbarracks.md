# Clan Barracks

`classic-lotgd/clanbarracks.php` · **Category:** Clan · **Version:** 1.3 · **Author:** CortalUX
**Requires:** clanoptions 1.5
**Source:** Clans__clanbarracks.zip from dragonprime-reborn.ca

## Summary
Lets a clan leader buy a clan dormitory where members can log out safely (like the inn), chat, change a poster, drink at a small bar and play gambling games the leader has hired entertainers for. A "private wing" with personal rooms is partly written but disabled in the code.

## What it does
- **Clan options** (clanoptions module, leaders): buy a dormitory for `goldCostDorm` gold and `gemCostDorm` gems (defaults 20000/3000), and hire entertainers for the Stones, Five Sixes and Single Dice games (each 2000 gold/30 gems by default; only offered if the matching game module is active). Leaders (and officers, if clanoptions allows) get a settings page to set the dormitory sleep cost (minimum 50 gold).
- **Clan hall**: "Walk to the Clan Dormitory" once the clan has one.
- **Dormitory**:
  - **Go to Sleep** (clan's `sleepCost`, default 100 gold): logs the player out with location "Clan Barracks", so they are not on any PvP list. On the next login they wake in the dormitory, the cost is taken (paid into the clanvault module's vault if active) and they return to the city they slept in.
  - **Change the Poster**: any member can replace the dormitory poster (255 characters); it shows with the author's name and the time to the next game day.
  - **Talk to the Others**: dormitory chat (`clanbarracks-<clanid>`).
  - **Go to the Corner**: a bar with an "Old Man" barkeeper that reuses the drinks module (`ale` hook, with Cedrik/Violet/Seth replaced), its own chat (`clanbarracks-bar-<clanid>`), and links to the hired games.
- **Credit link**: module pages show a link to planeshift.co.uk ("Clan Barracks by CortalUX") on `pshiftlink` out of every 11 page views (default 10), unless the server description contains "Planeshift".
- Clan moderation lists both chat areas.
- Readme: `modules/clanbarracks/clanbarracks/readme.txt` (only standard install instructions).

## Settings
| Setting | Description | Default |
|---|---|---|
| builderName | Name of the head builder | Tyeneth |
| builderGender | Gender of the head builder | 1 (Female) |
| goldStonesGame / gemStonesGame | Cost of the Stones Game entertainer | 2000 / 30 |
| goldFiveSixGame / gemFiveSixGame | Cost of the Five Sixes entertainer | 2000 / 30 |
| goldDiceGame / gemDiceGame | Cost of the Single Dice entertainer | 2000 / 30 |
| goldCostDorm / gemCostDorm | Cost of a dormitory | 20000 / 3000 |
| goldCostRooms | Daily rent for private rooms (0 = off) | 300 |
| goldCostWing / gemCostWing | Cost of a private wing | 20000 / 3000 |
| wingMaxRooms | Maximum rooms per wing size | 10 |
| clanMoveGold | Cost to move a room to a new wing | 100 |
| goldCostRoom / gemCostRoom | Cost of a room | 20000 / 3000 |
| minDKs | Minimum DKs to build a room | 0 |
| roomsPerPage | Rooms per page | 10 |
| maxWingSize | Maximum size of a clan's private wing | 10 |
| gemStore / goldStore | Enable storage of gems / gold | 0 / 0 |
| maxGems / maxGold | Maximum gems / gold in a chest | 50 / 50 |
| pshiftlink | How many of every 10 views show the credit link | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| logOff | City the user logged off in | (view only) |
| inBar | Is the player in the dormitory bar | 0 |
| goldChest / gemChest | Gold / gems in chest | 0 / 0 |
| roomLocation | Clan the room is registered with | 0 |
| roomCeiling, roomFlooring, roomWindow, roomBed | Room customisation | Stone / Wood / Small- just a slit in the wall / a cloth pallet |
| roomSize | Room size | 0 |
| roomFurniture | Furniture | (view only) |
| chuckOut | User has been chucked out | 0 |
| goldPaid | Gold paid | 0 |
| linkno | Credit-link counter | 0 |

Clan preferences (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| boughtStones / boughtFiveSix / boughtDice | Has hired that game's entertainer | 0 |
| haveDorm | Has a dormitory | 0 |
| dormPoster | Current dormitory poster | ... It's too smudgy to be made out. |
| authID | Account id of the poster's author | 1 |
| haveWing | Has a private wing | 0 |
| sleepCost | Cost to sleep in the dormitory | 100 |
| wingSize | Current wing size | 0 |

## Hooks
- `clanmoderate`: adds the two chat areas.
- `footer-clan`: dormitory link; clears `inBar`.
- `clanoptions-admin-text`: purchase and settings links for leaders.
- `newday`: private-room rent (only if the player has a room).
- `drinks-text`: renames the bar and barkeeper while `inBar` is set.
- `village`, `header-inn`: clear `inBar`.

## Database & files
Module prefs/objprefs; commentary sections `clanbarracks-<clanid>` and `clanbarracks-bar-<clanid>`; updates `accounts` when sleeping. Pays into clanvault's `vaultgold` objpref if that module is active.

## Notes
- The private wing, rooms, chests and furniture are unfinished: all purchase links for them are commented out and the room buy/room pages are empty, so the related settings and prefs have no effect.
- The Five Sixes and Single Dice links in the bar check `is_module_active('game_stones')` instead of their own modules.
- `clanbarracks_synch()` only writes a pref when `isset($x[$val])` (the value used as a key), so it almost never saves; the "chucked out" flag from unpaid rent is not stored.
- The purchase `stage=1` steps do not check gold, gems or leader rank again; they trust the links that lead to them (the cost is subtracted after the purchase is recorded).
- The credit link to an external site appears on most module pages by default; set `pshiftlink` to 1 to reduce it (it cannot be turned off entirely).
