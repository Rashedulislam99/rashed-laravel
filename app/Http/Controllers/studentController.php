<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class studentController extends Controller
{
    function index(){
        return view ("student.index ") ;
    }


    function create(){
        return view("student.create");
    }
    function save(){
        return "<h1> Student save Success</h1> ";
    }
    function find($id){
        return "<h1> Student find $id</h1> ";
    }
    function delete($id){
        return "<h1> Student delete($id) Successfully </h1> ";
    }







}
