# Petra the Tattoo Artist

`classic-lotgd/petra.php` · **Category:** Village · **Version:** 1.31 · **Author:** Shannon Brown and dying; custom tats by Lonny Luberts
**Requires:** None (optional `kitchen` feather, `matthias`)

## Summary
A village tattoo parlour where players spend gems on tattoos. Tattoos are cosmetic (shown in the bio) but are counted into `tatnumber`/`tatpower`, which other modules (e.g. `tatmonster`, `additionaltattoos`) use.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting Petra's tattoo parlour.

## What it does
- Adds "Petra's Tattoo Parlor" to the market section of the village nav in the configured village.
- Tattoos on offer: heart, daisy, rose, skull, symbol, star, swan, snake, tiger, plus one admin-defined custom tattoo (default "hummingbird"), plus any added by other modules via `petraavail`. Each can be bought once.
- Price: `cost` gems (default 10). If the player has Lauri's feather from the `kitchen` module, Petra offers 1 gem off in exchange for it; giving it also lowers `matthias` astuteness by 1.
- Getting a tattoo drops HP to 20% (min 1) and starts a healing period of `healnumber` days ±3 (min 3). No new tattoo until healed.
- While healing, each new day may reduce HP (×0.7 down to ×0.95) during roughly the first third of the period, then just counts down.
- The bio shows "Tattoos:" with coloured names.
- Developers (SU_DEVELOPER) get an "InstaHeal!" nav to end healing.

`tatnumber` is the sum of tattoo values (1 each by default); `tatpower` = 2×tatnumber up to 1, then 2 + 4×(√(n−1) − ln(1+√(n−1))) (about 8.45 at 10 tattoos).

## Settings
| Setting | Description | Default |
|---|---|---|
| healnumber | Days required to heal a tattoo (4–50) | 20 |
| cost | Cost in gems per tattoo (2–30) | 10 |
| petraloc | Where Petra appears | main village name |
| customtat1 | Custom tattoo 1 name | hummingbird |
| customtat1color | Custom tattoo 1 coloured version | `` `!hummingbird `` |
| customtat1descr | Custom tattoo 1 description shown when inked | (blank) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tatnumber | Effective number of tattoos (view only) | 0 |
| tatpower | Power of tattoos (view only) | 0 |
| lasttat | Days remaining for the tattoo to heal | 0 |
| tatname | Serialized list of tattoos (view only) | none |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — healing countdown and HP penalty.
- `village` — adds the nav.
- `biostat` — lists tattoos in the bio (also converts old single-name `tatname` values to the array format).
- Fires its own hooks for other modules: `petraavail`, `petraadded`, `petradescr`, `petracolor`.

## Database & files
None.

## Notes
- Descriptions for the built-in tattoos are empty placeholders; only the custom one and hook-provided ones have text.
- `petra_tatpowerexamplevalues()` is a test helper that is never called.
