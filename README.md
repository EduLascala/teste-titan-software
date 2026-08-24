# 🔧 JM Informática — Sistema de Controle de Serviços

Sistema web desenvolvido para gerenciar os serviços prestados pela **JM Informática**, permitindo o cadastro de usuários, criação e acompanhamento de serviços, filtros avançados de busca e cálculo automático de comissões ao finalizar um atendimento.

---

## 📋 Índice

- [Tecnologias](#-tecnologias)
- [Arquitetura](#-arquitetura)
- [Estrutura de Pastas](#-estrutura-de-pastas)
- [Como Rodar o Projeto](#-como-rodar-o-projeto)
- [Credenciais Padrão](#-credenciais-padrão)
- [Regra de Negócio — Comissões](#-regra-de-negócio--comissões)
- [Rotas da Aplicação](#-rotas-da-aplicação)
- [Funcionalidades](#-funcionalidades)

---

## 🛠 Tecnologias

| Camada | Tecnologia |
|---|---|
| **Linguagem** | PHP 8.1+ (Orientado a Objetos) |
| **Banco de Dados** | MySQL 8+ |
| **Acesso a Dados** | PDO com prepared statements |
| **Frontend** | HTML5 semântico + CSS3 puro + JavaScript puro |
| **Tipografia** | Google Fonts — Inter |

> ⚠️ **Restrições do projeto cumpridas:**
> - ❌ Nenhum framework PHP (sem Laravel, Symfony, Slim, etc.)
> - ❌ Nenhum framework CSS/JS (sem Bootstrap, Tailwind, Vue, React, etc.)
> - ❌ Sem Composer — autoload implementado nativamente com `spl_autoload_register`

---

## 🏗 Arquitetura

O projeto segue o padrão **MVC (Model-View-Controller)** com as seguintes responsabilidades:

- **Model** — Acesso e manipulação dos dados via PDO
- **View** — Renderização do HTML com PHP puro (sem template engine)
- **Controller** — Orquestração da lógica de negócio entre Model e View
- **Front Controller** — `public/index.php` como ponto de entrada único, com roteamento baseado em `$_SERVER['REQUEST_URI']`

---

## 📁 Estrutura de Pastas

```
jm-informatica/
├── public/
│   └── index.php               # Front Controller + Roteador
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php      # Login, Logout, Cadastro de usuário
│   │   └── DashboardController.php # CRUD de serviços + Finalização
│   ├── Models/
│   │   ├── User.php                # Acesso à tabela `user`
│   │   └── Service.php             # Acesso à tabela `service` + regra de comissão
│   └── Views/
│       ├── layout/
│       │   ├── header.php          # Layout base (dark UI, CSS global)
│       │   └── footer.php          # Fechamento do HTML
│       ├── login.php               # Tela de login
│       ├── register.php            # Tela de cadastro de usuário
│       └── dashboard/
│           ├── index.php           # Dashboard com listagem e filtros
│           └── form.php            # Formulário criar/editar serviço
├── config/
│   ├── autoload.php            # Autoloader PSR-4 nativo (sem Composer)
│   └── database.php            # Classe Database — PDO Singleton
└── database.sql                # Schema e dados iniciais do banco
```

---

## 🚀 Como Rodar o Projeto

### Pré-requisitos

- **PHP 8.1+** e **MySQL 8.0+**
- Ambiente de desenvolvimento local à sua escolha:
  - Servidor embutido do PHP (linha de comando nativa, WSL, macOS, Linux)
  - Pilhas como **XAMPP, WAMP, MAMP** no Windows/Mac
  - Contêineres Docker

### Passo 1 — Clonar / baixar o projeto

```bash
git clone <url-do-repositorio> jm-informatica
cd jm-informatica
```

### Passo 2 — Importar o banco de dados

Importe o arquivo `database.sql` para o seu servidor MySQL. Você pode fazer isso de diversas formas:
- Via **linha de comando**: `mysql -u root -p < database.sql`
- Importando diretamente pelo **phpMyAdmin** (muito comum no XAMPP/WAMP)
- Executando o script no **DBeaver**, **MySQL Workbench**, etc.

Isso irá:
- Criar o banco `jm_informatica` (caso não exista)
- Criar as tabelas `user` e `service` com todos os índices e a FK de relacionamento
- Inserir o usuário administrador padrão para acesso inicial

### Passo 3 — Configurar a conexão com o banco

Edite o arquivo `config/database.php` e ajuste as credenciais conforme seu ambiente:

```php
private string $host     = '127.0.0.1';   // Host do MySQL
private string $dbname   = 'jm_informatica'; // Nome do banco (criado no Passo 2)
private string $user     = 'root';         // Usuário do MySQL
private string $password = '';             // Senha do MySQL
```

### Passo 4 — Configurar e iniciar o Servidor Web

O projeto utiliza a pasta `public/` como **Document Root** para proteger os arquivos de configuração e sistema. Escolha uma das opções abaixo de acordo com seu ambiente:

#### Opção A: Servidor Embutido do PHP (Qualquer OS via Terminal)
Abra o terminal na pasta raiz do projeto e rode:
```bash
php -S localhost:8000 -t public
```

#### Opção B: XAMPP, WAMP ou MAMP (Apache)
Se for utilizar um Apache local, **NÃO** acesse o projeto via `localhost/jm-informatica/public`. Você deve configurar um **Virtual Host** ou alterar o `DocumentRoot` do Apache para apontar diretamente para a pasta `public/` do projeto. Exemplo no `httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/jm-informatica/public"
    ServerName jminformatica.local
</VirtualHost>
```
*Não se esqueça de ativar o `mod_rewrite` se necessário e garantir que o `.htaccess` consiga rotear para o `index.php` (embora o código atual trate o roteamento internamente, o servidor web precisa entregar as rotas para o `index.php`).*

### Passo 5 — Acessar no navegador

```
http://localhost:8000
```

Você será redirecionado automaticamente para a tela de login.

---

## 🔑 Credenciais Padrão

Um usuário administrador é criado automaticamente pelo `database.sql`:

| Campo | Valor |
|---|---|
| **E-mail** | `admin@jm.com` |
| **Senha** | `admin123` |

> 💡 A senha é armazenada com hash `bcrypt` via `password_hash()`. Nunca é salva em texto puro.

Para cadastrar novos usuários, utilize o link **"Cadastrar usuário"** na tela de login ou acesse `/register`.

---

## 💰 Regra de Negócio — Comissões

Ao finalizar um serviço, o sistema calcula automaticamente a comissão do usuário responsável com base no valor do serviço:

| Valor do Serviço | Taxa | Observação |
|---|---|---|
| Até R$ 250,00 | **5%** | — |
| R$ 250,01 até R$ 1.000,00 | **0%** | Faixa sem comissão definida na especificação; assumido 0% por decisão de projeto (documentado no código) |
| R$ 1.000,01 até R$ 10.000,00 | **10%** | — |
| Acima de R$ 10.000,00 | **20%** | — |

A comissão calculada é gravada na coluna `commission_user` da tabela `service` junto com a data/hora de finalização (`finished_at`).

**Simulação de e-mail:** Ao finalizar um serviço, o sistema simula o envio de um e-mail de conclusão para o endereço do usuário responsável. O conteúdo é registrado via `error_log()` e uma tentativa real é feita via `mail()` (suprimida com `@` para não interromper o fluxo em ambientes sem servidor de e-mail configurado).

**Status do serviço:** Serviços com `finished_at = NULL` são exibidos como **Pendente**; serviços com data preenchida são exibidos como **Finalizado**.

---

## 🗺 Rotas da Aplicação

O roteamento é feito pelo `public/index.php` com base em `$_SERVER['REQUEST_URI']` e `$_SERVER['REQUEST_METHOD']`, sem nenhuma biblioteca externa.

| Método | URI | Controller | Ação |
|---|---|---|---|
| `GET` | `/` | `AuthController` | Exibe tela de login |
| `GET` | `/login` | `AuthController` | Exibe tela de login |
| `POST` | `/login` | `AuthController` | Processa autenticação |
| `GET` | `/logout` | `AuthController` | Encerra a sessão |
| `GET` | `/register` | `AuthController` | Exibe tela de cadastro |
| `POST` | `/register` | `AuthController` | Processa cadastro de usuário |
| `GET` | `/dashboard` | `DashboardController` | Lista serviços com filtros |
| `GET` | `/dashboard/create` | `DashboardController` | Formulário de novo serviço |
| `POST` | `/dashboard/store` | `DashboardController` | Salva novo serviço |
| `GET` | `/dashboard/edit/{id}` | `DashboardController` | Formulário de edição |
| `POST` | `/dashboard/update/{id}` | `DashboardController` | Atualiza serviço |
| `POST` | `/dashboard/delete/{id}` | `DashboardController` | Remove serviço |
| `POST` | `/dashboard/finish/{id}` | `DashboardController` | Finaliza serviço + calcula comissão |

> Rotas não mapeadas retornam `HTTP 404` com página de erro personalizada.

---

## ✅ Funcionalidades

- **Autenticação segura** com `password_verify()` e sessão PHP nativa
- **Cadastro de novos usuários** com validação de e-mail duplicado
- **Dashboard com cards de resumo**: valor total dos serviços e últimos pendentes do usuário logado
- **CRUD completo de serviços**: criar, listar, editar, excluir
- **Filtros avançados**: por período (data de/até), descrição, status (pendente/finalizado) e usuário
- **Finalização de serviço**: grava data, calcula comissão e simula envio de e-mail
- **Proteção de rotas**: qualquer acesso ao dashboard sem sessão ativa redireciona ao login
- **Confirmação JavaScript** antes de excluir ou finalizar um serviço
- **Auto-fechamento de alertas** após 5 segundos (fade-out suave)
- **Design estrutural e objetivo**, construído com HTML e CSS puro (fiel à estrutura dos wireframes propostos)

---

## 🗄 Estrutura do Banco de Dados

```sql
-- Tabela de usuários do sistema
user (
    id_user       BIGINT(20) PRIMARY KEY AUTO_INCREMENT,
    name          VARCHAR(150) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,  -- bcrypt hash
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    update_at     DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo         TINYINT(1) DEFAULT 1
)

-- Tabela de serviços (FK para user)
service (
    id_service      BIGINT(20) PRIMARY KEY AUTO_INCREMENT,
    description     VARCHAR(45) NOT NULL,
    price           DECIMAL(11,3) NOT NULL DEFAULT 0.000,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    update_at       DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    finished_at     DATETIME NULL,           -- NULL = Pendente
    commission_user DECIMAL(11,3) DEFAULT 0, -- Calculada ao finalizar
    user_id_user    BIGINT(20) NOT NULL,
    FOREIGN KEY (user_id_user) REFERENCES user(id_user)
)
```
---
