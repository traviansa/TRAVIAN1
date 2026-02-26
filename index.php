<?php
require( '.' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR . 'boot.php' );
require_once(MODEL_PATH."index.php");
class GPage extends GamePage
{
        function GPage()
        {
                parent::gamepage();
                $this->contentCssClass  = "login";
                $this->contentCssClass2 = "index";
                $this->viewFile = 'index.phtml';
        }

        public function load()
        {
			$m = new IndexModel();
			$this->data = $m->getIndexSummary();
        }
}
        
$p = new GPage();
$p->run();
?>