# Wrongful Wraiths

`classic-lotgd/wraiths.php` · **Category:** Village · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** wraiths.zip from dragonprime-reborn.ca

## Summary
A risqué-humour village shop, "Wraiths House of Spanking": players pay gold once per day to spank (male characters) or be spanked by (female characters) one of five NPCs, for a small random bonus of forest fights, hitpoints or charm. Consider whether the theme suits your server.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this village shop.

## What it does
- "Wrongful Wraiths" link in the market section of the village set by `wraithloc`.
- Entering shows the shop text; if the player has at least `spankcost` gold (default 100) and has not reached `spanksperday` visits (default 1) they can pay.
- After paying, the player picks one of five maidens (male characters) or five men (female characters); the choice is only flavour text. The reward is random (1–6, two outcomes each):
  - `minturns`–`maxturns` extra forest fights (default 1–2),
  - `minhp`–`maxhp` hitpoints (default 5–10; current HP, not max),
  - `mincharm`–`maxcharm` charm (default 1–2).
- Daily counter resets at new day; the setting moves with the village if it is renamed.

## Settings
| Setting | Description | Default |
|---|---|---|
| spanksperday | Visits allowed per day | 1 |
| spankcost | Price in gold (10–1000) | 100 |
| wraithloc | Village where the shop appears | game's village name |
| minturns / maxturns | Turns given (1–25 / 1–50) | 1 / 2 |
| minhp / maxhp | Hitpoints given (1–100 / 1–200) | 5 / 10 |
| mincharm / maxcharm | Charm given (1–5 / 1–10) | 1 / 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| totaltoday | Spankings bought today | 0 |
| totaldk | Total times the player used the shop | 0 |

## Hooks
- `village`: shop link in the configured village.
- `changesetting`: follows a village rename.
- `newday`: resets `totaltoday`.

## Database & files
None.

## Notes
- `totaldk` is set to today's count instead of being incremented, so it never shows a lifetime total.
- The "pay" step skips its own check of gold and the daily limit; it counts on the link being offered only when payment is allowed.
- Declares a global function named `spank()` without a module prefix, which could collide with another module.
