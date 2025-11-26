const API_URL = '../Controlador/procesaUsuarios.php'; 
const userTableBody = document.getElementById('userTableBody');
const roleFilter = document.getElementById('roleFilter');
const searchQuery = document.getElementById('searchQuery');
const modal = document.getElementById('addEditUserModal');
const userForm = document.getElementById('userForm');
const feedbackMessage = document.getElementById('feedbackMessage');
const roleSelect = document.getElementById('Rol');

let currentUsersData = []; // Almacena los datos cargados actualmente

// Elementos dinámicos del formulario
const matriculaGroup = document.getElementById('matriculaGroup');
const matriculaInput = document.getElementById('Matricula');
const carreraGroup = document.getElementById('carreraGroup');
const carreraInput = document.getElementById('Carrera');
const contrasenaGroup = document.getElementById('contrasenaGroup');
const contrasenaInput = document.getElementById('Contrasena');

function showMessage(message, isSuccess) {
    feedbackMessage.textContent = message;
    feedbackMessage.className = 'feedback-message ' + (isSuccess ? 'feedback-success' : 'feedback-error');
    feedbackMessage.style.display = 'block';
    setTimeout(() => feedbackMessage.style.display='none', 8000);
}

function resetModalForm() {
    userForm.reset();
    document.getElementById('formAction').value = 'crear';
    document.getElementById('userId').value = '';
    document.getElementById('modalTitle').textContent = 'Añadir Nuevo Usuario';
    feedbackMessage.style.display = 'none';

    // Configuración inicial de contraseña
    contrasenaGroup.style.display = 'block';
    contrasenaInput.required = true;
    document.getElementById('contrasenaGroup').querySelector('label').textContent = 'Contraseña (Obligatoria)';

    // Mostrar campos dinámicos según rol por defecto
    updateDynamicFields('student');
}

function updateDynamicFields(role) {
    // Reset campos
    matriculaInput.name = '';
    carreraInput.name = '';
    matriculaGroup.style.display = 'none';
    carreraGroup.style.display = 'none';
    matriculaInput.required = false;
    carreraInput.required = false;

    if (role === 'student') {
        matriculaGroup.style.display = 'block';
        matriculaGroup.querySelector('label').textContent = 'Matrícula';
        matriculaInput.name = 'Matricula';
        matriculaInput.required = true;

        carreraGroup.style.display = 'block';
        carreraGroup.querySelector('label').textContent = 'Carrera/Ingeniería';
        carreraInput.name = 'Carrera';
        carreraInput.required = true;

    } else if (role === 'teacher') {
        matriculaGroup.style.display = 'block';
        matriculaGroup.querySelector('label').textContent = 'Matrícula/ID Empleado';
        matriculaInput.name = 'Matricula'; // Puedes hacerla opcional
        matriculaInput.required = false;

        carreraGroup.style.display = 'block';
        carreraGroup.querySelector('label').textContent = 'Especialidad/Grado (Ingeniería)';
        carreraInput.name = 'Ingenieria';
        carreraInput.required = true;

    } else if (role === 'admin') {
        matriculaGroup.style.display = 'block';
        matriculaGroup.querySelector('label').textContent = 'Matrícula/ID Admin';
        matriculaInput.name = 'Matricula';
        matriculaInput.required = true;
    }
}

function openModal(mode, data = {}) {
    resetModalForm();

    if (mode === 'editar') {
        roleSelect.setAttribute('readonly', 'readonly');
        roleSelect.style.pointerEvents = 'none';
        roleSelect.style.backgroundColor = '#15223a';
    } else {
        roleSelect.removeAttribute('readonly');
        roleSelect.style.pointerEvents = 'auto';
        roleSelect.style.backgroundColor = '';
    }

    if (mode === 'editar') {
        document.getElementById('modalTitle').textContent = 'Editar Usuario: ' + data.Nombre + ' ' + data.Apellido;
        document.getElementById('formAction').value = 'editar';
        document.getElementById('userId').value = data.Id;

        // Datos básicos
        document.getElementById('Rol').value = data.Rol;
        document.getElementById('Nombre').value = data.Nombre;
        document.getElementById('Apellido').value = data.Apellido;
        document.getElementById('Correo').value = data.Correo;

        // Contraseña opcional en edición
        contrasenaGroup.style.display = 'block';
        contrasenaInput.required = false;
        document.getElementById('contrasenaGroup').querySelector('label').textContent = 'Contraseña (Dejar vacío para NO cambiar)';

        // Campos dinámicos según rol
        updateDynamicFields(data.Rol);

        if (data.Rol === 'student') {
            matriculaInput.value = data.Matricula || '';
            carreraInput.value = data.Carrera || '';
        } else if (data.Rol === 'teacher') {
            matriculaInput.value = data.Matricula || '';
            carreraInput.value = data.Ingenieria || '';
        } else if (data.Rol === 'admin') {
            matriculaInput.value = data.Matricula || '';
        }
    }

    modal.classList.add('active');
}

function closeModal() {
    modal.classList.remove('active');
    resetModalForm();
}

function getRoleTag(role) {
    const map = {student:'Alumno', teacher:'Maestro', admin:'Administrador'};
    return `<span class="role-tag role-${role}">${map[role] || role}</span>`;
}

function renderUsers(users) {
    userTableBody.innerHTML = '';
    currentUsersData = users;

    if (!users.length) {
        userTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;">No se encontraron usuarios.</td></tr>';
        return;
    }

    users.forEach(user => {
        let id_data = user.Matricula || user.Id || 'N/A';
        let field_data = user.Carrera || user.Ingenieria || 'N/A';

        const row = userTableBody.insertRow();
        row.innerHTML = `
            <td>${user.Id}</td>
            <td>${user.Nombre} ${user.Apellido}</td>
            <td>${user.Correo}</td>
            <td>${getRoleTag(user.Rol)}</td>
            <td>${id_data}</td>
            <td>${field_data}</td>
            <td>
                <button class="action-btn edit" data-id="${user.Id}" data-role="${user.Rol}"><i class="fa-solid fa-edit"></i></button>
                <button class="action-btn delete" data-id="${user.Id}" data-role="${user.Rol}"><i class="fa-solid fa-trash-alt"></i></button>
            </td>
        `;
    });
}

async function loadUsers(role='all', query='') {
    userTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;">Cargando usuarios...</td></tr>';
    try {
        const resp = await fetch(`${API_URL}?action=listar&role=${role}&query=${query}`);
        const result = await resp.json();
        if(result.success) renderUsers(result.usuarios);
        else throw new Error(result.message || 'Error al cargar usuarios.');
    } catch (e) {
        userTableBody.innerHTML = `<tr><td colspan="7" style="color:red;text-align:center;">Error: ${e.message}</td></tr>`;
    }
}

async function submitUserForm(e) {
    e.preventDefault();
    const action = document.getElementById('formAction').value;
    const formData = new FormData(userForm);
    const role = roleSelect.value;

    // Contraseña: solo enviar si es crear o si se cambió en edición
    if(action === 'editar' && !formData.get('Contrasena')) formData.delete('Contrasena');
    if(action === 'crear' && !formData.get('Contrasena')) {
        showMessage('La contraseña es obligatoria.', false);
        return;
    }

    // Limpiar campos irrelevantes
    if(role === 'admin') formData.delete('Carrera');
    if(role === 'student') formData.delete('Ingenieria');

    const btn = document.getElementById('saveUserBtn');
    btn.textContent = 'Guardando...'; btn.disabled = true;

    try {
        const resp = await fetch(API_URL, {method:'POST', body:formData});
        const result = await resp.json();
        if(result.success){
            showMessage(result.message, true);
            loadUsers(roleFilter.value, searchQuery.value);
            setTimeout(closeModal, 1500);
        } else throw new Error(result.message || 'Error al guardar.');
    } catch(e){
        showMessage(e.message, false);
    } finally {
        btn.textContent = 'Guardar Usuario'; btn.disabled = false;
    }
}

async function deleteUser(id, role){
    if(!confirm(`Eliminar usuario ${id} (${role})?`)) return;
    const fd = new FormData();
    fd.append('action','eliminar');
    fd.append('Id', id);
    fd.append('targetRole', role);

    try {
        const resp = await fetch(API_URL, {method:'POST', body:fd});
        const result = await resp.json();
        if(result.success){
            showMessage(result.message, true);
            loadUsers(roleFilter.value, searchQuery.value);
        } else showMessage(result.message,false);
    } catch(e){
        showMessage('Error de conexión: ' + e.message,false);
    }
}

// Event Listeners
roleFilter.addEventListener('change', ()=>loadUsers(roleFilter.value, searchQuery.value));
searchQuery.addEventListener('input', ()=>loadUsers(roleFilter.value, searchQuery.value));
roleSelect.addEventListener('change', e=>updateDynamicFields(e.target.value));
document.getElementById('addNewUserBtn').addEventListener('click', ()=>openModal('crear'));
document.getElementById('closeModalBtn').addEventListener('click', closeModal);
document.getElementById('cancelFormBtn').addEventListener('click', closeModal);
userForm.addEventListener('submit', submitUserForm);
userTableBody.addEventListener('click', e=>{
    const btn = e.target.closest('.action-btn');
    if(!btn) return;
    const userId = btn.dataset.id;
    const userRole = btn.dataset.role;
    const user = currentUsersData.find(u => u.Id == userId && u.Rol === userRole);
    if(!user) return;
    if(btn.classList.contains('delete')) deleteUser(userId,userRole);
    else if(btn.classList.contains('edit')) openModal('editar',user);
});

document.addEventListener('DOMContentLoaded', ()=>loadUsers());