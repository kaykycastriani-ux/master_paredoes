<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Produtos - Master do Paredão</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #0f0f0f;
    color: white;
}

h1 {
    text-align: center;
    padding: 30px;
    color: #FFD700;
}

/* GRID FIXO 3 COLUNAS */
.container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    padding: 40px 80px;
}

/* CARD */
.card {
    background: #1a1a1a;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.7);
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-body {
    padding: 20px;
}

.card-body h3 {
    color: #FFD700;
    margin-bottom: 10px;
}

.card-body p {
    font-size: 14px;
    color: #ccc;
}

.preco {
    font-size: 18px;
    font-weight: bold;
    margin: 15px 0;
    color: #FFD700;
}

.botao {
    display: block;
    text-align: center;
    background: #FFD700;
    color: black;
    padding: 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.botao:hover {
    background: #ffcc00;
}

/* Responsivo */
@media(max-width: 900px){
    .container{
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px){
    .container{
        grid-template-columns: 1fr;
    }
}
</style>

</head>
<body>

<h1>Nossos Produtos 🔊</h1>

<div class="container">

    <div class="card">
        <img src="image/imagem2.png">
        <div class="card-body">
            <h3>Fonte 120A</h3>
            <p>Fonte automotiva alta potência.</p>
            <div class="preco">R$ 1.299,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    <div class="card">
        <img src="image/imagem1.png">
        <div class="card-body">
            <h3>Módulo 3000W</h3>
            <p>Amplificador extrema potência.</p>
            <div class="preco">R$ 899,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    <div class="card">
        <img src="image/imagem3.png">
        <div class="card-body">
            <h3>Subwoofer 12"</h3>
            <p>Graves fortes e profundos.</p>
            <div class="preco">R$ 499,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    <div class="card">
        <img src="image/imagem5.png">
        <div class="card-body">
            <h3>Módulo 2000W</h3>
            <p>Potência e qualidade sonora.</p>
            <div class="preco">R$ 699,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    <div class="card">
        <img src="image/imagem4.png">
        <div class="card-body">
            <h3>Kit 2 Vias</h3>
            <p>Som limpo e equilibrado.</p>
            <div class="preco">R$ 399,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    <div class="card">
        <img src="image/imagem6.png">
        <div class="card-body">
            <h3>Driver + Corneta</h3>
            <p>Som alto e definido.</p>
            <div class="preco">R$ 259,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

    
    <div class="card">
        <img src="image/imagem7.png">
        <div class="card-body">
            <h3>Bocais para Cornetas e Drivers.</h3>
            <p>Som alto, Amplo e Definido.</p>
            <div class="preco">R$ 259,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

     
    <div class="card">
        <img src="image/imagem8.png">
        <div class="card-body">
            <h3>Radio</h3>
            <p>Som alto e Regulado.</p>
            <div class="preco">R$ 1.000</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

     
    <div class="card">
        <img src="image/imagem9.png">
        <div class="card-body">
            <h3>Caixa de som</h3>
            <p>Para automotivo.</p>
            <div class="preco">R$ 200,90</div>
            <a href="#" class="botao">Comprar</a>
        </div>
    </div>

     


     
  

</div>

</body>
</html>
