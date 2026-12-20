# Tsunade's Field Trip

`classic-lotgd/tsunade.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-themed forest event with Tsunade and Sakura: gamble with Tsunade, help Sakura and test her elixir, or walk away. Outcomes range from gold and buffs to losing all gold or dying.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters.

## What it does
Forest event (weight 100). Three choices:
- **Approach Tsunade** – 50%: she either punches you (lose half your current HP) or waves you off (25% each). Otherwise she offers a dice game:
  - **Play** – 1 in 4 each: she wins and takes all your gold (or, if you have none, leaves you at 1 HP); she wins but you sneak off; you win `level × 50` gold; you win but she hits you for half your current HP.
  - **Decline** – nothing.
- **Help Sakura** – 1 in 4: she screams and you leave; 1 in 4: you eat a poisonous berry (poison buff, 1–5 × level damage per round for 10 rounds); 2 in 4: she offers a new elixir. **Test the Elixir** (1 in 10 each): –1–3 charm; –1 forest fight; poison buff; **death**; "Elixir Strength" (+1 attack for 10 rounds); +30 HP; high spirits; +300 gold; nothing (2 in 10).
- **Ignore Them** – 1 in 4 chance they notice you and you lose half your current HP.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 100.

## Database & files
None.

## Notes
- The death outcome just sets `alive=false` and HP 0 with a link to the news; it does not apply the normal forest death penalties or add a news entry.
- The +30 HP outcome can raise HP above maximum.
- Weight 100 makes this event fairly common compared with most forest specials.
