@extends('layouts.landing')

@section('content')
    @include('landing._navbar', ['rb' => $rb])
    @include('landing._hero', ['rb' => $rb])
    @include('landing._about', ['rb' => $rb])
    @include('landing._services', ['rb' => $rb])
    @include('landing._products', ['rb' => $rb, 'products' => $products])
    @include('landing._gallery', ['rb' => $rb])
    @include('landing._contact', ['rb' => $rb])
    @include('landing._footer', ['rb' => $rb])
@endsection
