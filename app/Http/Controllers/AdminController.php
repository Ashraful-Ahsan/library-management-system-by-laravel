<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\category;


class AdminController extends Controller
{
    public function index()
    {

        if (Auth::id()) {
            $user_type = Auth()->user()->usertype;
        }

        if ($user_type == 'admin') {
            return view('admin.index');
        } else if ($user_type == 'user') {
            return view('home.index');
        } else {
            return redirect()->back();
        }
    }


    public function category_page()
    {
        $data=category::all();

        return view('admin.category',compact('data'));
    }


    public function add_category(Request $request)
    {

        $category = new category;
        $category->cat_title = $request->category;
        $category->save();
        return redirect()->back()->with('message', 'Category Added Successfully');
    }


    public function cat_delete($id)
    {
        $data = category::find($id);
        $data->delete();
        return redirect()->back()->with('message', 'Category Deleted Successfully');
    }


    public function edit_category($id)
    {

        $data=category::find($id);

        return view('admin.edit_category',compact('data'));
    }

    public function update_category(Request $request,$id){
        $data=category::find($id);
        $data->cat_title=$request->cat_name;
        $data->save();
        return redirect('/category_page')->with('message','Category Updated Successfully');
    }
}
