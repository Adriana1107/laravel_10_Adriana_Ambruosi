<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ Route('home')}}">Homepage</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="{{ Route('articoli')}}">Tutti i nostri articoli</a>
    @auth
        <a class="nav-link active" aria-current="page" href="{{ Route('articleCreate')}}">Crea articolo</a>
    @endauth
        <a class="nav-link active" href="{{ Route('contactUs.form')}}">contattaci</a>


    @guest
        <a class="nav-link active" aria-current="page" href="{{ Route('register')}}">Registrati</a>
        <a class="nav-link active" aria-current="page" href="{{ Route('login')}}">Accedi</a>
    @endguest

    @auth
        <form class="nav-link" aria-current="page" action="{{ Route('logout')}}" method="POST" type="submit">
        @csrf
        Logout</form>
    @endauth
        
      </div>
    </div>
  </div>
</nav>