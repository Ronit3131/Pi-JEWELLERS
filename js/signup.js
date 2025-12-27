// Country and State Dropdown Logic
const statesByCountry = {
    "India": ["Gujarat", "Maharashtra", "Punjab", "Tamil Nadu"],
    "United States": ["California", "Texas", "New York", "Florida"],
    "Canada": ["Ontario", "Quebec", "Alberta", "British Columbia"],
    "Australia": ["New South Wales", "Queens Land", "South Australia", "Victoria", "Western Australia"],
    "Sri Lanka": ["Kandy", "Colombo", "Galle", "Matara", "Jaffna", "Kilinochchi"],
    "Indonesia": ["Jakarta", "Bandung", "Semarang", "Surabaya"],
    "United Kingdom": ["England", "Scotland", "Wales", "Northern Ireland"]
};

function updateStates() {
    const country = document.getElementById("country").value;
    const stateSelect = document.getElementById("state");

    stateSelect.innerHTML = '<option value="">-- Select State --</option>';

    if (statesByCountry[country]) {
        statesByCountry[country].forEach(function (state) {
            const option = document.createElement("option");
            option.value = state;
            option.text = state;
            stateSelect.appendChild(option);
        });
    }
}

// jQuery Validation (only if jQuery loaded)
if (typeof jQuery !== 'undefined') {
    $(document).ready(function () {
        $("#signupForm").validate({
            rules: {
                FirstName: { required: true, minlength: 2 },
                LastName: { required: true, minlength: 2 },
                email: { required: true, email: true },
                PhoneNumber: { required: true, minlength: 10, maxlength: 15, digits: true },
                country: { required: true },
                state: { required: true },
                password: { required: true, minlength: 6 },
                confirmpassword: { required: true, equalTo: "#password" }
            },
            messages: {
                FirstName: "Please enter your first name (min 2 chars)",
                LastName: "Please enter your last name (min 2 chars)",
                email: "Please enter a valid email",
                PhoneNumber: {
                    required: "Phone number is required",
                    digits: "Only digits allowed",
                    minlength: "At least 10 digits",
                    maxlength: "Max 15 digits"
                },
                country: "Please select your country",
                state: "Please select your state",
                password: "Password must be at least 6 characters",
                confirmpassword: {
                    required: "Please confirm password",
                    equalTo: "Passwords do not match"
                }
            },
            errorElement: 'div', // Use div for block-level errors
            errorPlacement: function (error, element) {
                // Do nothing here — we handle display in invalidHandler
            },
            invalidHandler: function (event, validator) {
                const $errorContainer = $("#globalFormErrors");
                $errorContainer.empty().hide();

                if (validator.errorList.length) {
                    let errorHtml = `
                        <div class="error-header">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#d32f2f" viewBox="0 0 16 16">
                                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.122 1.754.98 1.754h13.713c.858 0 1.437-.976.98-1.754L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                            </svg>
                            <strong>Please correct the errors below:</strong>
                        </div>
                        <ul class="error-list">
                    `;

                    $.each(validator.errorList, function (index, error) {
                        const fieldName = error.element.name
                            .replace(/([A-Z])/g, ' $1')
                            .replace(/^./, str => str.toUpperCase())
                            .trim();
                        errorHtml += `<li><strong>${fieldName}:</strong> ${error.message}</li>`;
                    });

                    errorHtml += `</ul>`;
                    $errorContainer.html(errorHtml).slideDown(300);

                    // Scroll to error container
                    $('html, body').animate({
                        scrollTop: $errorContainer.offset().top - 30
                    }, 600);
                }
            },
            highlight: function (element) {
                $(element).css({
                    'border': '1px solid #e74c3c',
                    'background': '#fdf2f2'
                });
            },
            unhighlight: function (element) {
                $(element).css({
                    'border': '1px solid #cecece',
                    'background': '#fff'
                });
            },
            submitHandler: function (form) {
                // Hide errors if any
                $("#globalFormErrors").slideUp(300);
                alert("✅ Registration Successful! (Frontend Only)");
                return false;
            }
        });
    });
} else {
    // ❌ Fallback: Basic JS validation if jQuery fails
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const errorContainer = document.getElementById('globalFormErrors');
        errorContainer.innerHTML = '';
        errorContainer.style.display = 'none';

        let valid = true;
        const fields = ['FirstName', 'LastName', 'email', 'PhoneNumber', 'country', 'state', 'password', 'confirmpassword'];
        let errors = [];

        fields.forEach(name => {
            const el = document.querySelector(`[name="${name}"]`);
            if (el && !el.value.trim()) {
                valid = false;
                el.style.border = '1px solid #e74c3c';
                errors.push(`${name.replace(/([A-Z])/g, ' $1').trim()}: is required`);
            } else if (el) {
                el.style.border = '1px solid #cecece';
            }
        });

        if (!valid) {
            errorContainer.innerHTML = `
                <div class="error-header">
                    <strong>❗ Please fill all required fields</strong>
                </div>
                <ul class="error-list">
                    ${errors.map(e => `<li>${e}</li>`).join('')}
                </ul>
            `;
            errorContainer.style.display = 'block';
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            alert("✅ Basic validation passed!");
        }
    });
}