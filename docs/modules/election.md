# Election System

`classic-lotgd/election.php` · **Category:** General · **Version:** 2.0 · **Author:** Sneakabout - modifications/enhancements Lonny Luberts
**Requires:** townfinance 1.0
**Source:** taxelectfin98.zip from dragonprime-reborn.ca

## Summary
Mayoral elections run from the Town Finance City Hall. A superuser opens registration, players pay gems to stand as candidates and campaign, everyone votes once, and the winner becomes the `townfinance` leader.

## What it does
- **Admin flow** (Superuser Grotto nav, shown to users with the `superuser` pref, or to any grotto user if `peruseraccess` is off): "Start Election Registration" → "Start Election Voting" → "Finish the Election", each with a Yes/No confirm. Each step posts a news line; starting registration clears candidates, votes and the previous leader settings.
- **Village**: a large banner announcing registration or voting at City Hall, plus every candidate's campaign poster.
- **City Hall** (`townfinance` op=enter footer): during registration, "Talk to Sneakabout" to register for `registrationcost` gems if charm ≥ `charmlimit`. During voting, "Talk to the Registrar" to vote once by typing a candidate number; running vote totals and "illegible ballots" (unmarked/invalid votes) are shown.
- **Campaign Office** (registered candidates): news blip for 500 gold, village posters for 5000 gold (replaces old posters), or 1000 page banners for 5000 gold. Banners rotate randomly at the top of every page for all players during the election, decrementing the buyer's banner count.
- **Finish**: the candidate with most votes is set as `leadername`/`leaderacctid` and gets the `townfinance` pref `isleader`=1; posters and registrations are cleared.
- Newday: reminds players to register/vote; resets `havevoted` when no election is running.

## Settings
| Setting | Description | Default |
|---|---|---|
| electionregister | Is election registration active? | 0 |
| electionon | Is an election on? | 0 |
| electioncandidates | Who are the candidates? (view only, serialized) | |
| importantnumber | Number of candidates (view only) | |
| electionvotes | Who has what votes? (view only, serialized) | |
| registrationcost | Gems to register as candidate | 10 |
| votescast | How many votes have been cast? | 0 |
| charmlimit | Charm needed to stand | 30 |
| machinename | What are the voting machines called? | Bravedeath |
| leadername | Winner's name | |
| leaderacctid | Winner's account id | |
| peruseraccess | Set Grotto access per user? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| havevoted | Has this player voted? | 0 |
| haveregistered | Registered as a candidate? | 0 |
| superuser | Superuser access to election controls | 0 |
| postermess | Campaign poster message | |
| bannermess | Banner message | |
| bannercount | Banner displays left | 0 |

## Hooks
- `footer-runmodule` – adds election navs and results on the City Hall page.
- `newday` – reminders and pref resets.
- `superuser` – election control navs.
- `village` – announcement and posters.
- `everyhit` – rotating campaign banner on every page.

## Database & files
No tables; reads/updates `module_userprefs` directly. Page code is in `modules/lib/election.php`. The helper folder `modules/election/lib/` holds the archive's copies of `election.php`, `taxation.php`, `taxation_event.php` and `townfinance.php` (lib files for the companion modules; install material).

## Notes
- Finishing the election uses `each()` (removed in PHP 8).
- `votestart`/`registerstart` clear `isleader` for an undefined `$currentleader`, so the previous leader's `isleader` pref is never reset; old leaders keep office access.
- The `everyhit` hook runs two to three queries on every page load during an election.
- Campaign gold is deducted without re-checking the balance (the navs only appear with enough gold). The banner confirmation prints an undefined `$postermess`.
- The POSTed vote number is not cast to an integer; odd values just create stray vote keys that are not displayed.
- Ties go to whichever candidate sorts first.
