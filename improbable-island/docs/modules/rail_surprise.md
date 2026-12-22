# Improbable Railway - Surprise!

`improbable-island/modules/rail_surprise.php` · **Category:** Improbable Rail · **Version:** 2010-06-13 · **Author:** Sylvia Li
**Requires:** None declared; needs rail_ironhorse, rail_peddler, iitems, staminasystem and the `rail/` helper folder
**Source:** lotgd-archivist/Improbable-Island

## Summary
Random flavour events on the Improbable Island train, plus a rumour service from the card-case peddler that tells you which player owns a rail card you want. Small effects only; it exists to make the rail feature less repetitive.

## What it does
**On boarding the train** (one of five, equal chance):
1. Description of the coach (flavour).
2. Water-boy: +25,000 stamina, once per day.
3. Crowded train, once per day: if the player's gold plus bank is at most a random 50–150, an old lady gives them 110% of that roll in gold; if they carry more gold than the roll, a pickpocket takes half of it.
4. An old newspaper (flavour).
5. Midgets throwing darts: if at full HP, lose 1–3 HP.

**Peddler rumours** (players who already own a card case, in the peddler's room):
- 1 in 30: a flavour scene. Otherwise, once per day with a 50% chance, the peddler offers rumours.
- The player types an item's display name in a form. If it is a tradable rail item, the module picks a random other player who owns it (from the `items_player` table). With a 50% chance, and if the player has a gem, the peddler offers the name for a bribe of one cigarette (gem). Asking (with an answer or not) uses up the day's rumour.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| staminatoday | Stamina bonus used today | 0 |
| reqstoday | Gold event used today | 0 |
| cigstoday | Cigarette total affected today (unused) | 0 |
| peddlertoday | Asked the peddler today | 0 |

## Hooks
- `newday` – resets the daily flags.
- `ironhorse-onboard` – random train surprise.
- `railpeddler-hascase` – rumour offer from the peddler.

## Database & files
Reads `items_player` (IItems' per-player item table) and `accounts`. Uses `modules/rail/lib.php`, `modules/staminasystem/lib/lib.php` and IItems' `load_item_settings()`.

## Notes
- Needs the whole Improbable Rail set plus Improbable Island's iitems and staminasystem.
- The rumour query is written `db_prefix(items_player)` with a bare word instead of a string; this is an "undefined constant" error on PHP 8 and a warning before that.
- The typed item name is only compared against IItems definitions; the SQL uses the internal item key, so the form input does not reach SQL. The bribe page takes the owner id from its own URL, which forced navigation protects.
- The bribe step takes the gem without checking the balance again, because the offer only appears for players who have at least one.
