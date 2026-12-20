<?php

function guido_getmoduleinfo(){
	$info = array(
		"name"=>"Guido the Goblin",
		"author"=>"Chris Vorndran",
		"version"=>"1.02",
		"category"=>"General",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1385",
	);
	return $info;
}

function guido_install(){
	module_addhook("header-dragon");
	return true;
}

function guido_uninstall(){
	return true;
}

function guido_dohook($hookname,$args){
	global $session;
	
	switch ($hookname){
		case "header-dragon":
			$hook = modulehook("guido_block",array('break'=>0));
			if ($hook['break']) break;
			if ($session['user']['goldinbank'] < 0 && httpget('op') == ""){
				redirect("runmodule.php?module=guido&op=payup");
			}
			break;
		}
	return $args;
}

function guido_run(){
	global $session;
	$op = httpget('op');
	page_header("Guido the Goblin");
	
	switch ($op){
		case "payup":
			output("`3Ye find yourself inside a dark room, with a single light softly strobing overhead.");
			output("From the shadows, a stout goblin strides, wearing a dragon scale jacket with an emblem upon the sleeve.");
			output("Upon further inspection, you see it reads, \"`^DoF Collections Agency.`3\"`n`n");
			output("\"`6So, it would appear that yeh have some sort of debt that needs collectin'.");
			output("The banker over at them thar financial institution sent me over to collect the debt of `^%s gold`6 before you head off to meet yon merry doom.`3\"",abs($session['user']['goldinbank']));
			output("The goblin pulls out a small billy club, \"`6Meh name is Guido, and I can be one 'ell of a nuisance to ye're kneecaps.`3\"`n`n");
			if ($session['user']['gold'] > abs($session['user']['goldinbank'])){
				output("`3Guido notices a small coin purse at your hip.");
				output("Having the inate ability to smell gold, he can tell you have enough to pay the bank back.");
				output("\"`6I tell yeh wot, you 'and over that gold and I let you off.`3\"");
				addnav("Pay off Debts","runmodule.php?module=guido&op=wereoff");
			}else{
				output("`3Seeing as how you have no gold on you, you try hard to explain your situation to Guido.");
				output("\"`6I don't care 'ow many kids you got, I need that money.");
				output("I will bar you from fighting the `@Dragon `6until I get me money.`3\"");
			}
			villagenav();
			break;
		case "wereoff":
			output("`3Guido smiles a wicked smile and takes the money from your hand, then makes a quick note in a ledger.");
			output("\"`6Well, now that that is all settled, I have more debts to be collectin' from many others \"mighty\" warriors.");
			output("May our paths never cross again.`3\"`n`n");
			output("Guido disappears in a puff of smoke and once it has cleared, you see yourself outside of the `@Green Dragon`3's lair.");
			$session['user']['gold'] -= abs($session['user']['goldinbank']);
			$session['user']['goldinbank'] = 0;
			addnav("Fight the Dragon!","dragon.php");
			break;
	}
	page_footer();
}

?>