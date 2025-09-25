<x-layout> 
<div class="container-fluid">
  <div class="row justify-content-center align-items-center">
    <div class="row">
      <h2 class="display-5 text-center">{{$article['name']}}</h2>
    </div>
    <div class="col-12 col-md-6 d-flex flex-column justify-content-center align-items-center">
      <h5>{{$article['description']}}</h5>
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ullam voluptatem excepturi unde placeat natus explicabo obcaecati deserunt, maiores earum tempora, officia ex illum quibusdam! Cumque quis tempora odio dolorem provident.</p>
    </div>
    <div class="col-12 col-md-6 mt-3">
     @if ($article->img)
    <img class="bg-custom" src="{{ Storage::url($article->img) }}" alt="immagine di {{ $article->name }}">
@endif

      </div>


  </div>
</div>

    </x-layout>