<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proxel - Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="custom.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container d-flex flex-column align-items-center">
        <img src="image_127674.png" alt="Proxel Logo" class="logo-large mb-3">
        <select id="langSwitcher" class="form-select form-select-sm w-auto">
            <option value="fr">FR</option>
            <option value="en">EN</option>
        </select>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div id="formAlert" class="alert d-none" role="alert"></div>

            <div class="card border-0 shadow-sm p-4">
                <form id="contactForm">
                    <div class="mb-3">
                        <label class="form-label lang-fr">Nom et prénom *</label>
                        <label class="form-label lang-en d-none">Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label lang-fr">Courriel *</label>
                        <label class="form-label lang-en d-none">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label lang-fr">Téléphone *</label>
                        <label class="form-label lang-en d-none">Phone *</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label lang-fr">Adresse *</label>
                        <label class="form-label lang-en d-none">Address *</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>

                    <hr>
                    <h5 class="lang-fr">Informations sur le produit</h5>
                    <h5 class="lang-en d-none">Product Information</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label lang-fr">Numéro de modèle *</label>
                            <label class="form-label lang-en d-none">Model Number *</label>
                            <input type="text" name="model_num" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label lang-fr">Numéro de série</label>
                            <label class="form-label lang-en d-none">Serial Number</label>
                            <input type="text" name="serial_num" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label lang-fr">Choisir une marque *</label>
                        <label class="form-label lang-en d-none">Select a Brand *</label>
                        <select name="brand" id="brandSelect" class="form-select" required>
                            <option value="" disabled selected id="brandPlaceholder">Choisir une marque *</option>
                            <option value="Bertazzoni">Bertazzoni</option>
                            <option value="Blomberg">Blomberg</option>
                            <option value="Faber">Faber</option>
                            <option value="Falmec">Falmec</option>
                            <option value="Fhiaba">Fhiaba</option>
                            <option value="Fulgor Milano">Fulgor Milano</option>
                            <option value="Huebsch">Huebsch</option>
                            <option value="Autres">Autres / Other</option>
                        </select>
                    </div>

                    <div id="otherBrandDiv" class="mb-3 d-none">
                        <label class="form-label lang-fr">Veuillez spécifier la marque *</label>
                        <label class="form-label lang-en d-none">Please specify the brand *</label>
                        <input type="text" name="brand_other" id="brandOtherInput" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label lang-fr">Description du problème *</label>
                        <label class="form-label lang-en d-none">Problem Description *</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary w-100">
                        <span class="lang-fr">Envoyer</span>
                        <span class="lang-en d-none">Send</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const langSwitcher = document.getElementById('langSwitcher');
    const brandSelect = document.getElementById('brandSelect');
    const otherBrandDiv = document.getElementById('otherBrandDiv');
    const brandOtherInput = document.getElementById('brandOtherInput');

    langSwitcher.addEventListener('change', function() {
        const lang = this.value;
        document.querySelectorAll('.lang-fr, .lang-en').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.lang-' + lang).forEach(el => el.classList.remove('d-none'));
        document.getElementById('brandPlaceholder').textContent = (lang === 'en') ? 'Select a Brand *' : 'Choisir une marque *';
    });

    brandSelect.addEventListener('change', function() {
        if (this.value === 'Autres') {
            otherBrandDiv.classList.remove('d-none');
            brandOtherInput.required = true;
        } else {
            otherBrandDiv.classList.add('d-none');
            brandOtherInput.required = false;
        }
    });

    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const alertBox = document.getElementById('formAlert');
        const formData = new FormData(this);
        const currentLang = langSwitcher.value;

        fetch('send.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            alertBox.className = `alert alert-${data.status}`;
            alertBox.innerText = (currentLang === 'fr') ? data.message_fr : data.message_en;
            alertBox.classList.remove('d-none');
            if(data.status === 'success') {
                this.reset();
                otherBrandDiv.classList.add('d-none');
            }
            window.scrollTo(0, 0);
        });
    });
</script>
</body>
</html>