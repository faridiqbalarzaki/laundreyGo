    <!-- Global Toast Container & Modal Sandbox -->
    <div id="toast-container" class="toast-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 8px; pointer-events: none;"></div>
    <div id="modal-sandbox"></div>

    <!-- Native Scripts -->
    <script src="<?= \App\Core\Helper::asset('js/receipt-share.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../assets/js/receipt-share.js') ?: '1' ?>"></script>
    <script src="<?= \App\Core\Helper::asset('js/app.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../assets/js/app.js') ?: '1' ?>"></script>
</body>
</html>
