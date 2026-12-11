'use strict';

function validationMessage(field) {
    const { value, validity } = field;
    if (validity.valueMissing || (field.required && field.name !== 'senha' && !value.trim())) {
        return 'Preencha este campo.';
    }

    if (validity.typeMismatch) {
        return 'Informe um e-mail no formato nome@exemplo.com.';
    }

    if (field.minLength > 0 && Array.from(value).length < field.minLength) {
        return `Use pelo menos ${field.minLength} caracteres.`;
    }

    return '';
}

function setFieldError(field, error, message) {
    error.textContent = message;
    error.hidden = !message;
    if (message) {
        field.setAttribute('aria-invalid', 'true');
    } else {
        field.removeAttribute('aria-invalid');
    }
}

function enableValidation(form) {
    const fields = Array.from(form.querySelectorAll('.form-field input, .form-field select'));
    const controls = fields.map(function (field) {
        const error = field.closest('.form-field').querySelector('[data-field-error]');

        field.addEventListener('input', function () {
            if (field.hasAttribute('aria-invalid')) {
                setFieldError(field, error, validationMessage(field));
            }
        });

        return { field, error };
    });

    form.addEventListener('submit', function (event) {
        let firstInvalid = null;

        for (const { field, error } of controls) {
            const message = validationMessage(field);
            setFieldError(field, error, message);
            if (message && !firstInvalid) {
                firstInvalid = field;
            }
        }

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });

    form.noValidate = true;
}

function normalizeSearch(text) {
    return text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR').trim();
}

function enableStudentSearch(filter) {
    const search = filter.querySelector('input[type="search"]');
    const clear = filter.querySelector('[data-clear-search]');
    const table = document.getElementById(search.getAttribute('aria-controls'));
    const count = document.querySelector('[data-student-count]');
    const empty = document.querySelector('[data-no-students]');
    const totalLabel = count.textContent.trim();
    const records = Array.from(table.tBodies[0].rows, function (row) {
        const values = Array.from(row.querySelectorAll('[data-search-value]'), function (cell) {
            return normalizeSearch(cell.textContent);
        });

        return { row, values };
    });

    function updateResults() {
        const query = normalizeSearch(search.value);
        const terms = query.split(/\s+/).filter(Boolean);
        let matches = 0;

        for (const { row, values } of records) {
            const found = terms.every(function (term) {
                return values.some(function (value) { return value.includes(term); });
            });

            row.hidden = !found;
            matches += Number(found);
        }

        table.hidden = matches === 0;
        empty.hidden = matches > 0;
        clear.hidden = !search.value;

        const label = query ? (matches === 1 ? '1 aluno encontrado' : `${matches} alunos encontrados`) : totalLabel;
        if (count.textContent.trim() !== label) {
            count.textContent = label;
        }
    }

    search.addEventListener('input', updateResults);
    clear.addEventListener('click', function () {
        search.value = '';
        search.focus();
        updateResults();
    });

    filter.hidden = false;
    updateResults();
}

document.querySelectorAll('form[data-validate]').forEach(enableValidation);

document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
    const password = document.getElementById(toggle.getAttribute('aria-controls'));

    toggle.addEventListener('click', function () {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.textContent = show ? 'Ocultar senha' : 'Mostrar senha';
    });

    toggle.hidden = false;
});

const filter = document.querySelector('[data-student-filter]');
if (filter) {
    enableStudentSearch(filter);
}

const feedback = document.querySelector('[aria-invalid="true"]') || document.querySelector('[data-focus-feedback]');
if (feedback) {
    feedback.focus();
}
