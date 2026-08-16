<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/jpeg" href="/Img/boo.png">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #49171d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .card {
            border: none;
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
        }

        .card {
        box-shadow: 0 10px 30px #5e0b15 !important;
        }

        .card-body h2, .card-body .form-label {
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        /* Vermelho forte substituindo o azul padrão do Bootstrap */
        .btn-primary {
            background-color: #5e0b15;
            border-color: #681010;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #a93226;
            border-color: #a93226;
        }

        .form-control:focus, .form-select:focus {
            border-color: #c0392b;
            box-shadow: 0 0 0 0.25rem rgba(192, 57, 43, 0.25);
        }

        .text-danger {
            color: #c0392b !important;
        }
    </style>
    

</head>

<body>
    <div class="card shadow-sm col-md-8 mx-auto">
        <div class="card-body p-4">

            <form action="<?= URL_BASE ?>/usuarios/salvar" method="post">

                <div class="mb-3">
                    <label for="nome" class="form-label">
                        Nome Completo <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control <?= isset($erros['nome']) ? 'is-invalid' : '' ?>"
                        id="nome"
                        name="nome"
                        value="<?= htmlspecialchars($usuario['Nome'] ?? '') ?>">

                    <?php if (isset($erros['nome'])): ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($erros['nome']) ?>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="mb-3">
                    <label for="cpf" class="form-label">
                        CPF <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control <?= isset($erros['cpf']) ? 'is-invalid' : '' ?>"
                        id="cpf"
                        name="cpf"
                        placeholder="000.000.000-00"
                        maxlength="14"
                        value="<?= htmlspecialchars($usuario['CPF'] ?? '') ?>">

                    <?php if (isset($erros['cpf'])): ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($erros['cpf']) ?>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="mb-3">
                    <label for="email" class="form-label">
                        E-mail <span class="text-danger">*</span>
                    </label>

                    <input
                        type="email"
                        class="form-control <?= isset($erros['email']) ? 'is-invalid' : '' ?>"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($usuario['Email'] ?? '') ?>">

                    <?php if (isset($erros['email'])): ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($erros['email']) ?>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="mb-3">
                    <label for="dataNascimento" class="form-label">
                        Data de Nascimento
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        id="dataNascimento"
                        name="dataNascimento"
                        value="<?= htmlspecialchars($usuario['DataNascimento'] ?? '') ?>">
                </div>


                <div class="mb-3">
                    <label for="genero" class="form-label">
                        Gênero
                    </label>

                    <select
                        class="form-select"
                        id="genero"
                        name="genero">
                        <option value="">Selecione</option>

                        <option
                            value="M"
                            <?= (($usuario['Genero'] ?? '') === 'M') ? 'selected' : '' ?>>
                            Masculino
                        </option>

                        <option
                            value="F"
                            <?= (($usuario['Genero'] ?? '') === 'F') ? 'selected' : '' ?>>
                            Feminino
                        </option>

                        <option
                            value="O"
                            <?= (($usuario['Genero'] ?? '') === 'O') ? 'selected' : '' ?>>
                            Outro
                        </option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="endereco" class="form-label">
                        Endereço
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="endereco"
                        name="endereco"
                        value="<?= htmlspecialchars($usuario['Endereco'] ?? '') ?>">
                </div>


                <div class="mb-3">
                    <label for="fotoPerfil" class="form-label">
                        Foto de Perfil (URL)
                    </label>

                    <input
                        type="url"
                        class="form-control"
                        id="fotoPerfil"
                        name="fotoPerfil"
                        value="<?= htmlspecialchars($usuario['FotoPerfil'] ?? '') ?>">
                </div>


                <div class="mb-3">
                    <label for="senha" class="form-label">
                        Senha <span class="text-danger">*</span>
                    </label>

                    <input
                        type="password"
                        class="form-control <?= isset($erros['senha']) ? 'is-invalid' : '' ?>"
                        id="senha"
                        name="senha">

                    <?php if (isset($erros['senha'])): ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($erros['senha']) ?>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="d-flex gap-2 justify-content-end">

                    <a
                        href="<?= URL_BASE ?>/usuarios"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        Cadastrar
                    </button>

                </div>

            </form>

        </div>
    </div>


</body>

</html>