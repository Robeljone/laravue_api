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
use App\Models\Leads;
use App\Models\Interactions;
use App\Models\TaskForms;
use App\Models\InteractionDetails;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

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
         $forms = DB::select('select * from task_forms inner join activity_types on task_forms.task_id=activity_types.id');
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
        $results = DB::select('select * from activity_types');
        return response()->json(compact(['results']), 200);
      }
      catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }
   
    public function getFormsList($id)
    {
      try
      {
        $result = DB::select('select * from task_forms where task_id = ?',[$id]);
        return response()->json(compact(['result']), 200);
      }catch(Exeption $e)
      {
        Log::debug($e->getMessage());
      }
    }
    
    public function getQuestionList($id)
    {
      try
      {
        $form_name = DB::select('select name from task_forms where id = ?',[$id]);
        $result = DB::select('select * from forms_questions where form_id = ?',[$id]);
        return response()->json(compact(['result','form_name']), 200);
      }catch(Exeption $e)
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

  public function leads_pg()
    {
        try{
          $data = Leads::query()->where('Status','!=','3')->with('city_name')->get();
          $city = City::query()->get();
          return response()->json(compact(['data','city']), 200);
        }catch(Exception $e)
        {
            Log::debug($e);
        }
    }

     public function leads_save(Request $request)
    {
        try{
            Leads::query()->create([
                "Name"=>$request->fname,
                "Email"=>$request->email,
                "Phone"=>$request->phone,
                "City"=>$request->city,
                "Specific_area"=>$request->spec_area,
                "Stage"=>$request->stage,
                "remarks"=>$request->remarks,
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
           return response()->json(['message'=>"Saved Failed",'status'=>'error'], 500);
        }
    }

    public function save_form_respo(Request $request)
    {
      try{
        $now = Carbon::now();
        $task_id = DB::select('select * from task_forms where id = ?', [$request->form_id]);
        $id = DB::table('interactions')->insertGetId([
              'cus_id' => $request->customer_id,
              'task_id' => $task_id[0]->task_id,
              'cuid' => auth()->user()->name,
              'date_per'=>$now,
              'status'=>1
              ]);
        foreach($request->form_data as $key=>$value)
        {
           DB::insert('insert into interaction_details (int_id,form_id,question,answer,cuid) values (?, ?, ?, ?, ? )', [$id,$request->form_id,$key, $value,auth()->user()->name]);
        }
       return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
      }catch(Exception $e)
      {
        Log::debug($e->getMessage());
        return response()->json(['message'=>"Saved Failed",'status'=>'error'], 500);
      }
    }

    public function exportReport(Request $request)
    {
      try{

       $request->validate([
          'datefrom' => 'required|date',
          'dateto'   => 'required|date|after_or_equal:datefrom',
       ]);
      $task = $request->taskid;
      $data = Interactions::query()->when($task!=100, function($query) use ($task)
                    {
                       return $query->where('task_id',$task);
                    })
                    ->whereBetween('date_per',[$request->datefrom,$request->dateto])
                    ->with(['cust_name.city_name','task_name','details.form_name'])
                    ->get();

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();

      $sheet->fromArray(['Customer_Name','City','Spec_Area','Date','Activity_Type','Task','Attribute','Answers','Performed_by'], NULL, 'A1');

      $row = 2;
      foreach($data as $records)
      {
        foreach($records->details as $detail)
        {
          $sheet->fromArray([$records->cust_name->Name, $records->cust_name->city_name->Name, $records->cust_name->Specific_area, $records->date_per, $records->task_name->Name, $detail->form_name->name,$detail->question, $detail->answer, $records->cuid], NULL, "A$row");
          $row++;
        }
      }

      $filename = 'tasks_' . date('Ymd_His') . '.xlsx';
      $writer = new Xlsx($spreadsheet);
     
      $temp_file = tempnam(sys_get_temp_dir(), 'excel_');
      $writer->save($temp_file);
     
     return Response::download($temp_file, $filename, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
     ])->deleteFileAfterSend(true);

      }catch(Exception $e){
        Log::debug($e->getMessage());
        return response()->json([], 500, $headers);
      }
    }

}