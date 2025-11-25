function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
}

function initFlashMessages() {
    const flash = document.getElementById('flashMessage');
    if (!flash) return;

    const error = getQueryParam('error');
    const success = getQueryParam('success');
    const added = getQueryParam('added');
    const updated = getQueryParam('updated');
    const deleted = getQueryParam('deleted');

    let message = '';

    const path = window.location.pathname;

    if (error) {
        if (error === 'admin') {
            message = 'You are not an admin, so you cannot log in as admin.';
        } else if (error === 'admin_only') {
            message = 'Only admins can access that page. Please log in as an admin.';
        } else if (path.endsWith('login.html')) {
            message = 'Login failed. Invalid email or password.';
        } else if (path.endsWith('signup.html')) {
            message = 'Signup failed. Email may already be registered.';
        } else if (path.endsWith('view_mods.html')) {
            message = 'Operation failed.';
        }
    } else if (success) {
        if (path.endsWith('login.html')) {
            message = 'Signup successful. You can log in now.';
        }
    } else if (added && path.endsWith('view_mods.html')) {
        message = 'Modification added successfully.';
    } else if (updated && path.endsWith('view_mods.html')) {
        message = 'Modification updated successfully.';
    } else if (deleted && path.endsWith('view_mods.html')) {
        message = 'Modification deleted successfully.';
    }

    if (message) {
        flash.textContent = message;
        flash.style.display = 'block';
    }
}

function initEditForm() {
    const form = document.getElementById('editModForm');
    if (!form) return;

    const id = getQueryParam('id');
    const status = document.getElementById('editStatus');

    if (!id) {
        if (status) status.textContent = 'Missing modification ID.';
        form.style.display = 'none';
        return;
    }

    fetch('php/routes/get_mod.php?id=' + encodeURIComponent(id))
        .then(response => response.json())
        .then(data => {
            if (!data || data.error) {
                if (status) status.textContent = data.error || 'Could not load modification.';
                form.style.display = 'none';
                return;
            }

            document.getElementById('editModId').value = data.id;
            document.getElementById('editModTitle').value = data.title;
            document.getElementById('editModDescription').value = data.description;
            document.getElementById('editModCost').value = data.cost;

            if (status) status.textContent = '';
        })
        .catch(err => {
            console.error(err);
            if (status) status.textContent = 'Error loading modification.';
            form.style.display = 'none';
        });
}

function initAdminDashboard() {
    const statsContainer = document.getElementById('adminStats');
    if (!statsContainer) return;

    fetch('php/routes/admin_stats.php')
        .then(response => response.json())
        .then(data => {
            if (!data || data.error) return;
            const totalUsers = document.getElementById('totalUsers');
            const totalMods = document.getElementById('totalMods');

            if (totalUsers && typeof data.total_users !== 'undefined') {
                totalUsers.textContent = data.total_users;
            }
            if (totalMods && typeof data.total_mods !== 'undefined') {
                totalMods.textContent = data.total_mods;
            }
        })
        .catch(err => console.error(err));
}

document.addEventListener('DOMContentLoaded', function () {
    initFlashMessages();
    initEditForm();
    initAdminDashboard();
    // No more dynamic hiding of Admin link
});