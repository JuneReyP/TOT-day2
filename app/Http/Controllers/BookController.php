<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(){
        $data = DB::table('books')->get();
        return view('pages.page2', compact('data'));
    }

    // add form
    public function show_add_book(){
        return view('pages.add-book-form');
    }

    //perform adding record
    public function do_add_book(Request $request){
        $query = DB::table('books')
                ->insert([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'country_id' => $request->input('country_id'),
                'stocks' => $request->input('stocks'),
                'amount' => $request->input('amount'),
                'photo' => $request->input('photo')
            ]);
        if($query){
            return (redirect(url('/page2')))->with('success', 'Book added successfully');
        }
    }

    // delete record
    public function do_delete($id){
        $query = DB::table('books')
                ->where('id', $id)
                ->delete();
        if($query){
            return (redirect(url('/page2')))->with('success', 'Book Deleted successfully');
        }
    }
    

    // edit form
    public function show_edit_form($id){
        $data = DB::table('books')
                ->where('id', $id)
                ->get();
        return view('pages.edit-book-form', compact('data'));
    }

    // perform editing/updating record
    public function do_edit_book(Request $request){
        $query = DB::table('books')
                ->where('id', $request->input('id'))
                ->update([
                    'title' => $request->input('title'),
                    'description' => $request->input('description'),
                    'country_id' => $request->input('country_id'),
                    'stocks' => $request->input('stocks'),
                    'amount' => $request->input('amount'),
                    'photo' => $request->input('photo')
                ]);
        if($query){
            return (redirect(url('/page2')))->with('success', 'Book updated successfully');
        }
    }
}
