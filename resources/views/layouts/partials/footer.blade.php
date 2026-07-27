<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Segiagua</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1; /* ocupa todo el espacio disponible */
    }
    footer {
      width: 100%;
    }
    .footer-links a {
      margin-left: 15px;
      font-weight: 400;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <main class="container my-4">
    {{-- Contenido --}}
  </main>

  <footer class="text-center text-lg-start" style="background-color:#dce7e6; color:#121312;">
    <div class="container p-2">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top border-3" style="border-color:#61b69e;">
        
        <!-- Copyright -->
        <div class="mb-2 mb-md-0">
          © 2025 
          <a href="https://segiagua.cdmx.gob.mx/" style="color:#3ba78c; font-weight:bold; text-decoration:none;">
            Secretaría de Gestión Integral del Agua
          </a>
        </div>
        
        <!-- Links -->
        <div class="footer-links">
          <a href="#" style="color:#0d0e0d;">Privacidad</a>
          <a href="#" style="color:#191a19;">Términos</a>
          <a href="#" style="color:#050505;">Soporte</a>
        </div>
        
      </div>
    </div>
  </footer>

</body>
</html>
