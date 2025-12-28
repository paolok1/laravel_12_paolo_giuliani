<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2 class="text-center display-4 py-5">Articoli del genere: <span>{{$genre->name}}</span></h2>
        </div>
        <div class="row justify-content-center">
            @forelse ($genre->articles as $article)
            
            <div class="col-12 col-md-3 display-flex justify-content-center">
                    <div class="card mb-4" style="width: 12rem;">
                        <img src="{{Storage::url($article->img)}}" class="card-img-top" alt="immagine articolo">
                        <div class="card-body">
                        <h5 class="card-title">{{$article->name}}</h5>
                        <p class="card-text">{{$article->description}}</p>
                        <p class="card-text">{{$article->brand}}</p>
                    </div>
                 @empty

                    <div class="col-12 col-md-8 text-center">
                        <h4 class="text-center">
                            Nessun articolo collegato a questa categoria!
                        </h4>
                        <a class="text-white" href="{{route('article.create')}}">Crea Articolo</a>
                    </div>
                
                @endforelse
            </div>
        </div>
</x-layout>