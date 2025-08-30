<?php

namespace App\Helpers;

class MailEntrada 
{

    private $connect_to;
    private $connection;
    private $user;
    private $password;
    private $emails;
    private $unseen;
    private $constring;
    
    public function __construct($connect_to, $user, $password)
    {
        $this->connect_to = $connect_to;
        $this->user = $user;
        $this->password = $password;

        $this->connection = imap_open("{".$connect_to."}", $user, $password) or die("Can't connect to '$connect_to': " . imap_last_error());
        $this->constring = sprintf("{%s}",$connect_to);
        $this->emails = imap_search($this->connection,'ALL');
        $this->unseen = imap_search($this->connection,'UNSEEN');

        rsort($this->emails);
    }

    public function getMensajes()
    {
        return imap_search($this->connection, 'ALL');
    }

    public function getMensajesDesedeFecha($mailbox, $fecha)
    {
        imap_reopen($this->connection, $this->constring.$mailbox);
        return imap_search($this->connection, 'ON "'.$fecha.'"');
    }
    
    public function getMailsBox($mailbox = 'INBOX'){
        imap_reopen($this->connection, $this->constring.$mailbox);
        return imap_search($this->connection, 'ALL');
    }

    public function bandejas(){
        //Read the list of mailboxes, returning detailed information on each one
        return imap_getmailboxes($this->connection, "{antileo.cl}", "*");
    }

    public function savebody($archivo, $number, $encoding, $part)
    {
        $archivo = storage_path('app/'.$archivo);

        $filePointer = fopen($archivo, 'w');

        //dd($filePointer);
        switch ($encoding) {
            case 3: //base64
                $streamFilter = stream_filter_append($filePointer, 'convert.base64-decode', STREAM_FILTER_WRITE);
                //$streamFilter = base64_encode($filePointer);
                break;
            case 4: //quoted-printable
                $streamFilter = stream_filter_append($filePointer, 'convert.quoted-printable-decode', STREAM_FILTER_WRITE);
                break;
            default:
                $streamFilter = null;
        }
        imap_savebody($this->connection, $filePointer, $number, $part, FT_UID);
        fclose($filePointer);
        if ($streamFilter) {
            stream_filter_remove($streamFilter);
        }
        //return imap_base64(imap_savebody($this->connection, $archivo, $number, "1.2"));
        return array("status" => "success", "path" => $archivo);
    }

    public function mensajeEstructura($number)
    {
        $msg_structure = imap_fetchstructure($this->connection, $number);

        return $msg_structure;
    }


    public function header($number)
    {
        return imap_headerinfo($this->connection, $number);
    }

    public function email($number)
    {
        $email = imap_fetch_overview($this->connection, $number, 0);
        return $email;//[0]
    }
    
    public function getBody($number)
    {
            $msj = imap_fetchbody($this->connection, $number, "1.2");
            return $this->decode_qprint($msj);
    }

    public function getBody3($number)
    {
            $msj = imap_fetchbody($this->connection, $number, "3");
            return ($msj);
    }

    public function message($number, $num)
    {
            $info = imap_fetchstructure($this->connection, $number, 0);
    
            if($info->encoding == 3){
                $message = base64_decode(imap_fetchbody($this->connection, $number, $num));
            }
            elseif($info->encoding == 4){
                $message = imap_qprint(imap_fetchbody($this->connection, $number, $num));
            }
            else
            {
                $message = imap_fetchbody($this->connection, $number, $num);
            }
            return $message;
    }
    
    public function __destruct()
    {
        imap_close($this->connection);
    }
    
    public function __get($var)
    {
        $temp = strtolower($var);
        if (property_exists('mail_reader', $temp))
        {
            return $this->$temp;
        }
        return NULL;
    }
    
    /*Funcion para decodificar los mensajes*/
    function decode_qprint($str)
    {
        $str = preg_replace("/\=([A-F][A-F0-9])/","%$1",$str);
        $str = urldecode($str);
        //$str = utf8_encode($str);
        $str = mb_convert_encoding($str, 'UTF-8');
        return $str;
    }

}