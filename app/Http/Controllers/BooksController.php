<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return view('admin.books.index',compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all();
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('admin.books.create',compact('categories','authors','publishers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'isbn'=>['required','alpha_num',Rule::unique('books','isbn')],
            'cover_image'=> 'image|required',
            'category'=>'nullable',
            'publisher'=>'nullable',
            'authors'=>'nullable',
            'description'=>'nullable',
            'publish_year'=>'numeric|nullable',
            'number_of_pages'=>'numeric|required',
            'number_of_copies'=>'numeric|required',
            'price'=>'numeric|required',
        ]);
        $book = new Book;
        $book->title = $request->title;
        $book->isbn = $request->isbn;
        $book->category_id = $request->category;
        $book->publisher_id = $request->publisher;
        $book->description = $request->description;
        $book->publish_year = $request->publish_year;
        $book->number_of_pages = $request->number_of_pages;
        $book->number_of_copies = $request->number_of_copies;
        $book->price = $request->price;
       
         if ($request->hasFile('cover_image')) {

        $imageName = time() . '.' . $request->cover_image->extension();

        // Save inside public/uploads/books
        $request->cover_image->move(public_path('storage/images/covers'), $imageName);
        
        $book->cover_image = 'images/covers/'.$imageName;

    }

        $book->save();
        $book->authors()->attach($request->authors);

        session()->flash('flash_message','تمت إضافة الكتاب بنجاح');
        return redirect(route('books.show',$book));



        }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('admin.books.show',compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $authors = Author::all();
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('admin.books.edit',compact('book','categories','authors','publishers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        
        $request->validate([
            'title'=>'required',
            'cover_image'=> 'image',
            'category'=>'nullable',
            'publisher'=>'nullable',
            'authors'=>'nullable',
            'description'=>'nullable',
            'publish_year'=>'numeric|nullable',
            'number_of_pages'=>'numeric|required',
            'number_of_copies'=>'numeric|required',
            'price'=>'numeric|required',
        ]);
        $book->title = $request->title;
        $book->isbn = $request->isbn;
        $book->category_id = $request->category;
        $book->publisher_id = $request->publisher;
        $book->description = $request->description;
        $book->publish_year = $request->publish_year;
        $book->number_of_pages = $request->number_of_pages;
        $book->number_of_copies = $request->number_of_copies;
        $book->price = $request->price;
         if ($request->hasFile('cover_image')) {
        Storage::disk('public')->delete($book->cover_image);

        $imageName = time() . '.' . $request->cover_image->extension();

        // Save inside public/uploads/books
        $request->cover_image->move(public_path('storage/images/covers'), $imageName);
        
        $book->cover_image = 'images/covers/'.$imageName;

    }
        if($book->isDirty('isbn')){
                $request->validate([
                'isbn'=>['required','alpha_num',Rule::unique('books','isbn')],
                ]);
            }

        $book->save();
        $book->authors()->detach();
        $book->authors()->attach($request->authors);

        session()->flash('flash_message','تمت تعديل الكتاب بنجاح');
        return redirect(route('books.show',$book));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Storage::disk('public')->delete($book->cover_image);
        $book->delete();
        session()->flash('flash_message','تم حذف الكتاب بنجاح');
        return redirect(route('books.index'));
    }
    public function details(Book $book){
        return view('books.details',compact('book'));
    }
    public function rate(Request $request,Book $book){
        if(Auth::user()->rated($book)){
            $rating = Rating::where(['user_id'=>Auth::user()->id,'book_id'=>$book->id])->first();
            $rating->value = $request->value;
            $rating->save();

        }else{
            $rating = new Rating();
            $rating->user_id=Auth::user()->id;
            $rating->book_id=$book->id;
            $rating->value=$request->value;
            $rating->save();
        }
        return back();
    }
}
