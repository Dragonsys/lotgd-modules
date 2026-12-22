# Wedding Party, based on gardenparty by Eric Stevens

`classic-lotgd/weddingparty.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** Eric Stevens, modified by Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A copy of the core `gardenparty` module re-themed as a wedding celebration (originally for two Shinobi Legends players). During a set time window the gardens sell cake and drinks that post an emote to the garden chat and give a mild defense buff.

## Resurrection compatibility
**Not planned for conversion.** A wedding-themed copy of `gardenparty`, and the couple's name never shows in the gardens because of a bug.

## What it does
- Active only between `partystart` and `partystart + partyduration` (default 72 hours).
- **Village**: a large "There's a party going on in the gardens! It's a <partytype>!" banner.
- **Gardens**: describes the barkeeper (core `barkeep` setting) serving in `cedrikclothes` and the happy couple, and offers under "Wedding Treats!":
  - **Cake** (`cakename`) for `cakecost × level` gold, up to `maxcake` per day.
  - **Drink** (`drinkname`) for `drinkcost × level` gold, up to `maxdrink` per day.
  - Links only appear while the player can afford them and is under the daily limit.
- Buying takes the gold, posts the cake/drink emote to the `gardens` commentary in the player's name, applies the "Wedding Fever" buff (defense ×1.1, rounds -1, with the `buff` text shown in fights), and returns to the gardens. If the player can no longer afford it they get a "not enough gold" page.
- Counters reset on new day. Outside the window, the module's page redirects to the gardens.

## Settings
| Setting | Description | Default |
|---|---|---|
| partytype | Type of party | wedding party for Niamh & Neji |
| partycouple | Name of the pair | Niamh & Neji |
| partystart | When the party starts | 2016-06-03 00:00:00 |
| partyduration | How long the party lasts | 72 hours |
| cedrikclothes | What the barkeeper is wearing | a smoking |
| buff | Text shown while fighting in the forest | In the distance you hear the sounds of "Congratulations to you two!" being sung. |
| cakename | Name of the cake | Wedding Cake |
| cakecost | Cost per level for cake | 15 |
| cakeemote | Chat emote when ordering cake | pigs out and takes a huge bite of the Wedding Cake. |
| maxcake | Slices of cake per day | 4 |
| drinkname | Name of the drink | Prune Juice |
| drinkcost | Cost per level for a drink | 40 |
| drinkemote | Chat emote when ordering a drink | takes a big swig of Prune Juice. |
| maxdrink | Party drinks per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| caketoday | Pieces of cake eaten today | 0 |
| drinkstoday | Drinks had today at the party | 0 |

## Hooks
- `village` – party banner.
- `gardens` – party description and purchase links.
- `newday` – resets the daily counters.

## Database & files
None (posts to the `gardens` commentary section).

## Notes
- The gardens text uses `$partycouple` without loading the setting in that function, so the couple's name is blank there.
- The buy step checks gold a second time but not the daily limit; that depends on the nav only being offered under the limit.
- Running it alongside core `gardenparty` gives two similar party blocks; set the dates so they do not overlap.
- Comments are passed through `addslashes()` before `injectcommentary()`, which can leave stray backslashes on servers that escape again.
