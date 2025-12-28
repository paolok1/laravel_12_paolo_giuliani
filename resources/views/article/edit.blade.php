<x-layout>
     <h1 class="text-center bg-dark">Dettagli</h1>
    <div>
      <h1>@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif</h1>
    </div>

     <x-display-errors/>

     
    <div class="container">
    <div class="row mt-5 justify-content-center">
        <div class="col-12-col-md-6 justify-content-center">
<form class="bg-dark rounded-2 shadow p-3" method="POST" action="{{route('article.update', $article)}}" 
  enctype="multipart/form-data">
    @csrf
    @method('PUT')
  <div class="mb-3">
    <label for="name" class="form-label ml-3">Nome Articolo</label>
    <input name="name" type="text" value="{{$article->name}}" class="form-control" id="name">
  </div>
  <div class="mb-3">
    <label for="description" class="form-label ml-3">Descrizione</label>
    <textarea name="description" cols="30" class="form-control" id="description">{{$article->description}}</textarea>
  </div>
  <div class="mb-3">
  <label for="brand" class="form-label ml-3">Marca</label>
  <input name="brand" type="text" value="{{$article->brand}}" class="form-control" id="brand">
</div>
    <div class="mb-3 img-fluid h-20 w-20">
    <span class="form-label ml-3">immagine attuale:</span>
    <img src="{{Storage::url($article->img)}}" alt="immagine copertina">
    </div>
    <div class="mb-3">
    <label for="img" class="form-label ml-3">inserisci immagine</label>
    <input name="img" type="file" class="form-control d-flex me-3" id="img">
  </div>
  <button type="submit" class="btn btn-danger mb-2">Modifica</button>
</form>
        </div>
    </div>
</div>
</x-layout>