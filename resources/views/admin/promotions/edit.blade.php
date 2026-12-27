@extends('admin.layout')
@section('title', 'Edit Promo')
@section('heading', 'Edit Promo')
@section('content')
    @include('admin.promotions._form', ['promotion' => $promotion])
@endsection
