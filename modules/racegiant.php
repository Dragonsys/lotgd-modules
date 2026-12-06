<?php

function racegiant_getmoduleinfo() {
	$info = array(
		'name'       => 'Race - Giant',
		'version'    => '1.0',
		'author'     => 'Nevhiliel',
		'category'   => 'Races',
		'download'   => 'http://harthas.aufserver1.hieriminternet.de/lotgddownloads/racegiant/racegiant.zip',
		'vertextloc' => 'http://harthas.aufserver1.hieriminternet.de/lotgddownloads/racegiant/',
		'settings'   => array(
			'Giantish Race Settings,title',
			'villagename'    =>'Name for the giant village|Elbaf',
			'minedeathchance'=>'Chance for Giants to die in the mine,range,0,100,1|85',
		),
	);
	return $info;
}

function racegiant_install() {
	module_addhook( 'chooserace' );
	module_addhook( 'setrace' );
	module_addhook( 'newday' );
	module_addhook( 'villagetext' );
	module_addhook( 'travel' );
	module_addhook( 'validlocation' );
	module_addhook( 'validforestloc' );
	module_addhook( 'moderate' );
	module_addhook( 'changesetting' );
	module_addhook( 'raceminedeath' );
	module_addhook( 'pvpadjust' );
	module_addhook( 'adjuststats' );
	module_addhook( 'racenames' );
	return true;
}

function racegiant_uninstall() {
	global $session;
	
	$vname = getsetting( 'villagename' , LOCATION_FIELDS );
	$gname = get_module_setting( 'villagename' );
	
	$sql = 'UPDATE '.db_prefix( 'accounts' ).' SET location = "'.$vname.'" WHERE location = "'.$gname.'"';
	db_query( $sql );
	
	if ( $session['user']['location'] == $gname ) {
		 $session['user']['location'] = $vname;
	}
	
	$sql = 'UPDATE  '.db_prefix( 'accounts' ).' SET race = "'.RACE_UNKNOWN.'" WHERE race = "Giant"';
	db_query( $sql );
	
	if ( $session['user']['race'] == 'Giant' ) {
		 $session['user']['race'] = RACE_UNKNOWN;
	}
	return true;
}

function racegiant_dohook( $hookname , $args ) {
	global $session , $resline;
	
	$city = get_module_setting( 'villagename' );
	$race = 'Giant';
	
	switch( $hookname ) {
		case 'racenames':
			$args[$race] = $race;
		break;
		
		case 'pvpadjust':
			if ( $args['race'] == $race ) {
				 $args['creatureattack'] += ( 1 + floor( $args['creaturelevel'] / 5 ) );
			}
		break;
		
		case 'adjuststats':
			if ( $args['race'] == $race ) {
				 $args['attack'] += ( 1 + floor( $args['level'] / 5 ) );
			}
		break;
		
		case 'raceminedeath':
			if ( $session['user']['race'] == $race ) {
				 $args['chance'] = get_module_setting( 'minedeathchance' );
			}
		break;
		
		case 'changesetting':
			if ( ( $args['setting'] == 'villagename' ) && ( $args['module'] == 'racegiant' ) ) {
				if ( $session['user']['location'] == $args['old'] ) {
					 $session['user']['location'] = $args['new'];
				}
				
				$sql = 'UPDATE '.db_prefix( 'accounts' ).' '
				      .'SET location = "'.addslashes( $args['new'] ).'" '
					  .'WHERE location = "'.addslashes( $args['old'] ).'"';
				db_query($sql);
				
				if ( is_module_active( 'cities' ) ) {
					$sql = 'UPDATE '.db_prefix('module_userprefs').' '
						  .'SET value = "'.addslashes( $args['new'] ).'" '
						  .'WHERE modulename = "cities" AND setting = "homecity" '
						  .'AND value = "'.addslashes( $args['old'] ).'"';
					db_query($sql);
				}
			}
		break;
		
		case 'chooserace':
			$text = '<a href = "newday.php?setrace='.$race.$resline.'">Far far away in a village called %s</a>`D you grew up as a '
			       .'`TGiant`D, growing bigger and bigger. Most other creatures fear your size because you could easily crush '
                   .'them in an instant.`n`n';
			output( $text , $city , true );
			addnav( '`TGiant`0' , 'newday.php?setrace='.$race.$resline );
			addnav( '' , 'newday.php?setrace='.$race.$resline );
		break;
		
		case 'setrace':
			if ( $session['user']['race'] == $race ){
				$text = '`DAs a giant, with your huge size, you can suffer much more pain than the others.`n'
				       .'`^You gain extra lifepoints!';
				output( $text );
				
				if ( is_module_active( 'cities' ) ) {
					if ( ( $session['user']['dragonkills'] == 0 ) && ( $session['user']['age']==0 ) ) {
						set_module_setting( 'newest-'.$city , $session['user']['acctid'] , 'cities' );
					}
					
					set_module_pref( 'homecity' , $city , 'cities' );
					
					if ($session['user']['age'] == 0) {
						$session['user']['location'] = $city;
					}
				}
			}
		break;
		
		case 'validforestloc':
		case 'validlocation':
			if ( is_module_active( 'cities' ) )
				$args[$city] = 'village-'.$race;
		break;
		
		case 'moderate':
			if ( is_module_active( 'cities' ) ) {
				tlschema( 'commentary' );
				$args['village-'.$race] = sprintf_translate( 'City of %s' , $city );
				tlschema();
			}
		break;
		
		case 'newday':
			if ( $session['user']['race'] == $race ) {
				racegiant_checkcity();
				
				apply_buff('racialbenefit' , array(
					'name'                  => '`DGiantish Endurance`0',
					'tempstat-maxhitpoints' => 10,
					'allowinpvp'            => 1,
					'allowintrain'          => 1,
					'rounds'                => -1,
					'schema'                => 'module-racegiant',
					)
				);
			}
		break;
		
		case 'travel':
			$capital = getsetting( 'villagename' , LOCATION_FIELDS );
			$hotkey  = substr( $city , 0 , 1 );
			$ccity   = urlencode( $city );
			tlschema( 'module-cities' );
		
			if ( $session['user']['location'] == $capital ) {
				addnav( 'Safer Travel' );
				addnav( array( '%s?Go to %s' , $hotkey , $city ), 'runmodule.php?module=cities&op=travel&city='.$ccity );
			}
			elseif ( $session['user']['location'] != $city ) {
				addnav( 'More Dangerous Travel' );
				addnav( array( '%s?Go to %s' , $hotkey , $city ), 'runmodule.php?module=cities&op=travel&city='.$ccity.'&d=1' );
			}
			if ( $session['user']['superuser'] & SU_EDIT_USERS ) {
				addnav( 'Superuser' );
				addnav( array( '%s?Go to %s' , $hotkey , $city ), 'runmodule.php?module=cities&op=travel&city='.$ccity.'&su=1' );
			}
			
			tlschema();
		break;
		
		case 'villagetext':
			racegiant_checkcity();
			
			if ( $session['user']['location'] == $city ){
				$args['text']             = array( '`T`b`c%s, Home of the Giants`c`b`n`DThis city seems to be really strange... And special. Everything is just big and even bigger. But no wonder, \'cause it\'s the city of giants! Although there aren\'nt many giants left, here they still gather, mumble, eat something, buy new maces, and of course they compete in battle.' , $city );
				$args['schemas']['text']  = 'module-racegiant';
				$args['clock']            = '`n`DBased on the sun you can tell that it is `T%s`D.`n';
				$args['schemas']['clock'] = 'module-racegiant';
				
				if ( is_module_active( 'calendar' ) ) {
					$args['calendar']            = '`n`DSome mumbling voices tell you that it is  `T%1\$s`D, `T%3\$s %2\$s`D, `T%4\$s`D.`n';
					$args['schemas']['calendar'] = 'module-racegiant';
				}
				
				$args['title']              = array('The village of %s', $city );
				$args['schemas']['title']   = 'module-racegiant';
				$args['sayline']            = 'mumbles';
				$args['schemas']['sayline'] = 'module-racegiant';
				$args['talk']               = '`n`TNearby some gians mumble:`n';
				$args['schemas']['talk']    = 'module-racegiant';
				
				$new = get_module_setting( 'newest-'.$city , 'cities' );
				if ( $new != 0 ) {
					$sql = 'SELECT name FROM '.db_prefix( 'accounts' ).' '
						  .'WHERE acctid = "'.$new.'"';
					$result = db_query_cached( $sql , 'newest-'.$city );
					$row = db_fetch_assoc( $result );
					
					$args['newestplayer'] = $row['name'];
					$args['newestid']     = $new;
				} 
				else {
					$args['newestplayer'] = $new;
					$args['newestid']     = '';
				}
				if ( $new == $session['user']['acctid'] ) {
					$args['newest'] = '`n`DSwinging around a huge oak as a mace, you enter the village of giants, where really just everything is bigger than expected.';
				} 
				else {
					$args['newest'] = '`n`DSwinging around his huge mace `T%s`D seems to be still rather unexperienced and confused.';
				}
				
				$args['schemas']['newest']    = 'module-racegiant';
				$args['gatenav']              = 'Village Gates';
				$args['schemas']['gatenav']   = 'module-racegiant';
				$args['fightnav']             = 'Fight your Friend';
				$args['schemas']['fightnav']  = 'module-racegiant';
				$args['marketnav']            = 'Buy your Mace';
				$args['schemas']['marketnav'] = 'module-racegiant';
				$args['tavernnav']            = 'Big Plates';
				$args['schemas']['tavernnav'] = 'module-racegiant';
				$args['infonav']              = 'Infos';
				$args['schemas']['infonav']   = 'module-racegiant';
				$args['section']              = 'village-'.$race;
			}
		break;
	}
	return $args;
}

function racegiant_checkcity(){
	global $session;
	
	$race = 'Giant';
	$city = get_module_setting( 'villagename' );

	if ( ( $session['user']['race'] == $race ) && is_module_active( 'cities' ) ) {
		if ( get_module_pref( 'homecity' , 'cities' ) != $city ) {
			set_module_pref( 'homecity' , $city , 'cities' );
		}
	}
	return true;
}

function racegiant_run(){

}
?>
