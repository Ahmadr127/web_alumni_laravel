/**
 * Alumni Form Validation and Debugging
 * 
 * This script enhances the form validation for alumni/user forms
 * and provides detailed debugging information when submissions fail.
 */

$(document).ready(function() {
    console.log('Alumni form validation initialized');
    
    // Make certain fields required
    const requiredFields = [
        'name', 'email', 'password', 'handphone', 'alamat', 
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 
        'agama', 'tahun_lulus', 'nim'
    ];
    
    requiredFields.forEach(field => {
        $(`input[name="${field}"], select[name="${field}"], textarea[name="${field}"]`).prop('required', true);
    });
    
    // Form submission handling
    $('#alumniForm').on('submit', function(e) {
        let isValid = true;
        let firstInvalidField = null;
        
        // Validate required fields
        requiredFields.forEach(field => {
            const $field = $(`[name="${field}"]`);
            if ($field.val() === '') {
                isValid = false;
                $field.addClass('border-red-500');
                if (!firstInvalidField) firstInvalidField = $field;
            } else {
                $field.removeClass('border-red-500');
            }
        });
        
        // Validate email format
        const $email = $('input[name="email"]');
        if ($email.val() && !isValidEmail($email.val())) {
            isValid = false;
            $email.addClass('border-red-500');
            if (!firstInvalidField) firstInvalidField = $email;
        }
        
        // Validate phone number
        const $phone = $('input[name="handphone"]');
        if ($phone.val() && ($phone.val().length < 10 || $phone.val().length > 13)) {
            isValid = false;
            $phone.addClass('border-red-500');
            if (!firstInvalidField) firstInvalidField = $phone;
        }
        
        // If not valid, prevent submission and scroll to first invalid field
        if (!isValid) {
            e.preventDefault();
            
            // Display error message
            toastr.error('Harap isi semua field yang diperlukan dengan benar');
            
            // Scroll to first invalid field
            if (firstInvalidField) {
                $('html, body').animate({
                    scrollTop: firstInvalidField.offset().top - 100
                }, 200);
                firstInvalidField.focus();
            }
            
            return false;
        }
        
        // Log form data to console for debugging
        console.log('Form submission started');
        console.log('Form data:');
        
        const formData = new FormData(this);
        for (const [key, value] of formData.entries()) {
            console.log(`${key}: ${value}`);
        }
        
        // Continue with normal form submission
        return true;
    });
    
    // Real-time validation on input blur
    $(`#alumniForm input, #alumniForm select, #alumniForm textarea`).on('blur', function() {
        const $field = $(this);
        const fieldName = $field.attr('name');
        
        // Skip validation for optional fields that are empty
        if (!requiredFields.includes(fieldName) && $field.val() === '') {
            $field.removeClass('border-red-500');
            return;
        }
        
        // Validate email format
        if (fieldName === 'email' && $field.val() !== '') {
            if (!isValidEmail($field.val())) {
                $field.addClass('border-red-500');
                // Add a small error message below the field
                if ($field.next('.error-message').length === 0) {
                    $field.after('<div class="error-message text-red-500 text-xs mt-1">Format email tidak valid</div>');
                }
            } else {
                $field.removeClass('border-red-500');
                $field.next('.error-message').remove();
            }
        }
        
        // Validate phone number
        if (fieldName === 'handphone' && $field.val() !== '') {
            if ($field.val().length < 10 || $field.val().length > 13) {
                $field.addClass('border-red-500');
                if ($field.next('.error-message').length === 0) {
                    $field.after('<div class="error-message text-red-500 text-xs mt-1">Nomor telepon harus antara 10-13 digit</div>');
                }
            } else {
                $field.removeClass('border-red-500');
                $field.next('.error-message').remove();
            }
        }
        
        // Required field validation
        if (requiredFields.includes(fieldName) && $field.val() === '') {
            $field.addClass('border-red-500');
            if ($field.next('.error-message').length === 0) {
                $field.after('<div class="error-message text-red-500 text-xs mt-1">Field ini wajib diisi</div>');
            }
        } else if ($field.val() !== '') {
            $field.removeClass('border-red-500');
            $field.next('.error-message').remove();
        }
    });
    
    // Helper functions
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
}); 