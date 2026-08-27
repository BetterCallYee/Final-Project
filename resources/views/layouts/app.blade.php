<!doctype html>
<html lang="th">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Parking</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  @stack('head')
</head>

<body>
  <div id="toast" class="toast" role="status" aria-live="polite"></div>
  <header class="container" style="display:flex;justify-content:space-between;align-items:center;gap:16px">
    <a href="{{ route('home') }}" class="btn" style="background:transparent;border:1px solid #2a3146">🚗 Parking</a>
    <nav style="display:flex;gap:12px;align-items:center">
      <a href="{{ route('lots') }}">แผนที่ที่จอด</a>
      <a href="{{ route('history') }}">ประวัติ</a>
      <a href="{{ route('contact') }}">Contact Me</a>
      @if (current_user() && (current_user()['role'] ?? '') === 'admin')
        <a href="{{ route('admin.dashboard') }}">Admin</a>
      @endif
      @if (! current_user())
        <a href="{{ route('login') }}" class="btn">เข้าสู่ระบบ</a>
      @else
        <span>สวัสดี, {{ h(current_user()['name'] ?? '') }}</span>
        <a href="{{ route('logout') }}" class="btn" style="background:#333">ออก</a>
      @endif
    </nav>
  </header>
  <main class="container">
    @yield('content')
  </main>

  <!-- ===== Footer ===== -->
  <footer id="bottom" class="footer" style="color: white; text-align: center; padding: 12px 0; background-color: black;">
    <p>© <span id="year"></span> Parking. All rights reserved.</p>
  </footer>

  <!-- JS (Bootstrap first if app.js depends on it) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Inline code must be in its own script tag -->
  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>

  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
