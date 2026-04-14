class FormValidator {
  constructor(config) {
    this.config = config; // Field configurations
  }

  // Initialize event listeners
  init() {
    Object.keys(this.config).forEach(fieldType => {
      const inputs = document.querySelectorAll(`.validate-${fieldType}`);
      inputs.forEach(input => {
        input.addEventListener('input', () => this.validate(input, this.config[fieldType]));
      });
    });
  }

  // Validate input field
  validate(input, config) {
    // Clean input
    input.value = config.clean(input.value);

    // Check partial regex
    if (!config.regexPartial.test(input.value) && input.value !== '') {
      input.value = input.value.slice(0, -1);
    }

    // Find closest error element (using class)
    const errorElement = input.parentElement.querySelector(`.error-${input.classList[0].split('validate-')[1]}`);
    const isValid = input.value && config.regexComplete.test(input.value) && 
                    (!config.maxLength || input.value.length === config.maxLength);
    input.style.borderColor = isValid ? 'green' : 'red';
    errorElement.textContent = input.value === '' ? '' : 
                              (isValid ? config.validMessage : config.errorMessage);
    errorElement.style.color = isValid ? 'green' : 'red';
  }
}

// Field configurations
const fieldConfig = {
    apaar: {
    regexPartial: /^[0-9]{0,12}$/,
    regexComplete: /^[0-9]{12}$/,
    maxLength: 12,
    clean: value => value.replace(/\D/g, '').slice(0, 12),
    errorMessage: 'APAAR ID: 12 digits required',
    validMessage: 'Valid APAAR ID'
  },
  aadhaar: {
    regexPartial: /^[2-9][0-9]{0,11}$/,
    regexComplete: /^[2-9][0-9]{11}$/,
    maxLength: 12,
    clean: value => value.replace(/\D/g, '').slice(0, 12),
    errorMessage: 'Aadhaar: 12 digits, must not start with 0 or 1',
    validMessage: 'Valid Aadhaar'
  },
  pan: {
    regexPartial: /^[A-Z]{0,5}[0-9]{0,4}[A-Z]{0,1}$/,
    regexComplete: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/,
    maxLength: 10,
    clean: value => value.toUpperCase().replace(/[^A-Z0-9]/g, ''),
    errorMessage: 'PAN: 5 letters, 4 digits, 1 letter',
    validMessage: 'Valid PAN'
  },
  mobile: {
    regexPartial: /^[6-9][0-9]{0,9}$/,
    regexComplete: /^[6-9][0-9]{9}$/,
    maxLength: 10,
    clean: value => value.replace(/\D/g, '').slice(0, 10),
    errorMessage: 'Mobile: 10 digits, must start with 6-9',
    validMessage: 'Valid Mobile'
  },
  email: {
    regexPartial: /^[a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]*\.[a-zA-Z]{0,}$/,
    regexComplete: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
    maxLength: null,
    clean: value => value.trim(),
    errorMessage: 'Email: Must be valid (e.g., user@example.com)',
    validMessage: 'Valid Email'
  }
};

// Initialize on window load
window.onload = () => new FormValidator(fieldConfig).init();