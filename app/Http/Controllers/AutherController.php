<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auther\StoreAutherRequest;
use App\Http\Requests\Auther\UpdateAutherRequest;
use App\Models\Auther;
use Illuminate\Http\Request;

class AutherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authers=Auther::all();
        return response()->json($authers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAutherRequest $request)
    {
          $auther=Auther::create($request->validated());
        return response()->json($auther);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $auther = Auther::findOrFail($id);
        return response()->json($auther);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAutherRequest $request, string $id)
    {
        $auther = Auther::findOrFail($id);
        $auther->update($request->validated());
        return response()->json($auther);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $auther = Auther::findOrFail($id);
        $auther->delete();
        return response()->json(['message' => 'Auther deleted successfully'], 200);
    }
    public function books($name)
{
    $auther = Auther::where('name', $name)->firstOrFail();
    return response()->json($auther->books);
}
}
