PAY ATTENTION TO THIS INFORMATION

If you don't, you'll end up with a mess. This module isn't recommended for someone
unfamiliar with PHP unless you run no other non-core modules at all.
That means... if you are not sure, don't run it!!!

You need to know the game well and you need to be familiar with which modules
keep their benefit after a DK or your tournament will be unfair and unbalanced.

- SaucyWench
GemDust.com
SaucyWench -at- gmail -dot- com

// Tourney module
// This tournament module allows all players to enter and play up to level 15 before
// the tourney starts, so that they can get a feel for the tourney's settings, shops
// and layout. The dragon cannot be found until the tourney begins. Stables and
// tattoos are blocked before the first dragon kill. The tournament begins as the
// dragon appears and all players progress from that first kill on an even keel.
// Players have a rejuvenate button once the tourney starts, which awards turns once
// the player runs out, and awards torments and favour if they are dead. This allows
// some "catching up".
// When the tourney is over all players are sent to the Shades as they log in so
// that they can see the Hall of Fame and check YOM.

// ADMINS WILL NEED TO ENSURE ANY THIRD-PARTY (NON-CORE) MODULES THAT AWARD ANYTHING
// KEPT AFTER DRAGON KILL ARE BLOCKNAVVED. 
// THIS INCLUDES ANYTHING THAT YOU CAN SPEND ON GEMS OR GOLD THAT THE PLAYER KEEPS
// AFTER DRAGON KILL.
// I HAVE BLOCKED THE TATTOO ARTIST AND THE MOUNTS. YOU WILL NEED TO ADD MODULES
// (DON'T EDIT THIS FILE IDEALLY) TO BLOCK ANYTHING ELSE THAT MAKES PLAYERS UNEQUAL
// AFTER THEIR FIRST DRAGON KILL.
// Lauri's feather (from the kitchen) is the only item not blocked at present, and
// is so small/unknown/inconsequential I have left it. Haberdasher is also not
// blocked, but it has no game benefit, I have left this also.

/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 12 June 2005 */
/* tourneylock module */

// v1.1 rejevenate not new day
// v1.2 reset seen master to 0
// v1.3 23 November 2004 admin-settable ending text (I don't think other 
// servers want to direct players to keep an eye on GemDust.com)