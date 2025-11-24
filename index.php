<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Clínica Matsumoto</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Paciente
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-paciente">Cadastar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-paciente">Listar</a></li>

                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Funcionário
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-funcionario">Cadastar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-funcionario">Listar</a></li>

                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Especialidade
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-especialidade">Cadastar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-especialidade">Listar</a></li>

                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Médico
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-medico">Cadastar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-medico">Listar</a></li>

                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Consulta médica
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-consulta">Cadastar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-consulta">Listar</a></li>

                        </ul>

                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <div class="row">
            <div class="col">
                <?php
                include ('config.php');
                
                switch (@$_REQUEST['page']) {
                    //paciente
                    case 'cadastrar-paciente':
                        include('cadastrar-paciente.php');
                        break;
                    case 'listar-paciente':
                        include('listar-paciente.php');
                        break;
                    case 'editar-paciente':
                        include('editar-paciente.php');
                        break;
                    case 'salvar-paciente':
                        include('salvar-paciente.php');
                        break;

                    //funcionario
                    case 'cadastrar-funcionario':
                        include('cadastrar-funcionario.php');
                        break;
                    case 'listar-funcionario':
                        include('listar-funcionario.php');
                        break;
                    case 'editar-funcionario':
                        include('editar-funcionario.php');
                        break;
                    case 'salvar-funcionario':
                        include('salvar-funcionario.php');
                        break;

                    //especialidade
                    case 'cadastrar-especialidade':
                        include('cadastrar-especialidade.php');
                        break;
                    case 'listar-especialidade':
                        include('listar-especialidade.php');
                        break;
                    case 'editar-especialidade':
                        include('editar-especialidade.php');
                        break;
                    case 'salvar-especialidade':
                        include('salvar-especialidade.php');
                        break;

                    //medico
                    case 'cadastrar-medico':
                        include('cadastrar-medico.php');
                        break;
                    case 'listar-medico':
                        include('listar-medico.php');
                        break;
                    case 'editar-medico':
                        include('editar-medico.php');
                        break;
                    case 'salvar-medico':
                        include('salvar-medico.php');
                        break;

                    //consulta
                    case 'cadastrar-consulta':
                        include('cadastrar-consulta.php');
                        break;
                    case 'listar-consulta':
                        include('listar-consulta.php');
                        break;
                    case 'editar-consulta':
                        include('editar-consulta.php');
                        break;
                    case 'salvar-consulta':
                        include('salvar-consulta.php');
                        break;

                    default:
                        print ("<h1> Seja bem vindo ao sistema da Clínica Matsumoto <h1>");
                }
                ?>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html><!DOCTYPE html>