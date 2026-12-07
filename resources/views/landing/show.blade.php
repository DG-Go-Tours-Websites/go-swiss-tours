@extends('layouts.app')
@section('light_header', '1')

{{-- Landing pages copied from goswisstours.com (tour-type pages, honeymoon, luxury, private, escorted, group, small-group,
     coach sub-pages). Content lives in pages.data.sections (Admin > Pages; seeded by `php artisan source:import` from
     database/seeders/data/source/landings/*.php); one partial per section type in landing/sections. --}}
@section('content')
    @foreach($sections as $n => $s)
        @includeIf('landing.sections.'.($s['type'] ?? 'missing'), ['s' => $s, 'n' => $n])
    @endforeach
@endsection
@section('flush_footer', '1')
