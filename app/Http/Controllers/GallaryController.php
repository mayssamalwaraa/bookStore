<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class GallaryController extends Controller
{
    public function index(){
        $books = Book::Paginate(12);
        $title='معرض الكتب';
        return view('gallary',compact('books','title'));
    }
    public function search(Request $request){
        $books = Book::where('title','like',"%{$request->term}%")->paginate(12);
        $title='نتائج البحث عن :'.$request->term;
        return view('gallary',compact('books','title'));



    }
}
