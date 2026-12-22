# The Kissing Booth

`classic-lotgd/kissingbooth.php` · **Category:** Village · **Version:** 1.1 · **Author:** Chris Murray
**Requires:** None

## Summary
A once-per-day booth (in a village or the gardens) where players pay a small level-based donation to kiss a named NPC for a random small bonus or mishap.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the kissing booth.

## What it does
- Appears as "The Kissing Booth" in the market section of the configured village, or in the gardens if `gardens` is on.
- Each day the player gets a random kissee (opposite-sex NPC names such as the barkeep, bard, barmaid, MightyE, Heidi, Violet, etc.).
- Donation = `cost` × level gold (5 × level). The player can pay or chicken out. One kiss per day.
- Outcome roll 1–16:
  - 1–5 (31%): +1 charm.
  - 6–9 (25%): heal to full, or HP ×1.1 if already full.
  - 10–12 (19%): +1 forest fight.
  - 13–14 (12.5%): −1 charm (if above 0) but +1 gem.
  - 15 (6%): smacked; lose `smackloss`% (10%) of max HP, never below 1.
  - 16 (6%): slip on a banana peel; −1 forest fight (if any).
- New day clears `kissedtoday` and picks a new kissee.

## Settings
| Setting | Description | Default |
|---|---|---|
| gardens | Booth appears in the gardens (overrides location) | No |
| kissingboothloc | Where the booth appears | main village name |
| cost | Gold per player level for the donation | 5 |
| smackloss | Percent of max HP lost when smacked | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kissedtoday | Has the user been kissed already today | No |

Also uses an undeclared pref `kissee` (today's NPC).

## Hooks
- `changesetting` — meant to follow a village rename.
- `newday` — resets daily prefs.
- `village` — booth link in the configured village.
- `gardens` — booth link in the gardens.

## Database & files
None.

## Notes
- Bug in `changesetting`: uses `=` instead of `==`, so any change to any module's `villagename` setting moves the booth to that new name.
- Hardening: `op=stay` checks neither `kissedtoday` nor gold. The donation link is offered only when both checks pass, and that is the only guard.
