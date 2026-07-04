# Kanban.php

> Sistema de gerenciamento de tarefas no estilo Kanban desenvolvido em PHP puro com arquitetura MVC e banco de dados MySQL.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat-square&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

**Projeto Final – Programação Web II**  
Curso: Sistemas de Informação – IFPR Campus Palmas  
Aluno: João Vitor Koch

---

## O que é?

O **Kanban.php** permite que cada usuário cadastre seus projetos e organize as tarefas em três colunas de status: **A Fazer**, **Em Andamento** e **Concluído**. Tudo via navegador, sem frameworks — apenas PHP, MySQL, HTML, CSS e JavaScript.

A ideia é simples: cada conta tem seus próprios projetos, cada projeto tem seu board Kanban, e você arrasta as tarefas entre colunas conforme avança no trabalho.

---

## Funcionalidades

- **Autenticação completa** — cadastro, login e logout com sessões PHP e proteção CSRF
- **Multi-usuário** — cada conta acessa somente seus próprios dados
- **CRUD completo de usuário** — cadastro, edição de nome e senha, e exclusão da conta
- **Projetos** — criação, edição e exclusão; barra de progresso automática; indicador de tarefas com prazo vencido
- **Tarefas** — criação, edição e exclusão; campos de título, descrição, **prioridade** (Alta / Média / Baixa) e **prazo**
- **Board Kanban** — visualização em três colunas (A Fazer / Em Andamento / Concluído)
- **Drag-and-drop** — arraste tarefas entre colunas ou reordene dentro da mesma coluna; posição salva no banco
- **Filtros** — busca por texto e filtragem por prioridade em tempo real
- **Página de perfil** — editar nome, alterar senha e excluir a conta (com confirmação por senha)
- **Interface responsiva** com tema escuro

---

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8+ (sem framework) |
| Banco de Dados | MySQL via PDO |
| Frontend | HTML5 + CSS3 + JavaScript ES6+ |
| Interatividade | Drag-and-Drop nativo + Fetch API |
| Arquitetura | MVC manual |

---

## Estrutura de pastas

```
kanban.php/
├── index.php               ← Redireciona para o controller de auth
├── banco.sql               ← Script SQL para criar o banco e as tabelas
├── README.md
└── app/
    ├── helpers.php         ← CSRF, sanitização (funções globais)
    ├── model/
    │   ├── conexao.php     ← Conexão PDO com o banco
    │   ├── usuario.php     ← CRUD de usuário (cadastro, edição, exclusão)
    │   ├── projeto.php     ← CRUD de projetos + contagens
    │   └── tarefa.php      ← CRUD de tarefas + ordem + mover
    ├── view/
    │   ├── _nav.php        ← Nav parcial reutilizável
    │   ├── css/style.css
    │   ├── login.php
    │   ├── cadastro.php
    │   ├── projetos.php
    │   ├── kanban.php
    │   ├── form_projeto.php
    │   ├── form_tarefa.php
    │   └── perfil.php
    └── controller/
        ├── auth.php        ← Login, cadastro, logout
        ├── projeto.php     ← CRUD de projetos
        ├── tarefa.php      ← CRUD + mover + reordenar
        └── perfil.php      ← Editar nome, alterar senha e excluir conta
```

---

## Como rodar localmente (XAMPP)

### Pré-requisitos

- [XAMPP](https://www.apachefriends.org/) com PHP 8+ e MySQL

### 1. Copiar os arquivos

**Via Git:**

```bash
cd C:\xampp\htdocs
git clone https://github.com/ProjetosFaculdadeSistema/kanban.php.git
```

**Via ZIP:** extraia o arquivo dentro de `C:\xampp\htdocs\` e renomeie a pasta para `kanban.php`.

A estrutura final deve ser:

```
C:\xampp\htdocs\kanban.php\index.php
C:\xampp\htdocs\kanban.php\banco.sql
C:\xampp\htdocs\kanban.php\app\...
```

### 2. Iniciar o XAMPP

Abra o **XAMPP Control Panel** e inicie o **Apache** e o **MySQL**.

### 3. Criar o banco de dados

1. Acesse [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Clique em **Nova** → nomeie como `kanban_php` → **Criar**
3. Com o banco selecionado, vá em **SQL**, cole o conteúdo de `banco.sql` e clique em **Executar**

> As tabelas `usuarios`, `projetos` e `tarefas` serão criadas automaticamente.

### 4. Verificar a porta do MySQL

Abra `app/model/conexao.php` e confirme a porta correta para o ambiente:

```php
$porta = '3306';  // PC pessoal (padrão do MySQL)
$porta = '33306'; // Computadores da faculdade
```

> Para verificar: no XAMPP Control Panel, veja o número exibido ao lado de "MySQL".

### 5. Acessar

```
http://localhost/kanban.php/
```

Crie uma conta, faça login e comece a organizar seus projetos.

---

## Como usar

| Ação | Como fazer |
|---|---|
| Criar projeto | **+ Novo Projeto** na tela inicial |
| Abrir board | **Abrir** no card do projeto |
| Nova tarefa | **+ Nova Tarefa** no board |
| Mover tarefa | Arraste o card entre colunas **ou** use os botões → / ← |
| Reordenar | Arraste cards dentro da mesma coluna |
| Filtrar | Barra de busca ou botões de prioridade (Alta / Média / Baixa) |
| Editar perfil | Clique no nome/avatar no canto superior direito |
| Excluir conta | Perfil → seção **Excluir conta** (exige senha e apaga todos os dados) |

---

## Requisitos atendidos

| Requisito | Status |
|---|---|
| Arquitetura MVC | ✅ |
| HTML + PHP sem framework | ✅ |
| Banco de dados com PDO | ✅ |
| CRUD completo de usuário, projetos e tarefas | ✅ |
| Autenticação por sessão PHP | ✅ |
| Proteção CSRF | ✅ |
| Interface responsiva com tema escuro | ✅ |
| Drag-and-drop com persistência no banco | ✅ |
| Filtro e busca no board | ✅ |
| Prioridade e prazo nas tarefas | ✅ |
| Página de perfil | ✅ |
