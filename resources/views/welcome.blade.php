<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Семейство черепах</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg" style="background-color: #1e4d3a;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="{{ route('turtles.index') }}">
                <img src="https://cdn-icons-png.flaticon.com/512/8334/8334151.png"
                     alt="Логотип" width="50" height="50" class="me-2 rounded">
                <span>Семейство черепах</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Переключить навигацию">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-2">
                    @auth
                        <li class="nav-item text-white">{{ auth()->user()->name }}</li>
                        <li><a class="btn btn-sm btn-outline-light" href="{{ route('users.index') }}">Пользователи</a></li>
                        @if(auth()->user()->is_admin)<li><a class="btn btn-sm btn-warning" href="{{ route('turtles.trashed') }}">Удалённые</a></li>@endif
                        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-light">Выйти</button></form></li>
                    @else
                        <li><a class="btn btn-sm btn-light" href="{{ route('login') }}">Войти</a></li>
                        <li><a class="btn btn-sm btn-warning" href="{{ route('register') }}">Регистрация</a></li>
                    @endauth
                    <li class="nav-item">
                        <button id="loadBtn" class="btn btn-sm text-dark fw-bold" style="background-color: #84a98c;">
                            Загрузить
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            <h1 class="text-center mb-4">Список черепах</h1>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            
            <div class="text-center mb-5">
                @auth<a href="{{ route('turtles.create') }}" class="btn btn-success btn-lg shadow-sm">Добавить черепаху</a>@else<p>Войдите или зарегистрируйтесь, чтобы добавлять объекты.</p>@endauth
            </div>
            
            <div class="row">
                @foreach($turtles as $turtle)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm turtle-card">
                            @if($turtle->image_path)
                                <img src="{{ asset('storage/' . $turtle->image_path) }}" class="card-img-top" alt="{{ $turtle->name }}" style="height: 200px; object-fit: cover;">
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $turtle->name }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ $turtle->latin_name }}</h6><small class="text-muted mb-2">Автор: {{ $turtle->user?->name ?? 'Не назначен' }}</small>
                                <p class="card-text flex-grow-1">{{ $turtle->description }}</p>
                                
                                <div class="mt-auto d-flex justify-content-between gap-1">
                                    <a href="{{ route('turtles.show', $turtle->id) }}" class="btn btn-primary btn-sm">Подробнее</a>
                                    @auth @if(auth()->user()->can('update',$turtle))<a href="{{ route('turtles.edit', $turtle->id) }}" class="btn btn-warning btn-sm">Изменить</a>@endif @if(auth()->user()->can('delete',$turtle))
                                    
                                    <form action="{{ route('turtles.destroy', $turtle->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить эту черепаху?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                    </form>@endif @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <footer class="py-3 mt-auto" style="background-color: #1e4d3a;">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center">
            <p class="text-white mb-0 small">Захаров Евгений Николаевич</p>
            <div class="d-flex gap-2">
                <a href="#" class="text-white text-decoration-none border border-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">in</a>
                <a href="#" class="text-white text-decoration-none border border-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">f</a>
                <a href="#" class="text-white text-decoration-none border border-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">t</a>
            </div>
        </div>
    </footer>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="loadToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fa-solid fa-spinner toast-loading-icon me-2"></i>
                <strong class="me-auto">Загрузка</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Закрыть"></button>
            </div>
            <div class="toast-body">
                Функционал загрузки пока недоступен. Попробуйте позже.
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>