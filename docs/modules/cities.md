# Multiple Cities

`modules/cities.php` · **Category:** Village · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
The core multi-village system. It turns the default village into the capital, splits features between the capital, the player's home city and other cities, and adds travel between villages with a daily allowance and a chance of being ambushed on the road. Most race and village modules depend on it.

## Resurrection compatibility
**Needs changes to the game core.** Resurrection does not include Cities, its `travel` event type never fires, and its module guide does not admit the Cities module. It stays Not Converted until the game supports it, and so do the modules that need it.

## What it does
- **Village layout (villagetext):** the capital gets its own description, title, clock text, calendar text and nav headings (Combat Avenue, Store Street, Ale Alley). Feature split:
  - in the player's home city: inn, stables, rock, Hall of Fame and mercenary camp are hidden;
  - in the capital: forest, training, weapons and armour shops are hidden;
  - in any other city: training, inn, stables, rock, clans, Hall of Fame and mercenary camp are hidden.
  The capital also gets a Healer's Hut link. Every village gets a "Travel" link under the gate nav.
- **Travel page:** lists destinations supplied by other modules through the `travel` hook; this module adds "Go to <capital>" under "Safer Travel" (plus a superuser no-risk link for Edit Users staff). If the player has no free travels and no forest fights, travel is refused.
- **Cost:** each day players get `allowance` free travels (default 3) plus any `extratravel` from their mount. After that each trip costs one forest fight. Free travels reset on new day (not on resurrection). Remaining free travels show in the character stats along with the home city.
- **Ambush:** each trip rolls 0–100 against the waylay chance: `safechance` (default 50) for safe roads, `dangerchance` (default 66) for dangerous ones. The chance is halved for players with 0–1 dragon kills and scales linearly up to full at 30 DKs. When waylaid, there is a `travelspecialchance`% (default 7) chance of a travel special event (modules using the `travel` event type); otherwise the player fights a random forest creature of their level (or an "evil doppleganger" if none exist). Winning gives normal forest rewards (no extra turn) and continues the trip; losing is a normal forest death.
- **Running away:** 40% chance to escape back to the starting village; if `coward` is on this costs a travel (or forest fight). Otherwise the fight continues.
- **Master truancy:** challenging your master outside your home city costs a travel or forest fight.
- **Drinks:** drinks can be marked as not served in the capital.
- **FAQ:** adds "Frequently Asked Questions on Multiple Villages" to the FAQ list.
- **Stables/camp locations:** registers the capital as a location for mounts and mercenary camps.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowance | Daily free travels | 3 |
| coward | Penalise running away with a lost travel | 1 |
| travelspecialchance | Chance of a special event when waylaid | 7 |
| safechance | Chance to be waylaid on a safe trip (1–100) | 50 |
| dangerchance | Chance to be waylaid on a dangerous trip (1–100, must be >= safe) | 66 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| traveltoday | Travels used today | 0 |
| homecity | Player's home city (set by race modules) | (blank) |

**prefs-mounts:** `extratravel` – free travels this mount gives (default 0).
**prefs-drinks:** `servedcapital` – is this drink served in the capital (default 1).

## Hooks
- `villagetext` – capital text/nav names and per-city feature hiding.
- `village` – Healer's Hut in capital, Travel link everywhere.
- `travel` – adds the capital destination.
- `count-travels` – reports available/used travels (other modules add to it).
- `cities-usetravel` – consumes a travel or a forest fight (used by other modules).
- `validatesettings` – danger chance must be >= safe chance.
- `newday` – resets travels.
- `charstats` – Home City and Free Travel.
- `mountfeatures` – shows extra travels on mounts.
- `faq-toc` – FAQ link.
- `drinks-check` – capital drink availability.
- `stablelocs`, `camplocs` – capital as a location.
- `master-autochallenge` – truancy penalty.
- Provides `pre-travel`, `travel`, `count-travels` and `cities-usetravel` hooks and the `travel` event type.

## Database & files
None. On uninstall, moves every account not in the inn back to the capital.

## Notes
- If a player's home city is the capital, the "home city" rule applies there, hiding the inn, stables, rock and HoF in the capital.
- Uses an undeclared pref `paidcost` to stop double-charging on the same trip.
- The uninstall code sets `$session['user']['location']` without `global $session`, so it does not affect the current session.
- The FAQ text refers to lotgd.net's 6,000 players.
