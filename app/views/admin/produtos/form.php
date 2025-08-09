<?php
$isEdit = isset($produto) && !empty($produto);
$title = $isEdit ? 'Editar Produto' : 'Novo Produto';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                <i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i> 
                <?php echo $title; ?>
            </h1>
            <div>
                <a href="<?php echo BASE_URL; ?>admin/produtos" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <?php if ($isEdit): ?>
                    <a href="<?php echo BASE_URL; ?>admin/produtos/view?id=<?php echo $produto['id']; ?>" 
                       class="btn btn-outline-info">
                        <i class="fas fa-eye"></i> Visualizar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" id="productForm">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
    <?php endif; ?>
    
    <div class="row">
        <!-- Informações básicas -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Informações Básicas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="nome" class="form-label">Nome do Produto *</label>
                            <input type="text" class="form-control" id="nome" name="nome" 
                                   value="<?php echo htmlspecialchars($produto['nome'] ?? ''); ?>" 
                                   required maxlength="255">
                            <div class="form-text">Este será o nome exibido para os clientes</div>
                        </div>
                        <div class="col-md-4">
                            <label for="categoria" class="form-label">Categoria</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" 
                                   value="<?php echo htmlspecialchars($produto['categoria'] ?? ''); ?>" 
                                   list="categoriasList" maxlength="100">
                            <datalist id="categoriasList">
                                <?php foreach ($categorias_existentes as $categoria): ?>
                                    <option value="<?php echo htmlspecialchars($categoria); ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <div class="form-text">Ex: Eletrônicos, Roupas, Casa...</div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" 
                                  rows="4" maxlength="1000"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>
                        <div class="form-text">
                            Descreva as características e benefícios do produto
                            <span class="float-end">
                                <span id="descricaoCount">0</span>/1000 caracteres
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="peso" class="form-label">Peso (kg)</label>
                            <input type="number" class="form-control" id="peso" name="peso" 
                                   value="<?php echo $produto['peso'] ?? ''; ?>" 
                                   step="0.001" min="0" max="999.999">
                            <div class="form-text">Para cálculo de frete</div>
                        </div>
                        <div class="col-md-4">
                            <label for="largura" class="form-label">Largura (cm)</label>
                            <input type="number" class="form-control" id="largura" name="largura" 
                                   value="<?php echo $produto['largura'] ?? ''; ?>" 
                                   step="0.1" min="0" max="999.9">
                        </div>
                        <div class="col-md-4">
                            <label for="altura" class="form-label">Altura (cm)</label>
                            <input type="number" class="form-control" id="altura" name="altura" 
                                   value="<?php echo $produto['altura'] ?? ''; ?>" 
                                   step="0.1" min="0" max="999.9">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="comprimento" class="form-label">Comprimento (cm)</label>
                        <div class="row">
                            <div class="col-md-4">
                                <input type="number" class="form-control" id="comprimento" name="comprimento" 
                                       value="<?php echo $produto['comprimento'] ?? ''; ?>" 
                                       step="0.1" min="0" max="999.9">
                            </div>
                            <div class="col-md-8 d-flex align-items-center">
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i>
                                    Dimensões são usadas para calcular o frete dos Correios
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variações do produto -->
            <div class="card mt-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-layer-group"></i> Variações do Produto
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addVariacao()">
                            <i class="fas fa-plus"></i> Adicionar Variação
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="variacoes-container">
                        <?php if ($isEdit && !empty($variacoes)): ?>
                            <?php foreach ($variacoes as $index => $variacao): ?>
                                <div class="variacao-item border rounded p-3 mb-3" data-index="<?php echo $index; ?>">
                                    <input type="hidden" name="variacoes[<?php echo $index; ?>][id]" value="<?php echo $variacao['id']; ?>">
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">Variação <?php echo $index + 1; ?></h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVariacao(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Nome da Variação *</label>
                                            <input type="text" class="form-control" 
                                                   name="variacoes[<?php echo $index; ?>][nome]" 
                                                   value="<?php echo htmlspecialchars($variacao['nome']); ?>" 
                                                   required maxlength="255">
                                            <div class="form-text">Ex: Tamanho P, Cor Azul...</div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Preço *</label>
                                            <input type="number" class="form-control" 
                                                   name="variacoes[<?php echo $index; ?>][preco]" 
                                                   value="<?php echo $variacao['preco']; ?>" 
                                                   step="0.01" min="0" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Estoque Inicial</label>
                                            <input type="number" class="form-control" 
                                                   name="variacoes[<?php echo $index; ?>][estoque_inicial]" 
                                                   value="<?php echo $variacao['estoque_atual'] ?? 0; ?>" 
                                                   min="0">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Estoque Mínimo</label>
                                            <input type="number" class="form-control" 
                                                   name="variacoes[<?php echo $index; ?>][estoque_minimo]" 
                                                   value="<?php echo $variacao['estoque_minimo'] ?? 5; ?>" 
                                                   min="0">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" 
                                                       name="variacoes[<?php echo $index; ?>][ativo]" 
                                                       value="1" <?php echo $variacao['ativo'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label">Ativo</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="form-label">Descrição da Variação</label>
                                        <textarea class="form-control" rows="2" 
                                                  name="variacoes[<?php echo $index; ?>][descricao]" 
                                                  maxlength="500"><?php echo htmlspecialchars($variacao['descricao'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Variação padrão para produtos novos -->
                            <div class="variacao-item border rounded p-3 mb-3" data-index="0">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Variação 1</h6>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVariacao(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Nome da Variação *</label>
                                        <input type="text" class="form-control" 
                                               name="variacoes[0][nome]" 
                                               value="Padrão" 
                                               required maxlength="255">
                                        <div class="form-text">Ex: Tamanho P, Cor Azul...</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Preço *</label>
                                        <input type="number" class="form-control" 
                                               name="variacoes[0][preco]" 
                                               step="0.01" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Estoque Inicial</label>
                                        <input type="number" class="form-control" 
                                               name="variacoes[0][estoque_inicial]" 
                                               value="0" min="0">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Estoque Mínimo</label>
                                        <input type="number" class="form-control" 
                                               name="variacoes[0][estoque_minimo]" 
                                               value="5" min="0">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" 
                                                   name="variacoes[0][ativo]" 
                                                   value="1" checked>
                                            <label class="form-check-label">Ativo</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <label class="form-label">Descrição da Variação</label>
                                    <textarea class="form-control" rows="2" 
                                              name="variacoes[0][descricao]" 
                                              maxlength="500"></textarea>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Dica:</strong> As variações permitem que você venda o mesmo produto com diferentes 
                        características (tamanho, cor, modelo) e preços. Cada variação tem seu próprio controle de estoque.
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Status e Configurações -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cog"></i> Configurações
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="ativo" name="ativo" 
                                   value="1" <?php echo ($produto['ativo'] ?? true) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="ativo">
                                <strong>Produto Ativo</strong>
                            </label>
                        </div>
                        <div class="form-text">
                            Produtos inativos não aparecem na loja
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="destaque" name="destaque" 
                                   value="1" <?php echo ($produto['destaque'] ?? false) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="destaque">
                                <strong>Produto em Destaque</strong>
                            </label>
                        </div>
                        <div class="form-text">
                            Produtos em destaque aparecem em posição privilegiada
                        </div>
                    </div>
                    
                    <?php if ($isEdit): ?>
                        <hr>
                        <div class="text-muted small">
                            <div class="mb-1">
                                <strong>Criado em:</strong> 
                                <?php echo date('d/m/Y H:i', strtotime($produto['created_at'])); ?>
                            </div>
                            <?php if ($produto['updated_at']): ?>
                                <div>
                                    <strong>Última atualização:</strong> 
                                    <?php echo date('d/m/Y H:i', strtotime($produto['updated_at'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Imagem do produto -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-image"></i> Imagem do Produto
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($isEdit && !empty($produto['imagem'])): ?>
                        <div class="mb-3 text-center">
                            <img src="<?php echo BASE_URL . 'uploads/' . $produto['imagem']; ?>" 
                                 alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                                 class="img-fluid rounded border" 
                                 style="max-height: 200px;">
                            <div class="form-text mt-2">Imagem atual</div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="imagem" class="form-label">
                            <?php echo $isEdit && !empty($produto['imagem']) ? 'Alterar Imagem' : 'Enviar Imagem'; ?>
                        </label>
                        <input type="file" class="form-control" id="imagem" name="imagem" 
                               accept="image/*" onchange="previewImage(this)">
                        <div class="form-text">
                            Formatos aceitos: JPG, PNG, GIF. Tamanho máximo: 2MB
                        </div>
                    </div>
                    
                    <div id="imagePreview" class="text-center" style="display: none;">
                        <img id="preview" class="img-fluid rounded border" style="max-height: 200px;">
                        <div class="form-text mt-2">Pré-visualização</div>
                    </div>
                </div>
            </div>
            
            <!-- Ações -->
            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> 
                            <?php echo $isEdit ? 'Atualizar Produto' : 'Criar Produto'; ?>
                        </button>
                        
                        <a href="<?php echo BASE_URL; ?>admin/produtos" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        
                        <?php if ($isEdit): ?>
                            <hr>
                            <button type="button" class="btn btn-outline-danger" 
                                    onclick="confirmDelete(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>')">
                                <i class="fas fa-trash"></i> Excluir Produto
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal de Confirmação de Exclusão -->
<?php if ($isEdit): ?>
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Confirmar Exclusão
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir este produto?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    Esta ação não pode ser desfeita. Todas as variações e histórico de estoque serão perdidos.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="<?php echo BASE_URL; ?>admin/produtos/delete?id=<?php echo $produto['id']; ?>" 
                   class="btn btn-danger">
                    <i class="fas fa-trash"></i> Excluir
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
let variacaoIndex = <?php echo $isEdit ? count($variacoes ?? []) : 1; ?>;

$(document).ready(function() {
    // Contador de caracteres da descrição
    updateDescricaoCount();
    $('#descricao').on('input', updateDescricaoCount);
    
    // Validação do formulário
    $('#productForm').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });
    
    // Atualizar índices das variações
    updateVariacaoIndexes();
});

function updateDescricaoCount() {
    const length = $('#descricao').val().length;
    $('#descricaoCount').text(length);
    
    if (length > 900) {
        $('#descricaoCount').addClass('text-warning');
    } else {
        $('#descricaoCount').removeClass('text-warning');
    }
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            $('#preview').attr('src', e.target.result);
            $('#imagePreview').show();
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function addVariacao() {
    const container = $('#variacoes-container');
    const newVariacao = `
        <div class="variacao-item border rounded p-3 mb-3" data-index="${variacaoIndex}">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Variação ${variacaoIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVariacao(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Nome da Variação *</label>
                    <input type="text" class="form-control" 
                           name="variacoes[${variacaoIndex}][nome]" 
                           required maxlength="255">
                    <div class="form-text">Ex: Tamanho P, Cor Azul...</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Preço *</label>
                    <input type="number" class="form-control" 
                           name="variacoes[${variacaoIndex}][preco]" 
                           step="0.01" min="0" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estoque Inicial</label>
                    <input type="number" class="form-control" 
                           name="variacoes[${variacaoIndex}][estoque_inicial]" 
                           value="0" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estoque Mínimo</label>
                    <input type="number" class="form-control" 
                           name="variacoes[${variacaoIndex}][estoque_minimo]" 
                           value="5" min="0">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" 
                               name="variacoes[${variacaoIndex}][ativo]" 
                               value="1" checked>
                        <label class="form-check-label">Ativo</label>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <label class="form-label">Descrição da Variação</label>
                <textarea class="form-control" rows="2" 
                          name="variacoes[${variacaoIndex}][descricao]" 
                          maxlength="500"></textarea>
            </div>
        </div>
    `;
    
    container.append(newVariacao);
    variacaoIndex++;
    updateVariacaoLabels();
}

function removeVariacao(button) {
    const variacaoItem = $(button).closest('.variacao-item');
    const totalVariacoes = $('.variacao-item').length;
    
    if (totalVariacoes <= 1) {
        alert('Um produto deve ter pelo menos uma variação.');
        return;
    }
    
    variacaoItem.remove();
    updateVariacaoLabels();
}

function updateVariacaoLabels() {
    $('.variacao-item').each(function(index) {
        $(this).find('h6').text(`Variação ${index + 1}`);
    });
}

function updateVariacaoIndexes() {
    $('.variacao-item').each(function(index) {
        const currentIndex = $(this).data('index');
        
        // Atualizar todos os campos name
        $(this).find('input, textarea').each(function() {
            const name = $(this).attr('name');
            if (name && name.includes(`variacoes[${currentIndex}]`)) {
                const newName = name.replace(`variacoes[${currentIndex}]`, `variacoes[${index}]`);
                $(this).attr('name', newName);
            }
        });
        
        $(this).data('index', index);
    });
}

function validateForm() {
    let valid = true;
    const errors = [];
    
    // Verificar se há pelo menos uma variação
    if ($('.variacao-item').length === 0) {
        errors.push('O produto deve ter pelo menos uma variação.');
        valid = false;
    }
    
    // Verificar se todas as variações têm nome e preço
    $('.variacao-item').each(function(index) {
        const nome = $(this).find('input[name*="[nome]"]').val().trim();
        const preco = $(this).find('input[name*="[preco]"]').val();
        
        if (!nome) {
            errors.push(`Variação ${index + 1}: Nome é obrigatório.`);
            valid = false;
        }
        
        if (!preco || parseFloat(preco) <= 0) {
            errors.push(`Variação ${index + 1}: Preço deve ser maior que zero.`);
            valid = false;
        }
    });
    
    if (!valid) {
        alert('Erros encontrados:\n\n' + errors.join('\n'));
    }
    
    return valid;
}

<?php if ($isEdit): ?>
function confirmDelete(id, name) {
    $('#deleteModal').modal('show');
}
<?php endif; ?>
</script>
