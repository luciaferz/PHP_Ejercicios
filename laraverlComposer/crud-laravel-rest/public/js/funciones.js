function confirmarBorrar(nombre, id) {
    if (confirm('¿Quieres eliminar el usuario: ' + nombre + '?')) {
        document.location.href = '?orden=Borrar&id=' + encodeURIComponent(id);
    }
}

(function () {
    document.addEventListener('DOMContentLoaded', function () {
        const content = document.getElementById('content');
        const originalTable = content && content.querySelector('table');

        if (!originalTable || originalTable.closest('form')) {
            return;
        }

        const apiUrl = window.location.pathname.replace(
            /\/usuarios(?:\/listar)?\/?$/,
            '/api'
        ).replace(/\/$/, '');

        content.innerHTML = `
            <section id="api-user-client">
                <h2 id="user-form-title">Nuevo usuario</h2>
                <form id="user-form">
                    <table>
                        <tr><td><label for="user-login">Login</label></td>
                            <td><input id="user-login" name="login" maxlength="10" required></td></tr>
                        <tr><td><label for="user-name">Nombre</label></td>
                            <td><input id="user-name" name="nombre" maxlength="20" required></td></tr>
                        <tr><td><label for="user-password">Contraseña</label></td>
                            <td><input id="user-password" name="password" type="password" maxlength="20"></td></tr>
                        <tr><td><label for="user-comment">Comentario</label></td>
                            <td><input id="user-comment" name="comentario" maxlength="30" required></td></tr>
                    </table>
                    <p id="password-help">Obligatoria para crear un usuario.</p>
                    <button id="save-user" type="submit">Crear usuario</button>
                    <button id="cancel-edit" type="button" hidden>Cancelar edición</button>
                </form>

                <p id="api-feedback" role="status" aria-live="polite"></p>
                <h2>Usuarios</h2>
                <button id="reload-users" type="button">Actualizar lista</button>
                <table>
                    <thead>
                        <tr><th>Nombre</th><th>Login</th><th>Comentario</th><th>Acciones</th></tr>
                    </thead>
                    <tbody id="users-list"></tbody>
                </table>
            </section>
        `;

        const form = document.getElementById('user-form');
        const loginInput = document.getElementById('user-login');
        const nameInput = document.getElementById('user-name');
        const passwordInput = document.getElementById('user-password');
        const commentInput = document.getElementById('user-comment');
        const passwordHelp = document.getElementById('password-help');
        const formTitle = document.getElementById('user-form-title');
        const saveButton = document.getElementById('save-user');
        const cancelButton = document.getElementById('cancel-edit');
        const reloadButton = document.getElementById('reload-users');
        const usersList = document.getElementById('users-list');
        const feedback = document.getElementById('api-feedback');
        let editingLogin = null;
        let editingPassword = '';

        function showFeedback(message, isError) {
            feedback.textContent = message;
            feedback.style.color = isError ? '#a00' : '';
        }

        async function request(url, options) {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    ...(options && options.body ? { 'Content-Type': 'application/json' } : {}),
                },
                ...options,
            });
            const data = await response.json();

            if (!response.ok || data.status === false) {
                const validationErrors = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                throw new Error(validationErrors || data.message || 'No se pudo completar la petición.');
            }

            return data;
        }

        function addCell(row, value) {
            const cell = document.createElement('td');
            cell.textContent = value || '';
            row.appendChild(cell);
        }

        function renderUsers(users) {
            usersList.replaceChildren();

            if (!users.length) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 4;
                cell.textContent = 'No hay usuarios registrados.';
                row.appendChild(cell);
                usersList.appendChild(row);
                return;
            }

            users.forEach(function (user) {
                const row = document.createElement('tr');
                addCell(row, user.nombre);
                addCell(row, user.login);
                addCell(row, user.comentario);

                const actions = document.createElement('td');
                const editButton = document.createElement('button');
                editButton.type = 'button';
                editButton.textContent = 'Editar';
                editButton.addEventListener('click', function () {
                    beginEdit(user);
                });

                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.textContent = 'Borrar';
                deleteButton.addEventListener('click', function () {
                    deleteUser(user.login);
                });

                actions.append(editButton, ' ', deleteButton);
                row.appendChild(actions);
                usersList.appendChild(row);
            });
        }

        async function loadUsers(clearFeedback) {
            reloadButton.disabled = true;
            try {
                const data = await request(apiUrl);
                renderUsers(data.posts || []);
                if (clearFeedback !== false) {
                    showFeedback('', false);
                }
            } catch (error) {
                showFeedback(error.message, true);
            } finally {
                reloadButton.disabled = false;
            }
        }

        function beginEdit(user) {
            editingLogin = user.login;
            editingPassword = user.password || '';
            loginInput.value = user.login;
            loginInput.readOnly = true;
            nameInput.value = user.nombre;
            commentInput.value = user.comentario;
            passwordInput.value = '';
            passwordInput.required = false;
            passwordHelp.textContent = 'Déjala vacía para conservar la contraseña actual.';
            formTitle.textContent = 'Editar usuario';
            saveButton.textContent = 'Guardar cambios';
            cancelButton.hidden = false;
            showFeedback('', false);
            loginInput.focus();
        }

        function resetForm() {
            editingLogin = null;
            editingPassword = '';
            form.reset();
            loginInput.readOnly = false;
            passwordInput.required = true;
            passwordHelp.textContent = 'Obligatoria para crear un usuario.';
            formTitle.textContent = 'Nuevo usuario';
            saveButton.textContent = 'Crear usuario';
            cancelButton.hidden = true;
        }

        async function deleteUser(login) {
            if (!window.confirm('¿Quieres borrar el usuario "' + login + '"?')) {
                return;
            }

            try {
                const data = await request(apiUrl + '/' + encodeURIComponent(login), {
                    method: 'DELETE',
                });
                showFeedback(data.message || 'Usuario eliminado.', false);
                if (editingLogin === login) {
                    resetForm();
                }
                await loadUsers(false);
            } catch (error) {
                showFeedback(error.message, true);
            }
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            saveButton.disabled = true;

            const user = {
                nombre: nameInput.value.trim(),
                comentario: commentInput.value.trim(),
            };
            if (passwordInput.value) {
                user.password = passwordInput.value;
            }

            const isEditing = editingLogin !== null;
            if (!isEditing) {
                user.login = loginInput.value.trim();
                user.password = passwordInput.value;
            } else if (!passwordInput.value) {
                user.password = editingPassword;
            }

            try {
                const url = isEditing
                    ? apiUrl + '/' + encodeURIComponent(editingLogin)
                    : apiUrl;
                const data = await request(url, {
                    method: isEditing ? 'PUT' : 'POST',
                    body: JSON.stringify(user),
                });
                showFeedback(data.message || 'Usuario guardado.', false);
                resetForm();
                await loadUsers(false);
            } catch (error) {
                showFeedback(error.message, true);
            } finally {
                saveButton.disabled = false;
            }
        });

        cancelButton.addEventListener('click', resetForm);
        reloadButton.addEventListener('click', loadUsers);
        loadUsers();
    });
}());
