// Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Modal handling
    const doctorModal = document.getElementById('doctor-modal');
    const patientModal = document.getElementById('patient-modal');
    const appointmentModal = document.getElementById('appointment-modal');

    const doctorLoginBtn = document.getElementById('doctor-login-btn');
    const patientLoginBtn = document.getElementById('patient-login-btn');
    const bookAppointmentBtn = document.getElementById('book-appointment-btn');

    const closeDoctorModal = document.getElementById('close-doctor-modal');
    const closePatientModal = document.getElementById('close-patient-modal');
    const closeAppointmentModal = document.getElementById('close-appointment-modal');

    doctorLoginBtn.addEventListener('click', () => {
        patientModal.classList.add('modal-hidden');
        doctorModal.classList.remove('modal-hidden');
        document.body.style.overflow = 'hidden';
    });

    patientLoginBtn.addEventListener('click', () => {
        doctorModal.classList.add('modal-hidden');
        patientModal.classList.remove('modal-hidden');
        document.body.style.overflow = 'hidden';
    });

    bookAppointmentBtn.addEventListener('click', () => {
        appointmentModal.classList.remove('modal-hidden');
        document.body.style.overflow = 'hidden';
    });

    closeDoctorModal.addEventListener('click', () => {
        doctorModal.classList.add('modal-hidden');
        document.body.style.overflow = 'auto';
    });

    closePatientModal.addEventListener('click', () => {
        patientModal.classList.add('modal-hidden');
        document.body.style.overflow = 'auto';
    });

    closeAppointmentModal.addEventListener('click', () => {
        appointmentModal.classList.add('modal-hidden');
        document.body.style.overflow = 'auto';
    });

    // Close modals when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === doctorModal) {
            doctorModal.classList.add('modal-hidden');
            document.body.style.overflow = 'auto';
        }
        if (e.target === patientModal) {
            patientModal.classList.add('modal-hidden');
            document.body.style.overflow = 'auto';
        }
        if (e.target === appointmentModal) {
            appointmentModal.classList.add('modal-hidden');
            document.body.style.overflow = 'auto';
        }
    });

    // Appointment booking steps
    const steps = ['step-1', 'step-2', 'step-3', 'step-4', 'step-5'];
    let currentStep = 0;

    const prevStepBtn = document.getElementById('prev-step');
    const nextStepBtn = document.getElementById('next-step');

    function showStep(stepIndex) {
        steps.forEach((step, index) => {
            const stepElement = document.getElementById(step);
            if (index === stepIndex) {
                stepElement.classList.remove('hidden');
            } else {
                stepElement.classList.add('hidden');
            }
        });

        // Update button visibility
        if (stepIndex === 0) {
            prevStepBtn.classList.add('hidden');
        } else {
            prevStepBtn.classList.remove('hidden');
        }

        if (stepIndex === steps.length - 1) {
            nextStepBtn.classList.add('hidden');
        } else {
            nextStepBtn.classList.remove('hidden');
        }
    }

    prevStepBtn.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    nextStepBtn.addEventListener('click', () => {
        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });

    // Service selection
    const serviceOptions = document.querySelectorAll('.service-option');
    serviceOptions.forEach(option => {
        option.addEventListener('click', () => {
            serviceOptions.forEach(opt => opt.classList.remove('border-blue-500', 'bg-blue-50'));
            option.classList.add('border-blue-500', 'bg-blue-50');
        });
    });

    // Doctor selection
    const doctorOptions = document.querySelectorAll('.doctor-option');
    doctorOptions.forEach(option => {
        option.addEventListener('click', () => {
            doctorOptions.forEach(opt => opt.classList.remove('border-blue-500', 'bg-blue-50'));
            option.classList.add('border-blue-500', 'bg-blue-50');
        });
    });

    // Date selection
    const calendarDays = document.querySelectorAll('.calendar-day:not(.disabled)');
    calendarDays.forEach(day => {
        day.addEventListener('click', () => {
            calendarDays.forEach(d => d.classList.remove('selected', 'bg-blue-100', 'text-blue-600',
                'font-medium'));
            day.classList.add('selected', 'bg-blue-100', 'text-blue-600', 'font-medium');
        });
    });

    // Time slot selection
    const timeSlots = document.querySelectorAll('.time-slot:not(.booked)');
    timeSlots.forEach(slot => {
        slot.addEventListener('click', () => {
            timeSlots.forEach(s => s.classList.remove('bg-blue-600', 'text-white', 'border-blue-600'));
            slot.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
        });
    });

    // Finish appointment
    const finishAppointmentBtn = document.getElementById('finish-appointment');
    finishAppointmentBtn.addEventListener('click', () => {
        appointmentModal.classList.add('modal-hidden');
        document.body.style.overflow = 'auto';
        // Reset to first step for next booking
        currentStep = 0;
        showStep(currentStep);
    });
 // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically send the form data to a server
            // For demo purposes, we'll just show the success modal
            document.getElementById('successModal').classList.remove('hidden');
            
            // Reset form
            this.reset();
        });
        
        function closeModal() {
            document.getElementById('successModal').classList.add('hidden');
        }
        
        // Initialize map (this is just a placeholder - in a real implementation you would use Google Maps or similar)
        function initMap() {
            // This would be replaced with actual map initialization code
            const mapElement = document.getElementById('hospitalMap');
            mapElement.innerHTML = `
                <div class="h-full w-full bg-gray-200 flex items-center justify-center">
                    <div class="text-center p-4">
                        <i class="fas fa-map-marker-alt text-4xl text-red-500 mb-2"></i>
                        <p class="font-semibold">Hôpital Saint-Vincent</p>
                        <p class="text-sm text-gray-600">123 Avenue de la Santé, 75015 Paris</p>
                    </div>
                </div>
            `;
        }
        
        // Initialize the map when the page loads
        window.onload = initMap;