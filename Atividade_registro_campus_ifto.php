<?php
abstract class Pessoa {
    protected string $nome;
    public function __construct(string $nome) { 
        $this->nome = $nome; 
    }
    abstract public function apresentar(): string;
}

class Estudante extends Pessoa {
    private string $curso;
    private string $matricula;

    public function __construct(string $nome, string $curso, string $matricula) {
        parent::__construct($nome);
        $this->curso = $curso;
        $this->matricula = $matricula;
    }

    public function apresentar(): string {
        return "👨‍🎓 Estudante: {$this->nome} | Curso: {$this->curso} | Matrícula: {$this->matricula}";
    }
}

abstract class Funcionario extends Pessoa {
    protected string $cargo;
    protected float $salario;

    public function __construct(string $nome, string $cargo, float $salario) {
        parent::__construct($nome);
        $this->cargo = $cargo;
        $this->salario = $salario;
    }
}

class Professor extends Funcionario {
    private string $areaAtuacao;

    public function __construct(string $nome, string $cargo, float $salario, string $areaAtuacao) {
        parent::__construct($nome, $cargo, $salario);
        $this->areaAtuacao = $areaAtuacao;
    }

    public function apresentar(): string {
        return "👨‍🏫 Professor: {$this->nome} | Cargo: {$this->cargo} | Área: {$this->areaAtuacao} | Salário: R$ " . number_format($this->salario, 2, ',', '.');
    }
}

class Servidor extends Funcionario {
    private string $setor;

    public function __construct(string $nome, string $cargo, float $salario, string $setor) {
        parent::__construct($nome, $cargo, $salario);
        $this->setor = $setor;
    }

    public function apresentar(): string {
        return "🧑‍💼 Servidor: {$this->nome} | Cargo: {$this->cargo} | Setor: {$this->setor} | Salário: R$ " . number_format($this->salario, 2, ',', '.');
    }
}

class Visitante extends Pessoa {
    private string $documento;

    public function __construct(string $nome, string $documento) {
        parent::__construct($nome);
        $this->documento = $documento;
    }

    public function apresentar(): string {
        return "👤 Visitante: {$this->nome} | Documento: {$this->documento}";
    }
}

// Lista de pessoas cadastradas
$pessoas = [
    new Estudante("Lucas Andrade", "Engenharia de Software", "202312345"),
    new Professor("Maria Silva", "Docente", 8500.75, "Matemática"),
    new Servidor("Carlos Oliveira", "Analista Administrativo", 4200.00, "Recursos Humanos"),
    new Visitante("Fernanda Lima", "CPF: 987.654.321-00")
];

// Exibindo título
echo "<h2>Pessoas cadastradas:</h2><br>";

// Exibindo todas as pessoas cadastradas
foreach ($pessoas as $pessoa) {
    echo $pessoa->apresentar() . "<br><br>";
}
?>
