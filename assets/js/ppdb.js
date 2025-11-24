let currentStep = 1;

function nextStep(step) {
    if (!validateStep(currentStep)) {
        return;
    }

    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${step}`).classList.add('active');
    updateProgress(step);

    currentStep = step;

    document.querySelector('.form-wrapper').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function prevStep(step) {
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${step}`).classList.add('active');
    updateProgress(step);

    currentStep = step;

    document.querySelector('.form-wrapper').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function updateProgress(step) {
    const progressSteps = document.querySelectorAll('.progress-step');

    progressSteps.forEach((progressStep, index) => {
        if (index + 1 < step) {
            progressStep.classList.add('completed');
            progressStep.classList.remove('active');
        } else if (index + 1 === step) {
            progressStep.classList.add('active');
            progressStep.classList.remove('completed');
        } else {
            progressStep.classList.remove('active', 'completed');
        }
    });
}

function validateStep(step) {
    const currentStepEl = document.getElementById(`step${step}`);
    const requiredFields = currentStepEl.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        field.classList.remove('error');

        if (field.type === 'radio') {
            const radioGroup = currentStepEl.querySelectorAll(`input[name="${field.name}"]`);
            const isChecked = Array.from(radioGroup).some(radio => radio.checked);
            if (!isChecked) {
                isValid = false;
                radioGroup.forEach(radio => {
                    radio.closest('.jurusan-label')?.classList.add('error');
                });
            }
        } else if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
        }
    });

    if (!isValid) {
        alert('Mohon lengkapi semua field yang wajib diisi (*)');
    }

    return isValid;
}

/* 🟩 FORM SUBMISSION FIXED — tidak lagi menghalangi submit */
document.getElementById('ppdbForm')?.addEventListener('submit', function(e) {
    if (!validateStep(currentStep)) {
        e.preventDefault();
        return;
    }
    // valid → biarkan submit ke PHP
});

/* File Upload Preview */
document.querySelectorAll('.upload-box input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
        const placeholder = this.nextElementSibling;
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            placeholder.innerHTML = `
                <span class="upload-icon">✅</span>
                <span style="color: #000; font-weight: 500;">${fileName}</span>
            `;
            this.closest('.upload-box').style.borderColor = '#FFE100';
            this.closest('.upload-box').style.background = 'rgba(255, 225, 0, 0.1)';
        }
    });
});

/* Error styling */
const style = document.createElement('style');
style.textContent = `
    .form-group input.error,
    .form-group select.error,
    .form-group textarea.error {
        border-color: #ff4444 !important;
        box-shadow: 0 0 0 4px rgba(255, 68, 68, 0.15) !important;
    }

    .jurusan-label.error {
        border-color: #ff4444 !important;
    }

    .checkbox-label input.error {
        outline: 2px solid #ff4444;
    }
`;
document.head.appendChild(style);

/* NISN validation */
document.getElementById('nisn')?.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
});

/* NIK validation */
document.getElementById('nik')?.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
});

/* Phone number validation */
document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 13);
    });
});