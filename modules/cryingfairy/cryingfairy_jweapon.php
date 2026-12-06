<?php
	page_header("Weapons Store");
	output("`n`c`b`&General Weapons Store`b`c`7");
	output("You tell the store owner that you're looking for a `!Magic Jewel`7.  It's sound rather outrageous to ask for it, but you don't have any other ideas on how to find it.");
	output("`n`nIt's almost as if the store owner was waiting for you because he replies `!'Well, you know the price, don't you?'");
	output("`n`n`7You try to sound like you know what he's talking about by saying that you wanted to negotiate the price.");
	output("`n`n`!'No.  That's not how this works.  I need a weapon from you with an attack of at least `^16`!.  Don't worry, I'll give you a free stick as a replacement.  Until I receive a qualifying weapon, you don't get the Jewel.'`n`n");
	if ($session['user']['weapondmg']>=16){
		output("`7Having a weapon with an attack of `^%s`7, you realize that you can complete your task right now.`n`nAre you ready to do it?",$session['user']['weapondmg']);
		addnav("Exchange Your Weapon","runmodule.php?module=cryingfairy&op=bweapon");
	}else output("`7Since you don't have a weapon with an attack of `^16`7 or higher, you excuse yourself and go to find one.");
	addnav("Return to the Storefront","weapons.php");
?>
