@extends('layouts.admin')

@section('title', $isFrench ? 'Nouvel Étudiant' : 'New Student')
@section('page-title', $isFrench ? 'Nouvel Étudiant' : 'New Student')

<style>
    .form-section {
        display: none;
    }
    .form-section.active {
        display: block;
    }
    .step-indicator {
        transition: all 0.3s ease;
    }
    .step-indicator.active {
        background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
        color: white;
    }
    .step-indicator.completed {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: white;
    }
    .step-label {
        transition: color 0.3s ease;
    }
    .step-label.active {
        color: #3B82F6;
        font-weight: 600;
    }
</style>

@section('page-content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Progress Steps -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="step-indicator active flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 font-bold" data-step="1">
                    1
                </div>
                <div class="hidden md:block w-16 h-1 bg-gray-200"></div>
                <div class="step-indicator flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 font-bold" data-step="2">
                    2
                </div>
                <div class="hidden md:block w-16 h-1 bg-gray-200"></div>
                <div class="step-indicator flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 font-bold" data-step="3">
                    3
                </div>
            </div>
            <div class="text-sm text-gray-600">
                <span id="current-step">1</span> {{ $isFrench ? 'sur' : 'of' }} 3
            </div>
        </div>
        <div class="mt-4 flex justify-between text-sm">
            <span class="step-label active" data-label="1">{{ $isFrench ? 'Informations personnelles' : 'Personal information' }}</span>
            <span class="step-label text-gray-500" data-label="2">{{ $isFrench ? 'Formation' : 'Training' }}</span>
            <span class="step-label text-gray-500" data-label="3">{{ $isFrench ? 'Finalisation' : 'Finalization' }}</span>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.etudiants.store') }}" enctype="multipart/form-data" class="space-y-6" id="student-form">
        @csrf
        
        <!-- Step 1: Personal Information -->
        <div class="form-section active bg-white rounded-xl shadow-sm p-6 border border-gray-100" data-section="1">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-user mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Informations Personnelles' : 'Personal Information' }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Nom' : 'Last Name' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nom" value="{{ old('nom') }}" data-step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Prénoms' : 'First Names' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="prenoms" value="{{ old('prenoms') }}" data-step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('prenoms')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Âge' : 'Age' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="age" value="{{ old('age') }}" min="16" max="65" data-step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('age')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Numéro de téléphone' : 'Phone Number' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="numero_telephone" value="{{ old('numero_telephone') }}" data-step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('numero_telephone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Localisation' : 'Location' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="localisation" value="{{ old('localisation') }}" data-step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('localisation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Niveau scolaire' : 'Education Level' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="niveau_scolaire" value="{{ old('niveau_scolaire') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('niveau_scolaire')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Code parrain (optionnel)' : 'Sponsor Code (optional)' }}
                    </label>
                    <input type="text" name="code_parrain" value="{{ old('code_parrain') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('code_parrain')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
        </div>

        <!-- Step 2: Training Information -->
        <div class="form-section bg-white rounded-xl shadow-sm p-6 border border-gray-100" data-section="2">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Informations de Formation' : 'Training Information' }}
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Entité ciblée' : 'Target Entity' }} <span class="text-red-500">*</span>
                    </label>
                    <select name="entite" id="entite" data-step="2" onchange="toggleFormFields()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ $isFrench ? 'Sélectionnez une entité' : 'Select an entity' }}</option>
                        <option value="centre_formation" {{ old('entite') === 'centre_formation' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Centre de Formation' : 'Training Center' }}
                        </option>
                        <option value="auto_ecole" {{ old('entite') === 'auto_ecole' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Auto-école' : 'Driving School' }}
                        </option>
                        <option value="cooperative" {{ old('entite') === 'cooperative' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Coopérative' : 'Cooperative' }}
                        </option>
                    </select>
                    @error('entite')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Centre Formation Fields -->
                <div id="centre-formation-fields" class="space-y-6" style="display: none;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Filière' : 'Field' }}
                            </label>
                            <select name="filiere" id="filiere" onchange="updateSousFiliere()"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Sélectionnez une filière' : 'Select a field' }}</option>
                                <option value="secretariat">{{ $isFrench ? 'Secrétariat' : 'Secretariat' }}</option>
                                <option value="audiovisuel">{{ $isFrench ? 'Audiovisuel' : 'Audiovisual' }}</option>
                                <option value="beaute">{{ $isFrench ? 'Beauté' : 'Beauty' }}</option>
                                <option value="digital">Digital</option>
                                <option value="gestion">{{ $isFrench ? 'Gestion' : 'Management' }}</option>
                                <option value="comptabilite">{{ $isFrench ? 'Comptabilité' : 'Accounting' }}</option>
                                <option value="commerce">{{ $isFrench ? 'Commerce' : 'Commerce' }}</option>
                                <option value="informatique">{{ $isFrench ? 'Informatique' : 'IT' }}</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Sous-filière (juste à titre de meilleur orientation)' : 'Sub-field (for informational purposes only, as the learner will follow the complete training of the sub-fields of their field)' }}
                            </label>
                            <select name="sous_filiere" id="sous_filiere"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Sélectionnez d\'abord une filière' : 'Select a field first' }}</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $isFrench ? 'Diplôme visé' : 'Target Diploma' }}
                        </label>
                        <select name="diplome"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">{{ $isFrench ? 'Sélectionnez un diplôme' : 'Select a diploma' }}</option>
                            <option value="aqp_3mois">AQP (3 mois)</option>
                            <option value="cqp_6mois">CQP (6 mois)</option>
                            <option value="dqp_12mois">DQP (12 mois)</option>
                            <option value="bts_24mois">BTS (24 mois)</option>
                        </select>
                    </div>
                </div>

                <!-- Auto-école Fields -->
                <div id="auto-ecole-fields" class="space-y-6" style="display: none;">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $isFrench ? 'Type de permis' : 'License Type' }}
                        </label>
                        <select name="type_permis"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">{{ $isFrench ? 'Sélectionnez un type de permis' : 'Select a license type' }}</option>
                            <option value="permis_a">{{ $isFrench ? 'Permis A (Moto)' : 'License A (Motorcycle)' }}</option>
                            <option value="permis_b">{{ $isFrench ? 'Permis B (Voiture)' : 'License B (Car)' }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Finalization -->
        <div class="form-section bg-white rounded-xl shadow-sm p-6 border border-gray-100" data-section="3">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-check-circle mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Finalisation' : 'Finalization' }}
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Notes administratives' : 'Administrative Notes' }}
                    </label>
                    <textarea name="notes_admin" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes_admin') }}</textarea>
                    @error('notes_admin')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $isFrench ? 'Date d\'inscription' : 'Registration Date' }}
                        </label>
                        <input type="date" name="date_inscription" value="{{ old('date_inscription', date('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('date_inscription')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $isFrench ? 'Statut initial' : 'Initial Status' }}
                        </label>
                        <select name="statut"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="en_attente" {{ old('statut', 'en_attente') === 'en_attente' ? 'selected' : '' }}>
                                {{ $isFrench ? 'En attente' : 'Pending' }}
                            </option>
                            <option value="valide" {{ old('statut') === 'valide' ? 'selected' : '' }}>
                                {{ $isFrench ? 'Validé' : 'Validated' }}
                            </option>
                        </select>
                        @error('statut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                        <div>
                            <h4 class="text-sm font-medium text-blue-900">
                                {{ $isFrench ? 'Information importante' : 'Important Information' }}
                            </h4>
                            <p class="text-sm text-blue-700 mt-1">
                                {{ $isFrench ? 'Une fois créé, l\'étudiant recevra un identifiant unique et pourra commencer son parcours de formation.' : 'Once created, the student will receive a unique identifier and can begin their training journey.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between">
                <button type="button" id="prev-btn" onclick="previousStep()" class="btn-outline" style="display: none;">
                    <i class="fas fa-arrow-left mr-2"></i>
                    {{ $isFrench ? 'Précédent' : 'Previous' }}
                </button>
                <div></div>
                <div class="space-x-3">
                    <button type="button" id="next-btn" onclick="nextStep()" class="btn-primary">
                        {{ $isFrench ? 'Suivant' : 'Next' }}
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                    <button type="submit" id="submit-btn" class="btn-secondary" style="display: none;">
                        <i class="fas fa-save mr-2"></i>
                        {{ $isFrench ? 'Créer l\'étudiant' : 'Create Student' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let currentStep = 1;
const totalSteps = 3;

// Sous-filières par filière
const sousFilieres = {
    'secretariat': [
        { value: 'bureautique', text: 'Bureautique' },
        { value: 'assistante_direction', text: 'Assistante de Direction' },
        { value: 'secretaire_comptable', text: 'Secrétaire Comptable' }
    ],
    'audiovisuel': [
        { value: 'infographie', text: 'Infographie' },
        { value: 'montage_video', text: 'Montage Vidéo' },
        { value: 'graphisme_2d_3d', text: 'Graphisme 2D/3D' }
    ],
    'beaute': [
        { value: 'esthetique_cosmetique', text: 'Esthétique & Cosmétique' },
        { value: 'decoration', text: 'Décoration' }
    ],
    'digital': [
        { value: 'marketing_digital', text: 'Marketing Digital' },
        { value: 'developpement_web_app', text: 'Développement Web & App' }
    ],
    'gestion': [
        { value: 'gestion_projets', text: 'Gestion de Projets' },
        { value: 'gestion_rh', text: 'Gestion RH' }
    ],
    'comptabilite': [
        { value: 'comptabilite_informatisee', text: 'Comptabilité Informatisée' },
        { value: 'comptabilite_gestion_entreprises', text: 'Comptabilité & Gestion d\'Entreprises' },
        { value: 'banque_finance', text: 'Banque & Finance' }
    ],
    'commerce': [
        { value: 'douane_transit', text: 'Douane & Transit' },
        { value: 'logistique_transport', text: 'Logistique & Transport' }
    ],
    'informatique': [
        { value: 'maintenance_informatique', text: 'Maintenance Informatique' },
        { value: 'reseau_informatique', text: 'Réseau Informatique' }
    ]
};

function toggleFormFields() {
    const entite = document.getElementById('entite').value;
    const centreFields = document.getElementById('centre-formation-fields');
    const autoFields = document.getElementById('auto-ecole-fields');
    
    // Hide all fields first
    centreFields.style.display = 'none';
    autoFields.style.display = 'none';
    
    // Show relevant fields
    if (entite === 'centre_formation') {
        centreFields.style.display = 'block';
    } else if (entite === 'auto_ecole') {
        autoFields.style.display = 'block';
    }
}

function updateSousFiliere() {
    const filiere = document.getElementById('filiere').value;
    const sousFiliereSelect = document.getElementById('sous_filiere');
    
    // Clear existing options
    sousFiliereSelect.innerHTML = '<option value="">{{ $isFrench ? "Sélectionnez une sous-filière" : "Select a sub-field" }}</option>';
    
    if (filiere && sousFilieres[filiere]) {
        sousFilieres[filiere].forEach(function(option) {
            const optionElement = document.createElement('option');
            optionElement.value = option.value;
            optionElement.textContent = option.text;
            sousFiliereSelect.appendChild(optionElement);
        });
    }
}

function nextStep() {
    if (currentStep < totalSteps) {
        // Validate current step
        if (validateStep(currentStep)) {
            // Hide current step
            document.querySelector(`[data-section="${currentStep}"]`).classList.remove('active');
            document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');
            document.querySelector(`[data-step="${currentStep}"]`).classList.add('completed');
            document.querySelector(`[data-label="${currentStep}"]`).classList.remove('active');
            
            // Show next step
            currentStep++;
            document.querySelector(`[data-section="${currentStep}"]`).classList.add('active');
            document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');
            document.querySelector(`[data-label="${currentStep}"]`).classList.add('active');
            document.getElementById('current-step').textContent = currentStep;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Update buttons
            updateButtons();
        }
    }
}

function previousStep() {
    if (currentStep > 1) {
        // Hide current step
        document.querySelector(`[data-section="${currentStep}"]`).classList.remove('active');
        document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');
        document.querySelector(`[data-label="${currentStep}"]`).classList.remove('active');
        
        // Show previous step
        currentStep--;
        document.querySelector(`[data-section="${currentStep}"]`).classList.add('active');
        document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');
        document.querySelector(`[data-step="${currentStep}"]`).classList.remove('completed');
        document.querySelector(`[data-label="${currentStep}"]`).classList.add('active');
        document.getElementById('current-step').textContent = currentStep;
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Update buttons
        updateButtons();
    }
}

function updateButtons() {
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    
    // Show/hide previous button
    prevBtn.style.display = currentStep > 1 ? 'block' : 'none';
    
    // Show/hide next/submit buttons
    if (currentStep === totalSteps) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'block';
    } else {
        nextBtn.style.display = 'block';
        submitBtn.style.display = 'none';
    }
}

function validateStep(step) {
    let isValid = true;
    const section = document.querySelector(`[data-section="${step}"]`);
    
    // Get only the required fields for this specific step
    const requiredFields = section.querySelectorAll(`[data-step="${step}"]`);
    
    let emptyFields = [];
    
    requiredFields.forEach(function(field) {
        // Check if field is visible and has a value
        const isVisible = field.offsetParent !== null;
        
        if (isVisible) {
            const value = field.value ? field.value.trim() : '';
            
            if (!value) {
                field.classList.add('border-red-500');
                emptyFields.push(field.name || 'champ');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        }
    });
    
    if (!isValid) {
        const isFrench = {{ $isFrench ? 'true' : 'false' }};
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: isFrench ? 'Champs requis' : 'Required Fields',
                text: isFrench ? 'Veuillez remplir tous les champs obligatoires marqués d\'une étoile rouge (*).' : 'Please fill in all required fields marked with a red asterisk (*).',
                confirmButtonColor: '#3B82F6'
            });
        } else {
            alert(isFrench ? 'Veuillez remplir tous les champs obligatoires.' : 'Please fill in all required fields.');
        }
    }
    
    return isValid;
}

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    toggleFormFields();
    updateButtons();
    
    // Set initial entite value if exists
    const entiteValue = '{{ old("entite") }}';
    if (entiteValue) {
        document.getElementById('entite').value = entiteValue;
        toggleFormFields();
        
        // Set filiere and update sous-filiere
        const filiereValue = '{{ old("filiere") }}';
        if (filiereValue) {
            document.getElementById('filiere').value = filiereValue;
            updateSousFiliere();
            
            // Set sous-filiere
            const sousFiliereValue = '{{ old("sous_filiere") }}';
            if (sousFiliereValue) {
                setTimeout(() => {
                    document.getElementById('sous_filiere').value = sousFiliereValue;
                }, 100);
            }
        }
    }
    
    // Add input event listeners to remove red border on input
    const allInputs = document.querySelectorAll('input[data-step], select[data-step], textarea');
    allInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.classList.remove('border-red-500');
        });
        
        input.addEventListener('change', function() {
            this.classList.remove('border-red-500');
        });
    });
});
</script>
@endsection