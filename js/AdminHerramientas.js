        const API_URL = '../Controlador/procesaHerramienta.php'; 
        const modal = document.getElementById('addEditModal');
        const toolForm = document.getElementById('toolForm');
        const modalTitle = document.getElementById('modalTitle');
        const toolsTableBody = document.getElementById('toolsTableBody');
        const categorySelect = document.getElementById('Categoria_Id');
        const feedbackMessage = document.getElementById('feedbackMessage');
        const toolCountSpan = document.getElementById('toolCount');

        const logoFileInput = document.getElementById('Logo_File');
        const logoUrlInput = document.getElementById('Logo_URL'); 
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');

       
        let currentToolsData = []; 
        let currentCategoriesData = []; 

        function showMessage(message, isSuccess) {
            feedbackMessage.textContent = message;
            feedbackMessage.className = 'feedback-message ' + (isSuccess ? 'feedback-success' : 'feedback-error');
            feedbackMessage.style.display = 'block';
            setTimeout(() => feedbackMessage.style.display='none', 10000);
        }

        function resetModalForm() {
            toolForm.reset();
            document.getElementById('formAction').value = 'crear';
            document.getElementById('toolId').value = '';
            modalTitle.textContent = 'Añadir Nueva Herramienta';
            feedbackMessage.style.display = 'none';
            logoFileInput.value = '';
            logoUrlInput.value = '';
            imagePreview.src = '';
            imagePreviewContainer.style.display = 'none';
        }

        function openModal(mode, data = {}) {
            resetModalForm();
            if(mode === 'editar'){
                modalTitle.textContent = 'Editar Herramienta: ' + data.Nombre;
                document.getElementById('formAction').value = 'editar';
                document.getElementById('toolId').value = data.Id;
                document.getElementById('Categoria_Id').value = data.Categoria_Id;
                document.getElementById('Nombre').value = data.Nombre;
                document.getElementById('Descripcion').value = data.Descripcion;
                document.getElementById('URL').value = data.URL;
                document.getElementById('Costo').value = data.Costo;
                if(data.Logo_URL){
                    logoUrlInput.value = data.Logo_URL;
                    imagePreview.src = data.Logo_URL;
                    imagePreviewContainer.style.display = 'block';
                }
            }
            modal.classList.add('active');
        }

        function closeModal(){ modal.classList.remove('active'); resetModalForm(); }

        logoFileInput.addEventListener('change', function(){
            if(this.files && this.files[0]){
                const reader = new FileReader();
                reader.onload = e=>{
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.style.display = 'block';
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                imagePreview.src=''; imagePreviewContainer.style.display='none';
            }
        });

        async function loadTools() {
            toolsTableBody.innerHTML = '<tr><td colspan="9" style="text-align:center;">Cargando herramientas...</td></tr>';
            try {
                const response = await fetch(API_URL+'?action=listar');
                if(!response.ok) throw new Error(`HTTP error ${response.status}`);
                const result = await response.json();
                if(result.success){
                    
                    currentToolsData = result.herramientas;
                    currentCategoriesData = result.categorias; 

                    renderTools(currentToolsData);
                    populateCategories(currentCategoriesData);
                } else {
                    toolsTableBody.innerHTML = `<tr><td colspan="9" style="text-align:center; color:red;">${result.message}</td></tr>`;
                }
            } catch(e){
                toolsTableBody.innerHTML = `<tr><td colspan="9" style="text-align:center; color:red;">Error de conexión: ${e.message}</td></tr>`;
            }
        }


        function renderTools(tools){
            toolsTableBody.innerHTML = '';
            toolCountSpan.textContent = tools.length;

            if(tools.length === 0){
                toolsTableBody.innerHTML = '<tr><td colspan="9" style="text-align:center;">No hay herramientas registradas.</td></tr>';
                return;
            }

            tools.forEach(tool => {
                let logoSrc = tool.Logo_URL || ''; 

                const logoHtml = logoSrc 
                    ? `<img src="${logoSrc}" alt="${tool.Nombre}" 
                       style="max-width:30px; max-height:30px;"
                       onerror="this.onerror=null; this.src='/ruta/a/un/icono/generico.png';"
                    >` 
                    : '<i class="fa-solid fa-image" style="color: #aaa;"></i>';

                const row = toolsTableBody.insertRow();
                row.innerHTML = `
                    <td>${tool.Id}</td>
                    <td class="tool-logo-cell">${logoHtml}</td>
                    <td>${tool.Nombre}</td>
                    <td>${tool.Nombre_Categoria}</td>
                    <td><a href="${tool.URL}" target="_blank">${tool.URL.substring(0,30)}...</a></td>
                    <td><span class="status-badge costo-${tool.Costo.toLowerCase()}">${tool.Costo}</span></td>
                    <td>${tool.Creado_por}</td>
                    <td>${new Date(tool.Fecha_adicion).toLocaleDateString()}</td>
                    <td>
                        <button class="action-btn edit" data-id="${tool.Id}"><i class="fa-solid fa-edit"></i></button>
                        <button class="action-btn delete" data-id="${tool.Id}"><i class="fa-solid fa-trash-alt"></i></button>
                    </td>
                `;
            });
        }


        function populateCategories(categories){
            categorySelect.innerHTML='<option value="">Selecciona una categoría</option>';
            categories.forEach(cat=>{
                const opt=document.createElement('option');
                opt.value=cat.Id; opt.textContent=cat.Nombre;
                categorySelect.appendChild(opt);
            });
        }

        async function submitForm(e){
            e.preventDefault();
            const formData = new FormData(toolForm);
            
           
            if(document.getElementById('formAction').value === 'editar' && !logoFileInput.files.length && logoUrlInput.value){
                formData.set('Logo_URL',logoUrlInput.value);
                formData.delete('Logo_File');
            }
            else if(!logoFileInput.files.length) {
                 formData.set('Logo_URL','');
                 formData.delete('Logo_File'); 
            }

            const btn=document.getElementById('saveToolBtn');
            btn.textContent='Guardando...'; btn.disabled=true;
            try{
                const resp=await fetch(API_URL,{method:'POST',body:formData});
                const text=await resp.text();
                let data;
                try{data=JSON.parse(text);} catch{throw new Error('Respuesta inválida del servidor: ' + text);}
                if(!resp.ok) throw new Error(data.message||`HTTP ${resp.status}`);
                if(data.success){
                    showMessage(data.message,true);
                    loadTools();
                    setTimeout(closeModal,1500);
                } else throw new Error(data.message||'Error al guardar herramienta');
            } catch(error){ 
                showMessage(error.message,false); 
            }
            finally{ btn.textContent='Guardar Herramienta'; btn.disabled=false; }
        }

       
        function addTableActionListeners(){
            toolsTableBody.addEventListener('click',function(e){
                const btn=e.target.closest('.action-btn'); 
                if(!btn) return;
                
                const toolId=btn.dataset.id;
               
                const tool=currentToolsData.find(t=>t.Id==toolId);
                
                if (!tool) {
                    console.error("Herramienta no encontrada para el ID:", toolId);
                    return;
                }

                if(btn.classList.contains('edit')) {
                    openModal('editar',tool);
                }
                else if(btn.classList.contains('delete')){
                    
                    if(confirm(`¿Deseas eliminar permanentemente la herramienta: "${tool.Nombre}" (ID: ${toolId})?`)) {
                        deleteTool(toolId);
                    }
                }
            });
        }

        async function deleteTool(id){
            const fd=new FormData();
            fd.append('action','eliminar'); fd.append('Id',id);
            try{
                const resp=await fetch(API_URL,{method:'POST',body:fd});
                const text=await resp.text();
                let data; try{data=JSON.parse(text);} catch{throw new Error('Respuesta inválida del servidor');}
                if(!resp.ok) throw new Error(data.message||`HTTP ${resp.status}`);
                if(data.success){ showMessage(data.message,true); loadTools(); }
                else throw new Error(data.message||'Error al eliminar');
            } catch(error){ showMessage(error.message,false); }
        }

        
        document.getElementById('addNewToolBtn').addEventListener('click',()=>openModal('crear'));
        document.getElementById('closeModalBtn').addEventListener('click',closeModal);
        document.getElementById('cancelFormBtn').addEventListener('click',closeModal);
        toolForm.addEventListener('submit',submitForm);

        document.addEventListener('DOMContentLoaded',()=>{
            
            addTableActionListeners(); 
            
            loadTools();
        });