<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function session(Request $request){

        $name = $request->query('name', 'Jabed');
        $email = $request->query('email', 'jabed@example.com');

        session([
            'name' => $name,
            'email' => $email,
        ]);

        Log::info('Session data set: ', ['name' => $name, 'email' => $email]);

        return response()->json([
            'status' => 'success',
            'message' => 'Session data has been set successfully.',
            'code' => 201,
        ]);
    }

    public function dashboard(Request $request){
        $name = session('name', 'Guest');
        $email = session('email', 'Not Provided');
        return view('dashboard', compact('name', 'email'));
    }
}
