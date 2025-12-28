<x-layout>
  <header class="header">
    <div class="container h-100">
        <div class="row h-100 justify-content-center align-items-center text-4xl">
            <div class="col-12 col-md-6 d-flex justify-content-center">
                <h1 class="homepage text-center">Dettaglio dell'articolo: {{$article->name}}</h1>
            </div>
        </div>
    </div>
  </header>
        <div class="container">
          <div class="row">
            <div class="col-12 col-md-4">
                <div class="card mb-4" style="width: 12rem;">
                    <img src="{{Storage::url($article->img)}}" class="card-img-top" alt="immagine copertina">
                    <div class="card-body">
                        <h5 class="card-title">{{$article->name}}</h5>
                        <p class="card-text">{{$article->description}}</p>
                        <p class="card-text">{{$article->brand}}</p>

                        <div class="d-flex">
                            @forelse ($article->genres as $genre )
                            @if(!$loop->last)
                                <a href="{{ route('genre.show', compact('genre') )}}" class="card-text small text-capitalize mx-1">{{$genre->name}}, </a>
                            @else
                                 <a href="{{ route('genre.show', compact('genre') )}}" class="card-text small text-capitalize mx-1">{{$genre->name}}</a>
                             @endif    
                            @empty    
                            @endforelse
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="row">
                <form action="{{route('article.destroy', compact('article') )}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger mb-3" type="submit">Elimina l'articolo</button>
                </form>
            </div>
          </div>
       </div>

</x-layout>