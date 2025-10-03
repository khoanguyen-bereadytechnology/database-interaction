<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    static public function all_categories()
    {
        try {
            $categories = Category::all();
            return $categories;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:20',
            ]
        );

        if ($validated) {
            $name = $request->input('name');
            $category = Category::create(
                [
                    'name' => $name,
                ]
            );
            $category->save();
        }

        return redirect('home');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'=> 'required|string|max:20',
            'id' => 'required|integer',
        ]);

        if($validated){
            $id = $request->input('id');
            $name = $request->input('name');
            
            $category = Category::find($id);
            $category->name = $name;
            $category->save();
        }

        return redirect('home');
    }

    public function delete($id)
    {
        try{
            $category = Category::find($id);
            $category->delete();
            return redirect('home');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }
}
