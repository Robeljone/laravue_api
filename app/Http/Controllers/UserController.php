<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\SampleUsers;
use App\Http\Resources\SampleUserResource;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\CursorPaginator;

class UserController extends Controller
{

    public function get_users()
    {
        try{
         $users = User::query()->get();
        return response()->json(compact('users'), 200);
        }catch(Exception $e)
        {
            Log::debug($e);
            return response()->json(['error'=>'Failed fetching data'], 500);
        }
    }


    
    public function get_permission()
    {
        try{
          $permission = Permission::query()->get();
          return response()->json(compact('permission'));
        }catch(Exception $e)
        {
            Log::debug($e);
        }
    }

    public function save_permission(Request $request)
    {
       try{
        $role = Permission::create(['name' => $request->pname]);
        return response()->json(['error' => 'Saved Success'], 200);
       }catch(Execption $e)
       {
        Log::log($e);
        return response()->json(['error' => 'Saved Failed'], 500);
       }
    }
    public function update_permission(Request $request)
    {
       try{
        $role = Permission::query()->where('id',$request->id)->update(['name' => $request->upname]);
        return response()->json(['error' => 'Saved Success'], 200);
       }catch(Execption $e)
       {
        Log::log($e);
        return response()->json(['error' => 'Saved Failed'], 500);
       }
    }

    public function get_roles()
    {
        try{
          $roles = Role::query()->get();
          return response()->json(compact('roles'));
        }catch(Exception $e)
        {
            Log::debug($e);
        }
    }

    public function save_roles(Request $request)
    {
      try{
       Role::query()->create([
        'name'=>$request->rname,
        'guard_name'=>'api'
       ]);
        return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
      }catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }

    public function update_roles(Request $request)
    {
      try{
       Role::query()->where('id',$request->id)->update([
        'name'=>$request->urname
       ]);
        return response()->json(['message'=>"Saved Success",'status'=>'success'], 200);
      }catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }


    public function test_db()
    {
        try{
            $res = SampleUsers::query()->append('check_append')->get();
            return  response()->json(['message'=>"Test done",'total_user','data'=>$res],200);
        }catch(Exception $e)
        {
            Log::debug($e);
        }
    }
}
