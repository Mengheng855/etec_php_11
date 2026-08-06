<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data=Product::all();
        return view('index',compact('data'));
    }
    public function create(Request $req)
    {
        try {
            $data = $req->validate([
                'pro_name' => 'required',
                'price' => 'required|numeric',
                'qty' => 'required|integer'
            ]);
            if ($req->hasFile('image')) {
                $file = $req->file('image');
                $fileName =time().'-'.$file->getClientOriginalName();
                $file->move('product', $fileName);
                $data['image'] = url('product/' . $fileName);
            }
            Product::create($data);
            return redirect('/');
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    public function delete($id){
        $delete=Product::findOrFail($id);
        $delete->delete();
        return redirect('/');
    }
    public function update(Request $req){
        $update=Product::findOrFail($req->id);
        $data = $req->validate([
            'pro_name' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|integer'
        ]);
        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $fileName =time().'-'.$file->getClientOriginalName();
            $file->move('product', $fileName);
            $data['image'] = url('product/' . $fileName);
        }else{
            $data['image']=$update['image'];
        }
        $update->update($data);
        return redirect('/');
    }
}
