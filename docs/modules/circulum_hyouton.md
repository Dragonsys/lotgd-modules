# Circulum Vitae - Hyouton

`classic-lotgd/circulum_hyouton.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** ShinobiIceSlaeyer, based on work by Oliver Brendel
**Requires:** circulum 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Circulum Vitae rebirth benefit for Shinobi Legends: the player becomes a Hyouton (ice release) user. The module itself only tracks how often it was chosen, shows a bio rank and adds a trainer (Haku) who chats and can change the player's gender; the actual jutsu come from a separate specialty module.

## Resurrection compatibility
**Not planned for conversion.** The Hyouton benefit is part of the Circulum Vitae rebirth system, which I'm leaving unconverted along with its other add-ons.

## What it does
- **Circulum hidden cave**: offered as "Hyouton" in the category "Elemental Jutsus". Choosing it raises the player's `stack` by 1.
- **Bio**: "Born as <rank> of the Ice", rank by stack: Snowflake, Frosty, Ice Pop, Haku.
- **Training grounds**: once chosen, a "Go to Haku" nav appears. Haku offers:
  - **Idle Chitchat** – a random Naruto-themed line.
  - **Discuss Gender / Switch Gender** – flips the player's sex. Allowed once a week (stored in `lastchange`).
- The description promises Ice jutsu; those come from `specialtysystem_kekkei_genkai_hyouton` (not part of this module).

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times can this be stacked (1–10) | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| lastchange | Date of the last gender change (m/d/y) | (empty) |

## Hooks
- `circulum-items` – adds the benefit to the hidden cave list.
- `circulum-chosen` – increments `stack`.
- `biostat` – shows the rank line in the bio.
- `traininggrounds` – adds the Haku nav (Shinobi Legends training-grounds hook).
- `newday` – resets an unused `failed` pref.

## Database & files
None.

## Notes
- The exclusivity with Mokuton (`circulum_senju`) and the `maxstack` limit are only shown in the description text: the entry is always returned with `active => 1`, and this repo's circulum core does not read `exclusive_in_category`, so neither limit is enforced.
- Install sets `lastchange` only for the admin who installs the module; other players start empty, which counts as "long ago".
- Leftover `debug()` calls print on every hook for players with debug output enabled.
- The `traininggrounds` hook comes from Shinobi Legends' own training code, not core 1.1.x.
