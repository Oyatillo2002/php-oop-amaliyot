<?php

namespace controllers;

use models\Category;
use vendor\myframe\Controller;
class CategoryController extends Controller
{
    public function list()
    {
        $category = new Category();
        $result = $category->getList();
        $pageCount = $category->getPageCount();
        $this->render('category/list', [
            'list' => $result,
            'pageCount' => $pageCount,
        ]);
    }

    public function add()
    {
        if (isset($_POST['sub_add'])) {
            $category = new Category();
            $category->save($_POST['name']);
        }

        $this->render('category/add');
    }

    public function update($id)
    {
        $category = new Category();
        if (isset($_POST['sub_update'])) {
            $category->update($id, $_POST['name']);
            header('Location: /category/list');
            exit();
        }

        $result = $category->getRowId($id);
        $this->render('category/update', ["category"=>$result]);
    }
}

?>
