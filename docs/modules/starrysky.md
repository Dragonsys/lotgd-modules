# The Starry Sky

`classic-lotgd/starrysky.php` · **Category:** Village · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None (uses `alignment` for the title if active)
**Source:** starrysky.zip from dragonprime-reborn.ca

## Summary
An unfinished village add-on (the readme marks it UNSTABLE): a "Starshrine" that lifts the player into a 20x20 starry sky grid with an alignment-based title while inside. As shipped, the run page is broken and none of the actions work.

## Resurrection compatibility
**Not planned for conversion.** It is marked unstable and its run page is broken.

## What it does (intended)
- **Village:** a "Starshrine" link in the market nav section, in every village (or only in `hl` if `ht` is on), for players with at least `dkLimit` dragon kills. Others see "you cannot enter it".
- **Entering:** sets the player's custom title to `good`, `neut` or `evil` depending on alignment (neutral if the alignment module is not active), saving the old title, and places them at square 1,1.
- **The sky:** fly north/south/east/west on a 20x20 grid; squares 1,1 and 20,20 have "Fall to Ground", which restores the old title and returns to the village. Other modules can add navs per square via the `starrysky-navs` hook. While "in the sky", visiting the village redirects back to the sky.
- **New day:** "The stars call to you.." for players in the sky.

## What actually happens
`starrysky_run()` switches on an undefined `$hookname` instead of `$op`, so no case runs: entering does not set the title or the in-sky flag, movement does nothing (the player stays on 1,1), and "Fall to Ground" produces a page with no navigation at all.

## Settings
| Setting | Description | Default |
|---|---|---|
| ht | Hook to a single location? | 0 |
| hl | If yes, where is the hook? | village name setting |
| dkLimit | DK limit to enter | 0 |
| good | "Good" title | `^Angel of Light |
| neut | "Neutral" title | `@Starry Being |
| evil | "Evil" title | `%Demon of $Death |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| x | X-coordinate | 1 |
| y | Y-coordinate | 1 |
| l | Is in starry sky | 0 |
| o | Old title | (empty) |

## Hooks
- `village-desc` – shrine link and redirect for players in the sky.
- `newday` – reminder message.
- `changesetting` – keeps `hl` in sync with a renamed capital.
- Provides hook `starrysky-navs`.

## Database & files
None. `modules/starrysky/readme.txt` is a standard install readme.

## Notes
- Do not enable as-is: the "Fall to Ground" page strands the player with no navs. Fixing `switch($hookname)` to `switch($op)` would restore the intended behaviour.
- With `ht` on, the shrine link is added twice in the chosen village.
- The square-description array is empty, so every square says "The stars are so beautiful...".
