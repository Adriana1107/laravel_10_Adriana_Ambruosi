<x-layout>

    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center align-content-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center">
                    <h1 class="text-center">Accedi</h1>
                </div>
            </div>
        </div>
    </header>

    <x-display-errors/>

    <div class="container">
        <div class="row mt-5">
            <div class="col-12 col-md-6">
                  <form action="{{Route('login')}}" method="POST">
                @csrf
  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp">
  </div>
 
  <div class="mb-3">
    <label for="Password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password">
  </div>
  

  <button type="submit" class="btn btn-primary">Accedi</button>
</form>


            </div>
        </div>
    </div>

</x-layout>