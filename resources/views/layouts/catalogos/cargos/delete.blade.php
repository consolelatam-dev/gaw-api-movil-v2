<!-- Fade In Modal -->
<div class="modal fade" id="modal-delete-cargo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-danger">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Eliminar Pago</h3>
                </div>
                <div class="block-content">
                    <form id="form-delete-cargo" name="form-delete-cargo" method="DELETE" action="{{url('crud/cargos')}}">
                        {{ csrf_field() }}
                    </form>
                    <h1><p class="text-danger text-center">¿Desea eliminar el registro?</p></h1>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-eliminar" data-loading-text="Elimindo pago..." class="btn btn-sm btn-danger" type="submit" aria-hidden="true" form="form-delete-cargo" ><i class="fa fa-check"></i> Eliminar</button>
            </div>
        </div>
    </div>
</div>
<!-- END Fade In Modal -->