<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExampleController extends Controller
{
    public function store(Request $request)
    {
        $id = Str::uuid();
        
        // Use the UUID for database records, file names, etc.
        // Example: saving to database with UUID
        // Model::create(['id' => $id, 'other_field' => $request->input('field')]);
        
        return response()->json(['uuid' => $id]);
    }
}