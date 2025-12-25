<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class FormController extends Controller
{
    public function login (){
        return response()->view('form', [
            "title" => "Login"
        ]);
    }
    public function doLogin(LoginRequest $request)
    {
        $data = $request->validated();
        Log::info(json_encode($request->all(), JSON_PRETTY_PRINT));
        return response("OK", 200);
    }
    // public function doLogin(Request $request)
    // {
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required',
    //     ]);

    //     return response("OK", 200);
    // }

}
