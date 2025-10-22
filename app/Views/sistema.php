<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Incidencias</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #4a6491);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .notification-icon {
            position: relative;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        .notification-dropdown {
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .notification-item {
            border-left: 4px solid #e74c3c;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #f8f9fa;
            border-radius: 0 5px 5px 0;
        }
        
        .notification-item.read {
            border-left-color: #6c757d;
            opacity: 0.7;
        }
        
        .map-container {
            height: calc(100vh - 80px);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .alert-panel {
            height: calc(100vh - 80px);
            overflow-y: auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .alert-item {
            border-left: 4px solid #e74c3c;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
            border-radius: 0 5px 5px 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .alert-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .alert-item.resolved {
            border-left-color: #28a745;
        }
        
        .alert-item.in-progress {
            border-left-color: #ffc107;
        }
        
        .alert-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        
        .stats-card {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            color: white;
            text-align: center;
        }
        
        .stats-card.total {
            background: linear-gradient(135deg, #3498db, #2c3e50);
        }
        
        .stats-card.pending {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .stats-card.in-progress {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }
        
        .stats-card.resolved {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        
        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .custom-popup .leaflet-popup-content-wrapper {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .custom-popup .leaflet-popup-content {
            margin: 15px;
            width: 300px !important;
        }
        
        .incident-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .incident-details p {
            margin-bottom: 5px;
        }
        
        .incident-type {
            font-weight: bold;
            color: #e74c3c;
        }
        
        .refresh-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
            background-color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .refresh-btn:hover {
            transform: rotate(30deg);
            background-color: #f8f9fa;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Panel de Control - Incidencias</h1>
                </div>
                <div class="col-md-6 text-end">
                    <div class="dropdown d-inline-block me-3">
                        <div class="notification-icon text-white" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge" id="notificationCount">0</span>
                        </div>
                        <ul class="dropdown-menu notification-dropdown" aria-labelledby="notificationDropdown">
                            <li class="dropdown-header">Notificaciones Recientes</li>
                            <div id="notificationList">
                                <!-- Las notificaciones se cargarán aquí dinámicamente -->
                            </div>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center" href="#" id="markAllRead">Marcar todas como leídas</a></li>
                        </ul>
                    </div>
                    <span id="lastUpdate" class="text-white-50 me-3">Última actualización: --:--:--</span>
                    <button class="btn btn-outline-light btn-sm" id="refreshData">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Stats Cards -->
            <div class="col-12 mb-4">
                <div class="row">
                    <div class="col-md-3">
                        <div class="stats-card total">
                            <p class="stats-number" id="totalIncidents">0</p>
                            <p class="stats-label">Total Incidencias</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card pending">
                            <p class="stats-number" id="pendingIncidents">0</p>
                            <p class="stats-label">Pendientes</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card in-progress">
                            <p class="stats-number" id="inProgressIncidents">0</p>
                            <p class="stats-label">En Progreso</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card resolved">
                            <p class="stats-number" id="resolvedIncidents">0</p>
                            <p class="stats-label">Resueltas</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map and Alerts -->
            <div class="col-lg-8 mb-4">
                <div class="map-container position-relative" id="map">
                    <!-- El mapa se cargará aquí -->
                </div>
                <div class="refresh-btn" id="refreshMap">
                    <i class="fas fa-sync-alt"></i>
                </div>
            </div>
            
            <!-- Alert Panel -->
            <div class="col-lg-4">
                <div class="alert-panel p-3">
                    <h4 class="mb-3"><i class="fas fa-list me-2"></i>Alertas Recientes</h4>
                    <div id="alertList">
                        <!-- Las alertas se cargarán aquí dinámicamente -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery (para simplificar AJAX) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Variables globales
        let map;
        let markers = [];
        let incidentsData = [];
        let updateInterval;
        let lastUpdateTime;
        
        // Inicialización cuando el DOM esté listo
        $(document).ready(function() {
            initializeMap();
            loadIncidentsData();
            
            // Configurar actualización automática cada 30 segundos
            updateInterval = setInterval(loadIncidentsData, 30000);
            
            // Configurar eventos
            $('#refreshData, #refreshMap').click(function() {
                loadIncidentsData();
            });
            
            $('#markAllRead').click(function(e) {
                e.preventDefault();
                markAllNotificationsAsRead();
            });
        });
        
        // Inicializar el mapa de Leaflet
        function initializeMap() {
            // Crear el mapa centrado en una ubicación por defecto
            map = L.map('map').setView([19.4326, -99.1332], 12); // Ciudad de México por defecto
            
            // Añadir capa de tiles de OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
        }
        
        // Cargar datos de incidencias desde el servidor
        function loadIncidentsData() {
            // Mostrar indicador de carga
            $('#refreshData').html('<span class="loading me-2"></span> Actualizando...');
            
            $.ajax({
                url: '<?= base_url("public/getReportes") ?>', // Ruta ajustada según tu controlador
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    // Ocultar indicador de carga
                    $('#refreshData').html('<i class="fas fa-sync-alt"></i> Actualizar');
                    
                    // Verificar si la respuesta tiene la estructura esperada
                    if (response && response.datos) {
                        // Actualizar la hora de última actualización
                        lastUpdateTime = new Date();
                        $('#lastUpdate').text('Última actualización: ' + lastUpdateTime.toLocaleTimeString());
                        
                        // Procesar los datos recibidos
                        processIncidentsData(response.datos); // Usamos response.datos en lugar de response
                        
                        // Mostrar notificación si hay nuevas incidencias
                        showNewIncidentsNotification(response.datos);
                    } else {
                        console.error('Estructura de respuesta inesperada:', response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Formato de datos incorrecto recibido del servidor',
                            timer: 3000
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar datos:', error);
                    $('#refreshData').html('<i class="fas fa-sync-alt"></i> Actualizar');
                    
                    // Mostrar mensaje de error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los datos de incidencias',
                        timer: 3000
                    });
                }
            });
        }
        
        // Procesar los datos de incidencias
        function processIncidentsData(data) {
            // Guardar datos para comparaciones
            const previousData = incidentsData;
            incidentsData = data;
            
            // Actualizar estadísticas
            updateStatistics(data);
            
            // Actualizar mapa
            updateMap(data);
            
            // Actualizar panel de alertas
            updateAlertPanel(data);
            
            // Actualizar notificaciones
            updateNotifications(data, previousData);
        }
        
        // Actualizar estadísticas
        function updateStatistics(data) {
            // Asegurarnos de que data es un array
            if (!Array.isArray(data)) {
                console.error('Error: data no es un array', data);
                return;
            }
            
            const total = data.length;
            const pending = data.filter(item => item.estado === 'pendiente').length;
            const inProgress = data.filter(item => item.estado === 'en_progreso').length;
            const resolved = data.filter(item => item.estado === 'resuelto').length;
            
            $('#totalIncidents').text(total);
            $('#pendingIncidents').text(pending);
            $('#inProgressIncidents').text(inProgress);
            $('#resolvedIncidents').text(resolved);
        }
        
        // Actualizar el mapa con las incidencias
        function updateMap(data) {
            // Limpiar marcadores anteriores
            markers.forEach(marker => map.removeLayer(marker));
            markers = [];
            
            // Añadir nuevos marcadores
            data.forEach(incident => {
                // Solo añadir marcadores si tienen coordenadas válidas
                if (incident.latitud && incident.longitud && 
                    !isNaN(parseFloat(incident.latitud)) && !isNaN(parseFloat(incident.longitud))) {
                    
                    const marker = L.marker([parseFloat(incident.latitud), parseFloat(incident.longitud)])
                        .addTo(map)
                        .bindPopup(createPopupContent(incident), {
                            className: 'custom-popup'
                        });
                    
                    markers.push(marker);
                }
            });
            
            // Ajustar el mapa para mostrar todos los marcadores si hay alguno
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }
        
        // Crear contenido para el popup del marcador
        function createPopupContent(incident) {
            let imageHtml = '';
            
            if (incident.url_imagen) {
                imageHtml = `<img src="<?= base_url("img/featured/")?>${incident.url_imagen}" alt="Imagen de incidencia" class="incident-image">`;
            }
            
            return `
                <div class="incident-details">
                    ${imageHtml}
                    <h5 class="incident-type">${incident.tipo_reporte || 'Sin tipo'}</h5>
                    <p><strong>Estado:</strong> ${getStatusBadge(incident.estado)}</p>
                    <p><strong>Fecha:</strong> ${incident.fecha || 'N/A'} ${incident.hora || ''}</p>
                    <p><strong>Reportado por:</strong> ${incident.nombre || 'Anónimo'}</p>
                    <p><strong>Teléfono:</strong> ${incident.telefono || 'N/A'}</p>
                    <p><strong>Correo:</strong> ${incident.correo || 'N/A'}</p>
                    <p><strong>Descripción:</strong> ${incident.descripcion || 'Sin descripción'}</p>
                </div>
            `;
        }
        
        // Obtener badge de estado
        function getStatusBadge(status) {
            const statusClasses = {
                'pendiente': 'badge bg-danger',
                'en_progreso': 'badge bg-warning',
                'resuelto': 'badge bg-success'
            };
            
            const statusText = {
                'pendiente': 'Pendiente',
                'en_progreso': 'En Progreso',
                'resuelto': 'Resuelto'
            };
            
            const actualStatus = status || 'pendiente';
            
            return `<span class="${statusClasses[actualStatus] || 'badge bg-secondary'}">${statusText[actualStatus] || actualStatus}</span>`;
        }
        
        // Actualizar panel de alertas
        function updateAlertPanel(data) {
            const alertList = $('#alertList');
            alertList.empty();
            
            // Verificar que data es un array
            if (!Array.isArray(data)) {
                alertList.html('<p class="text-muted text-center">Error al cargar alertas</p>');
                return;
            }
            
            // Ordenar por fecha/hora (más recientes primero)
            const sortedData = [...data].sort((a, b) => {
                const dateA = new Date((a.fecha || '') + ' ' + (a.hora || ''));
                const dateB = new Date((b.fecha || '') + ' ' + (b.hora || ''));
                return dateB - dateA;
            });
            
            // Mostrar solo las 10 más recientes
            const recentData = sortedData.slice(0, 10);
            
            if (recentData.length === 0) {
                alertList.html('<p class="text-muted text-center">No hay alertas recientes</p>');
                return;
            }
            
            recentData.forEach(incident => {
                const alertItem = createAlertItem(incident);
                alertList.append(alertItem);
            });
        }
        
        // Crear elemento de alerta
        function createAlertItem(incident) {
            let imageHtml = '';
            if (incident.url_imagen) {
                imageHtml = `<img src="<?= base_url("img/featured/")?>${incident.url_imagen}" alt="Imagen de incidencia" class="alert-image">`;
            }
            
            const statusClass = {
                'pendiente': '',
                'en_progreso': 'in-progress',
                'resuelto': 'resolved'
            }[incident.estado] || '';
            
            return `
                <div class="alert-item ${statusClass}" data-id="${incident.id}">
                    <span class="badge ${getStatusClass(incident.estado)} status-badge">${getStatusText(incident.estado)}</span>
                    ${imageHtml}
                    <h6>${incident.tipo_reporte || 'Sin tipo'}</h6>
                    <p class="mb-1"><small>${incident.fecha || 'N/A'} ${incident.hora || ''}</small></p>
                    <p class="mb-1"><strong>Reportado por:</strong> ${incident.nombre || 'Anónimo'}</p>
                    <p class="mb-0 text-truncate">${incident.descripcion || 'Sin descripción'}</p>
                </div>
            `;
        }
        
        // Obtener clase CSS para el estado
        function getStatusClass(status) {
            const statusClasses = {
                'pendiente': 'bg-danger',
                'en_progreso': 'bg-warning',
                'resuelto': 'bg-success'
            };
            
            return statusClasses[status] || 'bg-secondary';
        }
        
        // Obtener texto para el estado
        function getStatusText(status) {
            const statusText = {
                'pendiente': 'Pendiente',
                'en_progreso': 'En Progreso',
                'resuelto': 'Resuelto'
            };
            
            return statusText[status] || status || 'Desconocido';
        }
        
        // Actualizar notificaciones
        function updateNotifications(currentData, previousData) {
            // En una implementación real, aquí compararías con datos anteriores
            // para determinar qué es nuevo. Por simplicidad, asumimos que todas las
            // incidencias pendientes son notificaciones nuevas
            
            const newIncidents = currentData.filter(incident => 
                incident.estado === 'pendiente'
            );
            
            // Actualizar contador de notificaciones
            $('#notificationCount').text(newIncidents.length);
            
            // Actualizar lista de notificaciones
            const notificationList = $('#notificationList');
            notificationList.empty();
            
            if (newIncidents.length === 0) {
                notificationList.html('<li class="dropdown-item text-muted text-center">No hay notificaciones nuevas</li>');
                return;
            }
            
            // Mostrar solo las 5 notificaciones más recientes
            const recentNotifications = newIncidents.slice(0, 5);
            
            recentNotifications.forEach(incident => {
                const notificationItem = createNotificationItem(incident);
                notificationList.append(notificationItem);
            });
        }
        
        // Crear elemento de notificación
        function createNotificationItem(incident) {
            return `
                <li class="notification-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="me-3">
                            <h6 class="mb-1">${incident.tipo_reporte || 'Sin tipo'}</h6>
                            <p class="mb-1 small">${incident.descripcion || 'Sin descripción'}</p>
                            <p class="mb-0 text-muted"><small>${incident.fecha || 'N/A'} ${incident.hora || ''}</small></p>
                        </div>
                        <button class="btn btn-sm btn-outline-secondary mark-as-read" data-id="${incident.id}">
                            <i class="fas fa-check"></i>
                        </button>
                    </div>
                </li>
            `;
        }
        
        // Marcar todas las notificaciones como leídas
        function markAllNotificationsAsRead() {
            $('#notificationCount').text('0');
            $('.notification-item').addClass('read');
            
            // En una implementación real, enviarías una petición al servidor
            // para marcar las notificaciones como leídas
        }
        
        // Mostrar notificación de nuevas incidencias
        function showNewIncidentsNotification(data) {
            // En una implementación real, compararías con datos anteriores
            // para determinar exactamente qué es nuevo
            
            const newIncidents = data.filter(incident => 
                incident.estado === 'pendiente'
            );
            
            if (newIncidents.length > 0) {
                // Mostrar notificación con SweetAlert
                Swal.fire({
                    icon: 'warning',
                    title: `${newIncidents.length} nueva(s) incidencia(s)`,
                    text: 'Hay nuevas alertas que requieren atención',
                    timer: 5000,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false
                });
            }
        }
    </script>
</body>
</html>