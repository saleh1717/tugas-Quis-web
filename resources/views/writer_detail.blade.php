@extends('layouts.app')

@section('content')
<h2>Our Writers</h2>
<ul>
  @foreach($writers as $writer)
    <li><a href="{{ route('writers.show', $writer->id) }}">{{ $writer->name }}</a></li>
  @endforeach
</ul>
@endsection
