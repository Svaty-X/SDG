<?php
// Generation of font definition file for tutorial 7
require('../makefont/makefont.php');

MakeFont('corbelb.ttf', 'ISO-8859-2');
MakeFont('corbeli.ttf', 'ISO-8859-2');
MakeFont('corbell.ttf', 'ISO-8859-2');
MakeFont('corbelli.ttf', 'ISO-8859-2');
MakeFont('corbelz.ttf', 'ISO-8859-2');

/**function trn($text)
{
   $t = iconv("UTF-8", "ISO-8859-2//TRANSLIT", $text);
   return $t;
} */


?>