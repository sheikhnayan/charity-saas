<!-- Zero-Flash Theme Init -->
<script>
  (function () {
    try {
      var saved = localStorage.getItem('rb_backend_theme') || 'light';
      var theme = saved === 'dark' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', theme);
      document.documentElement.classList.add(theme === 'dark' ? 'theme-dark' : 'theme-light');
      document.documentElement.classList.remove(theme === 'dark' ? 'theme-light' : 'theme-dark');
      if (window.innerWidth >= 1200 && localStorage.getItem('rb_sidebar_collapsed') === '1') {
        document.documentElement.classList.add('rb-sidebar-collapsed');
      }
    } catch (e) {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  })();
</script>
