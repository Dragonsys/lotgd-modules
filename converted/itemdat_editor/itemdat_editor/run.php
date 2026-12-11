<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");
require_once("lib/showform.php");
require_once("lib/superusernav.php");
require_once("lib/admin_table.php");
require_once("lib/player_mutation.php");
require_once("lib/content_editor.php");

/** The item list's page size. */
const ITEMDAT_EDITOR_PER_PAGE = 25;
/** The varchar(100) columns. */
const ITEMDAT_EDITOR_TEXT = 100;
/** itemdesc and itembuff are TEXT columns. */
const ITEMDAT_EDITOR_TEXT_BYTES = 65535;
/** The item's own columns the edit form posts (itemid and ownername are shown only). */
const ITEMDAT_EDITOR_ITEM_FIELDS = array('itemname','itemclass','ownerid','itemdesc','activate','itemv1','itemv2','itemv3','itemcost1','itemcost2','itemcost3');
/** The class rule's columns the rule form posts (iclass comes from the address). */
const ITEMDAT_EDITOR_RULE_FIELDS = array('dk','buff','rate','pvp','death','trade','dort','loc','mob','mindk','maxdk','minlvl','maxlvl','nclass','dv1','dv2','dv3','count','ac','act');

/** An address of the editor; every value is URL-encoded (class names may hold spaces and other characters). */
function itemdat_editor_url(string $op = '', array $params = array()): string {
	$url = "runmodule.php?module=itemdat_editor";
	if ($op !== '') $url .= "&op=" . $op;
	foreach ($params as $key=>$value) $url .= "&" . $key . "=" . rawurlencode((string)$value);
	return $url;
}

/** A one-use intent's scope for an action on one class (one scope per class, so every row's button stays valid). */
function itemdat_editor_class_scope(string $action, string $class): string {
	return "itemdat_editor-" . $action . "-" . substr(hash('sha256', $class), 0, 16);
}

/** A refused request in the game's frame, with the class overview as the way out. Nothing was changed. */
function itemdat_editor_refuse(int $status, string $message): never {
	resurrection_refuse_page($status, $message, 'Item Editor', $message, array('Return to the Item Editor', itemdat_editor_url()));
}

/** The item's own fields; $view shows them only (the item page). */
function itemdat_editor_item_layout(bool $view): array {
	$type = static fn(string $edit): string => $view ? "viewonly" : $edit;
	return array(
		"Basic values,title",
		"itemid"=>"Item ID,viewonly",
		"itemname"=>"Item name,".$type("string,100"),
		"itemclass"=>"Item class,".$type("string,100"),
		"ownerid"=>"Owner ID,".$type("int"),
		"ownername"=>"Owner name,viewonly",
		"itemdesc"=>"Item description,".$type("textarea"),
		"activate"=>"Item active,".$type("bool"),
		"itemv1"=>"Item value 1,".$type("string,100"),
		"itemv2"=>"Item value 2,".$type("string,100"),
		"itemv3"=>"Item value 3,".$type("string,100"),
		"itemcost1"=>"Item price 1,".$type("string,100"),
		"itemcost2"=>"Item price 2,".$type("string,100"),
		"itemcost3"=>"Item price 3,".$type("string,100"),
	);
}

/** The item's buff fields; $view shows them only. */
function itemdat_editor_buff_layout(bool $view): array {
	$type = static fn(string $edit): string => $view ? "viewonly" : $edit;
	return array(
		"Messages,title",
		"name"=>"Buff name,".$type(""),
		"newday"=>"Message on a new day,".$type(""),
		"startmsg"=>"Message when the buff starts,".$type(""),
		"roundmsg"=>"Message every round,".$type(""),
		"wearoff"=>"Wear-off message,".$type(""),
		"effectmsg"=>"Effect message,".$type(""),
		"effectnodmgmsg"=>"No damage message,".$type(""),
		"effectfailmsg"=>"Failure message,".$type(""),

		"Effects,title",
		"rounds"=>"Lasts rounds (after activation),".$type(""),
		"atkmod"=>"Player attack factor,".$type(""),
		"defmod"=>"Player defense factor,".$type(""),
		"regen"=>"Regeneration,".$type(""),
		"minioncount"=>"Number of helpers,".$type(""),
		"minbadguydamage"=>"Helper minimum damage,".$type(""),
		"maxbadguydamage"=>"Helper maximum damage,".$type(""),
		"mingoodguydamage"=>"Enemy minimum damage,".$type(""),
		"maxgoodguydamage"=>"Enemy maximum damage,".$type(""),
		"lifetap"=>"Life drain factor,".$type(""),
		"damageshield"=>"Damage shield factor,".$type(""),
		"badguydmgmod"=>"Enemy damage factor,".$type(""),
		"badguyatkmod"=>"Enemy attack factor,".$type(""),
		"badguydefmod"=>"Enemy defense factor,".$type(""),

		"Special functions,title",
		"invulnerable"=>"Player is invulnerable,".$type("bool"),
		"suspended"=>"Continues on a new day,".$type("bool"),
		"allowinpvp"=>"Allowed in PvP,".$type("bool"),
		"allowintrain"=>"Allowed at the master,".$type("bool"),
		"expireafterfight"=>"End the buff after a fight,".$type("bool"),
		"schema"=>"Item schema,".$type(""),
	);
}

/** The buff's keys, in the form's order ("name" first). @return list<string> */
function itemdat_editor_buff_keys(): array {
	return array_values(array_filter(array_keys(itemdat_editor_buff_layout(false)), 'is_string'));
}

/** The help under the item form (notes only; a note ends at its first comma, so none has one). */
function itemdat_editor_item_help(): array {
	return array(
		"Help: basic values,title",
		'`n`i`&`bItem ID`b - `7Value for the database (`6do not change`7),note',
		'`&`bItem name`b - `7Name of the item (`6duplicate names allowed`7),note',
		'`&`bItem class`b - `7The class it belongs to (`6enter an existing or a new class`7),note',
		'`&`bOwner ID`b - `7Account ID of the owner (`6always 0 for prototypes`7),note',
		'`&`bOwner name`b - `7Only needed to match the database,note',
		'`&`bItem description`b - `7Description of the item,note',
		'`&`bItem active`b - `7Released for use in the game (`6the game uses the item only once this is set!`7),note',
		'`&`bItem value 1`b - `7For internal use (`6for example to assign it to houses`7),note',
		'`&`bItem value 2`b - `7For internal use (`6for example to assign it to housing modules`7),note',
		'`&`bItem value 3`b - `7Run-time counter (`6after how many new days should the item be deleted?`7),note',
		'`&`bItem price 1`b - `7Item price (`6normally the gold price`7),note',
		'`&`bItem price 2`b - `7Item price (`6normally the gem price`7),note',
		'`&`bItem price 3`b - `7Item price (`6not assigned!`7),note',
		'`n`$`bItem values and prices can be numbers or text. This always depends on how the item is used.`b,note',

		"Help: messages,title",
		'`n`&`bBuff name`b - `7Name of the buff (`6shown in the character stats`7),note',
		'`&`bMessage on a new day`b - `7Message for a new day (`6kept with the item for other modules; the game does not show it`7),note',
		'`&`bMessage when the buff starts`b - `7Message shown when the buff starts,note',
		'`&`bMessage every round`b - `7Message shown every round,note',
		'`&`bWear-off message`b - `7Message shown when the buff runs out,note',
		'`&`bEffect message`b - `7Message shown when an attempt succeeds,note',
		'`&`bNo damage message`b - `7Message shown when an attempt succeeds but does 0 damage,note',
		'`&`bFailure message`b - `7Message shown when an attempt fails,note',
		'`n`&Possible placeholders are: `n`n`&{badguy} - `$Name of the enemy `n`&{goodguy} - `$Name of the player `n`&{weapon} - `$Your weapon `n`&{armor} - `$Your armor `n`&{creatureweapon} - `$Weapon of the enemy `n`&{damage} - `$The damage points dealt,note',

		"Help: effects,title",
		'`n`&`bLasts rounds (after activation)`b - `7How long the buff lasts! The rounds go down on attack or defense (`6-1 or 1 to 100000`7),note',
		'`&`bPlayer attack factor`b - `72 for example doubles and 0.5 halves the player\'s attack,note',
		'`&`bPlayer defense factor`b - `72 for example doubles and 0.5 halves the player\'s defense,note',
		'`&`bRegeneration`b - `7A value of 2 for example heals the player for 2 hitpoints,note',
		'`&`bNumber of helpers`b - `7Number of helpers each round,note',
		'`&`bHelper minimum damage`b - `7Minimum damage a helper can do each round,note',
		'`&`bHelper maximum damage`b - `7Maximum damage a helper can do each round,note',
		'`&`bEnemy minimum damage`b - `7Minimum damage the enemy can do each round,note',
		'`&`bEnemy maximum damage`b - `7Maximum damage the enemy can do each round,note',
		'`&`bLife drain factor`b - `7With factor 2 for example the player is healed for double the damage dealt,note',
		'`&`bDamage shield factor`b - `7With factor 2 for example the enemy gets double the player\'s damage back,note',
		'`&`bEnemy damage factor`b - `7With factor 2 for example the enemy does double damage and with 0.5 half,note',
		'`&`bEnemy attack factor`b - `72 for example doubles and 0.5 halves the enemy\'s attack,note',
		'`&`bEnemy defense factor`b - `72 for example doubles and 0.5 halves the enemy\'s defense,note',
		'`n`$`bA buff with regeneration or helpers or life drain or a damage shield needs an effect message and a no damage message.`b,note',

		"Help: special functions,title",
		'`n`&`bPlayer is invulnerable`b - `7The player loses no hitpoints in a fight for as long as the buff lasts,note',
		'`&`bContinues on a new day`b - `7The buff carries on at the same point after a new day,note',
		'`&`bAllowed in PvP`b - `7The buff can also be used in PvP,note',
		'`&`bAllowed at the master`b - `7The buff can also be used against the master,note',
		'`&`bEnd the buff after a fight`b - `7End the buff after a fight,note',
		'`&`bItem schema`b - `7System setting for the translator (`6automatic: the buff name`7),note',
	);
}

/** The class rule form with its help. */
function itemdat_editor_class_layout(): array {
	return array(
		"Class rule,title",
		"iclass"=>"Class,viewonly",
		"dk"=>"Delete on dragon kill,bool",
		"buff"=>"Reactivate on a new day,bool",
		"rate"=>"Monster drop rate 0-100%,range,0,100,1",
		"pvp"=>"PvP drop rate 0-100%,range,0,100,1",
		"death"=>"Death loss rate 0-100%,range,0,100,1",
		"trade"=>"Tradeable,bool",
		"dort"=>"Where it drops,string,100",
		"loc"=>"Location,string,100",
		"mob"=>"Target monsters,string,100",
		"mindk"=>"Minimum DKs for a drop,int",
		"maxdk"=>"Maximum DKs for a drop,int",
		"minlvl"=>"Minimum level for a drop,range,1,15,1",
		"maxlvl"=>"Maximum level for a drop,range,1,15,1",
		"nclass"=>"New class,string,100",
		"dv1"=>"Value (itemcost1),string,100",
		"dv2"=>"Value (itemcost2),string,100",
		"dv3"=>"Value (itemcost3),string,100",
		"count"=>"Counter check (itemv3),bool",
		"ac"=>"Deleted accounts or counters,bool",
		'`$No = delete; Yes = return to the pool`0,note',
		"act"=>"Roll activation randomly,bool",

		"Rule help,title",
		'`&`bClass`b - `7Name of the class,note',
		'`&`bDelete on dragon kill`b - `7Should the items of this class be deleted after the player kills the dragon?,note',
		'`&`bReactivate on a new day`b - `7Reactivate item buffs or spells on a new day,note',
		'`&`bMonster drop rate 0-100%`b - `7How often this class drops at the given place (0% = no drop),note',
		'`&`bPvP drop rate 0-100%`b - `7How often this class drops in a PvP fight (0% = no drop),note',
		'`&`bDeath loss rate 0-100%`b - `7How often an item of this class is lost on death (0% = no loss),note',
		'`&`bTradeable`b - `7The items of this class can be passed on through the backpack!,note',
		'`&`bWhere it drops`b - `7Where the class drops (forest[comma]travel and so on),note',
		'`&`bLocation`b - `7The class drops only while the player is in this place (if empty then everywhere),note',
		'`&`bTarget monsters`b - `7The class drops only from this monster or group of monsters (if empty then from all),note',
		'`&`bMinimum DKs for a drop`b - `7How many dragon kills the player must have at least (`6-128 to 127`7),note',
		'`&`bMaximum DKs for a drop`b - `7How many dragon kills the player may have at most (`6-1 for no limit; up to 127`7),note',
		'`&`bMinimum level for a drop`b - `7Which level the player must have at least,note',
		'`&`bMaximum level for a drop`b - `7Which level the player may have at most (only go above 14 for quest items),note',
		'`&`bNew class`b - `7The item is created anew in this class (do not forget a new rule!),note',
		'`&`bValue (itemcost1-2-3)`b - `7Factor of the price an item still fetches when sold,note',
		'`&`bCounter check (itemv3)`b - `7The item has a counter that counts down on a new day,note',
		'`&`bDeleted accounts or counters`b - `7Items used by players are deleted or returned to the pool on a new day,note',
		'`&`bRoll activation randomly`b - `7The activation of every item of this class is rolled again on a new day,note',
		'`n`$`bAll these rules only ever apply to active items!`b,note',
		'`$`bOnly the rule for deleted accounts also covers inactive items!`b,note',
		'`$`bA class without a rule is not used at all!`b,note',
		'`$`bThe main class is for example `@xxx`^.Prot`$. The new class is then `@xxx`$!`b,note',
	);
}

/** A class name from the address: valid UTF-8 without NUL, at most 100 characters. */
function itemdat_editor_class_name(string $class): string {
	if (preg_match('//u', $class) !== 1 || str_contains($class, "\0") || mb_strlen($class, 'UTF-8') > ITEMDAT_EDITOR_TEXT) {
		throw new InvalidArgumentException('Invalid class.');
	}
	return $class;
}

/** One item row, or null. */
function itemdat_editor_item(int $itemid): ?array {
	if ($itemid < 1) return null;
	$rows = db_query("SELECT * FROM ".db_prefix('itemdat')." WHERE itemid=?", true, array($itemid));
	return $rows[0] ?? null;
}

/** An item row with its buff's fields beside its own, for the forms. */
function itemdat_editor_item_data(array $row): array {
	$buff = \Resurrection\Security\ScalarState::read((string)$row['itembuff']);
	return is_array($buff) ? array_merge($row, $buff) : $row;
}

/**
 * The item form's values, checked. The buff is built as 1.1.2 built it: no buff name means no buff; an empty schema
 * takes the buff name; any other empty or "0" value is left out. A buff must be one the game accepts.
 * @return array<string, mixed>
 */
function itemdat_editor_item_input(): array {
	global $session;
	$buffkeys = itemdat_editor_buff_keys();
	resurrection_content_fields(array_merge(ITEMDAT_EDITOR_ITEM_FIELDS, $buffkeys));
	$values = array();
	foreach (array('itemname','itemclass','itemv1','itemv2','itemv3','itemcost1','itemcost2','itemcost3') as $key) {
		$values[$key] = resurrection_content_text($key, ITEMDAT_EDITOR_TEXT);
	}
	if (trim($values['itemclass']) === '') throw new DomainException('An item needs a class.');
	$values['ownerid'] = resurrection_content_integer('ownerid', 0, RESURRECTION_CONTENT_MAX_ID);
	$values['itemdesc'] = resurrection_content_text('itemdesc', ITEMDAT_EDITOR_TEXT_BYTES, true);
	$values['activate'] = \Resurrection\Http\Input::boolean($_POST, 'activate') ? 1 : 0;

	$buff = array();
	$name = resurrection_content_text('name', 4096);
	if ($name !== '') {
		foreach ($buffkeys as $key) {
			$val = resurrection_content_text($key, 4096);
			if ($key == "schema" && $val == '') {
				$buff[$key] = $name;
			} elseif ($val !== '' && $val !== '0') {
				$buff[$key] = $val;
			}
		}
		if (strlen($name) > 128) throw new DomainException('The buff name is too long (at most 128 bytes).');
		$check = $buff;
		unset($check['newday']);
		try {
			\Resurrection\Game\BuffState::buff($name, $check, $session['user']);
		} catch (DomainException $error) {
			throw new DomainException('The game does not accept this buff: it needs rounds (-1 or 1 to 100000), numbers in the number fields and Yes or No in the special functions.');
		}
		foreach (array('regen','minioncount','lifetap','damageshield') as $key) {
			if (isset($buff[$key]) && (!isset($buff['effectmsg']) || !isset($buff['effectnodmgmsg']))) {
				throw new DomainException('A buff with regeneration or helpers or life drain or a damage shield needs an effect message and a no damage message.');
			}
		}
	}
	$values['itembuff'] = serialize($buff);
	if (strlen($values['itembuff']) > ITEMDAT_EDITOR_TEXT_BYTES) throw new DomainException('The buff is too long.');
	return $values;
}

/** The class rule form's values, checked. @return array<string, int|string> */
function itemdat_editor_rule_input(): array {
	resurrection_content_fields(ITEMDAT_EDITOR_RULE_FIELDS);
	$values = array();
	foreach (array('dk','buff','trade','count','ac','act') as $key) {
		$values[$key] = \Resurrection\Http\Input::boolean($_POST, $key) ? 1 : 0;
	}
	foreach (array('rate','pvp','death') as $key) {
		$values[$key] = resurrection_content_integer($key, 0, 100);
	}
	foreach (array('dort','loc','mob','nclass','dv1','dv2','dv3') as $key) {
		$values[$key] = resurrection_content_text($key, ITEMDAT_EDITOR_TEXT);
	}
	// The DK and level columns are signed tinyint; an empty box is 0, as 1.1.2's non-strict database stored it.
	foreach (array('mindk','maxdk','minlvl','maxlvl') as $key) {
		if (($_POST[$key] ?? '') === '') $values[$key] = 0;
		else $values[$key] = resurrection_content_integer($key, -128, 127);
	}
	return $values;
}

/** The class overview: every class that has items, with its counts and actions. */
function itemdat_editor_classlist(): void {
	$tclass = translate_inline("Class");
	$ttotal = translate_inline("Items in total");
	$tactive = translate_inline("Active items");
	$tactions = translate_inline("Actions");
	$rows = db_query("SELECT itemclass, COUNT(*) AS total, SUM(activate=1) AS active FROM ".db_prefix('itemdat')." GROUP BY itemclass ORDER BY itemclass", true);
	rawoutput(resurrection_admin_summary(sprintf_translate("%s item classes.", count($rows))));
	rawoutput(resurrection_admin_table_open(translate_inline("Item classes, by name"), array($tclass, $ttotal, $tactive, $tactions)));
	if (count($rows) == 0) rawoutput(resurrection_admin_empty(translate_inline("No items yet."), 4));
	foreach ($rows as $i=>$row) {
		$class = (string)$row['itemclass'];
		$total = (int)$row['total'];
		$active = (int)$row['active'];
		rawoutput(resurrection_admin_row($i) . resurrection_admin_cell($tclass, 'rz-cell-wrap'));
		$showurl = itemdat_editor_url("show", array("class"=>$class));
		addnav("", $showurl);
		rawoutput("<a href=\"" . resurrection_admin_text($showurl) . "\">");
		output_notl("%s", $class === '' ? translate_inline("(no class)") : $class);
		rawoutput("</a></td>" . resurrection_admin_cell($ttotal));
		output_notl("%s", $total);
		rawoutput("</td>" . resurrection_admin_cell($tactive));
		output_notl("%s", $active);
		rawoutput("</td>" . resurrection_admin_actions($tactions));
		if ($active < $total) {
			rawoutput(resurrection_admin_post(translate_inline("Activate all"), itemdat_editor_url("classact", array("class"=>$class, "state"=>1)),
				resurrection_action_fields(itemdat_editor_class_scope("classact", $class), "1")));
		}
		if ($active > 0) {
			rawoutput(resurrection_admin_post(translate_inline("Deactivate all"), itemdat_editor_url("classact", array("class"=>$class, "state"=>0)),
				resurrection_action_fields(itemdat_editor_class_scope("classdeact", $class), "0")));
		}
		if ($class !== '') {
			rawoutput(resurrection_admin_link(translate_inline("Rule"), itemdat_editor_url("class", array("class"=>$class))));
			rawoutput(resurrection_admin_link(translate_inline("New item"), itemdat_editor_url("edit", array("class"=>$class))));
		}
		rawoutput(resurrection_admin_post(translate_inline("Delete all items"), itemdat_editor_url("classdel", array("class"=>$class)),
			resurrection_action_fields(itemdat_editor_class_scope("classdel", $class), (string)$total)));
		rawoutput(resurrection_admin_actions_close() . "</tr>");
	}
	rawoutput(resurrection_admin_table_close());
}

/** The items of one class, 25 a page. */
function itemdat_editor_itemlist(string $class, int $page): void {
	$tid = translate_inline("ID");
	$tname = translate_inline("Name");
	$towner = translate_inline("Owner");
	$tprice = translate_inline("Price %s");
	$trun = translate_inline("Run time");
	$tactions = translate_inline("Actions");
	if ($page > 0) addnav("Previous page", itemdat_editor_url("show", array("class"=>$class, "page"=>$page-1)));
	$rows = db_query("SELECT * FROM ".db_prefix('itemdat')." WHERE itemclass=? ORDER BY itemname LIMIT ?,?", true,
		array($class, $page*ITEMDAT_EDITOR_PER_PAGE, ITEMDAT_EDITOR_PER_PAGE+1));
	if (count($rows) > ITEMDAT_EDITOR_PER_PAGE) {
		addnav("Next page", itemdat_editor_url("show", array("class"=>$class, "page"=>$page+1)));
		array_pop($rows);
	}
	output("`&Items of the class `^%s`&:`0`n", $class);
	$columns = array($tid, $tname, $towner, sprintf($tprice, 1), sprintf($tprice, 2), sprintf($tprice, 3), $trun, $tactions);
	rawoutput(resurrection_admin_table_open(translate_inline("Items of the class, by name"), $columns));
	if (count($rows) == 0) rawoutput(resurrection_admin_empty(translate_inline("No items on this page."), count($columns)));
	$dash = static fn($value) => (string)$value === '' ? '-' : (string)$value;
	foreach ($rows as $i=>$row) {
		$id = (int)$row['itemid'];
		rawoutput(resurrection_admin_row($i) . resurrection_admin_cell($tid));
		output_notl("%s", $id);
		rawoutput("</td>" . resurrection_admin_cell($tname, 'rz-cell-wrap'));
		$viewurl = itemdat_editor_url("item", array("itemid"=>$id, "page"=>$page));
		addnav("", $viewurl);
		rawoutput("<a href=\"" . resurrection_admin_text($viewurl) . "\">");
		output_notl("%s", $dash($row['itemname']));
		rawoutput("</a></td>" . resurrection_admin_cell($towner));
		output_notl("%s", $dash($row['ownername']));
		rawoutput("</td>" . resurrection_admin_cell(sprintf($tprice, 1)));
		output_notl("%s", $dash($row['itemcost1']));
		rawoutput("</td>" . resurrection_admin_cell(sprintf($tprice, 2)));
		output_notl("%s", $dash($row['itemcost2']));
		rawoutput("</td>" . resurrection_admin_cell(sprintf($tprice, 3)));
		output_notl("%s", $dash($row['itemcost3']));
		rawoutput("</td>" . resurrection_admin_cell($trun));
		output_notl("%s", $dash($row['itemv3']));
		rawoutput("</td>" . resurrection_admin_actions($tactions));
		if ((int)$row['activate'] == 1) {
			rawoutput(resurrection_admin_post(translate_inline("Deactivate"), itemdat_editor_url("itemact", array("itemid"=>$id, "state"=>0, "page"=>$page)),
				resurrection_action_fields("itemdat_editor-itemact-" . $id, "0")));
		} else {
			rawoutput(resurrection_admin_post(translate_inline("Activate"), itemdat_editor_url("itemact", array("itemid"=>$id, "state"=>1, "page"=>$page)),
				resurrection_action_fields("itemdat_editor-itemact-" . $id, "1")));
		}
		rawoutput(resurrection_admin_link(translate_inline("Edit"), itemdat_editor_url("edit", array("itemid"=>$id))));
		rawoutput(resurrection_admin_post(translate_inline("Delete"), itemdat_editor_url("itemdel", array("itemid"=>$id, "page"=>$page)),
			resurrection_action_fields("itemdat_editor-itemdel-" . $id, (string)$id)));
		rawoutput(resurrection_admin_actions_close() . "</tr>");
	}
	rawoutput(resurrection_admin_table_close());
	addnav("K?Back to the class overview", itemdat_editor_url());
	addnav("Add an item", itemdat_editor_url("edit", array("class"=>$class)));
}

function itemdat_editor_run_private(): void {
	global $session;
	check_su_access(SU_EDIT_MOUNTS);
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op',
			array('', 'show', 'item', 'edit', 'save', 'class', 'rulesave', 'ruledel', 'classact', 'classdel', 'itemact', 'itemdel'), '');
		$class = itemdat_editor_class_name(\Resurrection\Http\Input::string($_GET, 'class', ''));
		$itemid = \Resurrection\Http\Input::integer($_GET, 'itemid', 0, 0);
		if ($itemid > RESURRECTION_CONTENT_MAX_ID) throw new InvalidArgumentException('Item ID out of range.');
		$page = \Resurrection\Http\Input::integer($_GET, 'page', 0, 0);
		if ($page > 1000000) throw new InvalidArgumentException('Page out of range.');
		$state = \Resurrection\Http\Input::integer($_GET, 'state', 0, 0);
		if ($state > 1) throw new InvalidArgumentException('Invalid state.');
	} catch (InvalidArgumentException $error) {
		itemdat_editor_refuse(400, 'Invalid request. Nothing was changed.');
	}

	page_header("Item Editor");
	superusernav();
	addnav("Item Editor");
	addnav("Class overview", itemdat_editor_url());
	addnav("Create a new item", itemdat_editor_url("edit"));

	switch ($op) {
	case 'save':
		// Checked before the one-use intent is spent, so a refused form can be sent again from the browser's Back.
		resurrection_require_post();
		try {
			$values = itemdat_editor_item_input();
		} catch (InvalidArgumentException $error) {
			itemdat_editor_refuse(400, 'The item form is not valid. Nothing was changed.');
		} catch (DomainException $error) {
			itemdat_editor_refuse(400, $error->getMessage() . ' Nothing was changed.');
		}
		resurrection_consume_action("itemdat_editor-save", "item:" . $itemid);
		$columns = array('itemname','itemclass','ownerid','itemdesc','activate','itemv1','itemv2','itemv3','itemcost1','itemcost2','itemcost3','itembuff');
		$params = array();
		foreach ($columns as $column) $params[] = $values[$column];
		if ($itemid > 0) {
			if (itemdat_editor_item($itemid) === null) itemdat_editor_refuse(404, 'That item no longer exists. Nothing was changed.');
			$sets = implode(",", array_map(static fn($column) => $column . "=?", $columns));
			db_query("UPDATE ".db_prefix('itemdat')." SET " . $sets . " WHERE itemid=?", true, array(...$params, $itemid));
		} else {
			db_query("INSERT INTO ".db_prefix('itemdat')." (" . implode(",", $columns) . ",ownername) VALUES (" . itemdat_editor_in($params) . ",'')", true, $params);
		}
		output("`^The item was saved.`0`n`n");
		itemdat_editor_classlist();
		break;

	case 'rulesave':
		if ($class === '') itemdat_editor_refuse(400, 'Invalid request. Nothing was changed.');
		resurrection_require_post();
		try {
			$values = itemdat_editor_rule_input();
		} catch (InvalidArgumentException $error) {
			itemdat_editor_refuse(400, 'The rule form is not valid (the DK and level boxes take whole numbers from -128 to 127). Nothing was changed.');
		}
		resurrection_consume_action(itemdat_editor_class_scope("rulesave", $class), "rule");
		$columns = array_keys($values);
		$quoted = array_map(static fn($column) => "`" . $column . "`", $columns);
		$params = array_values($values);
		$exists = db_query("SELECT iclass FROM ".db_prefix("itemclass")." WHERE iclass=?", true, array($class));
		if (count($exists) > 0) {
			$sets = implode(",", array_map(static fn($column) => $column . "=?", $quoted));
			db_query("UPDATE ".db_prefix("itemclass")." SET " . $sets . " WHERE iclass=?", true, array(...$params, $class));
		} else {
			db_query("INSERT INTO ".db_prefix("itemclass")." (iclass," . implode(",", $quoted) . ") VALUES (?," . itemdat_editor_in($params) . ")", true, array($class, ...$params));
		}
		output("`^The rule for the class `&%s`^ was saved.`0`n`n", $class);
		itemdat_editor_classlist();
		break;

	case 'ruledel':
		if ($class === '') itemdat_editor_refuse(400, 'Invalid request. Nothing was changed.');
		resurrection_consume_action(itemdat_editor_class_scope("ruledel", $class), "rule");
		$back = itemdat_editor_url("class", array("class"=>$class));
		resurrection_staff_question(itemdat_editor_url("ruledel", array("class"=>$class)), 'Item Editor', translate_inline("Delete the rule for this class?"),
			$class, array(translate_inline("The rule is deleted for good. Without a rule the class is not used at all; its items stay.")),
			translate_inline("Delete the rule"), $back, array(itemdat_editor_class_scope("ruledel", $class), "rule"));
		db_query("DELETE FROM ".db_prefix("itemclass")." WHERE iclass=?", true, array($class));
		output("`^The rule for the class `&%s`^ was deleted.`0`n`n", $class);
		itemdat_editor_classlist();
		break;

	case 'classact':
		$scope = itemdat_editor_class_scope($state ? "classact" : "classdeact", $class);
		resurrection_consume_action($scope, (string)$state);
		db_query("UPDATE ".db_prefix('itemdat')." SET activate=? WHERE itemclass=?", true, array($state, $class));
		if ($state) output("`^Every item of the class `&%s`^ is now active.`0`n`n", $class);
		else output("`^Every item of the class `&%s`^ is now inactive.`0`n`n", $class);
		itemdat_editor_classlist();
		break;

	case 'classdel':
		$count = db_query("SELECT COUNT(*) AS c FROM ".db_prefix('itemdat')." WHERE itemclass=?", true, array($class));
		$total = (string)(int)($count[0]['c'] ?? 0);
		resurrection_consume_action(itemdat_editor_class_scope("classdel", $class), $total);
		resurrection_staff_question(itemdat_editor_url("classdel", array("class"=>$class)), 'Item Editor', translate_inline("Delete every item of this class?"),
			$class, array(sprintf_translate("All %s items of this class are deleted for good, the ones players own too.", $total)),
			translate_inline("Delete all items"), itemdat_editor_url(), array(itemdat_editor_class_scope("classdel", $class), $total));
		db_query("DELETE FROM ".db_prefix('itemdat')." WHERE itemclass=?", true, array($class));
		output("`^Every item of the class `&%s`^ was deleted.`0`n`n", $class);
		itemdat_editor_classlist();
		break;

	case 'itemact':
		resurrection_consume_action("itemdat_editor-itemact-" . $itemid, (string)$state);
		$row = itemdat_editor_item($itemid);
		if ($row === null) itemdat_editor_refuse(404, 'That item no longer exists. Nothing was changed.');
		db_query("UPDATE ".db_prefix('itemdat')." SET activate=? WHERE itemid=?", true, array($state, $itemid));
		itemdat_editor_itemlist((string)$row['itemclass'], $page);
		break;

	case 'itemdel':
		$row = itemdat_editor_item($itemid);
		if ($row === null) itemdat_editor_refuse(404, 'That item no longer exists. Nothing was changed.');
		$rowclass = (string)$row['itemclass'];
		resurrection_consume_action("itemdat_editor-itemdel-" . $itemid, (string)$itemid);
		resurrection_staff_question(itemdat_editor_url("itemdel", array("itemid"=>$itemid, "page"=>$page)), 'Item Editor', translate_inline("Delete this item?"),
			sprintf_translate("%s (ID %s)", full_sanitize((string)$row['itemname']), $itemid),
			array(translate_inline("The item is deleted for good, also from the player who owns it.")),
			translate_inline("Delete the item"), itemdat_editor_url("show", array("class"=>$rowclass, "page"=>$page)),
			array("itemdat_editor-itemdel-" . $itemid, (string)$itemid));
		db_query("DELETE FROM ".db_prefix('itemdat')." WHERE itemid=?", true, array($itemid));
		$left = db_query("SELECT COUNT(itemid) AS c FROM ".db_prefix('itemdat')." WHERE itemclass=?", true, array($rowclass));
		output("`^The item was deleted.`0`n`n");
		if ((int)($left[0]['c'] ?? 0) == 0) itemdat_editor_classlist();
		else itemdat_editor_itemlist($rowclass, $page);
		break;

	case 'show':
		itemdat_editor_itemlist($class, $page);
		break;

	case 'item':
		$row = itemdat_editor_item($itemid);
		if ($row === null) itemdat_editor_refuse(404, 'That item no longer exists.');
		$array = array_merge(itemdat_editor_item_layout(true), itemdat_editor_buff_layout(true), itemdat_editor_item_help());
		showform($array, itemdat_editor_item_data($row), true);
		$editurl = itemdat_editor_url("edit", array("itemid"=>$itemid));
		addnav("", $editurl);
		rawoutput("<p><a class='button' href=\"" . resurrection_admin_text($editurl) . "\">" . resurrection_admin_text(translate_inline("Edit")) . "</a></p>");
		addnav("I?Back to the item list", itemdat_editor_url("show", array("class"=>(string)$row['itemclass'], "page"=>$page)));
		addnav("K?Back to the class overview", itemdat_editor_url());
		break;

	case 'edit':
		$data = array();
		if ($class !== '') $data = array("itemclass"=>$class);
		if ($itemid > 0) {
			$row = itemdat_editor_item($itemid);
			if ($row === null) itemdat_editor_refuse(404, 'That item no longer exists.');
			$data = itemdat_editor_item_data($row);
		}
		$array = array_merge(itemdat_editor_item_layout(false), itemdat_editor_buff_layout(false), itemdat_editor_item_help());
		rawoutput(resurrection_content_form(itemdat_editor_url("save", array("itemid"=>$itemid)), "itemdat_editor-save", "item:" . $itemid));
		showform($array, $data);
		rawoutput("</form>");
		addnav("K?Back to the class overview", itemdat_editor_url());
		break;

	case 'class':
		if ($class === '') itemdat_editor_refuse(400, 'Invalid request. Nothing was changed.');
		$rows = db_query("SELECT * FROM ".db_prefix("itemclass")." WHERE iclass=?", true, array($class));
		// A class without a rule yet shows the table's defaults (the range boxes read every value).
		$defaults = array("dk"=>0, "buff"=>0, "rate"=>0, "pvp"=>0, "death"=>0, "trade"=>0, "dort"=>"", "loc"=>"", "mob"=>"",
			"mindk"=>0, "maxdk"=>0, "minlvl"=>0, "maxlvl"=>0, "nclass"=>"", "dv1"=>"0", "dv2"=>"0", "dv3"=>"0", "count"=>0, "ac"=>0, "act"=>0);
		$data = array_merge($defaults, $rows[0] ?? array(), array("iclass"=>$class));
		if (count($rows) > 0) {
			rawoutput(resurrection_admin_post(translate_inline("Delete rule"), itemdat_editor_url("ruledel", array("class"=>$class)),
				resurrection_action_fields(itemdat_editor_class_scope("ruledel", $class), "rule")));
		} else {
			output("`7This class has no rule yet. Its items are not used until it has one.`0`n");
		}
		rawoutput(resurrection_content_form(itemdat_editor_url("rulesave", array("class"=>$class)), itemdat_editor_class_scope("rulesave", $class), "rule"));
		showform(itemdat_editor_class_layout(), $data);
		rawoutput("</form>");
		addnav("K?Back to the class overview", itemdat_editor_url());
		break;

	default:
		itemdat_editor_classlist();
		break;
	}
	page_footer();
}
