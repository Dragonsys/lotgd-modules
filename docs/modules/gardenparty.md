# Garden Party

`classic-lotgd/gardenparty.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A scheduled event for the Gardens: during a set time window the barkeep runs a party (default: a birthday party) selling cake and drinks. Buying one posts an emote in the Gardens chat and gives a harmless flavour buff.

## Resurrection compatibility
**Not planned for conversion.** I decided not to offer holiday or seasonal modules on Resurrection Enhanced, and this scheduled party counts as one.

## What it does
- While the current time is between `partystart` and `partystart` + `partyduration`, the Gardens show "There's a party going on!" with the barkeep wearing `cedrikclothes`, and a "Party Treats!" nav section.
- Cake costs `cakecost` x level gold (max `maxcake` per day); drink costs `drinkcost` x level gold (max `maxdrink` per day). The navs only show when you have the gold and are under the daily limit.
- Buying one: takes the gold, posts the configured emote to the Gardens commentary as the player, and applies a "Party Fever" buff that does no damage but shows the `buff` text during forest fights. The buff has rounds -1 (does not wear off by rounds).
- Daily counts reset on new day.
- Outside the party window the module page just redirects to the Gardens.

## Settings
| Setting | Description | Default |
|---|---|---|
| partytype | Type of party | birthday party for MightyE |
| partystart | When does the party start | 2004-06-30 00:00:00 |
| partyduration | How long does the party last | 24 hours |
| cedrikclothes | What is the barkeep wearing? | a Hawaiian shirt |
| buff | Text shown as the player fights in the forest | In the distance you hear the sounds of "Happy Birthday" being sung. |
| cakename | Name of the cake | Birthday Cake |
| cakecost | Cost per level for cake | 20 |
| cakeemote | Emote shown in the conversation when you order cake | pigs out and takes a huge bite of Birthday Cake. |
| maxcake | Slices of cake a player can buy per day | 3 |
| drinkname | Name of the drink | Grape Soda |
| drinkcost | Cost per level for drink | 50 |
| drinkemote | Emote shown in the conversation when you order drink | takes a big swig of Grape Soda. |
| maxdrink | Party drinks a player can buy per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| caketoday | Pieces of cake eaten today | 0 |
| drinkstoday | Drinks had today at the party | 0 |

## Hooks
- `gardens` — shows the party and the treat navs during the party window.
- `newday` — resets the daily counts.

## Database & files
None. Writes to the core `commentary` table (section `gardens`).

## Notes
- The default start date is in 2004, so nothing happens until an admin sets a new date.
- The buy page checks gold but not `maxcake`/`maxdrink`; the daily limit is enforced only by which navs the Gardens offer.
- The text says the barkeep "tells you that you don't have enough gold", which is the only purchase failure handled.
