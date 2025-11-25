function validateLoginForm() {
    const email = document.getElementById('loginEmail');
    const password = document.getElementById('loginPassword');

    if (!email.value.trim() || !password.value.trim()) {
        alert('Please enter both email and password.');
        return false;
    }
    return true;
}

function validateSignupForm() {
    const name = document.getElementById('signupName');
    const email = document.getElementById('signupEmail');
    const password = document.getElementById('signupPassword');
    const confirm = document.getElementById('signupPasswordConfirm');

    if (!name.value.trim() || !email.value.trim() || !password.value.trim() || !confirm.value.trim()) {
        alert('All fields are required.');
        return false;
    }

    if (password.value !== confirm.value) {
        alert('Passwords do not match.');
        return false;
    }

    return true;
}

function validateModForm() {
    const title = document.getElementById('modTitle') || document.getElementById('editModTitle');
    const description = document.getElementById('modDescription') || document.getElementById('editModDescription');
    const cost = document.getElementById('modCost') || document.getElementById('editModCost');

    if (!title.value.trim() || !description.value.trim() || !cost.value.trim()) {
        alert('Please fill in all fields.');
        return false;
    }

    const costVal = Number(cost.value);
    if (isNaN(costVal) || costVal < 0) {
        alert('Cost must be a non-negative number.');
        return false;
    }

    return true;
}