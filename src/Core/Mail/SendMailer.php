<?php

namespace Dzion\Core\Mail;

use Dzion\Core\Mail\Dto\MailConfigDto;
use Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

class SendMailer implements SendMailerInterface
{

    protected PHPMailer $mail;

    public function __construct(
        protected MailConfigDto $config,
    )
    {
        $this->init();
    }

    protected function init() : void {

        $mail = new PHPMailer(true);

        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        // $mail->isSendmail();
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->CharSet = 'UTF-8';
        $mail->Host       = $this->config->host;
        $mail->Username   = $this->config->username;
        $mail->Password   = $this->config->password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->SMTPAuth   = true;
        $mail->Port       = 465;
        $mail->setFrom($this->config->username, $this->config->fromName);
        $this->mail = $mail;

    }

    public function setBody(mixed $data, string $subject = '', string $altBody = '') : self {

        $this->mail->Body    = $data;
        $this->mail->Subject = $subject;
        $this->mail->AltBody = $altBody;
        $this->mail->isHTML(false);

        return $this;
    }

    public function setBodyHtml(mixed $data, string $subject = '', string $altBody = '') : self {

        $this->mail->msgHTML($data);
        $this->mail->Subject = $subject;
        $this->mail->AltBody = $altBody;
        $this->mail->isHTML(true);

        return $this;
    }

    public function send(string $mail, string $name = '') : mixed {

        $this->mail->addAddress($mail, $name);     //Add a recipient

        // Attachments
        // $mail->addAttachment(__DIR__ . '/image.jpg', 'new.jpg');    //Optional name

        $status = false;

        try {

            $status = $this->mail->send();

        } catch (Exception $exception) {

        }

        return $status;
    }

}
