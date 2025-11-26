<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }
    public function addToCart(Request $request){
        $book = Book::find($request->id);
        
        if(Auth::user()->booksInCart->contains($book)) {
            $newQuantity = $request->quantity + Auth::user()->booksInCart()->where('book_id', $book->id)->first()->pivot->number_of_copies;
            if($newQuantity > $book->number_of_copies) {
                session()->flash('warning_message',  'لم تتم إضافة الكتاب، لقد تجاوزت عدد النسخ الموجودة لدينا، أقصى عدد موجود بإمكانك حجزه من هذا الكتاب هو ' . ($book->number_of_copies - Auth::user()->booksInCart()->where('book_id', $book->id)->first()->pivot->number_of_copies) . ' كتاب');
                return redirect()->back();
            } else {
                Auth::user()->booksInCart()->updateExistingPivot($book->id, ['number_of_copies'=> $newQuantity]);
            }
                
        } else {
            Auth::user()->booksInCart()->attach($request->id, ['number_of_copies'=> $request->quantity]);
        }

        $num_of_product = Auth::user()->booksInCart()->count();

        return response()->json(['num_of_product' => $num_of_product]);
    }
    public function viewCart(){
        $items = Auth::user()->booksInCart;
        return view('cart',compact('items'));
    }
    public function removeOne(Book $book){
        $oldQuantity = Auth::user()->booksInCart()->where('book_id',$book->id)->first()->pivot->number_of_copies;

        if($oldQuantity > 1){
            Auth::user()->booksInCart()->updateExistingPivot($book->id,['number_of_copies'=>--$oldQuantity]);


        }else{
            Auth::user()->booksInCart()->detach($book->id);

        }
        return redirect()->back();
    }
    //remove all copies
    public function removeAll(Book $book){

            Auth::user()->booksInCart()->detach($book->id);
            return redirect()->back();

    }
}
