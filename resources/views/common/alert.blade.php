@if(session('sucessMessage'))
    <div class="alert alert-success alert-dismissible fade show text-s" 
        role="alert">
        {{ session('sucessMessage') }}
        <button 
            type="button" 
            class="btn-close" 
            data-bs-dismiss="alert" 
            aria-label="Close">
        </button>
    </div>
@endif
@if(session('errorMessage'))
    <div class="alert alert-danger alert-dismissible fade show text-s" 
        role="alert" >
        {{ session('errorMessage') }}
        <button type="button" 
            class="btn-close" 
            data-bs-dismiss="alert" 
            aria-label="Close"></button>
    </div>
@endif
