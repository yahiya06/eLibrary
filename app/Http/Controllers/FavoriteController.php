<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Favorite;
use App\Models\Book;

class FavoriteController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADD FAVORITE
    |--------------------------------------------------------------------------
    */

    public function add($id)
    {
        if(!session('user')){

            return redirect('/login');

        }

        $user = (array) session('user');

        $exists = Favorite::where('user_id', $user['id'])
            ->where('book_id', $id)
            ->exists();

        if(!$exists){

            Favorite::create([

                'user_id' => $user['id'],

                'book_id' => $id

            ]);

        }

        return redirect()->back()
    ->with('success', 'Book added to favorites ❤️');
    }

    /*
|--------------------------------------------------------------------------
| ADD API FAVORITE
|--------------------------------------------------------------------------
*/

public function addApi(Request $request)
{
    if(!session('user')){

        return redirect('/login');

    }

    $user = (array) session('user');

    Favorite::create([

        'user_id' => $user['id'],

        'is_api' => true,

        'api_title' => $request->title,

        'api_author' => $request->author,

        'api_cover' => $request->cover,

        'api_link' => $request->link

    ]);

  return redirect()->back()
    ->with('success', 'Book added to favorites ❤️');
}
    /*
    |--------------------------------------------------------------------------
    | FAVORITES PAGE
    |--------------------------------------------------------------------------
    */

  public function index()
{
    if(!session('user')){

        return redirect('/login');

    }

    $user = (array) session('user');

    /*
    |--------------------------------------------------------------------------
    | GET ALL FAVORITES
    |--------------------------------------------------------------------------
    */

    $favorites = Favorite::where('user_id', $user['id'])->get();

    return view('favorites', compact('favorites'));
}

    /*
    |--------------------------------------------------------------------------
    | REMOVE FAVORITE
    |--------------------------------------------------------------------------
    */

 public function remove($id)
{
    if(!session('user')){

        return redirect('/login');

    }

    $fav = Favorite::find($id);

    if($fav){

        $fav->delete();

    }

    return back();
}
}