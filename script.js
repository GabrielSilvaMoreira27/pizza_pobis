
console.log("JavaScript carregado com sucesso! 🍕");

function confirmarAdicionar(nome) {
    return confirm("Adicionar a pizza " + nome + " ao carrinho?");
}

function confirmarAdicionar(nome) {
    
    return confirm('Adicionar "' + nome + '" ao carrinho?');
}

function confirmarRemover(nome) {
    return confirm('Remover "' + nome + '" do carrinho?');
}


document.addEventListener('DOMContentLoaded', function() {
   
});

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("comprar-btn")) {
        e.target.style.transform = "scale(0.95)";
        setTimeout(() => {
            e.target.style.transform = "scale(1)";
        }, 150);
    }
});