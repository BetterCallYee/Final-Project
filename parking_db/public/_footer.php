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

<script src="assets/js/app.js"></script>
</body>
</html>
