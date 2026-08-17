<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    function blog2()
    {
        $blog2 = DB::table("blogs")->get();
        return view('blog2', compact('blog2'));
    }
    function about2()
    {
        $name = 'Supamit Jantowong';
        $date = '6 กรกฏาคม 2026';
        return view('about2', compact('name', 'date'));
    }
    function create()
    {
        return view('form');
    }
    function insert(Request $request)
    {
        $request->validate([
            'title' => 'required|max:50',
            'content' => 'required'
        ],[
            'title.required' =>'กรุณากรอกชื่อบทความ',
            'title.max' => 'ชื่อบทความไม่เกิน 50 ตัวอักษร',
            'content.required' => 'กรุณากรอกเนื้อหาบทความ'
        ]);
        $data=[
            'title'=>$request->title,
            'content'=>$request->content
        ];
        DB::table("blogs")->insert($data);
        return redirect('/blog2');
    }
    function delete($id){
        DB::table("blogs")->where('id', $id)->delete();
        return redirect('/blog2');
    }
}
