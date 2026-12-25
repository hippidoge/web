<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $turtle->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container mt-5">
        <a href="{{ route('turtles.index') }}" class="btn btn-secondary mb-3">← Назад к списку</a>
        
        <div class="card">
            @if($turtle->image_path)
                <img src="{{ asset('storage/' . $turtle->image_path) }}" class="card-img-top" style="max-height: 400px; object-fit: cover;">
            @endif
            
            <div class="card-body">
                <h1 class="card-title">{{ $turtle->name }}</h1>
                <h4 class="card-subtitle mb-3 text-muted">{{ $turtle->latin_name }}</h4>
                <p class="lead">{{ $turtle->description }}</p>
                
                @if($turtle->details)
                    <p><strong>Подробности:</strong> {{ $turtle->details }}</p>
                @endif

                @if($turtle->discovered_at)
                    <p><strong>Дата открытия:</strong> {{ $turtle->discovered_at->format('d.m.Y') }}</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>