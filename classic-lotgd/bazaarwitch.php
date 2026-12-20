<?php

function bazaarwitch_getmoduleinfo(){
	$info = array(
		"name"=>"Bazaar Witch Garden",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
			"witchgarden"=>"1.1|By Kalazaar",
		),
		"settings"=>array(
			"Bazaar Witch Garden Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Can players put ingredients up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs"=>array(
			"Bazaar Witch Garden User Preferences,title",
			"monkhood"=>"How much monkhood does this player have up for sale?|0",
			"monkhoodcost"=>"How much gold does it cost to purchase some monkhood?|0",
			"venom"=>"How much basilisk venom does this player have up for sale?|0",
			"venomcost"=>"How much gold does it cost to purchase some venom?|0",
			"hemlock"=>"How much hemlock does this player have up for sale?|0",
			"hemlockcost"=>"How much gold does it cost to purchase some hemlock?|0",
			"mandrake"=>"How much mandrake does this player have up for sale?|0",
			"mandrakecost"=>"How much gold does it cost to purchase some mandrakes?|0",
			"scale"=>"How much obsidian dragon scale does this player have up for sale?|0",
			"scalecost"=>"How much gold does it cost to purchase some scales?|0",
		),
	);
	return $info;
}

function bazaarwitch_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaarwitch_uninstall(){
	return true;
}

function bazaarwitch_dohook($hookname,$args){

	global $session;
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 

			//check to make sure the player running the shop has some ingredients in the shop for the player to purchase.
			if (get_module_pref("monkhood","bazaarwitch",$args['id']) > 0 || get_module_pref("venom","bazaarwitch",$args['id']) > 0 || get_module_pref("hemlock","bazaarwitch",$args['id']) > 0 || get_module_pref("mandrake","bazaarwitch",$args['id']) > 0 || get_module_pref("scale","bazaarwitch",$args['id']) > 0) {

				//add the nav to this specific shelf, making sure to add the "bazaarwitch" onto the end because that is the name of this file.
				addnav("Ingredients Shelf",$args['nav']."bazaarwitch");

				//and output text so the player knows what this shelf sells.
				output("One of the shelves of this stand seems to be stocked with many different types and colors of potion `!Ingredients`0. The sign says, 'Many herbs and ingredients from across the land!'`n`n");

			}
		break;

		case "bazaar-create":
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabled") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaarwitch" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav("Ingredient Shelf",$args['navadd']."bazaarwitch");
			}

			//first, check to make sure the player has items to remove

			if (get_module_pref("monkhood","bazaarwitch") > 0 || get_module_pref("venom","bazaarwitch") > 0 || get_module_pref("hemlock","bazaarwitch") > 0 || get_module_pref("mandrake","bazaarwitch") > 0 || get_module_pref("scale","bazaarwitch") > 0) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav("Ingredient Shelf",$args['navremove']."bazaarwitch");
			}

			//also output how many ingredients the player has in the shop.
			output("You currently have ".get_module_pref("monkhood","bazaarwitch")." monkhood, ".get_module_pref("venom","bazaarwitch")." venom, ".get_module_pref("hemlock","bazaarwitch")." hemlock, ".get_module_pref("mandrake","bazaarwitch")." mandrakes, and ".get_module_pref("scale","bazaarwitch")." scales up for sale.`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaarwitch_buy($id,$args) {
	global $session;

	if ($session['user']['gold'] < get_module_pref($args."cost","bazaarwitch",$id)) {
		output("You do not have enough money to purchase that ingredient!");
	} else {
		//since the player has bought an item, take it out of the shop, and add it to his/her inventory.
		set_module_pref($args,get_module_pref($args,"bazaarwitch",$id)-1,"bazaarwitch",$id);
		set_module_pref($args,get_module_pref($args,"witchgarden")+1,"witchgarden");
	
		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= get_module_pref($args."cost","bazaarwitch",$id);
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+get_module_pref($args."cost","bazaarwitch",$id),"bazaar",$id);
	}
}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaarwitch_shop($id,$nav) {
	global $session;

	//add the nav for buying an ingredient. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Also note the 'get_module_pref("itemcost","bazaarwitch",$id)' This is getting the cost of the item to place into the nav. Please note that you need the "bazaarwitch" AND the $id, or it will not function correctly.

	if (get_module_pref("monkhood","bazaarwitch",$id) >= 1) {
		addnav("Buy Monkhood (".get_module_pref("monkhoodcost","bazaarwitch",$id)." gold)",$nav."monkhood");
	} if (get_module_pref("venom","bazaarwitch",$id) >= 1) {
		addnav("Buy Basilisk Venom (".get_module_pref("venomcost","bazaarwitch",$id)." gold)",$nav."venom");
	} if (get_module_pref("hemlock","bazaarwitch",$id) >= 1) {
		addnav("Buy Hemlock (".get_module_pref("hemlockcost","bazaarwitch",$id)." gold)",$nav."hemlock");
	} if (get_module_pref("mandrake","bazaarwitch",$id) >= 1) {
		addnav("Buy Mandrake (".get_module_pref("mandrakecost","bazaarwitch",$id)." gold)",$nav."mandrake");
	} if (get_module_pref("scale","bazaarwitch",$id) >= 1) {
		addnav("Buy Obsidian Dragon Scale (".get_module_pref("scalecost","bazaarwitch",$id)." gold)",$nav."scale");
	}

	//and output some text describing the shelf
	output("You look at the shelf of the stall named 'Ingredients'. There are many herbs, vials, and other ingredients obviously gathered from far and wide.`n`n");
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaarwitch_add($args,$gold,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaarwitch")+$num,"bazaarwitch");
	set_module_pref($args,get_module_pref($args,"witchgarden")-$num,"witchgarden");
	set_module_pref($args."cost",$gold,"bazaarwitch");
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaarwitch_addform() {
	global $session;
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to add
	rawoutput("<input type='radio' name='args' value='monkhood' checked> Monkhood<br>");
	rawoutput("<input type='radio' name='args' value='venom'> Basilisk Venom<br>");
	rawoutput("<input type='radio' name='args' value='hemlock'> Hemlock<br>");
	rawoutput("<input type='radio' name='args' value='mandrake'> Mandrake<br>");
	rawoutput("<input type='radio' name='args' value='scale'> Obsidian Dragon Scale<br>");

}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaarwitch_remove($args,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaarwitch")-$num,"bazaarwitch");
	set_module_pref($args,get_module_pref($args,"witchgarden")+$num,"witchgarden");
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaarwitch_removeform() {
	global $session;
	output("Which ingredient would you like to add?`n`n");

	//add a form named "args", for the player to choose which ingredient to remove
	//also check to make sure the player has them in the shop before removing them.
	//also, I am storing them in a temporary variable, then replacing the first occurrence of ">" with "checked>" to make sure that the first one there is always checked.
	$out = "";
	if (get_module_pref("monkhood","bazaarwitch") >= 1) {
		$out .= "<input type='radio' name='args' value='monkhood'> Monkhood<br>\n";
	} if (get_module_pref("venom","bazaarwitch") >= 1) {
		$out .= "<input type='radio' name='args' value='venom'> Basilisk Venom<br>\n";
	} if (get_module_pref("hemlock","bazaarwitch") >= 1) {
		$out .= "<input type='radio' name='args' value='hemlock'> Hemlock<br>\n";
	} if (get_module_pref("mandrake","bazaarwitch") >= 1) {
		$out .= "<input type='radio' name='args' value='mandrake'> Mandrake<br>\n";
	} if (get_module_pref("scale","bazaarwitch") >= 1) {
		$out .= "<input type='radio' name='args' value='scale'> Obsidian Dragon Scale<br>\n";
	}

	rawoutput(preg_replace ("/>/","checked>",$out,1));

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaarwitch_checkadd($q,$args) {
	global $session;
	if ($q > get_module_pref($args,"witchgarden")) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaarwitch_checkremove($q,$args) {
	global $session;
	if ($q > get_module_pref($args,"bazaarwitch")) {
		return false;
	}
	return true;
}
?>