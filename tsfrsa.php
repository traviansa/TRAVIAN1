<?php
###################################################################
##ÇáäÓÎÉ Êã ÈÑãÌÊåÇ ãä ÞÈá ÏÑÇÌæä áÔÑßÉ ÏÇíÑßÊ 4 áíäß æáÇ íÍÞ áÇÍÏ ##
## ÇáãÊÇÌÑÉ ÈåÇ Çæ ÈíÚåÇ ÇááÇ ÚäÏ ÇáÑÌæÚ Çáì ÇáÔÑßÉ Úä ØÑíÞ ÓßÇíÈ ##
## 		SkyPe:- Dir4link.com Or Phone:- +201114476105			 ##
###################################################################
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends SecureGamePage
{
        function GPage(){
                parent::securegamepage();
                $this->viewFile = "transferr.phtml";
                $this->contentCssClass = "plus";
        }
        function load()
                {
           parent::load();

                }
}
$p = new GPage();
$p->run();
?>
