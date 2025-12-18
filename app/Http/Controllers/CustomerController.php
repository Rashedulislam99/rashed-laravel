<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    function index(){
        $customers = Customer::orderBy("id", "asc")->paginate(8);
        return view ("customer.index", compact("customers"));
    }




    function  create(){
        return view ("customer.create");
    }



    function edit($id){
        $customer = Customer::find($id);
        return view("customer.edit", compact("customer"));
    }

    function save(Request $request){
        // print_r($request-all());


        $customer = new Customer();
        $customer->name=$request->name;
        $customer->email=$request->email;
        $customer->email=$request->email;
        $customer->phone=$request->phone;
        $customer->address=$request->address;
       // $customer->photo=$request->photo;
        $customer->save();


        return redirect("customer");
    }



     function update(Request $request, $id){
      print_r($request->all());

      $customer= Customer::find($id);
      $customer->name= $request->name;
      $customer->email= $request->email;
      $customer->phone= $request->phone;
      $customer->address= $request->address;
     //   $customer->photo= $request->photo;
      $customer->update();

      //   echo "saved";
     return redirect("customer");
    }


    function delete($id){
        $customer =Customer::find($id);
        $customer->delete();
        return redirect("customer");
    }




}
