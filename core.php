<?php
    function getUsers($params){
        $users = $params -> query('SELECT * from `users`');
        /* params - это объект класса getUsers,
        который содержит в себе метод puery, который в свою очередь выполняет SQL-запрос*/
        $userList = [];
        while($user = mysqli_fetch_assoc($users)){
            $userList[] = $user;
        }
        echo json_encode($userList, JSON_UNESCAPED_UNICODE);
    }
    function getUser($connect, $id){
        $id = (int)$id;
        $id=mysqli_real_escape_string($connect, $id);
        $user = $connect -> query("SELECT * from `users` WHERE `users`.`id` = '$id'");
        if(mysqli_num_rows($user) === 0){
            http_response_code(404);
            echo json_encode(array('message' => 'not found'), JSON_UNESCAPED_UNICODE);
        }
        else{
            $one = mysqli_fetch_assoc($user);
            echo json_encode($one, JSON_UNESCAPED_UNICODE);
            /*one - это переменная содержит результат запроса query и возвращает ассоциативный массив
            который представляет результат а json_decode преобразует PHP значение в строку данных формата JSON*/
        }
    }
    function addUser($connect, $array){
        $key1 = $array['key1'];
        $key2 = $array['key2'];
        $key3 = $array['key3'];
        $key4 = $array['key4'];
        $key5 = $array['key5'];
        $key6 = $array['key6'];
        $add = $connect -> query("INSERT INTO `users`(`user_ID`,`u_name`, `u_patronymic`, `u_surname`, `u_phone`, `u_email`, `u_status`) VALUES (NULL,'$key1', '$key2', '$key3', '$key4', '$key5', '$key6')");
        if(!$add){
            echo json_encode(array('месседж' => 'не добавлено'), JSON_UNESCAPED_UNICODE);
        }else{
            echo json_encode(array('месседж' => 'добавлено'), JSON_UNESCAPED_UNICODE);
        }
    }

    function updateUser($connect, $id, $data){
        $key1 = $data->u_name;
        $key2 = $data->u_patronymic;
        $key3 = $data->u_surname;
        $key4 = $data->u_phone;
        $key5 = $data->u_email;
        $key6 = $data->u_status;
        $update = $connect -> query("UPDATE `users` SET `u_name`='$key1',`u_patronymic`='$key2',`u_surname`='$key3',`u_phone`='$key4',`u_email`='$key5', `u_status`='$key6' WHERE `users`.`user_ID` = '$id'");
        if(!$update){
            echo json_encode(array('месседж' => 'не изменено'), JSON_UNESCAPED_UNICODE);
        }else{
            echo json_encode(array('месседж' => 'изменено'), JSON_UNESCAPED_UNICODE);
        }
    }    
    function deleteUser($connect, $id){
        $user = $connect->query("SELECT * from `users` WHERE `users`.`user_ID` = '$id'");
        if(mysqli_num_rows($user) === 0){
            echo json_encode(array('месседж' => 'не удалено'), JSON_UNESCAPED_UNICODE);
        }
        else{
            $connect->query("DELETE FROM `users` WHERE `users`.`user_ID` = '$id'");
            echo json_encode(array('месседж' => 'удалено'), JSON_UNESCAPED_UNICODE);
        }
    }