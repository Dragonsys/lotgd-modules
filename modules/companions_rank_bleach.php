<?php

/*
License note:

You *MUST* keep the entire author information (including -!- the links) intact if you base a module off this or modify this one
a "modified by ..." or "based on ...." is appropriate to indicate that

*/

function companions_rank_bleach_getmoduleinfo(){
	$info = array(
		"name"=>"Subordinates by rank",
		"version"=>"1.0",
		"author"=>"`2Oliver Brendel for <a href='http://legendofbleach.com'>http://legendofbleach.com</a>|<a href='http://shinobilegends.com'>http://shinobilegends.com</a>",
		"category"=>"Companions",
		"download"=>"",

	);
	return $info;
}

function companions_rank_bleach_install(){
	module_addhook("newday");
	return true;
}

function companions_rank_bleach_uninstall(){
	return true;
}

function companions_rank_bleach_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			$u=&$session['user'];
			require_once("lib/playerfunctions.php");
			$companions=array_keys(unserialize($u['companions']));
			$max=min(8,$u['dragonkills']/7);
			if ($max==0) break;
			output("`2Rank assignments:`n");
			$comps=new rankcompanions($u['level'],$u['dragonkills']+(($u['hitpoints']-$u['level']*10)/5),$companions,$max);
			if ($u['dragonkills']>=100) {
				$comps->get_warrior(10);
				$comps->get_warrior(10);
				$comps->get_healer(10);
				$comps->get_magic(10);							
			} elseif ($u['dragonkills']>=42) {
				//taicho
				$comps->get_warrior(8);
				$comps->get_warrior(8);
				$comps->get_healer(8);
				$comps->get_magic(8);			
			} elseif ($u['dragonkills']>=37) {
				//fukutaicho
				$comps->get_warrior(3);
				$comps->get_healer(5);
				$comps->get_magic(5);
			} elseif ($u['dragonkills']>=29) {
				//seated
				$comps->get_warrior(6);
				$comps->get_magic(7);			
			} elseif ($u['dragonkills']>=25) {
				//senior officer
				$comps->get_warrior(5);
				$comps->get_healer(7);				
			} elseif ($u['dragonkills']>=13) {
				//junior officer
				$comps->get_warrior(3);
				$comps->get_magic(5);				
			} elseif ($u['dragonkills']>=4) {
				//shinigami
				$comps->get_warrior(3);
				$comps->get_healer(5);				
			} elseif ($u['dragonkills']>=1) {
				//senior student
				$comps->get_warrior(1);
			} 
			break;
	}
	return $args;
}

class rankcompanions {
	
	private $base,$names,$dyingtext;
	
	private $counter,$max,$compscount;
	
	
	function __construct($level,$dks,$comps,$max) {
		$hp=round($level*10+e_rand(5,$dks/4));
		$base=array(
			"attack"=>round($level+($dks/3)),
			"defense"=>round($level+($dks/3)),
			"hitpoints"=>$hp,
			"maxhitpoints"=>$hp,
			"companionactive"=>1,
			"jointext"=>'`6To serve my superior...',
			"cannotdie"=>0,
			"cannotbehealed"=>0,
			"abilities"=>array(
				"fight"=>1,
				),
			"schema"=>"module-companions_rank_bleach"
		);
		$this->base=$base;	
		$names=array("Shinosuke","Aiko","Hiro","Askara","Jidan","Sousuke","Ryuudan","Neko","Zazaba","Ann");
		$names=array_diff($names,$comps);
		shuffle($names);
		$dyingtext=array("`\${companion}`): `4Argh, I am too wounded, I have to retreat...`0","`\${companion}`): `4I wilth retreat to ye 4th division for wound-treatment...`0","`\${companion}`): `4I...need...healing... cannot...go... on...`0");
		shuffle($dyingtext);
		$this->dyingtext=$dyingtext;
		$this->names=$names;
		$this->counter=1;
		$this->max=$max;
		$this->compscount=count($comps);
	}
	
	function get_warrior($buff) {
		if ($this->names=='' || $this->names==array()) {
			$this->names=array("Shinigami ".($this->counter++));
		}
		$newcompanion=$this->base;
		$newcompanion['name']=array_shift($this->names);
		$hpadd=$buff*e_rand(1,5);
		$newcompanion['hitpoints']+=$hpadd;
		$newcompanion['maxhitpoints']+=$hpadd;
		$newcompanion['dyingtext']=$this->dyingtext[array_rand($this->dyingtext)];
		$newcompanion['abilities']=array(
			"fight"=>1
			);
		if ($this->assign($newcompanion)) output("`k%s `4got assigned to you as fighter according to your status.`n",$newcompanion['name']);
	}

	function get_healer($buff) {
		if ($this->names=='' || $this->names==array()) {
			$this->names=array("Shinigami ".($this->counter++));
		}
		$newcompanion=$this->base;
		$newcompanion['name']=array_shift($this->names);
		$hpadd=$buff*e_rand(1,5);
		$newcompanion['hitpoints']+=$hpadd;
		$newcompanion['maxhitpoints']+=$hpadd;
		$newcompanion['dyingtext']=$this->dyingtext[array_rand($this->dyingtext)];
		$newcompanion['abilities']=array(
			"heal"=>$buff,
			);
		if ($this->assign($newcompanion))  output("`k%s `4got assigned to you as healer according to your status.`n",$newcompanion['name']);	
	}
	
	function get_magic($buff) {
		if ($this->names=='' || $this->names==array()) {
			$this->names=array("Shinigami ".($this->counter++));
		}
		$newcompanion=$this->base;
		$newcompanion['name']=array_shift($this->names);
		$hpadd=$buff*e_rand(1,5);
		$newcompanion['hitpoints']+=$hpadd;
		$newcompanion['maxhitpoints']+=$hpadd;
		$newcompanion['dyingtext']=$this->dyingtext[array_rand($this->dyingtext)];
		$newcompanion['magicmsg']="{companion} casts a powerful kidou and hits {badguy} for {damage} damage!";
		$newcompanion['magicfailmsg']="{companion} tries to cast a powerful kidou but misses!";
		$newcompanion['abilities']=array(
			"magic"=>$buff,
			);
		if ($this->assign($newcompanion)) output("`k%s `4got assigned to you as kidou-assistance according to your status.`n",$newcompanion['name']);
	}
	
	function assign($comp) {
		if ($this->compscount<$this->max) {
			apply_companion(sanitize($comp['name']),$comp,true);	
			$this->compscount++;
			return true;
		} else {
			output("`k%s `4would have been assigned to you according to your status, `\$but sadly you are at your command limit!`n",$comp['name']);
			return false;
		}			
	}
	
}

function companions_rank_bleach_run(){
	return true;
}

function companions_rank_bleach_display(){
	output("`c`b`i`4Welcome new shinobi`i`b`c`n`n");
	output("`vI'd like to take the opportunity to give you a first impression on what kind of game you have to expect here and what part you can fit in. It's a general 'warm welcome' as well as a short summary of what the game is about. Be also sure to read `\$the FAQ`v at the left hand sidebar once you enter your home village.`n`n");
	output("`tKonoha, the city where `lNaruto`t resides, is the main 'capital' this world features. There are more villages around it, for the Sound, Mist, Leaf (=inhabitants of Konohagakure) and Sand shinobi... also there are rumours about other places you can go. But this is not something you, being an `lAcademy Student`t should do. ");
	output("`nYour primary aim is... to defeat others in combat and to gain strength... which is here displayed as you rise in Level... but this is only a part of it. Even with Level 15 (which is the highest achievable), you are still an `lAcademy Student`t... and probably you want to become Genin, Chuunin and even more... like `lNaruto`t, who wants to be `\$Hokage`t one day. This is hard work, believe me, but not something you cannot achieve. Though you won't really rule a country there (imagine 1 village for every player that has achieved a certain rank...), you will have some unique stuff you can currently only dream of.");
	output("`n`nWell then, you should know three places... `2the forest`t, `gShizune's Weaponshop`t and `@Kurenai's Armor`t. You can only access them at your home city... so don't stroll around too much if you want to buy new equipment. You can buy your armor and  weapon there... you can only have one main weapon and one main armor at a time, as usually shinobi just wear one set. Also, don't forget to visit Sakura in order to get healed ... or you'll perish soon to `\$Shinigami`t... `4where you will stay until a new day has begun.`t");
	output("`n`nYou will get a `vstarting pack including 2 sets of Kunai (3 Kunai each set), 2 sets of Shuriken (2 Shuriken each), an apple (nourishment) and one explosive tag`t when you leave the academy (which is where the game starts). Note that `^you also start with %s gold pieces`t, which is the currency here, along with the most precious gems who are scarcely found.",getsetting('newplayerstartgold',0));
	output("`n`nYour primary goal, even when you choose to be a Sound shinobi, is to defeat Orochimaru once your have reached the level to do so. Once you have done so, you will receive the next rank (genins and above require more Orochimaru Kills to get a new rank, yet they will receive a differently coloured rank).`n`n");
	output("`gThis game is meant to be a `\$role-playing game`g, which means you should talk and interact with the other users (not necessarily only kill them in the fields) in order to build friendships (and make enemies) and to get into a clan one day. Alone and 'young' you will soon find out the world is harsh...");
	output("`n`nJust one reminder: Please honour the server rules, the game should be fun for all, not for a few at the expense of the others. Thank you.");
	output("`n`n`2Some more informations:`n");
	output("Turn per day: %s`n",getsetting('turns',10));
	output("Length of a game day: %s hours`n",24/getsetting('daysperday',6));
	output("Fights against other players (PvP) per day: %s`n",getsetting('pvpday',1));
	output("`\$Make sure you login at least after %s days again if you have not killed Oro once, or your account will expire`2 (email notification 24h in advance coming)!",getsetting('expirenewact',10));
	output("`n`n`l`iStaff of Shinobilegends`i");	
	return;
}


?>
