<?php

class Logger
{
    public static function write_log($user,$logs)
    {
        $txt=['ad_userid'=>$user['ad_userid'],
              'userName'=>$user['userName'],
              'user_level'=>$user['user_level'],
              'userProcess'=>$logs['userProcess']
             ];
        $log=['json_process'=>json_encode($txt,true)];       
        $db= new Database(DB_TYPE, DB_HOST, DB_NAME, DB_USER, DB_PASS);
        $db->insert('tbl_ad_user_log',$log);
    }
    
}