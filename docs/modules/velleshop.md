# Velle's Flower Shop

`classic-lotgd/velleshop.php` · **Category:** Village · **Version:** 1.1 · **Author:** Velle, based on code by Chris Vorndran, with additions by seekey
**Requires:** None
**Source:** velleflowershop.zip from dragonprime-reborn.ca

## Summary
A village flower shop. Each flower gives a random effect (buffs, charm, experience, gems or a bad buff). Flowers can also be bought as gifts that another player collects later and gets the random effect.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this flower shop.

## What it does
- Nav **Velle's Flower Shop** under the market heading in the village set in `shoploc`, for players with at least `mindk` dragon kills.
- Players may buy up to `stemsallowed` flowers per day (default 3). Every flower costs level x `mult` gold (default 20 per level). Seven flowers are offered (Rose, Lily, Amaryllis, Sweet Pea, Bird of Paradise, Iris, Black Nasturtium); they differ only in text.
- Choosing a flower takes the gold immediately. If `allowgifts` is on the player then chooses **For your own** or **As a gift**.
- **Random effect** (1 in 9 each):
  1. "Bloated Sense of Self": +4% attack for 5 rounds.
  2. "Wheezing": 13-round defence modifier (x0.8 if charm above 8000, otherwise x1.2).
  3. +1-9 charm.
  4. "Hippie Health": regenerate 1-9 HP per round for 10 rounds.
  5. + `expgain` x current experience (default 10%).
  6. "Good Feeling": damage shield 0.5 for 15 rounds.
  7. "Roots and Shoots": lifetap for 5 rounds.
  8. +1-20 gems.
  9. "Fragrance OverLoad": attack modifier -3 for 10 rounds.
- **Gifts:** the buyer searches for a player by name; if that player has not reached `giftsallowed` gifts today and has no uncollected gift, the flower is stored for them and they get a system mail. Next time they open the flower list they see **Get your Gift**, which applies a random effect. If `giftstems` is on, collecting a gift also counts toward the recipient's daily flowers.
- Daily counters reset on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| shoploc | Where the shop appears | capital |
| mindk | Minimum DKs before the shop appears | 0 |
| mult | Gold cost per level | 20 |
| stemsallowed | Flowers per day | 3 |
| allowgifts | Allow buying flowers as gifts | 1 |
| giftsallowed | Gifts a player can receive per day | 3 |
| giftstems | Gifts count toward both players' daily flowers | 1 |
| expgain | Experience multiplier | 0.1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stemstaken | Flowers bought today | 0 |
| giftedtotal | Gifts received today | 0 |
| flower | Flower waiting as a gift | (empty) |
| gifttaken | Has the player collected their gift | 1 |

## Hooks
- `village`: shop nav.
- `newday`: resets `stemstaken` and `giftedtotal`.
- `changesetting`: meant to follow a rename of the capital.

## Database & files
No tables. Sends system mail to gift recipients.

## Notes
- Gold is taken on the flower page, before the own/gift choice. Clicking **Return to Menu** there loses the gold without a flower.
- Buying a gift does not count toward the buyer's `stemstaken`, so a player can send gifts beyond their own daily limit (limited only by recipients' `giftsallowed`), even though `giftstems` says it should count for both.
- `changesetting` uses `$arg['new']` (typo), so renaming the capital sets `shoploc` to empty and hides the shop.
- `velleshop_flowers()` calls `page_footer()` itself, and `velleshop_run()` calls it again afterwards.
- The recipient search uses `addslashes` on POST input; the selected login comes from offered links.
