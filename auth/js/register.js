// ScholarSeek Registration Flow - Comprehensive 4-Phase Registration
// Handles multi-step navigation, validation, and progressive data collection
// Following Philippine scholarship portal requirements with bilingual support

(function () {
  'use strict';

  const ready = (cb) => {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', cb);
    else cb();
  };

  ready(() => {
    const form = document.getElementById('registerForm');
    if (!form) return;

    // Multi-step navigation elements
    const header = document.getElementById('authHeader');
    const steps = Array.from(document.querySelectorAll('.step'));
    const dots = Array.from(document.querySelectorAll('.step-dot'));
    const stepTitles = [
      'Basic Account Creation',
      'Profile Setup', 
      'Academic & Financial Information',
      'Interests & Preferences'
    ];
    
    let currentStep = 0;

    // Philippine address data (simplified for demo - in production, use API)
    const addressData = {
      ncr: {
        name: 'National Capital Region (NCR)',
        provinces: {
          'metro-manila': {
            name: 'Metro Manila',
            cities: ['Manila', 'Quezon City', 'Makati', 'Taguig', 'Pasig', 'Mandaluyong', 'San Juan', 'Marikina', 'Pasay', 'Parañaque', 'Las Piñas', 'Muntinlupa', 'Caloocan', 'Malabon', 'Navotas', 'Valenzuela']
          }
        }
      },
      region3: {
        name: 'Region III - Central Luzon',
        provinces: {
          'bataan': { name: 'Bataan', cities: ['Balanga', 'Mariveles', 'Bagac'] },
          'bulacan': { name: 'Bulacan', cities: ['Malolos', 'Meycauayan', 'San Jose del Monte'] },
          'nueva-ecija': { name: 'Nueva Ecija', cities: ['Palayan', 'Cabanatuan', 'San Jose'] },
          'pampanga': { name: 'Pampanga', cities: ['San Fernando', 'Angeles', 'Mabalacat'] },
          'tarlac': { name: 'Tarlac', cities: ['Tarlac City', 'Paniqui', 'Concepcion'] },
          'zambales': { name: 'Zambales', cities: ['Iba', 'Olongapo', 'Subic'] }
        }
      },
      region4a: {
        name: 'Region IV-A - CALABARZON',
        provinces: {
          'batangas': { name: 'Batangas', cities: ['Batangas City', 'Lipa', 'Tanauan'] },
          'cavite': { name: 'Cavite', cities: ['Trece Martires', 'Cavite City', 'Bacoor', 'Imus', 'Dasmariñas'] },
          'laguna': { name: 'Laguna', cities: ['Santa Cruz', 'Calamba', 'San Pablo', 'Biñan'] },
          'quezon': { name: 'Quezon', cities: ['Lucena', 'Tayabas', 'Candelaria'] },
          'rizal': { name: 'Rizal', cities: ['Antipolo', 'Cainta', 'Taytay', 'Marikina'] }
        }
      }
    };

    // Utility Functions
    function setError(id, message) {
      const span = document.getElementById(id);
      if (span) {
        span.textContent = message || '';
        span.setAttribute('aria-live', 'polite');
      }
    }

    function clearErrors(stepEl) {
      stepEl.querySelectorAll('.error-message').forEach(span => span.textContent = '');
    }

    function updateStepIndicator() {
      if (header) {
        header.setAttribute('data-subtitle', `Step ${currentStep + 1} of ${steps.length}: ${stepTitles[currentStep] || ''}`);
      }
      
      dots.forEach((dot, index) => {
        dot.classList.remove('active', 'completed');
        if (index < currentStep) {
          dot.classList.add('completed');
        } else if (index === currentStep) {
          dot.classList.add('active');
        }
        dot.setAttribute('aria-current', index === currentStep ? 'step' : 'false');
      });
    }

    function showStep(index) {
      if (index < 0 || index >= steps.length) return;
      
      steps.forEach((step, i) => {
        if (i === index) {
          step.removeAttribute('hidden');
          step.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
          step.setAttribute('hidden', '');
        }
      });
      
      currentStep = index;
      updateStepIndicator();
    }

    // Validation Functions
    function isValidEmail(email) {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(String(email).toLowerCase());
    }

    function validatePassword(password) {
      const issues = [];
      if (!password || password.length < 8) issues.push('At least 8 characters');
      if (!/[A-Z]/.test(password)) issues.push('One uppercase letter');
      if (!/[a-z]/.test(password)) issues.push('One lowercase letter');
      if (!/\d/.test(password)) issues.push('One number');
      return issues;
    }

    function isValidPhilippinePhone(phone) {
      const phonePattern = /^(?:\+639\d{2}-?\d{3}-?\d{4}|09\d{2}-?\d{3}-?\d{4})$/;
      return phonePattern.test(phone.replace(/\s/g, ''));
    }

    function calculateAge(birthDate) {
      const today = new Date();
      const birth = new Date(birthDate);
      let age = today.getFullYear() - birth.getFullYear();
      const monthDiff = today.getMonth() - birth.getMonth();
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
      }
      return age;
    }

    // Step-specific validation functions
    function validateStep1() {
      const stepEl = steps[0];
      clearErrors(stepEl);
      let isValid = true;

      // Email validation
      const email = document.getElementById('email')?.value.trim() || '';
      if (!isValidEmail(email)) {
        setError('email-error', 'Please enter a valid email address. Maglagay ng valid na email address.');
        isValid = false;
      }

      // Password validation
      const password = document.getElementById('password')?.value || '';
      const passwordIssues = validatePassword(password);
      if (passwordIssues.length > 0) {
        setError('password-error', `Password must have: ${passwordIssues.join(', ')}.`);
        isValid = false;
      }

      // Confirm password
      const confirmPassword = document.getElementById('confirmPassword')?.value || '';
      if (confirmPassword !== password) {
        setError('confirmPassword-error', 'Passwords do not match. Hindi tugma ang mga password.');
        isValid = false;
      }

      // Name validation
      const firstName = document.getElementById('firstName')?.value.trim() || '';
      const lastName = document.getElementById('lastName')?.value.trim() || '';
      if (!firstName) {
        setError('firstName-error', 'First name is required. Kailangan ang pangalan.');
        isValid = false;
      }
      if (!lastName) {
        setError('lastName-error', 'Last name is required. Kailangan ang apelyido.');
        isValid = false;
      }

      // Phone validation
      const phone = document.getElementById('phone')?.value.trim() || '';
      if (!isValidPhilippinePhone(phone)) {
        setError('phone-error', 'Please enter a valid Philippine mobile number. Maglagay ng valid na Philippine mobile number.');
        isValid = false;
      }

      // Agreement checkboxes
      const agreeTerms = document.getElementById('agreeTerms');
      const agreePrivacy = document.getElementById('agreePrivacy');
      const age15 = document.getElementById('age15');

      if (!(agreeTerms && agreeTerms.checked)) {
        setError('agreeTerms-error', 'You must accept the Terms and Conditions. Dapat tanggapin ang Terms and Conditions.');
        isValid = false;
      }
      if (!(agreePrivacy && agreePrivacy.checked)) {
        setError('agreePrivacy-error', 'You must accept the Privacy Policy. Dapat tanggapin ang Privacy Policy.');
        isValid = false;
      }
      if (!(age15 && age15.checked)) {
        setError('age15-error', 'You must confirm you are at least 15 years old. Dapat kumpirmahin na hindi ka bababa sa 15 taong gulang.');
        isValid = false;
      }

      return isValid;
    }

    function validateStep2() {
      const stepEl = steps[1];
      clearErrors(stepEl);
      let isValid = true;

      // Date of birth and age validation
      const dob = document.getElementById('dob')?.value || '';
      if (!dob) {
        setError('dob-error', 'Date of birth is required. Kailangan ang petsa ng kapanganakan.');
        isValid = false;
      } else {
        const age = calculateAge(dob);
        if (age < 15) {
          setError('dob-error', 'You must be at least 15 years old. Dapat hindi bababa sa 15 taong gulang.');
          isValid = false;
        }
      }

      // Address validation - required fields
      const region = document.getElementById('region')?.value || '';
      const province = document.getElementById('province')?.value || '';
      const city = document.getElementById('city')?.value || '';
      const barangay = document.getElementById('barangay')?.value.trim() || '';

      if (!region) {
        setError('region-error', 'Region is required. Kailangan ang rehiyon.');
        isValid = false;
      }
      if (!province) {
        setError('province-error', 'Province is required. Kailangan ang probinsya.');
        isValid = false;
      }
      if (!city) {
        setError('city-error', 'City/Municipality is required. Kailangan ang lungsod/bayan.');
        isValid = false;
      }
      if (!barangay) {
        setError('barangay-error', 'Barangay is required. Kailangan ang barangay.');
        isValid = false;
      }

      return isValid;
    }

    function validateStep3() {
      const stepEl = steps[2];
      clearErrors(stepEl);
      let isValid = true;

      // Educational level
      const educLevel = document.getElementById('educLevel')?.value || '';
      if (!educLevel) {
        setError('educLevel-error', 'Educational level is required. Kailangan ang antas ng edukasyon.');
        isValid = false;
      }

      // School
      const school = document.getElementById('school')?.value.trim() || '';
      if (!school) {
        setError('school-error', 'School name is required. Kailangan ang pangalan ng paaralan.');
        isValid = false;
      }

      // Family income
      const familyIncome = document.getElementById('familyIncome')?.value || '';
      if (!familyIncome) {
        setError('familyIncome-error', 'Family income information is required. Kailangan ang impormasyon ng kita ng pamilya.');
        isValid = false;
      }

      return isValid;
    }

    function validateStep4() {
      // Step 4 is mostly optional preferences, so always valid
      return true;
    }

    // Address dropdown population
    function populateProvinces(regionValue) {
      const provinceSelect = document.getElementById('province');
      const citySelect = document.getElementById('city');
      
      if (!provinceSelect || !citySelect) return;

      // Clear and disable dependent dropdowns
      provinceSelect.innerHTML = '<option value="">Select Province - Piliin ang Probinsya</option>';
      citySelect.innerHTML = '<option value="">Select City/Municipality - Piliin ang Lungsod/Bayan</option>';
      provinceSelect.disabled = !regionValue;
      citySelect.disabled = true;

      if (regionValue && addressData[regionValue]) {
        const provinces = addressData[regionValue].provinces;
        Object.keys(provinces).forEach(key => {
          const option = document.createElement('option');
          option.value = key;
          option.textContent = provinces[key].name;
          provinceSelect.appendChild(option);
        });
        provinceSelect.disabled = false;
      }
    }

    function populateCities(regionValue, provinceValue) {
      const citySelect = document.getElementById('city');
      if (!citySelect) return;

      citySelect.innerHTML = '<option value="">Select City/Municipality - Piliin ang Lungsod/Bayan</option>';
      citySelect.disabled = true;

      if (regionValue && provinceValue && addressData[regionValue]?.provinces[provinceValue]) {
        const cities = addressData[regionValue].provinces[provinceValue].cities;
        cities.forEach(city => {
          const option = document.createElement('option');
          option.value = city.toLowerCase().replace(/\s+/g, '-');
          option.textContent = city;
          citySelect.appendChild(option);
        });
        citySelect.disabled = false;
      }
    }

    // Password strength indicator
    function createPasswordStrengthIndicator() {
      const passwordInput = document.getElementById('password');
      if (!passwordInput) return;

      let strengthEl = document.getElementById('password-strength');
      if (!strengthEl) {
        strengthEl = document.createElement('p');
        strengthEl.id = 'password-strength';
        strengthEl.className = 'muted';
        const group = passwordInput.closest('.form-group');
        if (group) group.appendChild(strengthEl);
      }

      const updateStrength = () => {
        const password = passwordInput.value || '';
        let score = 0;
        if (password.length >= 8) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[a-z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        const labels = ['Very weak', 'Weak', 'Fair', 'Good', 'Strong', 'Very strong'];
        const label = labels[Math.min(score, labels.length - 1)];
        strengthEl.textContent = `Password strength: ${label}`;
        strengthEl.className = `muted password-strength-${score}`;
      };

      passwordInput.addEventListener('input', updateStrength);
      updateStrength();
    }

    // Event Listeners
    
    // Navigation buttons
    form.addEventListener('click', (e) => {
      const nextBtn = e.target.closest('[data-next]');
      const prevBtn = e.target.closest('[data-prev]');

      if (nextBtn) {
        e.preventDefault();
        let isValid = false;

        // Validate current step
        switch (currentStep) {
          case 0: isValid = validateStep1(); break;
          case 1: isValid = validateStep2(); break;
          case 2: isValid = validateStep3(); break;
          case 3: isValid = validateStep4(); break;
        }

        if (isValid && currentStep < steps.length - 1) {
          showStep(currentStep + 1);
        }
      }

      if (prevBtn) {
        e.preventDefault();
        if (currentStep > 0) {
          showStep(currentStep - 1);
        }
      }
    });

    // Address dropdown dependencies
    document.getElementById('region')?.addEventListener('change', (e) => {
      populateProvinces(e.target.value);
    });

    document.getElementById('province')?.addEventListener('change', (e) => {
      const regionValue = document.getElementById('region')?.value || '';
      populateCities(regionValue, e.target.value);
    });

    // Same address checkbox
    document.getElementById('sameAddress')?.addEventListener('change', (e) => {
      const currentAddressFields = ['currentRegion', 'currentProvince', 'currentCity', 'currentBarangay', 'currentStreet', 'currentZip'];
      currentAddressFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
          field.disabled = e.target.checked;
          if (e.target.checked) {
            // Copy permanent address values (simplified for demo)
            field.value = '';
          }
        }
      });
    });

    // Clear field errors on input
    form.addEventListener('input', (e) => {
      const target = e.target;
      const describedby = target.getAttribute('aria-describedby');
      if (describedby) {
        const errorId = describedby.split(' ')[0]; // Get first error ID
        setError(errorId, '');
      }
    });

    // Form submission
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      // Validate all steps
      const allStepsValid = [
        validateStep1(),
        validateStep2(), 
        validateStep3(),
        validateStep4()
      ].every(Boolean);

      if (!allStepsValid) {
        // Find first invalid step and show it
        for (let i = 0; i < 4; i++) {
          let stepValid = false;
          switch (i) {
            case 0: stepValid = validateStep1(); break;
            case 1: stepValid = validateStep2(); break;
            case 2: stepValid = validateStep3(); break;
            case 3: stepValid = validateStep4(); break;
          }
          if (!stepValid) {
            showStep(i);
            break;
          }
        }
        return;
      }

      // Collect form data
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());
      
      // Handle multiple checkbox values (scholarship types)
      const scholarshipTypes = formData.getAll('scholarshipType');
      data.scholarshipTypes = scholarshipTypes;

      // Log data (remove sensitive info in production)
      console.log('Registration completed:', {
        ...data,
        password: '[REDACTED]',
        confirmPassword: '[REDACTED]'
      });

      // Show success message
      const statusEl = document.getElementById('form-status');
      if (statusEl) {
        statusEl.textContent = 'Account created successfully! Please check your email for verification. Matagumpay na nagawa ang account! Pakitingnan ang inyong email para sa verification.';
      }

      // In production: send to server API
      alert('Account created successfully! Please check your email to verify your account.\n\nMatagumpay na nagawa ang account! Pakitingnan ang inyong email para sa verification.');
      
      // Redirect to dashboard or email verification page
      // window.location.href = '../view/student_dashboard.html';
    });

    // Initialize
    createPasswordStrengthIndicator();
    showStep(0);

    // Auto-save functionality (optional - save to localStorage)
    const autoSave = () => {
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());
      localStorage.setItem('scholarseek_registration_draft', JSON.stringify(data));
    };

    // Auto-save every 30 seconds
    setInterval(autoSave, 30000);

    // Load saved data on page load
    const savedData = localStorage.getItem('scholarseek_registration_draft');
    if (savedData) {
      try {
        const data = JSON.parse(savedData);
        Object.keys(data).forEach(key => {
          const field = document.getElementById(key) || document.querySelector(`[name="${key}"]`);
          if (field && field.type !== 'password') { // Don't restore passwords for security
            if (field.type === 'checkbox') {
              field.checked = data[key] === 'on';
            } else {
              field.value = data[key];
            }
          }
        });
      } catch (e) {
        console.warn('Could not restore saved registration data:', e);
      }
    }
  });
})();