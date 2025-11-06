<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Invent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --secondary-gradient: linear-gradient(135deg, #ff7e5f, #feb47b);
            --success-gradient: linear-gradient(135deg, #20c997, #198754);
            --supplier-gradient: linear-gradient(135deg, #6f42c1, #e83e8c);
            --card-shadow: 0 10px 30px rgba(0,0,0,0.15);
            --hover-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        /* ===== Body ===== */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--primary-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow-y: auto;
            padding: 20px 0;
        }

        /* ===== Background Animation ===== */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%);
            z-index: -1;
        }

        /* ===== Container / Card ===== */
        .container {
            width: 350px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 25px 20px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-height: 90vh;
            overflow-y: auto;
        }
        .container:hover {
            transform: translateY(-3px);
            box-shadow: var(--hover-shadow);
        }

        /* ===== Logo ===== */
        .logo {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 5px;
            display: block;
        }

        /* ===== Heading ===== */
        h2 {
            margin-bottom: 15px;
            color: #0d6efd;
            font-size: 1.4rem;
            font-weight: 700;
        }

        /* ===== Form Group ===== */
        .form-group {
            position: relative;
            margin-bottom: 12px;
        }

        /* ===== Inputs & Select ===== */
        input, select {
            width: 100%;
            padding: 10px 12px 10px 35px;
            border-radius: 20px;
            border: 2px solid #e6e6e6;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            background: #fff;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            border-color: #6610f2;
            box-shadow: 0 0 0 2px rgba(102,16,242,0.1);
            outline: none;
        }

        /* ===== Icons ===== */
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6610f2;
            font-size: 0.9rem;
            z-index: 2;
        }

        /* ===== Button ===== */
        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background: var(--primary-gradient);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            box-shadow: 0 6px 12px rgba(13, 110, 253, 0.25);
        }
        button:hover {
            background: linear-gradient(135deg, #6610f2, #0d6efd);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(13, 110, 253, 0.35);
        }

        /* ===== Links ===== */
        .link {
            display: block;
            margin-top: 15px;
            color: #6610f2;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.85rem;
        }
        .link:hover {
            color: #0d6efd;
            text-decoration: none;
        }

        /* ===== Role Select Styling ===== */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236610f2' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 12px;
            padding-right: 35px;
        }

        /* ===== Validation Styles ===== */
        .error-message {
            color: #dc3545;
            font-size: 0.7rem;
            margin-top: 3px;
            text-align: left;
            padding-left: 12px;
            display: none;
        }

        .input-error {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.1) !important;
        }

        .input-success {
            border-color: #198754 !important;
            box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.1) !important;
        }

        .password-requirements {
            font-size: 0.7rem;
            color: #666;
            margin-top: 3px;
            text-align: left;
            padding-left: 12px;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 1px;
        }

        .requirement i {
            font-size: 0.65rem;
        }

        .requirement.met {
            color: #198754;
        }

        .requirement.unmet {
            color: #6c757d;
        }

        /* ===== Alert Messages ===== */
        .alert {
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }
        .alert-success {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
        }

        /* ===== Role Description ===== */
        .role-description {
            font-size: 0.7rem;
            color: #666;
            margin-top: 3px;
            text-align: left;
            padding: 0 12px;
            display: none;
            line-height: 1.3;
        }

        /* ===== Supplier Fields ===== */
        .supplier-fields {
            display: none;
            animation: fadeIn 0.3s ease-out;
        }

        .supplier-fields.show {
            display: block;
        }

        /* ===== Responsive ===== */
        @media (max-width: 480px) {
            .container {
                width: 90%;
                padding: 20px 15px;
                max-height: 85vh;
            }
            
            h2 {
                font-size: 1.3rem;
            }
            
            body {
                padding: 10px 0;
            }
        }

        @media (max-width: 360px) {
            .container {
                width: 95%;
                padding: 15px 12px;
            }
            
            input, select {
                padding: 8px 10px 8px 30px;
                font-size: 0.8rem;
            }
            
            .input-icon {
                left: 10px;
                font-size: 0.8rem;
            }
        }

        /* ===== Animation ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: fadeIn 0.5s ease-out;
        }

        .shake {
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        /* ===== Role Badge Preview ===== */
        .role-preview {
            margin-top: 8px;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            display: none;
        }

        .role-admin {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
        }

        .role-manager {
            background: linear-gradient(135deg, #0dcaf0, #17a2b8);
            color: white;
        }

        .role-supplier {
            background: var(--supplier-gradient);
            color: white;
        }

        .role-user {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
        }

        /* ===== Scrollbar Styling ===== */
        .container::-webkit-scrollbar {
            width: 4px;
        }

        .container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>
<body>
    <div class="container">
        <i class="bi bi-box-seam logo"></i>
        <h2>Create Account</h2>
        
        <!-- Role Preview -->
        <div id="rolePreview" class="role-preview">
            <i class="bi bi-person-badge"></i>
            <span id="rolePreviewText"></span>
        </div>
        
        <!-- Display Errors -->
        @if($errors->any())
            <div class="alert alert-error">
                <i class="bi bi-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Display Success Message -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <form action="{{ route('invent.register.store') }}" method="POST" id="registerForm">
            @csrf
            
            <div class="form-group">
                <i class="bi bi-person input-icon"></i>
                <input type="text" name="name" id="name" placeholder="Full Name" required value="{{ old('name') }}">
                <div class="error-message" id="nameError">Please enter a valid name (2-50 characters)</div>
            </div>
            
            <div class="form-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" id="email" placeholder="Email Address" required value="{{ old('email') }}">
                <div class="error-message" id="emailError">Please enter a valid email address</div>
            </div>
            
            <div class="form-group">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <div class="error-message" id="passwordError">Password must meet all requirements</div>
                <div class="password-requirements">
                    <div class="requirement unmet" id="reqLength">
                        <i class="bi bi-circle"></i> At least 8 characters
                    </div>
                    <div class="requirement unmet" id="reqUppercase">
                        <i class="bi bi-circle"></i> One uppercase letter
                    </div>
                    <div class="requirement unmet" id="reqNumber">
                        <i class="bi bi-circle"></i> One number
                    </div>
                    <div class="requirement unmet" id="reqSpecial">
                        <i class="bi bi-circle"></i> One special character
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="password_confirmation" id="confirmPassword" placeholder="Confirm Password" required>
                <div class="error-message" id="confirmPasswordError">Passwords do not match</div>
            </div>
            
            <div class="form-group">
                <i class="bi bi-person-badge input-icon"></i>
                <select name="role" id="roleSelect" required>
                    <option value="">Select Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="supplier" {{ old('role') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
                <div class="error-message" id="roleError">Please select a role</div>
                <div class="role-description" id="roleDescription"></div>
            </div>

            <!-- Supplier Specific Fields -->
            <div class="supplier-fields" id="supplierFields">
                <div class="form-group">
                    <i class="bi bi-telephone input-icon"></i>
                    <input type="tel" name="phone" id="phone" placeholder="Phone Number" value="{{ old('phone') }}">
                    <div class="error-message" id="phoneError">Please enter a valid phone number</div>
                </div>
                
                <div class="form-group">
                    <i class="bi bi-building input-icon"></i>
                    <input type="text" name="company" id="company" placeholder="Company Name" value="{{ old('company') }}">
                    <div class="error-message" id="companyError">Please enter your company name</div>
                </div>
                
                <div class="form-group">
                    <i class="bi bi-geo-alt input-icon"></i>
                    <input type="text" name="address" id="address" placeholder="Business Address" value="{{ old('address') }}">
                    <div class="error-message" id="addressError">Please enter your business address</div>
                </div>
            </div>

            <button type="submit">
                <i class="bi bi-person-plus"></i>
                Register
            </button>
        </form>
        
        <a href="{{ route('invent.login') }}" class="link">
            <i class="bi bi-arrow-left"></i>
            Already have an account?
        </a>
    </div>

    <script>
        // Form elements
        const form = document.getElementById('registerForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const roleSelect = document.getElementById('roleSelect');
        const supplierFields = document.getElementById('supplierFields');
        const rolePreview = document.getElementById('rolePreview');
        const rolePreviewText = document.getElementById('rolePreviewText');

        // Supplier fields
        const phoneInput = document.getElementById('phone');
        const companyInput = document.getElementById('company');
        const addressInput = document.getElementById('address');

        // Error elements
        const nameError = document.getElementById('nameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');
        const roleError = document.getElementById('roleError');
        const phoneError = document.getElementById('phoneError');
        const companyError = document.getElementById('companyError');
        const addressError = document.getElementById('addressError');

        // Password requirement elements
        const reqLength = document.getElementById('reqLength');
        const reqUppercase = document.getElementById('reqUppercase');
        const reqNumber = document.getElementById('reqNumber');
        const reqSpecial = document.getElementById('reqSpecial');

        // Role description
        const roleDescription = document.getElementById('roleDescription');
        const roleDescriptions = {
            'admin': 'Full system access and user management',
            'manager': 'Product management and reporting',
            'supplier': 'Manage orders and product deliveries',
            'user': 'Browse products and make purchases'
        };

        // Role preview classes
        const rolePreviewClasses = {
            'admin': 'role-admin',
            'manager': 'role-manager',
            'supplier': 'role-supplier',
            'user': 'role-user'
        };

        // Validation functions
        function validateName() {
            const name = nameInput.value.trim();
            const isValid = name.length >= 2 && name.length <= 50;
            
            if (!isValid && name.length > 0) {
                showError(nameInput, nameError);
            } else if (name.length === 0) {
                hideError(nameInput, nameError);
            } else {
                showSuccess(nameInput);
                hideError(nameInput, nameError);
            }
            return isValid;
        }

        function validateEmail() {
            const email = emailInput.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const isValid = emailRegex.test(email);
            
            if (!isValid && email.length > 0) {
                showError(emailInput, emailError);
            } else if (email.length === 0) {
                hideError(emailInput, emailError);
            } else {
                showSuccess(emailInput);
                hideError(emailInput, emailError);
            }
            return isValid;
        }

        function validatePassword() {
            const password = passwordInput.value;
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[^A-Za-z0-9]/.test(password)
            };

            // Update requirement indicators
            updateRequirement(reqLength, requirements.length);
            updateRequirement(reqUppercase, requirements.uppercase);
            updateRequirement(reqNumber, requirements.number);
            updateRequirement(reqSpecial, requirements.special);

            const isValid = Object.values(requirements).every(req => req);
            
            if (!isValid && password.length > 0) {
                showError(passwordInput, passwordError);
            } else if (password.length === 0) {
                hideError(passwordInput, passwordError);
            } else {
                showSuccess(passwordInput);
                hideError(passwordInput, passwordError);
            }
            return isValid;
        }

        function validateConfirmPassword() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const isValid = password === confirmPassword && password.length > 0;
            
            if (!isValid && confirmPassword.length > 0) {
                showError(confirmPasswordInput, confirmPasswordError);
            } else if (confirmPassword.length === 0) {
                hideError(confirmPasswordInput, confirmPasswordError);
            } else {
                showSuccess(confirmPasswordInput);
                hideError(confirmPasswordInput, confirmPasswordError);
            }
            return isValid;
        }

        function validateRole() {
            const isValid = roleSelect.value !== '';
            
            if (!isValid) {
                showError(roleSelect, roleError);
            } else {
                showSuccess(roleSelect);
                hideError(roleSelect, roleError);
            }
            return isValid;
        }

        function validatePhone() {
            const phone = phoneInput.value.trim();
            const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
            const isValid = phone === '' || phoneRegex.test(phone);
            
            if (!isValid && phone.length > 0) {
                showError(phoneInput, phoneError);
            } else if (phone.length === 0) {
                hideError(phoneInput, phoneError);
            } else {
                showSuccess(phoneInput);
                hideError(phoneInput, phoneError);
            }
            return isValid;
        }

        function validateCompany() {
            const company = companyInput.value.trim();
            const isValid = company === '' || (company.length >= 2 && company.length <= 100);
            
            if (!isValid && company.length > 0) {
                showError(companyInput, companyError);
            } else if (company.length === 0) {
                hideError(companyInput, companyError);
            } else {
                showSuccess(companyInput);
                hideError(companyInput, companyError);
            }
            return isValid;
        }

        function validateAddress() {
            const address = addressInput.value.trim();
            const isValid = address === '' || address.length >= 10;
            
            if (!isValid && address.length > 0) {
                showError(addressInput, addressError);
            } else if (address.length === 0) {
                hideError(addressInput, addressError);
            } else {
                showSuccess(addressInput);
                hideError(addressInput, addressError);
            }
            return isValid;
        }

        // Helper functions
        function showError(input, errorElement) {
            input.classList.add('input-error');
            input.classList.remove('input-success');
            errorElement.style.display = 'block';
            input.classList.add('shake');
            setTimeout(() => input.classList.remove('shake'), 400);
        }

        function showSuccess(input) {
            input.classList.remove('input-error');
            input.classList.add('input-success');
        }

        function hideError(input, errorElement) {
            input.classList.remove('input-error');
            input.classList.remove('input-success');
            errorElement.style.display = 'none';
        }

        function updateRequirement(element, met) {
            if (met) {
                element.classList.add('met');
                element.classList.remove('unmet');
                element.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + element.textContent.replace(/^.*?\] /, '');
            } else {
                element.classList.add('unmet');
                element.classList.remove('met');
                element.innerHTML = '<i class="bi bi-circle"></i> ' + element.textContent.replace(/^.*?\] /, '');
            }
        }

        function toggleSupplierFields(show) {
            if (show) {
                supplierFields.classList.add('show');
                // Make supplier fields required
                phoneInput.required = true;
                companyInput.required = true;
                addressInput.required = true;
            } else {
                supplierFields.classList.remove('show');
                // Make supplier fields optional
                phoneInput.required = false;
                companyInput.required = false;
                addressInput.required = false;
            }
        }

        function updateRolePreview(role) {
            if (role && rolePreviewClasses[role]) {
                rolePreviewText.textContent = role.charAt(0).toUpperCase() + role.slice(1);
                rolePreview.className = 'role-preview ' + rolePreviewClasses[role];
                rolePreview.style.display = 'inline-flex';
            } else {
                rolePreview.style.display = 'none';
            }
        }

        // Event listeners
        nameInput.addEventListener('input', validateName);
        nameInput.addEventListener('blur', validateName);
        
        emailInput.addEventListener('input', validateEmail);
        emailInput.addEventListener('blur', validateEmail);
        
        passwordInput.addEventListener('input', function() {
            validatePassword();
            validateConfirmPassword();
        });
        
        confirmPasswordInput.addEventListener('input', validateConfirmPassword);
        
        roleSelect.addEventListener('change', function() {
            validateRole();
            const selectedRole = this.value;
            
            // Update role description
            if (roleDescriptions[selectedRole]) {
                roleDescription.textContent = roleDescriptions[selectedRole];
                roleDescription.style.display = 'block';
            } else {
                roleDescription.style.display = 'none';
            }
            
            // Toggle supplier fields
            toggleSupplierFields(selectedRole === 'supplier');
            
            // Update role preview
            updateRolePreview(selectedRole);
        });

        // Supplier field validations
        phoneInput.addEventListener('input', validatePhone);
        phoneInput.addEventListener('blur', validatePhone);
        
        companyInput.addEventListener('input', validateCompany);
        companyInput.addEventListener('blur', validateCompany);
        
        addressInput.addEventListener('input', validateAddress);
        addressInput.addEventListener('blur', validateAddress);

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const isNameValid = validateName();
            const isEmailValid = validateEmail();
            const isPasswordValid = validatePassword();
            const isConfirmPasswordValid = validateConfirmPassword();
            const isRoleValid = validateRole();
            
            let isSupplierValid = true;
            if (roleSelect.value === 'supplier') {
                isSupplierValid = validatePhone() && validateCompany() && validateAddress();
            }

            if (isNameValid && isEmailValid && isPasswordValid && isConfirmPasswordValid && isRoleValid && isSupplierValid) {
                form.submit();
            } else {
                // Focus on first invalid field
                if (!isNameValid) nameInput.focus();
                else if (!isEmailValid) emailInput.focus();
                else if (!isPasswordValid) passwordInput.focus();
                else if (!isConfirmPasswordValid) confirmPasswordInput.focus();
                else if (!isRoleValid) roleSelect.focus();
                else if (roleSelect.value === 'supplier') {
                    if (!validatePhone()) phoneInput.focus();
                    else if (!validateCompany()) companyInput.focus();
                    else if (!validateAddress()) addressInput.focus();
                }
            }
        });

        // Initialize validation on page load for pre-filled values
        document.addEventListener('DOMContentLoaded', function() {
            validateName();
            validateEmail();
            validatePassword();
            validateConfirmPassword();
            validateRole();
            
            if (roleSelect.value) {
                roleSelect.dispatchEvent(new Event('change'));
            }
            
            // Validate supplier fields if they exist and have values
            if (phoneInput.value) validatePhone();
            if (companyInput.value) validateCompany();
            if (addressInput.value) validateAddress();
        });
    </script>
</body>
</html>