# Race Prerequisites

`classic-lotgd/race_prerequisites.php` · **Category:** Races · **Version:** 1.0.2 · **Author:** MarcTheSlayer, based on Iori's mountprereq
**Requires:** race_creator 1.0.1
**Source:** Races__race_prerequisites_v1.0.2.zip from dragonprime-reborn.ca

## Summary
A race_creator add-on that limits which created races a player can pick, based on dragon kills, alignment, charm, gender or available donation points. It also lets players buy permanent access to a race ("race blood") in the Hunter's Lodge.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. As an add-on for `race_creator`, it can only act on that module's races, and none of them can be used here. A created race fails `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source), which throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll, so there is nothing for this add-on to restrict.

## What it does
- **Race choice (`raceprerequisite`):** for each race offered at newday, it loads that race's conditions and sets `blocked` if any condition fails:
  - DK range: below low, between low and high, or above high.
  - Alignment range: only when the alignment module is active.
  - Charm: a positive value is a minimum. A negative value means the player's charm must be at or below that value.
  - Gender.
  - Minimum available lodge points: skipped if the player bought the race.
  It does nothing if another module already blocked the race.
- **Editor display (`racerequirements`):** lists the conditions as short colour-coded lines.
- **Lodge:**
  - Every active race with a `donationcost` gets a nav under "Buy Race Blood", unless the player already owns it.
  - Each race is added to the lodge incentives list and the points description.
- **Buying (run):** the player is shown the price and confirms. Confirming immediately sets the player's race and race_creator prefs, adds the race to the `bought` pref, and adds the cost to `donationspent`. The race finishes its change at the next newday.
- **`racedeleted`:** removes the deleted race from every player's `bought` list. There is no refund.

## Settings
None. Per-race prefs in the race editor:

| Setting | Description | Default |
|---|---|---|
| dks | DK condition (ignore / below low / between / above high) | Ignore |
| dkslo, dkshi | Low and high DK values | blank |
| alignment | Alignment condition (needs the alignment module) | Ignore |
| alignlo, alignhi | Low and high alignment values | blank |
| charmreq | Charm needed (negative means a maximum) | blank |
| sexreq | Gender (ignore / male / female) | Ignore |
| donationreq | Available lodge points needed | 0 |
| donationcost | Lodge price to buy the race (0 means not for sale) | 0 |

## Player preferences
| Setting | Description | Default |
|---|---|---|
| bought | Serialized list of race IDs bought at the lodge (view only) | blank |

## Hooks
- `raceprerequisite`, `racerequirements`: race checks and display (from race_creator)
- `racedeleted`, `raceinvalidatecache`: cleanup
- `lodge`, `lodge_incentives`, `pointsdesc`: lodge sales

## Database & files
- No tables of its own. It reads `races` and `module_objprefs`, and on race deletion it scans `module_userprefs` for every player.
- Results are cached under `race_prerequisites-<raceid>` and `race_prerequisites-lodge` (24 hours).

## Notes
- **Donation log is wiped:** the purchase does `$dconfig = array_push($dconfig, ...)`. `array_push` returns a count, so the player's `donationconfig` is replaced with a serialized integer. This loses their record of lodge purchases, which other lodge modules read.
- **Buying skips the other prerequisites:** the lodge sells any active race that has a price. The purchase sets the race at once, without the DK, gender or other checks. The editor note says this is intended ("always available if they've bought it"), but buying also changes the player's race straight away, even mid-run.
- The `op=yes` step does not check the price again. It is only reachable from the confirmation link, so forced navigation stops simple replays. However, the price check uses `donation - donationspent` without counting points the player is already committed to elsewhere.
- **Deleting a race can remove the wrong purchase:** `racedeleted` calls `array_search` without checking for `false`. For players who did not own the deleted race, `unset($bought[false])` removes the first race in their list.
- The lodge nav text uses `$point[0]` (a typo for `$points[0]`), so a 1-point race shows a blank unit.
- The run page queries `raceid` from the URL unescaped, but it is only reachable through lodge navs (forced navigation).
