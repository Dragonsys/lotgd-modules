# The Wandering Holy Man

`wanderingholyman.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Jon Jagan, Six

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A forest event: an old holy man asks for donations for his orphan school. The player can ask for more, give 10%, 50%
or all of their gold (raising their alignment by `aligngood`, `alignbetter` or `alignbest`), steal his pouch (lowering
it by `alignbad`; the pouch holds only worthless foreign coins) or leave. A player with no gold just shrugs and moves
on.

## Installing on Resurrection
The converted Alignment Core (`alignment`) must be installed and active first.

1. Copy `wanderingholyman.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'wanderingholyman'` to `resurrection_bundled_modules()`
   and `'wanderingholyman' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| aligngood | Alignment gained for a small donation (10% of gold) | 5 |
| alignbetter | Alignment gained for a medium donation (50% of gold) | 10 |
| alignbest | Alignment gained for a large donation (all gold) | 15 |
| alignbad | Alignment lost for stealing | 5 |

| Player preference | Description | Default |
|---|---|---|
| holyman | Seen the Holy Man this new day (reset each day, never set) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.
- The version "1." is written "1.0": Resurrection compares "1." with itself as older and closes the game for an upgrade.
- The forest event chance was computed (`require_once(...); return wanderingholyman_chance();`), which Resurrection
  refuses at runtime. It is now `"return 100;"`, the value that function always returned. The function is kept,
  unused.
- Declares `"requires"=>array("alignment"=>"1.82|...")`: the event's only effect besides gold is on the alignment
  module's pref. Its hooks (`newday` and the forest event) are not page-wide, so the requirement is safe on the dragon
  point page.
- The alignment is read with `get_align()` from `modules/alignment/func.php` (loaded only in the four places that change
  it), so a stored "none" counts as the midpoint instead of throwing on PHP 8; the settings are cast to integers.
- The donations are whole gold pieces: 10% and 50% of gold are rounded (`(int)round()`), so the links show "Give 12
  gold" instead of "Give 12.3 gold" and gold stays an integer (1.1.2's database rounded the stored value the same way).
  Gold is kept at 0 or more (unsigned column).

## Limits on Resurrection
- Needs the converted Alignment Core module (Resurrection does not ship one).
- As in the original, the `holyman` pref is reset every new day but never set, so the event is not limited to once a
  day, and repeated large donations are an easy way to raise alignment.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).
- The version string is the original's "1.".

## Original
The unconverted module and its documentation: [`modules/wanderingholyman.php`](../../modules/wanderingholyman.php),
[`docs/modules/wanderingholyman.md`](../../docs/modules/wanderingholyman.md).
