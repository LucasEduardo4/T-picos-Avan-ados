
Aplicação PHP + SQL Server (Azure) — Lista de Clientes

Este projeto é uma aplicação web desenvolvida em PHP que se conecta a um banco de dados SQL Server hospedado no Microsoft Azure e exibe uma lista de clientes em uma tabela HTML com estilos alternados.

---

Requisitos

- PHP instalado (via XAMPP)
- Extensões `pdo_sqlsrv` e `sqlsrv` habilitadas no PHP
- Banco de dados SQL Server criado na Azure
- Navegador web para acessar a aplicação
Como configurar o banco de dados na Azure

1. Acesse o [Portal Azure](https://portal.azure.com)
2. Crie um recurso do tipo **Banco de Dados SQL**
3. Durante a criação:
   - Defina o nome do banco (ex: `lucaseduardo`)
   - Crie um servidor SQL (ex: `lucaseduardo.database.windows.net`)
   - Crie um login de administrador (usuário: `lucaseduardo`, senha: `adsIFSP2025`)
4. Após a criação:
   - Vá até **Configurações > Firewalls e redes virtuais**
   - Clique em **"Adicionar meu IP atual"**
   - Salve as alterações
5. Conecte-se ao banco com o Azure Data Studio ou outro cliente SQL para:
   - Criar a tabela `Clientes`
   - Inserir dados fictícios

Script para criar a tabela

sql
CREATE TABLE Clientes (
    Id_Cliente INT IDENTITY(1,1) PRIMARY KEY,
    Nome NVARCHAR(100),
    Endereco NVARCHAR(200),
    Cidade NVARCHAR(100),
    Telefone NVARCHAR(20)
);

Como executar a aplicação PHP localmente
1. Instalar o XAMPP

Baixe e instale o XAMPP: https://www.apachefriends.org/index.html

Certifique-se de iniciar o Apache no painel de controle do XAMPP

2. Verificar a versão do PHP

Crie um arquivo chamado phpinfo.php com este conteúdo:
<?php phpinfo(); ?>

Acesse http://localhost/phpinfo.php para verificar:

A versão do PHP (ex: 8.2)

Se é Thread Safe (TS) ou Non Thread Safe (NTS)

Se é x64 ou x86

3. Instalar os drivers pdo_sqlsrv e sqlsrv
Acesse:
https://learn.microsoft.com/sql/connect/php/download-drivers-php-sql-server

Baixe os dois arquivos correspondentes à sua versão:

php_sqlsrv_xx_xx.dll

php_pdo_sqlsrv_xx_xx.dll

Copie os arquivos .dll para a pasta:
C:\xampp\php\ext

4. Habilitar as extensões no php.ini
Abra o arquivo C:\xampp\php\php.ini

Procure e adicione ou descomente as linhas:

extension=php_sqlsrv.dll
extension=php_pdo_sqlsrv.dll
Salve o arquivo e reinicie o Apache no painel do XAMPP

5. Adicionar os arquivos do projeto
Coloque os arquivos index.php, config.php, e outros na pasta:

C:\xampp\htdocs
6. Atualizar as credenciais de conexão no config.php

$serverName = "lucaseduardo.database.windows.net";
$databaseName = "lucaseduardo";

$connectionOptions = array(
    "Database" => $databaseName,
    "Uid" => "lucaseduardo",
    "PWD" => "adsIFSP2025"
);

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$databaseName", $connectionOptions['Uid'], $connectionOptions['PWD']);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>
7. Acessar a aplicação no navegador
Abra o navegador e acesse:
http://localhost/index.php
Você verá uma tabela com os registros da tabela Clientes do banco SQL Server hospedado no Azure.

Estrutura do Projeto
/
├── index.php
├── config.php
├── README.md
└── phpinfo.php (opcional)
⚠️ Segurança
Importante: Nunca compartilhe senhas reais em repositórios públicos. Para projetos reais, use arquivos .env ou variáveis de ambiente para armazenar credenciais.

