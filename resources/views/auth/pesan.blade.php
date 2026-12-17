@if(session('ok'))
    <div class="alert ok" role="status">{{ session('ok') }}</div>
@endif
@if($errors->any())
    <div class="alert err" role="alert">
        <ul>
            @foreach(collect($errors->keys())->map(fn ($kolom) => $errors->first($kolom))->unique() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
