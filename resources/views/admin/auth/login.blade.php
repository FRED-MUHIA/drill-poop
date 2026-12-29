<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Drillpop Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-login-page">
    <main class="admin-login-card">
        <a class="admin-brand login-brand" href="{{ route('home') }}"><span><i class="fa-solid fa-network-wired"></i></span><div><strong>DRILLPOP</strong><small>SOLUTIONS</small></div></a>
        <div class="login-copy"><span>Secure access</span><h1>Welcome back.</h1><p>Sign in to manage your products and financial records.</p></div>
        @if ($errors->any())<div class="admin-alert error"><i class="fa-solid fa-circle-exclamation"></i>{{ $errors->first() }}</div>@endif
        <form class="admin-form" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <label class="check-field"><input type="checkbox" name="remember" value="1"><span>Keep me signed in</span></label>
            <button class="admin-primary wide" type="submit">Sign in <i class="fa-solid fa-arrow-right"></i></button>
        </form>
        <a class="back-site" href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Back to website</a>
    </main>
</body>
</html>
