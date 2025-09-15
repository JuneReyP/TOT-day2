@extends('layouts.app')

@section('content')

<x-page-header pagetitle="Dashboard" class="bg-dark" />

<div class="wrapper wrapper-content">
    <div class="animated fadeInRightBig">
        <div class="row">
            <div class="col-4">
                <x-widget class="blue-bg">
                    <x-slot name="widData">
                        10
                    </x-slot>
                    <x-slot name="widtitle">
                        <h5>Test</h5>
                    </x-slot>

                    <x-slot name="widcontent">
                        <small>Lorem ipsum dolor sit amet consectetur.</small>
                    </x-slot>
                </x-widget>
            </div>
            <div class="col-4">
                <x-widget class="red-bg">
                    <x-slot name="icon">
                        fa fa-bus fa-4x
                    </x-slot>
                    <x-slot name="widData">
                        102
                    </x-slot>
                    <x-slot name="widtitle">
                        <h5>Test2</h5>
                    </x-slot>

                    <x-slot name="widcontent">
                        <small>Lorem ipsum dolor sit amet consectetur.</small>
                    </x-slot>
                </x-widget>
            </div>
            <div class="col-4">
                <x-widget class="yellow-bg">
                    <x-slot name="icon">
                        fa fa-cc fa-4x
                    </x-slot>
                    <x-slot name="widData">
                        106
                    </x-slot>
                    <x-slot name="widtitle">
                        <h5>Test3</h5>
                    </x-slot>

                    <x-slot name="widcontent">
                        <small>Lorem ipsum dolor sit amet consectetur.</small>
                    </x-slot>
                </x-widget>
            </div>
        </div>

        <x-box>
            <x-slot name="boxtitle">
                <h5>Lorem ipsum dolor sit amet consectetur.</h5>
            </x-slot>

            <x-slot name="boxcontent">
                <h5>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto vero laboriosam amet quasi temporibus voluptates, iure quas nobis sint tenetur dignissimos fugiat sunt hic adipisci eius praesentium vitae eligendi nostrum.</h5>
            </x-slot>
            <x-slot name="boxfooter">
                <button class="btn btn-primary">Save</button>
            </x-slot>
        </x-box>
        {{-- <h3 class="font-bold">This is page content</h3>
        <div class="error-desc">
            You can create here any grid layout you want. And any variation layout you imagine:) Check out
            main dashboard and other site. It use many different layout.
            <br/><a href="index.html" class="btn btn-primary m-t">Dashboard</a>
        </div> --}}

        {{-- <x-sub-header>
            Submit Data
            <p>This is a paragraph</p>
        </x-sub-header> --}}

    </div>
</div>
@endsection