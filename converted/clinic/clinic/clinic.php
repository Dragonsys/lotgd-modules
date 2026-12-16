<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/** The three ingredients asked for now, as the names stored. */
function clinic_targets(): array {
        $t = array();
        foreach (array("target1","target2","target3") as $key) $t[] = (string)get_module_pref($key, "clinic");
        return $t;
}

function clinic_context(string $op): string {
        global $session;
        return (string)$session['user']['acctid'].":".$op.":".(int)get_module_setting("cost", "clinic").":".
                (int)get_module_setting("gold", "clinic").":".(int)get_module_setting("gems", "clinic").":".implode("|", clinic_targets());
}

/** A button in a POST form with the game's one-use token; one token scope for each op. */
function clinic_form(string $op, string $label, bool $primary = true): string {
        return resurrection_content_form("runmodule.php?module=clinic&op=".$op, "clinic-".$op, clinic_context($op))
                . "<button class='".resurrection_button_class($primary)."'>".htmlspecialchars(full_sanitize($label), ENT_QUOTES, 'UTF-8')."</button></form>";
}

/** The page's header lines. */
function clinic_head(){
        $clinicname = (string)get_module_setting("clinicname", "clinic");
        $loc = (string)get_module_setting("aploc", "clinic");
        page_header("%s", color_sanitize($clinicname));
        output("`#`n`n`c`b%s %s`b`c",$loc,$clinicname);
}

/** The apothecary's pages: the front room, the visit, the ingredients handed over, the elixir and the pouch. */
function clinic_main(){
        global $session;
        require_once("lib/http.php");
        require_once("lib/content_editor.php");
        require_once("lib/player_mutation.php");
        require_once("lib/villagenav.php");
        $op = (string)httpget("op");
        $post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
        $home = "runmodule.php?module=clinic";
        $cost = (int)get_module_setting("cost", "clinic");
        $gold = max(0, (int)get_module_setting("gold", "clinic"));
        $gems = max(0, (int)get_module_setting("gems", "clinic"));
        $cure = (int)get_module_setting("cure", "clinic");
        $ingredients = clinic_ingredients();
        // 1.1.2 charged and cured on the GET of op=check and op=drink. Both are POSTs now, with a one-use token each.
        if (($op == "check" || $op == "drink") && !$post) $op = "";
        if ($op != "check" && $op != "drink" && $op != "give" && $op != "pouch") $op = "";

        $checked = null;   // what a visit found out, once paid for
        $drank = false;
        if ($op == "check") {
                $refusal = "You did not see the apothecary. Nothing was changed.";
                resurrection_consume_action("clinic-check", clinic_context("check"));
                try {
                        $checked = resurrection_player_mutation(function () use ($cost, $gold, $gems, $cure, $ingredients) {
                                global $session;
                                $uid = (int)$session['user']['acctid'];
                                db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
                                        true, array("clinic", $uid));
                                unset($GLOBALS['module_prefs'][$uid]['clinic']);
                                if (!(int)get_module_pref("sick", "clinic")) throw new DomainException('Healthy.');
                                // Only the money the visit is priced in is asked for (1.1.2 wanted the gold and the gems
                                // whichever the visit cost).
                                $needgold = ($cost == 0 || $cost == 2) ? $gold : 0;
                                $needgems = ($cost == 1 || $cost == 2) ? $gems : 0;
                                if ((int)$session['user']['gold'] < $needgold || (int)$session['user']['gems'] < $needgems) throw new DomainException('Too poor.');
                                $session['user']['gold'] = (int)$session['user']['gold'] - $needgold;
                                $session['user']['gems'] = (int)$session['user']['gems'] - $needgems;
                                $what = (string)get_module_pref("what", "clinic");
                                $found = array("what"=>$what, "targets"=>array(), "have"=>array());
                                if ($cure == 1) {
                                        // Three different ingredients, chosen with the game's own random numbers.
                                        $picked = array();
                                        while (count($picked) < 3) {
                                                $number = e_rand(1,16);
                                                if (!in_array($number, $picked, true)) $picked[] = $number;
                                        }
                                        foreach ($picked as $i => $number) {
                                                set_module_pref("target".($i+1), $ingredients[$number], "clinic");
                                                $found['targets'][] = $ingredients[$number];
                                                if ((int)get_module_pref("amount".$number, "clinic") > 0) $found['have'][] = $ingredients[$number];
                                        }
                                        set_module_pref("got", clinic_got(), "clinic");
                                } else {
                                        clinic_stripbuff($what);
                                        set_module_pref("sick",0,"clinic");
                                        clear_module_pref("what","clinic");
                                        clear_module_pref("daysleft","clinic");
                                }
                                return $found;
                        });
                } catch (DomainException $error) {
                        if ($error->getMessage() === 'Too poor.') {
                                $checked = array("poor"=>true);
                        } else {
                                resurrection_refuse_page(409, $refusal, "Apothecary", $refusal, array("Return to the apothecary", $home));
                        }
                }
        } elseif ($op == "drink") {
                $refusal = "You did not drink the elixir. Nothing was changed.";
                resurrection_consume_action("clinic-drink", clinic_context("drink"));
                try {
                        resurrection_player_mutation(function () use ($ingredients) {
                                global $session;
                                $uid = (int)$session['user']['acctid'];
                                db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
                                        true, array("clinic", $uid));
                                unset($GLOBALS['module_prefs'][$uid]['clinic']);
                                // The three ingredients must really be in the pouch: 1.1.2 took one of each away even when
                                // there was none (the count went below zero).
                                if (!(int)get_module_pref("sick", "clinic") || clinic_got() != 3) throw new DomainException('Not ready.');
                                clinic_stripbuff((string)get_module_pref("what", "clinic"));
                                foreach (clinic_targets() as $name) {
                                        $number = array_search($name, $ingredients, true);
                                        if ($number !== false) {
                                                set_module_pref("amount".$number, max(0, (int)get_module_pref("amount".$number, "clinic") - 1), "clinic");
                                        }
                                }
                                clinic_curedone();
                        });
                        $drank = true;
                } catch (DomainException $error) {
                        resurrection_refuse_page(409, $refusal, "Apothecary", $refusal, array("Return to the apothecary", $home));
                }
        }

        $sick = (int)get_module_pref("sick", "clinic");
        $got = clinic_got();

        if ($op == "pouch"){
                popup_header("Ingredients inventory");
                output("`0The Ingredients in your pouch are:`n`n");
                foreach ($ingredients as $number => $name) {
                        $amount = (int)get_module_pref("amount".$number, "clinic");
                        if ($amount > 0) output("`^%s - `@%s `n",$name,$amount);
                }
                if ($sick == 1 && $cure == 1 && trim((string)get_module_pref("target1", "clinic")) !== "") {
                        $t = clinic_targets();
                        output("Ingredients needed for cure:`n `#%s`n %s`n %s",$t[0],$t[1],$t[2]);
                }
                popup_footer();
        }
        elseif ($op == "check"){
                clinic_head();
                if (!empty($checked['poor'])){
                        output("Sorry, you don't seem to have enough for this visit!");
                }else{
                        output("You enter a private room, and told to take a seat. You are then put through various tests(some of them you prefer not to remember...ever).`n`n After what seems like hours, you find out that you have %s.`n`n",$checked['what']);
                        if ($cure == 1){
                                output("You are also told that because the ingredients for the medicine you need is running low, you need to find these ingredients in the forest and bring them back here to be cured: ");
                                foreach ($checked['targets'] as $name) output("`c`n`@ %s`n`n`c",$name);
                                foreach ($checked['have'] as $name) output("`n`nYou've already got %s!`n",$name);
                        }elseif ($cure == 0){
                                output("You are given a vial with a very nasty smelling liquid in it. You plug your nose, and hold your breath and...down the hatch! `n`nYou manage to swallow the vile concoction without gagging, and you feel great!");
                        }
                }
                addnav("Back","runmodule.php?module=clinic");
                villagenav();
                page_footer();
        }
        elseif ($op == "give" && $sick == 1 && $got == 3){
                page_header("Giving Ingredients");
                output("You hand over the ingredients you found and take a seat to wait for the elixir to be made.`n`nYou wait..`n`n.....and wait..`n`n..........and wait..`n`n................and wait..`n`n Finally you are brought a vile smelling liquid to drink.");
                // 1.1.2: addnav("Drink Elixir", ...&op=drink), a GET that cured the player and took the ingredients.
                rawoutput("<br>".clinic_form("drink", translate_inline("Drink Elixir")));
                page_footer();
        }
        elseif ($drank){
                page_header("Drink Elixir");
                output("`n`n You plug your nose, and hold your breath and...down the hatch! `n`nYou manage to swallow the vile concoction without gagging, and you feel great!");
                villagenav();
                page_footer();
        }
        else{
                clinic_head();
                //Thanks Kala for the entrance description! :)
                output("You walk into a musty, dank room, there are many herbs and various items hanging from the ceilings, in pots and jars, littering the shelves.`n  You decide not to look closer upon spying something that looks suspiciously like a Goblins shrunken head.");
                output("`nA slight change in the rooms air, makes you turn to be confronted with an aged man, he looks you up and down before rasping out..`n \"Welcome to my small Apothecary, perhaps you have an appointment?\"`n He shakes his head slightly before continueing \"No you don't, well as I'm not very busy today, step through and I'll take a look at you.\" `n A small smile appears on his lips as he utters \"For a small fee of course\"");
                output("`nYou eye the curtain he is holding open for you, trying to see through the dimness beyond, shrugging you make your mind up");
                if($sick == 0){
                        output("`n`n`^You feel healthy enough that getting checked would be a waste of money");
                }else{
                        if ($got >0 && $got <= 2){
                                $need = (3-$got);
                                output("`n`n`^You still need %s more ingredients!",$need);
                        }elseif ($got <= 0){
                                if ($cost == 0) $label = sprintf_translate("Go Through the curtain (`^%s gold`0)",$gold);
                                elseif ($cost == 1) $label = sprintf_translate("Go Through the curtain (`^%s gems`0)",$gems);
                                else $label = sprintf_translate("Go Through the curtain (`^%s gems and %s gold)",$gems,$gold);
                                // 1.1.2: addnav(..., "...&op=check"), a GET that took the fee.
                                rawoutput("<br>".clinic_form("check", $label));
                        }elseif ($got == 3){
                                addnav("Give your Ingredients","runmodule.php?module=clinic&op=give");
                        }
                }
                villagenav();
                page_footer();
        }
}
