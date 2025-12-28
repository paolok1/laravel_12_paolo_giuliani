<x-layout>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center">
        <div class="col-12 col-md-8">
            <h2 class="display-4 text-center">Visualizza per categorie</h2>

            @foreach ($genres as $genre)
                <div class="col-12 col-md-3 d-flex justify-content-center">
                    <a href="{{route('genre.show', compact('genre') )}}" class="h-100 w-100">
                        <div class="d-flex justify-content-center align-items-center">
                            <h3 class="text-white fs-6">{{$genre->name}}</h3>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    </div>
</div>

</x-layout>