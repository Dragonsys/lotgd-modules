# IItems - Crates on World Map

`improbable-island/modules/iitemcrates.php` · **Category:** IItems · **Version:** 2009-09-27 · **Author:** Dan Hall
**Requires:** None declared (needs `iitems` and Improbable Island's `worldmapen`; `medals` optional)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Scatters supply crates full of random IItems across the world map every game day (and extra ones when someone donates). Players who walk onto a crate's square get its contents.

## What it does
- **Each game day** (`newday-runonce`): adds `dailyadditions` crates (default 10) at random X/Y positions within worldmapen's map size. Each crate holds between `minitems` and `maxitems` items (default 2–10), drawn from all IItems that have a `cratefind` value; `cratefind` is a weight (an item with cratefind 3 is three times as likely as one with 1).
- **Donations** (`donation` hook): one extra crate per `donationaddition` donator points in a single payment (default 100).
- **On the world map** (`worldnav`): if the player's position (`worldXYZ` on level 1) matches a crate, they get all its items via `iitems_give_item()`, `cratesfound` goes up, and the crate is removed. Only one crate can be found per move. The `iitems_findcrate` hook is fired afterwards.
- **Medals** (if `medals` is active): bronze at more than 10 crates, silver at more than 50, gold at more than 250.

## Settings
| Setting | Description | Default |
|---|---|---|
| crates | Crates currently on the map (serialized array, view only) | array() |
| dailyadditions | Base number of crates added per game day | 10 |
| donationaddition | One extra crate per this many donator points in one transaction | 100 |
| maxitems | Maximum items per crate | 10 |
| minitems | Minimum items per crate | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cratesfound | Number of crates the player has found | 0 |

## Hooks
- `worldnav` – checks for a crate on the player's square and hands out its contents.
- `newday-runonce` – adds the daily crates.
- `donation` – adds bonus crates for donations.

## Database & files
No own tables; crate list lives in the `crates` module setting. Uses the `iitems` table through `modules/iitems/lib/lib.php`. Includes `modules/worldmapen.php` at load time and reads its `worldmapsizeX`/`worldmapsizeY` settings and `worldXYZ` pref.

## Notes
- Depends on the II `iitems` module and II's `worldmapen` (map size settings, `worldXYZ` pref). Crates are only placed on map level 1.
- Crates never expire, so the `crates` setting grows without limit if players do not find them.
- If no item has `cratefind` set, crates are filled with empty entries.
- Medal texts do not match the thresholds (e.g. ">250" awards "more than 1000 Supply Crates"), and the bronze medal is titled "Supreme Crate Finder", same as gold.
- Read-modify-write of the shared `crates` setting is not locked; two players on the same square at once could both get the same crate.
- Other modules read this crate list: `iitems_cratelocator`, `iitems_catcher` (Crate Sniffer) and `iitems_crates_gypsy`.
