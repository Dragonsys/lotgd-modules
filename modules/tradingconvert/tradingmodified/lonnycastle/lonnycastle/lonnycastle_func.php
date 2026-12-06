<?php
function lonnycastle_find(){
	global $session;
	if (is_module_active('trading')) $a = 1;
	else $a=13;
	$find = e_rand($a,35);
	if (is_module_active('alignment')) increment_module_pref('alignment',-1,'alignment');
	if ($find <=12){
		$prefarray=array("","fox","fish","worms","bat","newt","dog","frog","wort","heads","wool","cloth","leather");
		$textarray=array("","Fox Pelt","Fish Eye","Worm","Bat Wing","Eye of Newt","Puppy Dog Tail","Frog Leg","Conatinare of Wort","Shrunken Head","Bundle of Wool","Bundle of Cloth","Bundle of Leather");
		$text=$textarray[$find];
		$pref=$prefarray[$find];
		output("a discarded %s.`n",$text);
		$allprefs=unserialize(get_module_pref('allprefs','trading'));
		$room1 = get_module_setting("room1","trading");
		$room2 = get_module_setting("room2","trading");
		$inventory1=$allprefs['fox']+$allprefs['fish']+$allprefs['worms']+$allprefs['bat']+$allprefs['newt']+$allprefs['dog']+$allprefs['frog']+$allprefs['wort']+$allprefs['heads'];
		$inventory2=$allprefs['wool']+$allprefs['cloth']+$allprefs['leather'];
		$space1=($room1 - $inventory1);
		$space2=($room2 - $inventory2);
		if (($find<10 && $space1>0) || ($find>9 && $space2>0)){
			$allprefs[$pref]=$allprefs[$pref]+1;
			set_module_pref('allprefs',serialize($allprefs),'trading');
		}else{
			output("However You do not have enough room to carry this item.");
		}
	}elseif ($find == 13){
		$gold =e_rand(1,100);
		$session['user']['gold']+=$gold;
		output("%s gold.`n",$find);
	}elseif ($find == 14){
		$session['user']['gems']+=1;
		output("a gem!`n");
	}elseif ($find == 15) output("a smelly gym sock.`n");
	elseif ($find == 16) output("a petrified piece of pony dung.`n");
	elseif ($find == 17) output("a dead bug.`n");
	elseif ($find == 18) output("moldy bread crust.`n");
	elseif ($find == 19) output("rotten potato.`n");
	elseif ($find == 20) output("dirty underwear.`n");
	elseif ($find == 21) output("a lump of coal.`n");
	elseif ($find == 22) output("a dead orc.`n");
	elseif ($find == 23) output("a piece of doggy poo.`n");
	elseif ($find == 24) output("a mask for your ugly face.`n");
	elseif ($find == 25) output("a broken mirror.  At least it's broken now that you looked in it.`n");
	elseif ($find == 26) output("greasy grimy gopher guts.`n");
	elseif ($find == 27) output("deodorant. (could this be a sign from above?)`n");
	elseif ($find == 28) output("a big hairy spider.`n");
	elseif ($find == 29) output("a rotten egg.`n");
	elseif ($find == 30) output("an old bone.`n");
	elseif ($find == 31) output("a dead rat.`n");
	elseif ($find == 32){
		output("a big fat rat.`n");
		output("`4He bites you! Loose half your hitpoints!");
		$session['user']['hitpoints']*=0.5;
	}elseif ($find == 33) output("a big fat rat.`n");
	elseif ($find == 34){
		output("a big hairy spider.`n");
		output("`4It bites you! Loose half your hitpoints!");
		$session['user']['hitpoints']*=0.5;
	}elseif ($find == 35){
		if (is_module_active('usechow')) {
			require_once "usechow.php";
			usechow_runevent();
		}else{
			output("nothing. `n");
		}
	}
}
?>