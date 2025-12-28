<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreArticleRequest;

class ArticleController extends Controller
{
    public function create()
    {
        $genres = Genre::all();
        return view('article.create', compact('genres'));
    }


    public function store(StoreArticleRequest $request){
            Article::create($request->validated());
[
    'name' => 'required|min:3|max:255',
    'description' => 'required|max:500',
    'brand' => 'required',
    'img' => 'nullable|image|max:2048'
];

[
    'name.required' => 'Il nome è obbligatorio!',
    'name.min' => 'Il nome deve avere almeno 3 caratteri!',
    'description.required' => 'La descrizione è obbligatoria!',
    'brand.required' => 'Nome del brand obbligatorio!', 
    'img.image' => 'Il file deve essere un\'immagine valida!',
    'img.max' => 'L\'immagine non può superare i 2MB!'
];

$article = Article::create([
'name' => $request->name,
'description' => $request->description,
'brand' => $request->brand
]);
if ($request->file('img')) {
  $article->img = $request->file('img')->store('img', 'public');
  
}else{
  $article->img = 'img/default-png';
}

$article->save();

$article->genres()->attach($request->genres);
return redirect()->back()->with('message', 'prodotto inserito correttamente!');
    }

    public function show(Article $article){
        return view('article.show', compact('article'));
    }


    public function index()
{
    $articles = Article::all();
    return view('article.index', compact('articles'));
}


    public function edit(Article $article)
    {
        return view('article.edit', compact('article'));
    }


        public function update(StoreArticleRequest $request, article $article)
    {
        $article->update([
        $article->name = $request->name,
        $article->description = $request->description,
        $article->brand = $request->brand,
        ]);

            if($request->file('img')){

            Storage::delete($article->img);
            $request->validate(['img' => 'image']);
            $article->update([$article->img = $request->file('img')->store('img', 'public')
        ]);
            
        }
        
        return redirect()->back()->with('message', 'Hai modificato correttamente il prodotto!');
    }



        public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('article.index')->with('message', 'Hai eliminato correttamente il prodotto!');
    }


    }



