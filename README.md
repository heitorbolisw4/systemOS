# 🧰 Sistema de Ordens de Serviço (OS)
### Aplicação Web para Oficina Automecânica  
**PHP 8 + PDO + MySQL + Docker + MVC Básico**

Este projeto é um CRUD completo para gerenciamento de **Ordens de Serviço** em uma oficina mecânica.  
Permite cadastrar, listar, editar e excluir OS, com interface simples e arquitetura organizada.

O sistema roda **totalmente em Docker**, utilizando:
- PHP 8 + Apache
- MySQL 8
- phpMyAdmin

---

## 📸 Demonstração

> *(Adicione prints caso queira depois — tela de lista, tela de cadastro, etc.)*

---

## 🚀 Tecnologias Utilizadas

- **PHP 8**
- **PDO** (acesso seguro ao MySQL)
- **MySQL 8**
- **Apache**
- **Docker + Docker Compose**
- **MVC Básico**
- **HTML / CSS**
- **phpMyAdmin** (para inspeção do banco)

---

## 📂 Estrutura de Pastas
/php
├── Dockerfile
└── src
├── index.php → Roteador (Controller)
├── db.php → Conexão com o banco via PDO
├── models/ → Regras de negócio e acesso ao BD
│ └── ordem_servico.php
├── views/
│ ├── layout/
│ │ ├── header.php
│ │ └── footer.php
│ └── ordens/
│ ├── list.php
│ └── form.php
└── assets/
└── css/style.css
/docker-compose.yml
/.env


Arquitetura simples, clara e organizada.

---

## ⚙️ Configuração do Ambiente

### 1️⃣ Clonar o repositório

```bash
git clone https://github.com/SEU_USUARIO/SEU_REPO.git
cd SEU_REPO
## 2️⃣ Criar o arquivo .env na raiz
DB_HOST=db
DB_NAME=crud_db
DB_USER=crud_user
DB_PASS=crud_pass

⚠️ O .env não deve ir para o GitHub, para não expor credenciais.

### 3️⃣ Subir os containers

`docker compose up --build`

Após subir:

Aplicação PHP:
👉 http://localhost:8080

phpMyAdmin:
👉 http://localhost:8081

 - Login no phpMyAdmin:

 - Servidor: db

 - Usuário: crud_user

 - Senha: crud_pass

## 🛠️ Funcionalidades
✔ Criar Ordem de Serviço

 - Cliente

 - Veículo (marca, modelo e placa)

 - Relato do cliente

 - Serviço executado

 - Valor

 - Status (Aberta, Em andamento, Concluída)

 - Datas