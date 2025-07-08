<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class categoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $table = 'categories';
    public function index()
    {
        $categories = DB::table('categories')->get();
        return view('category.index' , compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
             'name' => 'required|unique:categories|max:50|min:3',
         ]);
         DB::table($this->table)->insert($request->except('_token' , 'submit'));
         return redirect('category')->with('success' , 'Category Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = DB::table($this->table)->find($id);
        return view('category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:50|min:3'
        ]);
        DB::table($this->table)->where('id' , $id)->update($request->except('_token' , 'submit' , '_method'));
        return redirect('category')->with('success' , 'Category Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::table($this->table)->delete($id);
        return redirect('category')->with('success' , 'Category Deleted Successfully');
    }
}
