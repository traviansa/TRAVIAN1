<?php
##############################
##    Coded By Alabhawi     ##
##    Skype :  Alabhawi     ##
##    Phone : 0551602924    ##
##############################
require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
class GPage extends DefaultPage
{
    public function GPage( )
    {
        parent::DefaultPage( );
        $this->viewFile = "d3m.phtml";
	    $this->layoutViewFile = "layout".DIRECTORY_SEPARATOR."form.phtml";
        $this->contentCssClass  = "support";
        $this->contentCssClass2 = "support";
    }
    public function load( )
    {

        $basic_title = array('general_querstions', 'i_can_not_login', 'i_can_not_register');
        $ip          = WebHelper::getclientip( );
        if ( $this->isPost() )
        {
            $name     = trim( $_POST['name'] );
            $email    = trim( $_POST['email'] );
            $title    = trim( $_POST['title'] );
            $message  = trim( $_POST['message'] );


            $url            = 'https://www.google.com/recaptcha/api/siteverify?secret=6LehIR4TAAAAAEnNP9CsnlpQViRCyghJqCjQDS8H&response='. $_POST['g-recaptcha-response'] .'&remoteip='. $_SERVER['REMOTE_ADDR'];
            $captcha_verify = json_decode(file_get_contents($url));
            if($captcha_verify->success != 1)
            {
                $this->err[4] = 'يرجى التحقق من الكبتشا';
                return;
            }

            if($name == '')
            {
                $this->err[0] = 'يرجى كتابة اسم المستخدم';
                return;
            }
            if(strlen( $name ) < 3)
            {
                $this->err[0] = 'اسم المستخدم قصير جداً';
                return;
            }
            if (strlen($name) > 100)
            {
                $this->err[0] = 'اسم المستخدم طويل جداً';
                return;
            }
            if(!preg_match("~^[a-z0-9\-'\s\p{Arabic}]{1,60}$~iu", $name))
            {
                $this->err[0] = 'اسم المستخدم غير صحيح';
                return;
            }

            if($email == '')
            {
                $this->err[1] = 'يرجى كتابة الايميل';
                return;
            }
            if(!preg_match( "/^[^@]+@[a-zA-Z0-9._-]+\\.[a-zA-Z]+\$/", $email ))
            {
                $this->err[1] = 'الايميل غير صحيح';
                return;  
            }

            if(!in_array($title, $basic_title))
            {
                $this->err[2] = 'يرجى اختيار التصنيف بشكل صحيح';
                return;
            }

            if($message == '')
            {
                $this->err[3] = 'يرجى كتابة الرسالة';
                return;
            }
            if(strlen( $message ) < 20)
            {
                $this->err[3] = 'الرسالة قصيرة جداً';
                return;
            }
            if (strlen($message) > 5000)
            {
                $this->err[3] = 'الرسالة طويلة جداً';
                return;
            }

            $this->success = true;
            require_once MODEL_PATH."msg.php";
            $m             = new MessageModel( );
            $subject       = $title;
            $message       = $message .'

اسم المستخدم: '. $name .'
الايميل: '. $email .'
الاي بي: '. $ip;
            $m->sendMessage( 1, 'الدعم', 1, 'الدعم', $subject, $message );
        }
    }
}
$p = new GPage( );
$p->run( );
?>
