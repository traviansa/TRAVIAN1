<?php
require( '.' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR . 'boot.php' );
class GPage extends GamePage
{
        function GPage()
        {
                parent::gamepage();
                $this->contentCssClass  = "login";
                $this->contentCssClass2 = "manual";
                $this->viewFile = 'manual.phtml';
        }
}
        
$p = new GPage();
$p->run();
?>