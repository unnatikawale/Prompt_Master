<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prompter Sign Up</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .signup-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .btn-signup {
            background-color: #0d6efd;
            border: none;
            padding: 10px 0;
            font-weight: 600;
            width: 120px;
        }
        .btn-signup:hover {
            background-color: #0b5ed7;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="signup-container">
            <h2 class="form-title">Create Prompter Account</h2>
            <!-- Progress Bar -->
            <div class="progress mb-4" style="height: 8px;">
                <div id="progressBar" class="progress-bar" role="progressbar" style="width: 33%;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('prompter.register') }}" novalidate>
                @csrf
                <!-- Step 1: Account Details -->
                <div class="step" data-step="1">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required 
                               pattern="^[A-Za-z ]{2,}$" placeholder="e.g., Rahul Sharma" autocomplete="name">
                        <div class="invalid-feedback">Enter a valid name (letters and spaces only).</div>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required 
                               autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mobile_number" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="tel" class="form-control @error('mobile_number') is-invalid @enderror" 
                                   id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" 
                                   pattern="[0-9]{10}" required inputmode="numeric" maxlength="10">
                        </div>
                        <small class="text-muted">Enter 10-digit mobile number</small>
                        @error('mobile_number')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>


                    <div class="d-flex justify-content-end">
                        <button type="button" id="toStep2" class="btn btn-primary btn-signup">Proceed</button>
                    </div>
                </div>

                <!-- Step 2: Prompt Details -->
                <div class="step d-none" data-step="2">
                    <div class="mb-3">
                        <label for="prompt_experience" class="form-label">Prompt Experience <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="prompt_experience" name="prompt_experience" rows="4" required placeholder="Describe your experience creating/managing prompts...">{{ old('prompt_experience') }}</textarea>
                        <div class="invalid-feedback">Please describe your prompt experience.</div>
                    </div>
                    <div class="mb-4">
                        <label for="prompt_content" class="form-label">Prompt Content <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="prompt_content" name="prompt_content" rows="5" required placeholder="Provide a sample or details of prompt content...">{{ old('prompt_content') }}</textarea>
                        <div class="invalid-feedback">Please provide your prompt content.</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-prev>Back</button>
                        <button type="button" id="toStep3" class="btn btn-primary btn-signup">Proceed</button>
                    </div>
                </div>

                <!-- Step 3: Bank Details -->
                <div class="step d-none" data-step="3">
                    <div class="mb-3">
                        <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bank_name" name="bank_name" required pattern="^[A-Za-z ]{2,}$" placeholder="e.g., State Bank of India">
                        <div class="invalid-feedback">Enter a valid bank name (letters and spaces only).</div>
                    </div>
                    <div class="mb-3">
                        <label for="bank_code_ifsc" class="form-label">Bank Code / IFSC <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bank_code_ifsc" name="bank_code_ifsc" required maxlength="11" pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9]{1,11}$" placeholder="e.g., SBIN0001234">
                        <div class="invalid-feedback">Enter a valid IFSC (alphanumeric, max 11, must include letters and digits).</div>
                    </div>
                    <div class="mb-3">
                        <label for="recipient_name" class="form-label">Recipient Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="recipient_name" name="recipient_name" required pattern="^[A-Za-z ]{2,}$" placeholder="e.g., Rahul Sharma">
                        <div class="invalid-feedback">Enter a valid recipient name (letters and spaces only).</div>
                    </div>
                    <div class="mb-3">
                        <label for="account_number" class="form-label">Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="account_number" name="account_number" required inputmode="numeric" pattern="^[0-9]{16}$" maxlength="16" placeholder="16-digit account number">
                        <small class="text-muted">Must be exactly 16 digits.</small>
                        <div class="invalid-feedback">Enter a valid 16-digit account number.</div>
                    </div>
                    <div class="mb-3">
                        <label for="upi_id" class="form-label">UPI ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="upi_id" name="upi_id" required pattern="^[A-Za-z0-9._-]{2,}@[A-Za-z0-9]{2,}$" maxlength="100" placeholder="e.g., 9854856587@ybl or yourname@bank" title="Enter a valid UPI ID like 9854856587@ybl or yourname@bank">
                        <div class="invalid-feedback">Enter a valid UPI ID like 9854856587@ybl or yourname@bank.</div>
                    </div>

                    <div class="mb-3">
                        <label for="paypal_id" class="form-label">PayPal ID <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('paypal_id') is-invalid @enderror"
                            id="paypal_id"
                            name="paypal_id"
                            required
                            maxlength="191"
                            placeholder="Enter your PayPal email or 10-digit mobile number"
                            pattern="(?:[0-9]{10}|[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})"
                            title="Enter a valid PayPal email or a 10-digit mobile number"
                        >
                        <div class="invalid-feedback">Enter a valid PayPal email or a 10-digit mobile number.</div>
                        @error('paypal_id')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary" data-prev>Back</button>
                        <button type="submit" class="btn btn-primary btn-signup">Submit</button>
                    </div>
                </div>
            </form>
            <div class="login-link">
                <p>Already have an account? <a href="{{ route('prompter.login') }}">Login here</a></p>
            </div>

      
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Multi-step form with validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const steps = Array.from(document.querySelectorAll('.step'));
            const progressBar = document.getElementById('progressBar');
            let currentStep = 0; // index in steps

            // Common fields
            const email = document.getElementById('email');
            const mobileNumber = document.getElementById('mobile_number');
            const nameEl = document.getElementById('name');
            const cardNumber = document.getElementById('card_number');
            const expiryMonth = document.getElementById('expiry_month');
            const expiryYear = document.getElementById('expiry_year');
            const cvv = document.getElementById('cvv');
            // Actual bank detail fields present in this form
            const accountNumber = document.getElementById('account_number');
            const ifsc = document.getElementById('bank_code_ifsc');
            const upiId = document.getElementById('upi_id');
            const paypalId = document.getElementById('paypal_id');

            function showStep(index) {
                steps.forEach((s, i) => s.classList.toggle('d-none', i !== index));
                const percent = ((index + 1) / steps.length) * 100;
                progressBar.style.width = `${percent}%`;
                progressBar.setAttribute('aria-valuenow', String(percent));
            }

            // Validate email format
            email.addEventListener('input', function() {
                email.setCustomValidity(email.validity.typeMismatch ? 'Please enter a valid email address' : '');
            });

            // Only digits helper
            function allowOnlyDigits(input) {
                if (!input) return; // Guard against missing elements
                input.addEventListener('input', () => {
                    input.value = input.value.replace(/\D+/g, '');
                });
            }
            // Only attach to fields that actually exist on this page
            allowOnlyDigits(mobileNumber);
            allowOnlyDigits(accountNumber);
            // cardNumber/cvv are not present on this form, so guarded by function
            allowOnlyDigits(cardNumber);
            allowOnlyDigits(cvv);

            // Validate mobile number format
            mobileNumber.addEventListener('input', function() {
                const mobilePattern = /^[0-9]{10}$/;
                mobileNumber.setCustomValidity(mobilePattern.test(mobileNumber.value) ? '' : 'Please enter a valid 10-digit mobile number');
            });



            // Payment validations (only if such fields exist)
            if (cardNumber) {
                cardNumber.addEventListener('input', function() {
                    const ok = /^[0-9]{16}$/.test(cardNumber.value);
                    cardNumber.setCustomValidity(ok ? '' : 'Enter a valid 16-digit card number');
                });
            }
            function populateExpiryOptions() {
                // Months 01..12
                for (let m = 1; m <= 12; m++) {
                    const val = m.toString().padStart(2, '0');
                    const opt = document.createElement('option');
                    opt.value = val;
                    opt.textContent = val;
                    if (expiryMonth) expiryMonth.appendChild(opt);
                }
                // Years: current year to current+15 (YY)
                const now = new Date();
                const startYY = now.getFullYear() % 100;
                for (let i = 0; i <= 15; i++) {
                    const yy = ((startYY + i) % 100).toString().padStart(2, '0');
                    const opt = document.createElement('option');
                    opt.value = yy;
                    opt.textContent = yy;
                    if (expiryYear) expiryYear.appendChild(opt);
                }
            }

            function validateExpiry() {
                if (!expiryMonth || !expiryYear) return true; // Nothing to validate
                const month = parseInt(expiryMonth.value || '0', 10);
                const year = parseInt(expiryYear.value || '-1', 10);
                if (!month || isNaN(year)) {
                    // Required feedback handled by required attribute
                    return false;
                }
                const now = new Date();
                const currentYY = now.getFullYear() % 100;
                const currentMM = now.getMonth() + 1;
                const notExpired = year > currentYY || (year === currentYY && month >= currentMM);
                const validMonth = month >= 1 && month <= 12;
                expiryMonth.setCustomValidity(validMonth ? '' : 'Invalid month');
                expiryYear.setCustomValidity(notExpired ? '' : 'Card is expired');
                return validMonth && notExpired;
            }
            if (expiryMonth) expiryMonth.addEventListener('change', validateExpiry);
            if (expiryYear) expiryYear.addEventListener('change', validateExpiry);
            if (cvv) {
                cvv.addEventListener('input', function() {
                    const ok = /^[0-9]{3}$/.test(cvv.value);
                    cvv.setCustomValidity(ok ? '' : 'Enter a valid 3-digit CVV');
                });
            }

            // Bank detail validations (these fields exist on Step 3)
            if (accountNumber) {
                accountNumber.addEventListener('input', function() {
                    const ok = /^[0-9]{16}$/.test(accountNumber.value);
                    accountNumber.setCustomValidity(ok ? '' : 'Enter a valid 16-digit account number');
                });
            }
            if (ifsc) {
                ifsc.addEventListener('input', function() {
                    const ok = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9]{1,11}$/.test(ifsc.value);
                    ifsc.setCustomValidity(ok ? '' : 'Enter a valid IFSC (alphanumeric, max 11, must include letters and digits)');
                });
            }
            if (upiId) {
                upiId.addEventListener('input', function() {
                    // sanitize: remove spaces and lowercase
                    upiId.value = upiId.value.replace(/\s+/g, '').toLowerCase();
                    const ok = /^[A-Za-z0-9._-]{2,}@[A-Za-z0-9]{2,}$/.test(upiId.value);
                    upiId.setCustomValidity(ok ? '' : 'Enter a valid UPI ID like 9854856587@ybl or yourname@bank.');
                });
            }

            if (paypalId) {
                paypalId.addEventListener('input', function() {
                    const val = paypalId.value.trim();
                    const isMobile = /^[0-9]{10}$/.test(val);
                    const isEmail = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(val);
                    paypalId.setCustomValidity((isMobile || isEmail) ? '' : 'Enter a valid PayPal email or a 10-digit mobile number');
                });
            }

            function validateCurrentStep() {
                // Trigger built-in validation for visible step only
                const visibleInputs = steps[currentStep].querySelectorAll('input, textarea, select');
                let valid = true;
                visibleInputs.forEach(el => {
                    if (el.type !== 'hidden') {
                        if (el === expiryMonth || el === expiryYear) validateExpiry();
                        if (!el.checkValidity()) {
                            el.reportValidity();
                            valid = false;
                        }
                    }
                });
                return valid;
            }

            // Navigation buttons
            document.getElementById('toStep2').addEventListener('click', function() {
                if (!validateCurrentStep()) return;
                currentStep = 1;
                showStep(currentStep);
            });
            document.getElementById('toStep3').addEventListener('click', function() {
                if (!validateCurrentStep()) return;
                currentStep = 2;
                showStep(currentStep);
            });
            document.querySelectorAll('[data-prev]').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentStep = Math.max(0, currentStep - 1);
                    showStep(currentStep);
                });
            });

            // Final form submission
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    // Ensure user is on the invalid step
                    showStep(currentStep);
                }
                form.classList.add('was-validated');
            }, false);

            // Initialize
            if (expiryMonth && expiryYear) {
                populateExpiryOptions();
            }
            showStep(currentStep);
        });
    </script>
</body>
</html>