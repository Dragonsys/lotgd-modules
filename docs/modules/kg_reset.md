# Kekkei Genkai Reset

`classic-lotgd/kg_reset.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** ShinobiIceSlayer based on work by Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Hunter's Lodge (donation points) option that lets players redistribute the reset points they have put into Kekkei Genkai bloodline abilities of the Shinobi Legends `circulum` system.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- **Lodge:** players with at least one `circulum` reset point see "Kekkei Genkai Reset (N points)", clickable if they have enough unspent donation points.
- **Cost:** `initialpoints` + (1 − discount) × times bought × `extrapoints`. The discount grows by 10% steps with `dayssincelastchange` up to 100% after `discount` × times days.
- **Steps:** overview of current stacks per Kekkei Genkai and the cost breakdown → a form to spread all reset points over the KG modules (JavaScript shows points left, max stack and one-per-category warnings) → confirm page that checks the totals, max stacks and at most one KG per category → finish sets each KG module's `stack` pref, increments `timespurchased` and spends the donation points. Optionally sends the player to a new day.
- **Lodge points description:** shows the base and extra cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialpoints | Donation points for the first reset | 5000 |
| extrapoints | Additional points per earlier reset | 2000 |
| discount | Days that make a subsequent reset "free" | 540 |
| givenewday | Give a new day upon reset? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| timespurchased | Times the reset was bought | 0 |
| dayssincelastchange | Server new days since last change | 0 |

## Hooks
- `lodge` – shows the purchase link.
- `pointsdesc` – lodge points description.
- `newday-runonce` – increments `dayssincelastchange` for everyone, and also inserts a `savedays`/`daysmissed` pref row for every account lacking one.

## Database & files
- Helper files `modules/kg_reset/switch.php` (allocation form), `confirm.php` (validation), `finish.php` (saves). Reads KG modules via the `circulum-items` hook and their `stack`/`maxstack` values.
- Writes `module_userprefs` directly in `newday-runonce`.

## Notes
- **Security:** `finish.php` reads the stack values again from POST and saves them without repeating the checks done on the confirm page. The confirm form's fields are only `readonly` in HTML, so a player can submit any numbers (more points than they own, over max stack, several KGs per category) at the finish step.
- `dayssincelastchange` is never written by this module and is not reset after a purchase; the newday UPDATE only touches existing rows, so for most players the discount stays 0.
- The `savedays` insert in `newday-runonce` (value 1 for any account without a row) is unrelated to this module and uses the unprefixed table name `module_userprefs` in its subquery.
- Requires the Shinobi Legends `circulum` system and its KG modules (`circulum_*`).
