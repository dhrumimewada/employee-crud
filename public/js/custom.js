window.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && window.jQuery.fn.parsley) {
        window.jQuery('#employee-form').parsley({
            errorClass: 'parsley-error',
            successClass: 'parsley-success',
            errorsWrapper: '<ul class="parsley-errors-list"></ul>',
            errorTemplate: '<li></li>',
            trigger: 'change keyup'
        });
    }
});
