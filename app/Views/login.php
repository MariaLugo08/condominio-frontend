<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Sistema de Condominio 🏢</title>
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  
  <style>
    /* Asegura la simetría perfecta de la imagen en la pantalla dividida */
    .object-fit-cover {
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-light">

<section class="p-3 p-md-4 p-xl-5 vh-100 d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-xxl-11">
        <div class="card border-light-subtle shadow-sm">
          <div class="row g-0">
            
            <div class="col-12 col-md-6">
              <img class="img-fluid rounded-start w-100 h-100 object-fit-cover" 
                   loading="lazy" 
                   src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&auto=format&fit=crop" 
                   alt="Condominio Residencial">
            </div>
            
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
              <div class="col-12 col-lg-11 col-xl-10">
                <div class="card-body p-3 p-md-4 p-xl-5">
                  
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-4 text-center">
                        <a href="#!">
                          <img src="<?= base_url('images/agora.jpg') ?>" alt="Agora Logo" style="max-width: 200px; width: 100%; height: auto; border-radius: 8px;">
                        </a>
                        <h2 class="h5 text-center fw-bold text-dark mt-3">Sistema de Gestión de Condominios</h2>
                        <p class="text-center text-muted small">Ingresa tus credenciales para acceder</p>
                      </div>
                    </div>
                  </div>

                  <form action="<?= base_url('login/autenticar') ?>" method="POST">
                    <div class="row gy-3 overflow-hidden">
                      
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="email" class="form-control" name="correo" id="correo" placeholder="nombre@correo.com" required>
                          <label for="correo" class="form-label text-secondary">Correo Electrónico</label>
                        </div>
                      </div>
                      
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="clave" id="clave" placeholder="Contraseña" required>
                          <label for="clave" class="form-label text-secondary">Contraseña</label>
                        </div>
                      </div>
                      
                      <div class="col-12">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" value="" name="recuerdame" id="recuerdame">
                          <label class="form-check-label text-secondary small" for="recuerdame">
                            Mantener sesión iniciada
                          </label>
                        </div>
                      </div>
                      
                      <div class="col-12">
                        <div class="d-grid">
                          <button class="btn btn-dark btn-lg fw-bold" type="submit">Ingresar</button>
                        </div>
                      </div>
                    </div>
                  </form>
                  
                  <div class="row">
                    <div class="col-12">
                      <p class="mb-0 mt-5 text-secondary text-center small">
                        ¿Olvidaste tus datos? <a href="#!" class="link-primary text-decoration-none">Contacta al administrador</a>
                      </p>
                    </div>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>