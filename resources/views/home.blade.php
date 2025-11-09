@extends('layouts.app')

@section('content')
<h2>Welcome to EduFun</h2>
<p>Explore knowledge about Data Science and Network Security!</p>

<div class="row">
  @foreach($articles as $article)
  <div class="col-md-4 mb-3">
    <div class="card">
      <div class="card-body">
        <h5>{{ $article->title }}</h5>
        <p>{{ Str::limit($article->content, 80) }}</p>
        <small>{{ $article->date_posted }} | {{ $article->writer->name }}</small><br>
        <a href="{{ route('category.show', $article->category->slug) }}" class="btn btn-primary btn-sm mt-2">Read More</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
