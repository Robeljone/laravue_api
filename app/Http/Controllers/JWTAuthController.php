<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class JWTAuthController extends Controller
{
    public function register(Request $request)
    {
        try
        {
        $validated = $request->validate([
            'fname' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'pass' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['fname'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['pass']),
        ]);

        return response()->json(['message'=>'Success'], 200, []);
        }
        catch(Exeption $e)
        {
            Log::debug($e->getMessage());
            return response()->json(['message'=>$e->getMessage()], 500, []);
        }

    }


    public function update_user(Request $request)
    {
      try{
        $validated = $request->validate([
            'fname' => 'required|string|max:255',
            'email' => ['required','email',Rule::unique('users', 'email')->ignore($request->id)]
        ]);
       User::query()->where('id',$request->id)->update([
            'name' => $validated['fname'],
            'email' => $validated['email'],
            'status' => $request['status'],
        ]);
      }catch(Exception $e)
      {
        Log::debug($e->getMessage());
      }
    }

    public function login(Request $request)
    {
        $password = Hash::make($request->password);
        $credentials = $request->only('email', 'password');
        $user_id = User::query()->where('email','=', $request->email)->get();
        try {
            if (! $token = JWTAuth::attempt($credentials))
            {
                return response()->json(['error' => 'Invalid credentials'], 401);
            }
        } catch (JWTException $e) {
            Log::debug($e);
            return response()->json(['error' => 'Could not create token'], 500);
        }

        return response()->json(compact(['token','user_id']));
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout(Request $request)
    {
        $token = JWTAuth::parseToken()->authenticate(); 
        if (!$token) {
            return response()->json(['error' => 'Token not provided'], 400);
        }
        JWTAuth::invalidate($token);
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function check_token()
    {
       try
       {
        $user = JWTAuth::parseToken()->authenticate();
        if (!$user) {
            return response()->json(['valid' => false, 'message' => 'User not found'], 401);
        }
        return response()->json(['valid' => true, 'user' => $user]);
       }
       catch (TokenExpiredException $e) {
        return response()->json(['valid' => false, 'message' => 'Token expired'], 401);
       } catch (TokenInvalidException $e) {
        return response()->json(['valid' => false, 'message' => 'Invalid token'], 401);
       } catch (JWTException $e) {
        return response()->json(['valid' => false, 'message' => 'Token missing'], 401);
     }
    }
}
