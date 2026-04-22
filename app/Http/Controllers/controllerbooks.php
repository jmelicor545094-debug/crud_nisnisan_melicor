<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;   

class controllerbooks extends Controller
{
    public function index()
    {
        $books = Books::all();
        return view('books.index', compact('books'));
    }

    public function store(Request $request)
{
   Books::create([
    'book_name' => $request->book_name,
    'book_author'=> $request->book_author,
    'book_stock'=>$request->book_stock,
    'book_date'=>$request->book_date

   ]);
   return redirect(('/books'));
}

public function edit($id){

    $books =Books::findOrFail($id);
    return view('books.edit',[
        'book'=>$books
    ]);

}

public function update(Request $request,$id){
    $books = Books::findOrFail($id);

    $books->update([
        'book_name'=>$request->book_name,
        'book_author'=>$request->book_author,
        'book_stock'=>$request->book_stock,
        'book_date'=>$request->book_date
    ]);

    return redirect(('/books'));

}

public function destroy($id){
    $books = Books::findOrFail($id);
    $books->delete();

    return redirect(('/books'));
}
}