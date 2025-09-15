@extends('layouts.app')

@section('content')
<x-page-header pagetitle="Add Movie" class="bg-white" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <form action="{{ url('/add-movies') }}" method="post" enctype="multipart/form-data" class="col-6 border shadow mb-3">
                @csrf()
                    <div class="form-group mt-2">
                        <label for="">Category</label>
                        <select name="category_id" class="form-control" id="category_id">
                            <option>Select Category</option>
                            @foreach ($category as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mt-2">
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" id="title">
                        @error('title')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Description</label>
                        <input type="text" class="form-control" name="description" id="description">
                    </div>
                    <div class="form-group">
                        <label for="">Rating</label>
                    <input type="number" class="form-control" name="star_rating" id="star_rating" min="1" max="5">
                    @error('star_rating')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Director</label>
                        <input type="text" class="form-control" name="director" id="director">
                    </div>
                    <div class="form-group">
                        <label for="">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                        @error('image')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Date Published</label>
                        <input type="date" class="form-control" name="date_published" id="title">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary mb-2">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection