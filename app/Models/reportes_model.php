<?php

namespace App\Models;

use CodeIgniter\Model;

class reportes_model extends Model
{
    
    public function doList()
    {
    $db = \Config\Database::connect();
    $sql = "CALL sp_listar_emergencias()";
    $result=$db->query($sql);
    $db->close();
    return $result->getResultArray();
    // ...
    }

    public function doSave($data)
    {
        $db = \Config\Database::connect();
        $sql = "CALL sp_registrar_emergencia (?,?,?,?,?,?,?,?,?,?,?,@s)";
        $db->query($sql,$data);
        $res =$db->query('select @s as out_param');
        $db->close();
        return   $res->getRow()->out_param;    
    }
    
    
    
}

