<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | DeutschClass</title>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">

</head>

<body>

    <main class="auth-wrapper">

        <div class="auth-brand">

            <div class="brand-logo">

                <div class="german-flag">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <h1>DeutschClass</h1>

            </div>

            <p>PORTAL PEMBELAJARAN BAHASA JERMAN</p>

        </div>

        <div class="auth-card">

            @if(session('success'))

                <div class="auth-success">
                    {{ session('success') }}
                </div>

            @endif

            @if($errors->any())

                <div class="auth-error">

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            @endif

            @yield('content')

        </div>

        <footer class="auth-footer">

            © {{ date('Y') }} DeutschClass

        </footer>

    </main>

    @stack('scripts')

</body>

</html>