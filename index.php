<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Max-Age: 3600");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: PUT, POST, GET, DELETE, PATCH");
    header("Content-type: application/json; charset=utf-8");

    require 'connect.php';
    require 'core.php'; 
 
    $method = $_SERVER['REQUEST_METHOD']; 
    $rout = $_GET['rout'] ?? '';
    
    $params = explode('/', $rout);

    $type = $params[0];
    $id = $params[1] ?? '';

    //реализуйте у себя первый IF (его суть в том чтоб обратиться к бд забрать всю инфу из одной талицы или эе забрать 1 строку из таблицы по определнному критерию)
    if($method === "GET"){ 
        if($type === "users"){
            if(!empty($id)){
                getUser($db, $id);
            }
            else{
                getUsers($db);
            }
        }
    }

    if($method === "POST"){
        if($type === "send"){
            addUser($db, $_POST);
        }
    }
    if($method === "PATCH"){
        if($type === "update"){
            if(!empty($id)){
                $data = json_decode(file_get_contents('php://input'));
                updateUser($db, $id, $data);
            }
        }
    }
    if($method === "DELETE"){
        if($type === "delete"){
            if(!empty($id)){
                deleteUser($db, $id);
            }
        }
    }