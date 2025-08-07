<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proximity Alert Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        :root {
            /* Light mode colors */
            --bg-gradient-start: #f5f5f5;
            --bg-gradient-end: #e8eaf6;
            --container-bg: rgba(255, 255, 255, 0.98);
            --container-border: #dadce0;
            --text-primary: #3c4043;
            --text-muted: #5f6368;
            --input-bg: #ffffff;
            --input-border: #dadce0;
            --card-bg: #ffffff;
            --card-shadow: rgba(0, 0, 0, 0.1);
            --alert-bg: #f8f9fa;
            --modal-bg: #ffffff;
            --success-bg: #e8f5e8;
            --success-text: #137333;
            --success-border: #ceead6;
            --warning-bg: #fef7e0;
            --warning-text: #b06000;
            --warning-border: #fdd663;
            --error-bg: #fce8e6;
            --error-text: #d93025;
            --error-border: #f28b82;
        }
        
        [data-theme="dark"] {
            /* Dark mode colors */
            --bg-gradient-start: #1a1a1a;
            --bg-gradient-end: #2d2d2d;
            --container-bg: rgba(30, 30, 30, 0.98);
            --container-border: #444;
            --text-primary: #e8eaed;
            --text-muted: #9aa0a6;
            --input-bg: #202124;
            --input-border: #5f6368;
            --card-bg: #202124;
            --card-shadow: rgba(0, 0, 0, 0.3);
            --alert-bg: #2d2d2d;
            --modal-bg: #202124;
            --success-bg: #1e3a1e;
            --success-text: #81c995;
            --success-border: #2d5a2d;
            --warning-bg: #3d2f00;
            --warning-text: #fdd663;
            --warning-border: #5d4500;
            --error-bg: #3d1a00;
            --error-text: #f28b82;
            --error-border: #5d2a00;
        }

        body {
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            font-family: 'Roboto', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }
        
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            background: var(--card-bg);
            border: 1px solid var(--container-border);
            border-radius: 25px;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px var(--card-shadow);
            color: var(--text-primary);
        }
        
        .theme-toggle:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px var(--card-shadow);
        }
        
        .dashboard-container {
            background: var(--container-bg);
            border-radius: 8px;
            box-shadow: 0 2px 10px var(--card-shadow);
            margin: 20px auto;
            max-width: 1200px;
            color: var(--text-primary);
            border: 1px solid var(--container-border);
            transition: all 0.3s ease;
        }
        
        .header-section {
            background: linear-gradient(135deg, #4285f4 0%, #1a73e8 100%);
            color: white;
            border-radius: 8px 8px 0 0;
            padding: 30px;
            text-align: center;
        }
        
        .form-section {
            padding: 30px;
            background: var(--container-bg);
        }
        
        .proximity-form {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            margin-bottom: 30px;
            border: 1px solid var(--container-border);
            transition: all 0.3s ease;
        }
        
        .form-control, .form-select {
            border-radius: 4px;
            border: 1px solid var(--input-border);
            padding: 12px 15px;
            transition: all 0.2s ease;
            background-color: var(--input-bg);
            color: var(--text-primary);
            font-size: 14px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #4285f4;
            box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
            background-color: var(--input-bg);
            color: var(--text-primary);
            outline: none;
        }
        
        .form-control::placeholder {
            color: var(--text-muted);
        }
        
        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .btn-primary {
            background: #4285f4;
            border: 1px solid #4285f4;
            border-radius: 4px;
            padding: 12px 24px;
            font-weight: 500;
            transition: all 0.2s ease;
            font-size: 14px;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1a73e8;
            border-color: #1a73e8;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
            transform: none;
        }
        
        .btn-secondary {
            background: var(--card-bg);
            border: 1px solid var(--container-border);
            color: var(--text-primary);
            border-radius: 4px;
            padding: 8px 16px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .btn-secondary:hover {
            background: var(--alert-bg);
            border-color: var(--container-border);
            color: var(--text-primary);
        }
        
        .btn-success {
            background: #34a853;
            border: 1px solid #34a853;
            color: white;
            border-radius: 4px;
            padding: 8px 16px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .btn-success:hover {
            background: #2d7d32;
            border-color: #2d7d32;
        }
        
        .map-container {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px var(--card-shadow);
            border: 1px solid var(--container-border);
        }
        
        .alerts-section {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            border: 1px solid var(--container-border);
            transition: all 0.3s ease;
        }
        
        .alerts-section h5 {
            color: var(--text-primary);
            font-size: 16px;
            font-weight: 500;
        }
        
        .alert-item {
            background: var(--alert-bg);
            border-radius: 4px;
            padding: 12px;
            margin-bottom: 8px;
            border-left: 4px solid #4285f4;
            color: var(--text-primary);
            font-size: 13px;
            transition: all 0.3s ease;
        }
        
        .modal-content {
            border-radius: 8px;
            border: none;
            background-color: var(--modal-bg);
            color: var(--text-primary);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            transition: all 0.3s ease;
        }
        
        .modal-header {
            border-radius: 8px 8px 0 0;
            border-bottom: 1px solid var(--container-border);
            padding: 20px 24px;
            background: #4285f4;
            color: white;
        }
        
        .modal-title {
            font-size: 18px;
            font-weight: 500;
        }
        
        .modal-body {
            padding: 24px;
            background-color: var(--modal-bg);
        }
        
        .modal-footer {
            background-color: var(--modal-bg);
            border-top: 1px solid var(--container-border);
            border-radius: 0 0 8px 8px;
            padding: 16px 24px;
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .modal-footer .btn {
            margin: 0;
            min-width: 120px;
        }
        
        .result-success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .result-success h4 {
            color: var(--success-text);
            margin-bottom: 8px;
        }
        
        .result-warning {
            background: var(--warning-bg);
            color: var(--warning-text);
            border: 1px solid var(--warning-border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .result-warning h4 {
            color: var(--warning-text);
            margin-bottom: 8px;
        }
        
        .result-error {
            background: var(--error-bg);
            color: var(--error-text);
            border: 1px solid var(--error-border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .result-error h4 {
            color: var(--error-text);
            margin-bottom: 8px;
        }
        
        .loading-spinner {
            display: none;
        }
        
        .btn-close {
            filter: none;
            background: none;
            border: none;
            font-size: 20px;
            color: white;
            opacity: 0.8;
        }
        
        .btn-close:hover {
            opacity: 1;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .text-success {
            color: #137333 !important;
        }
        
        .text-warning {
            color: #b06000 !important;
        }
        
        [data-theme="dark"] .text-success {
            color: #81c995 !important;
        }
        
        [data-theme="dark"] .text-warning {
            color: #fdd663 !important;
        }
        
        /* Google Maps style improvements */
        h1, h4, h5 {
            font-weight: 400;
        }
        
        .dashboard-container h1 {
            font-size: 28px;
            font-weight: 400;
        }
        
        .proximity-form h4 {
            font-size: 20px;
            color: var(--text-primary);
            margin-bottom: 20px;
        }
        
        /* Responsive modal footer */
        @media (max-width: 576px) {
            .modal-footer {
                flex-direction: column;
                align-items: center;
            }
            
            .modal-footer .btn {
                width: 100%;
                max-width: 200px;
                margin-bottom: 8px;
            }
            
            .modal-footer .btn:last-child {
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Theme Toggle Button -->
    <div class="theme-toggle" onclick="toggleTheme()">
        <i class="fas fa-moon" id="theme-icon"></i>
        <span id="theme-text">Dark Mode</span>
    </div>
    
    <div class="container-fluid">
        <div class="dashboard-container">
            <!-- Header -->
            <div class="header-section">
                <h1><i class="fas fa-location-dot"></i> Proximity Alert Dashboard</h1>
                <p class="mb-0">Monitor delivery proximity to warehouse locations</p>
            </div>
            
            <!-- Main Content -->
            <div class="form-section">
                <div class="row">
                    <!-- Form Section -->
                    <div class="col-lg-4">
                        <div class="proximity-form">
                            <h4 class="mb-4"><i class="fas fa-search-location"></i> Check Proximity</h4>
                            <form id="proximityForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-map-marker-alt"></i> Delivery Latitude</label>
                                    <input type="number" class="form-control" name="lat" step="any" placeholder="14.5993" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-map-marker-alt"></i> Delivery Longitude</label>
                                    <input type="number" class="form-control" name="lng" step="any" placeholder="120.9840" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label"><i class="fas fa-circle-notch"></i> Alert Radius</label>
                                    <select class="form-select" name="radius">
                                        <option value="100">100 meters</option>
                                        <option value="250" selected>250 meters</option>
                                        <option value="500">500 meters</option>
                                        <option value="1000">1 kilometer</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">
                                    <span class="btn-text"><i class="fas fa-search"></i> Check Proximity</span>
                                    <span class="loading-spinner">
                                        <i class="fas fa-spinner fa-spin"></i> Checking...
                                    </span>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Recent Alerts -->
                        <div class="alerts-section">
                            <h5><i class="fas fa-bell"></i> Recent Alerts</h5>
                            <div id="recentAlerts">
                                @php
                                    $logs = \App\Models\ProximityLog::latest()->limit(5)->get();
                                @endphp
                                @if($logs->count() > 0)
                                    @foreach ($logs as $log)
                                        <div class="alert-item">
                                            <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                            <br>
                                            <strong>{{ number_format($log->distance, 1) }}m</strong> - 
                                            @if($log->within_range)
                                                <span class="text-success"><i class="fas fa-check-circle"></i> Within range</span>
                                            @else
                                                <span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Outside range</span>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="alert-item">
                                        <small class="text-muted">No recent alerts</small>
                                        <br>
                                        Check a proximity to see results here
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Section -->
                    <div class="col-lg-8">
                        <div class="map-container">
                            <div id="map" style="height: 600px;"></div>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Click on the map to set delivery coordinates
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Results Modal -->
    <div class="modal fade" id="resultsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-chart-line"></i> Proximity Check Results</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalResults">
                    <!-- Results will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="checkAgain()">
                        <i class="fas fa-redo"></i> Check Another Location
                    </button>
                    <button type="button" class="btn btn-success" onclick="refreshAlerts()">
                        <i class="fas fa-sync"></i> Refresh Alerts
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // Theme management
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            updateThemeIcon(newTheme);
        }
        
        function updateThemeIcon(theme) {
            const themeIcon = document.getElementById('theme-icon');
            const themeText = document.getElementById('theme-text');
            
            if (theme === 'dark') {
                themeIcon.className = 'fas fa-sun';
                themeText.textContent = 'Light Mode';
            } else {
                themeIcon.className = 'fas fa-moon';
                themeText.textContent = 'Dark Mode';
            }
        }
        
        // Initialize theme on page load
        function initializeTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        }
        
        // Initialize theme when page loads
        document.addEventListener('DOMContentLoaded', initializeTheme);
        
        // Initialize map
        const warehouseLatLng = [14.5995, 120.9842];
        const map = L.map('map').setView(warehouseLatLng, 15);
        
        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add warehouse marker
        const warehouseMarker = L.marker(warehouseLatLng, {
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(map);
        warehouseMarker.bindPopup('<strong><i class="fas fa-warehouse"></i> Warehouse</strong><br>Main Distribution Center').openPopup();
        
        let deliveryMarker = null;
        
        // Map click handler
        map.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);
            
            // Update form inputs
            document.querySelector('input[name="lat"]').value = lat;
            document.querySelector('input[name="lng"]').value = lng;
            
            // Remove existing delivery marker
            if (deliveryMarker) {
                map.removeLayer(deliveryMarker);
            }
            
            // Add new delivery marker
            deliveryMarker = L.marker([lat, lng], {
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map);
            deliveryMarker.bindPopup(`<strong><i class="fas fa-truck"></i> Delivery Location</strong><br>Lat: ${lat}<br>Lng: ${lng}`).openPopup();
        });
        
        // Form submission handler
        document.getElementById('proximityForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btnText = document.querySelector('.btn-text');
            const loadingSpinner = document.querySelector('.loading-spinner');
            
            // Show loading state
            btnText.style.display = 'none';
            loadingSpinner.style.display = 'inline';
            
            // Make AJAX request
            fetch('{{ route("check.proximity") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.text())
            .then(html => {
                // Parse the response to extract result data
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const resultElement = doc.querySelector('p');
                
                if (resultElement) {
                    const resultText = resultElement.textContent;
                    const isWithinRange = resultElement.style.color === 'green';
                    const isError = resultText.includes('Error');
                    
                    showResultsModal(resultText, isWithinRange, isError);
                } else {
                    showResultsModal('Error processing request', false, true);
                }
                
                // Reset button
                btnText.style.display = 'inline';
                loadingSpinner.style.display = 'none';
                
                // Update recent alerts without full page reload
                updateRecentAlerts();
            })
            .catch(error => {
                console.error('Error:', error);
                showResultsModal('Connection error occurred', false, true);
                
                // Reset button
                btnText.style.display = 'inline';
                loadingSpinner.style.display = 'none';
            });
        });
        
        function updateRecentAlerts() {
            // You can implement this to update just the alerts section
            // For now, we'll skip the automatic reload to keep the modal open
            console.log('Recent alerts would be updated here');
        }
        
        function showResultsModal(message, isSuccess, isError = false) {
            const modalResults = document.getElementById('modalResults');
            let resultClass, icon, title;
            
            if (isError) {
                resultClass = 'result-error';
                icon = 'fas fa-times-circle';
                title = 'Error';
            } else if (isSuccess) {
                resultClass = 'result-success';
                icon = 'fas fa-check-circle';
                title = 'Within Range!';
            } else {
                resultClass = 'result-warning';
                icon = 'fas fa-exclamation-triangle';
                title = 'Outside Range';
            }
            
            modalResults.innerHTML = `
                <div class="${resultClass}">
                    <h4><i class="${icon}"></i> ${title}</h4>
                    <p class="mb-0">${message}</p>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('resultsModal'), {
                backdrop: 'static', // Prevent closing by clicking outside
                keyboard: false // Prevent closing with ESC key
            });
            modal.show();
        }
        
        function checkAgain() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('resultsModal'));
            modal.hide();
            
            // Clear the form inputs
            document.querySelector('input[name="lat"]').value = '';
            document.querySelector('input[name="lng"]').value = '';
            document.querySelector('input[name="lat"]').focus();
            
            // Remove delivery marker from map
            if (deliveryMarker) {
                map.removeLayer(deliveryMarker);
                deliveryMarker = null;
            }
        }
        
        function refreshAlerts() {
            // Show loading state
            const refreshBtn = document.querySelector('button[onclick="refreshAlerts()"]');
            const originalText = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
            refreshBtn.disabled = true;
            
            // Refresh the page to update alerts
            setTimeout(() => {
                location.reload();
            }, 500);
        }
    </script>
</body>
</html>
