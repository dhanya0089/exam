<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {

        $userdata=User::where('role','employee')->get();
        return view('employee.index', compact('userdata'));



    }
public function create()
{
return view('employee.create');

}
public function store()
{

}


}


