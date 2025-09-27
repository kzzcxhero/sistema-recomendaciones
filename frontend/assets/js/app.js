// frontend/assets/js/app.js
const API_BASE = '/api'; // si tu carpeta api está en la raíz, ajustar. Si está en ../api usar '/recomendaciones-php/api'
const carouselInner = document.getElementById('carouselInner');
const productosGrid = document.getElementById('productosGrid');
const listaCategorias = document.getElementById('listaCategorias');
const categoriaSelect = document.getElementById('categoria_id');
const modalProducto = new bootstrap.Modal(document.getElementById('modalProducto'));

let categorias = [];
let productos = [];

async function fetchCategorias() {
  const res = await fetch(`${API_BASE}/categorias.php`);
  categorias = await res.json();
  // dropdown
  listaCategorias.innerHTML = `<li><a class="dropdown-item" href="#" data-cat="">Todas</a></li>`;
  categorias.forEach(c => {
    const li = document.createElement('li');
    li.innerHTML = `<a class="dropdown-item" href="#" data-cat="${c.id}">${c.nombre}</a>`;
    listaCategorias.appendChild(li);
  });
  // select
  categoriaSelect.innerHTML = `<option value="">Selecciona categoría</option>`;
  categorias.forEach(c => {
    const opt = document.createElement('option');
    opt.value = c.id;
    opt.textContent = c.nombre;
    categoriaSelect.appendChild(opt);
  });
  // attach click
  listaCategorias.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      const cat = e.target.getAttribute('data-cat');
      loadProductos(cat || null);
    });
  });
}

async function loadProductos(categoriaId = null) {
  const url = categoriaId ? `${API_BASE}/productos.php?categoria=${categoriaId}` : `${API_BASE}/productos.php`;
  const res = await fetch(url);
  productos = await res.json();
  renderProductos();
  fillCarousel();
}

function renderProductos() {
  productosGrid.innerHTML = '';
  if (!productos.length) {
    productosGrid.innerHTML = `<div class="col-12"><div class="alert alert-secondary">No hay productos</div></div>`;
    return;
  }
  productos.forEach(p => {
    const col = document.createElement('div');
    col.className = 'col-sm-6 col-md-4';
    col.innerHTML = `
      <div class="card h-100 shadow-sm">
        ${p.imagen ? `<img src="/${p.imagen}" class="card-img-top" style="height:180px;object-fit:cover">` : `<div class="bg-light p-5 text-center">Sin imagen</div>`}
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${escapeHtml(p.nombre)}</h5>
          <p class="card-text">${escapeHtml(p.descripcion || '')}</p>
          <p class="text-muted small mb-2">${escapeHtml(p.categoria || '')}</p>
          <div class="mt-auto d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="editarProducto(${p.id})">Editar</button>
            <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${p.id})">Eliminar</button>
          </div>
        </div>
      </div>
    `;
    productosGrid.appendChild(col);
  });
}

function escapeHtml(text) {
  if (!text) return '';
  return text.replace(/[&<>"']/g, (m) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]));
}


function fillCarousel() {
  carouselInner.innerHTML = '';
  if (!productos.length) {
    carouselInner.innerHTML = `<div class="carousel-item active"><div class="d-flex align-items-center justify-content-center" style="height:300px;background:#f8f9fa">No hay imágenes</div></div>`;
    return;
  }
  productos.slice(0,5).forEach((p, i) => {
    const active = i === 0 ? 'active' : '';
    const img = p.imagen ? `<img src="/${p.imagen}" class="d-block w-100" style="height:300px;object-fit:cover">` : `<div class="d-flex align-items-center justify-content-center" style="height:300px;background:#f8f9fa">${escapeHtml(p.nombre)}</div>`;
    const item = document.createElement('div');
    item.className = `carousel-item ${active}`;
    item.innerHTML = `${img}<div class="carousel-caption d-none d-md-block"><h5>${escapeHtml(p.nombre)}</h5><p>${escapeHtml(p.descripcion || '')}</p></div>`;
    carouselInner.appendChild(item);
  });
}

// Crear o actualizar producto
document.getElementById('formProducto').addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('productoId').value;
  const form = document.getElementById('formProducto');
  const formData = new FormData(form);

  const url = `${API_BASE}/productos.php`;
  const options = { method: 'POST', body: formData }; // POST create (or modify backend to accept PUT)
  try {
    const res = await fetch(url, options);
    const data = await res.json();
    if (data.success) {
      modalProducto.hide();
      loadProductos();
    } else {
      alert(data.error || 'Error guardando');
    }
  } catch (err) {
    console.error(err);
    alert('Error de conexión');
  }
});

// editar
window.editarProducto = async function (id) {
  const res = await fetch(`${API_BASE}/productos.php?id=${id}`);
  // our API GET /productos returns all products; to get single product we search
  const all = await (await fetch(`${API_BASE}/productos.php`)).json();
  const p = all.find(x => x.id == id);
  if (!p) return alert('Producto no encontrado');
  document.getElementById('modalTitle').textContent = 'Editar Producto';
  document.getElementById('productoId').value = p.id;
  document.getElementById('nombre').value = p.nombre;
  document.getElementById('descripcion').value = p.descripcion || '';
  document.getElementById('categoria_id').value = p.categoria_id || '';
  modalProducto.show();
};

// eliminar
window.eliminarProducto = async function (id) {
  if (!confirm('¿Eliminar producto?')) return;
  try {
    const res = await fetch(`${API_BASE}/productos.php`, {
      method: 'DELETE',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: `id=${id}`
    });
    const data = await res.json();
    if (data.success) loadProductos();
    else alert('Error: ' + (data.error || ''));
  } catch (err) {
    console.error(err);
    alert('Error de conexión');
  }
};

// Preparar modal para agregar
document.getElementById('btnAgregar').addEventListener('click', () => {
  document.getElementById('modalTitle').textContent = 'Agregar Producto';
  document.getElementById('formProducto').reset();
  document.getElementById('productoId').value = '';
});

// Inicializar
(async function init() {
  await fetchCategorias();
  await loadProductos();
})();

