<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\Api\ProductRequest;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products=Product::paginate(10);
        return response()->json(['products'=>$products]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    { 
        
       try{
         $product =Product::create($request->only('name','description','slug','price'));
         return response()->json([
        'message'=>'Product Save Successafuly',
         'product'=>$product],
         201);

       }catch(\Exception $ex){
     return response()->json(['message'=>'An error occurred while Store  product ',
     'error'=>$ex->getMessage()],
     500);

       }
          
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       try{
        $product=Product::findOrFail($id);
        return response()->json([
       'product'=>$product
        ],200);
       }catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e){
         return response()->json([
       'message'=>"product Not Found"
        ],404);
       }catch(\Exception $e){
         return response()->json([
       'message'=>'An error occurred while Showing the product ',
      'error'=>$e->getMessage()
         ], 500);
       }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, $id)
    {

        try{
        $product=Product::findOrFail($id);
         $product->update($request->only('name','description','slug','price'));
         return response()->json([
        'message'=>'Product Update Successafuly',
         'product'=>$product
        ], 200);

        }catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e){
       return response()->json([
        'message'=>'Product Not Found '],
        404);
   
    }catch(\Exception $ex){
      return response()->json([
        'message'=>'An error occurred while updating the product ',
      'Error'=>$ex->getMessage()],
     500);
  
        }
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       try{
        $product=Product::findOrFail($id);
        $product->delete();
          return response()->json([
        'message'=>'Product Deleted Successfully'
        ], 200);
        }catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e){
       return response()->json([
        'message'=>'Product Not Found '],
        404);
   
    }catch(\Exception $ex){
      return response()->json([
        'message'=>'An error occurred while Deleting the product ',
         'error'=>$ex->getMessage()],
     500);
      }
    }


    public function search($name){
  
        try{
        $product=Product::where('name','like','%'.$name.'%')->paginate(15);
         return response()->json([
       'products'=>$product
        ],200);
        }catch(\Exception $ex){
      return response()->json([
        'message'=>'An error occurred while Search in  products',
         'error'=>$ex->getMessage()],
     500);
      }
    }
}
