<?php
//string functions
#1
$a='HELLO';
$b=strtolower($a);
echo $b.'<br>';

#2
$a='hello';
$b=strtoupper($b);
echo $b.'<br>';

#3
$a="i love smit";
$b=ucwords($a);
echo $b.'<br>';

#4
$a='i love smit';
$b=str_word_count($a);
echo $b.'<br>';

#5
$a='hello';
$b=strrev($a);
echo $b.'<br>';

#6
$a='hello';
$b=strlen($a);
echo $b.'<br>';

#7
$a='hello';
$b=strrev($a);
echo $b.'<br>';

#8
$a='i love php';
$b=strpos($a,'l');
echo $b.'<br>';

#9
$a='i love php';
$b=strstr($a,'l');
echo $b.'<br>';

#10
$a='i love php';
$b=str_replace('php','python',$a);
echo $b.'<br>';

#11
$a='programming';
$b=substr($a,0,7);
echo $b.'<br>';

#12
$a='program';
$c='program';
$b=strcmp($a,$c);
echo $b.'<br>';

#13
$a='PROGRAM';
$c='program';
$b=strcasecmp($a,$c);
echo $b.'<br>';

#14
$a='prolog';
$c='program';
$b=strncmp($a,$c,3);
echo $b.'<br>';


#mathfunctiom

#1
echo rand().'<br>';
echo rand(1,10).'<br>';

#2
echo round(3.4).'<br>';

#3
echo abs(-10).'<br>';

#4
echo floor(3.9).'<br>';

#5
echo ceil(5.1).'<br>';

#6
echo sqrt(25).'<br>';

#7
echo max(10,20,30,90,70).'<br>';

#8
echo min(10,20,30,50,5).'<br>';

#9
echo pow(2,3).'<br>';

?>