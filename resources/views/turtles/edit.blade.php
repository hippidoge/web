<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать: {{ $turtle->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1>Редактирование: {{ $turtle->name }}</h1>
        
        <form action="{{ route('turtles.update', $turtle->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            @method('PUT')
            @include('turtles._form')
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('turtles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>