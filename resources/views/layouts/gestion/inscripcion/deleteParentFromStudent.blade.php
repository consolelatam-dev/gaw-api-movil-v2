<div class="modal fade" id="modal-delete-parent-from-student" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-danger">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Eliminar familiar</h3>
                </div>
                <div class="block-content">
                    <form id="form-delete-parent-from-student" name="form-delete-parent-from-student" method="POST" action="">
                        {{ csrf_field() }}
                    </form>
                    <h1><p class="text-danger text-center">¿Eliminar familiar?</p></h1>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button class="btn btn-sm btn-danger" id="btn-delete-parent-from-student" type="submit"  data-loading-text="Eliminando familiar.." form="form-delete-parent-from-student" ><i class="fa fa-check"></i> Eliminar</button>
            </div>
        </div>
    </div>
</div>