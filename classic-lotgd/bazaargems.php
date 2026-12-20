<?php

function bazaargems_getmoduleinfo(){
	$info = array(
		"name"=>"Bazaar Gems",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
		),
		"settings"=>array(
			"Bazaar Gems Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Can players put gems up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs"=>array(
			"Bazaar Gems User Preferences,title",
			"gems"=>"How many gems does this player have up for sale?|0",
			"goldcost"=>"How much gold does it cost to purchase a gem?|0",
		),
	);
	return $info;
}

function bazaargems_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaargems_uninstall(){
	return true;
}

function bazaargems_dohook($hookname,$args){

	global $session;
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 

			//check to make sure the player running the shop has some gems in the shop for the player to purchase.
			if (get_module_pref("gems","bazaargems",$args['id']) > 0) {

				//add the nav to this specific shelf, making sure to add the "bazaargems" onto the end because that is the name of this file.
				addnav("Gem Shelf",$args['nav']."bazaargems");

				//and output text so the player knows what this shelf sells.
				output("One of the shelves of this stand seems to be glittering with many different types and colors of `@gems`0. The sign says, 'Exotic gems for sale, only %s gold!'`n`n",get_module_pref("goldcost","bazaargems",$args['id']));

			}
		break;

		case "bazaar-create":
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabled") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaargems" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav("Gem Shelf",$args['navadd']."bazaargems");
			}

			//first, check to make sure the player has items to remove
			if (get_module_pref("gems","bazaargems") > 0) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav("Gem Shelf",$args['navremove']."bazaargems");
			}

			//also output how many gems the player has in the shop.
			output("You currently have ".get_module_pref("gems","bazaargems")." gems up for sale`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaargems_buy($id,$args) {
	global $session;

	if ($session['user']['gold'] < (get_module_pref("goldcost","bazaargems",$id)*$args)) {
		output("You do not have enough gold to exchange for those gems!");
	} else {
		//since the player has bought a gem, take it out of the shop, and add it to his/her inventory.
		set_module_pref("gems",get_module_pref("gems","bazaargems",$id)-$args,"bazaargems",$id);
		$session['user']['gems'] += $args;
	
		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= (get_module_pref("goldcost","bazaargems",$id)*$args);
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+(get_module_pref("goldcost","bazaargems",$id)*$args),"bazaar",$id);
	}
}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaargems_shop($id,$nav) {
	global $session;

	//add the nav for buying a gem. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Also note the 'get_module_pref("goldcost","bazaargems",$id)' This is getting the cost of the item to place into the nav. Please note that you need the "bazaargems" AND the $id, or it will not function correctly.
	addnav("Buy a Gem (".get_module_pref("goldcost","bazaargems",$id)." gold)",$nav."1");

	if (get_module_pref("gems","bazaargems",$id) >= 5) {
		addnav("Buy 5 Gems (".(get_module_pref("goldcost","bazaargems",$id)*5)." gold)",$nav."5");
	} if (get_module_pref("gems","bazaargems",$id) >= 10) {
		addnav("Buy 10 Gems (".(get_module_pref("goldcost","bazaargems",$id)*10)." gold)",$nav."10");
	} if (get_module_pref("gems","bazaargems",$id) >= 50) {
		addnav("Buy 50 Gems (".(get_module_pref("goldcost","bazaargems",$id)*50)." gold)",$nav."50");
	}

	//and output some text describing the shelf
	output("You look at the shelf of the stall named 'Gems'. There are many sparkling gems there, probably gathered from the many exotic parts of this land.`n`n");
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaargems_add($args,$gold,$num) {
	global $session;
	set_module_pref("gems",get_module_pref("gems","bazaargems")+$num,"bazaargems");
	$session['user']['gems'] -= $num;
	set_module_pref("goldcost",$gold,"bazaargems");
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaargems_addform() {
	global $session;
	output("Add a gem to your shop for how much?`n`n");

	//add a fake form, this is NEEDED if you do not have another form
	rawoutput("<input type='hidden' name='args' value='gem'>");

}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaargems_remove($args,$num) {
	global $session;
	set_module_pref("gems",get_module_pref("gems","bazaargems")-$num,"bazaargems");
	$session['user']['gems'] += $num;
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaargems_removeform() {
	global $session;
	output("Really remove a gem from your shop?`n`n");

	//add a fake form, this is NEEDED if you do not have another form
	rawoutput("<input type='hidden' name='args' value='gem'>");

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaargems_checkadd($q,$args) {
	global $session;
	if ($q > $session['user']['gems']) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaargems_checkremove($q,$args) {
	global $session;
	if ($q > get_module_pref("gems","bazaargems")) {
		return false;
	}
	return true;
}
?>