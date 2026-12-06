<?php

function intalign($align)
{
        $al = 0;
        if ($align < get_module_setting('evilalign','alignment'))
                $al = -1;
        if ($align > get_module_setting('goodalign','alignment'))
                $al = 1;
	return $al;
}

function valid_dk_atitle($title, $dks, $gender, $align, $race)
{
	$align = intalign($align);

$race='';
        $sql = "SELECT dk,male,female FROM " . db_prefix("atitles") .
                " WHERE dk <= $dks AND align=$align AND race='$race'ORDER by dk DESC";
        $res = db_query($sql);
        $d = -1;
        while ($row = db_fetch_assoc($res)) {
                if ($d == -1) $d = $row['dk'];
                // Only care about best dk rank for this person
                if ($row['dk'] != $d) break;
                if ($gender && ($row['female'] == $title)) return true;
                if (!$gender && ($row['male'] == $title)) return true;
        }
        return false;
}


function get_dk_atitle($dks, $gender, $align=false, $race=false)
{
        // $race is the race string value.  The title picker will try to
        // give the next highest title in the same 'race', but if it cannot it'll
        // default to a random one of the ones available for the required DK.

        // Figure out which dk value is the right one to use.. The one to use
        // is the closest one below or equal to the players dk number.
        // We will prefer the dk level from the same $race if we can, but if there
        // is a closer 'any' match, we will use that!

	$align = intalign($align);
        $aligndk = -1;
        if ($align !== false) {
                $sql = "SELECT max(dk) as dk FROM " . db_prefix("atitles") .
                        " WHERE dk<='$dks' and align=$align";
                $res = db_query($sql);
		$row = db_fetch_assoc($res);
		$aligndk = $row['dk'];
        }
// output_notl("align = %s aligndk = %s`n", $align, $aligndk);

        $racedk = -1;
        if ($race !== false) {
                $sql = "SELECT max(dk) as dk FROM " . db_prefix("atitles") .
                        " WHERE dk<='$dks' and race='$race'";
                $res = db_query($sql);
		$row = db_fetch_assoc($res);
		$racedk = $row['dk'];
        }

        $sql = "SELECT max(dk) as dk FROM " . db_prefix("atitles") .
                " WHERE dk<='$dks'";
        $res = db_query($sql);
        $row = db_fetch_assoc($res);
        $anydk = $row['dk'];

        $userace = "";
        $targetdk = $anydk;
//        if ($racedk >= $anydk) {
        if ($racedk != NULL && $race !== false) {
                $userace = "AND race='$race'";
                $targetdk = $racedk;
// output_notl("race %s targetdk %s`n", $race, $targetdk);
        } else {
		$userace = "AND race=''";
	}
        if ($aligndk != NULL && $align !== false) {
                $usealign = "AND align=$align";
                $targetdk = $aligndk;
// output_notl("align %s targetdk %s`n", $align, $targetdk);
        } else {
		$usealign = "AND align=0";
	}

        // Okay, we now have the right dk target to use, so select a title from
        // any titles available at that level.  We will praceer titles that
        // match the race if possible.
        $sql = "SELECT * FROM " . db_prefix("atitles") .
                " WHERE dk='$targetdk' $userace $usealign ORDER BY RAND(" .
                e_rand() . ") LIMIT 1";
        $res = db_query($sql);
	// Setup default titles, equal to the respective standard title
//        $row = array('male'=>'God', 'female'=>'Goddess');
	require_once('lib/titles.php');
        $row['male'] = get_dk_title($dks, SEX_MALE);
        $row['female'] = get_dk_title($dks, SEX_MALE);
        if (db_num_rows($res) != 0) {
                $row = db_fetch_assoc($res);
        }
        if ($gender == SEX_MALE)
                return $row['male'];
        else
                return $row['female'];
}

?>

