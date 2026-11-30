@extends('layouts.Frontend.app')
@section('title')
    Beranda
@endsection

@section('content')
    
    {{-- Slider --}}
    @section('slider')
        @include('frontend.content.slider')
    @endsection

    {{-- About / Tentang Sekolah --}}
    @section('about')
        @include('frontend.content.about')
    @endsection

@endsection