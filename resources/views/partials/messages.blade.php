@if(session('status'))
    <div class="alert success" role="status">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="alert error" role="alert"><strong>Revisa estos datos</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
