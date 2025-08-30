<?php

namespace App\Http\Controllers;

use App\Models\AlodeskLlamada;
use App\Models\App;
use Illuminate\Http\Request;

class AloDeskController extends Controller
{
    public $token;

    public function __construct()
    {
        $this->token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzaWQiOjExMTU2LCJlbXByZXNhc0lkIjoxMCwicHJpdmlsZWdpb3MiOlsiY2Fzb3MiLCJzdXBlcnZpc2lvbiIsImxsYW1hZGFzIiwibGxhbWFyIiwiYWxlcnRhcyIsImNvbnRhY3RvcyIsImF1ZGlvcyIsInJlcG9ydGRvd25sb2FkIiwiY2hlY2tiYW4iXSwiaWQiOjE2NiwiaWF0IjoxNzM5NDU5NDM0fQ.mjRa_HXDOOl1GPD7B0vfv3k3zvvzky_eQO5vNjfZ8U0';
    }

    public function getReporteLlamadas($type, $startDate, $endDate, $sentido, $filter, $callType, $page, $pageSize, $order)
    {

        $apps = App::where("apps.key", "=", "alodesk-codigos-agentes")->first();
        $codigosAgentesAlodesk = explode(",", $apps->valor);

        if(count($codigosAgentesAlodesk) > 0)
        {

            $url  = "https://18.alodesk.io:28080/api/llamadas/?";
            $url .= "type=$type";
            $url .= "&startDate=$startDate";
            $url .= "&endDate=$endDate";
            $url .= "&sentido=$sentido";
            $url .= "&filter=$filter";
            $url .= "&callType=$callType";
            $url .= "&page=$page";
            $url .= "&pageSize=$pageSize";
            $url .= "&order=$order";

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            $headers = [];
            $headers[] = 'Content-Type:application/json';
            $headers[] = "Authorization: Bearer ".$this->token;
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            $result = curl_exec($curl);
            curl_close($curl);

            $datos = json_decode($result, true);
        
            $estados = [
                            'NO ANSWER' => 'No Contestada', 
                            'ANSWERED' => 'Contestada', 
                            'ABANDON' => 'Abandonada',
                            'COMPLETECALLER' => 'Atendida',
                            'COMPLETEAGENT' => 'Atendida',
                        ];
        
            foreach($datos as $dato)
            {
                $type = $dato['type'];// "out"
                $kind = $dato['kind'];// "direct"
                $uniqueid = $dato['uniqueid'];//"1738702365.11367"
                $timestamp = \Carbon\Carbon::parse($dato['timestamp'])->setTimezone('America/Santiago')->toDateTimeString();//"2025-02-04T20:53:17.000Z"
                $calldate = \Carbon\Carbon::parse($dato['calldate'])->setTimezone('America/Santiago')->toDateTimeString();
                $queue = $dato['queue'];//
                $cs_agent = $dato['cs_agent'];//"K-LEU Supervisor"
                $pending = $dato['pending'];//
                $descr = $dato['descr'];//
                $callerId = $dato['callerId'];// "966275800"
                $callerName = $dato['callerName'];//
                $organizacion = $dato['organizacion'];//
                $count = $dato['count'];//
                $status = $dato['status'];// "NO ANSWER"
                $originalPosition = $dato['originalPosition'];//
                $position = $dato['position'];// "1"
                $clasification = $dato['clasification'];//
                $holdtime = $dato['holdtime'];//
                $callduration = $dato['callduration'];//
                $record = $dato['record'];//
                $recordingfile = $dato['recordingfile'];// "0"
                $agent = $dato['agent'];//"K-LEU Supervisor"
                $id_usuario = $dato['id_usuario'];//
                $id_leads = $dato['id_leads'];//
                $leadStatus = $dato['leadStatus'];//
                $leadOwner = $dato['leadOwner'];//
                $leadId = $dato['leadId'];//
                $hasData = $dato['hasData'];//= 0
                $estado = (!array_key_exists($status, $estados)) ? NULL : $estados[$status];
                
                $insert['type'] = $type;
                $insert['kind'] = $kind;
                $insert['uniqueid'] = $uniqueid;
                $insert['timestamp'] = $timestamp;
                $insert['calldate'] = $calldate;
                $insert['queue'] = $queue;
                $insert['cs_agent'] = $cs_agent;
                $insert['pending'] = $pending;
                $insert['descr'] = $descr;
                $insert['callerId'] = $callerId;
                $insert['callerName'] = $callerName;
                $insert['organizacion'] = $organizacion;
                $insert['count'] = $count;
                $insert['status'] = $status;
                $insert['originalPosition'] = $originalPosition;
                $insert['position'] = $position;
                $insert['clasification'] = $clasification;
                $insert['holdtime'] = $holdtime;
                $insert['callduration'] = $callduration;
                $insert['record'] = $record;
                $insert['recordingfile'] = $recordingfile;
                $insert['agent'] = $agent;
                $insert['id_usuario'] = $id_usuario;
                $insert['id_leads'] = $id_leads;
                $insert['leadStatus'] = $leadStatus;
                $insert['leadOwner'] = $leadOwner;
                $insert['leadId'] = $leadId;
                $insert['hasData'] = $hasData;
                $insert['estado'] = $estado;

                if(($estado != NULL) && (in_array($agent, $codigosAgentesAlodesk)))
                {
                    AlodeskLlamada::createAloDeskLlamada($insert);
                }
        
            }
        }
    }
}