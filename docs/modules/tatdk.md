# Tattoo DK Rewards

`classic-lotgd/tatdk.php` · **Category:** Village · **Version:** 1.1 · **Author:** Iori, with improvement help from kickme
**Requires:** petra 1.3 (Petra the tattoo artist, by Shannon Brown and dying)
**Source:** tatdk0.zip from dragonprime-reborn.ca

## Summary
Gives players bonus charm, gems and/or gold after a dragon kill, scaled by how many tattoos they have from the Petra module.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It builds on the tattoos from Petra's parlour, and Petra is not planned either.

## What it does
- Eligibility: at least `reqtatnumber` tattoos, and (if `boolreqtattoo` is on) a tattoo named `reqtattoo`.
- On dragon kill, for each enabled reward with enough DKs:
  - charm: ceil(random 0..tattoos x `charmmult`), capped at `maxcharm`;
  - gems: ceil(random 0..tattoos x `gemmult`), capped at `maxgem`.
- On the first new day after a dragon kill (age 1): gold = ceil(random 0..tattoos x `goldmult` x `goldmult2`), capped at `maxgold`.
- A roll of 0 gives nothing. Totals given are tracked in prefs.

## Settings
| Setting | Description | Default |
|---|---|---|
| reqtatnumber | Tattoos required before rewards | 1 |
| boolreqtattoo | Require a specific tattoo? | 0 |
| reqtattoo | Required tattoo's uncoloured name | dragon |
| givecharm | Give extra charm on DK? | 1 |
| maxcharm | Max extra charm at one time | 15 |
| reqdkcharm | DKs required for charm rewards | 0 |
| charmmult | Charm multiplier (0.25–3) | 1 |
| givegem | Give extra gems on DK? | 0 |
| maxgem | Max extra gems at one time | 15 |
| reqdkgem | DKs required for gem rewards | 0 |
| gemmult | Gem multiplier (0.25–3) | 1 |
| givegold | Give extra gold on DK? | 0 |
| maxgold | Max extra gold at one time | 1500 |
| reqdkgold | DKs required for gold rewards | 0 |
| goldmult | Gold multiplier (0.25–3) | 1 |
| goldmult2 | Further gold multiplier | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| charmgiven | Total charm received from DK rewards | 0 |
| gemsgiven | Total gems received from DK rewards | 0 |
| goldgiven | Total gold received from DK rewards | 0 |

## Hooks
- `dragonkill` – charm and gem rewards.
- `newday` – gold reward on the first day after a DK.

## Database & files
None. Reads petra prefs `tatnumber` and `tatname`.

## Notes
- When the gem roll exceeds `maxgem`, the code adds to `$session['user']['gem']` (typo) instead of `gems`, so the player gets no gems while the message and `gemsgiven` say they did.
- The gold check uses `age == 1`, which can also match a brand-new character's first day if they have tattoos.
- Leaves a `debug($tats)` call.
