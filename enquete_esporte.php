<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquete sobre Esportes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        .enquete {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .pergunta {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .opcao {
            margin: 8px 0;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            width: 100%;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
<?php
if(isset( $_POST['enviar']) ){
    // Verifico se os campos obrigatórios foram preenchidos
    if(!empty($_POST['nome']) && !empty($_POST['esporte']) && !empty($_POST['frequencia']) ){

        // Pegar os valores preenchidos
        $nome = $_POST['nome'];
        $esporte = $_POST['esporte'];
        $frequencia = $_POST['frequencia'];
        
     //conxão: 
        include "conectaesporte.php";

        // Campos não obrigatórios
        $email = !empty($_POST['email']) ? $_POST['email'] : NULL;
        
        // Tratar esportes que pratica (checkboxes - pode ser array)
        $pratica = "";
        if(!empty($_POST['pratica'])) {
            $pratica = implode(", ", $_POST['pratica']);
        }

        // Se esporte for "Outro", pega o valor do campo adicional
        if($esporte == "Outro" && !empty($_POST['outro_esporte'])) {
            $esporte = $_POST['outro_esporte'];
        }

        // Inserindo dados
        $sql = "INSERT INTO respostas_enquete (nome, esporte_favorito, esportes_pratica, email, frequencia, data_registro) ";
        $sql .= "VALUES('{$nome}', '{$esporte}', '{$pratica}', '{$email}', '{$frequencia}', '{$data}')";

        // Executando a consulta
        mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
        ?>
        <h2>Obrigado por participar da enquete!</h2>
        <p>Seus dados foram registrados com sucesso.</p>
        <?php
    } else {
        ?>
        <p>Você deve preencher todos os campos obrigatórios!</p>
        <p><a href="enquete_esporte.php"><b>Voltar para o formulário</b></a></p>
        <?php
    }
} else {
    // Redireciona se acessado diretamente
    header("Location: enquete_esporte.php");
    //exit();

?>
    <div class="enquete">
        <h1>Enquete: Hábitos Esportivos</h1>
        <form action="" id="formEnquete" method="post" name="enquete">
            <!-- Pergunta 1 (Input de texto) -->
            <div class="pergunta">
                <label for="nome">1. Qual é o seu nome?</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <!-- Pergunta 2 (Múltipla escolha - radio) -->
            <div class="pergunta">
                <p>2. Qual é o seu esporte favorito?</p>
                <div class="opcao">
                    <input type="radio" id="futebol" name="esporte" value="Futebol" required>
                    <label for="futebol">Futebol</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="basquete" name="esporte" value="Basquete">
                    <label for="basquete">Basquete</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="natacao" name="esporte" value="Natação">
                    <label for="natacao">Natação</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="outro" name="esporte" value="Outro">
                    <label for="outro">Outro</label>
                </div>
            </div>

            <!-- Pergunta 3 (Checkbox - múltiplas escolhas) -->
            <div class="pergunta">
                <p>3. Quais esportes você pratica? (Marque todos que aplicam)</p>
                <div class="opcao">
                    <input type="checkbox" id="corrida" name="pratica" value="Corrida">
                    <label for="corrida">Corrida</label>
                </div>
                <div class="opcao">
                    <input type="checkbox" id="ciclismo" name="pratica" value="Ciclismo">
                    <label for="ciclismo">Ciclismo</label>
                </div>
                <div class="opcao">
                    <input type="checkbox" id="musculacao" name="pratica" value="Musculação">
                    <label for="musculacao">Musculação</label>
                </div>
                <div class="opcao">
                    <input type="checkbox" id="yoga" name="pratica" value="Yoga">
                    <label for="yoga">Yoga</label>
                </div>
            </div>

            <!-- Pergunta 4 (Input de texto) -->
            <div class="pergunta">
                <label for="email">4. Qual é o seu e-mail para receber resultados da enquete? (Opcional)</label>
                <input type="email" id="email" name="email">
            </div>

            <!-- Pergunta 5 (Escala de frequência) -->
            <div class="pergunta">
                <p>5. Com que frequência você pratica esportes?</p>
                <div class="opcao">
                    <input type="radio" id="diariamente" name="frequencia" value="Diariamente" required>
                    <label for="diariamente">Diariamente</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="semanalmente" name="frequencia" value="Semanalmente">
                    <label for="semanalmente">Semanalmente</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="mensalmente" name="frequencia" value="Mensalmente">
                    <label for="mensalmente">Mensalmente</label>
                </div>
                <div class="opcao">
                    <input type="radio" id="raramente" name="frequencia" value="Raramente">
                    <label for="raramente">Raramente</label>
                </div>
            </div>

            <button type="submit" name="enviar">Enviar Respostas</button>
        </form>
        <?php
} //fim do botão enviar 
?>
    </div>

    <script>
        document.getElementById('formEnquete').addEventListener('submit', function(e) {
           // e.preventDefault();
            alert('Obrigado por participar da enquete! Seus dados foram registrados.'); 
            // Em um caso real, enviaria para um servidor ou banco de dados.
        });
    </script>
</body>
</html>