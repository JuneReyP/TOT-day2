@extends('layouts.app')

@section('content')
<x-page-header pagetitle="List of Books" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <a href="{{ url('/add-book-form') }}">Add Book</a>
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>TITLE</th>
                    <th>DESCRIPTION</th>
                    <th>Country Code</th>
                    <th>Stocks</th>
                    <th>Amount</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->description }}</td>
                    <td>{{ $book->country_id }}</td>
                    <td>{{ $book->stocks }}</td>
                    <td>{{ $book->amount }}</td>
                    <td>{{ $book->photo }}</td>
                    <td>
                        <a href="{{ url('/do-edit-book/'.$book->id) }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                        <a href="{{ url('/delete-book/'.$book->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection@extends('layouts.app')

@section('content')
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-4">
        <h2>This is main title</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.html">This is</a>
            </li>
            <li class="breadcrumb-item active">
                <strong>Breadcrumb</strong>
            </li>
        </ol>
    </div>
    <div class="col-sm-8">
        <div class="title-action">
            <a href="" class="btn btn-primary">This is action area</a>
        </div>
    </div>
</div>

<div class="wrapper wrapper-content">
    <div class="middle-box text-center animated fadeInRightBig">
        <h3 class="font-bold">This is page content</h3>
        <div class="error-desc">
            You can create here any grid layout you want. And any variation layout you imagine:) Check out
            main dashboard and other site. It use many different layout.
            <br/><a href="index.html" class="btn btn-primary m-t">Dashboard</a>
        </div>
    </div>
</div>
@endsection