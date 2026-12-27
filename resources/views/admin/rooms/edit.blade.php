@extends('admin.layout')
@section('title', 'Edit Kamar')
@section('heading', 'Edit Kamar')
@section('content')
    @include('admin.rooms._form', ['room' => $room])
@endsection
