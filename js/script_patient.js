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

    // Modal de rendez-vous
    function openAppointmentModal() {
        document.getElementById('appointment-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeAppointmentModal() {
        document.getElementById('appointment-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        document.getElementById('appointment-form').reset();
    }

    // Filtrer les médecins par spécialité
    function filterDoctors() {
        const specialitySelect = document.getElementById('speciality-select');
        const doctorSelect = document.getElementById('doctor-select');
        const selectedSpeciality = specialitySelect.value;

        // Reset doctor selection
        doctorSelect.innerHTML = '<option value="">Sélectionnez un médecin</option>';

        // Get all doctor options
        const allDoctors = window.allDoctors || [];

        allDoctors.forEach(doctor => {
            if (!selectedSpeciality || doctor.speciality === selectedSpeciality) {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = `Dr. ${doctor.first_name} ${doctor.last_name} - ${doctor.speciality}`;
                doctorSelect.appendChild(option);
            }
        });
    }

    // Soumission du formulaire de rendez-vous
    document.getElementById('appointment-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('action', 'create_appointment');
        formData.append('doctor_id', document.getElementById('doctor-select').value);
        formData.append('appointment_date', document.getElementById('appointment-date').value);
        formData.append('appointment_time', document.getElementById('appointment-time').value);
        formData.append('reason', document.getElementById('appointment-reason').value);

        fetch('appointment_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Rendez-vous créé avec succès !');
                    location.reload();
                } else {
                    alert('Erreur : ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue');
            });
    });

    // Fermer la modal si on clique à l'extérieur
    document.getElementById('appointment-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAppointmentModal();
        }
    });
    // Gestion du modal de rendez-vous
function openAppointmentModal() {
    document.getElementById('appointment-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAppointmentModal() {
    document.getElementById('appointment-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('appointment-form').reset();
}

// Filtrer les médecins par spécialité
function filterDoctors() {
    const specialitySelect = document.getElementById('speciality-select');
    const doctorSelect = document.getElementById('doctor-select');
    const selectedSpeciality = specialitySelect.value;
    
    // Réinitialiser la sélection du médecin
    doctorSelect.value = '';
    
    // Afficher/masquer les options selon la spécialité sélectionnée
    Array.from(doctorSelect.options).forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
            return;
        }
        
        const doctorSpeciality = option.getAttribute('data-speciality');
        if (selectedSpeciality === '' || doctorSpeciality === selectedSpeciality) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}

// **NOUVELLE FONCTIONNALITÉ : Gestion du filtre des rendez-vous**
function filterAppointments() {
    const filterSelect = document.querySelector('select[class*="px-3 py-2 border"]');
    const appointmentRows = document.querySelectorAll('tbody tr');
    
    if (!filterSelect) return;
    
    filterSelect.addEventListener('change', function() {
        const selectedStatus = this.value.toLowerCase();
        
        appointmentRows.forEach(row => {
            const statusElement = row.querySelector('span[class*="inline-block"]');
            if (!statusElement) return;
            
            const statusText = statusElement.textContent.toLowerCase().trim();
            
            // Mapping des statuts français vers les valeurs de filtre
            const statusMapping = {
                'en attente': 'en attente',
                'confirmé': 'confirmé',
                'terminé': 'terminé',
                'annulé': 'annulé',
                'pending': 'en attente',
                'confirmed': 'confirmé',
                'completed': 'terminé',
                'cancelled': 'annulé'
            };
            
            const normalizedStatus = statusMapping[statusText] || statusText;
            
            if (selectedStatus === 'tous les statuts' || selectedStatus === '' || 
                normalizedStatus === selectedStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        // Afficher un message si aucun rendez-vous ne correspond au filtre
        const visibleRows = Array.from(appointmentRows).filter(row => 
            row.style.display !== 'none'
        );
        
        showNoResultsMessage(visibleRows.length === 0);
    });
}

// Afficher/masquer le message "Aucun résultat"
function showNoResultsMessage(show) {
    let noResultsMessage = document.getElementById('no-results-message');
    
    if (show && !noResultsMessage) {
        const tbody = document.querySelector('tbody');
        noResultsMessage = document.createElement('tr');
        noResultsMessage.id = 'no-results-message';
        noResultsMessage.innerHTML = `
            <td colspan="4" class="py-8 text-center text-gray-500">
                <i class="fas fa-search text-4xl mb-3"></i>
                <p>Aucun rendez-vous ne correspond à ce filtre</p>
            </td>
        `;
        tbody.appendChild(noResultsMessage);
    } else if (!show && noResultsMessage) {
        noResultsMessage.remove();
    }
}

// **NOUVELLE FONCTIONNALITÉ : Gestion de l'annulation des rendez-vous**
function setupCancelButtons() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('button[class*="text-red-600"]') && 
            e.target.closest('button').innerHTML.includes('Annuler')) {
            
            const button = e.target.closest('button');
            const row = button.closest('tr');
            
            if (row) {
                showCancelConfirmation(row, button);
            }
        }
    });
}

// Afficher la confirmation d'annulation
function showCancelConfirmation(row, button) {
    // Récupérer les informations du rendez-vous
    const doctorName = row.querySelector('td:first-child p:first-child').textContent.trim();
    const appointmentDate = row.querySelector('td:nth-child(2) p:first-child').textContent.trim();
    const appointmentTime = row.querySelector('td:nth-child(2) p:nth-child(2)').textContent.trim();
    
    // Créer et afficher le modal de confirmation
    const modal = createCancelModal(doctorName, appointmentDate, appointmentTime);
    document.body.appendChild(modal);
    
    // Gérer les actions du modal
    const confirmBtn = modal.querySelector('#confirm-cancel');
    const cancelBtn = modal.querySelector('#close-cancel-modal');
    
    confirmBtn.onclick = () => {
        cancelAppointment(row);
        modal.remove();
    };
    
    cancelBtn.onclick = () => modal.remove();
    
    // Fermer en cliquant à l'extérieur
    modal.onclick = (e) => {
        if (e.target === modal) modal.remove();
    };
}

// Créer le modal de confirmation d'annulation
function createCancelModal(doctor, date, time) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    Confirmer l'annulation
                </h3>
                <div class="text-sm text-gray-500 mb-6">
                    <p class="mb-2">Vous êtes sur le point d'annuler votre rendez-vous avec :</p>
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <p class="font-medium">${doctor}</p>
                        <p>${date} à ${time}</p>
                    </div>
                </div>
            </div>
            <div class="flex space-x-4">
                <button id="close-cancel-modal" 
                        class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-400 transition">
                    Garder le RDV
                </button>
                <button id="confirm-cancel" 
                        class="flex-1 bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Annuler le RDV
                </button>
            </div>
        </div>
    `;
    return modal;
}

// Annuler effectivement le rendez-vous
function cancelAppointment(row) {
    // Récupérer l'ID du rendez-vous (vous devrez l'ajouter comme data-attribute dans le PHP)
    const appointmentId = row.dataset.appointmentId;
    
    // Simulation de l'annulation (remplacez par un appel AJAX réel)
    simulateCancelAppointment(row);
    
    // TODO: Remplacer par un vrai appel AJAX
    /*
    fetch('cancel_appointment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ appointment_id: appointmentId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateAppointmentStatus(row, 'cancelled');
            showSuccessMessage('Rendez-vous annulé avec succès');
        } else {
            showErrorMessage('Erreur lors de l\'annulation');
        }
    })
    .catch(error => {
        showErrorMessage('Erreur de connexion');
    });
    */
}

// Simulation de l'annulation (pour démonstration)
function simulateCancelAppointment(row) {
    // Mettre à jour le statut visuellement
    const statusElement = row.querySelector('span[class*="inline-block"]');
    statusElement.className = 'inline-block px-3 py-1 text-sm rounded-full bg-red-100 text-red-800';
    statusElement.textContent = 'Annulé';
    
    // Supprimer les boutons d'action
    const actionsCell = row.querySelector('td:last-child');
    actionsCell.innerHTML = `
        <button class="text-blue-600 hover:text-blue-800 text-sm">
            <i class="fas fa-eye mr-1"></i>Voir
        </button>
    `;
    
    // Afficher un message de succès
    showSuccessMessage('Rendez-vous annulé avec succès');
    
    // Mettre à jour les statistiques
    updateStatistics();
}

// Afficher un message de succès
function showSuccessMessage(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Suppression automatique après 3 secondes
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Afficher un message d'erreur
function showErrorMessage(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Mettre à jour les statistiques après annulation
function updateStatistics() {
    // Compter les rendez-vous à venir non annulés
    const upcomingCount = document.querySelectorAll('tbody tr').length - 
                         document.querySelectorAll('span:contains("Annulé")').length;
    
    // Mettre à jour l'affichage (simplifié)
    const upcomingElement = document.querySelector('.border-green-500 h3');
    if (upcomingElement) {
        const currentCount = parseInt(upcomingElement.textContent);
        upcomingElement.textContent = Math.max(0, currentCount - 1);
    }
}

// Gestion du formulaire de rendez-vous
document.getElementById('appointment-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Récupérer les données du formulaire
    const formData = {
        doctor_id: document.getElementById('doctor-select').value,
        appointment_date: document.getElementById('appointment-date').value,
        appointment_time: document.getElementById('appointment-time').value,
        reason: document.getElementById('appointment-reason').value
    };
    
    // Validation simple
    if (!formData.doctor_id || !formData.appointment_date || !formData.appointment_time) {
        showErrorMessage('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Simulation de création de rendez-vous
    simulateCreateAppointment(formData);
});

// Simulation de création de rendez-vous
function simulateCreateAppointment(formData) {
    // Fermer le modal
    closeAppointmentModal();
    
    // Afficher un message de succès
    showSuccessMessage('Rendez-vous créé avec succès ! En attente de confirmation.');
    
    // Recharger la page après 2 secondes (en production, vous ajouteriez la nouvelle ligne dynamiquement)
    setTimeout(() => {
        window.location.reload();
    }, 2000);
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    filterAppointments();
    setupCancelButtons();
    
    // Fermer le modal en appuyant sur Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('appointment-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeAppointmentModal();
            }
        }
    });
});