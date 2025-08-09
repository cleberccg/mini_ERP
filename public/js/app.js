/**
 * JavaScript principal do Mini ERP
 */

// Variáveis globais
let cartData = {};

$(document).ready(function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Inicializar popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-hide alerts
    setTimeout(function() {
        $('.alert-dismissible').each(function() {
            $(this).alert('close');
        });
    }, 5000);

    // Confirmações de delete
    $('.confirm-delete').on('click', function(e) {
        e.preventDefault();
        const message = $(this).data('confirm') || 'Tem certeza que deseja excluir este item?';
        if (confirm(message)) {
            const form = $(this).closest('form');
            if (form.length) {
                form.submit();
            } else {
                window.location.href = $(this).attr('href');
            }
        }
    });

    // Máscaras de input
    applyMasks();
});

/**
 * Aplicar máscaras nos inputs
 */
function applyMasks() {
    // Máscara de dinheiro
    $('.mask-money').mask('#.##0,00', {
        reverse: true,
        placeholder: '0,00'
    });

    // Máscara de CEP
    $('.mask-cep').mask('00000-000', {
        placeholder: '_____-___'
    });

    // Máscara de telefone
    $('.mask-phone').mask('(00) 00000-0000', {
        placeholder: '(__) _____-____'
    });

    // Máscara de CPF
    $('.mask-cpf').mask('000.000.000-00', {
        placeholder: '___.___.___-__'
    });

    // Máscara de CNPJ
    $('.mask-cnpj').mask('00.000.000/0000-00', {
        placeholder: '__.___.___/____-__'
    });
}

/**
 * Mostrar toast de notificação
 */
function showToast(message, type = 'info', duration = 5000) {
    const toast = $('#notificationToast');
    const toastBody = $('#toast-message');
    
    // Remover classes anteriores
    toast.removeClass('text-bg-success text-bg-danger text-bg-warning text-bg-info');
    
    // Adicionar classe baseada no tipo
    switch(type) {
        case 'success':
            toast.addClass('text-bg-success');
            break;
        case 'error':
        case 'danger':
            toast.addClass('text-bg-danger');
            break;
        case 'warning':
            toast.addClass('text-bg-warning');
            break;
        default:
            toast.addClass('text-bg-info');
    }
    
    toastBody.html(message);
    
    const bsToast = new bootstrap.Toast(toast[0], {
        delay: duration
    });
    
    bsToast.show();
}

/**
 * Mostrar loading overlay
 */
function showLoading() {
    $('#loading-overlay').removeClass('d-none');
}

/**
 * Esconder loading overlay
 */
function hideLoading() {
    $('#loading-overlay').addClass('d-none');
}

/**
 * Fazer requisição AJAX com loading
 */
function makeRequest(url, data, method = 'POST', showLoadingOverlay = false) {
    if (showLoadingOverlay) {
        showLoading();
    }

    return $.ajax({
        url: url,
        method: method,
        data: data,
        dataType: 'json',
        error: function(xhr, status, error) {
            console.error('Erro na requisição:', error);
            showToast('Erro na comunicação com o servidor', 'error');
        },
        complete: function() {
            if (showLoadingOverlay) {
                hideLoading();
            }
        }
    });
}

/**
 * Atualizar contador do carrinho
 */
function updateCartCounter() {
    $.ajax({
        url: BASE_URL + 'cart/summary',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateCartDisplay(response.cartSummary);
            }
        },
        error: function() {
            console.log('Erro ao obter resumo do carrinho');
        }
    });
}

/**
 * Atualizar display do carrinho
 */
function updateCartDisplay(cartSummary) {
    cartData = cartSummary;
    
    // Atualizar contador no navbar
    $('#cart-count').text(cartSummary.total_itens || 0);
    
    // Atualizar outros elementos se existirem
    $('#cart-items-count').text(cartSummary.total_itens || 0);
    $('#floating-cart-count').text(cartSummary.total_itens || 0);
    
    // Atualizar valores se estiver na página do carrinho
    if ($('#cart-subtotal').length) {
        $('#cart-subtotal').text('R$ ' + formatMoney(cartSummary.subtotal || 0));
        
        if (cartSummary.frete === 0) {
            $('#cart-frete').html('<span class="text-success">GRÁTIS</span>');
        } else {
            $('#cart-frete').text('R$ ' + formatMoney(cartSummary.frete || 0));
        }
        
        if (cartSummary.desconto > 0) {
            $('#cart-desconto').text('-R$ ' + formatMoney(cartSummary.desconto));
            $('#cart-desconto').parent().show();
        } else {
            $('#cart-desconto').parent().hide();
        }
        
        $('#cart-total').text('R$ ' + formatMoney(cartSummary.total || 0));
    }
    
    // Mostrar/esconder botão flutuante do carrinho
    if (cartSummary.total_itens > 0) {
        $('.cart-floating').show();
        $('#floating-cart-count').text(cartSummary.total_itens);
        $('.cart-floating small').text('R$ ' + formatMoney(cartSummary.subtotal || 0));
    } else {
        $('.cart-floating').hide();
    }
}

/**
 * Formatar valor monetário
 */
function formatMoney(value) {
    return parseFloat(value || 0).toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

/**
 * Formatar data brasileira
 */
function formatDate(dateString, includeTime = true) {
    const date = new Date(dateString);
    const options = {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    };
    
    if (includeTime) {
        options.hour = '2-digit';
        options.minute = '2-digit';
    }
    
    return date.toLocaleDateString('pt-BR', options);
}

/**
 * Debounce function
 */
function debounce(func, wait, immediate) {
    var timeout;
    return function() {
        var context = this, args = arguments;
        var later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        var callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}

/**
 * Validar email
 */
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Validar telefone brasileiro
 */
function validatePhone(phone) {
    const cleanPhone = phone.replace(/\D/g, '');
    return cleanPhone.length >= 10 && cleanPhone.length <= 11;
}

/**
 * Validar CEP
 */
function validateCEP(cep) {
    const cleanCEP = cep.replace(/\D/g, '');
    return cleanCEP.length === 8;
}

/**
 * Scroll suave para elemento
 */
function scrollToElement(elementId, offset = 0) {
    const element = document.getElementById(elementId);
    if (element) {
        const elementPosition = element.offsetTop;
        const offsetPosition = elementPosition - offset;

        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    }
}

/**
 * Copiar texto para clipboard
 */
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            showToast('Texto copiado para a área de transferência', 'success');
        }, function() {
            showToast('Erro ao copiar texto', 'error');
        });
    } else {
        // Fallback para navegadores mais antigos
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showToast('Texto copiado para a área de transferência', 'success');
        } catch (err) {
            showToast('Erro ao copiar texto', 'error');
        }
        
        document.body.removeChild(textArea);
    }
}

/**
 * Gerar ID único
 */
function generateUniqueId() {
    return Date.now().toString(36) + Math.random().toString(36).substr(2);
}

/**
 * Converter string para slug
 */
function stringToSlug(text) {
    return text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
}

/**
 * Truncar texto
 */
function truncateText(text, maxLength) {
    if (text.length <= maxLength) {
        return text;
    }
    return text.substr(0, maxLength) + '...';
}

/**
 * Confirmar ação com modal
 */
function confirmAction(message, title = 'Confirmação', callback) {
    $('#confirm-message').text(message);
    $('#confirmModal .modal-title').text(title);
    
    $('#confirm-yes').off('click').on('click', function() {
        $('#confirmModal').modal('hide');
        if (typeof callback === 'function') {
            callback();
        }
    });
    
    $('#confirmModal').modal('show');
}

/**
 * Salvar no localStorage
 */
function saveToStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
        return true;
    } catch (e) {
        console.error('Erro ao salvar no localStorage:', e);
        return false;
    }
}

/**
 * Carregar do localStorage
 */
function loadFromStorage(key, defaultValue = null) {
    try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : defaultValue;
    } catch (e) {
        console.error('Erro ao carregar do localStorage:', e);
        return defaultValue;
    }
}

/**
 * Remover do localStorage
 */
function removeFromStorage(key) {
    try {
        localStorage.removeItem(key);
        return true;
    } catch (e) {
        console.error('Erro ao remover do localStorage:', e);
        return false;
    }
}

/**
 * Verificar se está online
 */
function isOnline() {
    return navigator.onLine;
}

/**
 * Monitorar conexão
 */
window.addEventListener('online', function() {
    showToast('Conexão restabelecida', 'success');
});

window.addEventListener('offline', function() {
    showToast('Conexão perdida', 'warning');
});

/**
 * Prevenir submissão dupla de formulários
 */
$(document).on('submit', 'form', function() {
    const submitBtn = $(this).find('button[type="submit"], input[type="submit"]');
    
    // Desabilitar botão por 3 segundos
    submitBtn.prop('disabled', true);
    
    setTimeout(function() {
        submitBtn.prop('disabled', false);
    }, 3000);
});

/**
 * Auto-resize textareas
 */
$(document).on('input', 'textarea[data-auto-resize]', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});

/**
 * Lazy loading de imagens
 */
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

/**
 * Inicialização de componentes específicos baseado na página
 */
function initPageSpecificComponents() {
    const path = window.location.pathname;
    
    // Página de produtos
    if (path.includes('produtos') || path === '/' || path.includes('index.php')) {
        initProductsPage();
    }
    
    // Página do carrinho
    if (path.includes('cart') || path.includes('carrinho')) {
        initCartPage();
    }
    
    // Página de checkout
    if (path.includes('checkout')) {
        initCheckoutPage();
    }
    
    // Páginas administrativas
    if (path.includes('admin')) {
        initAdminPages();
    }
}

/**
 * Inicializar página de produtos
 */
function initProductsPage() {
    // Implementar funcionalidades específicas da página de produtos
    console.log('Página de produtos inicializada');
}

/**
 * Inicializar página do carrinho
 */
function initCartPage() {
    // Implementar funcionalidades específicas da página do carrinho
    console.log('Página do carrinho inicializada');
}

/**
 * Inicializar página de checkout
 */
function initCheckoutPage() {
    // Implementar funcionalidades específicas da página de checkout
    console.log('Página de checkout inicializada');
}

/**
 * Inicializar páginas administrativas
 */
function initAdminPages() {
    // Implementar funcionalidades específicas das páginas administrativas
    console.log('Páginas administrativas inicializadas');
}

// Inicializar componentes específicos quando o DOM estiver pronto
$(document).ready(function() {
    initPageSpecificComponents();
});
