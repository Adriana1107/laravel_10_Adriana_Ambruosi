<x-layout> 
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h2 class="text-center mt-5">I NOSTRI ARTICOLI</h2>
      </div>
    </div>

    <div class="row">
      @foreach($articles as $article)
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <x-card :article="$article"/>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>
