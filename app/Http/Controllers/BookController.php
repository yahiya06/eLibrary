<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Http;
class BookController extends Controller
{
    

public function index(Request $request)
{
    $sort = $request->sort;

    $booksQuery = Book::query();

    /*
    |--------------------------------------------------------------------------
    | LOCAL BOOK SORTING
    |--------------------------------------------------------------------------
    */

    if($sort == 'oldest'){

        $booksQuery->oldest();

    }
    elseif($sort == 'az'){

        $booksQuery->orderBy('title', 'asc');

    }
    elseif($sort == 'za'){

        $booksQuery->orderBy('title', 'desc');

    }
    else{

        /*
        |--------------------------------------------------------------------------
        | DEFAULT = NEWEST FIRST
        |--------------------------------------------------------------------------
        */

        $booksQuery->latest();

    }

    $books = $booksQuery->paginate(12);

    /*
    |--------------------------------------------------------------------------
    | API BOOKS EMPTY ON NORMAL PAGE
    |--------------------------------------------------------------------------
    */

    $apiBooks = [];

    return view('books', compact(
        'books',
        'apiBooks',
        'sort'
    ));
}


    public function apiRead($id)
{
    return view('api-read', compact('id'));
}
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('read', compact('book'));
    }

   public function apiBooks()
{
    
    $response = Http::get(
        'https://openlibrary.org/search.json?q=computer+science'
    );

    $books = $response->json()['docs'];

    return view('api-books', compact('books'));
}
    
   

    
 public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png',
        'file' => 'required|mimes:pdf',
        'category_id' => 'required'
    ]);

    
    $imagePath = $request->file('image')->store('books/images', 'public');

  
    $filePath = $request->file('file')->store('books/files', 'public');

   
    Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'image' => $imagePath,
        'file' => $filePath,
        'category_id' => $request->category_id
    ]);

    return redirect('/admin/add-book')->with('success', 'Book added successfully');
}

   public function edit($id)
{
    if (!session()->has('admin')) {
        return redirect('/admin/admin-login');
    }

    $book = Book::findOrFail($id);
    $categories = \App\Models\Category::all();

    return view('admin.edit-book', compact('book', 'categories'));
}

    
   public function update(Request $request, $id)
{
    if (!session()->has('admin')) {
        return redirect('/admin/admin-login');
    }

    $book = Book::findOrFail($id);

    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'category_id' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png',
        'file' => 'nullable|mimes:pdf'
    ]);

    // update image if uploaded
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('books/images', 'public');
        $book->image = $imagePath;
    }

    // update file if uploaded
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('books/files', 'public');
        $book->file = $filePath;
    }

    // update other fields
    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'category_id' => $request->category_id
    ]);

    return redirect('/admin/admin-home')->with('success', 'Book updated successfully');
}
   

    // 
    // public function destroy($id)
    // {
    //     $book = Book::findOrFail($id);
    //     $book->delete();

    //     return redirect('/books')->with('success', 'Book deleted successfully');
    // }
public function adminHome()
{
    // 🔒 admin check (if not using middleware)
    if (!session()->has('admin')) {
        return redirect('/admin/admin-login');
    }

    $books = \App\Models\Book::all();

    
    $totalBooks = \App\Models\Book::count();
    $totalCategories = \App\Models\Category::count();
    $totalUsers = \App\Models\User::count();

    return view('admin.admin-home', compact(
        'books',
        'totalBooks',
        'totalCategories',
        'totalUsers'
    ));
}

public function destroy($id)
{
    $book = Book::findOrFail($id);
    $book->delete();

    return redirect('/admin/admin-home')->with('success', 'Book deleted');
}
public function categoryBooks($id)
{
    $books = \App\Models\Book::where('category_id', $id)->get();

    return view('books', compact('books'));
}
public function home()
{
   
    $books = \App\Models\Book::latest()->take(3)->get();

    
    $categories = \App\Models\Category::latest()->take(3)->get();

    return view('home', compact('books', 'categories'));
}
public function create()
{
    $categories = \App\Models\Category::all();
    return view('admin.add-book', compact('categories'));
}
public function search(Request $request)
{
    $query = $request->input('query');

    $sort = $request->sort;

    /*
    |--------------------------------------------------------------------------
    | LOCAL DATABASE BOOKS
    |--------------------------------------------------------------------------
    */

    $booksQuery = Book::where('title', 'LIKE', "%$query%")
        ->orWhere('author', 'LIKE', "%$query%");

    /*
    |--------------------------------------------------------------------------
    | LOCAL BOOK SORTING
    |--------------------------------------------------------------------------
    */

    if($sort == 'oldest'){

        $booksQuery->oldest();

    }
    elseif($sort == 'az'){

        $booksQuery->orderBy('title', 'asc');

    }
    elseif($sort == 'za'){

        $booksQuery->orderBy('title', 'desc');

    }
    else{

        $booksQuery->latest();

    }

    $books = $booksQuery->paginate(12);

    /*
    |--------------------------------------------------------------------------
    | OPEN LIBRARY API
    |--------------------------------------------------------------------------
    */

    $response = Http::withoutVerifying()->get(
        'https://openlibrary.org/search.json?q=' . urlencode($query)
    );

    $apiBooks = array_slice(
        $response->json()['docs'] ?? [],
        0,
        12
    );

    /*
    |--------------------------------------------------------------------------
    | API BOOK SORTING
    |--------------------------------------------------------------------------
    */

    if($sort == 'oldest'){

        usort($apiBooks, function($a, $b){

            return ($a['first_publish_year'] ?? 0)
                <=> ($b['first_publish_year'] ?? 0);

        });

    }
    elseif($sort == 'az'){

        usort($apiBooks, function($a, $b){

            return strcmp(
                $a['title'] ?? '',
                $b['title'] ?? ''
            );

        });

    }
    elseif($sort == 'za'){

        usort($apiBooks, function($a, $b){

            return strcmp(
                $b['title'] ?? '',
                $a['title'] ?? ''
            );

        });

    }
    else{

        /*
        |--------------------------------------------------------------------------
        | NEWEST FIRST
        |--------------------------------------------------------------------------
        */

        usort($apiBooks, function($a, $b){

            return ($b['first_publish_year'] ?? 0)
                <=> ($a['first_publish_year'] ?? 0);

        });

    }

    return view('books', compact(
        'books',
        'apiBooks',
        'query',
        'sort'
    ));
}
}
