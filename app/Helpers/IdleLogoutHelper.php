<?php

if (!function_exists('idleLogoutScript')) {
    /**
     * Menghasilkan script JavaScript untuk auto-logout setelah idle.
     *
     * @param int $minutes Jumlah menit idle sebelum logout
     * @param string|null $logoutUrl URL logout (default: base_url('logout') jika tersedia)
     * @return string HTML <script>...
     */
    function idleLogoutScript(int $minutes = 15, string $logoutUrl = null): string
    {
        $timeout = $minutes * 60 * 1000; // menit -> ms

        // Jika fungsi base_url() tersedia gunakan itu, kalau tidak fallback ke '/logout'
        if ($logoutUrl === null) {
            $logoutUrl = function_exists('base_url') ? base_url('logout') : '/logout';
        }

        return <<<HTML
<script>
(function() {
    let idleTime = 0;
    const maxIdle = {$timeout};

    function resetTimer() { idleTime = 0; }

    // Event yang dianggap aktivitas (touch disertakan untuk mobile)
    ['load','mousemove','keydown','scroll','click','touchstart'].forEach(function(e) {
        window.addEventListener(e, resetTimer, false);
    });

    // Tambahan: reset saat fokus kembali ke tab
    window.addEventListener('focus', resetTimer, false);

    setInterval(function() {
        idleTime += 1000; // +1 detik
        if (idleTime >= maxIdle) {
            // redirect ke route logout
            window.location.href = "{$logoutUrl}";
        }
    }, 1000);
})();
</script>
HTML;
    }
}
