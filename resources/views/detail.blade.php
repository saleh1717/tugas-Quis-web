@extends('layouts.app')

@section('content')
<h2>{{ $category->name }} Materials</h2>
@foreach($articles as $article)
  <div class="mb-3">
    <h4>{{ $article->title }}</h4>
    <p>{{ $article->content }}</p>
    <small>{{ $article->date_posted }} | {{ $article->writer->name }}</small>
    <hr>
  </div>
@endforeach
@endsection
