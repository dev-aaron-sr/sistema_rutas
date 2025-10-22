<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Reporte Rápido</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Roboto', 'Segoe UI', sans-serif;
      font-size: 14px;
      background-color: #f5f5f5;
      color: #121212;
      line-height: 1.4;
      padding: 0;
      touch-action: manipulation;
    }

    .container {
      max-width: 100%;
      padding: 16px;
    }

    .card {
      background: #ffffff;
      border-radius: 8px;
      padding: 20px 16px;
      margin-top: 12px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    }

    .header {
      text-align: center;
      padding-bottom: 16px;
      margin-bottom: 16px;
      border-bottom: 1px solid #e0e0e0;
      color: #1976d2;
      font-size: 18px;
      font-weight: 500;
    }

    .form-group {
      margin-bottom: 16px;
    }

    label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 6px;
      color: #333;
    }

    input, select, textarea {
      width: 100%;
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      background: #fff;
      outline: none;
      transition: border-color 0.2s;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #1976d2;
    }

    textarea {
      min-height: 80px;
      resize: vertical;
    }

    /* Inputs de archivo ocultos */
    input[type="file"] {
      display: none;
    }

    /* Botones personalizados */
    .btn-file {
      display: inline-flex;
      align-items: center;
      padding: 10px 12px;
      font-size: 14px;
      background: #e3f2fd;
      color: #1976d2;
      border: 1px solid #bbdefb;
      border-radius: 4px;
      cursor: pointer;
      margin-right: 8px;
      transition: background 0.2s;
    }

    .btn-file:hover {
      background: #bbdefb;
    }

    .btn-file:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-file .material-icons {
      font-size: 18px;
      margin-right: 6px;
    }

    .image-preview {
      margin-top: 12px;
      text-align: center;
    }

    .image-preview img {
      max-width: 100%;
      max-height: 200px;
      border-radius: 4px;
      border: 1px solid #ddd;
    }

    .btn-remove {
      margin-top: 8px;
      font-size: 13px;
      color: #c62828;
      background: none;
      border: none;
      cursor: pointer;
    }

    .status {
      display: flex;
      align-items: center;
      font-size: 12px;
      color: #666;
      margin-top: 4px;
    }

    .status .material-icons {
      font-size: 16px;
      margin-right: 4px;
    }

    .status.success { color: #2e7d32; }
    .status.warning { color: #f57c00; }
    .status.error { color: #c62828; }

    button.submit {
      width: 100%;
      padding: 12px;
      font-size: 15px;
      font-weight: 500;
      color: white;
      background-color: #1976d2;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button.submit:disabled {
      background-color: #90caf9;
      cursor: not-allowed;
    }

    .alert {
      padding: 12px;
      margin-top: 16px;
      border-radius: 4px;
      font-size: 13px;
    }

    .alert-success {
      background-color: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    .alert-error {
      background-color: #ffebee;
      color: #c62828;
      border: 1px solid #ffcdd2;
    }

    select {
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      background-image: url("image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3e%3cpath fill='%23757575' d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 10px center;
      background-size: 16px;
      padding-right: 36px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="header">Nuevo Reporte</div>

      <form id="reporteForm" enctype="multipart/form-data">
        <div class="form-group">
          <label for="tipo_reporte">Tipo de Reporte</label>
          <input type="text" id="tipo_reporte" name="tipo_reporte" placeholder="Ej: Basura, Baches, etc." required autocomplete="off" />
        </div>

        <div class="form-group">
          <label for="estado">Estado</label>
          <select id="estado" name="estado" required>
            <option value="">Selecciona...</option>
            <option value="pendiente">Pendiente</option>
            <option value="en_proceso">En Proceso</option>
            <option value="resuelto">Resuelto</option>
          </select>
        </div>

        <input type="hidden" id="fecha" name="fecha" />
        <input type="hidden" id="hora" name="hora" />

        <!-- Imagen: controles personalizados -->
        <div class="form-group">
          <label>Foto del problema (opcional)</label>
          <div id="image-controls">
            <button type="button" class="btn-file" id="btn-camera">
              <span class="material-icons">photo_camera</span> Tomar foto
            </button>
            <button type="button" class="btn-file" id="btn-gallery">
              <span class="material-icons">photo_library</span> Elegir de galería
            </button>
          </div>
          <div id="image-preview-container" class="image-preview" style="display:none;">
            <img id="image-preview" src="" alt="Vista previa" />
            <br>
            <button type="button" class="btn-remove" id="btn-remove">Eliminar foto</button>
          </div>
          <input type="file" id="file-camera" accept="image/*" capture="environment" />
          <input type="file" id="file-gallery" accept="image/*" />
          <input type="hidden" id="imagen" name="imagen" />
        </div>

        <div class="form-group">
          <label for="descripcion">Descripción</label>
          <textarea id="descripcion" name="descripcion" placeholder="Describe el problema con detalles..." required></textarea>
        </div>

        <input type="hidden" id="longitud" name="longitud" />
        <input type="hidden" id="latitud" name="latitud" />

        <div class="form-group">
          <div id="ubicacion-status" class="status">
            <span class="material-icons">gps_not_fixed</span>
            Obteniendo ubicación...
          </div>
        </div>

        <div class="form-group">
          <label for="telefono">Teléfono de contacto</label>
          <input type="tel" id="telefono" name="telefono" placeholder="Ej: 5512345678" required autocomplete="tel" />
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico</label>
          <input type="email" id="correo" name="correo" placeholder="tu@email.com" required autocomplete="email" />
        </div>

        <div class="form-group">
          <label for="nombre">Tu ID de usuario</label>
          <input type="number" id="nombre" name="nombre" placeholder="12345" required />
        </div>

        <button type="submit" class="submit" id="submitBtn">Enviar Reporte</button>
      </form>

      <div id="mensaje"></div>
    </div>
  </div>

  <script>
    // Fecha y hora
    const now = new Date();
    document.getElementById('fecha').value = now.toISOString().split('T')[0];
    document.getElementById('hora').value = now.toTimeString().slice(0, 5);

    // Geolocalización
    const statusEl = document.getElementById('ubicacion-status');
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const lat = pos.coords.latitude.toFixed(6);
          const lng = pos.coords.longitude.toFixed(6);
          document.getElementById('latitud').value = lat;
          document.getElementById('longitud').value = lng;
          statusEl.innerHTML = `<span class="material-icons">location_on</span>Lat: ${lat}, Lng: ${lng}`;
          statusEl.className = 'status success';
        },
        (err) => {
          console.warn('GPS error:', err);
          statusEl.innerHTML = '<span class="material-icons">warning</span>Ubicación no disponible. El reporte se enviará sin coordenadas.';
          statusEl.className = 'status warning';
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
      );
    } else {
      statusEl.innerHTML = '<span class="material-icons">error</span>Tu dispositivo no soporta geolocalización.';
      statusEl.className = 'status error';
    }

    // === Manejo de imagen ===
    const fileCamera = document.getElementById('file-camera');
    const fileGallery = document.getElementById('file-gallery');
    const btnCamera = document.getElementById('btn-camera');
    const btnGallery = document.getElementById('btn-gallery');
    const btnRemove = document.getElementById('btn-remove');
    const imagePreview = document.getElementById('image-preview');
    const previewContainer = document.getElementById('image-preview-container');
    const hiddenInput = document.getElementById('imagen');

    function handleFileSelect(file) {
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (e) => {
        imagePreview.src = e.target.result;
        previewContainer.style.display = 'block';
        hiddenInput.files = new FileList([file]); // No se puede asignar directamente, usamos truco en envío
        // Guardamos el archivo en un atributo para usarlo después
        hiddenInput._selectedFile = file;
        // Deshabilitar botones
        btnCamera.disabled = true;
        btnGallery.disabled = true;
      };
      reader.readAsDataURL(file);
    }

    // Simulamos FileList (no se puede asignar directamente a input.files)
    Object.defineProperty(File.prototype, 'name', { writable: true });

    btnCamera.addEventListener('click', () => fileCamera.click());
    btnGallery.addEventListener('click', () => fileGallery.click());
    btnRemove.addEventListener('click', () => {
      previewContainer.style.display = 'none';
      fileCamera.value = '';
      fileGallery.value = '';
      hiddenInput._selectedFile = null;
      btnCamera.disabled = false;
      btnGallery.disabled = false;
    });

    fileCamera.addEventListener('change', (e) => {
      if (e.target.files.length) handleFileSelect(e.target.files[0]);
    });

    fileGallery.addEventListener('change', (e) => {
      if (e.target.files.length) handleFileSelect(e.target.files[0]);
    });

    // === Envío del formulario ===
    document.getElementById('reporteForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = document.getElementById('submitBtn');
      const msg = document.getElementById('mensaje');

      btn.disabled = true;
      btn.textContent = 'Enviando...';
      msg.innerHTML = '';

      const formData = new FormData(this);

      // Añadir la imagen seleccionada si existe
      if (hiddenInput._selectedFile) {
        formData.set('imagen', hiddenInput._selectedFile);
      } else {
        formData.delete('imagen');
      }

      fetch('<?= base_url("reportes/upload") ?>', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          msg.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
          this.reset();
          // Restablecer controles de imagen
          previewContainer.style.display = 'none';
          btnCamera.disabled = false;
          btnGallery.disabled = false;
          hiddenInput._selectedFile = null;
          // Restablecer fecha/hora
          document.getElementById('fecha').value = now.toISOString().split('T')[0];
          document.getElementById('hora').value = now.toTimeString().slice(0, 5);
        } else {
          msg.innerHTML = `<div class="alert alert-error">${data.message || 'Error al enviar'}</div>`;
        }
      })
      .catch(() => {
        msg.innerHTML = `<div class="alert alert-error">No se pudo conectar al servidor.</div>`;
      })
      .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Enviar Reporte';
      });
    });
  </script>
</body>
</html>