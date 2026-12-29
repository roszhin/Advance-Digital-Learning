    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Init AOS
        AOS.init({ duration: 800, once: true });
        
        // Hide Loader
        $(document).ready(function() {
            setTimeout(function() {
                $('#loader').fadeOut('slow');
            }, 500); // 500ms delay for smooth transition
        });

        // Listen for OS theme changes if set to system
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (localStorage.getItem('theme_preference') === 'system') {
                setTheme('system');
            }
        });
        
        // Sync any theme selectors on the page to match current preference
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme_preference') || 'system';
            const selectors = document.querySelectorAll('.theme-selector');
            selectors.forEach(s => s.value = savedTheme);
            
            // Trigger initial Chart.js theme on load
            const actualTheme = document.documentElement.getAttribute('data-theme') || 'light';
            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: actualTheme } }));
        });

        // Chart.js Theme Sync
        window.addEventListener('themeChanged', (e) => {
            if (typeof Chart === 'undefined') return;
            const isDark = e.detail.theme === 'dark';
            const textColor = isDark ? '#D1D5DB' : '#666';
            const gridColor = isDark ? '#2B3445' : '#E5E7EB';
            
            Chart.defaults.color = textColor;
            if (Chart.defaults.scale) {
                Chart.defaults.scale.grid.color = gridColor;
                Chart.defaults.scale.ticks.color = textColor;
            }
            if (Chart.defaults.plugins && Chart.defaults.plugins.tooltip) {
                Chart.defaults.plugins.tooltip.backgroundColor = isDark ? '#181C24' : 'rgba(0,0,0,0.8)';
                Chart.defaults.plugins.tooltip.titleColor = '#fff';
            }
            
            for (let id in Chart.instances) {
                let chart = Chart.instances[id];
                if (chart.options.scales) {
                    for (let axis in chart.options.scales) {
                        if(chart.options.scales[axis].grid) chart.options.scales[axis].grid.color = gridColor;
                        if(chart.options.scales[axis].ticks) chart.options.scales[axis].ticks.color = textColor;
                    }
                }
                chart.update();
            }
        });
    </script>
</body>
</html>
