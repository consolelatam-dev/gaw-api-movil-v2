<style type="text/css">
    .dataTable input {
        max-width: 100px;
    }
    #content-parents-searched{
              overflow-y: scroll;
              height: 200px;
    }
    </style>
<div class="block-content" id="container-search-parent">
<div class="row">
    <div class="col-sm-12 col-xs-12 col-md-2 col-lg-2">
        <div class="form-group">
            <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
                <div class="btn-group"> 
                <button class="btn btn-md btn-success btn-add-parent" type="button"><i class="fa fa-plus"> Nuevo</i>
                </button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-xs-12 col-md-10 col-lg-10">
        <div class="block block-bordered">
            <div class="block-header">
                <h2 class="block-title text-center">Parientes</h2>
            </div>
            <div class="block-content">
                <table class="table table-hover " id="table-parents-selected">
                    <thead>
                        <tr>
                            <th class="hidden-xs" style="width: 25%;">Nombres</th>
                            <th class="hidden-xs" style="width: 25%;">CUI</th>
                            <th class="hidden-xs" style="width: 20%;">Parentesco</th>
                            <th class="hidden-xs" style="width: 20%;">Encargado</th>
                            <th style="width: 10%;"></th>
                        </tr>
                    </thead>
                    <tbody> 
                    </tbody>
                    <tfoot hidden="">
                        <tr>
                            <th colspan="4"></th>
                            <th style="width: 100%;"><a class="btn btn btn-warning col-sm-12" id="btn-clean-list-parents-selected"><i class="fa fa-eraser fa-2x"></i></a></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="block-content">
        <div class="form-group">
            <div class="col-md-12">
                <div class="input-group input-group-lg has-success">
                    <input class="form-control" type="text" name="search" placeholder="Buscar encargado por nombres, apellidos, cui o número de télefono" id="search" onclick="select()">
                    <span class="input-group-btn">
                        <button class="btn btn-success" type="button" id="btn-search-parent"><i class="fa fa-search"></i></button>
                    </span>
                </div>
            </div>
        </div>
        <table class="table table-hover table-borderless">
            <thead>
                <tr>
                    <th style="width:40%;">Nombres</th>
                    <th style="width:20%;">Télefonos</th>
                    <th style="width:20%;">CUI</th>
                    <th style="width:10%"></th>
                    <th style="width:10%"></th>
                </tr>
            </thead>
        </table>
        <div id="content-parents-searched">
            <table class="table table-hover table-borderless" id="list-parents-searched"  width="100%">
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>