# Weekend Events

`classic-lotgd/corona_virus.php` · **Category:** Events · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A "Corona Support" bonus written during the 2020 lockdowns: on certain days players get extra forest fights at new day. The code was meant to rotate five weekend bonuses but, as shipped, only the forest-fight bonus is used, and it runs on weekdays.

## Resurrection compatibility
**Not planned for conversion.** It is a copy of `weekend_events` with bigger bonuses, and its rotation is stuck on forest fights.

## What it does
- **New day**: removes any leftover "Weekend Warrior" companion. If the event is up, prints "Corona Support!" and gives `turnbonus` extra forest fights (default 30).
- **Village description**: shows a "Corona Support! You get forest support!" banner while the event is up.
- The event is up Monday to Thursday (`date('N') < 5`) and off Friday to Sunday, the opposite of the "weekend" in the comments.
- Unused (dead) bonuses in the code: extra PvP fights, gold per level, an attack buff, and a "Weekend Warrior Prince/Princess" companion.

## Settings
| Setting | Description | Default |
|---|---|---|
| pvpbonus | PvP bonus fights (unused) | 8 |
| atkbonus | Attack bonus in percent (unused) | 15 |
| turnbonus | Turn bonus | 30 |
| goldbonus | Gold bonus per level (unused) | 500 |
| maxhp_pc | Max HP heal from Weekend Warrior in percent (unused) | 15 |

## Player preferences
None.

## Hooks
- `newday` – removes the companion and applies the bonus.
- `village-desc` – banner.

## Database & files
None.

## Notes
- `corona_virus_check()` always returns 2 (forest bonus) on weekdays; cases 1, 3, 4 and 5 are unreachable. `$month_start` is computed but unused.
- The village banner has `case 4` twice, so the fifth bonus text could never show even if enabled.
- 30 extra turns every weekday is a large boost; review before enabling.
