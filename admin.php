<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends SecureGamePage
{
        function GPage(){
                parent::securegamepage();
                $this->viewFile = "admin.phtml";
                $this->contentCssClass = "cropfinder";
        }
        function load()
                {
           parent::load();
                }
}
$p = new GPage();
$p->run();
?>
