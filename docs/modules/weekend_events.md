# Weekend Events

`classic-lotgd/weekend_events.php` · **Category:** Events · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives every player a bonus on each new day during weekends (Friday to Sunday, server time). The bonus rotates by which weekend of the month it is: PvP fights, forest fights, gold, an attack buff, or a companion.

## What it does
- A day counts as weekend if it is Friday, Saturday or Sunday. The weekend number is the calendar week of the month (weeks start on Monday).
- **New day** during a weekend (applies on every new day, so players with several game days per real day get it several times):
  1. **PVP Weekend** – +`pvpbonus` PvP fights (8).
  2. **Forest Weekend** – +`turnbonus` forest fights (10).
  3. **Golden Weekend** – +`level × goldbonus` gold (100 per level).
  4. **Fierce Weekend** – buff attack × (1 + `atkbonus`/100) (+15%) until the next new day.
  5. **BroSis Weekend** – a "Weekend Warrior Prince/Princess" companion with half the player's max HP (min 10), twice the player's attack, equal defense, and a heal ability of `maxhitpoints / maxhp_pc` per use (min 5). It ignores the companion limit.
- Every new day first removes any existing Weekend Warrior companion.
- **Village**: during a weekend, a centred "Weekend Event is running!" line naming the event.

## Settings
| Setting | Description | Default |
|---|---|---|
| pvpbonus | PvP bonus fights (1–10) | 8 |
| atkbonus | Attack bonus in percent (1–100) | 15 |
| turnbonus | Forest fight bonus (1–30) | 10 |
| goldbonus | Gold bonus per level (1–200) | 100 |
| maxhp_pc | Weekend Warrior heal, "percent" of max HP (0–100) | 12 |

## Player preferences
None.

## Hooks
- `newday` – removes the companion and grants the weekend bonus.
- `village-desc` – shows which weekend event is running.

## Database & files
None.

## Notes
- The village message for the fifth weekend is never shown: its `case` is written as `4` a second time.
- `maxhp_pc` is used as a divisor (`maxhp / 12` ≈ 8%), not as a percentage; setting it to 0 (allowed by the range) causes a division by zero.
- Weekends that start in one month and end in the next change event at the month boundary.
