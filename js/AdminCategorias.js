
        const API_URL = '../Controlador/procesaCategoria.php'; 
        let currentCategoriesData = []; 

        document.addEventListener('DOMContentLoaded',() => {
            const modal = document.getElementById('addEditModal');
            const categoryForm = document.getElementById('categoryForm');
            const modalTitle = document.getElementById('modalTitle');
            const categoriesTableBody = document.getElementById('categoriesTableBody');
            const feedbackMessage = document.getElementById('feedbackMessage');
            const categoryCountSpan = document.getElementById('categoryCount');
            const addNewCategoryBtn = document.getElementById('addNewCategoryBtn');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const cancelFormBtn = document.getElementById('cancelFormBtn');
            const saveCategoryBtn = document.getElementById('saveCategoryBtn');


            // 1. Funciones de Interfaz
            
            function showMessage(message, isSuccess) {
                feedbackMessage.textContent = message;
                feedbackMessage.className = 'feedback-message ' + (isSuccess ? 'feedback-success' : 'feedback-error');
                feedbackMessage.style.display = 'block';
                // Ocultar después de 10 segundos
                setTimeout(() => feedbackMessage.style.display='none', 10000); 
            }

            function resetModalForm() {
                categoryForm.reset();
                document.getElementById('formAction').value = 'crear';
                document.getElementById('categoryId').value = '';
                modalTitle.textContent = 'Añadir Nueva Categoría';
                feedbackMessage.style.display = 'none';
            }

            function openModal(mode, data = {}) {
                resetModalForm();
                if(mode === 'editar'){
                    modalTitle.textContent = 'Editar Categoría: ' + data.Nombre;
                    document.getElementById('formAction').value = 'editar';
                    document.getElementById('categoryId').value = data.Id;
                    document.getElementById('Nombre').value = data.Nombre;
                    // Se asegura que la descripción sea string (incluso si es null de la BD)
                    document.getElementById('Descripcion').value = data.Descripcion || ''; 
                }
                modal.classList.add('active');
            }

            function closeModal(){ 
                modal.classList.remove('active'); 
                resetModalForm(); 
            }

            // 2. Funciones de Datos (CRUD)

            async function loadCategories() {
                // El colspan se reduce a 5 (Id, Nombre, Descripcion, Creado_por, Acciones)
                categoriesTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Cargando categorías...</td></tr>';
                
                try {
                    const response = await fetch(API_URL+'?action=listar'); 
                    // Se verifica que la respuesta HTTP sea 200 OK
                    if(!response.ok) throw new Error(`Error HTTP: ${response.status}`);
                    
                    const result = await response.json();
                    
                    if(result.success){
                        currentCategoriesData = result.categorias;
                    } else {
                        throw new Error(result.message || 'Error desconocido al cargar categorías.');
                    }
                } catch(e){
                    console.error("Error de carga o conexión:", e.message);
                    // En caso de error, mostrar un mensaje claro
                    categoriesTableBody.innerHTML = `<tr><td colspan="5" style="text-align:center; color: var(--accent-red);">Error al cargar categorías. Revise la consola y el controlador PHP.</td></tr>`;
                    currentCategoriesData = [];
                }
                
                renderCategories(currentCategoriesData);
            }

            function renderCategories(categories){
                categoriesTableBody.innerHTML = '';
                categoryCountSpan.textContent = categories.length;

                if(categories.length === 0){
                    categoriesTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No hay categorías registradas.</td></tr>';
                    return;
                }

                categories.forEach(cat => {
                    // Muestra los primeros 50 caracteres de la descripción
                    const descriptionShort = cat.Descripcion ? cat.Descripcion.substring(0, 50) + (cat.Descripcion.length > 50 ? '...' : '') : 'N/A';
                    
                    const row = categoriesTableBody.insertRow();
                    row.innerHTML = `
                        <td>${cat.Id}</td>
                        <td>${cat.Nombre}</td>
                        <td>${descriptionShort}</td>
                        <td>${cat.Creado_por || 'Sistema'}</td>
                        <td>
                            <button class="action-btn edit" data-id="${cat.Id}"><i class="fa-solid fa-edit"></i></button>
                            <button class="action-btn delete" data-id="${cat.Id}"><i class="fa-solid fa-trash-alt"></i></button>
                        </td>
                    `;
                });
            }

            async function submitForm(e){
                e.preventDefault();
                const formData = new FormData(categoryForm);
                
                saveCategoryBtn.textContent='Guardando...'; 
                saveCategoryBtn.disabled=true;
                
                try{
                    const resp=await fetch(API_URL,{method:'POST',body:formData});
                    const text=await resp.text();
                    let data;
                    try{data=JSON.parse(text);} catch{throw new Error('Respuesta inválida del servidor. Verifique PHP. Respuesta: ' + text);}
                    
                    if(data.success){
                        showMessage(data.message || 'Categoría guardada con éxito.', true);
                        loadCategories();
                        // Cierra el modal después de un breve tiempo
                        setTimeout(closeModal, 1000); 
                    } else {
                        // El controlador debe enviar un error en data.message
                        throw new Error(data.message || 'Error al guardar categoría (detalle desconocido)');
                    }
                    
                } catch(error){ 
                    showMessage(error.message, false); 
                }
                finally{ 
                    saveCategoryBtn.textContent='Guardar Categoría'; 
                    saveCategoryBtn.disabled=false; 
                }
            }

            async function deleteCategory(id, name){
                const fd=new FormData();
                fd.append('action','eliminar'); 
                fd.append('Id',id);
                
                try{
                    const resp=await fetch(API_URL,{method:'POST',body:fd});
                    const text=await resp.text();
                    let data; try{data=JSON.parse(text);} catch{throw new Error('Respuesta inválida del servidor');}
                    
                    if(data.success){ 
                        showMessage(data.message || `Categoría "${name}" eliminada.`, true); 
                        loadCategories(); 
                    }
                    else throw new Error(data.message || 'Error al eliminar categoría');
                    
                } catch(error){ showMessage(error.message, false); }
            }
           
            // 3. Escuchadores de Eventos

            function addTableActionListeners(){
                categoriesTableBody.addEventListener('click',function(e){
                    const btn=e.target.closest('.action-btn'); 
                    if(!btn) return;
                    
                    const categoryId=btn.dataset.id;
                    // Buscar la categoría completa en los datos cargados
                    const category=currentCategoriesData.find(c=>c.Id==categoryId);
                    
                    if (!category) {
                        console.error("Categoría no encontrada para el ID:", categoryId);
                        return;
                    }

                    if(btn.classList.contains('edit')) {
                        openModal('editar',category);
                    }
                    else if(btn.classList.contains('delete')){
                        if(confirm(`¿Deseas eliminar permanentemente la categoría: "${category.Nombre}" (ID: ${categoryId})?`)) {
                            deleteCategory(categoryId, category.Nombre);
                        }
                    }
                });
            }


            // Asignación de Eventos
            addNewCategoryBtn.addEventListener('click',() => openModal('crear'));
            closeModalBtn.addEventListener('click',closeModal);
            cancelFormBtn.addEventListener('click',closeModal);
            categoryForm.addEventListener('submit',submitForm);

            // Carga inicial
            addTableActionListeners(); 
            loadCategories();
        });