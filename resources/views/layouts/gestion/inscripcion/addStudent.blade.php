<div class="block-content" id="add-student"  hidden="">
    <div class="row items-push hidden-print"> 
        <div class="form-group col-sm-12 col-md-6 col-lg-2">
            <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Estudiantes</i></button>    
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-lg-12 col-md-12">
            <div class="block  block-bordered" >
                <div class="block-header">
                    <h2 class="block-title text-center">Registro e inscripción de estudiante</h2>
                </div>
                <div class="block-content">
                    <div class="js-wizard-simple block">
                        <!-- Step Tabs -->
                        <ul class="nav nav-tabs nav-tabs-alt nav-justified">
                            <li class="active">
                                <a href="#step-parent" data-toggle="tab">1. Encargado</a>
                            </li>
                            <li>
                                <a href="#step-student" data-toggle="tab">2. Estudiante</a>
                            </li>
                            <li>
                                <a href="#step-inscription" data-toggle="tab">3. Inscripción</a>
                            </li>
                        </ul>
                        <!-- END Step Tabs -->
                        <!-- Steps Content -->
                        <div class="block-content tab-content">
                            <!-- Step 1 -->
                            <div class="tab-pane fade fade-up in push-30-t push-50 active" id="step-parent">
                                @include('layouts.gestion.inscripcion.stepParent')
                                @include('layouts.gestion.inscripcion.frmParent')
                            </div>
                            <!-- END Step 1 -->

                            <!-- Step 2 -->
                            <div class="tab-pane fade fade-up push-30-t push-50" id="step-student">
                                @include('layouts.gestion.inscripcion.frmStudent')
                            </div>
                            <!-- END Step 2 -->

                            <!-- Step 3 -->
                            <div class="tab-pane fade fade-up push-30-t push-50" id="step-inscription">
                                    @include('layouts.gestion.inscripcion.frmInscripcion')
                            </div>
                            <!-- END Step 3 -->
                        </div>
                        <!-- END Steps Content -->

                        <!-- Steps Navigation -->
                        <div class="block-content block-content-mini block-content-full border-t">
                            <div class="row">
                                <div class="col-xs-6">
                                    <button class="wizard-prev btn btn-warning" type="button"><i class="fa fa-arrow-circle-o-left"></i> Anterior</button>
                                </div>
                                <div class="col-xs-6 text-right">
                                    <button class="wizard-next btn btn-success" type="button">Siguiente <i class="fa fa-arrow-circle-o-right"></i></button>
                                    <button class="wizard-finish btn btn-primary" type="button" id="btn-save-inscription"><i class="fa fa-check-circle-o"></i> Inscribir</button>
                                </div>
                            </div>
                        </div>
                        <!-- END Steps Navigation -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('app/js/gestion/newStudent.js') }}"></script>
<script type="text/javascript">
    var BaseFormWizard = function() {    
        // Init simple wizard, for more examples you can check out http://vadimg.com/twitter-bootstrap-wizard-example/
    var initWizardSimple = function(){
        jQuery('.js-wizard-simple').bootstrapWizard({
            'tabClass': '',
            'firstSelector': '.wizard-first',
            'previousSelector': '.wizard-prev',
            'nextSelector': '.wizard-next',
            'lastSelector': '.wizard-last',
            'onTabShow': function($tab, $navigation, $index) {
		var $total      = $navigation.find('li').length;
		var $current    = $index + 1;
		var $percent    = ($current/$total) * 100;

                // Get vital wizard elements
                var $wizard     = $navigation.parents('.block');
                var $progress   = $wizard.find('.wizard-progress > .progress-bar');
                var $btnPrev    = $wizard.find('.wizard-prev');
                var $btnNext    = $wizard.find('.wizard-next');
                var $btnFinish  = $wizard.find('.wizard-finish');

                // Update progress bar if there is one
		if ($progress) {
                    $progress.css({ width: $percent + '%' });
                }

		// If it's the last tab then hide the last button and show the finish instead
		if($current >= $total) {
                    $btnNext.hide();
                    $btnFinish.show();
		} else {
                    $btnNext.show();
                    $btnFinish.hide();
		}
            }
        });
    };
    
        return {
            init: function () {    
                // Init simple wizard
                initWizardSimple();
            }
        };
    }();
    
    // Initialize when page loads
    jQuery(function(){ BaseFormWizard.init(); });
</script>