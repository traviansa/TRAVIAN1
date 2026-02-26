<?php 
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require('.'.DIRECTORY_SEPARATOR.'system'.DIRECTORY_SEPARATOR.'boot.php');
class GPage extends DefaultPage{
        public function GPage(){
                parent::defaultpage();
		$this->viewFile = "404.phtml";
                $this->layoutViewFile = "layout".DIRECTORY_SEPARATOR."form.phtml";
                $this->contentCssClass = "login";
	}
}
$p = new GPage();
$p->run();
?>