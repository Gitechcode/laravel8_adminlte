<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function __construct()

    {

        $this->middleware('auth');



    }

    public function list()

    {

        $listItem = Product::orderBy('id','DESC')->paginate(10);

        return view('products.list',['product_list'=>$listItem]);

    }

    // Create Product Form

    public function createForm(Request $request) {

        return view('products.create');

    }

    // Store Product Form data

    public function createFormInsert(Request $request) {

        // Form validation

        $this->validate($request, [

            'name_en' => 'required',

            'name_kh' => 'required',

            'category_id' => 'required',

            //   'email' => 'required|email',

            //   'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',

            'qty'=>'required',

            'unit_price' => 'required'

        ]);

        //  Store data in database

        Product::create($request->all());

        //

        return back()->with('success', 'We have received your message and would like to thank you for writing to us.');

        //return redirect('cate_banner/list');

    }

    public function editItemGet($id){

        $oneItem=Product::findorFail($id);

        return view('products.update',['oneItem'=>$oneItem]);



    }

    public function update($id,Request $request){



        // Form validation

        $this->validate($request, [

            'name_en' => 'required',

            'name_kh' => 'required',

            'category_id' => 'required',

            //   'email' => 'required|email',

            //   'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',

            'qty'=>'required',

            'unit_price' => 'required',



        ]);

        $oneItem=Product::findorFail($id);

        //$oneItem->description="$request->description";

        //  Update data in database;

        $oneItem->update($request->all());

        //return redirect('products/list');

        return redirect()->route('products.list')->with(['success' => 'Data update success']);



    }

    public function delete($id){

        //DB::delete('DELETE FROM catebanner WHERE id=?',[$id]);

        $deleted = DB::table('products')->where('id', '=', $id)->delete();



        return redirect()->back();

    }
}
