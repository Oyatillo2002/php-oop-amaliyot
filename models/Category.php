<?php

namespace models;

use PDO;
use vendor\myframe\Model;

class Category extends Model
{
    public function tableName()
    {
        return "category";
    }

    public function save($title)
    {
        $sql = 'insert into category (name) values(:name)';
        $state = $this->db->prepare($sql);
        $state->bindValue(':name', $title);
        $state->execute();
    }

    public function update($id, $title)
    {
        $sql = 'update category set name = :name where id = :id';
        $state = $this->db->prepare($sql);
        $state->bindValue(':id', $id, PDO::PARAM_INT);
        $state->bindValue(':name', $title);
        $state->execute();
    }


}

?>
