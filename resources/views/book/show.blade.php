@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])
@section('content')
<div class="flex flex-col md:flex-row bg-white shadow-md rounded-lg overflow-hidden">
  <div class="md:w-1/3">
    <div class="flex justify-center text-8xl mb-2">📔</div>
  </div>
  <div class="md:w-2/3 p-4">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $viewData["book"]["name"] }}</h2>
    <p class="text-gray-600">{{ $viewData["book"]["description"] }}</p>
  </div>
</div>
@endsection
