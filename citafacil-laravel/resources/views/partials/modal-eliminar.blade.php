<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formEliminar" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="modalEliminarLabel">Confirmar eliminación</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que quiere eliminar <strong id="modalEliminarNombre">este registro</strong>? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;
        document.getElementById('formEliminar').action = boton.getAttribute('data-action');
        document.getElementById('modalEliminarNombre').textContent = boton.getAttribute('data-nombre') || 'este registro';
    });
</script>
@endpush