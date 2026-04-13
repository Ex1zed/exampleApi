<?php
    require 'core.php';
    require 'connect.php';

    function test($db){
        $alive = getUsers($db); 
        json_decode($db);
        if(!json_last_error()){
            return array('message'=>'json');
        } 
        if(json_last_error()) {
            return array('message'=>'не json');
        }
    }
    print_r(test($db));