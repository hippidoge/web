<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить черепаху</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1>Добавление новой черепахи</h1>
        
        <form action="{{ route('turtles.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            
            @include('turtles._form')
            
            <button type="submit" class="btn btn-success">Сохранить</button>
            <a href="{{ route('turtles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>