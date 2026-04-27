<?php

namespace controllers;

use models\Product;
use vendor\myframe\Controller;


class ProductController extends Controller
{
    public function list()
    {
        $product = new Product();
        $result = $product->getList();
        $pageCount = $product->getPageCount();

        $this->render("product/list", [

            "productList"=>$result
        ]);
    }

     public function add()
    {
        $this->render("product/add");
    }

    
}

?>