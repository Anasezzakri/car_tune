// DONNÉES SIMULÉES (Normalement, proviendraient d'une base de données)

// Charger les données depuis localStorage ou utiliser les données par défaut
function loadStoredData() {
    const stored = localStorage.getItem('adminPanelData');
    return stored ? JSON.parse(stored) : {
        users: [
            { id: '001', name: 'Mohammed El Amrani', email: 'mohammed@example.com', country: 'Maroc', vehicles: 2, status: 'Actif', registration: '15 Jan 2024' },
            { id: '002', name: 'Fatima Zahra', email: 'fatima@example.com', country: 'Maroc', vehicles: 1, status: 'Actif', registration: '12 Jan 2024' },
            { id: '003', name: 'Rania Elmrabet', email: 'Raniael67@example.com', country: 'Maroc', vehicles: 1, status: 'Actif', registration: '15 Jan 2024' },
            { id: '004', name: 'Anvs Oumass', email: 'Anvs55@example.com', country: 'Maroc', vehicles: 3, status: 'Actif', registration: '15 Jan 2024' }
        ],
        vehicles: [
            { id: 'V001', owner: 'Mohammed El Amrani', brand: 'Toyota', model: 'Corolla', year: '2020', plate: '12345-A-67', type: 'Essence', ownerId: '001' },
            { id: 'V002', owner: 'Fatima Zahra', brand: 'Renault', model: 'Clio', year: '2019', plate: '54321-B-98', type: 'Diesel', ownerId: '002' },
            { id: 'V003', owner: 'Anvs Oumass', brand: 'BMW', model: 'X5', year: '2021', plate: '11111-C-22', type: 'Essence', ownerId: '004' }
        ],
        operations: [
            { id: 'OP156', user: 'Mohammed El Amrani', vehicle: 'Toyota Corolla', type: 'Carburant', amount: '450 MAD', date: '25 Déc 2024', status: 'Validé' },
            { id: 'OP157', user: 'Fatima Zahra', vehicle: 'Renault Clio', type: 'Maintenance', amount: '250 MAD', date: '24 Déc 2024', status: 'Validé' },
            { id: 'OP158', user: 'Anvs Oumass', vehicle: 'BMW X5', type: 'Carburant', amount: '600 MAD', date: '23 Déc 2024', status: 'En attente' }
        ]
    };
}

// Initialiser les données
let adminData = loadStoredData();
let usersData = adminData.users;
let vehiclesData = adminData.vehicles;
let operationsData = adminData.operations;

// Sauvegarder les données dans localStorage
function saveData() {
    localStorage.setItem('adminPanelData', JSON.stringify({
        users: usersData,
        vehicles: vehiclesData,
        operations: operationsData
    }));
}

// FONCTIONS POUR GÉRER LES ONGLETS

function showTab(tabName) {
    const contents = document.querySelectorAll('.tab-content');
    const btns = document.querySelectorAll('.tab-btn');
    
    contents.forEach(content => content.classList.remove('active'));
    btns.forEach(btn => btn.classList.remove('active'));
    
    document.getElementById('tab-' + tabName).classList.add('active');
    event.currentTarget.classList.add('active');
}

function logout() {
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
        window.location.href = 'auth.html';
    }
}

// FONCTIONS POUR LE BOUTON "VOIR"

function viewUser(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user) {
        showNotification('❌ Utilisateur non trouvé', 'error');
        return;
    }
    
    const userVehicles = vehiclesData.filter(v => v.ownerId === userId);
    
    const modalContent = `
        <div class="modal-header">
            <h2>👤 Détails de l'Utilisateur</h2>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">ID:</span>
                <span class="detail-value">#${user.id}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Nom:</span>
                <span class="detail-value">${user.name}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Email:</span>
                <span class="detail-value"><a href="mailto:${user.email}" style="color: #0084ff; text-decoration: none;">${user.email}</a></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Pays:</span>
                <span class="detail-value">🇲🇦 ${user.country}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Nombre de véhicules:</span>
                <span class="detail-value">${userVehicles.length}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Statut:</span>
                <span class="detail-value"><span class="badge ${user.status.toLowerCase()}">${user.status}</span></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Date d'inscription:</span>
                <span class="detail-value">📅 ${user.registration}</span>
            </div>
        </div>
        ${userVehicles.length > 0 ? `
            <div class="vehicles-section">
                <h3>🚗 Véhicules (${userVehicles.length})</h3>
                <div class="vehicles-list">
                    ${userVehicles.map(v => `
                        <div class="vehicle-item">
                            <strong>${v.brand} ${v.model}</strong> (${v.year}) - ${v.plate}
                        </div>
                    `).join('')}
                </div>
            </div>
        ` : '<p style="color: #6C757D; text-align: center;">Cet utilisateur n\'a pas de véhicules</p>'}
    `;
    
    showModal(modalContent);
}

function viewVehicle(vehicleId) {
    const vehicle = vehiclesData.find(v => v.id === vehicleId);
    if (!vehicle) {
        showNotification('❌ Véhicule non trouvé', 'error');
        return;
    }
    
    const modalContent = `
        <div class="modal-header">
            <h2>🚗 Détails du Véhicule</h2>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">ID:</span>
                <span class="detail-value">#${vehicle.id}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Propriétaire:</span>
                <span class="detail-value">${vehicle.owner}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Marque:</span>
                <span class="detail-value">${vehicle.brand}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Modèle:</span>
                <span class="detail-value">${vehicle.model}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Année:</span>
                <span class="detail-value">${vehicle.year}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Immatriculation:</span>
                <span class="detail-value">📋 ${vehicle.plate}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Type de carburant:</span>
                <span class="detail-value">⛽ ${vehicle.type}</span>
            </div>
        </div>
    `;
    
    showModal(modalContent);
}

function viewOperation(operationId) {
    const operation = operationsData.find(o => o.id === operationId);
    if (!operation) {
        showNotification('❌ Opération non trouvée', 'error');
        return;
    }
    
    const modalContent = `
        <div class="modal-header">
            <h2>💰 Détails de l'Opération</h2>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">ID Opération:</span>
                <span class="detail-value">#${operation.id}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Utilisateur:</span>
                <span class="detail-value">${operation.user}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Véhicule:</span>
                <span class="detail-value">🚗 ${operation.vehicle}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Type d'opération:</span>
                <span class="detail-value">${operation.type}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Montant:</span>
                <span class="detail-value" style="color: #28a745; font-weight: bold;">${operation.amount}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Date:</span>
                <span class="detail-value">📅 ${operation.date}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Statut:</span>
                <span class="detail-value"><span class="badge ${operation.status.toLowerCase().replace(' ', '')}">${operation.status}</span></span>
            </div>
        </div>
    `;
    
    showModal(modalContent);
}

// FONCTIONS POUR LE BOUTON "MODIFIER"

function editUser(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user) {
        alert('Utilisateur non trouvé');
        return;
    }
    
    const modalContent = `
        <h2>✏️ Modifier l'Utilisateur</h2>
        <form id="editUserForm" class="edit-form">
            <div class="form-group">
                <label>Nom complet:</label>
                <input type="text" id="edit-name" value="${user.name}" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="edit-email" value="${user.email}" required>
            </div>
            <div class="form-group">
                <label>Pays:</label>
                <input type="text" id="edit-country" value="${user.country}" required>
            </div>
            <div class="form-group">
                <label>Nombre de véhicules:</label>
                <input type="number" id="edit-vehicles" value="${user.vehicles}" min="0" required>
            </div>
            <div class="form-group">
                <label>Statut:</label>
                <select id="edit-status">
                    <option value="Actif" ${user.status === 'Actif' ? 'selected' : ''}>Actif</option>
                    <option value="Inactif" ${user.status === 'Inactif' ? 'selected' : ''}>Inactif</option>
                    <option value="Suspendu" ${user.status === 'Suspendu' ? 'selected' : ''}>Suspendu</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Sauvegarder</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">❌ Annuler</button>
            </div>
        </form>
    `;
    
    showModal(modalContent);
    
    // Gérer la soumission du formulaire
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        user.name = document.getElementById('edit-name').value;
        user.email = document.getElementById('edit-email').value;
        user.country = document.getElementById('edit-country').value;
        user.vehicles = parseInt(document.getElementById('edit-vehicles').value);
        user.status = document.getElementById('edit-status').value;
        
        // Sauvegarder et rafraîchir le tableau
        saveData();
        renderUsersTable();
        closeModal();
        
        // Afficher une notification de succès
        showNotification('✅ Utilisateur modifié avec succès!', 'success');
    });
}

function editVehicle(vehicleId) {
    const vehicle = vehiclesData.find(v => v.id === vehicleId);
    if (!vehicle) {
        alert('Véhicule non trouvé');
        return;
    }
    
    const modalContent = `
        <h2>✏️ Modifier le Véhicule</h2>
        <form id="editVehicleForm" class="edit-form">
            <div class="form-group">
                <label>Marque:</label>
                <input type="text" id="edit-brand" value="${vehicle.brand}" required>
            </div>
            <div class="form-group">
                <label>Modèle:</label>
                <input type="text" id="edit-model" value="${vehicle.model}" required>
            </div>
            <div class="form-group">
                <label>Année:</label>
                <input type="number" id="edit-year" value="${vehicle.year}" min="1900" max="2030" required>
            </div>
            <div class="form-group">
                <label>Immatriculation:</label>
                <input type="text" id="edit-plate" value="${vehicle.plate}" required>
            </div>
            <div class="form-group">
                <label>Type:</label>
                <select id="edit-type">
                    <option value="Essence" ${vehicle.type === 'Essence' ? 'selected' : ''}>Essence</option>
                    <option value="Diesel" ${vehicle.type === 'Diesel' ? 'selected' : ''}>Diesel</option>
                    <option value="Électrique" ${vehicle.type === 'Électrique' ? 'selected' : ''}>Électrique</option>
                    <option value="Hybride" ${vehicle.type === 'Hybride' ? 'selected' : ''}>Hybride</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Sauvegarder</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">❌ Annuler</button>
            </div>
        </form>
    `;
    
    showModal(modalContent);
    
    // Gérer la soumission du formulaire
    document.getElementById('editVehicleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        vehicle.brand = document.getElementById('edit-brand').value;
        vehicle.model = document.getElementById('edit-model').value;
        vehicle.year = document.getElementById('edit-year').value;
        vehicle.plate = document.getElementById('edit-plate').value;
        vehicle.type = document.getElementById('edit-type').value;
        
        // Sauvegarder les données et rafraîchir le tableau
        saveData();
        renderVehiclesTable();
        closeModal();
        
        showNotification('✅ Véhicule modifié avec succès!', 'success');
    });
}

function editOperation(operationId) {
    const operation = operationsData.find(o => o.id === operationId);
    if (!operation) {
        showNotification('Opération non trouvée', 'error');
        return;
    }
    
    const modalContent = `
        <div class="modal-header">
            <h2>✏️ Modifier l'Opération</h2>
        </div>
        <form id="editOperationForm" class="edit-form">
            <div class="form-group">
                <label for="edit-op-type">📝 Type d'opération:</label>
                <select id="edit-op-type" required>
                    <option value="Carburant" ${operation.type === 'Carburant' ? 'selected' : ''}>⛽ Carburant</option>
                    <option value="Maintenance" ${operation.type === 'Maintenance' ? 'selected' : ''}>🔧 Maintenance</option>
                    <option value="Réparation" ${operation.type === 'Réparation' ? 'selected' : ''}>🛠️ Réparation</option>
                    <option value="Assurance" ${operation.type === 'Assurance' ? 'selected' : ''}>📋 Assurance</option>
                    <option value="Autre" ${operation.type === 'Autre' ? 'selected' : ''}>📌 Autre</option>
                </select>
            </div>
            <div class="form-group">
                <label for="edit-op-amount">💰 Montant (MAD):</label>
                <input type="number" id="edit-op-amount" value="${operation.amount.replace(' MAD', '')}" required min="0" step="0.01">
            </div>
            <div class="form-group">
                <label for="edit-op-status">🔔 Statut:</label>
                <select id="edit-op-status" required>
                    <option value="En attente" ${operation.status === 'En attente' ? 'selected' : ''}>⏳ En attente</option>
                    <option value="Validé" ${operation.status === 'Validé' ? 'selected' : ''}>✅ Validé</option>
                    <option value="Rejeté" ${operation.status === 'Rejeté' ? 'selected' : ''}>❌ Rejeté</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Sauvegarder</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">❌ Annuler</button>
            </div>
        </form>
    `;
    
    showModal(modalContent);
    
    document.getElementById('editOperationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const amount = parseFloat(document.getElementById('edit-op-amount').value);
        
        if (amount < 0) {
            showNotification('❌ Le montant ne peut pas être négatif', 'error');
            return;
        }
        
        operation.type = document.getElementById('edit-op-type').value;
        operation.amount = amount + ' MAD';
        operation.status = document.getElementById('edit-op-status').value;
        
        saveData();
        renderOperationsTable();
        closeModal();
        showNotification('✅ Opération modifiée avec succès!', 'success');
    });
}

// FONCTIONS POUR LE BOUTON "SUPPRIMER"

function deleteUser(userId) {
    const user = usersData.find(u => u.id === userId);
    if (!user) {
        showNotification('Utilisateur non trouvé', 'error');
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'utilisateur "${user.name}" ?\n\nCette action est irréversible!`)) {
        usersData = usersData.filter(u => u.id !== userId);
        saveData();
        renderUsersTable();
        showNotification('Utilisateur supprimé avec succès!', 'success');
    }
}

function deleteVehicle(vehicleId) {
    const vehicle = vehiclesData.find(v => v.id === vehicleId);
    if (!vehicle) {
        showNotification('Véhicule non trouvé', 'error');
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer le véhicule "${vehicle.brand} ${vehicle.model}" ?\n\nCette action est irréversible!`)) {
        vehiclesData = vehiclesData.filter(v => v.id !== vehicleId);
        saveData();
        renderVehiclesTable();
        showNotification('Véhicule supprimé avec succès!', 'success');
    }
}

function deleteOperation(operationId) {
    const operation = operationsData.find(o => o.id === operationId);
    if (!operation) {
        showNotification('Opération non trouvée', 'error');
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'opération #${operation.id} ?\n\nCette action est irréversible!`)) {
        operationsData = operationsData.filter(o => o.id !== operationId);
        saveData();
        renderOperationsTable();
        showNotification('Opération supprimée avec succès!', 'success');
    }
}

// FONCTIONS POUR LA MODALE

function showModal(content) {
    const modal = document.getElementById('adminModal');
    const modalBody = document.getElementById('modalBody');
    
    modalBody.innerHTML = content;
    modal.style.display = 'flex';
    
    // Animation d'entrée
    setTimeout(() => {
        modal.querySelector('.modal-content').style.transform = 'scale(1)';
        modal.querySelector('.modal-content').style.opacity = '1';
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('adminModal');
    const modalContent = modal.querySelector('.modal-content');
    
    // Animation de sortie
    modalContent.style.transform = 'scale(0.9)';
    modalContent.style.opacity = '0';
    
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

// Fermer la modale en cliquant à l'extérieur
window.onclick = function(event) {
    const modal = document.getElementById('adminModal');
    if (event.target === modal) {
        closeModal();
    }
}

// FONCTIONS POUR RAFRAÎCHIR LES TABLEAUX

function renderUsersTable(filterText = '') {
    const tbody = document.querySelector('#tab-users tbody');
    if (!tbody) return;
    
    let filteredUsers = usersData;
    if (filterText) {
        filteredUsers = usersData.filter(user => 
            user.name.toLowerCase().includes(filterText.toLowerCase()) ||
            user.email.toLowerCase().includes(filterText.toLowerCase()) ||
            user.country.toLowerCase().includes(filterText.toLowerCase())
        );
    }
    
    if (filteredUsers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 20px; color: #6C757D;">Aucun utilisateur trouvé</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredUsers.map(user => `
        <tr>
            <td>#${user.id}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>${user.country}</td>
            <td>${user.vehicles}</td>
            <td><span class="badge ${user.status.toLowerCase()}">${user.status}</span></td>
            <td>${user.registration}</td>
            <td>
                <div class="action-btns">
                    <button class="btn-action btn-view" onclick="viewUser('${user.id}')" title="Voir les détails">Voir</button>
                    <button class="btn-action btn-edit" onclick="editUser('${user.id}')" title="Modifier">Modifier</button>
                    <button class="btn-action btn-delete" onclick="deleteUser('${user.id}')" title="Supprimer">Supprimer</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderVehiclesTable(filterText = '') {
    const tbody = document.querySelector('#tab-vehicles tbody');
    if (!tbody) return;
    
    let filteredVehicles = vehiclesData;
    if (filterText) {
        filteredVehicles = vehiclesData.filter(vehicle => 
            vehicle.owner.toLowerCase().includes(filterText.toLowerCase()) ||
            vehicle.brand.toLowerCase().includes(filterText.toLowerCase()) ||
            vehicle.model.toLowerCase().includes(filterText.toLowerCase()) ||
            vehicle.plate.toLowerCase().includes(filterText.toLowerCase())
        );
    }
    
    if (filteredVehicles.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 20px; color: #6C757D;">Aucun véhicule trouvé</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredVehicles.map(vehicle => `
        <tr>
            <td>#${vehicle.id}</td>
            <td>${vehicle.owner}</td>
            <td>${vehicle.brand}</td>
            <td>${vehicle.model}</td>
            <td>${vehicle.year}</td>
            <td>${vehicle.plate}</td>
            <td>${vehicle.type}</td>
            <td>
                <div class="action-btns">
                    <button class="btn-action btn-view" onclick="viewVehicle('${vehicle.id}')" title="Voir les détails">Voir</button>
                    <button class="btn-action btn-edit" onclick="editVehicle('${vehicle.id}')" title="Modifier">Modifier</button>
                    <button class="btn-action btn-delete" onclick="deleteVehicle('${vehicle.id}')" title="Supprimer">Supprimer</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderOperationsTable(filterText = '') {
    const tbody = document.querySelector('#tab-operations tbody');
    if (!tbody) return;
    
    let filteredOps = operationsData;
    if (filterText) {
        filteredOps = operationsData.filter(op =>
            op.user.toLowerCase().includes(filterText.toLowerCase()) ||
            op.vehicle.toLowerCase().includes(filterText.toLowerCase()) ||
            op.type.toLowerCase().includes(filterText.toLowerCase())
        );
    }
    
    if (filteredOps.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 20px; color: #6C757D;">Aucune opération trouvée</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredOps.map(op => `
        <tr>
            <td>#${op.id}</td>
            <td>${op.user}</td>
            <td>${op.vehicle}</td>
            <td>${op.type}</td>
            <td style="color: #28a745; font-weight: bold;">${op.amount}</td>
            <td>${op.date}</td>
            <td><span class="badge ${op.status.toLowerCase().replace(' ', '')}">${op.status}</span></td>
            <td>
                <div class="action-btns">
                    <button class="btn-action btn-view" onclick="viewOperation('${op.id}')" title="Voir les détails">Voir</button>
                    <button class="btn-action btn-edit" onclick="editOperation('${op.id}')" title="Modifier">Modifier</button>
                    <button class="btn-action btn-delete" onclick="deleteOperation('${op.id}')" title="Supprimer">Supprimer</button>
                </div>
            </td>
        </tr>
    `).join('');
}

// SYSTÈME DE NOTIFICATIONS

function showNotification(message, type = 'success', duration = 3000) {
    // Créer l'élément de notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div style="display: flex; align-items: center; gap: 10px;">
            <span>${type === 'success' ? '✅' : '❌'}</span>
            <span>${message}</span>
        </div>
    `;
    
    // Ajouter au body
    document.body.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => {
        notification.style.right = '20px';
        notification.style.opacity = '1';
    }, 10);
    
    // Supprimer après le délai
    setTimeout(() => {
        notification.style.right = '-400px';
        notification.style.opacity = '0';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, duration);
}

// INITIALISATION AU CHARGEMENT DE LA PAGE

document.addEventListener('DOMContentLoaded', function() {
    // Rendre les tableaux initiaux
    renderUsersTable();
    renderVehiclesTable();
    renderOperationsTable();
    
    // Configurer les recherches
    setupSearch();
    
    // Ajouter un message de bienvenue
    console.log('🎉 Admin panel chargé avec succès!');
    showNotification('Admin panel loaded successfully!', 'success', 2000);
});

// FONCTION DE RECHERCHE

function setupSearch() {
    // Recherche dans Utilisateurs
    const userSearch = document.querySelector('#tab-users .search-input');
    if (userSearch) {
        userSearch.addEventListener('input', function(e) {
            renderUsersTable(e.target.value);
        });
    }
    
    // Recherche dans Véhicules
    const vehicleSearch = document.querySelector('#tab-vehicles .search-input');
    if (vehicleSearch) {
        vehicleSearch.addEventListener('input', function(e) {
            renderVehiclesTable(e.target.value);
        });
    }
    
    // Recherche dans Opérations
    const operationSearch = document.querySelector('#tab-operations .search-input');
    if (operationSearch) {
        operationSearch.addEventListener('input', function(e) {
            renderOperationsTable(e.target.value);
        });
    }
}

// دوال الخروج والتنقل

function logoutAdmin() {
    if (superAdminAuth) {
        superAdminAuth.logout();
    } else {
        localStorage.removeItem('superAdminSession');
        window.location.href = 'super-admin-login.html';
    }
}

function confirmGoHome() {
    if (confirm('Voulez-vous vraiment quitter le panel admin et revenir à l\'accueil?')) {
        window.location.href = 'index.html';
    }
}

// Fermer la modale avec la touche Échap
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
