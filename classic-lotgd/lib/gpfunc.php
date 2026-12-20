<?php

function gpfunc_getLevel($exp) {
  $n = 1;
  for ($i = 2; $i <= 999; $i++) {
    if (($exp >= $n) && ($exp < ($i*$i*$i)))
      return $i-1;
    $n = $i*$i*$i;
  }
}

function gpfunc_getLevelExp($exp) {
  $n = 1;
  for ($i = 2; $i <= 999; $i++) {
    if (($exp >= $n) && ($exp < ($i*$i*$i)))
      return $i-1;
    $n = $i*$i*$i;
  }
}

function gpfunc_getExp($exp,$level) {
  $level++;
  return $exp."/".($level*$level*$level);
}

function gpfunc_getItemExp($itemlvl) {
  return $itemlvl * 2;
}

?>