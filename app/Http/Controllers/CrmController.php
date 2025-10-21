<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\City;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;

class CrmController extends Controller
{
    //activity type
    public function activityty_index()
    {
          try{
            $type = ActivityType::query()->get();
            return response()->json(compact(['type']), 200);
          }catch(Exception $e)
          {
            Log::debug($e);
          }
    }

    public function activityty_add(Request $request)
    {
        try{
           ActivityType::query()->create([
            "Name"=>$request->aname,
            "Status"=>1,
           ]);
            return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
        }
        catch(Exception $e){
         Log::debug($e);
        }
    }

    public function activityty_update()
    {

    }
    public function activityty_delete()
    {

    }

    //city
    public function city_index()
    {
      try{
         $city = City::query()->get();
        return response()->json(compact(['city']), 200);
      }catch(Exception $e)
      {
        Log::debug($e);
      }
    }

    public function city_add(Request $request)
    {
      try{ 
         City::query()->create([
            "Name"=>$request->cname,
            "Status"=>1
         ]);
       return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
      }catch(Exception $e)
      {
        Log::debug($e);
      }
    }

    public function city_update()
    {

    }
    public function city_delete()
    {

    }


    //order
    public function order_index()
    {

    }

    public function order_add()
    {

    }

    public function order_update()
    {

    }

    public function order_delete()
    {

    }

    //product
    public function product_index()
    {
       try
       {
         $product = Product::query()->get();
         return response()->json(compact(['product']), 200);
       }catch(Exception $e)
       {
        Log::debug($e);
       }
    }

    public function product_save(Request $request)
    {
       try
       {
         Product::query()->create([
            "Name"=>$request->pname,
            "Description"=>$request->desc,
            "Price"=>$request->price,
            "Status"=>1
         ]);
       return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
       }catch(Exception $e)
       {
        Log::debug($e);
       }
    }

    //customers
    public function customer_pg()
    {
        try{
          $data = Customer::query()->get();
          $city = City::query()->get();
          return response()->json(compact(['data','city']), 200);
        }catch(Exception $e)
        {
            Log::debug($e);
        }
    }

    public function customer_save(Request $request)
    {
        try{
            Customer::query()->create([
                "Name"=>$request->fname,
                "Email"=>$request->email,
                "Phone"=>$request->phone,
                "City"=>1,
                "Specific_area"=>$request->spec_area,
                "latitude"=>1,
                "longitude"=>1,
                "Status"=>1
            ]);
           return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
        }
        catch(Exception $e)
        {
            Log::debug($e);
           return response()->json(['message'=>"Saved Success",'status'=>'error'], 500);
        }
    }


}
