<?php namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail;
    public $fromName;
    public $recipients;

    public $protocol   = 'smtp';
    public $SMTPHost;
    public $SMTPUser;
    public $SMTPPass;
    public $SMTPPort   = 587;
    public $SMTPCrypto = 'tls';

    public $mailType   = 'html';
    public $charset    = 'utf-8';
    public $wordWrap   = true;

    public function __construct()
    {
        parent::__construct();

        $this->protocol   = env('email.protocol', $this->protocol);
        $this->SMTPHost   = env('email.SMTPHost');
        $this->SMTPUser   = env('email.SMTPUser');
        $this->SMTPPass   = env('email.SMTPPass');
        $this->SMTPPort = (int) env('email.SMTPPort', $this->SMTPPort);
        $this->SMTPCrypto = env('email.SMTPCrypto', $this->SMTPCrypto);

        $this->fromEmail  = env('email.fromEmail');
        $this->fromName   = env('email.fromName');
    }
}
