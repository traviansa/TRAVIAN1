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
                $this->viewFile = "fourm.phtml";
if (isset($_GET['shows']) or isset($_GET['newtopic']) or isset($_GET['newforum'])) {
                $this->contentCssClass = "forum";
}else{
                $this->contentCssClass = "plus";
}
        }
        function load()
                {
           parent::load();
		   if ( $this->dataGame['blocked_time'] > time() ){
$this->redirect ('banned.php');
return null;
}
                }
}
$p = new GPage();
$p->run();
?>
