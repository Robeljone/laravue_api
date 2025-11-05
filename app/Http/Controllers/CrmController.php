<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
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

    public function activityty_update(Request $request)
    {
        try{
           ActivityType::query()->where('id',$request->id)->update([
            "Name"=>$request->upname,
            "Status"=>$request->status,
           ]);
            return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
        }
        catch(Exception $e){
         Log::debug($e);
        }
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
    public function forms_index()
    {
       try
       {
         $tasks = ActivityType::query()->get();
         $forms = DB::table('task_forms')->select()->get();
         return response()->json(compact(['forms','tasks']), 200);
       }catch(Exception $e)
       {
        Log::debug($e);
       }
    }
    
    public function save_form(Request $request)
    {
      try
      {
        DB::insert('insert into task_forms (task_id,name) values (?,?) ',[$request['taskid'],$request['frname']]);
        $id = DB::getPdo()->lastInsertId();
        foreach($request->question as $form)
        {
          // Log::debug($form['value']);
          DB::insert('insert into forms_questions (form_id,name,type,options) values (?,?,?,?) ',[$id,$form['name'],$form['opt'],$form['value']]);
        }
      }catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }

    public function get_forms($id)
    {
      try{
        $results = DB::select('select * from forms_questions inner join task_forms on forms_questions.form_id=task_forms.id where task_forms.id= ? ',[$id])->get();
        return response()->json(compact(['results']), 200);
      }
      catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }

    public function get_tasks()
    {
      try{
        $results = DB::select('select * from task_forms')->get();
        return response()->json(compact(['results']), 200);
      }
      catch(Exception $e)
      {
        Log::debug($e->getMessage());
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
          $data = Customer::query()->where('status','!=','3')->with('city_name')->get();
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
                "City"=>$request->city,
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

    public function customer_update(Request $request)
    {
        try{
            Customer::query()->where('id','=',$request->id)->update([
                "Name"=>$request->Name,
                "Email"=>$request->Email,
                "Phone"=>$request->Phone,
                "City"=>$request->City,
                "Specific_area"=>$request->Specific_area,
                "latitude"=>1,
                "longitude"=>1,
                "Status"=>$request->status
            ]);
           return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
        }
        catch(Exception $e)
        {
            Log::debug($e);
           return response()->json(['message'=>"Saved Success",'status'=>'error'], 500);
        }
    }

    public function customer_delete(Request $request)
    {
        try{
            Customer::query()->where('id','=',$request->cusId)->update([
                "Status"=>3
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
