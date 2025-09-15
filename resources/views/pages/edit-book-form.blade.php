@extends('layouts.app')

@section('content')
<x-page-header pagetitle="Edit Book" class="bg-white" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <form action="{{ url('/edit-book') }}" method="post" class="col-6 border shadow mb-3">
                @csrf()
                    <div class="form-group mt-2">
                        <label for="">Title</label>
                        <input type="text" class="form-control" value="{{ $data[0]->title }}" name="title" id="title" required>
                    </div>
                    <div class="form-group">
                        <label for="">Description</label>
                        <input type="text" class="form-control" value="{{ $data[0]->description }}" name="description" id="description">
                    </div>
                    <div class="form-group">
                        <label for="">Country Code</label>
                    <input type="number" class="form-control" value="{{ $data[0]->country_id }}" name="country_id" id="country_id">
                    </div>
                    <div class="form-group">
                        <label for="">Stocks</label>
                        <input type="text" class="form-control" value="{{ $data[0]->stocks }}" name="stocks" id="stocks">
                    </div>
                    <div class="form-group">
                        <label for="">Amount</label>
                        <input type="number" class="form-control" value="{{ $data[0]->amount }}" name="amount" id="amount">
                    </div>
                    <div class="form-group">
                        <label for="">Photo</label>
                        <input type="text" class="form-control" value="{{ $data[0]->photo }}" name="photo" id="photo">
                    </div>
                    <input type="hidden" value="{{ $data[0]->id }}" name="id">
                    <hr>
                    <button type="submit" class="btn btn-primary mb-2">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection