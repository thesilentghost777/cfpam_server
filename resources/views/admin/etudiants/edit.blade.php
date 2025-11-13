@extends('layouts.admin')

@section('title', $isFrench ? 'Modifier Étudiant' : 'Edit Student')
@section('page-title', $isFrench ? 'Modifier Étudiant' : 'Edit Student')

@section('page-content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ $isFrench ? 'Modifier' : 'Edit' }} {{ $etudiant->nom }} {{ $etudiant->prenoms }}
                </h1>
                <p class="text-gray-600">{{ $isFrench ? 'Mise à jour des informations de l\'étudiant' : 'Update student information' }}</p>
            </div>
            <a href="{{ route('admin.etudiants.show', $etudiant->id) }}" class="btn-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                {{ $isFrench ? 'Retour' : 'Back' }}
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <form method="POST" action="{{ route('admin.etudiants.update', $etudiant->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Informations personnelles -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-user mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Informations Personnelles' : 'Personal Information' }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Nom' : 'Last Name' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nom" value="{{ old('nom', $etudiant->nom) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Prénoms' : 'First Names' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="prenoms" value="{{ old('prenoms', $etudiant->prenoms) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('prenoms')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Âge' : 'Age' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="age" value="{{ old('age', $etudiant->age) }}" min="16" max="65" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('age')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Numéro de téléphone' : 'Phone Number' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="numero_telephone" value="{{ old('numero_telephone', $etudiant->numero_telephone) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('numero_telephone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $etudiant->email) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Localisation' : 'Location' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="localisation" value="{{ old('localisation', $etudiant->localisation) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('localisation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Niveau scolaire' : 'Education Level' }}
                    </label>
                    <input type="text" name="niveau_scolaire" value="{{ old('niveau_scolaire', $etudiant->niveau_scolaire) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('niveau_scolaire')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Statut' : 'Status' }}
                    </label>
                    <select name="statut" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="en_attente" {{ old('statut', $etudiant->statut) === 'en_attente' ? 'selected' : '' }}>
                            {{ $isFrench ? 'En attente' : 'Pending' }}
                        </option>
                        <option value="valide" {{ old('statut', $etudiant->statut) === 'valide' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Validé' : 'Validated' }}
                        </option>
                        <option value="en_cours" {{ old('statut', $etudiant->statut) === 'en_cours' ? 'selected' : '' }}>
                            {{ $isFrench ? 'En cours' : 'In progress' }}
                        </option>
                        <option value="termine" {{ old('statut', $etudiant->statut) === 'termine' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Terminé' : 'Completed' }}
                        </option>
                        <option value="abandonne" {{ old('statut', $etudiant->statut) === 'abandonne' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Abandonné' : 'Dropped' }}
                        </option>
                        <option value="suspendu" {{ old('statut', $etudiant->statut) === 'suspendu' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Suspendu' : 'Suspended' }}
                        </option>
                    </select>
                    @error('statut')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Formation -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Informations de Formation' : 'Training Information' }}
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Entité' : 'Entity' }} <span class="text-red-500">*</span>
                    </label>
                    <select name="entite" id="entite" required onchange="toggleFormFields()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="centre_formation" {{ old('entite', $etudiant->entite) === 'centre_formation' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Centre de Formation' : 'Training Center' }}
                        </option>
                        <option value="auto_ecole" {{ old('entite', $etudiant->entite) === 'auto_ecole' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Auto-école' : 'Driving School' }}
                        </option>
                        <option value="cooperative" {{ old('entite', $etudiant->entite) === 'cooperative' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Coopérative' : 'Cooperative' }}
                        </option>
                    </select>
                    @error('entite')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Centre Formation Fields -->
                <div id="centre-formation-fields" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Filière' : 'Field' }}
                            </label>
                            <select name="filiere" id="filiere" onchange="updateSousFiliere()"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Sélectionnez une filière' : 'Select a field' }}</option>
                                <option value="secretariat" {{ old('filiere', $etudiant->filiere) === 'secretariat' ? 'selected' : '' }}>{{ $isFrench ? 'Secrétariat' : 'Secretariat' }}</option>
                                <option value="audiovisuel" {{ old('filiere', $etudiant->filiere) === 'audiovisuel' ? 'selected' : '' }}>{{ $isFrench ? 'Audiovisuel' : 'Audiovisual' }}</option>
                                <option value="beaute" {{ old('filiere', $etudiant->filiere) === 'beaute' ? 'selected' : '' }}>{{ $isFrench ? 'Beauté' : 'Beauty' }}</option>
                                <option value="digital" {{ old('filiere', $etudiant->filiere) === 'digital' ? 'selected' : '' }}>Digital</option>
                                <option value="gestion" {{ old('filiere', $etudiant->filiere) === 'gestion' ? 'selected' : '' }}>{{ $isFrench ? 'Gestion' : 'Management' }}</option>
                                <option value="comptabilite" {{ old('filiere', $etudiant->filiere) === 'comptabilite' ? 'selected' : '' }}>{{ $isFrench ? 'Comptabilité' : 'Accounting' }}</option>
                                <option value="commerce" {{ old('filiere', $etudiant->filiere) === 'commerce' ? 'selected' : '' }}>{{ $isFrench ? 'Commerce' : 'Commerce' }}</option>
                                <option value="informatique" {{ old('filiere', $etudiant->filiere) === 'informatique' ? 'selected' : '' }}>{{ $isFrench ? 'Informatique' : 'IT' }}</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Sous-filière' : 'Sub-field' }}
                            </label>
                            <select name="sous_filiere" id="sous_filiere"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Sélectionnez une sous-filière' : 'Select a sub-field' }}</option>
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
                            <option value="aqp_3mois" {{ old('diplome', $etudiant->diplome) === 'aqp_3mois' ? 'selected' : '' }}>AQP (3 mois)</option>
                            <option value="cqp_6mois" {{ old('diplome', $etudiant->diplome) === 'cqp_6mois' ? 'selected' : '' }}>CQP (6 mois)</option>
                            <option value="dqp_12mois" {{ old('diplome', $etudiant->diplome) === 'dqp_12mois' ? 'selected' : '' }}>DQP (12 mois)</option>
                            <option value="bts_24mois" {{ old('diplome', $etudiant->diplome) === 'bts_24mois' ? 'selected' : '' }}>BTS (24 mois)</option>
                        </select>
                    </div>
                </div>

                <!-- Auto-école Fields -->
                <div id="auto-ecole-fields" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $isFrench ? 'Type de permis' : 'License Type' }}
                        </label>
                        <select name="type_permis"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">{{ $isFrench ? 'Sélectionnez un type de permis' : 'Select a license type' }}</option>
                            <option value="permis_a" {{ old('type_permis', $etudiant->type_permis) === 'permis_a' ? 'selected' : '' }}>{{ $isFrench ? 'Permis A (Moto)' : 'License A (Motorcycle)' }}</option>
                            <option value="permis_b" {{ old('type_permis', $etudiant->type_permis) === 'permis_b' ? 'selected' : '' }}>{{ $isFrench ? 'Permis B (Voiture)' : 'License B (Car)' }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dates -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-calendar mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Dates Importantes' : 'Important Dates' }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Date d\'inscription' : 'Registration Date' }}
                    </label>
                    <input type="date" name="date_inscription" value="{{ old('date_inscription', $etudiant->date_inscription) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Date de validation' : 'Validation Date' }}
                    </label>
                    <input type="date" name="date_validation" value="{{ old('date_validation', $etudiant->date_validation) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Date début formation' : 'Training Start Date' }}
                    </label>
                    <input type="date" name="date_debut_formation" value="{{ old('date_debut_formation', $etudiant->date_debut_formation) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Date fin formation' : 'Training End Date' }}
                    </label>
                    <input type="date" name="date_fin_formation" value="{{ old('date_fin_formation', $etudiant->date_fin_formation) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
        </div>

        <!-- Notes administratives -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-sticky-note mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Notes Administratives' : 'Administrative Notes' }}
            </h3>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Notes' : 'Notes' }}
                </label>
                <textarea name="notes_admin" rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes_admin', $etudiant->notes_admin) }}</textarea>
                @error('notes_admin')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between">
                <a href="{{ route('admin.etudiants.show', $etudiant->id) }}" class="btn-outline">
                    <i class="fas fa-times mr-2"></i>
                    {{ $isFrench ? 'Annuler' : 'Cancel' }}
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    {{ $isFrench ? 'Enregistrer les modifications' : 'Save Changes' }}
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Même script que dans create.blade.php pour la gestion des champs dynamiques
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
    
    if (entite === 'centre_formation') {
        centreFields.style.display = 'block';
        autoFields.style.display = 'none';
    } else if (entite === 'auto_ecole') {
        centreFields.style.display = 'none';
        autoFields.style.display = 'block';
    } else {
        centreFields.style.display = 'none';
        autoFields.style.display = 'none';
    }
}

function updateSousFiliere() {
    const filiere = document.getElementById('filiere').value;
    const sousFiliereSelect = document.getElementById('sous_filiere');
    const currentValue = '{{ old("sous_filiere", $etudiant->sous_filiere) }}';
    
    sousFiliereSelect.innerHTML = '<option value="">{{ $isFrench ? "Sélectionnez une sous-filière" : "Select a sub-field" }}</option>';
    
    if (filiere && sousFilieres[filiere]) {
        sousFilieres[filiere].forEach(function(option) {
            const optionElement = document.createElement('option');
            optionElement.value = option.value;
            optionElement.textContent = option.text;
            if (option.value === currentValue) {
                optionElement.selected = true;
            }
            sousFiliereSelect.appendChild(optionElement);
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleFormFields();
    updateSousFiliere();
});
</script>
@endpush
@endsection