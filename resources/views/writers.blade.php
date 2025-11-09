@extends('layouts.app')

@section('content')
<h2>{{ $writer->name }}</h2>
<p>{{ $writer->bio }}</p>
<h4>Articles:</h4>
@foreach($writer->articles as $article)
  <div>
    <h5>{{ $article->title }}</h5>
    <p>{{ Str::limit($article->content, 100) }}</p>
    <hr>
  </div>
@endforeach
@endsection
