function actualizarEstado(id, accion) {
    const etiqueta = document.getElementById('badge-' + id);
    if (!etiqueta) return;
    
    if (accion === 'aprobado') {
        etiqueta.textContent = 'Validado';
        etiqueta.style.backgroundColor = 'rgba(25, 135, 84, 0.1)';
        etiqueta.style.color = '#198754';
        etiqueta.className = 'badge rounded-pill px-2.5 py-1 mt-1';
    } else if (accion === 'rechazado') {
        etiqueta.textContent = 'Rechazado';
        etiqueta.style.backgroundColor = 'rgba(220, 53, 69, 0.1)';
        etiqueta.style.color = '#DC3545';
        etiqueta.className = 'badge rounded-pill px-2.5 py-1 mt-1';
    }
}