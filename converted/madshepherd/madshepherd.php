<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function madshepherd_getmoduleinfo(){
	$info = array(
		'name'       => 'Mad Shepherd',
		'author'     => 'Nevhiliel aka Harthas<br>Converted by Eric Baugh',
		'version'    => '2.0.2',
		'category'   => 'Forest Specials',
		'download'   => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madshepherd/madshepherd.zip',
		'vertextloc' => 'http://harthas.aufserver1.hieriminternet.de/lotgddownloads/madshepherd/',
		'settings'   => array(
			'Mad Shepherd,title',
			'goldmin' => 'The minimum amount of gold to gain at victory,int|5000',
			'goldmax' => 'The maximum amount of gold to gain at victory,int|15000',
			'gemsmin' => 'The minimum amount of gems to gain at victory,int|2',
			'gemsmax' => 'The maximum amount of gems to gain at victory,int|5',
			),
		'prefs'      => array(
			'Mad Shepherd - User Preferences,title',
			// The forest encounter id of the shepherd fight this player was handed (empty when none).
			'encounter' => 'Shepherd fight in progress (forest encounter id),viewonly',
			),
	);
	return $info;
}

function madshepherd_install(){
	module_addeventhook( 'forest' , 'return 60;' );
	// The fight runs on the forest's own combat route; these hooks add the shepherd's own outcome.
	module_addhook( 'battle-victory' );
	module_addhook( 'battle-defeat' );
	module_addhook( 'alter-gemchance' );
	module_addhook( 'newday' );
	module_addhook( 'creatureportrait' );
	return true;
}

function madshepherd_uninstall(){
	return true;
}

/**
 * Hands the shepherd to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function madshepherd_startfight(): bool {
	global $session;
	require_once( 'lib/forest_combat.php' );
	// The event ends here: the forest's combat route refuses to run while an event is pending.
	$session['user']['specialinc'] = '';
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state( true );
	} catch ( DomainException $e ) {
		return false;
	}
	$badguyhealth = max( 1 , (int)round( $session['user']['maxhitpoints'] * 1.5 , 0 ) );
	$encounter = bin2hex( random_bytes( 16 ) );
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		'creatureid'        => 2147483647,
		'creaturename'      => translate_inline( '`@Mad Shepherd`0' ),
		'creatureweapon'    => translate_inline( '`@Wooden Hook`0' ),
		'creaturelevel'     => 13,
		'creaturehealth'    => $badguyhealth,
		'creaturemaxhealth' => $badguyhealth,
		'creatureattack'    => (int)round( $session['user']['attack'] * 1.1 , 0 ),
		'creaturedefense'   => (int)round( $session['user']['defense'] * 0.9 , 0 ),
		// The original paid no gold for the fight itself and its experience (10% of the player's, at least 50)
		// regardless of the shepherd's level 13: both are paid by the battle-victory hook, so the forest pays 0.
		'creaturegold'      => 0,
		'creatureexp'       => 0,
		'creaturewin'       => translate_inline( '`2With a last strike of his wooden hook the shepherd hits you right on the head and you fall down.`0' ),
		'playerstarthp'     => (int)$session['user']['hitpoints'],
		'diddamage'         => 0,
	);
	$session['user']['badguy'] = createstring( array(
		'enemies' => array( $badguy ),
		'options' => array(
			'type'         => 'forest',
			'encounter'    => $encounter,
			// The original gave no extra turn for a flawless win.
			'denyflawless' => 'This was not a fight you went looking for, so it earns no extra turn.',
		),
	) );
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch ( DomainException $e ) {
		$session['user']['badguy'] = '';
		return false;
	}
	set_module_pref( 'encounter' , $encounter , 'madshepherd' );
	return true;
}

/** Whether the battle that just ended is the shepherd fight this module handed to the forest. */
function madshepherd_isours( array $args ): bool {
	global $options;
	$encounter = (string)get_module_pref( 'encounter' , 'madshepherd' );
	return ( $args['type'] ?? '' ) === 'forest' && $encounter !== '' &&
		is_array( $options ) && ( $options['encounter'] ?? '' ) === $encounter;
}

/** Remembers, for this request only, that the shepherd was beaten (the gem roll follows the victory hook). */
function madshepherd_won( ?bool $set = null ): bool {
	static $won = false;
	if ( $set !== null ) $won = $set;
	return $won;
}

function madshepherd_dohook( $hookname , $args ){
	global $session;
	switch ( $hookname ){
		case 'battle-victory':
			if ( !madshepherd_isours( $args ) ) break;
			clear_module_pref( 'encounter' , 'madshepherd' );
			madshepherd_won( true );

			$expgained = (int)round( $session['user']['experience'] * 0.10 , 0 );
			if ( $expgained < 50 ){
				$expgained = 50;
			}
			$session['user']['experience'] += $expgained;

			$text = '`n`n`n`2With a last and heavy blow of your %s the shepherd finally falls onto the ground.`n'
			       .'You have gained `7%s `2experience from this fight!`n`n'
				   .'But then you notice a couple of strange things in the bushes where the shepherd was coming from. `n'
				   .'Some `!gems`2, a bag filled with `^gold`2 coins and a strange chest. But because of the shepherds approaching dog you have to hurry and choose quickly.`n`n';
			output( $text , $session['user']['weapon'] , $expgained );

			// The event goes on after the fight: the forest adds no navs of its own while an event is pending, and the
			// next GET of forest.php runs madshepherd_runevent() with the chosen op.
			$session['user']['specialinc'] = 'module:madshepherd';
			addnav( 'What to take' );
			addnav( 'Take the gold' , 'forest.php?op=takegold' );
			addnav( 'Take the gems' , 'forest.php?op=takegems' );
			addnav( 'Open the chest' , 'forest.php?op=openchest' );

			$newstext = '`@%s`2 fought a mad shepherd... and won. What a fight!';
			addnews( $newstext , $session['user']['name'] );
		break;

		case 'battle-defeat':
			// Death, the loss of gold and experience and the news line are the forest's (forestdefeat()).
			if ( !madshepherd_isours( $args ) ) break;
			clear_module_pref( 'encounter' , 'madshepherd' );
		break;

		case 'alter-gemchance':
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
			if ( madshepherd_won() ) {
				madshepherd_won( false );
				$args['chance'] = 2147483647;
			}
		break;

		case 'creatureportrait':
			// The battle screen's card: the shepherd has no portrait of its own; show the humanoid fallback while its
			// fight is this player's (cosmetic only). The fight page's GET has no battle options, so its type is ''.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref( 'encounter' , 'madshepherd' );
			if ( in_array( $args['fight'] ?? '' , array( 'forest' , '' ) , true ) && is_array( $creature ) &&
				(string)( $creature['creatureid'] ?? '' ) === '2147483647' &&
				$encounter !== '' && str_contains( (string)$session['user']['badguy'] , $encounter ) ) {
				$args['type'] = 'humanoid';
			}
		break;

		case 'newday':
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref( 'encounter' , 'madshepherd' );
			if ( $encounter !== '' && !str_contains( (string)$session['user']['badguy'] , $encounter ) ) {
				clear_module_pref( 'encounter' , 'madshepherd' );
			}
		break;
	}
	return $args;
}

function madshepherd_runevent( $type , $link ){
	global $session;

	$session['user']['specialinc'] = 'module:madshepherd';

	$op = httpget( 'op' );

	$chest_array              = array();
	$chest_array[0]['name']   = translate_inline( 'A Shepherd\'s Cloak' );
	$chest_array[0]['value']  = 13000;
	$chest_array[0]['effect'] = 17;
	$chest_array[1]['name']   = translate_inline( 'A Shepherd\'s Hook' );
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

			// The original's op=initializebadguy step is folded in here: the fight is handed to the forest.
			if ( !madshepherd_startfight() ) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output( '`n`n`2Before he reaches you, the sheep bleats and runs off, and the shepherd hurries after it.`0' );
				addnav( 'Return to the forest' , 'forest.php' );
				break;
			}
			addnav( 'Into Battle' , 'forest.php?op=fight' );
		break;

		case 'takegold':
			$goldmin = (int)get_module_setting( 'goldmin' );
			$goldmax = (int)get_module_setting( 'goldmax' );
			$gainedgold = (int)e_rand( $goldmin , $goldmax );

			$text = '`2You decide to take the gold filled bag. After opening the little thing you count the tiny coins.`n'
			       .'There are exactly %s coins in the bag. What luck!';
			output( $text , $gainedgold );

			$session['user']['gold'] = max( 0 , $session['user']['gold'] + $gainedgold );
			$session['user']['specialinc'] = '';

			debuglog( 'got '.$gainedgold.' for beating the mad shepherd.' );
		break;

		case 'takegems':
			$gemsmin = (int)get_module_setting( 'gemsmin' );
			$gemsmax = (int)get_module_setting( 'gemsmax' );
			$gainedgems = (int)e_rand( $gemsmin , $gemsmax );

			$text = '`2You decide to take the gems.`n'
			       .'You took exactly %s gems. What luck!';
			output( $text , $gainedgems );

			$session['user']['gems'] = max( 0 , $session['user']['gems'] + $gainedgems );
			$session['user']['specialinc'] = '';

			debuglog( 'got '.$gainedgems.' for beating the mad shepherd.' );
		break;

		case 'openchest':
			$thingy = e_rand( 0 , 1 );

			$text = '`2You open the chest and recognice "`@%s". It\'s power should be around %s points.`n'
			       .'What will you do with it?';
			output( $text , $chest_array[$thingy]['name'] , $chest_array[$thingy]['effect']);

			// The original's "Take it" link had a doubled "?" (forest.php??op=...) and restarted the event, and
			// "Leave it" had no link; both now do what they say.
			addnav( 'Take it' , $link.'op=takethingy&thingy='.$thingy );
			addnav( 'Leave it' , $link.'op=leavethingy' );
		break;

		case 'takethingy':
			$thingy = ( (int)httpget( 'thingy' ) === 1 ) ? 1 : 0;

			if ( $thingy ) {
				$session['user']['attack']      = max( 0 , $session['user']['attack'] - $session['user']['weapondmg'] );
				$session['user']['weapon']      = $chest_array[$thingy]['name'];
				$session['user']['weaponvalue'] = $chest_array[$thingy]['value'];
				$session['user']['weapondmg']   = $chest_array[$thingy]['effect'];
				$session['user']['attack']     += $session['user']['weapondmg'];
			}
			else {
				$session['user']['defense']    = max( 0 , $session['user']['defense'] - $session['user']['armordef'] );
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

		case 'leavethingy':
			output( '`2You close the chest again and leave it where it is.' );
			$session['user']['specialinc'] = '';
		break;
	}
}
