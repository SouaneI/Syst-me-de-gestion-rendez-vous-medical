// Menu profil
    document.getElementById('profile-menu-btn').addEventListener('click', function() {
        document.getElementById('profile-menu').classList.toggle('hidden');
    });

    // Fermer le menu si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#profile-menu-btn') && !e.target.closest('#profile-menu')) {
            document.getElementById('profile-menu').classList.add('hidden');
        }
    });

    // Mettre à jour le statut d'un rendez-vous
    function updateAppointmentStatus(appointmentId, status) {
        if (confirm('Êtes-vous sûr de vouloir modifier le statut de ce rendez-vous ?')) {
            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('appointment_id', appointmentId);
            formData.append('status', status);

            fetch('appointment_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erreur : ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue');
                });
        }
    }

    // Voir les détails du patient
    function viewPatientDetails(patientId) {
        fetch(`patient_details.php?id=${patientId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('patient-details').innerHTML = html;
                document.getElementById('patient-modal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Impossible de charger les détails du patient');
            });
    }

    function closePatientModal() {
        document.getElementById('patient-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Filtrer les rendez-vous
    function filterAppointments() {
        const statusFilter = document.getElementById('status-filter').value;
        const dateFilter = document.getElementById('date-filter').value;
        const rows = document.querySelectorAll('.appointment-row');

        const today = new Date().toISOString().split('T')[0];
        const startOfWeek = new Date();
        startOfWeek.setDate(startOfWeek.getDate() - startOfWeek.getDay() + 1);
        const startOfMonth = new Date();
        startOfMonth.setDate(1);

        rows.forEach(row => {
            let showRow = true;

            // Filtrer par statut
            if (statusFilter && row.dataset.status !== statusFilter) {
                showRow = false;
            }

            // Filtrer par date
            if (dateFilter) {
                const rowDate = new Date(row.dataset.date);

                if (dateFilter === 'today' && row.dataset.date !== today) {
                    showRow = false;
                } else if (dateFilter === 'week' && rowDate < startOfWeek) {
                    showRow = false;
                } else if (dateFilter === 'month' && rowDate < startOfMonth) {
                    showRow = false;
                }
            }

            row.style.display = showRow ? '' : 'none';
        });
    }

    // Fermer la modal si on clique à l'extérieur
    document.getElementById('patient-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePatientModal();
        }
    });
    // Variables globales
    let selectedPatientId = null;

    // Fonctions pour Modal Nouveau Patient
    function openNewPatientModal() {
        document.getElementById('new-patient-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeNewPatientModal() {
        document.getElementById('new-patient-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        document.getElementById('new-patient-form').reset();
    }

    // Fonctions pour Modal Disponibilités
    function openAvailabilityModal() {
        document.getElementById('availability-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeAvailabilityModal() {
        document.getElementById('availability-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function addAbsence() {
        const form = document.getElementById('absence-form');
        const formData = new FormData(form);

        const start = formData.get('absence_start');
        const end = formData.get('absence_end');
        const reason = formData.get('absence_reason');

        if (!start || !end || !reason) {
            alert('Veuillez remplir tous les champs pour l\'absence');
            return;
        }

        const absencesList = document.getElementById('absences-list');
        const absenceDiv = document.createElement('div');
        absenceDiv.className = 'bg-red-50 border border-red-200 rounded-lg p-3 flex justify-between items-center';
        absenceDiv.innerHTML = `
        <div>
            <p class="text-sm font-medium text-red-800">${reason}</p>
            <p class="text-xs text-red-600">${formatDate(start)} - ${formatDate(end)}</p>
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
            <i class="fas fa-trash text-sm"></i>
        </button>
    `;

        absencesList.appendChild(absenceDiv);
        form.reset();
    }

    function saveAvailabilities() {
        // Récupérer les données du formulaire
        const formData = new FormData(document.getElementById('weekly-schedule-form'));

        // Simulation de sauvegarde - remplacez par votre logique
        /*
        fetch('save_availability.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Disponibilités sauvegardées avec succès !');
                closeAvailabilityModal();
            } else {
                alert('Erreur : ' + data.message);
            }
        });
        */

        alert('Disponibilités sauvegardées avec succès !');
        closeAvailabilityModal();
    }

    // Fonctions pour Modal Ordonnance
    function openPrescriptionModal() {
        document.getElementById('prescription-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setupPatientSearch();
    }

    function closePrescriptionModal() {
        document.getElementById('prescription-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        document.getElementById('prescription-form').reset();
        selectedPatientId = null;
        document.getElementById('selected-patient').innerHTML = 'Aucun patient sélectionné';
    }

    function setupPatientSearch() {
        const searchInput = document.getElementById('patient-search');
        const suggestions = document.getElementById('patient-suggestions');

        // Données d'exemple - remplacez par un appel à votre base de données
        const mockPatients = [{
                id: 1,
                name: 'Dupont Jean',
                email: 'jean.dupont@email.com'
            },
            {
                id: 2,
                name: 'Martin Marie',
                email: 'marie.martin@email.com'
            },
            {
                id: 3,
                name: 'Bernard Paul',
                email: 'paul.bernard@email.com'
            }
        ];

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            if (query.length < 2) {
                suggestions.classList.add('hidden');
                return;
            }

            const filtered = mockPatients.filter(patient =>
                patient.name.toLowerCase().includes(query) ||
                patient.email.toLowerCase().includes(query)
            );

            suggestions.innerHTML = '';
            if (filtered.length > 0) {
                filtered.forEach(patient => {
                    const div = document.createElement('div');
                    div.className =
                        'px-3 py-2 hover:bg-gray-100 cursor-pointer border-b last:border-b-0';
                    div.innerHTML = `
                    <p class="font-medium">${patient.name}</p>
                    <p class="text-sm text-gray-600">${patient.email}</p>
                `;
                    div.onclick = () => selectPatient(patient);
                    suggestions.appendChild(div);
                });
                suggestions.classList.remove('hidden');
            } else {
                suggestions.classList.add('hidden');
            }
        });
    }

    function selectPatient(patient) {
        selectedPatientId = patient.id;
        document.getElementById('selected-patient').innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-user text-green-600 mr-2"></i>
            <div>
                <p class="font-medium text-gray-800">${patient.name}</p>
                <p class="text-sm text-gray-600">${patient.email}</p>
            </div>
        </div>
    `;
        document.getElementById('patient-search').value = '';
        document.getElementById('patient-suggestions').classList.add('hidden');
    }

    function addMedication() {
        const medicationsList = document.getElementById('medications-list');
        const newMedication = document.createElement('div');
        newMedication.className = 'medication-item bg-blue-50 border border-blue-200 rounded-lg p-4';
        newMedication.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Médicament</label>
                <input type="text" name="medication_name[]" placeholder="Ex: Paracétamol" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dosage</label>
                <input type="text" name="medication_dosage[]" placeholder="Ex: 500mg" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                <select name="medication_frequency[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Sélectionnez</option>
                    <option value="1x/jour">1 fois par jour</option>
                    <option value="2x/jour">2 fois par jour</option>
                    <option value="3x/jour">3 fois par jour</option>
                    <option value="si_besoin">Si besoin</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Durée</label>
                <input type="text" name="medication_duration[]" placeholder="Ex: 7 jours" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
        </div>
        <div class="mt-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Instructions</label>
            <input type="text" name="medication_instructions[]" placeholder="Ex: À prendre après les repas" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
        </div>
        <button type="button" onclick="removeMedication(this)" 
                class="mt-2 text-red-600 hover:text-red-800 text-sm">
            <i class="fas fa-trash mr-1"></i>Supprimer
        </button>
    `;

        medicationsList.appendChild(newMedication);
    }

    function removeMedication(button) {
        button.closest('.medication-item').remove();
    }

    function previewPrescription() {
        if (!selectedPatientId) {
            alert('Veuillez sélectionner un patient');
            return;
        }

        // Ici vous ajouteriez la logique pour générer l'aperçu
        alert('Aperçu de l\'ordonnance (fonctionnalité à implémenter)');
    }

    // Gestionnaires d'événements pour les formulaires
    document.getElementById('new-patient-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        // Exemple d'appel AJAX (à adapter selon votre backend)
        /*
        fetch('add_patient.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Patient ajouté avec succès !');
                closeNewPatientModal();
                location.reload(); // Optionnel: recharger la page
            } else {
                alert('Erreur : ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue');
        });
        */

        // Simulation pour test
        alert('Patient ajouté avec succès ! (simulation)');
        closeNewPatientModal();
    });

    document.getElementById('prescription-form').addEventListener('submit', function(e) {
        e.preventDefault();

        if (!selectedPatientId) {
            alert('Veuillez sélectionner un patient');
            return;
        }

        const formData = new FormData(this);
        formData.append('patient_id', selectedPatientId);

        // Exemple d'appel AJAX (à adapter selon votre backend)
        /*
        fetch('create_prescription.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Ordonnance créée avec succès !');
                closePrescriptionModal();
            } else {
                alert('Erreur : ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue');
        });
        */

        // Simulation pour test
        alert('Ordonnance créée avec succès ! (simulation)');
        closePrescriptionModal();
    });

    // Fonction utilitaire pour formater les dates
    function formatDate(dateString) {
        const options = {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        };
        return new Date(dateString).toLocaleDateString('fr-FR', options);
    }

    // Fermer les modales en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (e.target.id === 'new-patient-modal') {
            closeNewPatientModal();
        }
        if (e.target.id === 'availability-modal') {
            closeAvailabilityModal();
        }
        if (e.target.id === 'prescription-modal') {
            closePrescriptionModal();
        }
    });

    // Gestion des touches Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeNewPatientModal();
            closeAvailabilityModal();
            closePrescriptionModal();
        }
    });
    