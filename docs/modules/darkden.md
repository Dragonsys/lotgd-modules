# The Dark Den

`classic-lotgd/darkden.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** None declared (in practice: `cemetery`, `specialtydarkarts`, and the core `darkhorse` forest special)
**Source:** darkden.zip from dragonprime-reborn.ca

## Summary
A hidden Necromancer's shop for Dark Arts players: find a token at a sepulcher in the cemetery, then use it at the Dark Horse Tavern to reach a shop selling specialty training, Ramius favour, curses on other players, extra PvP fights, combat items and a permanent "Dark Pact" with Ramius. Dark purchases add "darkness", which brings daily penalties. Has a gem-duplication exploit and a negative-gold bug (see Notes).

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The "Gifts of Ramius" fight abilities cannot be used in core fights, but the shop works. The abilities go through `fightnav-specialties` and `apply-specialties` with `skill=darkden`, and the Resurrection v1.1.0 source refuses module abilities there: see `lib/fightnav.php:52-57` and `forest.php:27-30`, and also `lib/forest_combat.php:96` and `pvp.php:51`.

## What it does
- **Sepulcher** (from the cemetery module's dead-speak page, while dead): costs 1 grave fight per action.
  - *Work on the Glyph* (Dark Arts specialty only, no token yet): succeeds if the Dark Arts skill is at least a random 3–20; then pay 1 gem for the **dark token**.
  - *Pray at the Tomb* (1–11): +10 favour (2/11), soul points ×1.2 (2/11), nothing (6/11), or lose all soul points and grave fights (1/11).
  - *Steal the Gems* (1–11): 2–3 gems and favour ×0.8; 2–4 gems and soul points ×0.2; favour ×0.8; 1 gem, soul points ×0.2 and an extra grave fight lost; or lose all soul points and grave fights.
- **Shop entrance:** with the token, the Dark Horse Tavern's "tables" page offers "Use the Token". "Ask How to Leave" returns the player to the forest.
- **Shop items:**
  - *Training* (`traincost` × Dark Arts skill gold, up to `traintimes` per day): +1 Dark Arts skill; no gain above skill 35.
  - *Ramius' Favour*: `favourcost` gems (5) per 10 favour, up to 50 favour per day (form).
  - *Cursing* (`cursing`): search a player by name and pay level × 1000 gold; at their next new day they lose half their HP and 2 turns, and get a system mail naming the curser. One curse per day; a player can only carry one curse.
  - *Red Elixir* (`redelixir`, up to `redelixiramount` per day): costs `redelixircost` permanent max HP and ×1000 gold for +1 PvP fight; next new day turns are cut by `redelixircost`×10% and a 10-round −10% defence buff applies.
  - *Sigil of Binding* (`bindingsigilcost` gems), *Dragon's Teeth* (`dragonteethcost` gems), *Skull of Ramius* (`darkaidcost` gems; needs 50 favour or a Dark Pact): one-use combat items (see below).
  - *Dark Pact* (`darkdeal`; needs Dark Arts skill 16+, `darkdealcost`×10,000 gold and ×2 gems): costs that gold/gems and `darkdealcost` permanent max HP, gives +50 favour.
- **Combat skills** (fight nav, "Gifts of Ramius" / "Necromancer's Goods"):
  - *Dark Call* (with a pact): heal to 110% of max HP, 5-round attack ×1.2; costs 5 permanent max HP each use.
  - *Dark Aid* (Skull): one hit of 1–3× player attack.
  - *Dragon's Teeth*: 4 rounds of (level) skeletal minions.
  - *Sigil of Binding*: extends the Dark Arts curse buffs `da3`/`da5` or adds damage; used alone it binds the player (4 rounds, attack/defence ×0.8).
- **Dark Pact each new day:** if max HP allows, −`darkdealcost` max HP and charm, +10 favour, +1 turn, and one of: 25-round +15% attack/defence; 35-round +20% and HP ×1.5; +2 turns and HP ×2; or an extra Skull. If max HP is too low, the player is cursed instead.
- **Darkness** (if `darkness` on): Dark Call +5, Dark Aid +2, Sigil +1/+2, pact +2/day, elixir +3. At new day: over 50 → −2 charm, HP ×0.75, 5-round −20% defence, darkness −5; over 20 → −1 charm, 5-round −5% defence, −2; over 10 → −1.
- Dragon kill clears items/token/curse (`dkclear`), optionally the pact (`dkdealclear`) and darkness (`dkdarkclear`).

## Settings
| Setting | Description | Default |
|---|---|---|
| traintimes | Trainings per day | 3 |
| traincost | Gold per specialty level to train | 200 |
| favourcost | Gems per 10 favour | 5 |
| darkness | Players gain darkness when using these items | 1 |
| cursing | Players can curse other players | 1 |
| cursecost | Curse cost per level (shown in text only, see Notes) | 1000 |
| redelixir | Red elixirs available | 1 |
| redelixircost | Elixir cost (HP, thousands of gold, tenths of turns lost next day) | 3 |
| redelixiramount | Elixirs per day (0–3) | 1 |
| darkdeal | Dark Pact available | 1 |
| darkdealcost | Dark Pact daily cost | 3 |
| darkdealevil | Breaking the deal is harsh | 1 |
| darkaidcost | Skull of Ramius cost (gems) | 8 |
| dragonteethcost | Dragon's Teeth cost (gems) | 11 |
| bindingsigilcost | Sigil of Binding cost (gems) | 10 |
| dkclear | Dark items clear on DK | 1 |
| dkdealclear | Dark deals clear on DK | 0 |
| dkdarkclear | Darkness clears on DK | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hastrained | Trainings today | 0 |
| redelixirs | Elixirs today | 0 |
| hascursed | Has cursed someone today | 0 |
| hasbeencursed | Has been cursed | 0 |
| darktoken | Has the dark token | 0 |
| darkdeal | In a Dark Pact | 0 |
| darkaid | Skulls of Ramius | 0 |
| dragonteeth | Sets of Dragon's Teeth | 0 |
| bindingsigil | Sigils of Binding | 0 |
| darkness | Accumulated darkness | 0 |

Undeclared pref `favourbought` tracks favour bought today.

## Hooks
- `footer-runmodule` – sepulcher link on the cemetery's dead-speak page.
- `footer-forest` – "Use the Token" on the Dark Horse Tavern tables page.
- `newday` – daily resets, darkness penalties, pact effects, elixir hangover, curse effects.
- `mausoleum` – intended "Break Your Deal" link (never shown, see Notes).
- `dragonkilltext` – DK clearing.
- `fightnav-specialties`, `apply-specialties` – the combat skills.

Provides the `darkshop` hook for other modules to add shop links.

## Database & files
No tables. Reads `accounts` for the curse search, sends a system mail to cursed players. Reads `specialtydarkarts` skill and `cemetery` location settings.

## Notes
- **Exploit (gems):** the Ramius favour form does not reject negative numbers. Entering e.g. `-100` passes every check, subtracts −100 gems (the player gains 100 gems) and lowers favour. Any player with the token and at least 1 gem can mint gems.
- **Bug (gold):** the Red Elixir checks use the misspelled `$redelixirscost` (undefined, so 0), so a player with less than 3000 gold can still buy it and end up with negative gold; the max-HP safety check is weakened the same way.
- The Dark Horse check uses `=` instead of `==` (`specialinc="module:darkhorse"`), so with the token the module overwrites `specialinc` on every forest page with `op=tables`.
- The mausoleum hook checks a pref `darkden` that does not exist (should be `darkdeal`), so the "Break Your Deal" option is never offered and a pact cannot be broken.
- Curse price ignores `cursecost` and is always level × 1000.
- Training allows `traintimes` + 1 sessions per day (`<=` check).
- Dark Call can be used every round while max HP allows, each use costing 5 permanent max HP; daily curse and pact effects can push turns negative.
