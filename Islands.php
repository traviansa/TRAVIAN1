<?php
################################
# Coded By aboturky            #
# Skype : abooturky            #
# Email : abooturky@hotmail.com#
################################
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends SecureGamePage
{
        function GPage(){
                parent::securegamepage();
                $this->viewFile = "Islands.phtml";
                $this->contentCssClass = "forum";
        }
        function load()
                {
           parent::load();
                }
}
$p = new GPage();
$p->run();
?>