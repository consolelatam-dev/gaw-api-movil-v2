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
                    <div class="js-wizard-validation block">
                        <!-- Step Tabs -->
                        <ul class="nav nav-tabs nav-tabs-alt nav-justified">
                            <li class="active">
                                <a class="inactive" href="#form-estudiante" data-toggle="tab">1. Estudiante</a>
                            </li>
                            <li>
                                <a class="inactive" href="#form-encargado" data-toggle="tab">2. Encargado</a>
                            </li>
                            <li>
                                <a class="inactive" href="#form-inscripcion" data-toggle="tab">3. Inscripción</a>
                            </li>
                        </ul>
                        <!-- END Step Tabs -->
                        <form class="js-form2 form-horizontal" action="base_forms_wizard.html" method="post">
                            {{ csrf_field() }}
                            <!-- Steps Content -->
                            <div class="block-content tab-content">
                                <!-- Step 1 -->
                                <div class="tab-pane fade fade-right in push-30-t push-50 active" id="form-estudiante">
                                    @include('layouts.gestion.inscripcion.frmStudent')
                                </div>
                                <!-- END Step 1 -->

                                <!-- Step 2 -->
                                <div class="tab-pane fade fade-right push-30-t push-50" id="form-encargado">
                                        @include('layouts.gestion.inscripcion.frmParent')
                                </div>
                                <!-- END Step 2 -->

                                <!-- Step 3 -->
                                <div class="tab-pane fade fade-right push-30-t push-50" id="form-inscripcion">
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
                                        <button class="wizard-finish btn btn-primary" type="submit"><i class="fa fa-check-circle-o"></i> Incscribir</button>
                                    </div>
                                </div>
                            </div>
                            <!-- END Steps Navigation -->
                        </form>
                        <!-- END Form -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var BaseFormWizard = function() {    
        // Init wizards with validation, for more examples you can check out http://vadimg.com/twitter-bootstrap-wizard-example/
        var initWizardValidation = function(){
            // Get forms
            var $form2 = jQuery('.js-form2');
    
            // Init form validation on the other wizard form
            var $validator2 = $form2.validate({
                errorClass: 'help-block text-right animated fadeInDown',
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    jQuery(e).parents('.form-group .form-material').append(error);
                },
                highlight: function(e) {
                    jQuery(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                    jQuery(e).closest('.help-block').remove();
                },
                success: function(e) {
                    jQuery(e).closest('.form-group').removeClass('has-error');
                    jQuery(e).closest('.help-block').remove();
                },
                rules: {
                    'validation-firstname': {
                        required: true,
                        minlength: 2
                    },
                    'validation-lastname': {
                        required: true,
                        minlength: 2
                    },
                    'validation-email': {
                        required: true,
                        email: true
                    },
                    'validation-details': {
                        required: true,
                        minlength: 5
                    },
                    'validation-city': {
                        required: true
                    },
                    'validation-skills': {
                        required: true
                    },
                    'validation-terms': {
                        required: true
                    }
                },
                messages: {
                    'validation-firstname': {
                        required: 'Please enter a firstname',
                        minlength: 'Your firtname must consist of at least 2 characters'
                    },
                    'validation-lastname': {
                        required: 'Please enter a lastname',
                        minlength: 'Your lastname must consist of at least 2 characters'
                    },
                    'validation-email': 'Please enter a valid email address',
                    'validation-details': 'Let us know a few thing about yourself',
                    'validation-skills': 'Please select a skill!',
                    'validation-terms': 'You must agree to the service terms!'
                }
            });
    
            // Init wizard with validation
            jQuery('.js-wizard-validation').bootstrapWizard({
                'tabClass': '',
                'previousSelector': '.wizard-prev',
                'nextSelector': '.wizard-next',
                'onTabShow': function($tab, $nav, $index) {
            var $total      = $nav.find('li').length;
            var $current    = $index + 1;
    
                    // Get vital wizard elements
                    var $wizard     = $nav.parents('.block');
                    var $btnNext    = $wizard.find('.wizard-next');
                    var $btnFinish  = $wizard.find('.wizard-finish');
    
            // If it's the last tab then hide the last button and show the finish instead
            if($current >= $total) {
                        $btnNext.hide();
                        $btnFinish.show();
            } else {
                        $btnNext.show();
                        $btnFinish.hide();
            }
                },
                'onNext': function($tab, $navigation, $index) {
                    var $valid = $form2.valid();
    
                    if(!$valid) {
                        $validator2.focusInvalid();
    
                        return false;
                    }
                },
                onTabClick: function($tab, $navigation, $index) {
            return false;
                }
            });
        };
    
        return {
            init: function () {    
                // Init wizards with validation
                initWizardValidation();
            }
        };
    }();
    
    // Initialize when page loads
    jQuery(function(){ BaseFormWizard.init(); });
</script>