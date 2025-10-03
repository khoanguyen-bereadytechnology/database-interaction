<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:20',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        if($validated){
            $name = $request->input('name');
            $category_id = $request->input('category_id');
            $product = Product::create([
                'name' => $name,
                'category_id' => $category_id,
            ]);
            $product->save();
        }



        return redirect('home')->with('status', 'Ok');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'=> 'required|string|max:20',
        ]);
        
        if($validated){
            $ulid = $request->input('ulid');
            $name = $request->input('name');
            
            $product = Product::find($ulid);
            $product->name = $name;
            $product->save();
        }

        return redirect('home');
    }

    public function delete($id)
    {
        try{
            $product = Product::find($id);
            $product->delete();
            return redirect('home');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }

    static public function all_products()
    {
        try{
            $products = Product::all();
            return $products;
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }


}
