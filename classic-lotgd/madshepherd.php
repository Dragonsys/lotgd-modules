<?php

function madshepherd_getmoduleinfo(){
	$info = array(
		'name'       => 'Mad Shepherd',
		'author'     => 'Nevhiliel aka Harthas',
		'version'    => '1.1',
		'category'   => 'Forest Specials',
		'download'   => 'http://harthas.aufserver1.hieriminternet.de/lotgddownloads/madshepherd/madshepherd.zip',
		'vertextloc' => 'http://harthas.aufserver1.hieriminternet.de/lotgddownloads/madshepherd/',
		'settings'   => array(
			'Mad Shepherd,title',
			'goldmin' => 'The minimum amount of gold to gain at victory,int|5000',
			'goldmax' => 'The maximum amount of gold to gain at victory,int|15000',
			'gemsmin' => 'The minimum amount of gems to gain at victory,int|2',
			'gemsmax' => 'The maximum amount of gems to gain at victory,int|5',
			),			
	);
	return $info;
}

function madshepherd_install(){
	module_addeventhook( 'forest' , 'return 60;' );
	return true;
}

function madshepherd_uninstall(){
	return true;
}

function madshepherd_runevent( $type , $link ){
	global $session;

	$session['user']['specialinc'] = 'module:madshepherd';

	$op = httpget( 'op' );
	$battle = false;

	$chest_array              = array();
	$chest_array[0]['name']   = translate_inline( 'A Shepherd\'s Cloak' ); 
	$chest_array[0]['value']  = 13000; 
	$chest_array[0]['effect'] = 17; 	
	$chest_array[1]['name']   = translate_inline( 'A Shepherd\'s Hook' ); ;
	$chest_array[1]['value']  = 13000; 
	$chest_array[1]['effect'] = 17; 

	switch ( $op ){
		case '':
		case 'search':
			$text = '`2While taking a walk in the forest you suddenly hear some strange noise. '
			       .'You turn around to look for the noise\'s reason and... right behind you there stands a little sheep.`n'
				   .'What are you going to do?';
			output( $text );
			
			addnav( 'What\'s up' );
			addnav( 'Take a look' , $link.'op=takealook' );
			addnav( 'Leave this place' , $link.'op=leaveit' );
		break;
		
		case 'leaveit':
			$text = '`2"`@Better leave this place`2" you think and turn around. This may be a trap after all...';
			output( $text );
		
			$session['user']['specialinc'] = '';
		break;
		
		case 'takealook':
			$text = '`2"`@Maybe it\'s lost...`2" you think. But just after you made some steps in the sheep\'s direction, '
			       .'you suddenly hear a really very loud scream. `n"`@You thief! Now I\'ve got you! HA!`2"`n'
				   .'Right in front of you stands an old shepherd, swinging his wooden hook. There seems no possibility to avoid confrontation.';
			output( $text );
			
			addnav( 'Into Battle' , $link.'op=initializebadguy' );
		break;
		
		case 'initializebadguy':
			$badguyname    = translate_inline( '`@Mad Shepherd`0' );
			$badguyweapon  = translate_inline( '`@Wooden Hook`0' );
			$badguylevel   = 13;
			$badguyhealth  = round( $session['user']['maxhitpoints'] * 1.5 , 0 );
			$badguyattack  = round( $session['user']['attack'] * 1.1 , 0 );
			$badguydefense = round( $session['user']['defense'] * 0.9 , 0 );
		
			$badguy = array(
				'creaturename'    => $badguyname,
				'creatureweapon'  => $badguyweapon,
				'creaturelevel'   => $badguylevel,
				'creaturehealth'  => $badguyhealth,
				'creatureattack'  => $badguyattack,
				'creaturedefense' => $badguydefense,
				'diddamage'=>0,
				'type'=>'madshepherd'
			);

			$session['user']['badguy'] = serialize( $badguy );
			
			$op = 'fight';
			httpset( 'op' , $op );
		break;
		
		case 'takegold':
			$goldmin = get_module_setting( 'goldmin' );
			$goldmax = get_module_setting( 'goldmax' );
			$gainedgold = e_rand( $goldmin , $goldmax );
			
			$text = '`2You decide to take the gold filled bag. After opening the little thing you count the tiny coins.`n'
			       .'There are exactly %s coins in the bag. What luck!';
			output( $text , $gainedgold );
			
			$session['user']['gold'] += $gainedgold;
			$session['user']['specialinc'] = '';
			
			debuglog( 'got '.$gainedgold.' for beating the mad shepherd.' );
		break;
		
		case 'takegems':
			$gemsmin = get_module_setting( 'gemsmin' );
			$gemsmax = get_module_setting( 'gemsmax' );
			$gainedgems = e_rand( $gemsmin , $gemsmax );
			
			$text = '`2You decide to take the gems.`n'
			       .'You took exactly %s gems. What luck!';
			output( $text , $gainedgems );
			
			$session['user']['gems'] += $gainedgems;
			$session['user']['specialinc'] = '';
			
			debuglog( 'got '.$gainedgems.' for beating the mad shepherd.' );
		break;
		
		case 'openchest':
			$thingy = e_rand( 0 , 1 );
			
			$text = '`2You open the chest and recognice "`@%s". It\'s power should be around %s points.`n'
			       .'What will you do with it?';
			output( $text , $chest_array[$thingy]['name'] , $chest_array[$thingy]['effect']);
			
			addnav( 'Take it' , $link.'?op=takethingy&thingy='.$thingy );
			addnav( 'Leave it' , '' );
		break;
		
		case 'takethingy':
			$thingy = httpget( 'thingy' );
			
			if ( $thingy ) {
				$session['user']['attack']     -= $session['user']['weapondmg'];
				$session['user']['weapon']      = $chest_array[$thingy]['name'];
				$session['user']['weaponvalue'] = $chest_array[$thingy]['value'];
				$session['user']['weapondmg']   = $chest_array[$thingy]['effect'];
				$session['user']['attack']     += $session['user']['weapondmg'];
			}
			else {
				$session['user']['defense']   -= $session['user']['armordef'];
				$session['user']['armor']      = $chest_array[$thingy]['name'];
				$session['user']['armorvalue'] = $chest_array[$thingy]['value'];
				$session['user']['armordef']   = $chest_array[$thingy]['effect'];
				$session['user']['defense']   += $session['user']['armordef'];
			}
			
			$text = '`2You decide to take it with you. You\'re almost sure that it will be helpful one day.`n'
			       .'Monsters of the world, fear me and my `@%s`2!!!';
			output( $text , $chest_array[$thingy]['name'] );
			
			debuglog( 'got "'.$chest_array[$thingy]['name'].'" for beating the mad shepherd.' );
			
			$session['user']['specialinc'] = '';
		break;
	}

	if ( $op == 'fight' ){
		$battle = true;
	}

	if ( $battle ) {
		include( 'battle.php' );
			
		if ( $victory ) {
			$expgained = round($session['user']['experience'] * 0.10, 0);
			if ($expgained < 50){
				$expgained = 50;
			}
			$session['user']['experience'] += $expgained;

			$badguy = array();
			$session['user']['badguy'] = '';
			
			$text = '`n`n`n`2With a last and heavy blow of your %s the shepherd finally falls onto the ground.`n'
			       .'You have gained `7%s `2experience from this fight!`n`n'
				   .'But then you notice a couple of strange things in the bushes where the shepherd was coming from. `n'
				   .'Some `9gems`2, a bag filled with `^gold`2 coins and a strange chest. But because of the shepherds approaching dog you have to hurry and choose quickly.';
			output( $text , $session['user']['weapon'] , $expgained );
			
			addnav( 'What to take' );
			addnav( 'Take the gold' , $link.'op=takegold' );
			addnav( 'Take the gems' , $link.'op=takegems' );
			addnav( 'Open the chest' , $link.'op=openchest' );			
			
			$newstext = '`@%s`2 fought a mad shepherd... and won. What a fight!';
			addnews( $newstext , $session['user']['name'] );
		}
		elseif( $defeat ){
			$text = '`2With a last strike of his wooden hook the shepherd hits you right on the head and you fall down.`n'
				   .'You are dead!`n`n'
				   .'You lose 15% of your experience, and all of your gold on hand!`n'
				   .'You may continue playing again tomorrow.';

			output( $text );
			
			$newstext = '`@%s`2 fought a mad shepherd... and lost. Ouch... That hurts!';
			addnews( $newstext , $session['user']['name'] );
			
			addnav( 'Daily News' , 'news.php' );
			
			debuglog( 'was slain by the mad shepherd and lost '.$session['user']['gold'].' gold.' );

			$badguy = array();
			$session['user']['badguy'] = '';
			$session['user']['specialinc'] = '';
			
			$session['user']['gold'] = 0;
			$session['user']['experience'] *= 0.85;
			$session['user']['alive'] = false;
		}
		else{
			require_once( 'lib/fightnav.php' );
			fightnav( true , false );
		}
	}
}
?>
