@extends('layouts.app')

@section('content')

@if (Session::has('success'))
    <p class="alert alert-info">{{ Session::get('success') }}</p>
@endif

@if (Session::has('error'))
<p class="alert alert-danger">Error</p>
@endif



<x-page-header pagetitle="List of Movies" class="bg-danger" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <div class="col-3">
                <a href="{{ url('/add-movie-form') }}">Add Movie</a>
                <hr>
{{--                {{ dd($comedy_count) }}--}}
                <img src="https://quickchart.io/chart?cht=p3&chs=350x200&chd=t:{{$horror_count,$action_count,$love_count,$comedy_count}}&chl=Horror|Action|Love story|Comedy" width="100%">

            </div>

            <div class="col-9">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>TITLE</th>
                            <th>DESCRIPTION</th>
                            <th>RATING</th>
                            <th>PUBLISHED</th>
                            <th>DIRECTOR</th>
                            <th>IMAGE</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $movie)
                            <tr>
                                <td>{{ $movie->id }}</td>
                                <td>{{ $movie->title }}</td>
                                <td>{{ $movie->description }}</td>
                                <td>{{ $movie->star_rating }}</td>
                                <td>{{ $movie->date_published }}</td>
                                <td>{{ $movie->director }}</td>
                                <td><img src="{{ asset('_uploads/'.$movie->image) }}" alt="" width="100"></td>
                                <td>
                                    <a href="{{ url('/edit-movie/'.$movie->id) }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                                    <a href="{{ url('/delete-movie/'.$movie->id) }}" class="btn btn-danger" onclick="confirm('Delete?')"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">No records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <a href="{{url('/print') }}" class="btn btn-primary"><i class="fa fa-print"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
