<?php
################################
# Coded By Abo Allan           #
# phone : 00962780094101       #
################################
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");

class GPage extends SecureGamePage

{



        function GPage(){

                parent::securegamepage();

                $this->viewFile = "InfiniteAccounts.phtml";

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