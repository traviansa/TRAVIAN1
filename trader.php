<?php
require(".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php");
class GPage extends ProcessVillagePage{


        public function GPage(){
                parent::processvillagepage( );
                $this->viewFile = "trader.phtml";
                $this->contentCssClass = "messages";
        }
		
		
       

}
$p = new GPage();
$p->run();

?>
