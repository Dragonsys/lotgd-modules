# Clan Turn Training (enhanced)

`classic-lotgd/clantrain.php` · **Category:** Clan · **Version:** 2.00 · **Author:** Tristan Lueking (original concept), modifications by Lightbringer, Akuma, Kody Sumter, Sloth, enhanced by SexyCook
**Requires:** None
**Source:** Clans__clantrain.zip from dragonprime-reborn.ca

## Summary
A clan hall training room where members convert forest fights plus gold directly into experience, at three difficulty levels. Training costs hit points ("exhaustion"), and random good events and accidents can follow; a player can die from it.

## What it does
- **Clan hall** (any rank above applicant): "Clan Training".
- The room shows up to three training forms (per `display`): normal, harder, hardest. The player types how many turns to spend (capped at turns left).
  - Experience per turn = level x random(`ctminexp`..`ctmaxexp`) + 0–9, multiplied by `multip2`/`multip3` for harder/hardest.
  - Gold cost = total experience x `expexchange2` (harder) or `expexchange3` (hardest). Normal training charges 1 gold per experience regardless of `expexchange`. If gold on hand is short, the rest is taken from the bank.
  - The text says gold goes to a "guild fund", but nothing is stored anywhere.
- **Exhaustion**: after training the player loses roughly maxHP x (turns / `exaustturns` + exp / `exaustexp`) x difficulty, +/-5, but never below 1 HP from this alone. A flavour line describes how tired they are.
- **Energy drink**: `pricedrink` gold (default 200) restores 100 HP (up to max).
- **Events** (if `events` on): roll random(`chanceeventg`..100); 91–100 give a bonus (a few HP, +1 charm, full heal, +1 turn, a "Duct Tape" debuff after losing your head, +1 max HP, +1 gem, up to 1000 gold, or 50–100 exp).
- **Accidents** (if `accidents` on): same style of roll; 91–100 cost HP (can kill, with a news line), charm, a turn, 1 max HP, a gem, gold, or 50–100 exp.
- If HP drop below 1 the player loses 10% experience and is shown only a "You're dead" link to the shades.

## Settings
| Setting | Description | Default |
|---|---|---|
| display | How many training levels should be displayed (normal / up to harder / up to hardest) | 3 |
| ctminexp | Lowest multiplier for the exp randomizer | 5 |
| ctmaxexp | Highest multiplier for the exp randomizer | 12 |
| expexchange | Gold per experience point (normal) | 1 |
| expexchange2 | Gold per experience point (hard) | 5 |
| expexchange3 | Gold per experience point (hardest) | 20 |
| multip2 | Experience multiplier for hard training | 2 |
| multip3 | Experience multiplier for hardest training | 3 |
| exaustturns | Turns until players die 100% sure of exhaustion | 20 |
| exaustexp | Exp until players die 100% sure of exhaustion | 2000 |
| pricedrink | Energy drink price | 200 |
| events | Make good events happen? | 1 |
| chanceeventg | Chance for good events (10%–100%) | 10% |
| accidents | Make bad accidents happen? | 1 |
| chanceaccidb | Chance for bad accidents (10%–100%) | 10% |

## Player preferences
None.

## Hooks
- `footer-clan`: "Clan Training" nav.

## Database & files
None.

## Notes
- The number of turns comes from POST and is only passed through `abs()`, not cast to an integer. Entering a fraction (e.g. 0.4) grants a fraction of the experience while `turns` is saved back as an integer, which can round the turn cost away: repeatable free experience (still costs gold).
- `expexchange` (normal price) is ignored; hardest training uses `multip2` instead of `multip3` for exhaustion.
- Accident 99 announces a gold fine but subtracts an undefined variable (nothing) and writes to a nonexistent `bankedgold` field.
- Death does not set `alive` to false; it only replaces the navs with a shades link.
- Players can go negative in the bank only through the cost check paths; the check `gold + bank >= fee` prevents it in normal use.
