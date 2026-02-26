<?php 
$cf = "error";
require('.'.DIRECTORY_SEPARATOR.'system'.DIRECTORY_SEPARATOR.'boot.php');
class GPage extends DefaultPage{
        public function GPage(){
                parent::defaultpage();
                $this->layoutViewFile = "layout".DIRECTORY_SEPARATOR."form.phtml";
                $this->contentCssClass = "plus";
		$this->viewFile = "error.phtml";
	}
}
$p = new GPage();
$p->run();
?>