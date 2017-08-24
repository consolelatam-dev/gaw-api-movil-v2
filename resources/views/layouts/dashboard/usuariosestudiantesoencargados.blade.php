 <div class="col-sm-12 col-lg-6 col-md-6" >
    <div class="block  block-bordered" >
        <div class="block-header">
            <h2 class="block-title text-center">Información Estudiante</h2>
        </div>
        <div class="block-content" id="contenido-infomracion-alumno">
            <div class="row">
                <div class="col-sm-3 col-md-3 col-lg-3">
                    <img class="img-avatar img-avatar96"  id="informacion-alumno-foto" src="images/boy.png">
                </div>
                <div class="col-sm-9 col-md-9 col-lg-9">
                    <h5><small>Nombre :</small>{{Auth::user()->nombrecompleto}}</h5>
                    <h5><small>Edad : </small>{{Auth::user()->edad}} Años</h5>
                    <h5><small>Encargado : </small> {{Auth::user()->encargado->nombrecompleto}} </h5>
                    <hr>
                    <h5 id="infomracion-alumno-grado"><small>Grado :</small> 5to. Computación</h5>
                    <h5 id="infomracion-alumno-grado"><small>Carnet :</small> 5to. Computación</h5>
                </div>
                <div class="col-sm"></div>
            </div>
        </div>
    </div>
</div> <div class="col-sm-12 col-lg-6 col-md-6" >
    <div class="block  block-bordered" >
        <div class="block-header">
            <h2 class="block-title text-center">Utilice </h2>
        </div>
        <div class="block-content" id="contenido-infomracion-alumno">
            <div class="row">
                
                <div class="col-sm-9 col-md-9 col-lg-9">
                    
                </div>
                <div class="col-sm"></div>
            </div>
        </div>
    </div>
</div>