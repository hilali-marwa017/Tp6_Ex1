<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Étudiant</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h1 class="card-title text-center mb-4 fw-bold">Ajouter un Étudiant</h1>
                        @if(session('success'))
                            <p class="alert alert-success">{{ session('success')}}</p>
                        @endif
                        <form method="POST" action="{{route('etudiants.store')}}">
                            @csrf
                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom"class="form-label">Nom:</label>
                                <input type="text"class="form-control @error('nom') is-invalid @enderror" id="nom"name="nom"placeholder="Entrez le nom" value="{{ old('nom') }}">
                                @error('nom')
                                    <p class="invalid-feedback">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Prenom -->
                            <div class="mb-3">
                                <label for="prenom"class="form-label">Prénom:</label>
                                <input type="text"class="form-control @error('prenom') is-invalid @enderror" id="prenom"name="prenom" placeholder="Entrez le prénom"value="{{ old('prenom') }}">
                                @error('prenom')
                                    <p class="invalid-feedback">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email"class="form-control @error('email') is-invalid @enderror"id="email"name="email"placeholder="nom@exemple.com"value="{{old('email')}}">
                                @error('email')
                                    <p class="invalid-feedback">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Mot de passe -->
                            <div class="mb-3">
                                <label for="mot_de_passe" class="form-label">Mot de passe:</label>
                                <input type="password"class="form-control @error('mot_de_passe') is-invalid @enderror"id="mot_de_passe"name="mot_de_passe">
                                @error('mot_de_passe')
                                    <p class="invalid-feedback">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Confirmation -->
                            <div class="mb-3">
                                <label for="mot_de_passe_confirmation" class="form-label">Confirmation:</label>
                                <input type="password"class="form-control"id="mot_de_passe_confirmation"name="mot_de_passe_confirmation">
                            </div>
                            <!-- Type de Bac -->
                            <div class="mb-3">
                                <label class="form-label">Type de Bac:</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"type="radio"name="type_bac"id="marocain"value="marocain"{{old('type_bac') == 'marocain' ? 'checked' : ''}}>
                                        <label class="form-check-label" for="marocain">Marocain</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"type="radio"name="type_bac"id="international"value="international"{{ old('type_bac') == 'international' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="international">International</label>
                                    </div>
                                </div>
                                @error('type_bac')
                                    <p class="text-danger small">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Filière -->
                            <div class="mb-3">
                                <label for="filiere" class="form-label">Filière souhaitée</label>
                                <select class="form-select @error('filiere') is-invalid @enderror"id="filiere"name="filiere">
                                    <option value="">Choisir une filière...</option>
                                    <option value="SMI" {{ old('filiere') == 'SMI' ? 'selected' : '' }}>SMI</option>
                                    <option value="SMA" {{ old('filiere') == 'SMA' ? 'selected' : '' }}>SMA</option>
                                    <option value="SEG" {{ old('filiere') == 'SEG' ? 'selected' : '' }}>SEG</option>
                                    <option value="PC" {{ old('filiere') == 'PC' ? 'selected' : '' }}>PC</option>
                                </select>
                                @error('filiere')
                                    <p class="invalid-feedback">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- Bouton Submit -->
                            <div class="">
                                <button type="submit" class="btn btn-outline-primary w-100">Ajouter l'étudiant</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>