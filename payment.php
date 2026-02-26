<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends PopupPage
{
    public $requestPaymentProvider = FALSE;
    public $providerType = "";
    public $package = NULL;
    public $payment = NULL;
    public $secureId = NULL;
    public $Domain = NULL;
    public $gold = NULL;
    public function GPage()
    {
        parent::popuppage();
$this->contentCssClass = 'payment';
        $this->viewFile = "payment.phtml";
    }



 public function load()
    {
        parent::load();
        $this->Domain = webhelper::getbaseurl();
        if ( isset( $_GET['p'], $_GET['pg'] ) )
        {
            $this->providerType = trim( $_GET['p'] );
            $this->packageIndex = trim( $_GET['pg'] );
            if ( isset( $this->appConfig['plus']['payments'][$this->providerType], $this->appConfig['plus']['packages'][$this->packageIndex] ) )
            {
                $this->title = sprintf( payment_loading." %s ...", $this->appConfig['plus']['payments'][$this->providerType]['name'] );
                $this->package = $this->appConfig['plus']['packages'][$this->packageIndex];
                $this->payment = $this->appConfig['plus']['payments'][$this->providerType];
				
				$this->pg_name = $this->appConfig['plus']['payments'][$this->providerType]['pg_name'];
				$this->pg_serviceid = $this->appConfig['plus']['payments'][$this->providerType]['pg_serviceid'];
				$this->pg_serviceid = $this->appConfig['plus']['payments'][$this->providerType]['pg_serviceid'];
				$this->pg_return_url = $this->appConfig['plus']['payments'][$this->providerType]['pg_return_url'];
				$this->pg_cancel_url = $this->appConfig['plus']['payments'][$this->providerType]['pg_cancel_url'];
				///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
				/*$this->title = sprintf( payment_loading." %s ...", $this->appConfig['plus']['payments'][$this->providerType]['name'] );
                $this->package = $this->appConfig['plus']['packages_G'][$this->packageIndex];
                $this->payment = $this->appConfig['plus']['payments'][$this->providerType];
				
				$this->pg_name = $this->appConfig['plus']['payments'][$this->providerType]['pg_name'];
				$this->pg_serviceid = $this->appConfig['plus']['payments'][$this->providerType]['pg_serviceid'];
				$this->pg_serviceid = $this->appConfig['plus']['payments'][$this->providerType]['pg_serviceid'];
				$this->pg_return_url = $this->appConfig['plus']['payments'][$this->providerType]['pg_return_url'];
				$this->pg_cancel_url = $this->appConfig['plus']['payments'][$this->providerType]['pg_cancel_url'];*/
				

$this->requestPaymentProvider = isset( $_GET['c'] );
                if ( $this->requestPaymentProvider )
                {
                    $this->layoutViewFile = NULL;
                    $this->secureId = base64_encode( $this->player->playerId );
                }
            }
            else
            {
                echo "<script type=\"text/javascript\">self.close();</script>";
            }
        }
    }

}

$p = new GPage();
$p->run();
?>
