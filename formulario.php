<?php
    $dadosEnviados = '';
    $tipoMensagem = ''; // sucesso ou erro
    
    if(isset($_POST['submit']))
    {
        include('config.php');

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $sexo = $_POST['genero'];
        $data_nasc = $_POST['data_nascimento'];
        $cidade = $_POST['Cidade'];
        $estado = $_POST['estado'];
        $bairro = $_POST['bairro'];

        // VERIFICA SE O EMAIL JÁ EXISTE
        $verificaEmail = $conexao->prepare("SELECT email FROM usuarios WHERE email = ?");
        $verificaEmail->bind_param("s", $email);
        $verificaEmail->execute();
        $resultado = $verificaEmail->get_result();
        
        if($resultado->num_rows > 0) {
            // Email já cadastrado
            $dadosEnviados = 'Este email já está cadastrado no sistema!';
            $tipoMensagem = 'erro';
        } else {
            // Email não existe, pode cadastrar
            $stmt = $conexao->prepare("INSERT INTO usuarios(nome,email,telefone,sexo,data_nasc,cidade,estado,bairro) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssssss", $nome, $email, $telefone, $sexo, $data_nasc, $cidade, $estado, $bairro);
            
            if($stmt->execute()) {
                $dadosEnviados = 'Cadastro realizado com sucesso!';
                $tipoMensagem = 'sucesso';
            } else {
                $dadosEnviados = 'Erro ao cadastrar! Tente novamente.';
                $tipoMensagem = 'erro';
            }
            
            $stmt->close();
        }
        
        $verificaEmail->close();
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Clientes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #252432;
            padding: 20px;
            flex-direction: column;
            gap: 20px;
        }

        .mensagem-sucesso {
            background: rgba(69, 243, 255, 0.1);
            border: 2px solid #45f3ff;
            color: #45f3ff;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            width: 100%;
            max-width: 550px;
            font-size: 0.95rem;
            box-shadow: 0 5px 20px rgba(69, 243, 255, 0.2);
        }

        .mensagem-erro {
            background: rgba(255, 39, 112, 0.1);
            border: 2px solid #ff2770;
            color: #ff2770;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            width: 100%;
            max-width: 550px;
            font-size: 0.95rem;
            box-shadow: 0 5px 20px rgba(255, 39, 112, 0.2);
        }

        @property --a {
            syntax: "<angle>";
            inherits: false;
            initial-value: 0deg;
        }

        .box {
            position: relative;
            background: repeating-conic-gradient(from var(--a), #ff2770 0%, #ff2770 5%, transparent 5%, transparent 40%, #ff2770 50%);
            filter: drop-shadow(0 15px 50px #000);
            animation: rotating 4s linear infinite;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 550px;
            padding: 4px;
        }

        @keyframes rotating {
            0% {
                --a: 0deg;
            }
            100% {
                --a: 360deg;
            }
        }

        .box::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: repeating-conic-gradient(from var(--a), #45f3ff 0%, #45f3ff 5%, transparent 5%, transparent 40%, #45f3ff 50%);
            border-radius: 20px;
            animation: rotating 4s linear infinite;
            animation-delay: -1s;
        }

        .box::after {
            content: "";
            position: absolute;
            inset: 4px;
            background: #2d2d39;
            border-radius: 16px;
            border: 8px solid #25252b;
        }

        .form-container {
            position: relative;
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            border-radius: 12px;
            flex-direction: column;
            background: rgba(0, 0, 0, 0.2);
            z-index: 999;
            box-shadow: inset 0 10px 20px rgba(0, 0, 0, 0.5);
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            color: #fff;
            padding: 25px 22px;
            max-height: 650px;
            overflow-y: auto;
        }

        .form-container::-webkit-scrollbar {
            width: 8px;
        }

        .form-container::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }

        .form-container::-webkit-scrollbar-thumb {
            background: #45f3ff;
            border-radius: 10px;
        }

        form {
            width: 100%;
        }

        fieldset {
            border: none;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        legend {
            text-transform: uppercase;
            letter-spacing: 0.15em;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 12px;
            text-align: center;
            width: 100%;
        }

        legend i {
            color: #ff2770;
            text-shadow: 0 0 5px #ff2770, 0 0 30px #ff2770;
        }

        .inputBox {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 6px;
        }

        .inputBox label {
            font-size: 0.85rem;
            color: #45f3ff;
            margin-left: 10px;
            font-weight: 500;
        }

        .inputUser {
            width: 100%;
            padding: 12px 16px;
            outline: none;
            font-size: 0.9rem;
            color: #fff;
            background: rgba(0, 0, 0, 0.1);
            border: 2px solid #fff;
            border-radius: 30px;
            transition: all 0.3s;
        }

        .inputUser::placeholder {
            color: #999;
        }

        .inputUser:focus {
            border-color: #45f3ff;
            box-shadow: 0 0 5px rgba(69, 243, 255, 0.5);
        }

        select.inputUser {
            cursor: pointer;
        }

        select.inputUser option {
            background: #2d2d39;
            color: #fff;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .radio-group p {
            font-size: 0.85rem;
            color: #45f3ff;
            margin-left: 10px;
            font-weight: 500;
        }

        .radio-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-left: 10px;
        }

        .radio-options label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 0.9rem;
            cursor: pointer;
        }

        input[type="radio"] {
            accent-color: #45f3ff;
            cursor: pointer;
            width: 18px;
            height: 18px;
        }

        .form-row {
            display: flex;
            gap: 15px;
            width: 100%;
        }

        .form-row .inputBox {
            flex: 1;
        }

        #submit {
            width: 100%;
            padding: 13px 20px;
            background: #45f3ff;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            color: #111;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 8px;
        }

        #submit:hover {
            box-shadow: 0 0 10px #45f3ff, 0 0 60px #45f3ff;
        }

        /* ========== RESPONSIVIDADE MOBILE ========== */
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .box {
                max-width: 380px;
            }

            .mensagem-sucesso,
            .mensagem-erro {
                max-width: 380px;
                padding: 12px 18px;
                font-size: 0.88rem;
            }

            .form-container {
                padding: 20px 16px;
                max-height: 70vh;
            }

            legend {
                font-size: 1rem;
                letter-spacing: 0.12em;
            }

            .form-row {
                flex-direction: column;
            }

            fieldset {
                gap: 14px;
            }

            .inputUser {
                padding: 11px 15px;
                font-size: 0.88rem;
            }

            #submit {
                padding: 12px 18px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
                gap: 15px;
            }

            .box {
                max-width: 100%;
                border-radius: 18px;
                padding: 3px;
            }

            .box::before,
            .box::after {
                border-radius: 16px;
            }

            .box::after {
                inset: 3px;
                border: 6px solid #25252b;
            }

            .mensagem-sucesso,
            .mensagem-erro {
                max-width: 100%;
                padding: 11px 16px;
                font-size: 0.85rem;
            }

            .form-container {
                padding: 18px 14px;
                border-radius: 10px;
                max-height: 72vh;
            }

            legend {
                font-size: 0.95rem;
                letter-spacing: 0.1em;
                margin-bottom: 10px;
            }

            legend i {
                font-size: 0.9em;
            }

            .inputBox label,
            .radio-group p {
                font-size: 0.8rem;
                margin-left: 8px;
            }

            .inputUser {
                padding: 10px 14px;
                font-size: 0.85rem;
            }

            .radio-options {
                padding-left: 8px;
                gap: 8px;
            }

            .radio-options label {
                font-size: 0.86rem;
            }

            input[type="radio"] {
                width: 16px;
                height: 16px;
            }

            #submit {
                padding: 11px 16px;
                font-size: 0.88rem;
            }

            fieldset {
                gap: 12px;
            }
        }

        @media (max-width: 360px) {
            body {
                padding: 10px;
            }

            .box {
                border-radius: 16px;
            }

            .mensagem-sucesso,
            .mensagem-erro {
                padding: 10px 14px;
                font-size: 0.82rem;
            }

            .form-container {
                padding: 16px 12px;
                max-height: 75vh;
            }

            legend {
                font-size: 0.9rem;
                letter-spacing: 0.08em;
            }

            .inputBox label,
            .radio-group p {
                font-size: 0.78rem;
            }

            .inputUser {
                padding: 9px 12px;
                font-size: 0.82rem;
            }

            #submit {
                padding: 10px 14px;
                font-size: 0.85rem;
            }

            fieldset {
                gap: 11px;
            }
        }

        @media (max-height: 650px) and (orientation: landscape) {
            body {
                padding: 10px;
            }

            .box {
                max-width: 85%;
            }

            .form-container {
                max-height: 82vh;
                padding: 16px;
            }

            legend {
                font-size: 0.95rem;
                margin-bottom: 8px;
            }

            fieldset {
                gap: 10px;
            }

            .inputUser {
                padding: 8px 12px;
            }

            #submit {
                padding: 10px 16px;
            }
        }

        /* Touch optimization */
        @media (hover: none) and (pointer: coarse) {
            .inputUser,
            #submit {
                min-height: 44px;
            }

            .radio-options label {
                min-height: 44px;
                display: flex;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    
    <?php if($dadosEnviados != ''): ?>
        <div class="mensagem-<?php echo $tipoMensagem; ?>">
            <?php echo $dadosEnviados; ?>
        </div>
    <?php endif; ?>

    <div class="box">
        <div class="form-container">
            <form action="formulario.php" method="POST">
                <fieldset>
                    <legend>
                        <i class="fa-solid fa-user-plus"></i>
                        Formulário de Clientes
                        <i class="fa-solid fa-heart"></i>
                    </legend>

                    <div class="inputBox">
                        <label for="nome">Nome Completo</label>
                        <input type="text" name="nome" id="nome" class="inputUser" placeholder="Digite seu nome completo" required>
                    </div>

                    <div class="inputBox">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="email" class="inputUser" placeholder="seu@email.com" required>
                    </div>

                    <div class="inputBox">
                        <label for="telefone">Telefone</label>
                        <input type="tel" name="telefone" id="telefone" class="inputUser" placeholder="(00) 00000-0000" required>
                    </div>

                    <div class="radio-group">
                        <p>Sexo</p>
                        <div class="radio-options">
                            <label>
                                <input type="radio" id="feminino" name="genero" value="feminino" required>
                                Feminino
                            </label>
                            <label>
                                <input type="radio" id="masculino" name="genero" value="masculino" required>
                                Masculino
                            </label>
                            <label>
                                <input type="radio" id="outro" name="genero" value="outro" required>
                                Outro
                            </label>
                        </div>
                    </div>

                    <div class="inputBox">
                        <label for="data_nascimento">Data de Nascimento</label>
                        <input type="date" name="data_nascimento" id="data_nascimento" class="inputUser" required>
                    </div>

                    <div class="form-row">
                        <div class="inputBox">
                            <label for="Cidade">Cidade</label>
                            <input type="text" name="Cidade" id="Cidade" class="inputUser" placeholder="Sua cidade" required>
                        </div>

                        <div class="inputBox">
                            <label for="estado">Estado</label>
                            <select name="estado" id="estado" class="inputUser" required>
                                <option value="">UF</option>
                                <option value="AC">AC</option>
                                <option value="AL">AL</option>
                                <option value="AP">AP</option>
                                <option value="AM">AM</option>
                                <option value="BA">BA</option>
                                <option value="CE">CE</option>
                                <option value="DF">DF</option>
                                <option value="ES">ES</option>
                                <option value="GO">GO</option>
                                <option value="MA">MA</option>
                                <option value="MT">MT</option>
                                <option value="MS">MS</option>
                                <option value="MG">MG</option>
                                <option value="PA">PA</option>
                                <option value="PB">PB</option>
                                <option value="PR">PR</option>
                                <option value="PE">PE</option>
                                <option value="PI">PI</option>
                                <option value="RJ">RJ</option>
                                <option value="RN">RN</option>
                                <option value="RS">RS</option>
                                <option value="RO">RO</option>
                                <option value="RR">RR</option>
                                <option value="SC">SC</option>
                                <option value="SP">SP</option>
                                <option value="SE">SE</option>
                                <option value="TO">TO</option>
                            </select>
                        </div>
                    </div>

                    <div class="inputBox">
                        <label for="bairro">Bairro</label>
                        <input type="text" name="bairro" id="bairro" class="inputUser" placeholder="Rua, número, bairro" required>
                    </div>

                    <input type="submit" name="submit" id="submit" value="Cadastrar">
                </fieldset>
            </form>
        </div>
    </div>

</body>
</html>