<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kombat blog</title>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{route('home')}}">KOMBAT BLOG</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar display-flex" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
              <a class="nav-link" href="{{ route('article.index') }}">Articoli inseriti</a>
          </li>

          <li class="nav-item"><a class="nav-link" href="{{route('article.create')}}">Inserisci articolo</a>
          </li>
          
          <li class="nav-item"><a class="nav-link" href="{{route('genre.create')}}">Inserisci categoria</a>
          </li>

          <li class="nav-item"><a class="nav-link" href="{{route('genre.index')}}">Tutte le categorie</a>
          </li>

            <form
              action=""
              method="POST">
              @csrf
            </form>
              
          </li>
        </div>
      </ul>
    </div>
    </div>
  </nav>

</body>

</html>