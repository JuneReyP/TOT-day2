@extends('layouts.app')

@section('content')
<x-page-header pagetitle="Edit Movie" class="bg-white" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <form action="{{ url('/do-edit-movie') }}" method="post" class="col-6 border shadow mb-3">
                @csrf()
                    <div class="form-group mt-2">
                        <label for="">Category</label>
                        <select name="category_id" class="form-control" id="category_id">
                            @foreach ($category as $cat)
                                <option value="{{ $cat->id }}" @selected($cat->id == $data[0]->category_id)>{{ $cat->category }}</option>                                
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mt-2">
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" id="title" value="{{ $data[0]->title }}">

                        @error('title')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Description</label>
                        <input type="text" class="form-control" name="description" id="description" value="{{ $data[0]->description }}">
                    </div>
                    <div class="form-group">
                        <label for="">Rating</label>
                    <input type="number" class="form-control" name="star_rating" id="star_rating" value="{{ $data[0]->star_rating }}" min="1" max="5">

                    @error('star_rating')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Director</label>
                        <input type="text" class="form-control" name="director" id="director" value="{{ $data[0]->director }}">
                    </div>
                    <div class="form-group">
                        <label for="">Date Published</label>
                        <input type="date" class="form-control" name="date_published" id="title" value="{{ $data[0]->date_published }}">
                    </div>
                    <div class="form-group">
                        <label for="">Image</label>
                        <input type="file" class="form-control" value="{{ $data[0]->image }}" name="image" id="image">
                        @error('image')
                            <i class="alert text-danger"><small>{{ $message }}</small></i>                            
                        @enderror
                    </div>
                    <hr>
                    <input type="hidden" name="id" value="{{$data[0]->id}}">
                    <button type="submit" class="btn btn-primary mb-2">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection