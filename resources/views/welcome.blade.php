<x-layout>
<header class="header">
    <div class="container h-100 d-flex justify-content-center align-items-center">
        <div class="row h-100 text-4xl">
            <div class="col-12 col-md-6">
                <h1 class="homepage text-center">HOMEPAGE</h1>
            </div>
        </div>
    </div>
    <div>
        @if(session()->has('successMessage'))
        <div class="alert alert-success">
            {{ session('successMessage') }}
        </div>
        @endif
    </div>
</header>


</x-layout>