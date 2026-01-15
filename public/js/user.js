
document.addEventListener('DOMContentLoaded', function() {// --- Lógica de Alternância de Modos e Validação (Apenas para o Dono do Perfil) ---
    // Obter os elementos fora da verificação de existência para tornar o código mais limpo
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    const editBtn = document.getElementById('editProfileBtn');
    const cancelBtn = document.getElementById('cancelEditBtn');
    const profileForm = document.getElementById('profileForm'); // Adicionado o form aqui
      // When an item checkbox is toggled, send an update request
    

 

    // 2. Apenas se os elementos existirem 
    if (viewMode && editMode && editBtn && cancelBtn && profileForm) {
        
        // LÓGICA DE ALTERNÂNCIA (VISUALIZAÇÃO <-> EDIÇÃO)
        editBtn.addEventListener('click', function() {
            viewMode.style.display = 'none';
            editMode.style.display = 'block';
        });
        cancelBtn.addEventListener('click', function() {
            editMode.style.display = 'none';
            viewMode.style.display = 'block';
        });
        // LÓGICA DE VALIDAÇÃO DO FORMULÁRIO (submit)
        profileForm.addEventListener('submit', function(e) {
            let valid = true;
            
            // Campos obrigatórios (A validação só ocorre se o formulário for visível)
            ['username','email','nationality'].forEach(function(field) {
                const input = document.getElementById(field);
                const errorDiv = document.getElementById(field+'Error');
                
                if(input && input.value.trim() === '') {
                    valid = false;
                    errorDiv.textContent = 'O ' + field + ' não pode ficar vazio';
                } else if (errorDiv) {
                    errorDiv.textContent = '';
                }
            });
            if(!valid) {
                e.preventDefault(); // bloqueia o submit se houver campos vazios
            }
        });
    }
});
    
