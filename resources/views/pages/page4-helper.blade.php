@extends('layouts.app')

@section('content')
<x-page-header pagetitle="Built In and Custom Helpers" />

<div class="wrapper wrapper-content">
    <div class="">

        @php
            $salary = 100000;
        @endphp

        <p>{{ Number::format($salary) }}</p>
        <p>{{ Number::format($salary, precision:2) }}</p>
        <p>{{ Number::format($salary, maxPrecision:2) }}</p>

        <p>{{ Number::format($salary) }}</p>
        <p>{{ Number::format($salary, precision:2) }}</p>
        <p>{{ Number::format($salary, maxPrecision:2) }}</p>

        @php
            $fname = "June Rey";
            $mname = "L.";
            $lname = "Palabrica";
            $suffix = "Jr.";
        @endphp

        <p>Fullname: {{ format_fullname($fname, $mname, $lname, $suffix, 1, 1) }}</p>
        <p>Fullname: {{ format_fullname($fname, $mname, $lname, $suffix, 0, 1) }}</p>


        @php
            $d1 = "2024-09-17";
            $d2 = "2024-09-18";
        @endphp

        <p>{{ compare_date($d1, $d2) }}</p>
    </br>
        <p>Format1: {{ format_report_date($d1, 1) }}</p>
        <p>Format2: {{ format_report_date($d1, 2) }}</p>
        <p>Format3: {{ format_report_date($d1, 3) }}</p>
        <p>Format4: {{ format_report_date($d1, 0) }}</p>

    </div>
</div>
@endsection