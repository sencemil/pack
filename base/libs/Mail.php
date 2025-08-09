<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\Exception\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

class Mail extends PHPMailer
{
    public function __construct($exceptions, $body = '')
    {
        parent::__construct($exceptions);                        
        $this->isSMTP();        
        $this->Host = 'smtp.teknotolia.com';
        $this->Port = 587;
        $this->SMTPAuth = true;
        $this->Username = 'noreply@teknotolia.com';
        $this->Password = 'Ve3}Xj6{';
        $this->MsgHTML($body);
    }
    
    public function sendmail()
    {        
        $this->SetLanguage("tr", "phpmailer/language");       
        $this->CharSet = 'UTF-8';                
        $this->setFrom($this->Username,'Teknotolia.com');
        $r = parent::send();
        return $r;        
    }
}
