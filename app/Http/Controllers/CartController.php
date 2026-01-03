<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartModel;
use DB;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cart = DB::table('cart')
            ->join('_product', 'cart.product_id', '=', '_product.id')
            ->join('users', 'cart.user_id', '=', 'users.id')
            ->select('cart.*', '_product.product_name','_product.product_image', 'users.name')
            ->get();
        // dd($cart);

        // $subtotal= DB::table('cart')->select(sum('product_QTY'*'product_price'))->first();
       $rawTotalExpression = DB::raw('SUM(product_QTY * product_price) AS TOTAL');

        // 2. Execute the query using the Query Builder.
        $cartTotalResult = DB::table('cart')
            ->select($rawTotalExpression)
            ->first();
        $TOTALitem =DB::table('cart')
                ->where('status', 'Pending')
                 ->where('user_id', $cart[0]->user_id)
                 ->count();
        // dd($TOTALitem);
        return view('cart',["cart"=>$cart,"cartTotal"=>$cartTotalResult,"toatalProduct"=>$TOTALitem]);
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
    public function test(Request $request)
    {
        return view('cart');
    }
    public function store(Request $request)
    {
       $validated = $request->validate([
            'product_id'=>'required',
            'product_QTY'=>'required',
            'product_price'=>'required',
            'user_id'=>'required',
            'status'=>'required',
        ]);
        $data=[
            'product_id'=>$request->product_id,
            'product_QTY'=>$request->product_QTY,
            'product_price'=>$request->product_price,
            'user_id'=>$request->user_id,
            'status'=>$request->status,
        ];
        // dd($data);
        // create using validated data to avoid extra fields
        CartModel::create($data);
        return redirect('/cart')->with('status','Product added to cart successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        CartModel::where('id',$id)->delete();
        return redirect('/cart')->with('success', 'Product removed from cart successfully.');
    }
}
