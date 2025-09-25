<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class ArticleController extends Controller
{
    
    private $articles = [
        [
            'name' => 'JBL cassa',
            'price' => '30eur',
            'description' => 'musica',
            'img' => '/cassa.jpg'
        ],
        [
            'name' => 'Borraccia Termica',
            'price' => '14eur',
            'description' => 'sport',
            'img' => '/borraccia.jpg'
        ]
    ];

    public function articles()
    {
    
        return view('articoli', ['articles' => $this->articles]);
    }

    public function articlesDetail($name)
    {
        
        $article = collect($this->articles)->firstWhere('name', $name);

        if (!$article) {
            abort(404, 'Articolo non trovato');
        }

        return view('articlesDetail', ['article' => $article]);
    }

    public function create(){
    return view('articleCreate');
}


public function store(articleRequest $request)
{
    Article::create([
        'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description'),
        'img' => $request->file('img')->store('public/img')
    ]);

    return redirect()->route('home')->with('successMessage', 'Hai inserito correttamente il tuo articolo');
}



}


