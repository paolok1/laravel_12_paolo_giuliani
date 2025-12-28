<x-layout>
  <header class="header">
    <div class="container h-auto d-flex justify-content-center align-items-center">
        <div class="row h-auto text-4xl">
            <h1 class="homepage text-center">Articoli inseriti</h1>
            <div class="col-12 col-md-6">
            </div>
        </div>
    </div>
  </header>
        <div class="text-center justify-content-centers">
                  <h1>@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif</h1>
        </div>
        <div class="container">
        <div class="row">
            @foreach($articles as $article)
            <div class="col-12 col-md-4">
                <div class="card mb-4" style="width: 12rem;">
                    <img src="{{Storage::url($article->img)}}" class="card-img-top" alt="immagine copertina">
                    <div class="card-body">
                        <h5 class="card-title">{{$article->name}}</h5>
                        <p class="card-text">{{$article->description}}</p>
                        <p class="card-text">{{$article->brand}}</p>
                        <div class="d-flex">
                            @forelse ($article->genres as $genre )
                                <a href="">{{$genre->name}}</a>
                            @empty    
                            @endforelse
                        </div>
                        <a href="{{route('article.show', compact('article') )}}" class="btn btn-primary">Descrizione</a>
                        <a href="{{route('article.edit', compact('article') )}}" class="btn btn-primary mt-2">Modifica</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</x-layout>