@extends('backend.v_layout.app')

@section('content')
<div class="reader-container">
    <div class="reader-nav">
        <select name="chapter" onchange="location = this.value;">
            <option value="chapter-1">Chapter 1</option>
            <option value="chapter-2">Chapter 2</option>
        </select>
        
        <div class="prev-next">
            <a href="#" class="btn">Prev</a>
            <a href="#" class="btn">Next</a>
        </div>
    </div>

    <div class="image-list">
        @foreach($images as $image)
            <img src="{{ asset('storage/manga/' . $image) }}" alt="Page {{ $loop->iteration }}" loading="lazy">
        @endforeach
    </div>

    <div class="reader-nav">
        <a href="#" class="btn">Next Chapter</a>
    </div>
</div>
@endsection