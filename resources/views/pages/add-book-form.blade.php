@extends('layouts.app')

@section('content')
<x-page-header pagetitle="Add Book" class="bg-white" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <form action="{{ url('/add-book') }}" method="post" class="col-6 border shadow mb-3">
                @csrf()
                    <div class="form-group mt-2">
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" id="title" required>
                    </div>
                    <div class="form-group">
                        <label for="">Description</label>
                        <input type="text" class="form-control" name="description" id="description">
                    </div>
                    <div class="form-group">
                        <label for="">Country Code</label>
                    <input type="number" class="form-control" name="country_id" id="country_id">
                    </div>
                    <div class="form-group">
                        <label for="">Stocks</label>
                        <input type="text" class="form-control" name="stocks" id="stocks">
                    </div>
                    <div class="form-group">
                        <label for="">Amount</label>
                        <input type="number" class="form-control" name="amount" id="amount">
                    </div>
                    <div class="form-group">
                        <label for="">Photo</label>
                        <input type="text" class="form-control" name="photo" id="photo">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary mb-2">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection