# Mister Stern

`improbable-island/modules/misterstern.php` · **Category:** Improbable · **Version:** 2008-12-03 · **Author:** Dan Hall
**Requires:** None declared (needs newhomemuseum and counciloffices)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A story subplot about Mister Stern, curator of the NewHome museum: after viewing enough exhibits the player is invited for tea and asked to collect one cultural relic from the council office of each of the seven race towns. Returning all seven gives 10 gems and a medal. Needs Improbable Island's newhomemuseum and counciloffices modules, its seven town names and its item system.

## What it does
- **Museum** (`newhomemuseum` hook): once the newhomemuseum pref `exhibitsseen` is above 14, the player is redirected to meet Mister Stern, who offers tea.
  - Declining leaves a standing "how about that cup of tea" nav in the museum.
  - Accepting tea (`hadtea`) starts the collection quest.
- **Council offices** (`counciloffices` hook): in each town the player can ask for an exhibit once, receiving an item: NewHome – rusty revolver; Kittania – stuffed rat; New Pittsburgh – brain in a jar; Squat Hole – phlegm; Pleasantville – Mutant poetry; Cyber City 404 – memory card; AceHigh – old penny.
- Back at the museum with all seven, **Show Mister Stern what you've found** removes the seven items, gives **10 gems** and sets `subplotcomplete`.
- Afterwards the museum is described as crowded, and the medals module's `mister_stern` medal is awarded (if active).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| insubplot | Player is engaged in this subplot | 0 |
| hadtea | Player has had tea with Mister Stern | 0 |
| subplotcomplete | Subplot complete | 0 |
| gotnh, gotki, gotnp, gotsq, gotpl, gotcc, gotah | Player has the relic from NewHome, Kittania, New Pittsburgh, Squat Hole, Pleasantville, Cyber City 404, AceHigh | 0 |

## Hooks
- `newhomemuseum` – quest trigger, tea offer, hand-in and completion text.
- `counciloffices` – relic navs per town.

## Database & files
No tables. Items `stern_revolver`, `stern_rat`, `stern_brain`, `stern_phlegm`, `stern_poetry`, `stern_memorycard`, `stern_penny` must exist in the II item system.

## Notes
- Needs newhomemuseum (`exhibitsseen` pref and hook), counciloffices (hook), II core item functions (`give_item`, `has_item`, `delete_item`) and optionally medals. Town names are hard-coded.
- The relic is given based on the player's current location, not the `location` URL parameter (which is ignored).
- Completion only checks the `got*` prefs, not that the items are still carried; `delete_item(has_item(...))` is called even if an item was lost.
- The medal is also (re)checked on every museum visit after completion; `medals_award_medal` ignores duplicates.
