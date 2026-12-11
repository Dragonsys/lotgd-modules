<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// The alignment API other modules use: align(), get_align() and set_align(). Their names and arguments are unchanged.
// Resurrection: the alignment is a number. A player with no stored value, or with 1.1.2's "none", counts as the
// midpoint of the minimum and maximum settings (50 with the defaults), never as text.

function align($val,$user=FALSE){
	// global $session;
	// if ($user === FALSE) $user = $session['user']['acctid'];
	// No need for this line, as if 4th argument of increment_module_pref is false, it calls $session['user']['acctid'];

	$val = (int)$val;
	$hook = modulehook('align-val-adjust', array('modifier'=>1));
	if (!isset($hook['modifier']) || !is_numeric($hook['modifier']))
		// FAIL SAFE
		$modifier = 1;
	else
		$modifier = (float)$hook['modifier'];
	$newval = (int)round($val * $modifier,0);
	// increment_module_pref() adds to the stored value, or stores the change alone when there is none (so a new player
	// would start from the change, not from the midpoint), and fails on a stored "none". Store a number first.
	alignment_ensure_stored($user);
	increment_module_pref('alignment',$newval,'alignment',$user);
}

function get_align($user=false){
	// global $session;
	// if ($user === FALSE) $user = $session['user']['acctid'];
	// No need for this line, as if 4th argument of get_module_pref is false, it calls $session['user']['acctid'];

	$val = get_module_pref('alignment','alignment',$user);
	if (!is_numeric($val)) return alignment_midpoint();
	return (int)round((float)$val);
}

function set_align($val,$user=false){
	// global $session;
	// if ($user === FALSE) $user = $session['user']['acctid'];
	// No need for this line, as if 4th argument of set_module_pref is false, it calls $session['user']['acctid'];

	set_module_pref('alignment',(int)round((float)$val),'alignment',$user);
}

/** The middle of the minimum and maximum alignment settings: where a player without a number stands. */
function alignment_midpoint(){
	$max = (int)get_module_setting('max-num','alignment');
	$min = (int)get_module_setting('min-num','alignment');
	return (int)round(($max + $min) / 2);
}

/**
 * Stores a number for the player when the stored alignment is missing or not a number (1.1.2's "none").
 * Writes only in that case; a player who already has a number is left alone.
 */
function alignment_ensure_stored($user=false){
	global $module_prefs, $session;
	$uid = ($user === false) ? (int)($session['user']['acctid'] ?? 0) : (int)$user;
	if ($uid < 1) return;
	load_module_prefs('alignment', $uid);
	$stored = $module_prefs[$uid]['alignment']['alignment'] ?? null;
	if ($stored !== null && is_numeric($stored)) return;
	set_module_pref('alignment', get_align($uid), 'alignment', $uid);
}
