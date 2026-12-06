<?php

function bazaardeathpower_getmoduleinfo(){
	$info = array(
		"name"=>"Bazaar Deathpower",
		"version"=>"0.9.3",
		"author"=>"Magpie based STRONGLY on Derek's Bazaar Gem Module.",
		"category"=>"Bazaar",
	     "requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
		    
		),
		"settings"=>array(
			"Bazaar deathpower Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Can players put deathpower up for sale at the Bazaar? (players can still buy what is remaining or have it removed),bool|1",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs"=>array(
			"Bazaar deathpower User Preferences,title",
			"deathpower"=>"How much favor does this player have up for sale?|0",
			"goldcost"=>"How much gold does it cost to purchase favor?|0",
		),
	);
	return $info;
}

function bazaardeathpower_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaardeathpower_uninstall(){
	return true;
}

function bazaardeathpower_dohook($hookname,$args){

	global $session;
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 

			//check to make sure the player running the shop has some deathpower in the shop for the player to purchase.
			if (get_module_pref("deathpower","bazaardeathpower",$args['id']) > 0) {

				//add the nav to this specific shelf, making sure to add the "bazaardeathpower" onto the end because that is the name of this file.
				addnav("Favor Shelf",$args['nav']."bazaardeathpower");

				//and output text so the player knows what this shelf sells.
				output("One of the shelves of this stand seems to glow with the power of death. The sign says, 'Exotic Favor for sale, only %s gold!'`n`n",get_module_pref("goldcost","bazaardeathpower",$args['id']));

			}
		break;

		case "bazaar-create":
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabled") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaardeathpower" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav("Favor Shelf",$args['navadd']."bazaardeathpower");
			}

			//first, check to make sure the player has items to remove
			if (get_module_pref("deathpower","bazaardeathpower") > 0) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav("Favor Shelf",$args['navremove']."bazaardeathpower");
			}

			//also output how many deathpower the player has in the shop.
			output("You currently have ".get_module_pref("deathpower","bazaardeathpower")." favor up for sale`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaardeathpower_buy($id,$args) {
	global $session;

	if ($session['user']['gold'] < (get_module_pref("goldcost","bazaardeathpower",$id)*$args)) {
		output("You do not have enough gold to exchange for those gems!");
	} else {
		//since the player has bought a deathpower, take it out of the shop, and add it to his/her inventory.
		set_module_pref("deathpower",get_module_pref("deathpower","bazaardeathpower",$id)-$args,"bazaardeathpower",$id);
		$session['user']['deathpower'] += $args;
	
		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= (get_module_pref("goldcost","bazaardeathpower",$id)*$args);
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+(get_module_pref("goldcost","bazaardeathpower",$id)*$args),"bazaar",$id);
	}
}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaardeathpower_shop($id,$nav) {
	global $session;

	//add the nav for buying a deathpower. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Also note the 'get_module_pref("goldcost","bazaardeathpower",$id)' This is getting the cost of the item to place into the nav. Please note that you need the "bazaardeathpower" AND the $id, or it will not function correctly.
	addnav("Buy 1 Favor (".get_module_pref("goldcost","bazaardeathpower",$id)." gold)",$nav."1");

	if (get_module_pref("deathpower","bazaardeathpower",$id) >= 5) {
		addnav("Buy 5 Favor (".(get_module_pref("goldcost","bazaardeathpower",$id)*5)." gold)",$nav."5");
	} if (get_module_pref("deathpower","bazaardeathpower",$id) >= 10) {
		addnav("Buy 10 Favor (".(get_module_pref("goldcost","bazaardeathpower",$id)*10)." gold)",$nav."10");
	} if (get_module_pref("deathpower","bazaardeathpower",$id) >= 50) {
		addnav("Buy 50 Favor (".(get_module_pref("goldcost","bazaardeathpower",$id)*50)." gold)",$nav."50");
	}

	//and output some text describing the shelf
	output("You look at the shelf of the stall named 'Favor'. There are many souls stuck within jars whose favor is to be harvested.`n`n");
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaardeathpower_add($args,$gold,$num) {
	global $session;
	set_module_pref("deathpower",get_module_pref("deathpower","bazaardeathpower")+$num,"bazaardeathpower");
	$session['user']['deathpower'] -= $num;
	set_module_pref("goldcost",$gold,"bazaardeathpower");
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaardeathpower_addform() {
	global $session;
	output("Add favor to your shop for how much?`n`n");

	//add a fake form, this is NEEDED if you do not have another form
	rawoutput("<input type='hidden' name='args' value='deathpower'>");

}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaardeathpower_remove($args,$num) {
	global $session;
	set_module_pref("deathpower",get_module_pref("deathpower","bazaardeathpower")-$num,"bazaardeathpower");
	$session['user']['deathpower'] += $num;
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaardeathpower_removeform() {
	global $session;
	output("Really remove favor from your shop?`n`n");

	//add a fake form, this is NEEDED if you do not have another form
	rawoutput("<input type='hidden' name='args' value='deathpower'>");

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaardeathpower_checkadd($q,$args) {
	global $session;
	if ($q > $session['user']['deathpower']) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaardeathpower_checkremove($q,$args) {
	global $session;
	if ($q > get_module_pref("deathpower","bazaardeathpower")) {
		return false;
	}
	return true;
}
?>