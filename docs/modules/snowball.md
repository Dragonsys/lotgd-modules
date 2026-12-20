# Snowball

`classic-lotgd/snowball.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A winter toy in the Gardens: throw a snowball at another player, who gets a system mail about it. The daily limit is never enforced, so it can be used to spam mail.

## Resurrection compatibility
**Not planned for conversion.** Its daily limit is never enforced, so it is a mail-spam toy.

## What it does
- **Gardens**: "Snowy Banks" nav.
- "Throw a snowball" looks at the players currently logged in:
  - nobody else online: you throw the snow away;
  - exactly one other player: they are hit automatically;
  - several: a drop-down lets you pick the target.
- The target receives a system mail "Snowball attack!" saying who hit them.
- When `throwstoday` reaches `snowballlimit` (default 3) the player is too cold to throw, and `throwstoday` resets at each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| snowballlimit | How many snowballs a user can throw a day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| throwstoday | Snowballs thrown today (labelled "Has the player visited today?") | 0 |

## Hooks
- `footer-gardens` – adds the nav.
- `newday` – resets `throwstoday`.
- `village` – registered but does nothing.

## Database & files
Reads `accounts`; sends mail with `systemmail()`.

## Notes
- `throwstoday` is never incremented, so the daily limit never applies; players can mail other players without limit.
- The target name is a POST field, so a player can submit any character name, including players who are offline. The name is passed through `addslashes()` before the query.
- The one-target case sends the mail as soon as the throw page loads.
