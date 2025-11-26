@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                     المؤلفون
                </div>
                <div class="card-body">
                    <div class="row justify-content-center">
                        <form action="{{route('galary.authores.search')}}" method="GET">
                            <div class="row d-flex justify-content-center">
                                <input type="text" class="col-3 mx-sm-3 mb-2" name="term" placeholder="ابحث عن مؤلف...">
                                <button type="submit"  class="col-1 btn btn-secondary bg-secondary mb-2">ابحث</button>

                            </div>
                        </form>
                    </div>
                    <hr>
                    <br>
                    <h3 class="mb-4">{{$title}}</h3>
                    @if ($authores->count())
                    <ul class="list-group">
                        @foreach ($authores as $author)
                        <a href="{{route('galary.authores.show',$author)}}" style="color: gray">
                            <li class="list-group-item">
                                {{$author->name}} ({{$author->books->count()}})
                            </li>
                            </a>
                        @endforeach
                        

                    </ul>

                    @else
                    <div class="col-12 alert alert-info mt-4 mx-auto text-center">
                        لا نتائج
                    </div>
                        
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
    
@endsection