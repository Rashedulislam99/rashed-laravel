<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view ('layout.erp.app'); #aita amra rakbo na
});
Route::get('/rashed', function () {
   $student =["Naddem","Masud"];
   return view ("student");

});



Route::get('/students', function () {
    $students = ["Hasan", "Masud","Pollob"];
    return view('students', compact('students'));
});

Route::get("/student",[studentController::class,"index"]);
Route::get("/student/create",[studentController::class,"create"]);
Route::get("/student/save",[studentController::class,"save"]);
Route::get("/student/find/{id}",[studentController::class,"find"]);
Route::get("/student/delete/{id}",[studentController::class,"delete"]);



Route::prefix("customer")->controller(CustomerController::class)->group(function(){
Route::get("/", "index");
Route::get("create", "create");
Route::post("save", "save");
Route::delete("delete/{id}", "delete");
Route::get("edit/{id}", "edit");
Route::post("update/{id}", "update");
});




Route::get('/', function () {
    return view("pages.erp.dashboard.index");
});
Route::get('/test', function () {
    return view("pages.erp.dashboard.test");
});



