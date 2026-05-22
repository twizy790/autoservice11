@if (session('success'))
    <div class="container">
        <div class="alert alert--success">{{ session('success') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="container">
        <div class="alert alert--error">
            <ul class="alert-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
