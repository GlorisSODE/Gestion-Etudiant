document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('student-form');
    if (!form) return;

    const fields = {
        nom: document.getElementById('nom'),
        prenom: document.getElementById('prenom'),
        telephone: document.getElementById('telephone'),
        date_naissance: document.getElementById('date_naissance'),
        commentaire: document.getElementById('commentaire')
    };

    const errors = {
        nom: document.getElementById('error-nom'),
        prenom: document.getElementById('error-prenom'),
        telephone: document.getElementById('error-telephone'),
        date_naissance: document.getElementById('error-date_naissance'),
        commentaire: document.getElementById('error-commentaire')
    };

    const maxDate = new Date().toISOString().split('T')[0];
    if (fields.date_naissance) {
        fields.date_naissance.max = maxDate;
    }

    const validators = {
        nom: value => {
            if (!value.trim()) return 'Le nom est requis.';
            if (value.trim().length < 2) return 'Le nom doit contenir au moins 2 caractères.';
            return '';
        },
        prenom: value => {
            if (!value.trim()) return 'Le prénom est requis.';
            if (value.trim().length < 2) return 'Le prénom doit contenir au moins 2 caractères.';
            return '';
        },
        telephone: value => {
            if (!value.trim()) return 'Le téléphone est requis.';
            if (!/^[0-9]{10}$/.test(value.trim())) return 'Le téléphone doit contenir exactement 10 chiffres.';
            return '';
        },
        date_naissance: value => {
            if (!value) return 'La date de naissance est requise.';
            if (value > maxDate) return 'La date de naissance ne peut pas être dans le futur.';
            return '';
        },
        commentaire: value => {
            if (!value.trim()) return 'Le commentaire est requis.';
            if (value.trim().length < 5) return 'Le commentaire doit contenir au moins 5 caractères.';
            return '';
        }
    };

    const showError = (fieldName, message) => {
        const field = fields[fieldName];
        const errorContainer = errors[fieldName];
        if (!field || !errorContainer) return;

        errorContainer.textContent = message;
        if (message) {
            field.classList.add('invalid');
        } else {
            field.classList.remove('invalid');
        }
    };

    const validateField = fieldName => {
        const value = fields[fieldName].value;
        const message = validators[fieldName](value);
        showError(fieldName, message);
        return !message;
    };

    Object.keys(fields).forEach(fieldName => {
        const field = fields[fieldName];
        field.addEventListener('input', () => validateField(fieldName));
    });

    form.addEventListener('submit', event => {
        let isValid = true;
        Object.keys(fields).forEach(fieldName => {
            if (!validateField(fieldName)) {
                isValid = false;
            }
        });

        if (!isValid) {
            event.preventDefault();
            const firstError = Object.keys(errors).find(name => errors[name].textContent);
            if (firstError) {
                fields[firstError].focus();
            }
        }
    });

    document.querySelectorAll('a[href*="supprimer.php"]').forEach(link => {
        link.addEventListener('click', event => {
            if (!confirm('Voulez-vous vraiment supprimer cet étudiant ?')) {
                event.preventDefault();
            }
        });
    });
});
