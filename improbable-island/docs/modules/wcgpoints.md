# Cobblestone Cottage - World Community Grid Points Integration

`improbable-island/modules/wcgpoints.php` · **Category:** WCG Points · **Version:** 2009-08-10 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Links a player's World Community Grid (WCG) volunteer-computing account to the game: WCG points become "Cobblestones" that other modules let players spend. It calls the WCG website on every new day; the old `verifyMember.do` HTTP endpoint it uses may no longer exist, so check before enabling.

## What it does
- Adds **Cobblestone Cottage** to the gardens (Common Ground).
- **First visit:** explains the scheme, links to the WCG sign-up page for team `teamid`, and has a form for the WCG username and verification code. Below it, other modules list their Cobblestone features (`wcg-features-desc`) and there is a commentary area and an embedded WCG team statistics image.
- **Verify:** the username and code are sent to `http://www.worldcommunitygrid.org/verifyMember.do`. On success they are stored, the player's WCG point total becomes their Cobblestones, and they are told how many they have. On failure the WCG error is shown.
- **Returning visit:** shows Cobblestones left (points minus spent) and the features other modules offer (`wcg-features`).
- **New day:** if the player has a WCG id, fetches their current total. If it went up by more than 1, fires `wcgpoints_increased` and tells the player how many new Cobblestones they have. If WCG rejects the code, sets `fail` and the player is asked to re-enter it.

## Settings
| Setting | Description | Default |
|---|---|---|
| teamid | WCG team ID | 13F2W0053V1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| uidok | Player's WCG ID is legit | 0 |
| fail | Point fetch failed; player should re-enter their code | 0 |
| runtime | WCG run time | 0 |
| points | WCG points accumulated | 0 |
| spent | Cobblestones spent | 0 |
| bonus | Cobblestones awarded by the game | 0 |
| wcgid | WCG username | |
| user_vcode | WCG verification code (player-editable) | |

## Hooks
- `gardens` – adds the cottage link.
- `newday` – updates points and fires `wcgpoints_increased`.
- `moderate` – adds the cottage's chat area to the moderation list.

Hooks provided for other modules: `wcgpoints_increased`, `wcg-features`, `wcg-features-desc`.

## Database & files
- External calls to `http://www.worldcommunitygrid.org/verifyMember.do` (plain HTTP) and an iframe from `getDynamicImage.do` with the team id hard-coded.

## Notes
- The "username already taken" check looks for a pref `wcgid-verified` that is never set, so it never matches. Any number of game accounts can register the same WCG account and each gets the full point total as Cobblestones (and the Supporter Points from wcgpoints_supporterpoints).
- The username and code from the form are put into the request URL without `urlencode()`.
- `fail` is never cleared after a successful re-verification, and the "already taken" form posts to `op=verify1`, which does not exist.
- The new-day fetch is a blocking HTTP call on the player's request; if the WCG site is slow, new days are slow.
- Spending is done by other modules (e.g. turretdefense) through the `spent` pref.
