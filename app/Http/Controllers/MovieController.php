<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Events\CustomMessageEvent;

class MovieController extends Controller
{
    //will display the table of movies
    public function index(){
        $data = DB::table('movies')
            ->select('movies.*', 'category.category')
            ->leftJoin('category', 'category.id', '=', 'movies.category_id')
            ->get();
//        dd($data);
        $horror_count = DB::table('movies')->where('category_id', 1)->count();
        $love_count = DB::table('movies')->where('category_id', 2)->count();
        $action_count = DB::table('movies')->where('category_id', 3)->count();
        $comedy_count = DB::table('movies')->where('category_id', 4)->count();
//        dd($action_count);
        event(new CustomMessageEvent('Movies page visited'));
        return view('pages.page1', compact('data', 'horror_count', 'love_count', 'action_count','comedy_count'));
    }

    //add form
    public function show_add_form(){
        $category = DB::table('category')->get();
        return view('pages.add-movie-form', compact('category'));
    }

    //perform adding record
    public function do_add(Request $request){

        $request->validate([
            'title' => 'required|string|max:100',
            'star_rating' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:1000'
        ]);

        // check if the request has a file
        $filename = NULL;
        if($request->file('image')){
            $file = $request->file('image');
            $filename = $file->getClientOriginalName();  //get the name
            //save to folder
            $file->move('_uploads', $filename);
        }

        // insert data to DB
        $query = DB::table('movies')
                ->insert([
                    'category_id' => $request->input('category_id'),
                    'title' => $request->input('title'),
                    'description' => $request->input('description'),
                    'director' => $request->input('director'),
                    'star_rating' => $request->input('star_rating'),
                    'date_published' => $request->input('date_published'),
                    'image' => $filename
                ]);

                if($query){
                    return (redirect(url('/page1')))->with('success', 'Movie added successfully');
                }
    }

    public function do_delete($id){
        $query = DB::table('movies')
                ->where('id', $id)
                ->delete();

        if($query){
            return (redirect(url('/page1')))->with('success', 'Movie deleted successfully');
        }
    }


    public function show_edit_form($id){
        $data = DB::table('movies')
        ->where('id', $id)
        ->get();

        $category = DB::table('category')->get();
        return view('pages.edit-movie-form', compact('data', 'category'));
    }

    public function do_edit(Request $request){

        $request->validate([
            'title' => 'required|string|max:100',
            'star_rating' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:1000'
        ]);

        $query = DB::table('movies')
            ->where('id', $request->input('id'))
            ->update([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'director' => $request->input('director'),
                'star_rating' => $request->input('star_rating'),
                'date_published' => $request->input('date_published')
            ]);

            if($query){
                return (redirect(url('/page1')))->with('success', 'Movie updated successfully');
            }
    }

    public function do_print(){
        $data = DB::table('movies')
        ->leftJoin('category', 'category_id', '=', 'movies.category_id')
        ->select('movies.*', 'category.category')
        ->get();

        $pdf = Pdf::loadView('pages.print', compact('data'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->output();
        return $pdf->stream();
        // return $pdf->download('invoice.pdf');
        // return view('pages.print', compact('data'));
    }


}
