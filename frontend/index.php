<?php
// frontend/index.php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Recomendaciones - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://cdn.jsdelivr.net/npm/framer-motion@4.1.17/dist/framer-motion.umd.min.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">🚀 Recomendaciones</a>
    <div class="d-flex">
      <button id="btnAgregar" class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#modalProducto">➕ Nuevo</button>
      <div class="dropdown">
        <button class="btn btn-outline-light dropdown-toggle" type="button" id="dropdownCategorias" data-bs-toggle="dropdown" aria-expanded="false">
          Filtrar categoría
        </button>
        <ul class="dropdown-menu dropdown-menu-end" id="listaCategorias"></ul>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <!-- Carrusel -->
  <div id="carouselExample" class="carousel slide mb-4 shadow-sm" data-bs-ride="carousel">
    <div class="carousel-inner" id="carouselInner">
      <!-- fill dinamicamente -->
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Productos -->
  <div id="productosGrid" class="row g-3"></div>
</div>

<!-- Modal agregar/editar -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="formProducto" class="modal-content" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Agregar Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="productoId" name="id" value="" />
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input class="form-control" id="nombre" name="nombre" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <textarea class="form-control" id="descripcion" name="descripcion"></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Categoría</label>
          <select class="form-select" id="categoria_id" name="categoria_id" required></select>
        </div>
        <div class="mb-3">
          <label class="form-label">Imagen (opcional)</label>
          <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
